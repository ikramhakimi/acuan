<?php
/**
 * Component: badge
 * Purpose:   Short, non-interactive status or category label.
 * Structure: <span> > optional dot, and the label.
 * Data:      See badge.docs.php.
 */
$props = array_merge([
  'label'   => '',
  'variant' => 'neutral',
  'size'    => 'sm',
  'dot'     => false,
  'class'   => '',
], $props);

$variants = [
  'neutral'   => 'bg-neutral-soft text-neutral',
  'info'      => 'bg-info-soft text-info',
  'success'   => 'bg-success-soft text-success',
  'warning'   => 'bg-warning-soft text-warning',
  'caution'   => 'bg-caution-soft text-caution',
  'danger'    => 'bg-danger-soft text-danger',
  'highlight' => 'bg-highlight-soft text-highlight',
];

// 24px and 26px high. Both stay below the smallest button (28px), so a badge does not look clickable.
$sizes = [
  'sm' => 'py-1 text-sm',
  'md' => 'py-0.75 text-base',
];

$classes = class_names(
  'badge inline-flex items-center gap-1.5 rounded-control px-2 font-normal',
  variant($sizes, $props['size']),
  variant($variants, $props['variant']),
  $props['class']
);
?>
<span class="<?= e($classes); ?>">
  <?php if ($props['dot']): ?>
    <span class="badge-dot size-1.5 shrink-0 rounded-full bg-current/60" aria-hidden="true"></span>
  <?php endif; ?>
  <?= e($props['label']); ?>
</span>
