(() => {
  const header = document.querySelector('.site-header');
  if (!header) return;

  // Mobile menu toggle
  const toggle = header.querySelector('.site-nav-toggle');
  const nav = header.querySelector('.site-nav');

  if (toggle && nav) {
    const closeMenu = () => {
      header.classList.remove('is-menu-open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Apri menu di navigazione');
    };

    toggle.addEventListener('click', () => {
      const isOpen = header.classList.toggle('is-menu-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      toggle.setAttribute('aria-label', isOpen ? 'Chiudi menu di navigazione' : 'Apri menu di navigazione');
    });

    nav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', closeMenu);
    });

    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && header.classList.contains('is-menu-open')) {
        closeMenu();
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 768 && header.classList.contains('is-menu-open')) {
        closeMenu();
      }
    }, { passive: true });
  }

  // Slow continuous auto-scroll + touch/drag interaction on mobile nav bar
  if (nav) {
    const list = nav.querySelector('ul');
    const mobileMQ = window.matchMedia('(max-width: 48em)');
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const originalItems = list ? Array.from(list.children) : [];
    const originalCount = originalItems.length;

    let loopWidth = 0;
    let scrollPos = 0;
    let isPointerDown = false;
    let isTouchActive = false;
    let hasDragged = false;
    let startX = 0;
    let startScrollLeft = 0;
    let resumeTimer = null;
    let lastTime = null;
    const SPEED_PX_PER_SEC = 24;

    const ensureClones = () => {
      if (!list || originalCount === 0 || !mobileMQ.matches) {
        loopWidth = 0;
        return;
      }

      // Create 2 clone sets so the track is always wide enough for seamless looping
      if (list.children.length === originalCount) {
        for (let copy = 0; copy < 2; copy++) {
          originalItems.forEach((li) => {
            const clone = li.cloneNode(true);
            clone.setAttribute('data-nav-clone', 'true');
            clone.setAttribute('aria-hidden', 'true');
            clone.querySelectorAll('a').forEach((a) => {
              a.setAttribute('tabindex', '-1');
            });
            list.appendChild(clone);
          });
        }
      }

      const firstOriginal = list.children[0];
      const firstClone = list.children[originalCount];
      if (firstOriginal && firstClone) {
        loopWidth = firstClone.offsetLeft - firstOriginal.offsetLeft;
      }
    };

    const scheduleResume = () => {
      if (resumeTimer) clearTimeout(resumeTimer);
      resumeTimer = setTimeout(() => {
        if (loopWidth > 0) {
          scrollPos = ((nav.scrollLeft % loopWidth) + loopWidth) % loopWidth;
          nav.scrollLeft = scrollPos;
        }
        isTouchActive = false;
      }, 900);
    };

    nav.addEventListener('touchstart', () => {
      if (!mobileMQ.matches) return;
      isTouchActive = true;
      if (resumeTimer) clearTimeout(resumeTimer);
    }, { passive: true });

    nav.addEventListener('touchend', () => {
      if (!mobileMQ.matches) return;
      scheduleResume();
    }, { passive: true });

    nav.addEventListener('touchcancel', () => {
      if (!mobileMQ.matches) return;
      scheduleResume();
    }, { passive: true });

    nav.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'touch' || !mobileMQ.matches) return;
      if (nav.scrollWidth <= nav.clientWidth) return;
      isPointerDown = true;
      hasDragged = false;
      startX = e.clientX;
      startScrollLeft = nav.scrollLeft;
      if (resumeTimer) clearTimeout(resumeTimer);
      nav.classList.add('is-dragging');
    });

    window.addEventListener('pointermove', (e) => {
      if (!isPointerDown) return;
      const dx = e.clientX - startX;
      if (Math.abs(dx) > 4) {
        hasDragged = true;
      }
      if (hasDragged) {
        let next = startScrollLeft - dx;
        if (loopWidth > 0) {
          next = ((next % loopWidth) + loopWidth) % loopWidth;
        }
        nav.scrollLeft = next;
        scrollPos = next;
      }
    });

    const endDrag = () => {
      if (!isPointerDown) return;
      isPointerDown = false;
      nav.classList.remove('is-dragging');
      scheduleResume();
    };

    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    nav.addEventListener('click', (e) => {
      if (hasDragged) {
        e.preventDefault();
        hasDragged = false;
      }
    }, true);

    const tickNav = (now) => {
      if (lastTime === null) lastTime = now;
      const dt = Math.min((now - lastTime) / 1000, 0.1);
      lastTime = now;

      if (
        mobileMQ.matches &&
        !reducedMotion &&
        !document.hidden &&
        !isPointerDown &&
        !isTouchActive &&
        loopWidth > 0
      ) {
        scrollPos += SPEED_PX_PER_SEC * dt;
        if (scrollPos >= loopWidth) {
          scrollPos -= loopWidth;
        }
        nav.scrollLeft = scrollPos;
      }

      window.requestAnimationFrame(tickNav);
    };

    ensureClones();
    window.addEventListener('resize', ensureClones, { passive: true });
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(ensureClones);
    }
    window.requestAnimationFrame(tickNav);
  }

  // Reveal burgundy bar over hero as the user approaches the content sheet below
  const hero = document.querySelector('.home-hero-stage, .page-sticky-hero');
  if (!hero) return;

  const sheet = document.querySelector('.page-scroll-sheet');
  let ticking = false;

  const update = () => {
    ticking = false;
    const headerHeight = header.offsetHeight || 49;
    const approachOffset = Math.min(window.innerHeight * 0.14, headerHeight * 2.5);
    let shouldShow = false;

    if (sheet) {
      shouldShow = sheet.getBoundingClientRect().top <= headerHeight + approachOffset;
    } else {
      shouldShow = hero.getBoundingClientRect().bottom <= headerHeight + approachOffset;
    }

    header.classList.toggle('is-scrolled', shouldShow);
  };

  const onScroll = () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update);
    }
  };

  update();
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
})();
