  </main>

<?php
$homePage   = $site->homePage();
$footerRect = $homePage?->blocks()->toBlocks()->filterBy('type', 'rectangle')->filter(function ($b) {
  $txt = (string)$b->text()->value();
  return stripos($txt, 'Privacy Policy') !== false || stripos($txt, 'Via Eugippo') !== false;
})->first();

$footerBg = '#64002f';
$footerFg = '#fcfaf2';
$footerH  = 96;

$addressLines = ['Via Eugippo 3', '47890 Città di San Marino', 'San Marino'];
$emailLines   = ['unmuted@gmail.com', 'scoinquiline@gmail.com'];
$socialLines  = ['IG: scoinquiline', 'YT: (s)coinquiline', 'SP: (s)coinquiline'];
$legalLine    = 'Privacy Policy | Termini e Condizioni | Supporto e FAQ';

if ($footerRect) {
  $bg = trim((string)$footerRect->bg_color()->value());
  if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $bg)) {
    $footerBg = $bg;
  }
  $fg = trim((string)$footerRect->text_color()->value());
  if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $fg)) {
    $footerFg = $fg;
  }
  $h = $footerRect->height()->isNotEmpty() ? (float)$footerRect->height()->value() : 96;
  if ($h > 0) {
    $footerH = $h;
  }

  $rawHtml = (string)$footerRect->text()->value();
  if (preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $rawHtml, $matches) && !empty($matches[1])) {
    $parsedAddress = [];
    $parsedEmails  = [];
    $parsedSocials = [];
    $parsedLegal   = '';

    foreach ($matches[1] as $lineHtml) {
      $line = html_entity_decode(strip_tags($lineHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $line = str_replace("\u{00A0}", ' ', $line);
      $trimmed = trim($line);
      if ($trimmed === '' || preg_match('/^_+$/', $trimmed)) {
        continue;
      }
      if (str_contains($trimmed, '|')) {
        $parsedLegal = $trimmed;
        continue;
      }

      $parts = preg_split('/\s{3,}/u', $trimmed);
      foreach ($parts as $idx => $part) {
        $part = trim($part);
        if ($part === '') {
          continue;
        }
        if (str_contains($part, '@')) {
          $parsedEmails[] = $part;
        } elseif (preg_match('/^(IG|YT|SP|FB|TT|X)\s*:/i', $part)) {
          $parsedSocials[] = $part;
        } elseif ($idx === 0) {
          $parsedAddress[] = $part;
        }
      }
    }

    if ($parsedAddress) $addressLines = $parsedAddress;
    if ($parsedEmails)  $emailLines   = $parsedEmails;
    if ($parsedSocials) $socialLines  = $parsedSocials;
    if ($parsedLegal !== '') $legalLine = $parsedLegal;
  }
}

$footerStyles = implode('; ', [
  '--footer-bg: ' . $footerBg,
  '--footer-fg: ' . $footerFg,
  '--footer-height: ' . $footerH . 'px',
]);
?>
  <div class="site-footer-wordmark">
    <?php snippet('unmuted-wordmark', [
      'variant' => 'footer',
      'label'   => $site->title()->esc(),
    ]) ?>
  </div>

  <footer class="site-footer" style="<?= $footerStyles ?>">
    <div class="site-footer-top">
      <div class="site-footer-col site-footer-address">
        <?php foreach ($addressLines as $line): ?>
          <p><?= esc($line) ?></p>
        <?php endforeach ?>
      </div>

      <div class="site-footer-right">
        <div class="site-footer-col site-footer-emails">
          <?php foreach ($emailLines as $email): ?>
            <p><a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a></p>
          <?php endforeach ?>
        </div>

        <div class="site-footer-col site-footer-socials">
          <?php foreach ($socialLines as $social): ?>
            <p><?= esc($social) ?></p>
          <?php endforeach ?>
        </div>
      </div>
    </div>

    <div class="site-footer-bottom">
      <p><?= esc($legalLine) ?></p>
    </div>
  </footer>
  <?= js('assets/js/wordmark-motion.js', ['defer' => true]) ?>
</body>
</html>
