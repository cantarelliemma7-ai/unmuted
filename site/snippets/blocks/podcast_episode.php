<?php
/** @var \Kirby\Cms\Block $block */

$cover     = $block->cover()->toFile();
$rawAudio  = trim((string)$block->audio_url()->value());
$audioUrl  = $rawAudio !== '' ? (str_starts_with($rawAudio, 'page://') || str_starts_with($rawAudio, 'file://') ? $block->audio_url()->toUrl() : $rawAudio) : null;
$number    = trim((string)$block->number()->value());
$titleText = trim((string)$block->title()->value());
$fullTitle = $number !== '' && $titleText !== '' ? $number . ' - ' . $titleText : ($titleText !== '' ? $titleText : $number);
$isSpotify = $audioUrl && preg_match('#(open\.spotify\.com/|spotify:(episode|track|show|playlist|album):)#i', $audioUrl);
$hasAside  = (bool)($cover || $audioUrl);
?>
<article class="block-podcast-episode<?= $cover ? ' has-cover' : '' ?><?= $hasAside ? ' has-aside' : '' ?>">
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

    <?php if ($block->date()->isNotEmpty()): ?>
      <div class="block-podcast-meta">
        <span class="block-podcast-date"><?= $block->date()->esc() ?></span>
      </div>
    <?php endif ?>
  </div>

  <?php if ($hasAside): ?>
    <div class="block-podcast-aside">
      <?php if ($cover): ?>
        <div class="block-podcast-cover">
          <img src="<?= $cover->url() ?>" alt="<?= esc($fullTitle, 'attr') ?>" class="block-podcast-img">
        </div>
      <?php endif ?>

      <?php if ($audioUrl): ?>
        <?php snippet('spotify-player', ['url' => $audioUrl, 'title' => $fullTitle]) ?>
        <?php if (!$isSpotify): ?>
          <a href="<?= esc($audioUrl, 'attr') ?>" class="block-cta-btn block-cta-btn--burgundy" target="_blank" rel="noopener">
            Ascolta &rarr;
          </a>
        <?php endif ?>
      <?php endif ?>
    </div>
  <?php endif ?>
</article>
