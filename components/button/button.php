<?php
/**
 * Component: button
 * Purpose:   Triggers an action, or links to a page when `href` is set.
 * Structure: <a> with href, otherwise <button>. A disabled link renders as a disabled <button>.
 *            Optional count after the label. Optional icon beside them, or on its own with icon_only.
 *            With icon_only, the count is a badge on the corner. It stays in the page at 0, hidden, so a script can
 *            change its text and hidden attribute.
 *            The look is in button.css. Loading behaviour is in button.js.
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
  'icon_type'     => 'icon',
  'icon_position' => 'start',
  'icon_only'     => false,
  'disabled'      => false,
  'loading'       => false,
  'class'         => '',
  'attributes'    => [],
], $props);

$variants = [
  'primary'   => 'button-primary',
  'secondary' => 'button-secondary',
  'dark'      => 'button-dark',
  'ghost'     => 'button-ghost',
  'danger'    => 'button-danger',
];

$sizes = [
  'sm'      => 'button-sm',
  'compact' => 'button-compact',
  'md'      => 'button-md',
  'lg'      => 'button-lg',
];

$shapes = [
  'default' => '',
  'pill'    => 'button-pill',
];

// Icon sizes without a label. A large button stays at md, so its icon does not outweigh a labeled button next to it.
// Beside a label the icon is always sm, close to the size of the text.
$only_icon_sizes = [
  'sm'      => 'sm',
  'compact' => 'md',
  'md'      => 'md',
  'lg'      => 'md',
];

$is_link     = $props['href'] !== '' && !$props['disabled'];
$has_icon    = $props['icon'] !== '';
$has_count   = (string) $props['count'] !== '';
$has_spinner = !$is_link && ($props['loading'] || $props['type'] === 'submit');

$classes = class_names(
  'button group/button',
  variant($variants, $props['variant']),
  variant($sizes, $props['size']),
  variant($shapes, $props['shape']),
  $props['icon_only'] ? 'button-icon-only' : '',
  $props['class'],
  'js-button'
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

$icon_size   = $props['icon_only'] ? variant($only_icon_sizes, $props['size']) : 'sm';

// Icons have empty space inside their box. Beside a label, a negative margin moves them out by about that much,
// so both sides of the button look equally padded.
$start_nudge = $props['icon_only'] ? '' : '-ml-0.5';
$end_nudge   = $props['icon_only'] ? '' : '-mr-0.5';
$is_icon_end = !$props['icon_only'] && $props['icon_position'] === 'end';

// A badge has room for two digits. Zero is no news on an icon, so it hides.
$is_over_limit = $props['icon_only'] && is_numeric($props['count']) && $props['count'] > 99;
$count_text    = $is_over_limit ? '99+' : $props['count'];
$count_hidden  = $props['icon_only'] && (string) $props['count'] === '0';

$icon_type  = $props['icon_type'] === 'icon-brand' ? 'icon-brand' : 'icon';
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
  <?php component($icon_type, $icon_props); ?>
<?php endif; ?>
<?php if (!$props['icon_only']): ?>
  <?= e($props['label']); ?>
<?php endif; ?>
<?php if ($has_count): ?>
  <span class="button-count"<?= attributes(['hidden' => $count_hidden]); ?>><?= e($count_text); ?></span>
<?php endif; ?>
<?php if ($has_icon && $is_icon_end): ?>
  <?php component($icon_type, $icon_props); ?>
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
