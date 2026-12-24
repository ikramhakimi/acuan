<?php
/**
 * Component: input-number
 * Purpose:   Number field with buttons to lower and raise the value.
 * Structure: input-group > decrease button, prefix, native number input, suffix, increase button.
 *            Stepping, holding a button and range correction are in input-number.js.
 * Data:      See input-number.docs.php.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'value'       => '',
  'min'         => '',
  'max'         => '',
  'step'        => 1,
  'prefix'      => '',
  'suffix'      => '',
  'buttons'     => true,
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'readonly'    => false,
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

// Number keypads on phones have no minus key, so they are only used when the value cannot be negative.
$allows_negative = $props['min'] === '' || $props['min'] < 0;
$is_whole        = fmod((float) $props['step'], 1) === 0.0 && fmod((float) $props['min'], 1) === 0.0;
$input_mode      = $allows_negative ? '' : ($is_whole ? 'numeric' : 'decimal');

// The arrow keys do the same as the buttons, so Tab skips them.
$button_props = [
  'icon_only'  => true,
  'disabled'   => $props['disabled'] || $props['readonly'],
  'attributes' => ['tabindex' => '-1'],
];

$decrease = [
  'label' => 'Decrease ' . $props['label'],
  'icon'  => 'minus',
  'class' => 'touch-manipulation select-none js-input-number-decrease',
] + $button_props;

$increase = [
  'label' => 'Increase ' . $props['label'],
  'icon'  => 'plus',
  'class' => 'touch-manipulation select-none js-input-number-increase',
] + $button_props;

$prefix = $props['prefix'] !== '' ? [['text' => $props['prefix']]] : [];
$suffix = $props['suffix'] !== '' ? [['text' => $props['suffix']]] : [];

// The browser's own arrows are hidden, also without the buttons, so the field looks the same everywhere.
$classes = class_names(
  'input-number [&_.input-group-control]:tabular-nums [&_.input-group-control]:[appearance:textfield]',
  '[&_.input-group-control::-webkit-inner-spin-button]:appearance-none',
  '[&_.input-group-control::-webkit-outer-spin-button]:appearance-none',
  $props['buttons'] ? '[&_.input-group-control]:text-center' : '',
  $props['class'],
  'js-input-number'
);

component('input-group', [
  'label'       => $props['label'],
  'name'        => $props['name'],
  'id'          => $props['id'],
  'type'        => 'number',
  'value'       => $props['value'],
  'start'       => $props['buttons'] ? array_merge([$decrease], $prefix) : $prefix,
  'end'         => $props['buttons'] ? array_merge($suffix, [$increase]) : $suffix,
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'readonly'    => $props['readonly'],
  'disabled'    => $props['disabled'],
  'orientation' => $props['orientation'],
  'class'       => $classes,
  'attributes'  => $props['attributes'] + [
    'min'       => $props['min'],
    'max'       => $props['max'],
    'step'      => $props['step'],
    'inputmode' => $input_mode,
  ],
]);
