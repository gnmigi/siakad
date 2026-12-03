<!-- Instant Top Navigation Progress Bar -->
<style>
  #app-top-progress {
    position: fixed;
    top: 0;
    left: 0;
    height: 3px;
    width: 0%;
    background: linear-gradient(90deg, #10b981 0%, #06b6d4 50%, #3b82f6 100%);
    box-shadow: 0 0 12px rgba(16, 185, 129, 0.8), 0 0 6px rgba(6, 182, 212, 0.6);
    z-index: 999999;
    pointer-events: none;
    transition: width 0.35s ease, opacity 0.3s ease;
    opacity: 0;
  }
</style>
<div id="app-top-progress"></div>
<script>
  (function() {
    const bar = document.getElementById('app-top-progress');
    if (!bar) return;

    function startProgress() {
      bar.style.opacity = '1';
      bar.style.width = '30%';
      setTimeout(function() { if (bar.style.opacity === '1') bar.style.width = '70%'; }, 150);
      setTimeout(function() { if (bar.style.opacity === '1') bar.style.width = '88%'; }, 400);
    }

    function finishProgress() {
      bar.style.width = '100%';
      setTimeout(function() {
        bar.style.opacity = '0';
        setTimeout(function() { bar.style.width = '0%'; }, 300);
      }, 150);
    }

    if (document.readyState === 'complete') {
      finishProgress();
    } else {
      window.addEventListener('load', finishProgress);
    }

    // Trigger instantly on any internal navigation link click
    document.addEventListener('click', function(e) {
      const link = e.target.closest('a');
      if (!link) return;
      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:') || link.target === '_blank' || link.hasAttribute('download') || e.ctrlKey || e.metaKey || e.shiftKey) return;
      if (link.hostname && link.hostname !== window.location.hostname) return;
      startProgress();
    });

    // Trigger on form submissions
    document.addEventListener('submit', function(e) {
      const form = e.target;
      if (form.target === '_blank') return;
      startProgress();
    });

    // Handle bfcache
    window.addEventListener('pageshow', function(event) {
      if (event.persisted) finishProgress();
    });
  })();
</script>
