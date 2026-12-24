<?php
/**
 * Component: select
 * Purpose:   Form field for choosing one option from a list.
 * Structure: field > native select with a chevron. The browser draws the open list.
 * Data:      See select.docs.php. `options` is value => label.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'options'     => [],
  'value'       => '',
  'placeholder' => '',
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

$control_classes = class_names(
  'select-control h-control-md cursor-pointer appearance-none truncate pr-indent-icon pl-field-x pointer-coarse:h-control-lg',
  require APP_ROOT . '/components/field/control-classes.php'
);
?>
<?php ob_start(); ?>
<div class="select-wrapper relative">
  <select class="<?= e($control_classes); ?>"<?= attributes(field_attributes($props) + $props['attributes']); ?>>
    <?php if ($props['placeholder'] !== ''): ?>
      <option value=""><?= e($props['placeholder']); ?></option>
    <?php endif; ?>
    <?php foreach ($props['options'] as $value => $label): ?>
      <?php $is_selected = (string) $value === (string) $props['value']; ?>
      <option value="<?= e($value); ?>"<?= attributes(['selected' => $is_selected]); ?>><?= e($label); ?></option>
    <?php endforeach; ?>
  </select>
  <?php component('icon', [
    'name'  => 'chevron-down',
    'class' => 'pointer-events-none absolute inset-y-0 right-field-x my-auto text-body',
  ]); ?>
</div>
<?php
component('field', [
  'label'       => $props['label'],
  'id'          => field_id($props),
  'content'     => ob_get_clean(),
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('select', $props['class']),
]);
