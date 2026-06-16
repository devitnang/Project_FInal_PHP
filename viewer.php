<?php
/**
 * SETEC Library — PDF Viewer Page
 * GET /viewer.php?id=N → full-page in-browser PDF reader
 */
session_start();

// ─── Auth guard — redirect to login ───────────────────────────────────────────
if (!isset($_SESSION['user'])) {
    header('Location: index.php?auth=1');
    exit();
}

// ─── DB ───────────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'setec_library');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function viewerUrl(string $url): string {
    $url = trim($url);
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
        return '';
    }

    $parts = parse_url($url);
    $host = strtolower($parts['host'] ?? '');
    $path = $parts['path'] ?? '';

    if (preg_match('/(^|\.)drive\.google\.com$/', $host)) {
        if (preg_match('~/file/d/([^/]+)~', $path, $m)) {
            return 'https://drive.google.com/file/d/' . rawurlencode($m[1]) . '/preview';
        }

        parse_str($parts['query'] ?? '', $query);
        if (!empty($query['id'])) {
            return 'https://drive.google.com/file/d/' . rawurlencode($query['id']) . '/preview';
        }
    }

    return $url;
}

// ─── Fetch book ───────────────────────────────────────────────────────────────
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit(); }

$stmt = db()->prepare("SELECT id, title, author, pdf_file, pdf_url, status FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book || $book['status'] !== 'active' || (!$book['pdf_file'] && !$book['pdf_url'])) {
    header('Location: index.php');
    exit();
}

$title  = htmlspecialchars($book['title'],  ENT_QUOTES, 'UTF-8');
$author = htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8');
$remotePdfSrc = $book['pdf_url'] ? viewerUrl($book['pdf_url']) : '';
$pdfSrc = $remotePdfSrc ?: ($book['pdf_file'] ? 'api/view.php?id=' . $id : '');
if ($pdfSrc === '') {
    header('Location: index.php');
    exit();
}
$dlHref = 'api/download.php?id=' . $id;
$backHref = 'index.php';
$hasRemotePdf = $remotePdfSrc !== '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?> — SETEC Library</title>
  <link rel="icon" type="image/png" href="assets/images/logo.png">
  <?php if (!$hasRemotePdf): ?>
  <!-- Preload uploaded PDFs so they start downloading immediately -->
  <link rel="preload" href="<?= htmlspecialchars($pdfSrc, ENT_QUOTES, 'UTF-8') ?>" as="fetch" crossorigin="use-credentials">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      background: #0f1117;
      color: #e2e8f0;
      height: 100dvh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    /* ── Top bar ── */
    .viewer-bar {
      height: 56px;
      min-height: 56px;
      background: #1a1d27;
      border-bottom: 1px solid rgba(255,255,255,0.07);
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 16px;
      z-index: 10;
    }

    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 7px 14px;
      border-radius: 8px;
      background: rgba(255,255,255,0.07);
      color: #cbd5e1;
      font-size: 0.82rem;
      font-weight: 500;
      text-decoration: none;
      border: 1px solid rgba(255,255,255,0.1);
      transition: background 0.18s, color 0.18s;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .btn-back:hover { background: rgba(255,255,255,0.12); color: #fff; }

    .viewer-divider { width: 1px; height: 28px; background: rgba(255,255,255,0.1); flex-shrink: 0; }

    .viewer-meta {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      gap: 1px;
    }
    .viewer-title {
      font-size: 0.88rem;
      font-weight: 600;
      color: #f1f5f9;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .viewer-author {
      font-size: 0.72rem;
      color: #64748b;
    }

    .btn-download-bar {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 8px 16px;
      border-radius: 8px;
      background: linear-gradient(135deg, #22c55e, #16a34a);
      color: #fff;
      font-size: 0.82rem;
      font-weight: 700;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: opacity 0.18s, transform 0.18s;
      white-space: nowrap;
      flex-shrink: 0;
      box-shadow: 0 3px 10px rgba(34,197,94,0.35);
    }
    .btn-download-bar:hover { opacity: 0.88; transform: translateY(-1px); }

    /* ── PDF iframe ── */
    .viewer-frame {
      flex: 1;
      width: 100%;
      border: none;
      display: block;
      background: #1e2130;
    }

    /* ── Loading state ── */
    .viewer-loading {
      position: absolute;
      inset: 56px 0 0 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 16px;
      background: #0f1117;
      z-index: 5;
      pointer-events: none;
      transition: opacity 0.4s;
    }
    .viewer-loading.hidden { opacity: 0; }
    .spinner {
      width: 40px; height: 40px;
      border: 3px solid rgba(255,255,255,0.1);
      border-top-color: #22c55e;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .loading-text { font-size: 0.85rem; color: #64748b; }

    /* ── Mobile: stack controls ── */
    @media (max-width: 500px) {
      .viewer-bar { gap: 8px; padding: 0 10px; height: 52px; min-height: 52px; }
      .btn-back span { display: none; }
      .btn-download-bar span { display: none; }
    }
  </style>
</head>
<body>

  <!-- Top toolbar -->
  <div class="viewer-bar">
    <a href="<?= $backHref ?>" class="btn-back" title="Back to Library">
      <i class="fa-solid fa-arrow-left"></i>
      <span>Back</span>
    </a>
    <div class="viewer-divider"></div>
    <div class="viewer-meta">
      <div class="viewer-title"><?= $title ?></div>
      <div class="viewer-author"><?= $author ?></div>
    </div>
    <a href="<?= htmlspecialchars($dlHref, ENT_QUOTES, 'UTF-8') ?>" class="btn-download-bar" <?= $hasRemotePdf ? 'target="_blank" rel="noopener"' : 'download' ?> title="<?= $hasRemotePdf ? 'Open PDF Source' : 'Download PDF' ?>">
      <i class="fa-solid fa-download"></i>
      <span><?= $hasRemotePdf ? 'Open Source' : 'Download' ?></span>
    </a>
  </div>

  <!-- Loading indicator -->
  <div class="viewer-loading" id="loadingOverlay">
    <div class="spinner"></div>
    <span class="loading-text">Loading PDF…</span>
  </div>

  <!-- PDF iframe -->
  <iframe
    class="viewer-frame"
    id="pdfFrame"
    src="<?= htmlspecialchars($pdfSrc, ENT_QUOTES, 'UTF-8') ?>"
    title="<?= $title ?>"
    onload="document.getElementById('loadingOverlay').classList.add('hidden')"
  ></iframe>

</body>
</html>
