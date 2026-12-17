<?php snippet('header') ?>

<?php
$cover     = $page->cover()->toFile() ?? $page->images()->first();
$layouts   = $page->layout()->toLayouts();
$rawAudio  = trim((string)$page->audio_url()->value());
$audioUrl  = $rawAudio !== '' ? (str_starts_with($rawAudio, 'page://') || str_starts_with($rawAudio, 'file://') ? $page->audio_url()->toUrl() : $rawAudio) : null;
$number    = trim((string)$page->number()->value());
$titleText = trim((string)$page->title()->value());
$fullTitle = $number !== '' && $titleText !== '' ? $number . ' - ' . $titleText : ($titleText !== '' ? $titleText : $number);
$isSpotify = $audioUrl && preg_match('#(open\.spotify\.com/|spotify:(episode|track|show|playlist|album):)#i', $audioUrl);
?>

<?php if ($cover): ?>
  <div class="page-sticky-hero">
    <div class="block-rectangle has-media" style="--rect-bg: #640e32; --rect-overlay-opacity: 0.65; --rect-height: clamp(20rem, 48.1944vw, 43.375rem); --rect-width: 100%; --rect-radius: 0;">
      <img src="<?= $cover->url() ?>" alt="<?= esc($fullTitle, 'attr') ?>" class="block-rectangle-media">
      <div class="block-rectangle-overlay" aria-hidden="true"></div>
    </div>
  </div>
<?php endif ?>

<div class="page-scroll-sheet">
  <section class="layout-row layout-row--bg-cream layout-row--py-medium" style="--layout-px: var(--edge); --layout-gap: clamp(1.25rem, 3.6806vw, 3.3125rem);">
    <div class="layout-grid">
      <div class="layout-col" style="--col-span: 12">
        <?php if ($number !== '' || $page->date()->isNotEmpty()): ?>
          <p class="block-event-location">
            <?= esc($number) ?><?= ($number !== '' && $page->date()->isNotEmpty()) ? ' · ' : '' ?><?= $page->date()->esc() ?>
          </p>
        <?php endif ?>

        <h1 class="block-section-title block-section-title--wide-black block-section-title--left">
          <?= $page->title()->esc() ?>
        </h1>

        <?php if ($page->guests()->isNotEmpty()): ?>
          <p class="block-podcast-guests">con <?= $page->guests()->esc() ?></p>
        <?php endif ?>

        <?php if ($audioUrl): ?>
          <div class="event-detail-player">
            <?php snippet('spotify-player', ['url' => $audioUrl, 'title' => $fullTitle]) ?>
            <?php if (!$isSpotify): ?>
              <div class="block-cta-wrap block-cta-wrap--left">
                <a href="<?= esc($audioUrl, 'attr') ?>" class="block-cta-btn block-cta-btn--burgundy" target="_blank" rel="noopener">
                  Ascolta &rarr;
                </a>
              </div>
            <?php endif ?>
          </div>
        <?php endif ?>

        <?php if ($page->description()->isNotEmpty()): ?>
          <div class="page-text">
            <?= $page->description() ?>
          </div>
        <?php endif ?>
      </div>
    </div>
  </section>

  <?php if ($layouts->isNotEmpty()): ?>
    <?php snippet('layout', ['layouts' => $layouts]) ?>
  <?php endif ?>

  <?php if ($parent = $page->parent()): ?>
    <section class="layout-row layout-row--bg-cream layout-row--py-small" style="--layout-px: var(--edge); --layout-gap: clamp(1.25rem, 3.6806vw, 3.3125rem);">
      <div class="layout-grid">
        <div class="layout-col" style="--col-span: 12">
          <div class="block-cta-wrap block-cta-wrap--left">
            <a href="<?= $parent->url() ?>" class="block-cta-btn block-cta-btn--outline">
              ← Torna a <?= $parent->title()->esc() ?>
            </a>
          </div>
        </div>
      </div>
    </section>
  <?php endif ?>
</div>

<?php snippet('footer') ?>
