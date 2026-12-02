<?php snippet('header') ?>

<?php if ($page->text()->isNotEmpty()): ?>
  <section class="page-content">
    <div class="page-text">
      <?= $page->text()->kt() ?>
    </div>
  </section>
<?php endif ?>

<?php snippet('footer') ?>
