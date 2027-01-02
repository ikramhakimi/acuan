<?php
/**
 * Component: texture
 * Purpose:   A still pattern behind the content of a section, card or glow.
 * Structure: One empty <span> that fills its parent. The patterns and fades are masks over a single color, in texture.css.
 *            The parent needs `relative isolate`, so the pattern sits above its background and below its content.
 *            A script can change the pattern or the fade through data-pattern and data-fade.
 * Data:      See texture.docs.php. Without size or strength, each pattern uses its own.
 */
$props = array_merge([
  'pattern'    => 'dots',
  'fade'       => 'center',
  'color'      => 'neutral',
  'size'       => null,
  'strength'   => null,
  'class'      => '',
  'attributes' => [],
], $props);

$patterns = ['dots', 'grid', 'graph', 'plus', 'diagonal', 'rings', 'contour', 'checker'];
$fades    = ['center', 'edges', 'top', 'bottom', 'none'];
$colors   = [
  'neutral' => 'text-field',
  'primary' => 'text-primary',
  'white'   => 'text-white',
];

$style = class_names(
  $props['size'] !== null ? '--texture-size: ' . (int) $props['size'] . 'px;' : '',
  $props['strength'] !== null ? '--texture-strength: ' . (int) $props['strength'] . '%;' : ''
);

$attributes = [
  'data-pattern' => variant(array_combine($patterns, $patterns), $props['pattern']),
  'data-fade'    => variant(array_combine($fades, $fades), $props['fade']),
  'style'        => $style,
] + $props['attributes'];
?>
<span class="<?= e(class_names('texture', variant($colors, $props['color']), $props['class'])); ?>"<?= attributes($attributes); ?> aria-hidden="true"></span>
