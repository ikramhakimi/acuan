<?php
/**
 * Component: field
 * Purpose:   Label, hint and error around one form control. Used by input, select and textarea.
 * Structure: Wrapper > label, control, hint, error. An empty error stays in the page, hidden, for form.js.
 * Data:      See field.docs.php. `content` is raw HTML. The control needs the same `id`; field_attributes() sets it.
 */
$props = array_merge([
  'label'    => '',
  'id'       => '',
  'content'  => '',
  'hint'     => '',
  'error'    => '',
  'required' => false,
  'class'    => '',
], $props);
?>
<div class="<?= e(class_names('field grid w-full gap-related', $props['class'], 'js-field')); ?>">
  <label class="field-label text-base font-medium text-strong" for="<?= e($props['id']); ?>">
    <?= e($props['label']); ?>
    <?php if ($props['required']): ?>
      <span class="field-required font-normal text-body">(required)</span>
    <?php endif; ?>
  </label>
  <?= $props['content']; ?>
  <?php if ($props['hint'] !== ''): ?>
    <p class="field-hint text-sm text-body" id="<?= e($props['id']); ?>-hint"><?= e($props['hint']); ?></p>
  <?php endif; ?>
  <p
    class="field-error text-sm text-danger js-field-error"
    id="<?= e($props['id']); ?>-error"
    <?= attributes(['hidden' => $props['error'] === '']); ?>
  ><?= e($props['error']); ?></p>
</div>
