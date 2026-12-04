(() => {
  const runways = document.querySelectorAll('[data-obys-products]');
  if (!runways.length) return;

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  runways.forEach((runway) => {
    const viewport = runway.querySelector('.obys-products-viewport');
    const track = runway.querySelector('[data-obys-track]');
    const cards = Array.from(runway.querySelectorAll('[data-obys-card]'));
    const selectBtns = Array.from(runway.querySelectorAll('[data-obys-select]'));
    const prevBtn = runway.querySelector('[data-obys-prev]');
    const nextBtn = runway.querySelector('[data-obys-next]');
    const indexEl = runway.querySelector('[data-obys-index]');
    const titleEl = runway.querySelector('[data-obys-title]');
    const subEl = runway.querySelector('[data-obys-sub]');

    if (!viewport || !track || !cards.length) return;

    const baseCount = Math.max(1, Number(runway.dataset.count) || Math.floor(cards.length / 2));
    let loopWidth = 0;
    let cardCenters = [];
    let offsetX = 0;
    let extraVelocity = 0;
    let activeDomIdx = -1;
    let activeBaseIdx = 0;
    let lastTime = 0;
    let isHovered = false;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartOffset = 0;

    // Continuous horizontal marquee speed (px per second, scaled smoothly by viewport width)
    const getBaseSpeed = () => Math.max(42, Math.min(78, viewport.clientWidth * 0.048));

    const wrapOffset = (x) => {
      if (loopWidth <= 1) return 0;
      let wrapped = x % loopWidth;
      if (wrapped > 0) wrapped -= loopWidth;
      return wrapped;
    };

    const measure = () => {
      const firstCopy0 = cards[0];
      const firstCopy1 = cards[baseCount];
      if (firstCopy0 && firstCopy1) {
        loopWidth = firstCopy1.offsetLeft - firstCopy0.offsetLeft;
      } else {
        loopWidth = track.scrollWidth / 2;
      }
      cardCenters = cards.map((card) => card.offsetLeft + card.offsetWidth / 2);
      offsetX = wrapOffset(offsetX);
      updateActive(true);
    };

    const syncMetadata = (baseIdx) => {
      const card = cards[baseIdx];
      if (!card) return;
      if (indexEl) indexEl.textContent = card.dataset.num || String(baseIdx + 1).padStart(2, '0');
      if (titleEl) titleEl.textContent = card.dataset.name || '';
      if (subEl) {
        const parts = [card.dataset.price, card.dataset.badge, card.dataset.desc].filter(Boolean);
        subEl.textContent = parts.join(' — ');
      }
      selectBtns.forEach((btn, i) => {
        const isAct = i === baseIdx;
        btn.classList.toggle('is-active', isAct);
        btn.setAttribute('aria-selected', isAct ? 'true' : 'false');
      });
    };

    const updateActive = (force = false) => {
      const vpCenter = viewport.clientWidth / 2;
      let nearestDomIdx = 0;
      let nearestDist = Infinity;

      for (let i = 0; i < cardCenters.length; i++) {
        const dist = Math.abs(cardCenters[i] + offsetX - vpCenter);
        if (dist < nearestDist) {
          nearestDist = dist;
          nearestDomIdx = i;
        }
      }

      if (nearestDomIdx !== activeDomIdx || force) {
        activeDomIdx = nearestDomIdx;
        activeBaseIdx = activeDomIdx % baseCount;

        cards.forEach((card, i) => {
          card.classList.toggle('is-active', i === activeDomIdx);
          card.classList.toggle('is-left', i < activeDomIdx);
          card.classList.toggle('is-right', i > activeDomIdx);
        });

        syncMetadata(activeBaseIdx);
      }
    };

    const jumpToBaseIndex = (targetBaseIdx) => {
      if (loopWidth <= 1) return;
      const vpCenter = viewport.clientWidth / 2;
      const normalized = ((targetBaseIdx % baseCount) + baseCount) % baseCount;
      // Pick whichever copy (0 or 1) is closest to current viewport center
      const c0 = cardCenters[normalized] ?? 0;
      const c1 = cardCenters[normalized + baseCount] ?? c0;
      const target0 = wrapOffset(vpCenter - c0);
      const target1 = wrapOffset(vpCenter - c1);
      const d0 = Math.abs(target0 - offsetX);
      const d1 = Math.abs(target1 - offsetX);
      offsetX = d0 <= d1 ? target0 : target1;
      extraVelocity = 0;
      track.style.transform = `translate3d(${offsetX.toFixed(2)}px, 0, 0)`;
      updateActive(true);
    };

    const animate = (now) => {
      if (!lastTime) lastTime = now;
      const dt = Math.min(0.05, (now - lastTime) / 1000);
      lastTime = now;

      if (!isDragging && loopWidth > 1) {
        const speed = prefersReducedMotion ? 0 : (isHovered ? getBaseSpeed() * 0.25 : getBaseSpeed());
        offsetX = wrapOffset(offsetX - speed * dt + extraVelocity * dt);
        extraVelocity *= Math.pow(0.08, dt);
        if (Math.abs(extraVelocity) < 0.5) extraVelocity = 0;

        track.style.transform = `translate3d(${offsetX.toFixed(2)}px, 0, 0)`;
        updateActive(false);
      }

      window.requestAnimationFrame(animate);
    };

    // Subtle slow-down on hover so users can inspect/click comfortably while motion stays continuous
    viewport.addEventListener('mouseenter', () => { isHovered = true; });
    viewport.addEventListener('mouseleave', () => { isHovered = false; });

    // Pointer / touch horizontal drag
    viewport.addEventListener('pointerdown', (e) => {
      isDragging = true;
      dragStartX = e.clientX;
      dragStartOffset = offsetX;
      extraVelocity = 0;
      viewport.setPointerCapture(e.pointerId);
    });

    viewport.addEventListener('pointermove', (e) => {
      if (!isDragging) return;
      const dx = e.clientX - dragStartX;
      offsetX = wrapOffset(dragStartOffset + dx);
      track.style.transform = `translate3d(${offsetX.toFixed(2)}px, 0, 0)`;
      updateActive(false);
    });

    const endDrag = () => {
      isDragging = false;
    };
    viewport.addEventListener('pointerup', endDrag);
    viewport.addEventListener('pointercancel', endDrag);

    // Bottom selector buttons & prev/next controls
    selectBtns.forEach((btn, idx) => {
      btn.addEventListener('click', () => jumpToBaseIndex(idx));
    });
    if (prevBtn) prevBtn.addEventListener('click', () => jumpToBaseIndex(activeBaseIdx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => jumpToBaseIndex(activeBaseIdx + 1));

    window.addEventListener('resize', measure, { passive: true });
    cards.forEach((card) => {
      const img = card.querySelector('img');
      if (img && !img.complete) {
        img.addEventListener('load', measure, { once: true });
      }
    });

    measure();
    window.requestAnimationFrame(animate);
  });
})();
