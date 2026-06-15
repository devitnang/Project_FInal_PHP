<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= ADMIN_TITLE ?></title>
  <link rel="icon" type="image/png" href="<?= LOGO_PATH ?>">
  <!-- Anti-flash: apply saved theme immediately before CSS loads -->
  <script>
    (function(){
      var t = localStorage.getItem('admin-theme') || 'light';
      document.documentElement.setAttribute('data-admin-theme', t);
    })();
  </script>
  <link rel="stylesheet" href="<?= ASSETS_PATH ?>css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- ════════════════════════════════════ ADMIN UI ════════════════════════════ -->
<div class="admin-wrap">

  <!-- Sidebar overlay for mobile -->
  <div class="sidebar-overlay" onclick="closeSidebar()" id="sidebarOverlay"></div>

  <!-- SIDEBAR -->
  <?php View::render('partials.sidebar', ['username' => $username, 'email' => $email]); ?>

  <!-- MAIN -->
  <div class="admin-main">

    <!-- TOP BAR -->
    <?php View::render('partials.topbar', ['username' => $username, 'email' => $email]); ?>

    <!-- CONTENT -->
    <div class="content" id="mainContent">
      <!-- Injected by JS show() -->
    </div>
  </div>

</div>

<!-- ═══════════════════════════════════ MODALS ════════════════════════════════ -->
<?php View::render('partials.modals'); ?>

<!-- ═══════════════════════════════════ SCRIPTS ═══════════════════════════════ -->
<script src="<?= ASSETS_PATH ?>js/app.js"></script>
<script src="<?= ASSETS_PATH ?>js/sort.js"></script>
<script src="<?= ASSETS_PATH ?>js/dashboard.js"></script>
<script src="<?= ASSETS_PATH ?>js/books.js"></script>
<script src="<?= ASSETS_PATH ?>js/categories.js"></script>
<script src="<?= ASSETS_PATH ?>js/users.js"></script>
<script src="<?= ASSETS_PATH ?>js/slides.js"></script>
<script src="<?= ASSETS_PATH ?>js/footer.js"></script>

<script>
  // ── Initialize ──────────────────────────────────────────────────────────────
  show('dashboard');
</script>

</body>
</html>
