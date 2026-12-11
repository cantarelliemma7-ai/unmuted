<?php
/** @var \Kirby\Cms\Page $item */

$cover     = $item->cover()->toFile() ?? $item->images()->first();
$rawAudio  = trim((string)$item->audio_url()->value());
$audioUrl  = $rawAudio !== '' ? (str_starts_with($rawAudio, 'page://') || str_starts_with($rawAudio, 'file://') ? $item->audio_url()->toUrl() : $rawAudio) : null;
$number    = trim((string)$item->number()->value());
$titleText = trim((string)$item->title()->value());
$fullTitle = $number !== '' && $titleText !== '' ? $number . ' - ' . $titleText : ($titleText !== '' ? $titleText : $number);
$isSpotify = $audioUrl && preg_match('#(open\.spotify\.com/|spotify:(episode|track|show|playlist|album):)#i', $audioUrl);
$hasAside  = (bool)($cover || $audioUrl);
?>
<article class="block-podcast-episode block-collection-item--event<?= $cover ? ' has-cover' : '' ?><?= $hasAside ? ' has-aside' : '' ?>">
  <div class="block-podcast-body">
    <?php if ($fullTitle !== ''): ?>
      <h3 class="block-podcast-title">
        <a href="<?= $item->url() ?>"><?= esc($fullTitle) ?></a>
      </h3>
    <?php endif ?>

    <?php if ($item->guests()->isNotEmpty()): ?>
      <p class="block-podcast-guests">con <?= $item->guests()->esc() ?></p>
    <?php endif ?>

    <?php if ($item->description()->isNotEmpty()): ?>
      <div class="block-podcast-text"><?= $item->description() ?></div>
    <?php endif ?>

    <?php if ($item->date()->isNotEmpty()): ?>
      <div class="block-podcast-meta">
        <span class="block-podcast-date"><?= $item->date()->esc() ?></span>
      </div>
    <?php endif ?>
  </div>

  <?php if ($hasAside): ?>
    <div class="block-podcast-aside">
      <?php if ($cover): ?>
        <a href="<?= $item->url() ?>" class="block-podcast-cover">
          <img src="<?= $cover->url() ?>" alt="<?= esc($fullTitle, 'attr') ?>" class="block-podcast-img">
        </a>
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
