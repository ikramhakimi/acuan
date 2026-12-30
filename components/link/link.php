<?php
/**
 * Component: link
 * Purpose:   Text link inside a sentence, on its own, or in a navigation list.
 * Structure: Single <a>, with an optional icon in navigation.
 * Data:      See link.docs.php.
 */
$props = array_merge([
  'label'      => '',
  'href'       => '',
  'variant'    => 'inline',
  'icon'       => '',
  'current'    => false,
  'class'      => '',
  'attributes' => [],
], $props);

$variants = [
  'inline'     => 'rounded-item underline underline-offset-4 hover:decoration-2',
  'standalone' => 'rounded-item underline-offset-4 hover:underline',
  'nav'        => class_names(
    'flex items-center gap-related rounded-r-control border-l-2 px-row-x py-row-y-xs pointer-coarse:py-row-y-md',
    $props['current'] ? 'border-inverse bg-selected font-medium text-strong' : 'border-transparent hover:bg-hover active:bg-pressed'
  ),
  'nav-subtle' => class_names(
    'flex items-center gap-related rounded-container px-row-x py-1.5 pointer-coarse:py-row-y-md',
    $props['current'] ? 'bg-muted font-medium text-primary' : 'text-muted hover:bg-muted/60 hover:text-strong active:bg-muted'
  ),
];

$is_nav = in_array($props['variant'], ['nav', 'nav-subtle'], true);

// The icon is quieter than the label, except on the current page. Subtle links are gray already.
$icon_class = $props['variant'] === 'nav' && !$props['current'] ? 'opacity-60' : '';

$classes = class_names(
  'link outline-ring focus-visible:outline-2 focus-visible:outline-offset-2',
  variant($variants, $props['variant']),
  $props['class']
);

$link_attributes = ['aria-current' => $props['current'] ? 'page' : ''] + $props['attributes'];
?>
<a class="<?= e($classes); ?>" href="<?= e($props['href']); ?>"<?= attributes($link_attributes); ?>>
<?php if ($props['icon'] !== ''): ?>
<?php component('icon', ['name' => $props['icon'], 'size' => $is_nav ? 'sm' : 'md', 'class' => $icon_class]); ?>
<?php endif; ?>
<?= e($props['label']); ?></a><?php // This tag removes the last line break, so a full stop can follow the link. ?>
