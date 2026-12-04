<?php
/** @var \Kirby\Cms\Block $block */

$cover     = $block->cover()->toFile();
$audioUrl  = $block->audio_url()->isNotEmpty() ? $block->audio_url()->toUrl() : null;
$number    = trim((string)$block->number()->value());
$titleText = trim((string)$block->title()->value());
$fullTitle = $number !== '' && $titleText !== '' ? $number . ' - ' . $titleText : ($titleText !== '' ? $titleText : $number);
?>
<article class="block-podcast-episode<?= $cover ? ' has-cover' : '' ?>">
  <?php if ($cover): ?>
    <div class="block-podcast-cover">
      <img src="<?= $cover->url() ?>" alt="<?= esc($fullTitle, 'attr') ?>" class="block-podcast-img">
    </div>
  <?php endif ?>

  <div class="block-podcast-body">
    <?php if ($fullTitle !== ''): ?>
      <h3 class="block-podcast-title"><?= esc($fullTitle) ?></h3>
    <?php endif ?>

    <?php if ($block->guests()->isNotEmpty()): ?>
      <p class="block-podcast-guests">con <?= $block->guests()->esc() ?></p>
    <?php endif ?>

    <?php if ($block->description()->isNotEmpty()): ?>
      <div class="block-podcast-text"><?= $block->description() ?></div>
    <?php endif ?>

    <div class="block-podcast-meta">
      <?php if ($block->date()->isNotEmpty()): ?>
        <span class="block-podcast-date"><?= $block->date()->esc() ?></span>
      <?php endif ?>

      <?php if ($audioUrl): ?>
        <a href="<?= esc($audioUrl, 'attr') ?>" class="block-cta-btn block-cta-btn--burgundy" target="_blank" rel="noopener">
          Ascolta &rarr;
        </a>
      <?php endif ?>
    </div>
  </div>
</article>
