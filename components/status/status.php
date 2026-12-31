<?php
/**
 * Component: status
 * Purpose:   Small colored dot with a label, for the current state of something.
 * Structure: <span> > dot (with an optional icon) and label. Screen readers get the label only.
 * Data:      See status.docs.php.
 */
$props = array_merge([
  'label'        => '',
  'label_hidden' => false,
  'variant'      => 'neutral',
  'size'         => 'md',
  'icon'         => '',
  'class'        => '',
  'attributes'   => [],
], $props);

$sizes = [
  'sm' => 'text-sm',
  'md' => 'text-base',
  'lg' => 'text-lg',
];

$dot_sizes = [
  'sm' => 'size-2',
  'md' => 'size-2.5',
  'lg' => 'size-3',
];

// The first five are the same as the status dot of avatar.
$variants = [
  'neutral'   => 'bg-control text-strong',
  'info'      => 'bg-info text-on-inverse',
  'success'   => 'bg-success text-on-inverse',
  'warning'   => 'bg-warning text-on-inverse',
  'danger'    => 'bg-danger text-on-danger',
  'caution'   => 'bg-caution text-on-caution',
  'highlight' => 'bg-highlight text-on-highlight',
];

$has_icon = $props['icon'] !== '';

// With an icon, the icon sets the size of the dot.
$dot_classes = class_names(
  'status-dot shrink-0 rounded-full',
  $has_icon ? '' : variant($dot_sizes, $props['size']),
  variant($variants, $props['variant'])
);
?>
<span
  class="<?= e(class_names('status relative inline-flex items-center gap-related', variant($sizes, $props['size']), $props['class'])); ?>"
  <?= attributes($props['attributes']); ?>
>
  <span class="<?= e($dot_classes); ?>" aria-hidden="true">
    <?php if ($has_icon): ?>
      <?php component('icon', ['name' => $props['icon'], 'size' => $props['size'] === 'lg' ? 'md' : 'sm', 'class' => 'p-0.5']); ?>
    <?php endif; ?>
  </span>
  <?php if ($props['label'] !== ''): ?>
    <span class="<?= e(class_names('status-label', $props['label_hidden'] ? 'sr-only' : '')); ?>"><?= e($props['label']); ?></span>
  <?php endif; ?>
</span>
