<?php snippet('header') ?>

<?php
$layouts       = $page->layout()->toLayouts();
$firstLayout   = $layouts->nth(0);
$heroRect      = null;
$bodyLayouts   = $layouts;

// Global sticky-hero rule: if the first layout row is a single-column media rectangle,
// pin it beneath the header while the rest of the page rises smoothly over it on scroll.
if ($firstLayout && $firstLayout->columns()->count() === 1) {
  $firstColBlocks = $firstLayout->columns()->first()->blocks();
  $candidate      = $firstColBlocks->first();
  if ($firstColBlocks->count() === 1 && $candidate && $candidate->type() === 'rectangle' && $candidate->image()->toFile()) {
    $heroRect    = $candidate;
    $bodyLayouts = $layouts->filter(fn ($l) => $l->id() !== $firstLayout->id());
  }
}
?>

<?php if ($heroRect): ?>
  <div class="page-sticky-hero">
    <?= $heroRect ?>
  </div>

  <?php if ($bodyLayouts->isNotEmpty()): ?>
    <div class="page-scroll-sheet">
      <?php snippet('layout', ['layouts' => $bodyLayouts]) ?>
    </div>
  <?php endif ?>
<?php elseif ($layouts->isNotEmpty()): ?>
  <div class="page-scroll-sheet">
    <?php snippet('layout', ['layouts' => $layouts]) ?>
  </div>
<?php else: ?>
  <section class="page-content">
    <h1><?= $page->title()->esc() ?></h1>
  </section>
<?php endif ?>

<?php snippet('footer') ?>
