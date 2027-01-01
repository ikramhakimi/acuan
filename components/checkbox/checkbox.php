<?php
/**
 * Component: checkbox
 * Purpose:   One yes or no choice. Put several inside a fieldset for related choices.
 * Structure: Wrapper > label with checkbox and text, hint, error. The whole label is clickable.
 *            The card variant puts a border around the label and moves the hint inside it.
 *            HTML has no attribute for a partly checked box, so checkbox.js sets it from data-indeterminate.
 * Data:      See checkbox.docs.php.
 */
$props = array_merge([
  'label'         => '',
  'name'          => '',
  'id'            => '',
  'value'         => '1',
  'checked'       => false,
  'indeterminate' => false,
  'hint'          => '',
  'error'         => '',
  'required'      => false,
  'disabled'      => false,
  'variant'       => 'default',
  'class'         => '',
  'attributes'    => [],
], $props);

$id      = field_id($props);
$is_card = $props['variant'] === 'card';

// The hint is part of a card's label, so the text names the control and the hint only describes it.
$control_attributes = field_attributes($props) + [
  'type'               => 'checkbox',
  'value'              => $props['value'],
  'checked'            => $props['checked'],
  'data-indeterminate' => $props['indeterminate'],
  'aria-labelledby'    => $is_card ? $id . '-label' : '',
] + $props['attributes'];

// A card shows the focus outline itself. On its checked fill, a soft outline around the control is hard to see.
// On hover, the card and its control get the checked border, without the fill.
$control_classes = class_names(
  'checkbox-control peer size-5 cursor-pointer appearance-none rounded-item border border-field bg-surface',
  'forced-colors:appearance-auto',
  'checked:border-primary checked:bg-primary focus-visible:border-primary',
  'indeterminate:border-primary indeterminate:bg-primary',
  $is_card
    ? 'outline-none group-hover/choice:border-primary aria-[invalid=true]:group-hover/choice:border-danger'
    : 'outline-ring-soft focus-visible:outline-2',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted aria-[invalid=true]:border-danger'
);

$variants = [
  'default' => 'pointer-coarse:py-row-y-md',
  'card'    => class_names(
    'rounded-container border p-container has-[[aria-invalid=true]]:border-danger',
    $props['disabled']
      ? 'border-border bg-muted'
      : 'group/choice border-field bg-surface hover:border-primary has-checked:border-primary has-checked:bg-checked',
    'has-[[aria-invalid=true]]:hover:border-danger',
    'outline-ring-soft has-focus-visible:border-primary has-focus-visible:outline-2'
  ),
];

$label_classes = class_names(
  'checkbox-label flex cursor-pointer items-start gap-related text-base text-strong',
  'has-disabled:cursor-not-allowed has-disabled:text-disabled',
  variant($variants, $props['variant'])
);
?>
<div class="<?= e(class_names('checkbox grid w-full gap-tight', $props['class'], 'js-field')); ?>">
  <label class="<?= e($label_classes); ?>">
    <span class="checkbox-box relative grid shrink-0 place-items-center">
      <input class="<?= e($control_classes); ?>"<?= attributes($control_attributes); ?>>
      <?php component('icon', [
        'name'  => 'check',
        'size'  => 'sm',
        'class' => class_names(
          'pointer-events-none absolute hidden text-on-primary peer-checked:block peer-indeterminate:hidden',
          'peer-disabled:text-disabled forced-colors:hidden'
        ),
      ]); ?>
      <?php component('icon', [
        'name'  => 'minus',
        'size'  => 'sm',
        'class' => class_names(
          'pointer-events-none absolute hidden text-on-primary peer-indeterminate:block',
          'peer-disabled:text-disabled forced-colors:hidden'
        ),
      ]); ?>
    </span>
    <span class="<?= $is_card ? 'checkbox-text grid min-w-0 gap-tight' : 'checkbox-text'; ?>">
      <span<?= attributes(['class' => $is_card ? 'checkbox-title font-medium' : '', 'id' => $is_card ? $id . '-label' : '']); ?>>
        <?= e($props['label']); ?>
        <?php if ($props['required']): ?>
          <span class="checkbox-required font-normal text-body">(required)</span>
        <?php endif; ?>
      </span>
      <?php if ($is_card && $props['hint'] !== ''): ?>
        <span class="checkbox-hint text-hint <?= $props['disabled'] ? 'text-disabled' : 'text-muted'; ?>" id="<?= e($id); ?>-hint"><?= e($props['hint']); ?></span>
      <?php endif; ?>
    </span>
  </label>
  <?php if (!$is_card && $props['hint'] !== ''): ?>
    <p class="checkbox-hint pl-indent-choice text-hint text-muted" id="<?= e($id); ?>-hint"><?= e($props['hint']); ?></p>
  <?php endif; ?>
  <p
    class="<?= e(class_names('checkbox-error text-sm text-danger', $is_card ? '' : 'pl-indent-choice', 'js-field-error')); ?>"
    id="<?= e($id); ?>-error"
    <?= attributes(['hidden' => $props['error'] === '']); ?>
  ><?= e($props['error']); ?></p>
</div>
