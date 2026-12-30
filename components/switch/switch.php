<?php
/**
 * Component: switch
 * Purpose:   Turns one setting on or off.
 * Structure: Wrapper > label with text and switch, hint, error. The whole label is clickable.
 * Data:      See switch.docs.php. A switch is always on or off, so it has no `required`.
 */
$props = array_merge([
  'label'      => '',
  'name'       => '',
  'id'         => '',
  'value'      => '1',
  'checked'    => false,
  'hint'       => '',
  'error'      => '',
  'disabled'   => false,
  'class'      => '',
  'attributes' => [],
], $props);

$id = field_id($props);

$control_attributes = field_attributes(['required' => false] + $props) + [
  'type'    => 'checkbox',
  'role'    => 'switch',
  'value'   => $props['value'],
  'checked' => $props['checked'],
] + $props['attributes'];

$control_classes = class_names(
  'switch-control peer h-5 w-9 cursor-pointer appearance-none rounded-full border border-control bg-control',
  'transition-colors duration-fast motion-reduce:transition-none forced-colors:appearance-auto',
  'outline-ring-soft checked:border-primary checked:bg-primary',
  'focus-visible:border-primary focus-visible:outline-2',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted aria-[invalid=true]:border-danger'
);

$thumb_classes = class_names(
  'switch-thumb pointer-events-none absolute top-0.5 left-0.5 size-4 rounded-full bg-current text-on-primary',
  'transition-transform duration-fast motion-reduce:transition-none peer-checked:translate-x-4',
  'peer-disabled:text-body forced-colors:hidden'
);

$label_classes = class_names(
  'switch-label flex cursor-pointer items-start justify-between gap-item text-base font-medium text-strong',
  'pointer-coarse:py-row-y-md has-disabled:cursor-not-allowed has-disabled:text-body'
);
?>
<div class="<?= e(class_names('switch grid w-full gap-tight', $props['class'], 'js-field')); ?>">
  <label class="<?= e($label_classes); ?>">
    <span class="switch-text min-w-0"><?= e($props['label']); ?></span>
    <span class="switch-track relative grid shrink-0">
      <input class="<?= e($control_classes); ?>"<?= attributes($control_attributes); ?>>
      <span class="<?= e($thumb_classes); ?>"></span>
    </span>
  </label>
  <?php if ($props['hint'] !== ''): ?>
    <p class="switch-hint text-sm text-muted" id="<?= e($id); ?>-hint"><?= e($props['hint']); ?></p>
  <?php endif; ?>
  <p
    class="switch-error text-sm text-danger js-field-error"
    id="<?= e($id); ?>-error"
    <?= attributes(['hidden' => $props['error'] === '']); ?>
  ><?= e($props['error']); ?></p>
</div>
