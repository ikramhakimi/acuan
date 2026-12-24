<?php
/**
 * Component: radio
 * Purpose:   Choosing one option when all of them should be visible.
 * Structure: fieldset > one label per option with radio and text.
 * Data:      See radio.docs.php. The first option gets the field's own ID, so error links reach it.
 */
$props = array_merge([
  'legend'     => '',
  'name'       => '',
  'id'         => '',
  'options'    => [],
  'value'      => '',
  'hint'       => '',
  'error'      => '',
  'required'   => false,
  'disabled'   => false,
  'class'      => '',
  'attributes' => [],
], $props);

$id = field_id($props);

$control_classes = class_names(
  'radio-control peer size-5 cursor-pointer appearance-none rounded-full border border-control bg-surface',
  'forced-colors:appearance-auto',
  'outline-ring checked:border-primary checked:bg-primary focus-visible:outline-2 focus-visible:outline-offset-2',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted group-aria-[invalid=true]/fieldset:border-danger'
);

$dot_classes = class_names(
  'radio-dot pointer-events-none absolute hidden size-2 rounded-full bg-current text-on-primary peer-checked:block',
  'peer-disabled:text-body forced-colors:hidden'
);

$label_classes = class_names(
  'radio-label flex cursor-pointer items-start gap-related text-base text-strong pointer-coarse:py-row-y-md',
  'has-disabled:cursor-not-allowed has-disabled:text-body'
);

$position = 0;
?>
<?php ob_start(); ?>
<?php foreach ($props['options'] as $value => $label): ?>
  <?php
  $position++;
  $control_attributes = [
    'id'       => $position === 1 ? $id : $id . '-' . $position,
    'type'     => 'radio',
    'name'     => $props['name'],
    'checked'  => (string) $value === (string) $props['value'],
    'required' => $props['required'],
    'disabled' => $props['disabled'],
  ] + $props['attributes'];
  ?>
  <label class="<?= e($label_classes); ?>">
    <span class="radio-circle relative grid shrink-0 place-items-center">
      <input class="<?= e($control_classes); ?>" value="<?= e($value); ?>"<?= attributes($control_attributes); ?>>
      <span class="<?= e($dot_classes); ?>"></span>
    </span>
    <span class="radio-text"><?= e($label); ?></span>
  </label>
<?php endforeach; ?>
<?php
component('fieldset', [
  'legend'     => $props['legend'],
  'id'         => $id,
  'content'    => ob_get_clean(),
  'hint'       => $props['hint'],
  'error'      => $props['error'],
  'required'   => $props['required'],
  'class'      => class_names('radio', $props['class']),
  'attributes' => [
    'role'          => 'radiogroup',
    'aria-required' => $props['required'] ? 'true' : '',
    'aria-invalid'  => $props['error'] !== '' ? 'true' : '',
  ],
]);
