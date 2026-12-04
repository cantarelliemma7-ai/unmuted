(() => {
  const header = document.querySelector('.site-header');
  if (!header) return;

  const hero = document.querySelector('.home-hero-stage, .page-sticky-hero');
  if (!hero) return;

  const sheet = document.querySelector('.page-scroll-sheet');
  const APPROACH_OFFSET = 120;
  let ticking = false;

  const update = () => {
    ticking = false;
    const headerHeight = header.offsetHeight || 49;
    let shouldShow = false;

    if (sheet) {
      shouldShow = sheet.getBoundingClientRect().top <= headerHeight + APPROACH_OFFSET;
    } else {
      const heroBottom = hero.getBoundingClientRect().bottom;
      shouldShow = heroBottom <= headerHeight + APPROACH_OFFSET;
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
