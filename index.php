<?php
/**
 * SETEC Library — User Home Page
 *
 * This file serves as the main entry point.
 * All UI sections are loaded from the partials/ directory.
 */
session_start();
$user     = $_SESSION['user'] ?? null;
$openAuth = isset($_GET['auth']) && $_GET['auth'] === '1' && !$user;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light" data-lang="en">
<head>
  <?php include __DIR__ . '/partials/head.php'; ?>
</head>
<body>

  <!-- Premium preloader overlay -->
  <div id="preloader" class="preloader">
    <div class="preloader-bg-blobs">
      <div class="blob blob-1"></div>
      <div class="blob blob-2"></div>
    </div>
    <div class="preloader-content">
      <div class="preloader-logo-wrapper">
        <div class="logo-glow"></div>
        <img src="assets/images/logo.png" alt="SETEC Logo" class="preloader-logo">
      </div>
      <h1 class="preloader-title">
        <span class="char" style="animation-delay: 0.05s">S</span>
        <span class="char" style="animation-delay: 0.1s">E</span>
        <span class="char" style="animation-delay: 0.15s">T</span>
        <span class="char" style="animation-delay: 0.2s">E</span>
        <span class="char" style="animation-delay: 0.25s">C</span>
        <span class="char" style="animation-delay: 0.3s">&nbsp;</span>
        <span class="char" style="animation-delay: 0.35s">L</span>
        <span class="char" style="animation-delay: 0.4s">i</span>
        <span class="char" style="animation-delay: 0.45s">b</span>
        <span class="char" style="animation-delay: 0.5s">r</span>
        <span class="char" style="animation-delay: 0.55s">a</span>
        <span class="char" style="animation-delay: 0.6s">r</span>
        <span class="char" style="animation-delay: 0.65s">y</span>
      </h1>
      <p class="preloader-subtitle" data-en="Excellent Tertiary Education" data-km="គ្រឹះស្ថានឧត្តមសិក្សាឈានមុខគេ">Excellent Tertiary Education</p>
      <div class="preloader-progress-container">
        <div class="preloader-progress-track">
          <div class="preloader-progress-bar" id="preloaderProgressBar"></div>
        </div>
        <div class="preloader-percentage" id="preloaderPercentage">0%</div>
      </div>
    </div>
    <script>
      (function() {
        const savedLang = localStorage.getItem('lang') || 'en';
        if (savedLang === 'km') {
          const subtitle = document.querySelector('.preloader-subtitle');
          if (subtitle) {
            subtitle.textContent = subtitle.getAttribute('data-km') || subtitle.textContent;
          }
        }
      })();
    </script>
  </div>


  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <?php include __DIR__ . '/partials/slideshow.php'; ?>

  <?php include __DIR__ . '/partials/search.php'; ?>

  <?php include __DIR__ . '/partials/books.php'; ?>

  <?php include __DIR__ . '/partials/footer.php'; ?>

  <?php include __DIR__ . '/partials/modals.php'; ?>

  <?php include __DIR__ . '/partials/scripts.php'; ?>

</body>
</html>
