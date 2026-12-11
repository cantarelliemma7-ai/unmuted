(() => {
  const triggers = document.querySelectorAll('[data-lightbox-src]');
  if (!triggers.length) return;

  let overlay = null;
  let imgEl = null;
  let lastTrigger = null;

  const ensureOverlay = () => {
    if (overlay) return;
    overlay = document.createElement('div');
    overlay.className = 'media-lightbox';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Anteprima immagine');
    overlay.hidden = true;

    overlay.innerHTML = `
      <div class="media-lightbox-backdrop" data-lightbox-close></div>
      <div class="media-lightbox-dialog">
        <button type="button" class="media-lightbox-close" data-lightbox-close aria-label="Chiudi immagine">&times;</button>
        <img class="media-lightbox-img" src="" alt="">
      </div>
    `;

    imgEl = overlay.querySelector('.media-lightbox-img');

    overlay.addEventListener('click', (e) => {
      if (e.target && e.target.closest('[data-lightbox-close]')) {
        close();
      }
    });

    document.body.appendChild(overlay);
  };

  const open = (src, alt, trigger) => {
    ensureOverlay();
    lastTrigger = trigger || null;
    imgEl.src = src;
    imgEl.alt = alt || '';
    overlay.hidden = false;
    requestAnimationFrame(() => overlay.classList.add('is-open'));
    document.body.classList.add('has-lightbox-open');
    const closeBtn = overlay.querySelector('.media-lightbox-close');
    if (closeBtn) closeBtn.focus();
  };

  const close = () => {
    if (!overlay || overlay.hidden) return;
    overlay.classList.remove('is-open');
    document.body.classList.remove('has-lightbox-open');
    setTimeout(() => {
      if (!overlay.classList.contains('is-open')) {
        overlay.hidden = true;
        imgEl.src = '';
      }
    }, 200);
    if (lastTrigger && typeof lastTrigger.focus === 'function') {
      lastTrigger.focus();
    }
  };

  document.addEventListener('click', (e) => {
    const trigger = e.target && e.target.closest('[data-lightbox-src]');
    if (!trigger) return;
    e.preventDefault();
    open(trigger.getAttribute('data-lightbox-src'), trigger.getAttribute('data-lightbox-alt'), trigger);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') close();
  });
})();
