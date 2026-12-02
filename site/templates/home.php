<?php snippet('header') ?>

<?php $heroLogo = $page->content()->get('hero-logo')->or($page->content()->get('hero_logo'))->toFile(); ?>
<?php if ($heroLogo || $page->headline()->isNotEmpty()): ?>
  <section class="home-hero">
    <h1 class="home-title">
      <?php if ($heroLogo): ?>
        <img
          src="<?= $heroLogo->url() ?>"
          alt="<?= $page->headline()->or($site->title())->esc() ?>"
          class="home-title-img"
        >
      <?php else: ?>
        <?= $page->headline()->esc() ?>
      <?php endif ?>
    </h1>
  </section>
<?php endif ?>

<?php
$allBlocks  = $page->blocks()->toBlocks();
$headerRect = $allBlocks->filterBy('type', 'rectangle')->first();
$bodyBlocks = $headerRect
  ? $allBlocks->filter(fn ($block) => $block->id() !== $headerRect->id())
  : $allBlocks;
?>
<?php if ($bodyBlocks->isNotEmpty()): ?>
  <section class="home-blocks">
    <?= $bodyBlocks ?>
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
