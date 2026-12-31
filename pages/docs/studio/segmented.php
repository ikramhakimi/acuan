<?php
/**
 * One choice from two to four short options in a row. Native radio buttons, so arrow keys work.
 * Data: $segmented: legend, name, options (value => label), value, and optional hint and is_legend_hidden.
 */
$hint_id        = 'studio-' . $segmented['name'] . '-hint';
$hint           = $segmented['hint'] ?? '';
$option_classes = class_names(
  'relative flex h-control-sm flex-1 cursor-pointer items-center justify-center rounded-item px-related font-medium whitespace-nowrap',
  'text-body hover:text-strong has-checked:bg-surface has-checked:text-strong has-checked:shadow-raised',
  'outline-ring has-focus-visible:outline-2 pointer-coarse:h-control-lg forced-colors:has-checked:outline-2'
);
?>
<fieldset class="studio-segmented grid min-w-0 gap-related"<?= attributes(['aria-describedby' => $hint !== '' ? $hint_id : '']); ?>>
  <legend class="<?= empty($segmented['is_legend_hidden']) ? 'mb-related font-medium text-strong' : 'sr-only'; ?>">
    <?= e($segmented['legend']); ?>
  </legend>
  <div class="flex gap-tight rounded-control bg-hover p-tight">
    <?php foreach ($segmented['options'] as $value => $label): ?>
      <label class="<?= e($option_classes); ?>">
        <input class="sr-only" type="radio" name="<?= e($segmented['name']); ?>" value="<?= e($value); ?>"<?= attributes(['checked' => (string) $value === (string) $segmented['value']]); ?>>
        <?= e($label); ?>
      </label>
    <?php endforeach; ?>
  </div>
  <?php if ($hint !== ''): ?>
    <p class="text-hint text-muted" id="<?= e($hint_id); ?>"><?= e($hint); ?></p>
  <?php endif; ?>
</fieldset>
