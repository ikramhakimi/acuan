<?php
/**
 * Component: checkbox
 * Purpose:   One yes or no choice. Put several inside a fieldset for related choices.
 * Structure: Wrapper > label with checkbox and text, hint, error. The whole label is clickable.
 * Data:      See checkbox.docs.php.
 */
$props = array_merge([
  'label'      => '',
  'name'       => '',
  'id'         => '',
  'value'      => '1',
  'checked'    => false,
  'hint'       => '',
  'error'      => '',
  'required'   => false,
  'disabled'   => false,
  'class'      => '',
  'attributes' => [],
], $props);

$id = field_id($props);

$control_attributes = field_attributes($props) + [
  'type'    => 'checkbox',
  'value'   => $props['value'],
  'checked' => $props['checked'],
] + $props['attributes'];

$control_classes = class_names(
  'checkbox-control peer size-5 cursor-pointer appearance-none rounded-item border border-control bg-surface',
  'forced-colors:appearance-auto',
  'outline-ring checked:border-primary checked:bg-primary focus-visible:outline-2 focus-visible:outline-offset-2',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted aria-[invalid=true]:border-danger'
);

$label_classes = class_names(
  'checkbox-label flex cursor-pointer items-start gap-related text-base text-strong pointer-coarse:py-row-y-md',
  'has-disabled:cursor-not-allowed has-disabled:text-body'
);
?>
<div class="<?= e(class_names('checkbox grid w-full gap-tight', $props['class'], 'js-field')); ?>">
  <label class="<?= e($label_classes); ?>">
    <span class="checkbox-box relative grid shrink-0 place-items-center">
      <input class="<?= e($control_classes); ?>"<?= attributes($control_attributes); ?>>
      <?php component('icon', [
        'name'  => 'check',
        'size'  => 'sm',
        'class' => class_names(
          'pointer-events-none absolute hidden text-on-primary peer-checked:block',
          'peer-disabled:text-body forced-colors:hidden'
        ),
      ]); ?>
    </span>
    <span class="checkbox-text">
      <?= e($props['label']); ?>
      <?php if ($props['required']): ?>
        <span class="checkbox-required text-body">(required)</span>
      <?php endif; ?>
    </span>
  </label>
  <?php if ($props['hint'] !== ''): ?>
    <p class="checkbox-hint pl-indent-choice text-sm text-body" id="<?= e($id); ?>-hint"><?= e($props['hint']); ?></p>
  <?php endif; ?>
  <p
    class="checkbox-error pl-indent-choice text-sm text-danger js-field-error"
    id="<?= e($id); ?>-error"
    <?= attributes(['hidden' => $props['error'] === '']); ?>
  ><?= e($props['error']); ?></p>
</div>
