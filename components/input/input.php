<?php
/**
 * Component: input
 * Purpose:   Single-line form field with label, hint and error message.
 * Structure: field > input. Hint and error are linked with aria-describedby.
 * Data:      See input.docs.php.
 */
$props = array_merge([
  'label'      => '',
  'name'       => '',
  'id'         => '',
  'type'       => 'text',
  'value'      => '',
  'hint'       => '',
  'error'      => '',
  'required'   => false,
  'readonly'   => false,
  'disabled'   => false,
  'class'      => '',
  'attributes' => [],
], $props);

$control_classes = class_names(
  'input-control h-control-md px-field-x pointer-coarse:h-control-lg',
  require APP_ROOT . '/components/field/control-classes.php',
  $props['readonly'] ? 'read-only:bg-muted' : ''
);

$control_attributes = field_attributes($props) + [
  'type'     => $props['type'],
  'value'    => $props['value'],
  'readonly' => $props['readonly'],
] + $props['attributes'];

component('field', [
  'label'    => $props['label'],
  'id'       => field_id($props),
  'content'  => '<input class="' . e($control_classes) . '"' . attributes($control_attributes) . '>',
  'hint'     => $props['hint'],
  'error'    => $props['error'],
  'required' => $props['required'],
  'class'    => class_names('input', $props['class']),
]);
