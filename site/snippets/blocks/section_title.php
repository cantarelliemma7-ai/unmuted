<?php
/** @var \Kirby\Cms\Block $block */

if ($block->text()->isEmpty()) {
  return;
}

$style = (string)$block->style()->or('wide-black')->value();
$align = (string)$block->align()->or('center')->value();
$color = trim((string)$block->color()->or('#64002f')->value());

if (!in_array($style, ['wide-black', 'wide-ultra'], true)) {
  $style = 'wide-black';
}
if (!in_array($align, ['left', 'center', 'right'], true)) {
  $align = 'center';
}
if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) {
  $color = '#64002f';
}

$linkUrl = $block->link()->isNotEmpty() ? $block->link()->toUrl() : null;
?>
<h2
  class="block-section-title block-section-title--<?= $style ?> block-section-title--<?= $align ?>"
  style="color: <?= $color ?>"
>
  <?php if ($linkUrl): ?>
    <a href="<?= esc($linkUrl, 'attr') ?>" class="block-section-title-link"><?= $block->text()->esc() ?></a>
  <?php else: ?>
    <?= $block->text()->esc() ?>
  <?php endif ?>
</h2>
