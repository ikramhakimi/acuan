<?php
/**
 * Component: price
 * Purpose:   Shows what something costs, with the price before a sale, the saving and a note when there are any.
 * Structure: Wrapper > line (current price, old price, saving), note. Aligned to the end, the old price goes below.
 * Data:      See price.docs.php. Every part is finished text with its currency: nothing is calculated here.
 */
$props = array_merge([
  'current'   => '',
  'old'       => '',
  'old_label' => 'Original price',
  'saving'    => '',
  'note'      => '',
  'size'      => 'md',
  'align'     => 'start',
  'tone'      => 'strong',
  'class'     => '',
], $props);

$sizes = [
  'md' => 'text-base font-medium',
  'lg' => 'text-section-title',
  'xl' => 'text-page-title',
];

// The old price is always quieter than the current price: one size down at md, more at lg and xl.
$old_sizes = [
  'md' => 'text-sm',
  'lg' => 'text-base',
  'xl' => 'text-base',
];

$tones = [
  'strong' => 'text-strong',
  'body'   => 'text-body',
  'muted'  => 'text-muted',
];

$alignments = [
  'start' => 'flex-wrap items-baseline gap-x-related',
  'end'   => 'flex-col items-end text-right',
];

$current_classes = class_names(
  'price-current',
  variant($sizes, $props['size']),
  variant($tones, $props['tone'])
);
$old_classes = class_names('price-old font-normal text-muted', variant($old_sizes, $props['size']));
?>
<div class="<?= e(class_names('price grid gap-tight text-base text-body', $props['class'])); ?>">
  <p class="<?= e(class_names('price-line flex', variant($alignments, $props['align']))); ?>">
    <span class="<?= e($current_classes); ?>"><?= e($props['current']); ?></span>
    <?php if ($props['old'] !== ''): ?>
      <s class="<?= e($old_classes); ?>"><span class="price-old-label sr-only"><?= e($props['old_label']); ?> </span><?= e($props['old']); ?></s>
    <?php endif; ?>
    <?php if ($props['saving'] !== ''): ?>
      <span class="price-saving font-medium text-success"><?= e($props['saving']); ?></span>
    <?php endif; ?>
  </p>
  <?php if ($props['note'] !== ''): ?>
    <p class="<?= e(class_names('price-note text-hint text-muted', $props['align'] === 'end' ? 'text-right' : '')); ?>"><?= e($props['note']); ?></p>
  <?php endif; ?>
</div>
