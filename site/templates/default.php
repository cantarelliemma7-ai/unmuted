<?php snippet('header') ?>

<section class="page-content">
  <h1><?= $page->title()->esc() ?></h1>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="page-text">
      <?= $page->text()->kt() ?>
    </div>
  <?php endif ?>
</section>

<?php snippet('footer') ?>
