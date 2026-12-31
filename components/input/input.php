<?php
/**
 * Component: input
 * Purpose:   Single-line form field with label, hint and error message.
 * Structure: field > input. Hint and error are linked with aria-describedby.
 * Data:      See input.docs.php.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'type'        => 'text',
  'value'       => '',
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'readonly'    => false,
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

$is_file = $props['type'] === 'file';

// A file input draws its own button, so the button takes the padding and the full height.
$file_classes = class_names(
  'cursor-pointer overflow-hidden pr-field-x',
  'file:mr-field-x file:h-full file:cursor-pointer file:border-r file:border-field file:bg-muted file:px-control-x-sm',
  'file:font-medium file:text-strong hover:file:bg-hover active:file:bg-pressed',
  'disabled:file:cursor-not-allowed disabled:file:border-border disabled:file:bg-muted disabled:file:text-disabled'
);

$control_classes = class_names(
  'input-control h-control-md pointer-coarse:h-control-lg',
  $is_file ? $file_classes : 'px-field-x',
  require APP_ROOT . '/components/field/control-classes.php',
  $props['readonly'] ? 'read-only:bg-muted' : ''
);

$control_attributes = field_attributes($props) + [
  'type'     => $props['type'],
  'value'    => $is_file ? '' : $props['value'], // Browsers do not allow a preset file.
  'readonly' => $props['readonly'],
] + $props['attributes'];

component('field', [
  'label'       => $props['label'],
  'id'          => field_id($props),
  'content'     => '<input class="' . e($control_classes) . '"' . attributes($control_attributes) . '>',
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('input', $props['class']),
]);
