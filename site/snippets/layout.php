<?php
/** @var \Kirby\Cms\Layouts $layouts */
if (empty($layouts) || $layouts->isEmpty()) {
  return;
}
?>
<div class="page-layouts">
  <?php foreach ($layouts as $layout): ?>
    <?php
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
            <?= $column->blocks() ?>
          </div>
        <?php endforeach ?>
      </div>
    </section>
  <?php endforeach ?>
</div>
