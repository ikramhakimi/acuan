<?php
/**
 * Component: input-phone
 * Purpose:   Collect a country and a national phone number without rewriting the number.
 * Structure: Field > native country select with a compact caption, then a tel input.
 * Data:      countries maps a region code to [name, dial code]. See input-phone.docs.php.
 */
$props = array_merge([
  'label'         => 'Phone number',
  'name'          => '',
  'id'            => '',
  'value'         => '',
  'country'       => 'MY',
  'country_name'  => '',
  'country_label' => 'Country or region',
  'countries'     => require __DIR__ . '/countries.php',
  'hint'          => '',
  'error'         => '',
  'required'      => false,
  'disabled'      => false,
  'orientation'   => 'vertical',
  'class'         => '',
  'attributes'    => [],
], $props);

if (!$props['countries']) {
  throw new InvalidArgumentException('Input Phone needs at least one country.');
}

$id                 = field_id($props);
$country_attributes = [
  'id'         => $id . '-country',
  'name'       => $props['country_name'] !== '' ? $props['country_name'] : $props['name'] . '_country',
  'aria-label' => $props['country_label'],
  'disabled'   => $props['disabled'],
];

$control_attributes = field_attributes($props) + [
  'type'  => 'tel',
  'value' => $props['value'],
] + $props['attributes'] + [
  'autocomplete' => 'tel-national',
  'pattern'      => '(?=(?:\D*\d){4,15}\D*$)[0-9 \(\)\-\.]+',
  'data-error'   => 'Enter 4 to 15 digits without the country code.',
];

$base_classes    = require APP_ROOT . '/components/field/control-classes.php';
$input_classes   = class_names(
  'input-phone-control h-control-md min-w-0 px-field-x pointer-coarse:h-control-lg',
  $base_classes
);
$country_classes = class_names(
  'input-phone-country relative flex h-control-md w-28 shrink-0 items-center gap-tight px-related',
  'pointer-coarse:h-control-lg',
  'rounded-control border border-field bg-surface text-strong outline-ring-soft',
  'has-[:focus-visible]:border-primary has-[:focus-visible]:outline-2',
  'has-[:disabled]:border-border has-[:disabled]:bg-muted has-[:disabled]:text-disabled'
);
?>
<?php ob_start(); ?>
<div class="input-phone-row flex min-w-0 gap-related js-input-phone">
  <div class="<?= e($country_classes); ?>">
    <select
      class="input-phone-select absolute inset-0 size-full cursor-pointer appearance-none truncate pl-related
        pr-6 pointer-coarse:text-lg disabled:cursor-not-allowed"
      <?= attributes($country_attributes); ?>
    >
      <?php foreach ($props['countries'] as $code => [$name, $dial]): ?>
        <option
          class="input-phone-option"
          value="<?= e($code); ?>"
          data-dial="<?= e($dial); ?>"
          <?= attributes(['selected' => $code === $props['country']]); ?>
        ><?= e($name . ' (' . $dial . ')'); ?></option>
      <?php endforeach; ?>
    </select>
    <span
      class="input-phone-caption pointer-events-none whitespace-nowrap tabular-nums js-input-phone-caption"
      aria-hidden="true"
      hidden
    ></span>
    <?php component('icon', [
      'name'  => 'chevron-down',
      'size'  => 'sm',
      'class' => 'pointer-events-none ml-auto',
    ]); ?>
  </div>
  <input class="<?= e($input_classes); ?>"<?= attributes($control_attributes); ?>>
</div>
<?php
component('field', [
  'label'       => $props['label'],
  'id'          => $id,
  'content'     => ob_get_clean(),
  'hint'        => $props['hint'],
  'error'       => $props['error'],
  'required'    => $props['required'],
  'orientation' => $props['orientation'],
  'class'       => class_names('input-phone', $props['class']),
]);
