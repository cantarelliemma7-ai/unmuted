<?php snippet('header') ?>

<?php if ($page->headline()->isNotEmpty()): ?>
  <section class="home-hero">
    <h1 class="home-title"><?= $page->headline()->esc() ?></h1>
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
