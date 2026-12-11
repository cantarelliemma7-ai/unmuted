<?php
/**
 * Renders an embedded Spotify player (with native playback controls) when given a Spotify URL/URI,
 * or an HTML5 <audio controls> player for direct audio file URLs.
 *
 * @var string|null $url
 * @var string|null $title
 */

$rawUrl = trim((string)($url ?? ''));
if ($rawUrl === '') {
  return;
}

$titleText   = trim((string)($title ?? ''));
$spotifyType = null;
$spotifyId   = null;

if (preg_match('#(?:https?://)?open\.spotify\.com/(?:intl-[a-z]{2}/)?(?:embed/)?(episode|track|show|playlist|album)/([a-zA-Z0-9]+)#i', $rawUrl, $m)) {
  $spotifyType = strtolower($m[1]);
  $spotifyId   = $m[2];
} elseif (preg_match('#spotify:(episode|track|show|playlist|album):([a-zA-Z0-9]+)#i', $rawUrl, $m)) {
  $spotifyType = strtolower($m[1]);
  $spotifyId   = $m[2];
}

if ($spotifyType !== null && $spotifyId !== null):
  $embedUrl = 'https://open.spotify.com/embed/' . $spotifyType . '/' . $spotifyId . '?utm_source=generator';
  $isCompact = in_array($spotifyType, ['episode', 'track'], true);
?>
  <div class="spotify-embed spotify-embed--<?= $isCompact ? 'compact' : 'tall' ?>">
    <iframe
      src="<?= esc($embedUrl, 'attr') ?>"
      title="<?= esc($titleText !== '' ? 'Spotify — ' . $titleText : 'Player Spotify', 'attr') ?>"
      loading="lazy"
      allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
      allowfullscreen
    ></iframe>
  </div>
<?php elseif (preg_match('/\.(mp3|wav|ogg|m4a)(\?.*)?$/i', $rawUrl)): ?>
  <div class="audio-embed">
    <audio controls preload="metadata" class="audio-embed-player">
      <source src="<?= esc($rawUrl, 'attr') ?>">
    </audio>
  </div>
<?php endif ?>
