<?php snippet('header') ?>

<?php
$cover   = $page->cover()->toFile() ?? $page->images()->first();
$layouts = $page->layout()->toLayouts();
?>

<?php if ($cover): ?>
  <div class="page-sticky-hero">
    <div class="block-rectangle has-media" style="--rect-bg: #64002f; --rect-overlay-opacity: 0.25; --rect-height: clamp(20rem, 48.1944vw, 43.375rem); --rect-width: 100%; --rect-radius: 0;">
      <img src="<?= $cover->url() ?>" alt="<?= $page->title()->esc() ?>" class="block-rectangle-media">
      <div class="block-rectangle-overlay" aria-hidden="true"></div>
    </div>
  </div>
<?php endif ?>

<div class="page-scroll-sheet">
  <section class="layout-row layout-row--bg-cream layout-row--py-medium" style="--layout-px: clamp(1rem, 2.3611vw, 2.125rem); --layout-gap: clamp(1.25rem, 3.6806vw, 3.3125rem);">
    <div class="layout-grid">
      <div class="layout-col" style="--col-span: 12">
        <?php if ($page->author()->isNotEmpty() || $page->publisher()->isNotEmpty() || $page->price()->isNotEmpty()): ?>
          <p class="block-event-location">
            <?php
            $metaParts = array_filter([
              trim((string)$page->author()->value()),
              trim((string)$page->publisher()->value()),
              trim((string)$page->price()->value()),
            ], fn ($v) => $v !== '');
            echo esc(implode(' · ', $metaParts));
            ?>
          </p>
        <?php endif ?>

        <h1 class="block-section-title block-section-title--wide-black block-section-title--left">
          <?= $page->title()->esc() ?>
        </h1>

        <?php if ($page->isbn()->isNotEmpty()): ?>
          <p class="block-book-isbn"><?= $page->isbn()->esc() ?></p>
        <?php endif ?>

        <?php if ($page->description()->isNotEmpty()): ?>
          <div class="page-text">
            <?= $page->description() ?>
          </div>
        <?php endif ?>

        <?php if ($parent = $page->parent()): ?>
          <div class="block-cta-wrap block-cta-wrap--left">
            <a href="<?= $parent->url() ?>" class="block-cta-btn block-cta-btn--outline">
              ← Torna a <?= $parent->title()->esc() ?>
            </a>
          </div>
        <?php endif ?>
      </div>
    </div>
  </section>

  <?php if ($layouts->isNotEmpty()): ?>
    <?php snippet('layout', ['layouts' => $layouts]) ?>
  <?php endif ?>
</div>

<?php snippet('footer') ?>
