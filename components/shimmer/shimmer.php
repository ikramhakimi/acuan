<?php
/**
 * Component: shimmer
 * Purpose:   Text with a band of light moving across it, for work in progress such as “Thinking…”.
 * Structure: One <span>. The size and color come from the text around it. The effect is in shimmer.css, no JavaScript.
 *            Set data-active to "false" on the element to stop it while the page is open.
 * Data:      See shimmer.docs.php.
 */
$props = array_merge([
  'text'       => '',
  'variant'    => 'soft',
  'speed'      => 'normal',
  'spread'     => 'md',
  'once'       => false,
  'reverse'    => false,
  'active'     => true,
  'class'      => '',
  'attributes' => [],
], $props);

// Empty values use the defaults in shimmer.css.
$variants = [
  'soft'    => '',
  'primary' => '[--shimmer-highlight:var(--color-primary)]',
];

$speeds = [
  'normal' => '',
  'slow'   => '[--shimmer-duration:3s]',
  'fast'   => '[--shimmer-duration:1s]',
];

$spreads = [
  'md' => '',
  'sm' => '[--shimmer-spread:1em]',
  'lg' => '[--shimmer-spread:5em]',
];

$classes = class_names(
  'shimmer inline-block max-w-full wrap-anywhere',
  variant($variants, $props['variant']),
  variant($speeds, $props['speed']),
  variant($spreads, $props['spread']),
  $props['once'] ? '[--shimmer-count:1]' : '',
  $props['reverse'] ? '[--shimmer-direction:reverse]' : '',
  $props['class']
);

$attributes = ['data-active' => $props['active'] ? 'true' : 'false'] + $props['attributes'];
?>
<span class="<?= e($classes); ?>"<?= attributes($attributes); ?>><?= e($props['text']); ?></span>
