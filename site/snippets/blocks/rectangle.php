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

// Sanitize CSS width value into relative units: treat 1440 / 1440px (Figma artboard width) as 100%
$widthCss = null;
if ($rawWidth !== '') {
  if ($rawWidth === '1440' || strtolower($rawWidth) === '1440px') {
    $widthCss = '100%';
  } elseif (preg_match('/^(\d+(?:\.\d+)?)(?:px)?$/i', $rawWidth, $m)) {
    $widthCss = 'min(100%, ' . round(((float)$m[1]) / 16, 4) . 'rem)';
  } elseif (preg_match('/^(\d+(?:\.\d+)?(?:%|vw|rem|em)|auto)$/', $rawWidth)) {
    $widthCss = $rawWidth;
  }
}

$styles = [
  '--rect-bg: ' . $bgColor,
  '--rect-fg: ' . $textColor,
  '--rect-radius: ' . ($radius > 0 ? round($radius / 16, 4) . 'rem' : '0'),
  '--rect-overlay-opacity: ' . $overlayOpacity,
];

if ($widthCss !== null) {
  $styles[] = '--rect-width: ' . $widthCss;
}

if ($height !== null && $height > 0) {
  $hRem = round($height / 16, 4);
  $hVw  = round(($height / 1440) * 100, 4);
  $hMin = round(min($hRem, max(14, $hRem * 0.52)), 4);
  $styles[] = '--rect-height: clamp(' . $hMin . 'rem, ' . $hVw . 'vw, ' . $hRem . 'rem)';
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

  <?php if ($block->title()->isNotEmpty() || $block->text()->isNotEmpty() || !empty($ctaBlock)): ?>
    <div class="block-rectangle-content">
      <?php if ($block->title()->isNotEmpty()): ?>
        <?php
        $rectTitleText = trim((string)$block->title()->value());
        $rectTitleLen  = mb_strlen($rectTitleText);
        $rectTitleStyle = '';
        if ($rectTitleLen > 14) {
          $scale = max(0.45, min(1, 13.5 / $rectTitleLen));
          $vw    = round(7.9167 * $scale, 4);
          $rem   = round(7.125 * $scale, 4);
          $min   = round(max(1.5, 2 * $scale), 4);
          $rectTitleStyle = ' style="font-size: clamp(' . $min . 'rem, ' . $vw . 'vw, ' . $rem . 'rem)"';
        }
        ?>
        <h2 class="block-rectangle-title"<?= $rectTitleStyle ?>><?= $block->title()->esc() ?></h2>
      <?php endif ?>
      <?php if ($block->text()->isNotEmpty() || !empty($ctaBlock)): ?>
        <div class="block-rectangle-body<?= !empty($ctaBlock) ? ' has-cta' : '' ?>">
          <?php if ($block->text()->isNotEmpty()): ?>
            <div class="block-rectangle-text"><?= $block->text() ?></div>
          <?php endif ?>
          <?php if (!empty($ctaBlock)): ?>
            <div class="block-rectangle-cta">
              <?= $ctaBlock ?>
            </div>
          <?php endif ?>
        </div>
      <?php endif ?>
    </div>
  <?php endif ?>
</<?= $tag ?>>
