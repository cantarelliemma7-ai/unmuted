<?php
/** @var \Kirby\Cms\Block $block */

$items = $block->items()->toPages();
if ($items->isEmpty()) {
  return;
}

$isMultiple = $items->count() > 1;
?>
<?php if ($isMultiple): ?>
  <div class="block-collection-grid" data-count="<?= $items->count() ?>">
<?php endif ?>

<?php foreach ($items as $item): ?>
  <?php
  $tpl   = $item->intendedTemplate()->name();
  $cover = $item->cover()->toFile() ?? $item->images()->first();
  ?>

  <?php if ($tpl === 'event'): ?>
    <?php snippet('cards/event', ['item' => $item]) ?>

  <?php elseif ($tpl === 'risma-event'): ?>
    <article class="block-event-card block-event-card--custom block-collection-item--risma-event">
      <?php if ($cover): ?>
        <a href="<?= $item->url() ?>" class="block-event-media">
          <img src="<?= $cover->url() ?>" alt="<?= $item->title()->or($cover->alt())->esc() ?>" class="block-event-img">
        </a>
      <?php endif ?>

      <div class="block-event-caption">
        <?php if ($item->location()->isNotEmpty()): ?>
          <p class="block-event-location"><?= $item->location()->esc() ?></p>
        <?php endif ?>

        <div class="block-event-header">
          <h3 class="block-event-title">
            <a href="<?= $item->url() ?>"><?= $item->title()->esc() ?></a>
          </h3>
          <?php if ($item->date()->isNotEmpty()): ?>
            <span class="block-event-date"><?= $item->date()->esc() ?></span>
          <?php endif ?>
        </div>

        <?php if ($item->description()->isNotEmpty()): ?>
          <div class="block-event-text"><?= $item->description() ?></div>
        <?php endif ?>
      </div>
    </article>

  <?php elseif ($tpl === 'risma-product'): ?>
    <article class="block-product-card block-collection-item--risma-product">
      <?php if ($cover): ?>
        <div class="block-product-media">
          <?php if ($item->badge()->isNotEmpty()): ?>
            <span class="block-product-badge"><?= $item->badge()->esc() ?></span>
          <?php endif ?>
          <a href="<?= $item->url() ?>" class="block-product-img-link">
            <img src="<?= $cover->url() ?>" alt="<?= $item->title()->or($cover->alt())->esc() ?>" class="block-product-img">
          </a>
        </div>
      <?php endif ?>

      <div class="block-product-caption">
        <div class="block-event-header">
          <h3 class="block-event-title">
            <a href="<?= $item->url() ?>"><?= $item->title()->esc() ?></a>
          </h3>
          <?php if ($item->price()->isNotEmpty()): ?>
            <span class="block-event-date"><?= $item->price()->esc() ?></span>
          <?php endif ?>
        </div>

        <?php if ($item->description()->isNotEmpty()): ?>
          <div class="block-event-text"><?= $item->description() ?></div>
        <?php endif ?>
      </div>
    </article>

  <?php elseif ($tpl === 'risma-book'): ?>
    <article class="block-book-card block-collection-item--risma-book">
      <?php if ($cover): ?>
        <a href="<?= $item->url() ?>" class="block-book-media">
          <img src="<?= $cover->url() ?>" alt="<?= $item->title()->or($cover->alt())->esc() ?>" class="block-book-img">
        </a>
      <?php endif ?>

      <div class="block-book-caption">
        <?php if ($item->author()->isNotEmpty() || $item->publisher()->isNotEmpty()): ?>
          <p class="block-event-location">
            <?= $item->author()->esc() ?><?= ($item->author()->isNotEmpty() && $item->publisher()->isNotEmpty()) ? ' · ' : '' ?><?= $item->publisher()->esc() ?>
          </p>
        <?php endif ?>

        <div class="block-event-header">
          <h3 class="block-event-title">
            <a href="<?= $item->url() ?>"><?= $item->title()->esc() ?></a>
          </h3>
          <?php if ($item->price()->isNotEmpty()): ?>
            <span class="block-event-date"><?= $item->price()->esc() ?></span>
          <?php endif ?>
        </div>

        <?php if ($item->isbn()->isNotEmpty()): ?>
          <p class="block-book-isbn"><?= $item->isbn()->esc() ?></p>
        <?php endif ?>

        <?php if ($item->description()->isNotEmpty()): ?>
          <div class="block-event-text"><?= $item->description() ?></div>
        <?php endif ?>
      </div>
    </article>

  <?php else: ?>
    <article class="block-event-card block-event-card--custom block-collection-item--default">
      <?php if ($cover): ?>
        <a href="<?= $item->url() ?>" class="block-event-media">
          <img src="<?= $cover->url() ?>" alt="<?= $item->title()->or($cover->alt())->esc() ?>" class="block-event-img">
        </a>
      <?php endif ?>

      <div class="block-event-caption">
        <div class="block-event-header">
          <h3 class="block-event-title">
            <a href="<?= $item->url() ?>"><?= $item->title()->esc() ?></a>
          </h3>
        </div>

        <?php if ($item->description()->isNotEmpty()): ?>
          <div class="block-event-text"><?= $item->description() ?></div>
        <?php endif ?>
      </div>
    </article>
  <?php endif ?>
<?php endforeach ?>

<?php if ($isMultiple): ?>
  </div>
<?php endif ?>
