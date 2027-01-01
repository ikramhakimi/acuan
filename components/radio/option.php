<?php
/**
 * One radio button with its text. Shared by radio and quiz.
 * Data: $radio_option, with every key set: id, name, value, label, description, checked, required, disabled, variant
 *       and attributes. The error color comes from a parent with group/fieldset and aria-invalid.
 */
// A card shows the focus outline itself. On its checked fill, a soft outline around the control is hard to see.
// On hover, the card and its control get the checked border, without the fill.
$is_segmented    = $radio_option['variant'] === 'segmented';
$control_classes = $is_segmented ? 'radio-control sr-only' : class_names(
  'radio-control peer size-5 cursor-pointer appearance-none rounded-full border border-field bg-surface',
  'forced-colors:appearance-auto',
  'checked:border-primary checked:bg-primary focus-visible:border-primary',
  'group-aria-[invalid=true]/fieldset:not-checked:focus-visible:border-danger',
  $radio_option['variant'] === 'card'
    ? 'outline-none group-hover/choice:border-primary group-aria-[invalid=true]/fieldset:not-checked:group-hover/choice:border-danger'
    : 'outline-ring-soft focus-visible:outline-2',
  'disabled:cursor-not-allowed disabled:border-border disabled:bg-muted group-aria-[invalid=true]/fieldset:border-danger'
);

$dot_classes = class_names(
  'radio-dot pointer-events-none absolute hidden size-2 rounded-full bg-current text-on-primary peer-checked:block',
  'peer-disabled:text-disabled forced-colors:hidden'
);

$variants = [
  'default'   => 'pointer-coarse:py-row-y-md',
  'card'      => class_names(
    'rounded-container border p-container group-aria-[invalid=true]/fieldset:border-danger',
    $radio_option['disabled']
      ? 'border-border bg-muted'
      : 'group/choice border-field bg-surface hover:border-primary has-checked:border-primary has-checked:bg-checked',
    'group-aria-[invalid=true]/fieldset:not-has-checked:hover:border-danger',
    'outline-ring-soft has-focus-visible:border-primary has-focus-visible:outline-2',
    'group-aria-[invalid=true]/fieldset:not-has-checked:has-focus-visible:border-danger'
  ),
  'segmented' => class_names(
    'relative h-control-sm flex-1 items-center justify-center rounded-item px-related font-medium whitespace-nowrap',
    'text-body has-checked:bg-surface has-checked:shadow-raised',
    $radio_option['disabled'] ? '' : 'hover:text-strong has-checked:text-strong',
    'outline-ring has-focus-visible:outline-2 pointer-coarse:h-control-lg forced-colors:has-checked:outline-2',
    'group-aria-[invalid=true]/fieldset:text-danger'
  ),
];

$label_classes = class_names(
  'radio-label flex cursor-pointer text-base has-disabled:cursor-not-allowed has-disabled:text-disabled',
  $is_segmented ? '' : 'items-start gap-related text-strong',
  variant($variants, $radio_option['variant'])
);

$control_attributes = [
  'id'               => $radio_option['id'],
  'type'             => 'radio',
  'name'             => $radio_option['name'],
  'checked'          => $radio_option['checked'],
  'required'         => $radio_option['required'],
  'disabled'         => $radio_option['disabled'],
  'aria-labelledby'  => $radio_option['description'] !== '' ? $radio_option['id'] . '-label' : '',
  'aria-describedby' => $radio_option['description'] !== '' ? $radio_option['id'] . '-description' : '',
] + $radio_option['attributes'];
?>
<label class="<?= e($label_classes); ?>">
  <?php if ($is_segmented): ?>
    <input class="<?= e($control_classes); ?>" value="<?= e($radio_option['value']); ?>"<?= attributes($control_attributes); ?>>
  <?php else: ?>
    <span class="radio-circle relative grid shrink-0 place-items-center">
      <input class="<?= e($control_classes); ?>" value="<?= e($radio_option['value']); ?>"<?= attributes($control_attributes); ?>>
      <span class="<?= e($dot_classes); ?>"></span>
    </span>
  <?php endif; ?>
  <?php if ($radio_option['description'] === ''): ?>
    <span class="radio-text"><?= e($radio_option['label']); ?></span>
  <?php else: ?>
    <span class="radio-text grid min-w-0 gap-tight">
      <span class="radio-title font-medium" id="<?= e($radio_option['id']); ?>-label"><?= e($radio_option['label']); ?></span>
      <span class="radio-description text-hint <?= $radio_option['disabled'] ? 'text-disabled' : 'text-muted'; ?>" id="<?= e($radio_option['id']); ?>-description"><?= e($radio_option['description']); ?></span>
    </span>
  <?php endif; ?>
</label>
