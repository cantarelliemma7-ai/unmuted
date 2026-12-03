<?php snippet('header') ?>

<?php $blocks = $page->blocks()->toBlocks(); ?>
<?php if ($blocks->isNotEmpty()): ?>
  <section class="page-blocks">
    <?php
    $inImageRow = false;
    foreach ($blocks as $block):
      $isImage = $block->type() === 'image';
      if ($isImage && !$inImageRow):
        $inImageRow = true;
        echo '<div class="event-cards-row">';
      elseif (!$isImage && $inImageRow):
        $inImageRow = false;
        echo '</div>';
      endif;
      echo $block;
    endforeach;
    if ($inImageRow):
      echo '</div>';
    endif;
    ?>
  </section>
<?php else: ?>
  <section class="page-content">
    <h1><?= $page->title()->esc() ?></h1>
  </section>
<?php endif ?>

<?php if ($page->text()->isNotEmpty()): ?>
  <section class="page-content">
    <div class="page-text">
      <?= $page->text()->kt() ?>
    </div>
  </section>
<?php endif ?>

<?php snippet('footer') ?>
