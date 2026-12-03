<?php snippet('header') ?>

<?php
$allBlocks  = $page->blocks()->toBlocks();
$rectangles = $allBlocks->filterBy('type', 'rectangle');
$headerRect = $rectangles->nth(0);
$heroRect   = $rectangles->nth(1);
$footerRect = $rectangles->filter(function ($b) {
  $txt = (string)$b->text()->value();
  return stripos($txt, 'Privacy Policy') !== false || stripos($txt, 'Via Eugippo') !== false;
})->first();

$usedIds = array_filter([$headerRect?->id(), $heroRect?->id(), $footerRect?->id()]);
$bodyBlocks = $allBlocks->filter(fn ($block) => !in_array($block->id(), $usedIds, true));

$heroLogo = $page->content()->get('hero-logo')->or($page->content()->get('hero_logo'))->toFile();

// Build hero stage styles from the second rectangle block (video + 65% overlay)
$heroStyles = [];
$heroMedia  = null;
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
    $heroStyles[] = '--hero-height: ' . $h . 'px';
  }

  $rawW = trim((string)$heroRect->width()->value());
  if (preg_match('/^\d+(?:\.\d+)?$/', $rawW)) {
    $heroStyles[] = '--hero-max-width: ' . $rawW . 'px';
  } elseif (preg_match('/^(\d+(?:\.\d+)?(?:px|%|vw|rem|em)|auto)$/', $rawW)) {
    $heroStyles[] = '--hero-max-width: ' . $rawW;
  }

  $heroMedia   = $heroRect->image()->toFile();
  $heroIsVideo = $heroMedia && $heroMedia->type() === 'video';
}
?>

<?php if ($heroRect || $heroLogo || $page->headline()->isNotEmpty()): ?>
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

    <?php if ($heroLogo || $page->headline()->isNotEmpty()): ?>
      <div class="home-hero">
        <h1 class="home-title">
          <?php if ($heroLogo): ?>
            <img
              src="<?= $heroLogo->url() ?>"
              alt="<?= $page->headline()->or($site->title())->esc() ?>"
              class="home-title-img"
            >
          <?php else: ?>
            <?= $page->headline()->esc() ?>
          <?php endif ?>
        </h1>
      </div>
    <?php endif ?>
  </section>
<?php endif ?>

<?php if ($bodyBlocks->isNotEmpty() || $page->text()->isNotEmpty()): ?>
  <div class="page-scroll-sheet">
    <?php if ($bodyBlocks->isNotEmpty()): ?>
      <section class="home-blocks">
        <?= $bodyBlocks ?>
      </section>
    <?php endif ?>

    <?php if ($page->text()->isNotEmpty()): ?>
      <section class="home-text-section">
        <div class="home-text">
          <?= $page->text()->kt() ?>
        </div>
      </section>
    <?php endif ?>
  </div>
<?php endif ?>

<?php snippet('footer') ?>
