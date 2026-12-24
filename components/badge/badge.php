<?php
/**
 * Component: badge
 * Purpose:   Short, non-interactive status or category label.
 * Structure: Single <span>.
 * Data:      See badge.docs.php.
 */
$props = array_merge([
  'label'   => '',
  'variant' => 'neutral',
  'class'   => '',
], $props);

$variants = [
  'neutral' => 'border-border bg-muted text-strong',
  'info'    => 'border-transparent bg-info-subtle text-info',
  'success' => 'border-transparent bg-success-subtle text-success',
  'warning' => 'border-transparent bg-warning-subtle text-warning',
  'danger'  => 'border-transparent bg-danger-subtle text-danger',
];

$classes = class_names(
  'badge inline-flex items-center rounded-full border px-pill-x py-pill-y text-xs font-medium',
  variant($variants, $props['variant']),
  $props['class']
);
?>
<span class="<?= e($classes); ?>"><?= e($props['label']); ?></span>
