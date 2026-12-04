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
?>
<div class="block-cta-wrap block-cta-wrap--<?= $align ?>">
  <a href="<?= esc($href, 'attr') ?>" class="block-cta-btn block-cta-btn--<?= $variant ?>">
    <?= $block->label()->esc() ?>
  </a>
</div>
