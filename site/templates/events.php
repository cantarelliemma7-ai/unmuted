<?php snippet('header') ?>

<?php
$layouts     = $page->layout()->toLayouts();
$firstLayout = $layouts->nth(0);
$heroRect    = null;
$bodyLayouts = $layouts;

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

$events = $page->uid() !== 'podcast'
  ? $page->children()->listed()->filterBy('intendedTemplate', 'event')
  : new \Kirby\Cms\Pages();
?>

<?php if ($heroRect): ?>
  <div class="page-sticky-hero">
    <?= $heroRect ?>
  </div>
<?php endif ?>

<div class="page-scroll-sheet">
  <?php if ($bodyLayouts->isNotEmpty()): ?>
    <?php snippet('layout', ['layouts' => $bodyLayouts]) ?>
  <?php elseif (!$heroRect): ?>
    <section class="page-content">
      <h1><?= $page->title()->esc() ?></h1>
    </section>
  <?php endif ?>

  <?php if ($events->isNotEmpty()): ?>
    <section
      class="layout-row layout-row--bg-cream layout-row--py-medium events-collection-section"
      style="--layout-px: clamp(1rem, 2.3611vw, 2.125rem); --layout-gap: clamp(1.25rem, 3.6806vw, 3.3125rem);"
    >
      <div class="layout-grid">
        <div class="layout-col" style="--col-span: 12">
          <div class="block-collection-grid" data-count="<?= $events->count() ?>">
            <?php foreach ($events as $eventItem): ?>
              <?php snippet('cards/event', ['item' => $eventItem]) ?>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </section>
  <?php endif ?>
</div>

<?php snippet('footer') ?>
