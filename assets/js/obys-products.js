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

    const baseCount = Math.max(1, Number(runway.dataset.count) || Math.floor(cards.length / 3));
    let loopWidth = 0;
    let cardCenters = [];
    let currentX = 0;
    let targetX = 0;
    let activeDomIdx = -1;
    let activeBaseIdx = 0;
    let rafId = null;
    let isPointerDown = false;
    let isDragging = false;
    let dragAxis = null;
    let activePointerId = null;
    let dragStartX = 0;
    let dragStartY = 0;
    let dragStartTarget = 0;
    let lastDragX = 0;
    let dragVelocity = 0;
    let suppressNextClick = false;
    let initialized = false;

    // Keep offset seamlessly inside the middle copy [-2 * loopWidth, -loopWidth)
    // so both left and right sides of the viewport are always filled with cards.
    const normalizePair = () => {
      if (loopWidth <= 1) return;
      while (currentX > -loopWidth * 0.5) {
        currentX -= loopWidth;
        targetX -= loopWidth;
      }
      while (currentX < -loopWidth * 1.5) {
        currentX += loopWidth;
        targetX += loopWidth;
      }
    };

    const syncMetadata = (baseIdx) => {
      const card = cards[baseCount + baseIdx] || cards[baseIdx];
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

    const applyState = (force = false) => {
      normalizePair();
      track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;

      const vpCenter = viewport.clientWidth / 2;
      let nearestDomIdx = baseCount;
      let nearestDist = Infinity;

      for (let i = 0; i < cardCenters.length; i++) {
        const dist = Math.abs(cardCenters[i] + currentX - vpCenter);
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

    const tick = () => {
      const diff = targetX - currentX;
      if (Math.abs(diff) < 0.25 || prefersReducedMotion) {
        currentX = targetX;
        applyState();
        rafId = null;
        return;
      }
      currentX += diff * 0.095;
      applyState();
      rafId = window.requestAnimationFrame(tick);
    };

    const startLoop = () => {
      if (rafId === null) {
        rafId = window.requestAnimationFrame(tick);
      }
    };

    const centerOnBaseIndex = (targetBaseIdx, immediate = false) => {
      if (loopWidth <= 1) return;
      const vpCenter = viewport.clientWidth / 2;
      const normalized = ((targetBaseIdx % baseCount) + baseCount) % baseCount;

      // Pick whichever of the 3 copies is closest to currentX for shortest smooth travel
      let bestTarget = targetX;
      let bestDist = Infinity;
      for (let c = 0; c < 3; c++) {
        const idx = c * baseCount + normalized;
        if (cardCenters[idx] === undefined) continue;
        const candidate = vpCenter - cardCenters[idx];
        const dist = Math.abs(candidate - currentX);
        if (dist < bestDist) {
          bestDist = dist;
          bestTarget = candidate;
        }
      }

      targetX = bestTarget;
      if (immediate || prefersReducedMotion) {
        currentX = targetX;
        applyState(true);
      } else {
        startLoop();
      }
    };

    const measure = () => {
      const first0 = cards[0];
      const first1 = cards[baseCount];
      if (first0 && first1) {
        loopWidth = first1.offsetLeft - first0.offsetLeft;
      } else {
        loopWidth = track.scrollWidth / 3;
      }
      cardCenters = cards.map((card) => card.offsetLeft + card.offsetWidth / 2);

      if (!initialized) {
        initialized = true;
        const vpCenter = viewport.clientWidth / 2;
        currentX = vpCenter - (cardCenters[baseCount] ?? 0);
        targetX = currentX;
        applyState(true);
      } else {
        centerOnBaseIndex(activeBaseIdx, true);
      }
    };

    // Only horizontal trackpad/wheel scrolling drives the strip; vertical scrolling scrolls the page normally
    viewport.addEventListener('wheel', (e) => {
      if (Math.abs(e.deltaX) <= Math.abs(e.deltaY) || e.deltaX === 0) return;
      e.preventDefault();
      targetX -= e.deltaX * 1.15;
      startLoop();
    }, { passive: false });

    // Pointer / mouse / touch drag with momentum (horizontal axis only — vertical swipes scroll the page)
    viewport.addEventListener('pointerdown', (e) => {
      if (e.button !== 0 && e.pointerType === 'mouse') return;
      isPointerDown = true;
      isDragging = false;
      dragAxis = null;
      activePointerId = e.pointerId;
      dragStartX = e.clientX;
      dragStartY = e.clientY;
      lastDragX = e.clientX;
      dragStartTarget = targetX;
      dragVelocity = 0;
      suppressNextClick = false;
    });

    viewport.addEventListener('pointermove', (e) => {
      if (!isPointerDown || dragAxis === 'y') return;
      const dx = e.clientX - dragStartX;
      const dy = e.clientY - dragStartY;
      if (dragAxis === null) {
        if (Math.abs(dx) <= 6 && Math.abs(dy) <= 6) return;
        if (Math.abs(dy) >= Math.abs(dx)) {
          dragAxis = 'y';
          return;
        }
        dragAxis = 'x';
        isDragging = true;
        suppressNextClick = true;
        if (activePointerId !== null) {
          try { viewport.setPointerCapture(activePointerId); } catch (_) {}
        }
      }
      if (!isDragging) return;
      dragVelocity = e.clientX - lastDragX;
      lastDragX = e.clientX;
      targetX = dragStartTarget + dx;
      startLoop();
    });

    const endDrag = () => {
      if (!isPointerDown) return;
      if (isDragging && activePointerId !== null) {
        try { viewport.releasePointerCapture(activePointerId); } catch (_) {}
        if (Math.abs(dragVelocity) > 1.5) {
          targetX += dragVelocity * 10;
          startLoop();
        }
      }
      isPointerDown = false;
      isDragging = false;
      dragAxis = null;
      activePointerId = null;
    };

    viewport.addEventListener('pointerup', endDrag);
    viewport.addEventListener('pointercancel', endDrag);

    // Prevent accidental navigation right after a horizontal drag, otherwise allow normal link navigation
    cards.forEach((card) => {
      card.addEventListener('click', (e) => {
        if (suppressNextClick) {
          e.preventDefault();
          suppressNextClick = false;
        }
      });
    });

    // Bottom selector buttons & prev/next controls
    selectBtns.forEach((btn, idx) => {
      btn.addEventListener('click', () => centerOnBaseIndex(idx));
    });
    if (prevBtn) prevBtn.addEventListener('click', () => centerOnBaseIndex(activeBaseIdx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => centerOnBaseIndex(activeBaseIdx + 1));

    window.addEventListener('resize', measure, { passive: true });
    cards.forEach((card) => {
      const img = card.querySelector('img');
      if (img && !img.complete) {
        img.addEventListener('load', measure, { once: true });
      }
    });

    measure();
  });
})();
