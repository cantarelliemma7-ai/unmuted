<?php
/** @var \Kirby\Cms\Block $block */

if ($block->label()->isEmpty() || $block->link()->isEmpty()) {
  return;
}

$variant = (string)$block->variant()->or('burgundy')->value();
$align   = (string)$block->align()->or('left')->value();
$href    = $block->link()->toUrl();

if (!in_array($variant, ['burgundy', 'sky', 'outline'], true)) {
  $variant = 'burgundy';
}
if (!in_array($align, ['left', 'center', 'right'], true)) {
  $align = 'left';
}

$rawRadius = trim((string)$block->radius()->value());
$btnStyle  = '';
if ($rawRadius !== '') {
  if (preg_match('/^(\d+(?:\.\d+)?)%$/', $rawRadius, $m)) {
    // Circular corner fillet ("raccordo") proportional to the button height,
    // avoiding the elliptical distortion of raw CSS percentage border-radius on wide buttons.
    $factor   = max(0, min(50, (float)$m[1])) / 100;
    $btnStyle = ' style="border-radius: calc(var(--btn-height, 2.6875rem) * ' . round($factor, 4) . ')"';
  } elseif (preg_match('/^(\d+(?:\.\d+)?)px$/i', $rawRadius, $m)) {
    $btnStyle = ' style="border-radius: ' . round(((float)$m[1]) / 16, 4) . 'rem"';
  } elseif (preg_match('/^\d+(?:\.\d+)?(?:rem|em)$/', $rawRadius)) {
    $btnStyle = ' style="border-radius: ' . esc($rawRadius, 'attr') . '"';
  }
}
?>
<div class="block-cta-wrap block-cta-wrap--<?= $align ?>">
  <a href="<?= esc($href, 'attr') ?>" class="block-cta-btn block-cta-btn--<?= $variant ?>"<?= $btnStyle ?>>
    <?= $block->label()->esc() ?>
  </a>
</div>
