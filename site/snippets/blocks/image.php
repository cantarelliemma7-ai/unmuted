<?php
/** @var \Kirby\Cms\Block $block */

$alt     = $block->alt();
$caption = $block->caption();
$link    = $block->link();
$src     = null;

if ($block->location() == 'web') {
  $src = $block->src()->esc();
} elseif ($image = $block->image()->toFile()) {
  $alt = $alt->or($image->alt());
  $src = $image->url();
}

if (!$src) {
  return;
}

// Parse event-style caption: "Title   Date<br>Description"
$cardTitle = null;
$cardDate  = null;
$cardText  = null;

if ($caption->isNotEmpty()) {
  $raw = (string)$caption->value();
  $raw = str_replace("\u{00A0}", ' ', $raw);
  $lines = preg_split('/<br\s*\/?>/i', $raw);
  $firstLine = trim(html_entity_decode(strip_tags($lines[0] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
  $restLines = array_slice($lines, 1);

  if (count($restLines) > 0) {
    if (preg_match('/^(.*?)\s{2,}(.+)$/u', $firstLine, $m)) {
      $cardTitle = trim($m[1]);
      $cardDate  = trim($m[2]);
    } elseif (preg_match('/^(.*?)\s+(\d{1,2}\/\d{1,2}(?:\/\d{2,4})?)$/u', $firstLine, $m)) {
      $cardTitle = trim($m[1]);
      $cardDate  = trim($m[2]);
    } else {
      $cardTitle = $firstLine;
    }
    $cardText = trim(html_entity_decode(strip_tags(implode("\n", $restLines)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
  } elseif ($firstLine !== '') {
    $cardTitle = $firstLine;
  }
}
?>
<figure class="block-event-card">
  <?php if ($link->isNotEmpty()): ?>
    <a href="<?= esc($link->toUrl(), 'attr') ?>" class="block-event-media">
      <img src="<?= $src ?>" alt="<?= $alt->esc() ?>" class="block-event-img">
    </a>
  <?php else: ?>
    <div class="block-event-media">
      <img src="<?= $src ?>" alt="<?= $alt->esc() ?>" class="block-event-img">
    </div>
  <?php endif ?>

  <?php if ($cardTitle !== null || $cardText !== null): ?>
    <figcaption class="block-event-caption">
      <?php if ($cardTitle !== null || $cardDate !== null): ?>
        <div class="block-event-header">
          <?php if ($cardTitle !== null && $cardTitle !== ''): ?>
            <h3 class="block-event-title"><?= esc($cardTitle) ?></h3>
          <?php endif ?>
          <?php if ($cardDate !== null && $cardDate !== ''): ?>
            <span class="block-event-date"><?= esc($cardDate) ?></span>
          <?php endif ?>
        </div>
      <?php endif ?>
      <?php if ($cardText !== null && $cardText !== ''): ?>
        <p class="block-event-text"><?= nl2br(esc($cardText)) ?></p>
      <?php endif ?>
    </figcaption>
  <?php elseif ($caption->isNotEmpty()): ?>
    <figcaption class="block-event-caption">
      <p class="block-event-text"><?= $caption ?></p>
    </figcaption>
  <?php endif ?>
</figure>
