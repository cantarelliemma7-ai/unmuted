<?php snippet('header') ?>

<?php $blocks = $page->blocks()->toBlocks(); ?>
<?php if ($blocks->isNotEmpty()): ?>
  <section class="page-blocks">
    <?= $blocks ?>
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
