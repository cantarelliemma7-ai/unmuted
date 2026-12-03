<?php
// Use the first rectangle block on the home page (if present) as the navbar background bar
$homePage   = $site->homePage();
$headerRect = $homePage?->blocks()->toBlocks()->filterBy('type', 'rectangle')->first();

$headerStyles = [];
if ($headerRect) {
  $bg = trim((string)$headerRect->bg_color()->value());
  if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $bg)) {
    $headerStyles[] = '--header-bg: ' . $bg;
  }

  $h = $headerRect->height()->isNotEmpty() ? (float)$headerRect->height()->value() : null;
  if ($h !== null && $h > 0) {
    $headerStyles[] = '--header-height: ' . $h . 'px';
  }

  $rawW = trim((string)$headerRect->width()->value());
  if (preg_match('/^\d+(?:\.\d+)?$/', $rawW)) {
    $headerStyles[] = '--header-max-width: ' . $rawW . 'px';
  } elseif (preg_match('/^(\d+(?:\.\d+)?(?:px|%|vw|rem|em)|auto)$/', $rawW)) {
    $headerStyles[] = '--header-max-width: ' . $rawW;
  }

  $r = $headerRect->radius()->isNotEmpty() ? (float)$headerRect->radius()->value() : 0;
  $headerStyles[] = '--header-radius: ' . $r . 'px';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page->isHomePage() ? $site->title()->esc() : $page->title()->esc() . ' | ' . $site->title()->esc() ?></title>
  <?= css('assets/css/index.css') ?>
</head>
<body>
  <header class="site-header<?= $headerRect ? ' has-rect-bg' : '' ?>"<?= $headerStyles ? ' style="' . implode('; ', $headerStyles) . '"' : '' ?>>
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
                <a href="<?= esc($href, 'attr') ?>"<?= $href === $page->url() ? ' aria-current="page"' : '' ?>>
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
