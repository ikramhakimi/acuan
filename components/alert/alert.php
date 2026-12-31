<?php
/**
 * Component: alert
 * Purpose:   Message about the result of an action or the state of a page.
 * Structure: Wrapper > title and message, optional dismiss button (behaviour in alert.js).
 * Data:      See alert.docs.php.
 */
$props = array_merge([
  'title'        => '',
  'message'      => '',
  'variant'      => 'info',
  'dismissible'  => false,
  'announce'     => false,
  'return_focus' => '',
  'class'        => '',
], $props);

$variants = [
  'info'      => 'border-info-border bg-info-subtle text-info',
  'success'   => 'border-success-border bg-success-subtle text-success',
  'warning'   => 'border-warning-border bg-warning-subtle text-warning',
  'caution'   => 'border-caution-border bg-caution-subtle text-caution',
  'danger'    => 'border-danger-border bg-danger-subtle text-danger',
  'highlight' => 'border-highlight-border bg-highlight-subtle text-highlight',
  'neutral'   => 'border-neutral-border bg-neutral-subtle text-neutral',
];

$classes = class_names(
  'alert flex w-full items-start justify-between gap-item rounded-container border p-container text-base',
  variant($variants, $props['variant']),
  $props['class'],
  'js-alert'
);

$alert_attributes = [
  'role'              => $props['announce'] ? 'alert' : '',
  'data-return-focus' => $props['return_focus'],
];
?>
<div class="<?= e($classes); ?>"<?= attributes($alert_attributes); ?>>
  <div class="alert-body grid gap-tight">
    <?php if ($props['title'] !== ''): ?>
      <p class="alert-title font-medium"><?= e($props['title']); ?></p>
    <?php endif; ?>
    <?php if ($props['message'] !== ''): ?>
      <p class="alert-message"><?= e($props['message']); ?></p>
    <?php endif; ?>
  </div>
  <?php if ($props['dismissible']): ?>
    <button
      class="alert-dismiss relative -my-tight shrink-0 cursor-pointer rounded-control px-related py-tight font-medium underline outline-ring focus-visible:outline-2 pointer-coarse:after:absolute pointer-coarse:after:-inset-2 js-alert-dismiss"
      type="button"
    >
      Dismiss
    </button>
  <?php endif; ?>
</div>
