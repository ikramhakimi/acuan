<?php
/**
 * Component: radio
 * Purpose:   Choosing one option when all of them should be visible.
 * Structure: fieldset > one label per option with radio and text, from option.php. The card variant puts a border
 *            around each option.
 * Data:      See radio.docs.php. An option is a label, or an array with label and description. The first option gets the field's own ID, so error links reach it.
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
  'variant'    => 'default',
  'class'      => '',
  'attributes' => [],
], $props);

$id = field_id($props);

// Fieldset removes its gap on touch screens, where rows have padding instead. Cards still need a gap.
$options_classes = class_names('radio-options grid gap-related', $props['variant'] === 'card' ? '' : 'pointer-coarse:gap-0');

$position = 0;
?>
<?php ob_start(); ?>
<div class="<?= e($options_classes); ?>">
  <?php foreach ($props['options'] as $value => $option): ?>
    <?php
    $position++;
    $option_id    = $position === 1 ? $id : $id . '-' . $position;
    $radio_option = [
      'id'          => $option_id,
      'name'        => $props['name'],
      'value'       => $value,
      'label'       => is_array($option) ? $option['label'] : $option,
      'description' => is_array($option) ? ($option['description'] ?? '') : '',
      'checked'     => (string) $value === (string) $props['value'],
      'required'    => $props['required'],
      'disabled'    => $props['disabled'],
      'variant'     => $props['variant'],
      'attributes'  => $props['attributes'],
    ];
    include __DIR__ . '/option.php';
    ?>
  <?php endforeach; ?>
</div>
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
