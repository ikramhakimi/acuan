<?php
/**
 * Component: field
 * Purpose:   Label, hint and error around one form control. Used by input, select, textarea and slider.
 * Structure: Wrapper > label, control with error, hint. An empty error stays in the page, hidden, for form.js.
 *            In a column the error shows last. In a row, label and hint are on the left, control and error on the right.
 * Data:      See field.docs.php. `content` is raw HTML. The control needs the same `id`; field_attributes() sets it.
 */
$props = array_merge([
  'label'       => '',
  'id'          => '',
  'content'     => '',
  'hint'        => '',
  'error'       => '',
  'required'    => false,
  'orientation' => 'vertical',
  'class'       => '',
], $props);

// The second row takes the spare height, so the hint stays right under the label beside a tall control.
$layouts = [
  'vertical'   => '',
  'horizontal' => 'grid-cols-2 grid-rows-[auto_1fr] gap-x-item',
  'responsive' => '@narrow/field-group:grid-cols-2 @narrow/field-group:grid-rows-[auto_1fr] @narrow/field-group:gap-x-item',
];

// The padding lines the label up with the text inside the control.
$label_layouts = [
  'vertical'   => '',
  'horizontal' => 'pt-field-y pointer-coarse:pt-row-y-md',
  'responsive' => '@narrow/field-group:pt-field-y pointer-coarse:@narrow/field-group:pt-row-y-md',
];

// In a column this wrapper has no box of its own, so the error can move below the hint.
$control_layouts = [
  'vertical'   => 'contents',
  'horizontal' => 'row-span-2 grid min-w-0 content-start gap-related',
  'responsive' => class_names(
    'contents @narrow/field-group:row-span-2 @narrow/field-group:grid @narrow/field-group:min-w-0',
    '@narrow/field-group:content-start @narrow/field-group:gap-related'
  ),
];

$hint_layouts = [
  'vertical'   => '',
  'horizontal' => 'col-start-1 row-start-2',
  'responsive' => '@narrow/field-group:col-start-1 @narrow/field-group:row-start-2',
];

$orientation = $props['orientation'];

// content-start keeps the parts together when a taller field beside this one stretches it.
$field_classes   = class_names('field grid w-full content-start gap-related', variant($layouts, $orientation), $props['class'], 'js-field');
$label_classes   = class_names('field-label text-base font-medium text-strong', variant($label_layouts, $orientation));
$control_classes = class_names('field-control', variant($control_layouts, $orientation));
$hint_classes    = class_names('field-hint text-sm text-muted', variant($hint_layouts, $orientation));
?>
<div class="<?= e($field_classes); ?>">
  <label class="<?= e($label_classes); ?>" for="<?= e($props['id']); ?>">
    <?= e($props['label']); ?>
    <?php if ($props['required']): ?>
      <span class="field-required font-normal text-body">(required)</span>
    <?php endif; ?>
  </label>
  <div class="<?= e($control_classes); ?>">
    <?= $props['content']; ?>
    <p
      class="field-error order-last text-sm text-danger js-field-error"
      id="<?= e($props['id']); ?>-error"
      <?= attributes(['hidden' => $props['error'] === '']); ?>
    ><?= e($props['error']); ?></p>
  </div>
  <?php if ($props['hint'] !== ''): ?>
    <p class="<?= e($hint_classes); ?>" id="<?= e($props['id']); ?>-hint"><?= e($props['hint']); ?></p>
  <?php endif; ?>
</div>
