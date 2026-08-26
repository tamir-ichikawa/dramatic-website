(function () {
  const stylesheet = document.createElement('link');
  stylesheet.rel = 'stylesheet';
  stylesheet.href = new URL('interactions.css', document.currentScript.src).href;
  document.head.appendChild(stylesheet);

  const ready = (callback) => document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', callback) : callback();

  ready(() => {
    const targets = document.querySelectorAll('.section-heading h2,.statement h2,.works-head h2,.service-card h3,.coming-soon h3,.about h2,.contact h2,.works-placeholder h2');
    targets.forEach((target) => {
      const hasLayoutMarkup = target.children.length > 0 || target.querySelector('br');
      target.classList.add(hasLayoutMarkup ? 'dramatic-channel-text' : 'dramatic-text-fx');
      if (!hasLayoutMarkup) target.dataset.dramaticText = target.textContent.trim();
      target.addEventListener('pointerenter', () => {
        target.classList.remove('is-dramatic-glitch');
        void target.offsetWidth;
        target.classList.add('is-dramatic-glitch');
        window.setTimeout(() => target.classList.remove('is-dramatic-glitch'), 520);
      });
    });

    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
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
    const interactiveSelector = 'a,button,input,textarea,select,label,summary,[role="button"],[data-cursor]';
    const labelledTargets = [['.coming-soon','VIEW'],['.submit-btn','SEND'],['.circle-link','NEXT'],['.back-home','BACK']];
    let pointerX = innerWidth / 2, pointerY = innerHeight / 2, ringX = pointerX, ringY = pointerY, previousX = pointerX, previousY = pointerY, visible = false;

    const setHoverState = (target) => {
      const interactive = target instanceof Element ? target.closest(interactiveSelector) : null;
      let label = interactive ? interactive.getAttribute('data-cursor') || '' : '';
      if (interactive && !label) labelledTargets.some(([selector, value]) => interactive.matches(selector) && (label = value));
      document.documentElement.classList.toggle('dramatic-pointer-hover', Boolean(interactive));
      document.documentElement.classList.toggle('dramatic-pointer-labelled', Boolean(label));
      dotLabel.textContent = label;
    };

    addEventListener('pointermove', (event) => {
      if (event.pointerType && event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
      pointerX = event.clientX; pointerY = event.clientY;
      if (!visible) { ringX = pointerX; ringY = pointerY; visible = true; document.documentElement.classList.add('dramatic-pointer-visible'); }
      setHoverState(event.target);
    }, { passive: true });
    addEventListener('pointerdown', () => document.documentElement.classList.add('dramatic-pointer-down'), { passive: true });
    addEventListener('pointerup', () => document.documentElement.classList.remove('dramatic-pointer-down'), { passive: true });
    document.documentElement.addEventListener('mouseleave', () => {
      visible = false;
      document.documentElement.classList.remove('dramatic-pointer-visible','dramatic-pointer-hover','dramatic-pointer-labelled');
    });

    const render = () => {
      ringX += (pointerX - ringX) * .14; ringY += (pointerY - ringY) * .14;
      const deltaX = pointerX - previousX, deltaY = pointerY - previousY;
      const speed = Math.min(Math.hypot(deltaX, deltaY), 28), angle = Math.atan2(deltaY, deltaX) * 180 / Math.PI;
      dot.style.transform = `translate3d(${pointerX}px,${pointerY}px,0)`;
      ring.style.transform = `translate3d(${ringX}px,${ringY}px,0)`;
      dotShape.style.setProperty('--dramatic-pointer-angle', `${angle}deg`);
      dotShape.style.setProperty('--dramatic-pointer-stretch', (1 + speed * .055).toFixed(3));
      ringShape.style.setProperty('--dramatic-pointer-angle', `${angle}deg`);
      ringShape.style.setProperty('--dramatic-pointer-stretch', (1 + Math.min(Math.hypot(pointerX-ringX,pointerY-ringY),34) * .018).toFixed(3));
      previousX += (pointerX - previousX) * .45; previousY += (pointerY - previousY) * .45;
      requestAnimationFrame(render);
    };
    requestAnimationFrame(render);
  });
})();
