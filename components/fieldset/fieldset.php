<?php
/**
 * Component: fieldset
 * Purpose:   Names a group of related choices or fields. Used by radio, and around several checkboxes.
 * Structure: Fieldset > legend, content, hint, error.
 * Data:      See fieldset.docs.php. `content` is raw HTML.
 */
$props = array_merge([
  'legend'        => '',
  'legend_hidden' => false,
  'id'            => '',
  'content'       => '',
  'hint'          => '',
  'error'         => '',
  'required'      => false,
  'class'         => '',
  'attributes'    => [],
], $props);

$fieldset_attributes = [
  'aria-describedby' => field_description_ids($props['id'], $props['hint'], $props['error']),
] + $props['attributes'];
?>
<fieldset
  class="<?= e(class_names('fieldset group/fieldset grid w-full min-w-0 gap-related', $props['class'], 'js-field')); ?>"
  <?= attributes($fieldset_attributes); ?>
>
  <legend class="<?= e(class_names('fieldset-legend', $props['legend_hidden'] ? 'sr-only' : 'mb-related text-label text-strong')); ?>">
    <?= e($props['legend']); ?>
    <?php if ($props['required']): ?>
      <span class="fieldset-required font-normal text-body">(required)</span>
    <?php endif; ?>
  </legend>
  <div class="fieldset-content grid gap-related pointer-coarse:gap-0"><?= $props['content']; ?></div>
  <?php if ($props['hint'] !== ''): ?>
    <p class="fieldset-hint text-hint text-muted" id="<?= e($props['id']); ?>-hint"><?= e($props['hint']); ?></p>
  <?php endif; ?>
  <p
    class="fieldset-error text-sm text-danger js-field-error"
    id="<?= e($props['id']); ?>-error"
    <?= attributes(['hidden' => $props['error'] === '']); ?>
  ><?= e($props['error']); ?></p>
</fieldset>
