<?php
$headerStyles = [
  '--header-bg: #64002f',
  '--header-height: 49px',
  '--header-radius: 0px',
];
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page->isHomePage() ? $site->title()->esc() : $page->title()->esc() . ' | ' . $site->title()->esc() ?></title>
  <?= css('assets/css/index.css') ?>
</head>
<body class="template-<?= esc($page->template()->name(), 'attr') ?>">
  <header class="site-header has-rect-bg" style="<?= implode('; ', $headerStyles) ?>">
    <div class="site-header-inner">
      <?php if (!$page->isHomePage()): ?>
        <a class="site-brand" href="<?= $site->url() ?>" aria-label="<?= $site->title()->esc() ?>">
          <?php if ($logo = $site->logo()->toFile()): ?>
            <img src="<?= $logo->url() ?>" alt="<?= $site->title()->esc() ?>" class="site-logo">
          <?php else: ?>
            <span class="site-title"><?= $site->title()->esc() ?></span>
          <?php endif ?>
        </a>
      <?php endif ?>

      <?php $menuItems = $site->menu()->toStructure(); ?>
      <?php if ($menuItems->isNotEmpty()): ?>
        <nav class="site-nav" aria-label="Menu principale">
          <ul>
            <?php foreach ($menuItems as $item): ?>
              <?php $href = $item->link()->toUrl(); ?>
              <li>
                <a href="<?= esc($href, 'attr') ?>" data-label="<?= $item->label()->esc('attr') ?>"<?= $href === $page->url() ? ' aria-current="page"' : '' ?>>
                  <?= $item->label()->esc() ?>
                </a>
              </li>
            <?php endforeach ?>
          </ul>
        </nav>
      <?php endif ?>
    </div>
  </header>

  <main class="site-main">
