<?php
/** @var array<\Kirby\Cms\Block|\Kirby\Cms\Page> $products */
if (empty($products)) {
  return;
}

$normalized = [];
foreach ($products as $index => $item) {
  $num = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
  if ($item instanceof \Kirby\Cms\Page) {
    $normalized[] = [
      'image' => $item->cover()->toFile() ?? $item->images()->first(),
      'name'  => trim((string)$item->title()->value()),
      'price' => trim((string)$item->price()->value()),
      'badge' => trim((string)$item->badge()->value()),
      'link'  => $item->url(),
      'desc'  => trim(strip_tags((string)$item->description()->value())),
      'num'   => $num,
    ];
  } else {
    $normalized[] = [
      'image' => $item->image()->toFile(),
      'name'  => trim((string)$item->name()->value()),
      'price' => trim((string)$item->price()->value()),
      'badge' => trim((string)$item->badge()->value()),
      'link'  => $item->link()->isNotEmpty() ? $item->link()->toUrl() : null,
      'desc'  => trim(strip_tags((string)$item->description()->value())),
      'num'   => $num,
    ];
  }
}

$count = count($normalized);
$presets = ['portrait', 'landscape', 'square', 'tall', 'square-lg'];
?>
<section class="obys-products-runway" data-obys-products data-count="<?= $count ?>" style="--obys-count: <?= $count ?>">
  <div class="obys-products-stage">
    <div class="obys-products-meta">
      <div class="obys-meta-row">
        <div class="obys-meta-current">
          <span class="obys-meta-index" data-obys-index>01</span>
          <div class="obys-meta-text">
            <h3 class="obys-meta-title" data-obys-title><?= esc($normalized[0]['name'] !== '' ? $normalized[0]['name'] : 'Prodotto 01') ?></h3>
            <p class="obys-meta-sub" data-obys-sub><?= esc($normalized[0]['price']) ?></p>
          </div>
        </div>

        <div class="obys-meta-list" role="tablist" aria-label="Seleziona prodotto">
          <?php foreach ($normalized as $index => $prod): ?>
            <button
              type="button"
              class="obys-meta-item<?= $index === 0 ? ' is-active' : '' ?>"
              data-obys-select="<?= $index ?>"
              role="tab"
              aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
            >
              <span class="obys-meta-item-num"><?= $prod['num'] ?></span>
              <span class="obys-meta-item-name"><?= esc($prod['name'] !== '' ? $prod['name'] : 'Prodotto ' . $prod['num']) ?></span>
            </button>
          <?php endforeach ?>
        </div>

        <div class="obys-meta-controls">
          <button type="button" class="obys-nav-btn" data-obys-prev aria-label="Prodotto precedente">←</button>
          <button type="button" class="obys-nav-btn" data-obys-next aria-label="Prodotto successivo">→</button>
        </div>
      </div>
      <div class="obys-meta-rule" aria-hidden="true"></div>
    </div>

    <div class="obys-products-viewport" role="region" aria-label="Prodotti">
      <div class="obys-products-track" data-obys-track>
        <?php for ($copy = 0; $copy < 3; $copy++): ?>
          <?php foreach ($normalized as $index => $prod): ?>
            <?php
            $image  = $prod['image'];
            $name   = $prod['name'];
            $price  = $prod['price'];
            $badge  = $prod['badge'];
            $link   = $prod['link'];
            $desc   = $prod['desc'];
            $preset = $presets[$index % count($presets)];
            $num    = $prod['num'];
            ?>
            <article
              class="obys-product-card obys-product-card--<?= $preset ?>"
              data-obys-card
              data-copy="<?= $copy ?>"
              data-index="<?= $index ?>"
              data-num="<?= $num ?>"
              data-name="<?= esc($name !== '' ? $name : 'Prodotto ' . $num, 'attr') ?>"
              data-price="<?= esc($price, 'attr') ?>"
              data-badge="<?= esc($badge, 'attr') ?>"
              data-desc="<?= esc($desc, 'attr') ?>"
              <?= $copy !== 1 ? 'aria-hidden="true"' : '' ?>
            >
              <?php if ($link): ?>
                <a href="<?= esc($link, 'attr') ?>" class="obys-product-frame" tabindex="<?= $copy === 1 ? '0' : '-1' ?>">
              <?php else: ?>
                <div class="obys-product-frame">
              <?php endif ?>
                <?php if ($badge !== ''): ?>
                  <span class="obys-product-badge"><?= esc($badge) ?></span>
                <?php endif ?>
                <?php if ($image): ?>
                  <img
                    src="<?= $image->url() ?>"
                    alt="<?= esc($name !== '' ? $name : $image->alt()->value(), 'attr') ?>"
                    class="obys-product-img"
                    draggable="false"
                  >
                <?php endif ?>
              <?php if ($link): ?>
                </a>
              <?php else: ?>
                </div>
              <?php endif ?>
            </article>
          <?php endforeach ?>
        <?php endfor ?>
      </div>
    </div>
  </div>
</section>
