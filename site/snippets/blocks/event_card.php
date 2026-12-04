<?php
/** @var \Kirby\Cms\Block $block */

$image   = $block->image()->toFile();
$linkUrl = $block->link()->isNotEmpty() ? $block->link()->toUrl() : null;
?>
<article class="block-event-card block-event-card--custom">
  <?php if ($image): ?>
    <?php if ($linkUrl): ?>
      <a href="<?= esc($linkUrl, 'attr') ?>" class="block-event-media">
        <img src="<?= $image->url() ?>" alt="<?= $block->title()->or($image->alt())->esc() ?>" class="block-event-img">
      </a>
    <?php else: ?>
      <div class="block-event-media">
        <img src="<?= $image->url() ?>" alt="<?= $block->title()->or($image->alt())->esc() ?>" class="block-event-img">
      </div>
    <?php endif ?>
  <?php endif ?>

  <div class="block-event-caption">
    <?php if ($block->location()->isNotEmpty()): ?>
      <p class="block-event-location"><?= $block->location()->esc() ?></p>
    <?php endif ?>

    <div class="block-event-header">
      <?php if ($block->title()->isNotEmpty()): ?>
        <h3 class="block-event-title">
          <?php if ($linkUrl): ?>
            <a href="<?= esc($linkUrl, 'attr') ?>"><?= $block->title()->esc() ?></a>
          <?php else: ?>
            <?= $block->title()->esc() ?>
          <?php endif ?>
        </h3>
      <?php endif ?>
      <?php if ($block->date()->isNotEmpty()): ?>
        <span class="block-event-date"><?= $block->date()->esc() ?></span>
      <?php endif ?>
    </div>

    <?php if ($block->description()->isNotEmpty()): ?>
      <div class="block-event-text"><?= $block->description() ?></div>
    <?php endif ?>
  </div>
</article>
