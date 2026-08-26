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
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      revealItems.forEach((item) => observer.observe(item));
    } else {
      revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    initDramaticTextEffects();
    initDramaticPointer();
  });

  function initDramaticTextEffects() {
    const targets = document.querySelectorAll([
      '.dramatic-page-title', '.dramatic-section-title', '.dramatic-service-detail h2',
      '.dramatic-work-card h2', '.dramatic-coming-soon h2', '.dramatic-link-card h3',
      '.dramatic-footer-heading', '.section-heading h2', '.statement h2', '.works-head h2',
      '.service-card h3', '.coming-soon h3', '.about h2', '.contact h2', '.works-placeholder h2'
    ].join(','));

    targets.forEach((target) => {
      const hasLayoutMarkup = target.children.length > 0 || target.querySelector('br');
      const className = hasLayoutMarkup ? 'dramatic-channel-text' : 'dramatic-text-fx';
      target.classList.add(className);
      if (!hasLayoutMarkup) target.dataset.dramaticText = target.textContent.trim();

      target.addEventListener('pointerenter', () => {
        target.classList.remove('is-dramatic-glitch');
        void target.offsetWidth;
        target.classList.add('is-dramatic-glitch');
        window.setTimeout(() => target.classList.remove('is-dramatic-glitch'), 520);
      });
    });
  }

  function initDramaticPointer() {
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!finePointer.matches || reduceMotion.matches) return;

    const dot = document.createElement('div');
    const ring = document.createElement('div');
    dot.className = 'dramatic-pointer-dot';
    ring.className = 'dramatic-pointer-ring';
    dot.setAttribute('aria-hidden', 'true');
    ring.setAttribute('aria-hidden', 'true');
    dot.innerHTML = '<span class="dramatic-pointer-shape"></span><span class="dramatic-pointer-label"></span>';
    ring.innerHTML = '<span class="dramatic-pointer-shape"></span>';
    document.body.append(dot, ring);
    document.documentElement.classList.add('dramatic-pointer-enabled');

    const dotShape = dot.querySelector('.dramatic-pointer-shape');
    const ringShape = ring.querySelector('.dramatic-pointer-shape');
    const dotLabel = dot.querySelector('.dramatic-pointer-label');
    const interactiveSelector = 'a, button, input, textarea, select, label, summary, [role="button"], [data-cursor]';
    const labelledTargets = [
      ['.dramatic-link-card, .dramatic-work-card, .dramatic-coming-soon, .coming-soon', 'VIEW'],
      ['.dramatic-contact-form button, .submit-btn', 'SEND'],
      ['.circle-link', 'NEXT'],
      ['.back-home', 'BACK']
    ];

    let pointerX = window.innerWidth / 2;
    let pointerY = window.innerHeight / 2;
    let ringX = pointerX;
    let ringY = pointerY;
    let previousX = pointerX;
    let previousY = pointerY;
    let visible = false;

    const setHoverState = (target) => {
      const interactive = target instanceof Element ? target.closest(interactiveSelector) : null;
      let label = '';
      if (interactive) {
        label = interactive.getAttribute('data-cursor') || '';
        if (!label) {
          labelledTargets.some(([selector, value]) => {
            if (interactive.matches(selector)) {
              label = value;
              return true;
            }
            return false;
          });
        }
      }
      document.documentElement.classList.toggle('dramatic-pointer-hover', Boolean(interactive));
      document.documentElement.classList.toggle('dramatic-pointer-labelled', Boolean(label));
      dotLabel.textContent = label;
    };

    window.addEventListener('pointermove', (event) => {
      if (event.pointerType && event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
      pointerX = event.clientX;
      pointerY = event.clientY;
      if (!visible) {
        ringX = pointerX;
        ringY = pointerY;
        visible = true;
        document.documentElement.classList.add('dramatic-pointer-visible');
      }
      setHoverState(event.target);
    }, { passive: true });

    window.addEventListener('pointerdown', () => document.documentElement.classList.add('dramatic-pointer-down'), { passive: true });
    window.addEventListener('pointerup', () => document.documentElement.classList.remove('dramatic-pointer-down'), { passive: true });
    document.documentElement.addEventListener('mouseleave', () => {
      visible = false;
      document.documentElement.classList.remove('dramatic-pointer-visible', 'dramatic-pointer-hover', 'dramatic-pointer-labelled');
    });

    const render = () => {
      ringX += (pointerX - ringX) * 0.14;
      ringY += (pointerY - ringY) * 0.14;
      const deltaX = pointerX - previousX;
      const deltaY = pointerY - previousY;
      const speed = Math.min(Math.hypot(deltaX, deltaY), 28);
      const angle = Math.atan2(deltaY, deltaX) * 180 / Math.PI;
      const dotStretch = 1 + speed * 0.055;
      const ringStretch = 1 + Math.min(Math.hypot(pointerX - ringX, pointerY - ringY), 34) * 0.018;

      dot.style.transform = `translate3d(${pointerX}px, ${pointerY}px, 0)`;
      ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
      dotShape.style.setProperty('--dramatic-pointer-angle', `${angle}deg`);
      dotShape.style.setProperty('--dramatic-pointer-stretch', dotStretch.toFixed(3));
      ringShape.style.setProperty('--dramatic-pointer-angle', `${angle}deg`);
      ringShape.style.setProperty('--dramatic-pointer-stretch', ringStretch.toFixed(3));

      previousX += (pointerX - previousX) * 0.45;
      previousY += (pointerY - previousY) * 0.45;
      window.requestAnimationFrame(render);
    };

    window.requestAnimationFrame(render);
  }
})();
