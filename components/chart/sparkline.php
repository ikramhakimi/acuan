<?php
/**
 * Sparkline: the shape of one trend, without a scale or values. Its range is its own lowest to highest value.
 * Data: $props and $series from chart.php. Only the first series is drawn.
 */
$item   = $series[0] ?? ['values' => [], 'color_class' => $colors['1']];
$values = $item['values'];
$low    = min($values ?: [0]);
$range  = max($values ?: [0]) - $low;
$last   = max(1, count($values) - 1);
$points = [];

// Kept 4 units from the top and bottom, so the line is never cut. A flat trend runs through the middle.
foreach ($values as $index => $value) {
  $points[] = round($index / $last * 100, 2) . ',' . round($range > 0 ? 96 - ($value - $low) / $range * 92 : 50, 2);
}
?>
<svg
  class="<?= e(class_names('chart h-8 w-20 shrink-0 overflow-visible', $item['color_class'], $props['class'])); ?>"
  data-type="sparkline"
  viewBox="0 0 100 100"
  preserveAspectRatio="none"
  <?= attributes($props['label'] !== '' ? ['role' => 'img', 'aria-label' => $props['label']] : ['aria-hidden' => 'true']); ?>
>
  <polyline
    class="chart-line"
    points="<?= e(implode(' ', $points)); ?>"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="round"
    stroke-linejoin="round"
    vector-effect="non-scaling-stroke"
  />
</svg>
