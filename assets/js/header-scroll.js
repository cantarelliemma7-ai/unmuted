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

  // Horizontal drag-to-scroll on mobile nav bar (static items; native touch scroll works automatically)
  if (nav) {
    let isPointerDown = false;
    let hasDragged = false;
    let startX = 0;
    let startScrollLeft = 0;

    nav.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'touch' || window.innerWidth > 768) return;
      if (nav.scrollWidth <= nav.clientWidth) return;
      isPointerDown = true;
      hasDragged = false;
      startX = e.clientX;
      startScrollLeft = nav.scrollLeft;
      nav.classList.add('is-dragging');
    });

    window.addEventListener('pointermove', (e) => {
      if (!isPointerDown) return;
      const dx = e.clientX - startX;
      if (Math.abs(dx) > 4) {
        hasDragged = true;
      }
      if (hasDragged) {
        nav.scrollLeft = startScrollLeft - dx;
      }
    });

    const endDrag = () => {
      if (!isPointerDown) return;
      isPointerDown = false;
      nav.classList.remove('is-dragging');
    };

    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    nav.addEventListener('click', (e) => {
      if (hasDragged) {
        e.preventDefault();
        hasDragged = false;
      }
    }, true);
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
