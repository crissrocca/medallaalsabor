(() => {
  document.addEventListener('click', (event) => {
    document.querySelectorAll('.nav-dropdown[open]').forEach((dropdown) => {
      if (!dropdown.contains(event.target)) {
        dropdown.removeAttribute('open');
      }
    });
  });

  const targets = document.querySelectorAll('[data-reveal]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  if (!targets.length || reducedMotion.matches || !('IntersectionObserver' in window)) {
    return;
  }

  document.documentElement.classList.add('has-reveal');

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        const visible = entry.isIntersecting || entry.target.contains(document.activeElement);
        entry.target.classList.toggle('is-visible', visible);
      });
    },
    { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
  );

  targets.forEach((target) => {
    const siblings = Array.from(target.parentElement.querySelectorAll(':scope > [data-reveal]'));
    const stagger = Math.min(Math.max(siblings.indexOf(target), 0), 4) * 70;
    target.style.setProperty('--reveal-delay', `${stagger}ms`);
    observer.observe(target);
  });
})();
