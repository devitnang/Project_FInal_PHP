<script src="assets/js/main.js"></script>
<?php if($user): ?>
<script>window.__user = <?= json_encode(array_diff_key($user, ['password'=>''])) ?>;</script>
<?php endif; ?>
<?php if(!empty($openAuth)): ?>
<script>document.addEventListener('DOMContentLoaded', () => { setTimeout(openAuth, 400); });</script>
<?php endif; ?>

<!-- Website loading preloader logic -->
<script>
  (function() {
    const preloader = document.getElementById('preloader');
    const progressBar = document.getElementById('preloaderProgressBar');
    const percentageText = document.getElementById('preloaderPercentage');
    
    if (!preloader || !progressBar || !percentageText) return;
    
    let progress = 0;
    let progressInterval;
    let isFullyLoaded = false;
    
    // Simulate loading progress beautifully (starts fast, slows down)
    function startProgressSimulation() {
      progressInterval = setInterval(() => {
        if (isFullyLoaded) return;
        
        if (progress < 40) {
          progress += Math.floor(Math.random() * 6) + 3; // +3% to +8%
        } else if (progress < 75) {
          progress += Math.floor(Math.random() * 3) + 1; // +1% to +3%
        } else if (progress < 90) {
          progress += 0.5; // Very slow crawl as we wait for resources
        }
        
        if (progress > 90) {
          progress = 90;
          clearInterval(progressInterval);
        }
        
        updateUI(progress);
      }, 40);
    }
    
    function updateUI(value) {
      const rounded = Math.floor(value);
      progressBar.style.width = rounded + '%';
      percentageText.textContent = rounded + '%';
    }
    
    function dismissPreloader() {
      if (isFullyLoaded) return;
      isFullyLoaded = true;
      clearInterval(progressInterval);
      
      let current = progress;
      // Fast-fill to 100%
      const fillInterval = setInterval(() => {
        if (current < 100) {
          current += 4;
          if (current > 100) current = 100;
          updateUI(current);
        } else {
          clearInterval(fillInterval);
          
          // Let user see 100% complete for premium visual polish
          setTimeout(() => {
            preloader.classList.add('fade-out');
            document.body.classList.add('page-loaded');
            
            // Clean up and restore scroll
            setTimeout(() => {
              preloader.style.display = 'none';
              document.documentElement.classList.remove('preloader-active');
            }, 800); // Matches CSS transition duration
          }, 200);
        }
      }, 15);
    }
    
    startProgressSimulation();
    
    if (document.readyState === 'complete') {
      dismissPreloader();
    } else {
      window.addEventListener('load', dismissPreloader);
    }
    
    // Fail-safe: force preloader to hide after 6 seconds even if load event doesn't fire
    setTimeout(dismissPreloader, 6000);
  })();
</script>

