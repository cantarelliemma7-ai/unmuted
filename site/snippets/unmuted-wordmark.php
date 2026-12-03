<?php
/**
 * Animated parametric SVG wordmark for UNMUTED (1412 x 78.54)
 * Morphs each letter's vector geometry in counter-phase (zero-sum accordion)
 * inspired by tinygiant.tv, keeping total width locked edge-to-edge.
 *
 * @var string $variant 'hero' | 'footer'
 */
$variant = $variant ?? 'footer';
$label   = $label ?? $site->title()->or('UNMUTED')->esc();
?>
<svg
  class="unmuted-wordmark-svg unmuted-wordmark-svg--<?= esc($variant, 'attr') ?>"
  viewBox="0 0 1412 78.54"
  preserveAspectRatio="xMidYMid meet"
  role="img"
  aria-label="<?= $label ?>"
  data-unmuted-wordmark
>
  <path data-glyph="U" d=""></path>
  <path data-glyph="N" d=""></path>
  <path data-glyph="M" d=""></path>
  <path data-glyph="U" d=""></path>
  <path data-glyph="T" d=""></path>
  <path data-glyph="E" d=""></path>
  <path data-glyph="D" d=""></path>
</svg>
