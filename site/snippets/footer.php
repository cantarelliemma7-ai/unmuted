  </main>

<?php
$parseLines = static function (string $raw, array $fallback): array {
  $lines = array_values(array_filter(
    array_map('trim', preg_split('/\r\n|\r|\n/', $raw)),
    static fn (string $l): bool => $l !== ''
  ));
  return $lines ?: $fallback;
};

$addressLines = $parseLines(
  (string)$site->footer_address()->value(),
  ['Via Eugippo 3', '47890 Città di San Marino', 'San Marino']
);
$emailLines = $parseLines(
  (string)$site->footer_emails()->value(),
  ['unmuted@gmail.com', 'scoinquiline@gmail.com']
);
$socialLines = $parseLines(
  (string)$site->footer_socials()->value(),
  ['IG: scoinquiline', 'YT: (s)coinquiline', 'SP:(s)coinquiline']
);
$legalLine = trim((string)$site->footer_legal()->or('Privacy Policy | Termini e Condizioni | Supporto e FAQ')->value());

$footerStyles = implode('; ', [
  '--footer-bg: #64002f',
  '--footer-fg: #fcfaf2',
  '--footer-height: 6rem',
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
  <?= js('assets/js/header-scroll.js', ['defer' => true]) ?>
  <?= js('assets/js/obys-products.js', ['defer' => true]) ?>
  <?= js('assets/js/media-lightbox.js', ['defer' => true]) ?>
</body>
</html>
