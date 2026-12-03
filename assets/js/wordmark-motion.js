/**
 * UNMUTED Vector Accordion Wordmark Motion
 * Inspired by tinygiant.tv: continuous zero-sum vector path morphing
 * across 4 choreographed poses (~3.5s smooth ease-in-out morph + ~0.5s crisp hold).
 */
(() => {
  const H = 78.54;
  const GAP = 16;
  const TOTAL_W = 1412;
  const SUM_W = TOTAL_W - GAP * 6; // 1316

  // 4 zero-sum poses (each sums to 1316). Pose 0 mirrors the original UNMUTED logo.
  const POSES = [
    [84, 95, 273, 219, 211, 197, 237],   // Pose 0: UN narrow, MUTED wide (original)
    [228, 224, 112, 92, 236, 206, 218],  // Pose 1: UN wide, MU narrow, TED wide
    [212, 198, 256, 228, 90, 96, 236],   // Pose 2: UNMU wide, TE narrow, D wide
    [90, 216, 266, 232, 214, 208, 90],   // Pose 3: U & D narrow, NMUTE wide
  ];

  // Cadence matching tinygiant.tv: ~3.5s morph + ~0.5s hold per pose = 16s loop
  const SEG_DUR = 4000;
  const MORPH_DUR = 3500;
  const TOTAL_DUR = SEG_DUR * POSES.length;

  // Exact cubic-bezier(0.497, 0, 0.575, 1) solver (Newton-Raphson)
  function cubicBezier(x1, y1, x2, y2, t) {
    if (t <= 0) return 0;
    if (t >= 1) return 1;
    let u = t;
    for (let i = 0; i < 6; i++) {
      const iu = 1 - u;
      const x = 3 * iu * iu * u * x1 + 3 * iu * u * u * x2 + u * u * u;
      const dx = 3 * iu * iu * x1 + 6 * iu * u * (x2 - x1) + 3 * u * u * (1 - x2);
      if (Math.abs(dx) < 1e-6) break;
      u -= (x - t) / dx;
      u = Math.max(0, Math.min(1, u));
    }
    const iu = 1 - u;
    return 3 * iu * iu * u * y1 + 3 * iu * u * u * y2 + u * u * u;
  }

  const f = (n) => Number(n.toFixed(2));
  const clamp = (v, lo, hi) => Math.max(lo, Math.min(hi, v));

  // Parametric bold geometric letter builders (constant optical weight, zero scaleX distortion)
  function buildU(x, w) {
    const sv = clamp(w * 0.29, 24, 58);
    const sh = 20.5;
    const rxOut = Math.min(w * 0.44, 72);
    const ryOut = 32;
    const innerW = Math.max(12, w - 2 * sv);
    const rxIn = Math.min(innerW * 0.46, 46);
    const ryIn = Math.max(10, ryOut - sh * 0.65);

    const xR = x + w;
    const xIL = x + sv;
    const xIR = xR - sv;
    const yInBot = H - sh;
    const yOutCurve = H - ryOut;
    const yInCurve = Math.max(6, yInBot - ryIn);

    return [
      `M ${f(x)} 0`,
      `H ${f(xIL)}`,
      `V ${f(yInCurve)}`,
      `C ${f(xIL)} ${f(yInCurve + ryIn * 0.58)}, ${f(xIL + rxIn * 0.42)} ${f(yInBot)}, ${f(xIL + rxIn)} ${f(yInBot)}`,
      `H ${f(xIR - rxIn)}`,
      `C ${f(xIR - rxIn * 0.42)} ${f(yInBot)}, ${f(xIR)} ${f(yInCurve + ryIn * 0.58)}, ${f(xIR)} ${f(yInCurve)}`,
      `V 0`,
      `H ${f(xR)}`,
      `V ${f(yOutCurve)}`,
      `C ${f(xR)} ${f(yOutCurve + ryOut * 0.62)}, ${f(xR - rxOut * 0.38)} ${f(H)}, ${f(xR - rxOut)} ${f(H)}`,
      `H ${f(x + rxOut)}`,
      `C ${f(x + rxOut * 0.38)} ${f(H)}, ${f(x)} ${f(yOutCurve + ryOut * 0.62)}, ${f(x)} ${f(yOutCurve)}`,
      `Z`,
    ].join(' ');
  }

  function buildN(x, w) {
    const sv = clamp(w * 0.27, 22, 52);
    const diag = clamp(w * 0.34, 24, 68);
    const xR = x + w;
    const xTopDiagEnd = Math.min(xR - sv - 4, x + diag);
    const xBotDiagStart = Math.max(x + sv + 4, xR - diag);
    const yInnerLeft = H * 0.36;
    const yInnerRight = H * 0.64;

    return [
      `M ${f(x)} 0`,
      `H ${f(xTopDiagEnd)}`,
      `L ${f(xR - sv)} ${f(yInnerRight)}`,
      `V 0`,
      `H ${f(xR)}`,
      `V ${f(H)}`,
      `H ${f(xBotDiagStart)}`,
      `L ${f(x + sv)} ${f(yInnerLeft)}`,
      `V ${f(H)}`,
      `H ${f(x)}`,
      `Z`,
    ].join(' ');
  }

  function buildM(x, w) {
    const sv = clamp(w * 0.2, 20, 52);
    const topArm = clamp(w * 0.28, 26, 76);
    const valleyHalf = clamp(w * 0.08, 6, 22);
    const cx = x + w / 2;
    const xR = x + w;
    const yMidTop = H * 0.62;
    const yInnerTop = H * 0.38;

    return [
      `M ${f(x)} 0`,
      `H ${f(x + topArm)}`,
      `L ${f(cx)} ${f(yMidTop)}`,
      `L ${f(xR - topArm)} 0`,
      `H ${f(xR)}`,
      `V ${f(H)}`,
      `H ${f(xR - sv)}`,
      `V ${f(yInnerTop)}`,
      `L ${f(cx + valleyHalf)} ${f(H)}`,
      `H ${f(cx - valleyHalf)}`,
      `L ${f(x + sv)} ${f(yInnerTop)}`,
      `V ${f(H)}`,
      `H ${f(x)}`,
      `Z`,
    ].join(' ');
  }

  function buildT(x, w) {
    const sh = 21.5;
    const sv = clamp(w * 0.34, 28, 78);
    const sx = x + (w - sv) / 2;
    const xR = x + w;

    return [
      `M ${f(x)} 0`,
      `H ${f(xR)}`,
      `V ${f(sh)}`,
      `H ${f(sx + sv)}`,
      `V ${f(H)}`,
      `H ${f(sx)}`,
      `V ${f(sh)}`,
      `H ${f(x)}`,
      `Z`,
    ].join(' ');
  }

  function buildE(x, w) {
    const sv = clamp(w * 0.28, 24, 58);
    const sh = 19.5;
    const midH = 16.5;
    const midTop = (H - midH) / 2;
    const midBot = midTop + midH;
    const midEnd = x + w - Math.min(20, w * 0.08);
    const xR = x + w;

    return [
      `M ${f(x)} 0`,
      `H ${f(xR)}`,
      `V ${f(sh)}`,
      `H ${f(x + sv)}`,
      `V ${f(midTop)}`,
      `H ${f(midEnd)}`,
      `V ${f(midBot)}`,
      `H ${f(x + sv)}`,
      `V ${f(H - sh)}`,
      `H ${f(xR)}`,
      `V ${f(H)}`,
      `H ${f(x)}`,
      `Z`,
    ].join(' ');
  }

  function buildD(x, w) {
    const sv = clamp(w * 0.28, 24, 58);
    const sh = 19.5;
    const xR = x + w;
    const rxOut = Math.min(w * 0.44, 72);
    const ryOut = H / 2;
    const innerW = Math.max(14, w - sv - clamp(w * 0.24, 22, 54));
    const rxIn = Math.min(innerW * 0.52, 42);
    const ryIn = (H - 2 * sh) / 2;

    const xOutArc = xR - rxOut;
    const xInR = x + sv + innerW;
    const xInArc = Math.max(x + sv, xInR - rxIn);

    // Outer D silhouette (clockwise) + inner counter hole (counter-clockwise for evenodd/nonzero)
    const outer = [
      `M ${f(x)} 0`,
      `H ${f(xOutArc)}`,
      `C ${f(xOutArc + rxOut * 0.62)} 0, ${f(xR)} ${f(ryOut * 0.38)}, ${f(xR)} ${f(ryOut)}`,
      `C ${f(xR)} ${f(H - ryOut * 0.38)}, ${f(xOutArc + rxOut * 0.62)} ${f(H)}, ${f(xOutArc)} ${f(H)}`,
      `H ${f(x)}`,
      `Z`,
    ].join(' ');

    const inner = [
      `M ${f(x + sv)} ${f(sh)}`,
      `V ${f(H - sh)}`,
      `H ${f(xInArc)}`,
      `C ${f(xInArc + rxIn * 0.6)} ${f(H - sh)}, ${f(xInR)} ${f(H - sh - ryIn * 0.4)}, ${f(xInR)} ${f(ryOut)}`,
      `C ${f(xInR)} ${f(sh + ryIn * 0.4)}, ${f(xInArc + rxIn * 0.6)} ${f(sh)}, ${f(xInArc)} ${f(sh)}`,
      `Z`,
    ].join(' ');

    return `${outer} ${inner}`;
  }

  const BUILDERS = [buildU, buildN, buildM, buildU, buildT, buildE, buildD];

  function renderWordmark(paths, widths) {
    // Normalize exact sum to SUM_W to guarantee zero floating-point drift from 1412
    const sum = widths.reduce((a, b) => a + b, 0);
    const k = SUM_W / sum;
    let x = 0;
    for (let i = 0; i < 7; i++) {
      const w = widths[i] * k;
      paths[i].setAttribute('d', BUILDERS[i](x, w));
      x += w + GAP;
    }
  }

  function init() {
    const svgs = Array.from(document.querySelectorAll('[data-unmuted-wordmark]'));
    if (!svgs.length) return;

    const targets = svgs
      .map((svg) => Array.from(svg.querySelectorAll('path[data-glyph]')))
      .filter((paths) => paths.length === 7);

    if (!targets.length) return;

    // Render Pose 0 immediately
    targets.forEach((paths) => renderWordmark(paths, POSES[0]));

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) return;

    let startTime = null;
    const widths = new Array(7);

    function tick(now) {
      if (startTime === null) startTime = now;
      if (!document.hidden) {
        const elapsed = (now - startTime) % TOTAL_DUR;
        const segIdx = Math.floor(elapsed / SEG_DUR);
        const segTime = elapsed - segIdx * SEG_DUR;

        const fromPose = POSES[segIdx];
        const toPose = POSES[(segIdx + 1) % POSES.length];

        let t = 1;
        if (segTime < MORPH_DUR) {
          t = cubicBezier(0.497, 0, 0.575, 1, segTime / MORPH_DUR);
        }

        for (let i = 0; i < 7; i++) {
          widths[i] = fromPose[i] + (toPose[i] - fromPose[i]) * t;
        }

        for (let j = 0; j < targets.length; j++) {
          renderWordmark(targets[j], widths);
        }
      }
      requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
