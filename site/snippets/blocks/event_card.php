<?php
/** @var \Kirby\Cms\Block $block */

$image      = $block->image()->toFile();
$popupImage = $block->popup_image()->toFile();
$linkUrl    = $block->link()->isNotEmpty() ? $block->link()->toUrl() : null;
$isDateTop  = page()->uid() === 'podcast';

// Fallback: if no explicit link is set on Podcast cards, automatically link to the matching child episode page.
if (!$linkUrl && $isDateTop && $block->title()->isNotEmpty()) {
  $needle = mb_strtolower(trim((string)$block->title()->value()));
  foreach (page()->children()->listed() as $child) {
    if (mb_strtolower(trim((string)$child->title()->value())) === $needle) {
      $linkUrl = $child->url();
      break;
    }
  }
}

$targetHref = $popupImage ? $popupImage->url() : $linkUrl;
$lightboxAttr = $popupImage
  ? ' data-lightbox-src="' . esc($popupImage->url(), 'attr') . '" data-lightbox-alt="' . esc($block->title()->or($popupImage->alt())->value(), 'attr') . '"'
  : '';
?>
<article class="block-event-card block-event-card--custom">
  <?php if ($isDateTop && $block->date()->isNotEmpty()): ?>
    <div class="block-event-top-meta">
      <span class="block-event-date"><?= $block->date()->esc() ?></span>
    </div>
  <?php endif ?>

  <?php if ($image): ?>
    <?php if ($targetHref): ?>
      <a href="<?= esc($targetHref, 'attr') ?>" class="block-event-media"<?= $lightboxAttr ?>>
        <img src="<?= $image->url() ?>" alt="<?= $block->title()->or($image->alt())->esc() ?>" class="block-event-img">
      </a>
    <?php else: ?>
      <div class="block-event-media">
        <img src="<?= $image->url() ?>" alt="<?= $block->title()->or($image->alt())->esc() ?>" class="block-event-img">
      </div>
    <?php endif ?>
  <?php else: ?>
    <?php if ($targetHref): ?>
      <a href="<?= esc($targetHref, 'attr') ?>" class="block-event-media is-empty"<?= $lightboxAttr ?> aria-label="<?= $block->title()->esc('attr') ?>"></a>
    <?php else: ?>
      <div class="block-event-media is-empty" aria-hidden="true"></div>
    <?php endif ?>
  <?php endif ?>

  <div class="block-event-caption">
    <?php if ($block->location()->isNotEmpty()): ?>
      <p class="block-event-location"><?= $block->location()->esc() ?></p>
    <?php endif ?>

    <div class="block-event-header">
      <?php if ($block->title()->isNotEmpty()): ?>
        <h3 class="block-event-title">
          <?php if ($targetHref): ?>
            <a href="<?= esc($targetHref, 'attr') ?>"<?= $lightboxAttr ?>><?= $block->title()->esc() ?></a>
          <?php else: ?>
            <?= $block->title()->esc() ?>
          <?php endif ?>
        </h3>
      <?php endif ?>
      <?php if (!$isDateTop && $block->date()->isNotEmpty()): ?>
        <span class="block-event-date"><?= $block->date()->esc() ?></span>
      <?php endif ?>
    </div>

    <?php if ($block->description()->isNotEmpty()): ?>
      <?php if ($isDateTop && $targetHref): ?>
        <a href="<?= esc($targetHref, 'attr') ?>" class="block-event-text block-event-text-link"<?= $lightboxAttr ?>><?= $block->description() ?></a>
      <?php else: ?>
        <div class="block-event-text"><?= $block->description() ?></div>
      <?php endif ?>
    <?php endif ?>
  </div>
</article>
