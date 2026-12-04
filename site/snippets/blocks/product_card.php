<?php
/** @var \Kirby\Cms\Block $block */

$image   = $block->image()->toFile();
$linkUrl = $block->link()->isNotEmpty() ? $block->link()->toUrl() : null;
?>
<article class="block-product-card">
  <?php if ($image): ?>
    <div class="block-product-media">
      <?php if ($block->badge()->isNotEmpty()): ?>
        <span class="block-product-badge"><?= $block->badge()->esc() ?></span>
      <?php endif ?>
      <?php if ($linkUrl): ?>
        <a href="<?= esc($linkUrl, 'attr') ?>" class="block-product-img-link">
          <img src="<?= $image->url() ?>" alt="<?= $block->name()->or($image->alt())->esc() ?>" class="block-product-img">
        </a>
      <?php else: ?>
        <img src="<?= $image->url() ?>" alt="<?= $block->name()->or($image->alt())->esc() ?>" class="block-product-img">
      <?php endif ?>
    </div>
  <?php endif ?>

  <div class="block-product-caption">
    <div class="block-event-header">
      <?php if ($block->name()->isNotEmpty()): ?>
        <h3 class="block-event-title">
          <?php if ($linkUrl): ?>
            <a href="<?= esc($linkUrl, 'attr') ?>"><?= $block->name()->esc() ?></a>
          <?php else: ?>
            <?= $block->name()->esc() ?>
          <?php endif ?>
        </h3>
      <?php endif ?>
      <?php if ($block->price()->isNotEmpty()): ?>
        <span class="block-event-date"><?= $block->price()->esc() ?></span>
      <?php endif ?>
    </div>

    <?php if ($block->description()->isNotEmpty()): ?>
      <div class="block-event-text"><?= $block->description() ?></div>
    <?php endif ?>
  </div>
</article>
