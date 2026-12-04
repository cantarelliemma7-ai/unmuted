<?php snippet('header') ?>

<?php
$blocks        = $page->blocks()->toBlocks();
$layouts       = $page->layout()->toLayouts();
$firstBlock    = $blocks->nth(0);
$hasStickyHero = $firstBlock && $firstBlock->type() === 'rectangle' && $firstBlock->image()->toFile();
?>

<?php if ($blocks->isNotEmpty() || $layouts->isNotEmpty()): ?>
  <?php if ($hasStickyHero): ?>
    <?php $restBlocks = $blocks->filter(fn ($b) => $b->id() !== $firstBlock->id()); ?>
    <div class="page-sticky-hero">
      <?= $firstBlock ?>
    </div>

    <div class="page-scroll-sheet">
      <?php if ($restBlocks->isNotEmpty()): ?>
        <section class="page-blocks">
          <?php
          $inImageRow = false;
          foreach ($restBlocks as $block):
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
      <?php endif ?>

      <?php snippet('layout', ['layouts' => $layouts]) ?>

      <?php if ($page->text()->isNotEmpty()): ?>
        <section class="page-content">
          <div class="page-text">
            <?= $page->text()->kt() ?>
          </div>
        </section>
      <?php endif ?>
    </div>
  <?php else: ?>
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
    <?php endif ?>

    <?php snippet('layout', ['layouts' => $layouts]) ?>

    <?php if ($page->text()->isNotEmpty()): ?>
      <section class="page-content">
        <div class="page-text">
          <?= $page->text()->kt() ?>
        </div>
      </section>
    <?php endif ?>
  <?php endif ?>
<?php else: ?>
  <section class="page-content">
    <h1><?= $page->title()->esc() ?></h1>
  </section>

  <?php if ($page->text()->isNotEmpty()): ?>
    <section class="page-content">
      <div class="page-text">
        <?= $page->text()->kt() ?>
      </div>
    </section>
  <?php endif ?>
<?php endif ?>

<?php snippet('footer') ?>
