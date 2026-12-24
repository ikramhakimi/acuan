<?php
/**
 * Component: slider
 * Purpose:   Choosing an approximate number in a range.
 * Structure: field > native range input and its current value. slider.js updates the value.
 *            Without JavaScript the value stays invisible, because it would be out of date after the first move.
 * Data:      See slider.docs.php.
 */
$props = array_merge([
  'label'       => '',
  'name'        => '',
  'id'          => '',
  'value'       => '',
  'min'         => 0,
  'max'         => 100,
  'step'        => 1,
  'unit'        => '',
  'hint'        => '',
  'error'       => '',
  'disabled'    => false,
  'orientation' => 'vertical',
  'class'       => '',
  'attributes'  => [],
], $props);

$value = (string) ($props['value'] === '' ? $props['min'] : $props['value']);

$control_attributes = field_attributes(['required' => false] + $props) + [
  'type'           => 'range',
  'min'            => $props['min'],
  'max'            => $props['max'],
  'step'           => $props['step'],
  'value'          => $value,
  'aria-valuetext' => $props['unit'] !== '' ? $value . $props['unit'] : '',
  'data-unit'      => $props['unit'],
] + $props['attributes'];

$control_classes = class_names(
  'slider-control h-control-md min-w-0 flex-1 cursor-pointer rounded-control accent-primary pointer-coarse:h-control-lg',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed js-slider-control'
);

// The longest value holds the space, so the slider does not change width while it moves.
$longest = '';
foreach ([$props['min'], $props['max'], $props['max'] - $props['step']] as $candidate) {
  $longest = strlen((string) $candidate) > strlen($longest) ? (string) $candidate : $longest;
}
?>
<?php ob_start(); ?>
<div class="slider-wrapper flex items-center gap-item js-slider">
  <input class="<?= e($control_classes); ?>"<?= attributes($control_attributes); ?>>
  <?php // Hidden from screen readers: they already read the value from the control. ?>
  <span class="slider-value grid shrink-0 text-right text-base text-strong tabular-nums" aria-hidden="true">
    <span class="slider-value-space invisible col-start-1 row-start-1"><?= e($longest . $props['unit']); ?></span>
    <span class="slider-value-text invisible col-start-1 row-start-1 js-slider-value"><?= e($value . $props['unit']); ?></span>
  </span>
</div>
<?php
component('field', [
  'label'       => $props['label'],
  'id'          => field_id($props),
  'content'     => ob_get_clean(),
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'orientation' => $props['orientation'],
  'class'       => class_names('slider', $props['class']),
]);
