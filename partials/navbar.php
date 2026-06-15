<!-- ═══════════════════════════════════════════ NAVBAR ═══════════════════════ -->
<div class="top-ticker-bar">
  <div class="ticker-wrap">
    <span class="ticker-text" data-en="Welcome to SETEC Library! Discover a wide range of academic books, e-resources, and premium services. Happy reading!" data-km="សូមស្វាគមន៍មកកាន់បណ្ណាល័យ SETEC! ស្វែងរកសៀវភៅសិក្សា ធនធានអេឡិចត្រូនិច និងសេវាកម្មដ៏សំបូរបែប។ រីករាយការអាន!">✨ Welcome to SETEC Library! Discover a wide range of academic books, e-resources, and premium services. Happy reading!</span>
  </div>
</div>
<header class="navbar" id="navbar">
  <div class="container nav-inner">

    <!-- Logo -->
    <a href="index.php" class="logo" aria-label="SETEC Library Home">
      <img src="assets/images/logo.png" alt="SETEC Logo">
      <span>SETEC Library</span>
    </a>

    <!-- Desktop links -->
    <div class="nav-links">
      <a href="index.php" class="nav-link" data-en="Home" data-km="ទំព័រដើម">Home</a>

      <!-- Categories dropdown -->
      <div class="dropdown">
        <button class="nav-link" style="background:none;border:none;cursor:pointer" data-en="Categories ▾" data-km="ប្រភេទ ▾">
          Categories <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; margin-left: 2px;"></i>
        </button>
        <div class="dropdown-menu" id="catDropdown">
          <div style="padding:8px 12px;font-size:.8rem;color:var(--text-muted)">Loading…</div>
        </div>
      </div>

      <!-- Language Selector -->
      <div class="dropdown" id="langDropdown">
        <button class="nav-link" style="background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:6px">
          <i class="fa-solid fa-globe"></i> <span id="currentLangText">English</span> <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; margin-left: 2px;"></i>
        </button>
        <div class="dropdown-menu" style="min-width: 120px; right: 0; left: auto;">
          <a class="dropdown-item active" href="#" onclick="changeLang('en');return false" id="lang-opt-en">English</a>
          <a class="dropdown-item" href="#" onclick="changeLang('km');return false" id="lang-opt-km">ភាសាខ្មែរ</a>
        </div>
      </div>

      <!-- Theme Switcher -->
      <div class="theme-switcher">
        <button class="theme-btn" onclick="changeTheme('system')" id="theme-opt-system" title="System Theme">
          <i class="fa-solid fa-desktop"></i>
        </button>
        <button class="theme-btn" onclick="changeTheme('light')" id="theme-opt-light" title="Light Theme">
          <i class="fa-solid fa-sun"></i>
        </button>
        <button class="theme-btn" onclick="changeTheme('dark')" id="theme-opt-dark" title="Dark Theme">
          <i class="fa-solid fa-moon"></i>
        </button>
      </div>

      <!-- Sign In / Profile -->
      <div id="authContainer">
        <button class="btn-auth" id="authBtn" onclick="openAuth()">
          <i class="fa-solid fa-right-to-bracket"></i> <span data-en="Sign In" data-km="ចូល">Sign In</span>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Toggle Button -->
    <button class="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Toggle navigation menu">
      <i class="fa-solid fa-bars" id="mobileMenuIcon"></i>
    </button>

  </div>

  <!-- Mobile Dropdown Panel -->
  <div class="mobile-dropdown" id="mobileDropdown">
    <div class="mobile-dropdown-inner">
      <div class="mobile-nav-links">
        <a href="index.php" class="mobile-nav-link" onclick="toggleMobileMenu()" data-en="Home" data-km="ទំព័រដើម">Home</a>
        <div class="mobile-section-title" data-en="Categories" data-km="ប្រភេទ">Categories</div>
        <div class="mobile-cat-list" id="mobileCatDropdown">
          <div style="padding:8px 12px;font-size:.8rem;color:var(--text-muted)">Loading…</div>
        </div>
      </div>
      <div class="mobile-footer-actions">
        <div class="mobile-action-buttons" style="display: flex; flex-direction: column; gap: 14px; align-items: center; width: 100%;">
          <!-- Segmented Language Switcher -->
          <div class="mobile-lang-switch">
            <button class="lang-pill active" id="mobile-lang-en" onclick="changeLang('en')">English</button>
            <button class="lang-pill" id="mobile-lang-km" onclick="changeLang('km')">ខ្មែរ</button>
          </div>
          <!-- Theme Switcher (Mobile) -->
          <div class="theme-switcher">
            <button class="theme-btn" onclick="changeTheme('system')" id="mobile-theme-opt-system" title="System Theme">
              <i class="fa-solid fa-desktop"></i>
            </button>
            <button class="theme-btn" onclick="changeTheme('light')" id="mobile-theme-opt-light" title="Light Theme">
              <i class="fa-solid fa-sun"></i>
            </button>
            <button class="theme-btn" onclick="changeTheme('dark')" id="mobile-theme-opt-dark" title="Dark Theme">
              <i class="fa-solid fa-moon"></i>
            </button>
          </div>
        </div>
        <div id="mobileAuthContainer" style="width: 100%;">
          <button class="btn-auth w-full" id="mobileAuthBtn" onclick="openAuth()">
            <i class="fa-solid fa-right-to-bracket"></i> <span data-en="Sign In" data-km="ចូល">Sign In</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>
