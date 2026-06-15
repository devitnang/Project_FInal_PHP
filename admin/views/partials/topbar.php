<!-- Top Bar -->
<div class="topbar">
  <div style="display: flex; align-items: center; gap: 12px;">
    <button class="sidebar-toggle-btn" onclick="toggleSidebar(event)" aria-label="Toggle Menu">
      <i class="fa-solid fa-bars"></i>
    </button>
    <a href="../index.php" class="topbar-brand" aria-label="SETEC Library Home">
      <img src="<?= LOGO_PATH ?>" alt="SETEC Logo" class="topbar-logo">
      <span>SETEC</span>
    </a>
    <h2 id="pageTitle">Dashboard</h2>
  </div>
  
  <div class="topbar-right">
    <!-- Combined Profile Dropdown (Contains Language, Theme, View Site and Sign Out) -->
    <div class="profile-dropdown" id="profileDropdown">
      
      <!-- Toggle button -->
      <div class="profile-toggle" onclick="toggleProfileMenu(event)">
        <div class="profile-avatar">
          <i class="fa-solid fa-user-tie"></i>
        </div>
        <div class="profile-info">
          <span class="profile-name"><?= htmlspecialchars($username) ?></span>
          <span class="profile-role" data-admin-i18n="administrator">Administrator</span>
        </div>
        <i class="fa-solid fa-chevron-down profile-chevron"></i>
      </div>
      
      <!-- Dropdown Menu -->
      <div class="profile-menu" id="profileMenu">
        
        <!-- Header Info -->
        <div class="profile-header">
          <p class="profile-user-name"><?= htmlspecialchars($username) ?></p>
          <p class="profile-user-email"><?= htmlspecialchars($email) ?></p>
        </div>
        
        <div class="profile-divider"></div>

        <!-- View Site -->
        <a href="../index.php" class="profile-item" target="_blank" style="text-decoration: none;">
          <i class="fa-solid fa-arrow-up-right-from-square"></i>
          <span data-admin-i18n="viewSite">View Site</span>
        </a>

        <div class="profile-divider"></div>

        <!-- Language Switcher inline row -->
        <div class="profile-setting-row">
          <span class="setting-label">
            <i class="fa-solid fa-globe"></i> Language
          </span>
          <div class="profile-ctrl-group">
            <button class="profile-ctrl-btn active" data-admin-lang-btn="en" onclick="adminToggleLang('en')" title="English">EN</button>
            <button class="profile-ctrl-btn" data-admin-lang-btn="km" onclick="adminToggleLang('km')" title="ភាសាខ្មែរ">ខ្មែរ</button>
          </div>
        </div>

        <!-- Theme Switcher inline row -->
        <div class="profile-setting-row">
          <span class="setting-label">
            <i class="fa-solid fa-circle-half-stroke"></i> Theme
          </span>
          <div class="profile-ctrl-group">
            <button class="profile-ctrl-btn active" data-admin-theme-btn="light" onclick="adminToggleTheme('light')" title="Light Mode">Light</button>
            <button class="profile-ctrl-btn" data-admin-theme-btn="dark" onclick="adminToggleTheme('dark')" title="Dark Mode">Dark</button>
          </div>
        </div>

        <div class="profile-divider"></div>

        <!-- Sign Out -->
        <a href="#" class="profile-item text-red" onclick="event.preventDefault(); fetch('<?= API_BASE ?>/auth.php?action=logout').then(() => { window.location.href = '../index.php'; });">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span data-admin-i18n="signOut">Sign out</span>
        </a>

      </div>
    </div>
  </div>
</div>
