<?php snippet('header') ?>

<?php
$layouts      = $page->layout()->toLayouts();
$firstLayout  = $layouts->nth(0);
$heroRect     = null;
$bodyLayouts  = $layouts;

// If the first layout row is a single-column media rectangle, render it as the sticky hero
// with the animated UNMUTED wordmark overlaid on top.
if ($firstLayout && $firstLayout->columns()->count() === 1) {
  $firstColBlocks = $firstLayout->columns()->first()->blocks();
  $candidate      = $firstColBlocks->first();
  if ($firstColBlocks->count() === 1 && $candidate && $candidate->type() === 'rectangle' && $candidate->image()->toFile()) {
    $heroRect    = $candidate;
    $bodyLayouts = $layouts->filter(fn ($l) => $l->id() !== $firstLayout->id());
  }
}

$heroStyles  = [];
$heroMedia   = null;
$heroIsVideo = false;
if ($heroRect) {
  $bg = trim((string)$heroRect->bg_color()->or('#64002f')->value());
  if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $bg)) {
    $bg = '#64002f';
  }
  $heroStyles[] = '--hero-overlay-bg: ' . $bg;

  $pct = $heroRect->overlay_opacity()->isNotEmpty()
    ? max(0, min(100, (float)$heroRect->overlay_opacity()->value()))
    : 65;
  $heroStyles[] = '--hero-overlay-opacity: ' . round($pct / 100, 4);

  $h = $heroRect->height()->isNotEmpty() ? (float)$heroRect->height()->value() : 694;
  if ($h > 0) {
    $hRem = round($h / 16, 4);
    $hVw  = round(($h / 1440) * 100, 4);
    $hMin = round(min($hRem, max(20, $hRem * 0.52)), 4);
    $heroStyles[] = '--hero-height: clamp(' . $hMin . 'rem, ' . $hVw . 'vw, ' . $hRem . 'rem)';
  }

  $heroMedia   = $heroRect->image()->toFile();
  $heroIsVideo = $heroMedia && $heroMedia->type() === 'video';
}
?>

<?php if ($heroRect || $page->headline()->isNotEmpty()): ?>
  <section class="home-hero-stage<?= $heroMedia ? ' has-media' : '' ?>"<?= $heroStyles ? ' style="' . implode('; ', $heroStyles) . '"' : '' ?>>
    <?php if ($heroIsVideo): ?>
      <video class="home-hero-media" autoplay muted loop playsinline preload="auto">
        <source src="<?= $heroMedia->url() ?>" type="<?= esc($heroMedia->mime(), 'attr') ?>">
      </video>
      <div class="home-hero-overlay" aria-hidden="true"></div>
    <?php elseif ($heroMedia): ?>
      <img src="<?= $heroMedia->url() ?>" alt="<?= $heroRect->title()->or($heroMedia->alt())->esc() ?>" class="home-hero-media">
      <div class="home-hero-overlay" aria-hidden="true"></div>
    <?php elseif ($heroRect): ?>
      <div class="home-hero-overlay" aria-hidden="true"></div>
    <?php endif ?>

    <div class="home-hero">
      <h1 class="home-title">
        <?php snippet('unmuted-wordmark', [
          'variant' => 'hero',
          'label'   => $page->headline()->or($site->title())->esc(),
        ]) ?>
      </h1>
    </div>
  </section>
<?php endif ?>

<?php if ($bodyLayouts->isNotEmpty()): ?>
  <div class="page-scroll-sheet">
    <?php snippet('layout', ['layouts' => $bodyLayouts]) ?>
  </div>
<?php endif ?>

<?php snippet('footer') ?>
