<!-- Sidebar Navigation -->
<aside class="sidebar">
  <div class="sb-logo">
    <img src="<?= LOGO_PATH ?>" alt="SETEC">
    <div>SETEC Library<br><small data-admin-i18n="adminPanel">Admin Panel</small></div>
  </div>
  <nav class="sb-nav">
    <div class="sb-section" data-admin-i18n="overview">Overview</div>

    <div class="sb-item active" onclick="show('dashboard')" id="nav-dashboard">
      <span class="ic"><i class="fa-solid fa-chart-line"></i></span>
      <span data-admin-i18n="dashboard">Dashboard</span>
    </div>

    <div class="sb-section" data-admin-i18n="management">Management</div>

    <!-- Library Catalog Dropdown -->
    <div class="sb-dropdown" id="dd-catalog">
      <div class="sb-item sb-dropdown-toggle" onclick="toggleSidebarDropdown('dd-catalog')">
        <span class="ic"><i class="fa-solid fa-book-open"></i></span>
        <span data-admin-i18n="catalog">Catalog</span>
        <span class="chevron"><i class="fa-solid fa-chevron-right"></i></span>
      </div>
      <div class="sb-dropdown-menu">
        <div class="sb-item" onclick="show('books')" id="nav-books">
          <span class="ic"><i class="fa-solid fa-book"></i></span>
          <span data-admin-i18n="books">Books</span>
        </div>
        <div class="sb-item" onclick="show('categories')" id="nav-categories">
          <span class="ic"><i class="fa-solid fa-layer-group"></i></span>
          <span data-admin-i18n="categories">Categories</span>
        </div>
      </div>
    </div>

    <!-- Users Direct Link -->
    <div class="sb-item" onclick="show('users')" id="nav-users">
      <span class="ic"><i class="fa-solid fa-users"></i></span>
      <span data-admin-i18n="users">Users</span>
    </div>

    <div class="sb-section" data-admin-i18n="appearanceSettings">Appearance Settings</div>

    <!-- Appearance Dropdown -->
    <div class="sb-dropdown" id="dd-appearance">
      <div class="sb-item sb-dropdown-toggle" onclick="toggleSidebarDropdown('dd-appearance')">
        <span class="ic"><i class="fa-solid fa-palette"></i></span>
        <span data-admin-i18n="appearance">Appearance</span>
        <span class="chevron"><i class="fa-solid fa-chevron-right"></i></span>
      </div>
      <div class="sb-dropdown-menu">
        <div class="sb-item" onclick="show('slides')" id="nav-slides">
          <span class="ic"><i class="fa-solid fa-images"></i></span>
          <span data-admin-i18n="slides">Slideshow</span>
        </div>
        <div class="sb-item" onclick="show('footer')" id="nav-footer">
          <span class="ic"><i class="fa-solid fa-sliders"></i></span>
          <span data-admin-i18n="footer">Footer Settings</span>
        </div>
      </div>
    </div>
  </nav>
</aside>
