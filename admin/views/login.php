<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= ADMIN_TITLE ?></title>
  <link rel="icon" type="image/png" href="<?= LOGO_PATH ?>">
  <!-- Google Font: Outfit -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= ASSETS_PATH ?>css/admin.css">
  
  <style>
    /* Reset body defaults for split login */
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      font-family: 'Outfit', sans-serif;
      background: #fafafa;
    }

    /* Split Container Elegant Entrance Animation */
    .split-login-container {
      display: flex;
      min-height: 100vh;
      width: 100%;
      overflow: hidden;
      background-color: #ffffff;
      opacity: 0;
      transform: scale(0.94); /* More pronounced scale-down to emphasize the entrance */
      animation: pageReveal 1.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; /* Longer duration for rich animation */
    }

    @keyframes pageReveal {
      from {
        opacity: 0;
        transform: scale(0.94);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    /* Left Panel: Dynamic Slideshow Container */
    .login-left-panel {
      position: relative;
      width: 55%;
      height: 100vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      background-color: #0f172a;
    }

    .login-slideshow {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
    }

    .login-slide {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      z-index: 1;
      display: flex;
      align-items: flex-end;
      padding: 120px 60px;
      box-sizing: border-box;
      transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .login-slide.active {
      opacity: 1;
      z-index: 2;
    }

    .slide-bg {
      position: absolute;
      inset: 0;
      background-size: cover;
      background-position: center;
      transition: transform 8s ease-out;
      transform: scale(1);
    }

    .login-slide.active .slide-bg {
      transform: scale(1.08); /* Slow Ken Burns zoom effect */
    }

    /* Translucent overlay for slide readability */
    .slide-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(13, 148, 136, 0.5) 100%);
      z-index: 2;
    }

    /* Interactive overlay layer (stays on top of slides) */
    .left-content-overlay {
      position: relative;
      z-index: 10;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      pointer-events: none; /* Let pointer events pass to slideshow dots */
      padding: 60px;
      box-sizing: border-box;
      width: 100%;
    }

    .brand-badge {
      display: flex;
      align-items: center;
      gap: 12px;
      opacity: 0;
      transform: translateX(-30px);
      animation: slideRight 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
      pointer-events: auto;
    }

    .brand-badge img {
      height: 44px;
      width: auto;
      filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.3));
    }

    .brand-badge span {
      font-weight: 700;
      font-size: 1.15rem;
      letter-spacing: 0.05em;
      color: #ffffff;
      text-transform: uppercase;
    }

    /* Glassmorphism Text Card inside Slides */
    .slide-text-card {
      position: relative;
      z-index: 3;
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(24px);
      -webkit-backdrop-filter: blur(24px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 24px;
      padding: 32px;
      width: 100%;
      max-width: 520px;
      box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.2);
      margin-bottom: 20px;
      transform: translateY(30px); /* Larger offset for noticeability */
      opacity: 0;
      transition: all 1s cubic-bezier(0.16, 1, 0.3, 1) 0.4s;
      pointer-events: auto;
    }

    .login-slide.active .slide-text-card {
      transform: translateY(0);
      opacity: 1;
    }

    .slide-tag {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 600;
      color: #99f6e4;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 12px;
      background: rgba(153, 246, 228, 0.18);
      padding: 4px 10px;
      border-radius: 6px;
    }

    .slide-title {
      font-size: 2.3rem;
      font-weight: 700;
      line-height: 1.25;
      margin: 0 0 12px 0;
      color: #ffffff;
      letter-spacing: -0.01em;
    }

    .slide-desc {
      font-size: 0.95rem;
      line-height: 1.55;
      color: rgba(241, 245, 249, 0.9);
      margin: 0;
    }

    /* Footer Row */
    .left-footer-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      pointer-events: auto;
    }

    .left-footer-text {
      font-size: 0.85rem;
      color: rgba(241, 245, 249, 0.6);
      opacity: 0;
      animation: fadeIn 1.2s ease-out 0.8s forwards;
    }

    /* Slideshow Dots indicators */
    .slideshow-dots {
      display: flex;
      gap: 8px;
    }

    .slideshow-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      border: none;
      cursor: pointer;
      padding: 0;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .slideshow-dot.active {
      background: #99f6e4;
      width: 24px;
      border-radius: 4px;
    }

    /* Right Panel: Clean White Form */
    .login-right-panel {
      width: 45%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
      background-color: #ffffff;
      position: relative;
    }

    .right-content-wrapper {
      width: 100%;
      max-width: 400px;
      display: flex;
      flex-direction: column;
    }

    /* Staggered CSS Entrance Keyframes & Delays for the Login Inputs */
    .anim-fade-up-1 {
      opacity: 0;
      transform: translateY(35px);
      animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.25s forwards;
    }

    .anim-fade-up-2 {
      opacity: 0;
      transform: translateY(30px);
      animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.4s forwards;
    }

    .anim-fade-up-3 {
      opacity: 0;
      transform: translateY(30px);
      animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.55s forwards;
    }

    .anim-fade-up-4 {
      opacity: 0;
      transform: translateY(30px);
      animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.7s forwards;
    }

    .anim-fade-in-5 {
      opacity: 0;
      animation: fadeIn 1.2s ease-out 0.9s forwards;
    }

    /* Language Switcher Button Group */
    .login-lang-wrapper {
      position: absolute;
      top: 40px;
      right: 40px;
      display: flex;
      gap: 4px;
      background: #f1f5f9;
      padding: 3px;
      border-radius: 10px;
      z-index: 100;
      opacity: 0;
      animation: fadeIn 1s ease-out 0.8s forwards;
    }

    .login-lang-btn {
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 0.78rem;
      font-weight: 600;
      color: #64748b;
      cursor: pointer;
      border: none;
      background: none;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      outline: none;
      font-family: 'Outfit', sans-serif;
    }

    .login-lang-btn.active {
      background: #ffffff;
      color: #00A651;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .login-lang-btn:hover:not(.active) {
      color: #0f172a;
    }

    /* Top Logo Header - Visible on Mobile only */
    .mobile-logo-header {
      display: none;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-bottom: 36px;
    }

    .mobile-logo-header img {
      height: 40px;
      width: auto;
    }

    .mobile-logo-header h3 {
      font-size: 1.35rem;
      color: #0f172a;
      font-weight: 700;
      margin: 0;
    }

    .mobile-logo-header span {
      font-size: 0.75rem;
      color: #00A651;
      font-weight: 600;
      text-transform: uppercase;
      background: #E6F7EE;
      padding: 3px 8px;
      border-radius: 6px;
    }

    .login-header {
      margin-bottom: 36px;
    }

    .welcome-title {
      font-size: 2.25rem;
      font-weight: 700;
      color: #0f172a;
      letter-spacing: -0.02em;
      margin: 0 0 8px 0;
    }

    .welcome-subtitle {
      font-size: 0.95rem;
      color: #64748b;
      margin: 0;
      line-height: 1.5;
    }

    /* Form and Fields */
    .login-form-wrapper {
      display: flex;
      flex-direction: column;
      gap: 22px;
    }

    .input-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .input-group label {
      font-size: 0.8rem;
      font-weight: 600;
      color: #475569;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 16px;
      color: #94a3b8;
      font-size: 1.05rem;
      transition: color 0.25s ease;
      pointer-events: none;
    }

    .inp {
      width: 100%;
      padding: 13px 16px 13px 46px;
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      font-size: 0.95rem;
      outline: none;
      background: #f8fafc;
      color: #0f172a;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
    }

    .inp:focus {
      border-color: #00A651;
      background: #ffffff;
      box-shadow: 0 0 0 4px rgba(0, 166, 81, 0.08), 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .inp:focus + .input-icon {
      color: #00A651;
    }

    .password-toggle {
      position: absolute;
      right: 16px;
      color: #94a3b8;
      cursor: pointer;
      padding: 6px;
      font-size: 1.05rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s ease;
    }

    .password-toggle:hover {
      color: #00A651;
    }

    /* Premium Gradient Green Button */
    .btn-login {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #00A651 0%, #007A3D 100%);
      color: #ffffff;
      border: none;
      border-radius: 12px;
      font-size: 0.975rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 4px 18px rgba(0, 166, 81, 0.25);
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      cursor: pointer;
      margin-top: 10px;
    }

    .btn-login:hover {
      background: linear-gradient(135deg, #00C853 0%, #008E44 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 166, 81, 0.35);
    }

    .btn-login:active {
      transform: translateY(0);
      box-shadow: 0 4px 12px rgba(0, 166, 81, 0.2);
    }

    .btn-login:disabled {
      background: #cbd5e1;
      color: #94a3b8;
      cursor: not-allowed;
      box-shadow: none;
      transform: none;
    }

    .spinner {
      width: 20px;
      height: 20px;
      border: 2.5px solid rgba(255, 255, 255, 0.3);
      border-top-color: #ffffff;
      border-radius: 50%;
      animation: spin 0.6s linear infinite;
    }

    .login-err {
      display: none;
      align-items: center;
      gap: 10px;
      color: #ef4444;
      background: #fef2f2;
      border: 1px solid #fee2e2;
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 0.85rem;
      font-weight: 500;
      margin-top: 6px;
      animation: errShake 0.4s ease;
    }

    .login-err.show {
      display: flex;
    }

    .right-footer {
      margin-top: 40px;
      text-align: center;
      font-size: 0.85rem;
      color: #94a3b8;
    }

    /* Core Keyframe Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideRight {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    @keyframes errShake {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-6px); }
      40%, 80% { transform: translateX(6px); }
    }

    /* Responsive Breakdown */
    @media (max-width: 991px) {
      .login-left-panel {
        display: none;
      }
      .login-right-panel {
        width: 100%;
        padding: 40px 24px 30px 24px;
        background: radial-gradient(circle at top, #f8fafc 0%, #ffffff 80%);
      }
      .login-lang-wrapper {
        top: 20px;
        right: 20px;
      }
      .mobile-logo-header {
        display: flex;
      }
      .welcome-title {
        font-size: 1.95rem;
        text-align: center;
      }
      .welcome-subtitle {
        text-align: center;
      }
      .right-content-wrapper {
        max-width: 400px;
      }
    }
  </style>
</head>
<body>

<!-- ════════════════════════════════════ SPLIT LOGIN PAGE ══════════════════════════ -->
<div class="split-login-container">
  
  <!-- Left Side: Interactive Dynamic Slideshow -->
  <div class="login-left-panel">
    
    <!-- Slideshow container -->
    <div class="login-slideshow" id="loginSlideshow">
      <!-- Fallback static slide (shown initially or if slides API has no content) -->
      <div class="login-slide active" id="fallbackSlide">
        <div class="slide-bg" style="background-image: url('../assets/images/login_bg.png');"></div>
        <div class="slide-overlay"></div>
        <div class="slide-text-card">
          <span class="slide-tag" data-login-i18n="featuredResource">Featured Resource</span>
          <h2 class="slide-title" data-login-i18n="fallbackTitle">Unlock Knowledge.<br>Empower Innovation.</h2>
          <p class="slide-desc" data-login-i18n="fallbackDesc">
            Welcome to the library administrative command center. Oversee the catalog, analyze system stats, and configure appearances dynamically.
          </p>
        </div>
      </div>
    </div>

    <!-- UI Overlay layer (logo, footer and dots remain static on top) -->
    <div class="left-content-overlay">
      <!-- Brand Logo Badge -->
      <div class="brand-badge">
        <img src="<?= LOGO_PATH ?>" alt="SETEC Logo">
        <span>SETEC Library</span>
      </div>
      
      <!-- Footer & Dots navigation -->
      <div class="left-footer-row">
        <!-- Copyright -->
        <div class="left-footer-text">
          <p>© <?= date('Y') ?> SETEC Institute. All rights reserved.</p>
        </div>
        
        <!-- Dots Container -->
        <div class="slideshow-dots" id="slideshowDots">
          <button class="slideshow-dot active"></button>
        </div>
      </div>
    </div>

  </div>

  <!-- Right Side: Clean White Login Form -->
  <div class="login-right-panel">
    
    <!-- Language Toggle Switcher -->
    <div class="login-lang-wrapper">
      <button class="login-lang-btn active" id="lang-btn-en" onclick="changeLoginLang('en')">EN</button>
      <button class="login-lang-btn" id="lang-btn-km" onclick="changeLoginLang('km')">ខ្មែរ</button>
    </div>

    <div class="right-content-wrapper">
      
      <!-- Mobile brand header (Hidden on desktop) -->
      <div class="mobile-logo-header">
        <img src="<?= LOGO_PATH ?>" alt="SETEC Logo">
        <div>
          <h3>SETEC Library</h3>
          <span>Admin Portal</span>
        </div>
      </div>

      <!-- Main Welcome header -->
      <div class="login-header anim-fade-up-1">
        <h2 class="welcome-title" data-login-i18n="welcomeTitle">Welcome Back</h2>
        <p class="welcome-subtitle" data-login-i18n="welcomeSubtitle">Enter your admin credentials to access your workspace.</p>
      </div>

      <!-- Main Login Form -->
      <div class="login-form-wrapper">
        
        <div class="input-group anim-fade-up-2">
          <label for="ladmin" data-login-i18n="labelAdmin">Email or Username</label>
          <div class="input-wrapper">
            <i class="fa-regular fa-user input-icon"></i>
            <input type="text" class="inp" id="ladmin" placeholder="Enter username or email" autofocus>
          </div>
        </div>

        <div class="input-group anim-fade-up-3">
          <label for="lpass" data-login-i18n="labelPass">Password</label>
          <div class="input-wrapper">
            <i class="fa-regular fa-lock input-icon"></i>
            <input type="password" class="inp" id="lpass" placeholder="••••••••" onkeydown="if(event.key==='Enter')adminLogin()">
            <span class="password-toggle" onclick="togglePasswordVisibility()">
              <i class="fa-regular fa-eye" id="eyeIcon"></i>
            </span>
          </div>
        </div>

        <button class="btn-login anim-fade-up-4" id="btnLogin" onclick="adminLogin()">
          <span class="btn-text" id="btnTextSpan">Sign In <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i></span>
          <span class="spinner" id="btnSpinner" style="display: none;"></span>
        </button>

        <div class="login-err" id="lerr">
          <i class="fa-solid fa-circle-exclamation"></i>
          <span id="lerrText"></span>
        </div>

      </div>

      <!-- Form Footer -->
      <div class="right-footer anim-fade-in-5">
        <p data-login-i18n="supportText">If you're having issues logging in, please contact the IT Support administrator.</p>
      </div>

    </div>
  </div>

</div>

<?php View::render('components.toast'); ?>

<script>
// Translation dictionaries
const LOGIN_TRANSLATIONS = {
  en: {
    welcomeTitle: "Welcome Back",
    welcomeSubtitle: "Enter your admin credentials to access your workspace.",
    labelAdmin: "Email or Username",
    placeholderAdmin: "Enter username or email",
    labelPass: "Password",
    btnSignIn: "Sign In",
    supportText: "If you're having issues logging in, please contact the IT Support administrator.",
    featuredResource: "Featured Resource",
    fallbackTitle: "Unlock Knowledge.<br>Empower Innovation.",
    fallbackDesc: "Welcome to the library administrative command center. Oversee the catalog, analyze system stats, and configure appearances dynamically.",
    errEmpty: "Please enter both email/username and password",
    errAccess: "Admin access required",
    errFail: "Login failed or invalid credentials",
    errInvalid: "Invalid username/email or password"
  },
  km: {
    welcomeTitle: "សូមស្វាគមន៍សារជាថ្មី",
    welcomeSubtitle: "បញ្ចូលព័ត៌មានសម្ងាត់របស់អ្នកដើម្បីចូលទៅកាន់ផ្ទាំងគ្រប់គ្រង។",
    labelAdmin: "អ៊ីមែល ឬ ឈ្មោះអ្នកប្រើប្រាស់",
    placeholderAdmin: "បញ្ចូលឈ្មោះអ្នកប្រើប្រាស់ ឬអ៊ីមែល",
    labelPass: "ពាក្យសម្ងាត់",
    btnSignIn: "ចូលប្រព័ន្ធ",
    supportText: "ប្រសិនបើអ្នកមានបញ្ហាក្នុងការចូល សូមទាក់ទងអ្នកគ្រប់គ្រងប្រព័ន្ធ IT។",
    featuredResource: "ធនធានពិសេស",
    fallbackTitle: "បើកបង្ហាញចំណេះដឹង។<br>ជំរុញនវានុវត្តន៍។",
    fallbackDesc: "សូមស្វាគមន៍មកកាន់មជ្ឈមណ្ឌលបញ្ជាការរដ្ឋបាលបណ្ណាល័យ។ គ្រប់គ្រងកាតាឡុក វិភាគស្ថិតិប្រព័ន្ធ និងកំណត់រូបរាងយ៉ាងរស់រវើក។",
    errEmpty: "សូមបញ្ចូលទាំងអ៊ីមែល/ឈ្មោះអ្នកប្រើប្រាស់ និងពាក្យសម្ងាត់",
    errAccess: "តម្រូវឱ្យមានសិទ្ធិជាអ្នកគ្រប់គ្រង (Admin)",
    errFail: "ការចូលប្រព័ន្ធបានបរាជ័យ ឬព័ត៌មានមិនត្រឹមត្រូវ",
    errInvalid: "អ៊ីមែល ឈ្មោះអ្នកប្រើប្រាស់ ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ"
  }
};

let currentSlideIdx = 0;
let slideInterval;
let loginSlides = [];
let currentLoginLang = localStorage.getItem('admin-lang') || 'en';

// Initialize dynamic slideshow and language preferences on page load
document.addEventListener('DOMContentLoaded', () => {
  // Apply language settings
  applyLoginLang(currentLoginLang);
  initLoginSlideshow();
});

function applyLoginLang(lang) {
  currentLoginLang = lang;
  localStorage.setItem('admin-lang', lang);
  
  const t = LOGIN_TRANSLATIONS[lang] || LOGIN_TRANSLATIONS['en'];
  
  // Translate static text elements with data-login-i18n attributes
  document.querySelectorAll('[data-login-i18n]').forEach(el => {
    const key = el.getAttribute('data-login-i18n');
    if (t[key]) {
      el.innerHTML = t[key]; // Allow HTML contents (e.g. <br>)
    }
  });
  
  // Translate input placeholders
  const adminInput = document.getElementById('ladmin');
  if (adminInput) adminInput.placeholder = t.placeholderAdmin;
  
  // Translate sign-in button text (keep the arrow icon)
  const btnTextSpan = document.getElementById('btnTextSpan');
  if (btnTextSpan) {
    btnTextSpan.innerHTML = `${t.btnSignIn} <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>`;
  }
  
  // Update active language toggle button UI
  document.querySelectorAll('.login-lang-btn').forEach(btn => {
    btn.classList.toggle('active', btn.id === `lang-btn-${lang}`);
  });
  
  // Re-render slideshow elements with the new translation
  if (loginSlides && loginSlides.length > 0) {
    renderLoginSlides();
  } else {
    renderFallbackSlide();
  }
}

function changeLoginLang(lang) {
  applyLoginLang(lang);
}

async function initLoginSlideshow() {
  try {
    const res = await fetch('<?= API_BASE ?>/slides.php?type=admin');
    const data = await res.json();
    
    if (data.slides && data.slides.length > 0) {
      loginSlides = data.slides;
      renderLoginSlides();
      startSlideTimer();
    } else {
      loginSlides = [];
      renderFallbackSlide();
    }
  } catch (error) {
    console.error('Failed to load login slideshow:', error);
    loginSlides = [];
    renderFallbackSlide();
  }
}

function renderLoginSlides() {
  const container = document.getElementById('loginSlideshow');
  const dotsContainer = document.getElementById('slideshowDots');
  const t = LOGIN_TRANSLATIONS[currentLoginLang] || LOGIN_TRANSLATIONS['en'];
  
  if (loginSlides.length === 0) {
    renderFallbackSlide();
    return;
  }
  
  const previousActiveIdx = currentSlideIdx;
  
  container.innerHTML = '';
  dotsContainer.innerHTML = '';
  
  loginSlides.forEach((slide, idx) => {
    // Fetch Title and Subtitle based on admin panel language preferences
    const title = currentLoginLang === 'km' ? (slide.title_km || slide.title_en) : slide.title_en;
    const subtitle = currentLoginLang === 'km' ? (slide.subtitle_km || slide.subtitle_en) : slide.subtitle_en;
    
    // Dynamic image resolution with fallback to high-quality 3D render
    const imgUrl = slide.image ? `../uploads/slides/${slide.image}` : '../assets/images/login_bg.png';
    const isActive = idx === previousActiveIdx;
    const activeClass = isActive ? 'active' : '';
    
    const slideHtml = `
      <div class="login-slide ${activeClass}" data-slide-index="${idx}">
        <div class="slide-bg" style="background-image: url('${imgUrl}');"></div>
        <div class="slide-overlay"></div>
        <div class="slide-text-card">
          <span class="slide-tag">${t.featuredResource}</span>
          <h2 class="slide-title">${esc(title)}</h2>
          <p class="slide-desc">${esc(subtitle)}</p>
        </div>
      </div>
    `;
    
    container.insertAdjacentHTML('beforeend', slideHtml);
    
    const dotHtml = `
      <button class="slideshow-dot ${isActive ? 'active' : ''}" onclick="goToLoginSlide(${idx})" aria-label="Go to slide ${idx + 1}"></button>
    `;
    dotsContainer.insertAdjacentHTML('beforeend', dotHtml);
  });
}

function renderFallbackSlide() {
  const container = document.getElementById('loginSlideshow');
  const dotsContainer = document.getElementById('slideshowDots');
  const t = LOGIN_TRANSLATIONS[currentLoginLang] || LOGIN_TRANSLATIONS['en'];
  
  container.innerHTML = `
    <div class="login-slide active" id="fallbackSlide">
      <div class="slide-bg" style="background-image: url('../assets/images/login_bg.png');"></div>
      <div class="slide-overlay"></div>
      <div class="slide-text-card">
        <span class="slide-tag">${t.featuredResource}</span>
        <h2 class="slide-title">${t.fallbackTitle}</h2>
        <p class="slide-desc">${t.fallbackDesc}</p>
      </div>
    </div>
  `;
  
  dotsContainer.innerHTML = '<button class="slideshow-dot active"></button>';
}

function startSlideTimer() {
  clearInterval(slideInterval);
  if (loginSlides.length <= 1) return;
  
  slideInterval = setInterval(() => {
    const nextIdx = (currentSlideIdx + 1) % loginSlides.length;
    goToLoginSlide(nextIdx);
  }, 6000);
}

function goToLoginSlide(index) {
  if (loginSlides.length === 0) return;
  
  currentSlideIdx = index;
  
  const slides = document.querySelectorAll('.login-slide');
  const dots = document.querySelectorAll('.slideshow-dot');
  
  slides.forEach((slide, idx) => {
    if (idx === index) {
      slide.classList.add('active');
    } else {
      slide.classList.remove('active');
    }
  });
  
  dots.forEach((dot, idx) => {
    if (idx === index) {
      dot.classList.add('active');
    } else {
      dot.classList.remove('active');
    }
  });
  
  startSlideTimer(); // Reset auto timer duration on user interaction
}

// Escapes special HTML characters
function esc(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function togglePasswordVisibility() {
  const passInput = document.getElementById('lpass');
  const eyeIcon = document.getElementById('eyeIcon');
  if (passInput.type === 'password') {
    passInput.type = 'text';
    eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    passInput.type = 'password';
    eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
  }
}

async function adminLogin(){
  const emailInput = document.getElementById('ladmin');
  const passInput = document.getElementById('lpass');
  const btn = document.getElementById('btnLogin');
  const spinner = document.getElementById('btnSpinner');
  const btnText = btn.querySelector('.btn-text');
  
  const email = emailInput.value.trim();
  const pass = passInput.value;
  const t = LOGIN_TRANSLATIONS[currentLoginLang] || LOGIN_TRANSLATIONS['en'];
  
  if(!email||!pass){
    showError(t.errEmpty);
    return;
  }
  
  hideError();
  setLoadingState(true);
  
  try{
    const r=await fetch('<?= API_BASE ?>/auth.php?action=login',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify({email,password:pass})
    });
    const d=await r.json();
    if(!r.ok) {
      if (d.error === 'Invalid credentials') {
        throw new Error('Invalid credentials');
      }
      throw new Error(d.error||'Login failed');
    }
    if(d.user.role!=='admin') throw new Error('Admin access required');
    location.reload();
  }catch(e){
    let displayErr = e.message;
    if (e.message === 'Admin access required') {
      displayErr = t.errAccess;
    } else if (e.message === 'Login failed' || e.message === 'Invalid credentials') {
      displayErr = t.errInvalid;
    }
    showError(displayErr);
    setLoadingState(false);
  }
}

function setLoadingState(loading) {
  const emailInput = document.getElementById('ladmin');
  const passInput = document.getElementById('lpass');
  const btn = document.getElementById('btnLogin');
  const spinner = document.getElementById('btnSpinner');
  const btnText = btn.querySelector('.btn-text');

  if (loading) {
    btn.disabled = true;
    emailInput.disabled = true;
    passInput.disabled = true;
    btnText.style.display = 'none';
    spinner.style.display = 'inline-block';
  } else {
    btn.disabled = false;
    emailInput.disabled = false;
    passInput.disabled = false;
    btnText.style.display = 'inline-flex';
    spinner.style.display = 'none';
  }
}

function showError(msg) {
  const err = document.getElementById('lerr');
  const errText = document.getElementById('lerrText');
  errText.textContent = msg;
  err.classList.add('show');
  
  // Quick shake animation on error
  err.style.animation = 'none';
  err.offsetHeight; // trigger reflow
  err.style.animation = null; 
}

function hideError() {
  const err = document.getElementById('lerr');
  err.classList.remove('show');
}
</script>

</body>
</html>
