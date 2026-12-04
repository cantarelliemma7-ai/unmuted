(() => {
  const runways = document.querySelectorAll('[data-obys-products]');
  if (!runways.length) return;

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const mobileQuery = window.matchMedia('(max-width: 48em)');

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
    const bracketsEl = runway.querySelector('.obys-brackets');

    if (!viewport || !track || !cards.length) return;

    let cardCenters = [];
    let currentX = 0;
    let targetX = 0;
    let activeIndex = 0;
    let rafId = null;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartTarget = 0;

    const clamp = (val, min, max) => Math.max(min, Math.min(max, val));

    const measure = () => {
      const vpWidth = viewport.clientWidth;
      cardCenters = cards.map((card) => card.offsetLeft + card.offsetWidth / 2);
      const xForIndex = (i) => vpWidth / 2 - (cardCenters[i] ?? 0);

      if (mobileQuery.matches) {
        targetX = xForIndex(activeIndex);
        currentX = targetX;
      } else {
        updateFromScroll(true);
      }
      applyState(true);
    };

    const getScrollProgress = () => {
      const rect = runway.getBoundingClientRect();
      const header = document.querySelector('.site-header');
      const headerH = header ? header.offsetHeight : 49;
      const scrollable = runway.offsetHeight - (window.innerHeight - headerH);
      if (scrollable <= 1) return 0;
      const passed = headerH - rect.top;
      return clamp(passed / scrollable, 0, 1);
    };

    const getBounds = () => {
      const vpWidth = viewport.clientWidth;
      const firstCenter = cardCenters[0] ?? 0;
      const lastCenter = cardCenters[cardCenters.length - 1] ?? firstCenter;
      return {
        startX: vpWidth / 2 - firstCenter,
        endX: vpWidth / 2 - lastCenter,
      };
    };

    const updateFromScroll = (immediate = false) => {
      if (mobileQuery.matches || isDragging) return;
      const progress = getScrollProgress();
      const { startX, endX } = getBounds();
      targetX = startX + (endX - startX) * progress;
      if (immediate || prefersReducedMotion) {
        currentX = targetX;
      }
      startLoop();
    };

    const scrollToCard = (idx) => {
      const clamped = clamp(idx, 0, cards.length - 1);
      if (mobileQuery.matches) {
        activeIndex = clamped;
        const vpWidth = viewport.clientWidth;
        targetX = vpWidth / 2 - (cardCenters[clamped] ?? 0);
        if (prefersReducedMotion) currentX = targetX;
        startLoop();
        return;
      }

      const { startX, endX } = getBounds();
      const span = endX - startX;
      const vpWidth = viewport.clientWidth;
      const cardX = vpWidth / 2 - (cardCenters[clamped] ?? 0);
      const ratio = Math.abs(span) > 0.5 ? clamp((cardX - startX) / span, 0, 1) : 0;

      const header = document.querySelector('.site-header');
      const headerH = header ? header.offsetHeight : 49;
      const scrollable = Math.max(0, runway.offsetHeight - (window.innerHeight - headerH));
      const runwayTop = runway.getBoundingClientRect().top + window.scrollY;
      const destY = runwayTop - headerH + scrollable * ratio;

      window.scrollTo({
        top: destY,
        behavior: prefersReducedMotion ? 'auto' : 'smooth',
      });
    };

    const syncMetadata = (idx) => {
      const card = cards[idx];
      if (!card) return;
      if (indexEl) indexEl.textContent = card.dataset.num || String(idx + 1).padStart(2, '0');
      if (titleEl) titleEl.textContent = card.dataset.name || '';
      if (subEl) {
        const parts = [card.dataset.price, card.dataset.badge, card.dataset.desc].filter(Boolean);
        subEl.textContent = parts.join(' — ');
      }
      selectBtns.forEach((btn, i) => {
        const isAct = i === idx;
        btn.classList.toggle('is-active', isAct);
        btn.setAttribute('aria-selected', isAct ? 'true' : 'false');
      });

      if (bracketsEl) {
        const w = card.offsetWidth;
        const h = card.offsetHeight;
        bracketsEl.style.setProperty('--bracket-w', `${(w / 16).toFixed(4)}rem`);
        bracketsEl.style.setProperty('--bracket-h', `${(h / 16).toFixed(4)}rem`);
      }
    };

    const applyState = (forceMeta = false) => {
      track.style.transform = `translate3d(${currentX.toFixed(2)}px, 0, 0)`;

      const vpCenter = viewport.clientWidth / 2;
      let nearestIdx = 0;
      let nearestDist = Infinity;

      for (let i = 0; i < cardCenters.length; i++) {
        const dist = Math.abs(cardCenters[i] + currentX - vpCenter);
        if (dist < nearestDist) {
          nearestDist = dist;
          nearestIdx = i;
        }
      }

      if (nearestIdx !== activeIndex || forceMeta) {
        activeIndex = nearestIdx;
        cards.forEach((card, i) => {
          card.classList.toggle('is-active', i === activeIndex);
          card.classList.toggle('is-left', i < activeIndex);
          card.classList.toggle('is-right', i > activeIndex);
        });
        syncMetadata(activeIndex);
      }
    };

    const tick = () => {
      const diff = targetX - currentX;
      if (Math.abs(diff) < 0.2 || prefersReducedMotion) {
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

    // Click on card to center it
    cards.forEach((card, idx) => {
      card.addEventListener('click', (e) => {
        if (idx !== activeIndex) {
          e.preventDefault();
          scrollToCard(idx);
        }
      });
    });

    // Bottom selector buttons & prev/next controls
    selectBtns.forEach((btn, idx) => {
      btn.addEventListener('click', () => scrollToCard(idx));
    });
    if (prevBtn) prevBtn.addEventListener('click', () => scrollToCard(activeIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => scrollToCard(activeIndex + 1));

    // Touch / pointer horizontal drag on mobile & touchpads
    viewport.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'mouse' && !mobileQuery.matches) return;
      isDragging = true;
      dragStartX = e.clientX;
      dragStartTarget = currentX;
      viewport.setPointerCapture(e.pointerId);
    });

    viewport.addEventListener('pointermove', (e) => {
      if (!isDragging) return;
      const dx = e.clientX - dragStartX;
      const { startX, endX } = getBounds();
      targetX = clamp(dragStartTarget + dx, Math.min(startX, endX), Math.max(startX, endX));
      startLoop();
    });

    const endDrag = () => {
      if (!isDragging) return;
      isDragging = false;
      scrollToCard(activeIndex);
    };

    viewport.addEventListener('pointerup', endDrag);
    viewport.addEventListener('pointercancel', endDrag);

    window.addEventListener('scroll', () => updateFromScroll(false), { passive: true });
    window.addEventListener('resize', measure, { passive: true });

    // Re-measure once images finish loading so natural aspect ratios/widths are exact
    cards.forEach((card) => {
      const img = card.querySelector('img');
      if (img && !img.complete) {
        img.addEventListener('load', measure, { once: true });
      }
    });

    measure();
  });
})();
