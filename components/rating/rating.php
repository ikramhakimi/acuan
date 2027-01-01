<?php
/**
 * Component: rating
 * Purpose:   Shows a score in stars, or lets someone give one. With a name it is a field.
 * Structure: Score: stars (a full row over an empty one, cut at the score), value and count.
 *            Field: fieldset > one label with a hidden radio per star. Colors and the hover preview are in rating.css.
 * Data:      See rating.docs.php.
 */
$props = array_merge([
  'value'        => 0,
  'max'          => 5,
  'count'        => '',
  'size'         => 'md',
  'value_hidden' => false,
  'legend'       => '',
  'name'         => '',
  'id'           => '',
  'hint'         => '',
  'error'        => '',
  'required'     => false,
  'disabled'     => false,
  'class'        => '',
  'attributes'   => [],
], $props);

$max = max(1, (int) $props['max']);

if ($props['name'] !== '') {
  include __DIR__ . '/field.php';
  return;
}

$sizes = [
  'md' => 'md',
  'sm' => 'sm',
  'lg' => 'lg',
];

// Cut at the nearest half star. The exact score is in the text.
$value   = min($max, max(0, (float) $props['value']));
$percent = round($value * 2) / 2 / $max * 100;
$text    = number_format($value, 1);
$star    = component_html('icon', [
  'name'  => 'star',
  'size'  => variant($sizes, $props['size']),
  'class' => 'fill-current',
]);
?>
<div class="<?= e(class_names('rating inline-flex flex-wrap items-center gap-x-related gap-y-tight text-base', $props['class'])); ?>">
  <span class="rating-stars relative inline-flex shrink-0 forced-color-adjust-none" role="img" aria-label="<?= e($text . ' out of ' . $max . ' stars'); ?>">
    <span class="rating-empty flex text-track"><?= str_repeat($star, $max); ?></span>
    <span
      class="rating-full absolute inset-0 flex text-warning-bright"
      style="clip-path: inset(0 <?= e(100 - $percent); ?>% 0 0)"
    ><?= str_repeat($star, $max); ?></span>
  </span>
  <?php if (!$props['value_hidden']): ?>
    <span class="rating-value font-medium text-strong tabular-nums" aria-hidden="true"><?= e($text); ?></span>
  <?php endif; ?>
  <?php if ((string) $props['count'] !== ''): ?>
    <span class="rating-count text-muted"><?= e($props['count']); ?></span>
  <?php endif; ?>
</div>
