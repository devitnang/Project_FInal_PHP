<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SETEC Library — Excellent Tertiary Education</title>
<meta name="description" content="SETEC Library — discover and download academic books for free.">
<link rel="icon" type="image/png" href="assets/images/logo.png">

<script>
  (function() {
    // Prevent theme flickering by applying theme instantly before body renders
    const savedTheme = localStorage.getItem('theme') || 'system';
    let resolvedTheme = savedTheme;
    if (savedTheme === 'system') {
      resolvedTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    document.documentElement.setAttribute('data-theme', resolvedTheme);
    
    // Set active language
    const savedLang = localStorage.getItem('lang') || 'en';
    document.documentElement.setAttribute('data-lang', savedLang);

    // Immediate scroll lock for preloader
    document.documentElement.classList.add('preloader-active');
  })();
</script>

<link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">

<style>
  /* Inline overrides for index page only */
  .nav-links { gap: 2px; }
  #booksSection { padding-top: 8px; }

  /* Preloader Styles */
  html.preloader-active,
  html.preloader-active body {
    overflow: hidden !important;
    height: 100% !important;
    width: 100% !important;
    position: fixed !important;
  }

  .preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: var(--bg);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 999999;
    overflow: hidden;
    transition: opacity 0.8s cubic-bezier(0.77, 0, 0.175, 1), visibility 0.8s;
  }

  .preloader.fade-out {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  .preloader-bg-blobs {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
    z-index: 1;
  }

  .preloader-bg-blobs .blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.12;
    transition: opacity 0.3s;
  }

  [data-theme="dark"] .preloader-bg-blobs .blob {
    opacity: 0.06;
  }

  .preloader-bg-blobs .blob-1 {
    width: 300px;
    height: 300px;
    background: var(--green);
    top: -50px;
    left: -50px;
    animation: floatBlob1 15s infinite alternate ease-in-out;
  }

  .preloader-bg-blobs .blob-2 {
    width: 350px;
    height: 350px;
    background: #00d26a;
    bottom: -80px;
    right: -80px;
    animation: floatBlob2 18s infinite alternate ease-in-out;
  }

  @keyframes floatBlob1 {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(40px, 30px) scale(1.1); }
  }

  @keyframes floatBlob2 {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(-50px, -40px) scale(1.15); }
  }

  .preloader-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 10;
    text-align: center;
    padding: 20px;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.5s ease;
  }

  .preloader.fade-out .preloader-content {
    transform: scale(1.08);
    opacity: 0;
  }

  .preloader-logo-wrapper {
    position: relative;
    width: 85px;
    height: 85px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .preloader-logo {
    width: 100%;
    height: 100%;
    object-fit: contain;
    animation: logoEntrance 1s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    transform: scale(0);
  }

  .logo-glow {
    position: absolute;
    top: -8px;
    left: -8px;
    right: -8px;
    bottom: -8px;
    background: radial-gradient(circle, rgba(0, 166, 81, 0.25) 0%, rgba(0, 166, 81, 0) 70%);
    border-radius: 50%;
    filter: blur(6px);
    animation: glowPulse 2s ease-in-out infinite;
  }

  @keyframes logoEntrance {
    from { transform: scale(0) rotate(-10deg); opacity: 0; }
    to { transform: scale(1) rotate(0deg); opacity: 1; }
  }

  @keyframes glowPulse {
    0%, 100% { transform: scale(1); opacity: 0.6; }
    50% { transform: scale(1.25); opacity: 0.9; }
  }

  .preloader-title {
    font-family: 'Inter', -apple-system, sans-serif;
    font-size: 2.1rem;
    font-weight: 800;
    color: var(--text);
    letter-spacing: -0.5px;
    margin-bottom: 8px;
    display: flex;
    justify-content: center;
    overflow: hidden;
  }

  .preloader-title .char {
    display: inline-block;
    transform: translateY(100%);
    opacity: 0;
    animation: charEntrance 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
  }

  @keyframes charEntrance {
    to { transform: translateY(0); opacity: 1; }
  }

  .preloader-subtitle {
    font-family: 'Kantumruy Pro', -apple-system, sans-serif;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--green);
    opacity: 0;
    transform: translateY(8px);
    animation: preloaderFadeInUp 0.6s ease-out 0.8s forwards;
    letter-spacing: 0.5px;
  }

  .preloader-progress-container {
    width: 220px;
    margin-top: 32px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    opacity: 0;
    transform: translateY(8px);
    animation: preloaderFadeInUp 0.6s ease-out 0.9s forwards;
  }

  @keyframes preloaderFadeInUp {
    to { opacity: 1; transform: translateY(0); }
  }

  .preloader-progress-track {
    width: 100%;
    height: 4px;
    background: var(--border);
    border-radius: 4px;
    overflow: hidden;
    position: relative;
  }

  .preloader-progress-bar {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, var(--green) 0%, #00d26a 100%);
    border-radius: 4px;
    transition: width 0.15s cubic-bezier(0.1, 0.8, 0.1, 1);
    box-shadow: 0 0 8px rgba(0, 166, 81, 0.4);
  }

  .preloader-percentage {
    font-family: 'Inter', sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--text-muted);
    font-variant-numeric: tabular-nums;
  }
</style>

