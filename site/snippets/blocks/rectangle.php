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

$rawWidth = trim((string)$block->width()->value());
$height   = $block->height()->isNotEmpty() ? (float)$block->height()->value() : null;
$radius   = $block->radius()->isNotEmpty() ? (float)$block->radius()->value() : 0;

$overlayPct = $block->overlay_opacity()->isNotEmpty()
  ? max(0, min(100, (float)$block->overlay_opacity()->value()))
  : 65;
$overlayOpacity = round($overlayPct / 100, 4);

$media   = $block->image()->toFile();
$isVideo = $media && $media->type() === 'video';
$linkUrl = $block->link()->isNotEmpty() ? $block->link()->toUrl() : null;

// Sanitize CSS width value: treat 1440 / 1440px (Figma artboard width) as full screen 100%
$widthCss = null;
if ($rawWidth !== '') {
  if ($rawWidth === '1440' || strtolower($rawWidth) === '1440px') {
    $widthCss = '100%';
  } elseif (preg_match('/^\d+(?:\.\d+)?$/', $rawWidth)) {
    $widthCss = $rawWidth . 'px';
  } elseif (preg_match('/^(\d+(?:\.\d+)?(?:px|%|vw|rem|em)|auto)$/', $rawWidth)) {
    $widthCss = $rawWidth;
  }
}

$styles = [
  '--rect-bg: ' . $bgColor,
  '--rect-fg: ' . $textColor,
  '--rect-radius: ' . $radius . 'px',
  '--rect-overlay-opacity: ' . $overlayOpacity,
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
<<?= $tag ?><?= $href ?> class="block-rectangle<?= $media ? ' has-media' : '' ?><?= $isVideo ? ' has-video' : '' ?>" style="<?= implode('; ', $styles) ?>">
  <?php if ($isVideo): ?>
    <video class="block-rectangle-media" autoplay muted loop playsinline preload="auto">
      <source src="<?= $media->url() ?>" type="<?= esc($media->mime(), 'attr') ?>">
    </video>
    <div class="block-rectangle-overlay" aria-hidden="true"></div>
  <?php elseif ($media): ?>
    <img src="<?= $media->url() ?>" alt="<?= $block->title()->or($media->alt())->esc() ?>" class="block-rectangle-media">
    <div class="block-rectangle-overlay" aria-hidden="true"></div>
  <?php endif ?>

  <?php if ($block->title()->isNotEmpty() || $block->text()->isNotEmpty()): ?>
    <div class="block-rectangle-content">
      <?php if ($block->title()->isNotEmpty()): ?>
        <h2 class="block-rectangle-title" aria-label="<?= $block->title()->esc() ?>">
          <svg class="block-rectangle-title-svg" viewBox="0 0 1412 107" preserveAspectRatio="xMidYMid meet" role="presentation" aria-hidden="true">
            <text
              x="0"
              y="95"
              textLength="1412"
              lengthAdjust="spacingAndGlyphs"
            ><?= $block->title()->esc() ?></text>
          </svg>
        </h2>
      <?php endif ?>
      <?php if ($block->text()->isNotEmpty()): ?>
        <div class="block-rectangle-text"><?= $block->text() ?></div>
      <?php endif ?>
    </div>
  <?php endif ?>
</<?= $tag ?>>
