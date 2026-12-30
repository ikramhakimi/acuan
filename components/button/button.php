<?php
/**
 * Component: button
 * Purpose:   Triggers an action, or links to a page when `href` is set.
 * Structure: <a> with href, otherwise <button>. A disabled link renders as a disabled <button>.
 *            Optional count after the label. Optional icon beside them, or on its own with icon_only.
 *            Loading behaviour is in button.js.
 * Data:      See button.docs.php.
 */
$props = array_merge([
  'label'         => '',
  'count'         => '',
  'variant'       => 'primary',
  'size'          => 'md',
  'shape'         => 'default',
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

// The secondary border is translucent and bg-clip-padding keeps the fill from under it, so the edge takes its shade
// from whatever is behind the button: a white page, a color or a picture.
$variants = [
  'primary'   => 'border-transparent bg-primary text-on-primary shadow-raised hover:bg-primary-hover active:bg-primary-pressed',
  'secondary' => 'border-border-overlay bg-surface bg-clip-padding text-strong shadow-raised hover:bg-hover active:bg-pressed',
  'dark'      => 'border-transparent bg-inverse text-on-inverse shadow-raised hover:bg-inverse-hover active:bg-inverse-pressed',
  'ghost'     => 'border-transparent bg-transparent text-strong hover:bg-hover active:bg-pressed',
  'danger'    => 'border-transparent bg-danger text-on-danger shadow-raised hover:bg-danger-hover active:bg-danger-pressed',
];

// The count is quieter than the label. On dark, it gets lighter with the fill so it stays readable.
$count_colors = [
  'primary'   => 'text-on-primary-muted',
  'secondary' => 'text-muted',
  'dark'      => 'text-on-inverse-muted group-hover/button:text-on-inverse-body group-active/button:text-on-inverse-body',
  'ghost'     => 'text-muted',
  'danger'    => 'text-on-danger-muted',
];

// The after: layer extends the hit area to 44px on touch screens without changing the visible size.
$sizes = [
  'sm'      => 'h-control-sm text-sm pointer-coarse:after:-inset-y-2.25',
  'compact' => 'h-control-compact text-base pointer-coarse:after:-inset-y-1.75',
  'md'      => 'h-control-md text-base pointer-coarse:after:-inset-y-1.25',
  'lg'      => 'h-control-lg text-lg',
];

$shapes = [
  'default' => 'rounded-control',
  'pill'    => 'rounded-full',
];

$paddings = [
  'sm'      => 'px-control-x-sm',
  'compact' => 'px-control-x-sm',
  'md'      => 'px-control-x-md',
  'lg'      => 'px-control-x-lg',
];

$squares = [
  'sm'      => 'w-control-sm pointer-coarse:after:-inset-x-2.25',
  'compact' => 'w-control-compact pointer-coarse:after:-inset-x-1.75',
  'md'      => 'w-control-md pointer-coarse:after:-inset-x-1.25',
  'lg'      => 'w-control-lg',
];

// Icons have empty space inside their box. Beside a label, a negative margin moves them out by about that much,
// so both sides of the button look equally padded.
$icon_nudges = [
  'start' => [
    'sm'      => '-ml-0.5',
    'compact' => '-ml-tight',
    'md'      => '-ml-tight',
    'lg'      => '-ml-tight',
  ],
  'end'   => [
    'sm'      => '-mr-0.5',
    'compact' => '-mr-tight',
    'md'      => '-mr-tight',
    'lg'      => '-mr-tight',
  ],
];

$is_link     = $props['href'] !== '' && !$props['disabled'];
$has_icon    = $props['icon'] !== '';
$has_count   = !$props['icon_only'] && (string) $props['count'] !== '';
$has_spinner = !$is_link && ($props['loading'] || $props['type'] === 'submit');

$classes = class_names(
  'button group/button relative inline-flex shrink-0 items-center justify-center gap-related border',
  'cursor-pointer font-medium whitespace-nowrap transition-colors duration-fast',
  'pointer-coarse:after:absolute pointer-coarse:after:inset-x-0',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 aria-busy:pointer-events-none',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted disabled:text-body disabled:shadow-none',
  variant($shapes, $props['shape']),
  variant($sizes, $props['size']),
  variant($props['icon_only'] ? $squares : $paddings, $props['size']),
  variant($variants, $props['variant']),
  $props['class'],
  'js-button'
);

$count_classes = class_names(
  'button-count font-normal tabular-nums group-disabled/button:text-inherit',
  variant($count_colors, $props['variant'])
);

// An icon needs the label as its name. With text, attributes can set a longer one, such as “Remove Alex”.
$aria_label = $props['icon_only'] ? $props['label'] : ($props['attributes']['aria-label'] ?? '');

$button_attributes = [
  'disabled'      => $props['disabled'],
  'aria-label'    => $aria_label,
  'aria-disabled' => $props['loading'] ? 'true' : '',
  'aria-busy'     => $props['loading'] ? 'true' : '',
] + $props['attributes'];

$link_attributes = ['aria-label' => $aria_label] + $props['attributes'];

// Compact has the same text size as medium, so it has the same icon size too.
$icon_size   = $props['size'] === 'compact' ? 'md' : $props['size'];
$start_nudge = $props['icon_only'] ? '' : variant($icon_nudges['start'], $props['size']);
$end_nudge   = $props['icon_only'] ? '' : variant($icon_nudges['end'], $props['size']);
$is_icon_end = !$props['icon_only'] && $props['icon_position'] === 'end';

$icon_props = [
  'name'  => $props['icon'],
  'size'  => $icon_size,
  'class' => class_names('group-aria-busy/button:hidden', $is_icon_end ? $end_nudge : $start_nudge),
];
?>
<?php ob_start(); ?>
<?php if ($has_spinner): ?>
  <?php component('icon', [
    'name'  => 'loader-circle',
    'size'  => $icon_size,
    'class' => class_names(
      'hidden animate-spin group-aria-busy/button:block motion-reduce:animate-none',
      $start_nudge
    ),
  ]); ?>
<?php endif; ?>
<?php if ($has_icon && !$is_icon_end): ?>
  <?php component('icon', $icon_props); ?>
<?php endif; ?>
<?php if (!$props['icon_only']): ?>
  <?= e($props['label']); ?>
<?php endif; ?>
<?php if ($has_count): ?>
  <span class="<?= e($count_classes); ?>"><?= e($props['count']); ?></span>
<?php endif; ?>
<?php if ($has_icon && $is_icon_end): ?>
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
