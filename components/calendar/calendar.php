<?php
/**
 * Component: calendar
 * Purpose:   Choosing one date, from a month in the page (inline) or from a field with a calendar button (picker).
 * Structure: field > native date input and the month from month.php. The native input holds the value, the rules and
 *            the error. With picker it shows, so a date can be typed, and the month is in a popover.
 *            With inline it is hidden. Without JavaScript only the native input shows.
 * Data:      See calendar.docs.php. Every date is YYYY-MM-DD. calendar.js fills the month.
 */
$props = array_merge([
  'label'          => '',
  'name'           => '',
  'id'             => '',
  'value'          => '',
  'variant'        => 'inline',
  'min'            => '',
  'max'            => '',
  'disabled_dates' => [],
  'disabled_days'  => [],
  'week_start'     => 1,
  'hint'           => '',
  'error'          => '',
  'required'       => false,
  'class'          => '',
  'attributes'     => [],
], $props);

$variants = [
  'inline' => 'inline',
  'picker' => 'picker',
];

$id        = field_id($props);
$is_picker = variant($variants, $props['variant']) === 'picker';

ob_start();
include __DIR__ . '/month.php';
$month = ob_get_clean();

$field = [
  'label'    => $props['label'],
  'hint'     => $props['hint'],
  'error'    => $props['error'],
  'required' => $props['required'],
];

$input_attributes = $props['attributes'] + ['min' => $props['min'], 'max' => $props['max']];

$root_attributes = [
  'data-disabled-dates' => implode(' ', $props['disabled_dates']),
  'data-disabled-days'  => implode(' ', $props['disabled_days']),
  'data-week-start'     => (string) $props['week_start'],
];
?>
<div class="<?= e(class_names('calendar w-full', $props['class'], 'js-calendar')); ?>"<?= attributes($root_attributes); ?>>
  <?php if ($is_picker): ?>
    <?php // The browser's own calendar button is hidden where that is possible, so there is only one. ?>
    <?php component('input-group', $field + [
      'name'       => $props['name'],
      'id'         => $id,
      'type'       => 'date',
      'value'      => $props['value'],
      'class'      => '[&_input::-webkit-calendar-picker-indicator]:hidden',
      'attributes' => $input_attributes,
      'end'        => [
        [
          'component' => 'popover',
          'id'        => $id . '-calendar',
          'align'     => 'end',
          'content'   => $month,
          'trigger'   => ['label' => 'Open calendar', 'icon' => 'calendar', 'icon_only' => true, 'class' => 'noscript:hidden'],
        ],
      ],
    ]); ?>
  <?php else: ?>
    <?php
    $control_classes = class_names(
      'calendar-input h-control-md px-field-x pointer-coarse:h-control-lg',
      require APP_ROOT . '/components/field/control-classes.php'
    );
    $control_attributes = field_attributes(['disabled' => false, 'id' => $id] + $props)
      + ['type' => 'date', 'value' => $props['value']]
      + $input_attributes;

    component('field', $field + [
      'id'      => $id,
      'class'   => 'relative',
      'content' => '<div class="calendar-native sr-only noscript:not-sr-only"><input class="' . e($control_classes) . '"'
        . attributes($control_attributes) . '></div>' . $month,
    ]);
    ?>
  <?php endif; ?>
</div>
