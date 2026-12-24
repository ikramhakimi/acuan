<?php
/**
 * Component: button
 * Purpose:   Triggers an action, or links to a page when `href` is set.
 * Structure: <a> with href, otherwise <button>. A disabled link renders as a disabled <button>.
 *            Optional icon beside the label, or on its own with icon_only. Loading behaviour is in button.js.
 * Data:      See button.docs.php.
 */
$props = array_merge([
  'label'         => '',
  'variant'       => 'primary',
  'size'          => 'md',
  'type'          => 'button',
  'href'          => '',
  'icon'          => '',
  'icon_position' => 'start',
  'icon_only'     => false,
  'disabled'      => false,
  'loading'       => false,
  'class'         => '',
  'attributes'    => [],
], $props);

$variants = [
  'primary'   => 'border-transparent bg-primary text-on-primary hover:bg-primary-hover active:bg-primary-pressed',
  'secondary' => 'border-control bg-surface text-strong hover:bg-hover active:bg-pressed',
  'ghost'     => 'border-transparent bg-transparent text-strong hover:bg-hover active:bg-pressed',
  'danger'    => 'border-transparent bg-danger text-on-danger hover:bg-danger-hover active:bg-danger-pressed',
];

// The after: layer extends the hit area to 44px on touch screens without changing the visible size.
$sizes = [
  'sm' => 'h-control-sm text-sm pointer-coarse:after:-inset-y-2.25',
  'md' => 'h-control-md text-base pointer-coarse:after:-inset-y-1.25',
  'lg' => 'h-control-lg text-lg',
];

$paddings = [
  'sm' => 'px-control-x-sm',
  'md' => 'px-control-x-md',
  'lg' => 'px-control-x-lg',
];

$squares = [
  'sm' => 'w-control-sm pointer-coarse:after:-inset-x-2.25',
  'md' => 'w-control-md pointer-coarse:after:-inset-x-1.25',
  'lg' => 'w-control-lg',
];

$is_link     = $props['href'] !== '' && !$props['disabled'];
$has_icon    = $props['icon'] !== '';
$has_spinner = !$is_link && ($props['loading'] || $props['type'] === 'submit');

$classes = class_names(
  'button group/button relative inline-flex shrink-0 items-center justify-center gap-related rounded-control border',
  'cursor-pointer font-medium whitespace-nowrap transition-colors duration-fast',
  'pointer-coarse:after:absolute pointer-coarse:after:inset-x-0',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 aria-busy:pointer-events-none',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted disabled:text-body',
  variant($sizes, $props['size']),
  variant($props['icon_only'] ? $squares : $paddings, $props['size']),
  variant($variants, $props['variant']),
  $props['class'],
  'js-button'
);

$button_attributes = [
  'disabled'      => $props['disabled'],
  'aria-label'    => $props['icon_only'] ? $props['label'] : '',
  'aria-disabled' => $props['loading'] ? 'true' : '',
  'aria-busy'     => $props['loading'] ? 'true' : '',
] + $props['attributes'];

$link_attributes = ['aria-label' => $props['icon_only'] ? $props['label'] : ''] + $props['attributes'];

$icon_props = [
  'name'  => $props['icon'],
  'size'  => $props['size'],
  'class' => 'group-aria-busy/button:hidden',
];
?>
<?php ob_start(); ?>
<?php if ($has_spinner): ?>
  <?php component('icon', [
    'name'  => 'loader-circle',
    'size'  => $props['size'],
    'class' => 'hidden animate-spin group-aria-busy/button:block motion-reduce:animate-none',
  ]); ?>
<?php endif; ?>
<?php if ($has_icon && ($props['icon_only'] || $props['icon_position'] === 'start')): ?>
  <?php component('icon', $icon_props); ?>
<?php endif; ?>
<?php if (!$props['icon_only']): ?>
  <?= e($props['label']); ?>
<?php endif; ?>
<?php if ($has_icon && !$props['icon_only'] && $props['icon_position'] === 'end'): ?>
  <?php component('icon', $icon_props); ?>
<?php endif; ?>
<?php $button_content = ob_get_clean(); ?>
<?php if ($is_link): ?>
  <a class="<?= e($classes); ?>" href="<?= e($props['href']); ?>"<?= attributes($link_attributes); ?>>
    <?= $button_content; ?>
  </a>
<?php else: ?>
  <button class="<?= e($classes); ?>" type="<?= e($props['type']); ?>"<?= attributes($button_attributes); ?>>
    <?= $button_content; ?>
  </button>
<?php endif; ?>
