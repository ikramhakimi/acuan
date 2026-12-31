<?php
/**
 * Component: separator
 * Purpose:   Line between two groups, with an optional word such as “or”.
 * Structure: Without a label, a single <hr>. With one, a line on each side of the text.
 * Data:      See separator.docs.php.
 */
$props = array_merge([
  'label' => '',
  'class' => '',
], $props);
?>
<?php if ($props['label'] === ''): ?>
  <hr class="<?= e(class_names('separator w-full border-border', $props['class'])); ?>">
<?php else: ?>
  <div class="<?= e(class_names('separator flex w-full items-center gap-3', $props['class'])); ?>">
    <span class="separator-line h-px flex-1 bg-border" aria-hidden="true"></span>
    <span class="separator-label text-hint text-muted"><?= e($props['label']); ?></span>
    <span class="separator-line h-px flex-1 bg-border" aria-hidden="true"></span>
  </div>
<?php endif; ?>
