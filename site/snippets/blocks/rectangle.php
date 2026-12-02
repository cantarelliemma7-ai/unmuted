<?php
/** @var \Kirby\Cms\Block $block */

$bgColor   = trim((string)$block->bg_color()->or('#6DA6D0')->value());
$textColor = trim((string)$block->text_color()->or('#0E0E0E')->value());

if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $bgColor)) {
  $bgColor = '#6DA6D0';
}
if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $textColor)) {
  $textColor = '#0E0E0E';
}

$rawWidth  = trim((string)$block->width()->value());
$height    = $block->height()->isNotEmpty() ? (float)$block->height()->value() : null;
$radius    = $block->radius()->isNotEmpty() ? (float)$block->radius()->value() : 0;
$image     = $block->image()->toFile();
$linkUrl   = $block->link()->isNotEmpty() ? $block->link()->toUrl() : null;

// Sanitize CSS width value (allow bare numbers as px, or px, %, vw, rem, em, auto)
$widthCss = null;
if ($rawWidth !== '') {
  if (preg_match('/^\d+(?:\.\d+)?$/', $rawWidth)) {
    $widthCss = $rawWidth . 'px';
  } elseif (preg_match('/^(\d+(?:\.\d+)?(?:px|%|vw|rem|em)|auto)$/', $rawWidth)) {
    $widthCss = $rawWidth;
  }
}

$styles = [
  '--rect-bg: ' . $bgColor,
  '--rect-fg: ' . $textColor,
  '--rect-radius: ' . $radius . 'px',
];

if ($widthCss !== null) {
  $styles[] = '--rect-width: ' . $widthCss;
}

if ($height !== null && $height > 0) {
  $styles[] = '--rect-height: ' . $height . 'px';
}

$tag  = $linkUrl ? 'a' : 'div';
$href = $linkUrl ? ' href="' . esc($linkUrl, 'attr') . '"' : '';
?>
<<?= $tag ?><?= $href ?> class="block-rectangle<?= $image ? ' has-image' : '' ?>" style="<?= implode('; ', $styles) ?>">
  <?php if ($image): ?>
    <img src="<?= $image->url() ?>" alt="<?= $block->title()->or($image->alt())->esc() ?>" class="block-rectangle-img">
  <?php endif ?>

  <?php if ($block->title()->isNotEmpty() || $block->text()->isNotEmpty()): ?>
    <div class="block-rectangle-content">
      <?php if ($block->title()->isNotEmpty()): ?>
        <h2 class="block-rectangle-title"><?= $block->title()->esc() ?></h2>
      <?php endif ?>
      <?php if ($block->text()->isNotEmpty()): ?>
        <div class="block-rectangle-text"><?= $block->text() ?></div>
      <?php endif ?>
    </div>
  <?php endif ?>
</<?= $tag ?>>
