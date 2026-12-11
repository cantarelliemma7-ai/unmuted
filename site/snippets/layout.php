<?php
/** @var \Kirby\Cms\Layouts $layouts */
if (empty($layouts) || $layouts->isEmpty()) {
  return;
}

$isProductOnlyRow = static function (\Kirby\Cms\Layout $layout): array|false {
  $products = [];
  $hasLegacyCard = false;
  foreach ($layout->columns() as $col) {
    foreach ($col->blocks() as $block) {
      if ($block->type() === 'product_card') {
        $products[] = $block;
        $hasLegacyCard = true;
        continue;
      }
      if ($block->type() === 'collection_item') {
        $picked = $block->items()->toPages();
        if ($picked->isEmpty()) {
          return false;
        }
        foreach ($picked as $pickedPage) {
          if ($pickedPage->intendedTemplate()->name() !== 'risma-product') {
            return false;
          }
          $products[] = $pickedPage;
        }
        continue;
      }
      return false;
    }
  }
  if (count($products) === 0) {
    return false;
  }
  return ['items' => $products, 'legacy' => $hasLegacyCard];
};

$items = $layouts->values();
$total = count($items);
?>
<div class="page-layouts">
  <?php for ($i = 0; $i < $total; $i++): ?>
    <?php
    $layout = $items[$i];
    $rowProducts = $isProductOnlyRow($layout);

    if ($rowProducts !== false) {
      $groupedProducts = $rowProducts['items'];
      $hasLegacyCard   = $rowProducts['legacy'];
      $endIndex        = $i;
      while ($endIndex + 1 < $total) {
        $nextProducts = $isProductOnlyRow($items[$endIndex + 1]);
        if ($nextProducts === false) {
          break;
        }
        $groupedProducts = array_merge($groupedProducts, $nextProducts['items']);
        $hasLegacyCard   = $hasLegacyCard || $nextProducts['legacy'];
        $endIndex++;
      }
      if ($hasLegacyCard || count($groupedProducts) >= 2) {
        $i = $endIndex;
        snippet('obys-products', ['products' => $groupedProducts]);
        continue;
      }
    }

    $bg  = (string)$layout->attrs()->background()->or('cream')->value();
    $px  = rtrim((string)$layout->attrs()->padding_x()->or('34px')->value(), 'px');
    $gap = rtrim((string)$layout->attrs()->gap()->or('53px')->value(), 'px');
    $py  = (string)$layout->attrs()->padding_y()->or('medium')->value();

    if (!in_array($bg, ['cream', 'sky', 'burgundy', 'transparent'], true)) $bg = 'cream';
    if (!in_array($px, ['0', '14', '34'], true)) $px = '34';
    if (!in_array($gap, ['0', '14', '34', '53'], true)) $gap = '53';
    if (!in_array($py, ['none', 'small', 'medium', 'large'], true)) $py = 'medium';

    $pxMap = [
      '0'  => '0',
      '14' => 'clamp(0.75rem, 0.9722vw, 0.875rem)',
      '34' => 'clamp(1rem, 2.3611vw, 2.125rem)',
    ];
    $gapMap = [
      '0'  => '0',
      '14' => 'clamp(0.75rem, 0.9722vw, 0.875rem)',
      '34' => 'clamp(1rem, 2.3611vw, 2.125rem)',
      '53' => 'clamp(1.25rem, 3.6806vw, 3.3125rem)',
    ];

    $rowStyles = implode('; ', [
      '--layout-px: ' . $pxMap[$px],
      '--layout-gap: ' . $gapMap[$gap],
    ]);
    ?>
    <section
      class="layout-row layout-row--bg-<?= $bg ?> layout-row--py-<?= $py ?>"
      id="<?= esc($layout->id(), 'attr') ?>"
      style="<?= $rowStyles ?>"
    >
      <div class="layout-grid">
        <?php foreach ($layout->columns() as $column): ?>
          <div class="layout-col" style="--col-span: <?= (int)$column->span() ?>">
            <?php
            $colBlocks = $column->blocks()->values();
            $colCount  = count($colBlocks);
            for ($b = 0; $b < $colCount; $b++):
              $curBlock  = $colBlocks[$b];
              $nextBlock = $b + 1 < $colCount ? $colBlocks[$b + 1] : null;
              if (
                $curBlock->type() === 'rectangle' &&
                !$curBlock->image()->toFile() &&
                $nextBlock &&
                $nextBlock->type() === 'cta_button'
              ) {
                snippet('blocks/rectangle', [
                  'block'    => $curBlock,
                  'ctaBlock' => $nextBlock,
                ]);
                $b++;
              } else {
                echo $curBlock;
              }
            endfor;
            ?>
          </div>
        <?php endforeach ?>
      </div>
    </section>
  <?php endfor ?>
</div>
