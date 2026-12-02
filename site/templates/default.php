<?php snippet('header') ?>

<?php
$blocks = $page->blocks()->toBlocks();
$firstBlock  = $blocks->nth(0);
$secondBlock = $blocks->nth(1);

// Pattern: a hero media rectangle followed by a heading block overlays the heading
// 14px below the header bar on top of the hero rectangle (e.g. risma and inner pages).
$hasHeroOverlay =
  $firstBlock && $firstBlock->type() === 'rectangle' && $firstBlock->image()->toFile() &&
  $secondBlock && $secondBlock->type() === 'heading';
?>

<?php if ($hasHeroOverlay): ?>
  <?php
  $heroMedia   = $firstBlock->image()->toFile();
  $heroIsVideo = $heroMedia && $heroMedia->type() === 'video';

  $bg = trim((string)$firstBlock->bg_color()->or('#64002f')->value());
  if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $bg)) {
    $bg = '#64002f';
  }
  $pct = $firstBlock->overlay_opacity()->isNotEmpty()
    ? max(0, min(100, (float)$firstBlock->overlay_opacity()->value()))
    : 65;
  $h = $firstBlock->height()->isNotEmpty() ? (float)$firstBlock->height()->value() : 694;

  $heroStyles = [
    '--hero-overlay-bg: ' . $bg,
    '--hero-overlay-opacity: ' . round($pct / 100, 4),
    '--hero-height: ' . ($h > 0 ? $h : 694) . 'px',
  ];

  $headingTag  = $secondBlock->level()->or('h1')->value();
  $restBlocks  = $blocks->filter(fn ($b) => $b->id() !== $firstBlock->id() && $b->id() !== $secondBlock->id());
  ?>
  <section class="page-hero-stage" style="<?= implode('; ', $heroStyles) ?>">
    <?php if ($heroIsVideo): ?>
      <video class="home-hero-media" autoplay muted loop playsinline preload="auto">
        <source src="<?= $heroMedia->url() ?>" type="<?= esc($heroMedia->mime(), 'attr') ?>">
      </video>
    <?php else: ?>
      <img src="<?= $heroMedia->url() ?>" alt="<?= $secondBlock->text()->or($page->title())->esc() ?>" class="home-hero-media">
    <?php endif ?>
    <div class="home-hero-overlay" aria-hidden="true"></div>

    <div class="page-hero-heading-wrap">
      <<?= $headingTag ?> class="page-hero-title"><?= $secondBlock->text()->esc() ?></<?= $headingTag ?>>
    </div>
  </section>

  <?php if ($restBlocks->isNotEmpty()): ?>
    <section class="page-blocks">
      <?= $restBlocks ?>
    </section>
  <?php endif ?>
<?php elseif ($blocks->isNotEmpty()): ?>
  <section class="page-blocks">
    <?= $blocks ?>
  </section>
<?php else: ?>
  <section class="page-content">
    <h1><?= $page->title()->esc() ?></h1>
  </section>
<?php endif ?>

<?php if ($page->text()->isNotEmpty()): ?>
  <section class="page-content">
    <div class="page-text">
      <?= $page->text()->kt() ?>
    </div>
  </section>
<?php endif ?>

<?php snippet('footer') ?>
