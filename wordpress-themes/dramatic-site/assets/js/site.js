(function () {
  const ready = (callback) => {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', callback);
    else callback();
  };

  ready(() => {
    document.documentElement.classList.add('dramatic-js');

    document.querySelectorAll('.dramatic-nav a').forEach((link) => {
      const label = link.textContent.trim();
      if (label) link.dataset.label = label;
    });

    const revealItems = document.querySelectorAll('.dramatic-reveal');
    if (!('IntersectionObserver' in window)) {
      revealItems.forEach((item) => item.classList.add('is-visible'));
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => observer.observe(item));
  });
})();
