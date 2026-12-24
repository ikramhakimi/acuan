<?php
/**
 * Component: radio
 * Purpose:   Choosing one option when all of them should be visible.
 * Structure: fieldset > one label per option with radio and text. The card variant puts a border around each option.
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

$variants = [
  'default' => 'pointer-coarse:py-row-y-md',
  'card'    => class_names(
    'rounded-container border p-container group-aria-[invalid=true]/fieldset:border-danger',
    $props['disabled']
      ? 'border-border bg-muted'
      : 'border-control bg-surface not-has-checked:hover:bg-hover has-checked:border-primary has-checked:bg-selected'
  ),
];

$label_classes = class_names(
  'radio-label flex cursor-pointer items-start gap-related text-base text-strong',
  'has-disabled:cursor-not-allowed has-disabled:text-body',
  variant($variants, $props['variant'])
);

// Fieldset removes its gap on touch screens, where rows have padding instead. Cards still need a gap.
$options_classes = class_names('radio-options grid gap-related', $props['variant'] === 'card' ? '' : 'pointer-coarse:gap-0');

$position = 0;
?>
<?php ob_start(); ?>
<div class="<?= e($options_classes); ?>">
  <?php foreach ($props['options'] as $value => $option): ?>
    <?php
    $position++;
    $option_id          = $position === 1 ? $id : $id . '-' . $position;
    $label              = is_array($option) ? $option['label'] : $option;
    $description        = is_array($option) ? ($option['description'] ?? '') : '';
    $control_attributes = [
      'id'               => $option_id,
      'type'             => 'radio',
      'name'             => $props['name'],
      'checked'          => (string) $value === (string) $props['value'],
      'required'         => $props['required'],
      'disabled'         => $props['disabled'],
      'aria-labelledby'  => $description !== '' ? $option_id . '-label' : '',
      'aria-describedby' => $description !== '' ? $option_id . '-description' : '',
    ] + $props['attributes'];
    ?>
    <label class="<?= e($label_classes); ?>">
      <span class="radio-circle relative grid shrink-0 place-items-center">
        <input class="<?= e($control_classes); ?>" value="<?= e($value); ?>"<?= attributes($control_attributes); ?>>
        <span class="<?= e($dot_classes); ?>"></span>
      </span>
      <?php if ($description === ''): ?>
        <span class="radio-text"><?= e($label); ?></span>
      <?php else: ?>
        <span class="radio-text grid min-w-0 gap-tight">
          <span class="radio-title font-medium" id="<?= e($option_id); ?>-label"><?= e($label); ?></span>
          <span class="radio-description text-sm text-body" id="<?= e($option_id); ?>-description"><?= e($description); ?></span>
        </span>
      <?php endif; ?>
    </label>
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
