<?php
/**
 * Line, area and bar charts: one column of values for each label, on a scale that starts at 0.
 * Data: $props, $series and $format_value from chart.php.
 */
$sizes = [
  'md' => 'h-48',
  'sm' => 'h-32',
  'lg' => 'h-64',
];

$is_bar     = $props['type'] === 'bar';
$is_stacked = $is_bar && $props['stacked'];
$labels     = array_values($props['labels']);
$count      = count($labels);
$highlight  = count($series) === 1 && $props['highlight'] !== null ? (int) $props['highlight'] : null;

// The highest line or stack decides the scale.
$columns = [];
foreach ($labels as $index => $label) {
  $columns[$index] = array_map(fn ($item) => max(0, $item['values'][$index] ?? 0), $series);
}
$totals = array_map(fn ($column) => $is_stacked ? array_sum($column) : max($column ?: [0]), $columns);
$peak   = max($totals ?: [0]);

// Three to five steps of 1, 2, 2.5 or 5 times a power of ten, so the scale has round numbers.
$rough     = ($peak > 0 ? $peak : 1) / 4;
$magnitude = 10 ** floor(log10($rough));
$step      = 10 * $magnitude;
foreach ([5, 2.5, 2, 1] as $multiple) {
  $step = $rough <= $multiple * $magnitude ? $multiple * $magnitude : $step;
}
$top   = $step * max(1, ceil(round($peak / $step, 6)));
$ticks = range(0, (int) round($top / $step));

// 60,000 => 60k. Short numbers keep their digits.
$format_tick = function (float $value) use ($props): string {
  $units = ['m' => 1000000, 'k' => 1000];
  foreach ($units as $unit => $size) {
    if ($value >= $size) {
      return $props['prefix'] . round($value / $size, 2) . $unit . $props['suffix'];
    }
  }

  return $props['prefix'] . round($value, 2) . $props['suffix'];
};

// Lines run from edge to edge. Bars sit in the middle of their own column.
$get_x = function (int $index) use ($is_bar, $count): float {
  if ($is_bar) {
    return ($index + 0.5) / max(1, $count) * 100;
  }

  return $count > 1 ? $index / ($count - 1) * 100 : 50;
};
$get_height = fn (float $value): float => round($value / $top * 100, 3);

$get_points = function (array $item) use ($labels, $get_x, $get_height): array {
  return array_map(
    fn ($index) => [round($get_x($index), 3), round(100 - $get_height(max(0, $item['values'][$index] ?? 0)), 3)],
    array_keys($labels)
  );
};

// At most six labels, so they never touch in a narrow card.
$label_step  = max(1, (int) ceil($count / 6));
$has_legend  = count($series) > 1 && !$props['legend_hidden'];
$key_shapes  = $is_bar ? 'size-2 rounded-full bg-current' : 'w-4 border-t-2 border-current';

$marks_classes = class_names(
  'chart-marks relative min-w-0 rounded-item outline-ring forced-color-adjust-none',
  'focus-visible:outline-2 focus-visible:outline-offset-4 touch-pan-y js-chart-plot'
);

$tooltip_classes = class_names(
  'chart-tooltip pointer-events-none absolute top-0 left-0 z-tooltip grid w-max gap-tight rounded-control bg-inverse',
  'px-row-x py-row-y-sm text-sm text-on-inverse-body shadow-popover forced-colors:border js-chart-tooltip'
);
?>
<figure class="<?= e(class_names('chart relative grid w-full min-w-0 gap-item text-sm js-chart', $props['class'])); ?>" data-type="<?= e($props['type']); ?>">
  <?php if ($has_legend): ?>
    <ul class="chart-legend flex flex-wrap gap-x-item gap-y-tight text-body" aria-hidden="true">
      <?php foreach ($series as $item): ?>
        <li class="chart-legend-item flex items-center gap-related">
          <span class="<?= e(class_names('chart-key shrink-0 forced-color-adjust-none', $key_shapes, $item['dashed'] && !$is_bar ? 'border-dashed' : '', $item['color_class'])); ?>"></span>
          <?= e($item['label']); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <div class="chart-plot grid grid-cols-[auto_minmax(0,1fr)] gap-x-inset gap-y-related pt-related">
    <div class="chart-scale flex flex-col-reverse justify-between text-right text-muted tabular-nums" aria-hidden="true">
      <?php foreach ($ticks as $tick): ?>
        <span class="chart-tick flex h-0 items-center justify-end"><?= e($format_tick($tick * $step)); ?></span>
      <?php endforeach; ?>
    </div>

    <div
      class="<?= e(class_names($marks_classes, variant($sizes, $props['size']))); ?>"
      role="img"
      aria-label="<?= e($props['label']); ?>"
      tabindex="0"
    >
      <div class="chart-grid absolute inset-0 flex flex-col-reverse justify-between">
        <?php foreach ($ticks as $tick): ?>
          <span class="<?= e($tick === 0 ? 'h-0 border-t border-field' : 'h-0 border-t border-border'); ?>"></span>
        <?php endforeach; ?>
      </div>

      <?php if ($is_bar): ?>
        <div class="chart-bars absolute inset-0 flex">
          <?php foreach ($columns as $index => $column): ?>
            <div class="chart-column group/column relative flex min-w-0 flex-1 justify-center js-chart-point">
              <span class="chart-cursor absolute inset-0 rounded-item bg-current text-strong opacity-0 group-data-active/column:opacity-5"></span>
              <div class="<?= e(class_names('chart-stack relative flex h-full w-4/5 gap-0.5', $is_stacked ? 'max-w-10 flex-col-reverse' : 'items-end justify-center')); ?>">
                <?php $last_part = max(array_keys(array_filter($column)) ?: [0]); ?>
                <?php foreach ($column as $series_index => $value): ?>
                  <?php if ($value > 0): ?>
                    <span
                      class="<?= e(class_names(
                        'chart-bar min-w-0 bg-current',
                        $is_stacked ? 'w-full' : 'max-w-10 flex-1',
                        !$is_stacked || $series_index === $last_part ? 'rounded-t-item' : '',
                        $highlight === null || $highlight === $index
                          ? $series[$series_index]['color_class']
                          : $series[$series_index]['soft_class']
                      )); ?>"
                      style="height: <?= e($get_height($value)); ?>%"
                    ></span>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <?php // A wash under the line. clip-path takes percentages, so it follows the line at any width. ?>
        <?php if ($props['type'] === 'area'): ?>
          <?php foreach ($series as $item): ?>
            <?php $outline = implode(', ', array_map(fn ($point) => $point[0] . '% ' . $point[1] . '%', $get_points($item))); ?>
            <div
              class="<?= e('chart-area absolute inset-0 bg-linear-to-b from-current/25 to-current/5 ' . $item['color_class']); ?>"
              style="clip-path: polygon(0% 100%, <?= e($outline); ?>, 100% 100%)"
            ></div>
          <?php endforeach; ?>
        <?php endif; ?>
        <svg class="chart-lines absolute inset-0 size-full overflow-visible" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
          <?php foreach (array_reverse($series) as $item): ?>
            <polyline
              class="<?= e('chart-line ' . $item['color_class']); ?>"
              points="<?= e(implode(' ', array_map(fn ($point) => implode(',', $point), $get_points($item)))); ?>"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              vector-effect="non-scaling-stroke"
              <?= attributes(['stroke-dasharray' => $item['dashed'] ? '4 5' : '']); ?>
            />
          <?php endforeach; ?>
        </svg>
        <?php foreach ($labels as $index => $label): ?>
          <div
            class="chart-point absolute inset-y-0 w-0 opacity-0 data-active:opacity-100 js-chart-point"
            style="left: <?= e(round($get_x($index), 3)); ?>%"
          >
            <span class="chart-cursor absolute inset-y-0 border-l border-control"></span>
            <?php foreach ($series as $series_index => $item): ?>
              <span
                class="<?= e('chart-dot absolute size-2.5 -translate-x-1/2 translate-y-1/2 rounded-full bg-current ring-2 ring-surface ' . $item['color_class']); ?>"
                style="bottom: <?= e($get_height($columns[$index][$series_index])); ?>%"
              ></span>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php // chart.js fills the title and the values, and moves it. ?>
      <div class="<?= e($tooltip_classes); ?>" aria-hidden="true" hidden>
        <span class="chart-tooltip-title js-chart-title"></span>
        <?php foreach ($series as $item): ?>
          <span class="chart-tooltip-row flex items-center gap-related">
            <?php if (count($series) > 1): ?>
              <span class="<?= e('chart-key w-2.5 shrink-0 border-t-2 border-current brightness-150 ' . $item['color_class']); ?>"></span>
            <?php endif; ?>
            <span class="font-medium text-on-inverse tabular-nums js-chart-value"></span>
            <?= e($item['label']); ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="chart-labels relative col-start-2 h-4 text-muted" aria-hidden="true">
      <?php foreach ($labels as $index => $label): ?>
        <?php if ($index % $label_step === 0): ?>
          <?php // The first and last label of a line stay inside the plot. ?>
          <span
            class="<?= e(class_names(
              'chart-label absolute whitespace-nowrap',
              $is_bar || ($index > 0 && $index < $count - 1) ? '-translate-x-1/2' : ($index > 0 ? '-translate-x-full' : '')
            )); ?>"
            style="left: <?= e(round($get_x($index), 3)); ?>%"
          ><?= e($label); ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <table class="chart-data sr-only js-chart-data">
    <caption><?= e($props['label']); ?></caption>
    <thead>
      <tr>
        <td></td>
        <?php foreach ($series as $item): ?>
          <th scope="col"><?= e($item['label']); ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($labels as $index => $label): ?>
        <tr>
          <th scope="row"><?= e($label); ?></th>
          <?php foreach ($columns[$index] as $value): ?>
            <td><?= e($format_value($value)); ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</figure>
