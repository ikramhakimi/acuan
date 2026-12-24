<?php
/**
 * Component: textarea
 * Purpose:   Form field for text longer than one line.
 * Structure: field > textarea. People can resize it vertically.
 * Data:      See textarea.docs.php.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'value'       => '',
  'rows'        => 4,
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'readonly'    => false,
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

$control_classes = class_names(
  'textarea-control block min-h-control-lg resize-y px-field-x py-field-y',
  require APP_ROOT . '/components/field/control-classes.php',
  $props['readonly'] ? 'read-only:bg-muted' : ''
);

$control_attributes = field_attributes($props) + [
  'rows'     => $props['rows'],
  'readonly' => $props['readonly'],
] + $props['attributes'];

// The line break after the opening tag is dropped by the browser, so a value can start with its own.
$control = '<textarea class="' . e($control_classes) . '"' . attributes($control_attributes) . ">\n"
  . e($props['value']) . '</textarea>';

component('field', [
  'label'       => $props['label'],
  'id'          => field_id($props),
  'content'     => $control,
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('textarea', $props['class']),
]);
