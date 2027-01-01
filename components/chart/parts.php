<?php
/**
 * Donut and meter: the parts of one whole. The legend prints every value, so neither needs a tooltip or a table.
 * Data: $props, $series and $format_value from chart.php. Each part has a `value`.
 */
$is_donut = $props['type'] === 'donut';
$parts    = array_map(fn ($item) => ['value' => max(0, (float) $item['value'])] + $item, $series);
$total    = array_sum(array_column($parts, 'value'));

$donut_sizes = [
  'md' => 'size-40',
  'sm' => 'size-28',
  'lg' => 'size-52',
];

$meter_sizes = [
  'md' => 'h-2',
  'sm' => 'h-1',
  'lg' => 'h-3',
];

// The ring has a length of 100, so a share is a length. Each part gives up a little for the gap after it.
$gap    = count(array_filter(array_column($parts, 'value'))) > 1 ? 1.2 : 0;
$offset = 0;

$legend_classes = class_names(
  'chart-legend grid min-w-0 gap-related text-body',
  $is_donut ? 'flex-1 basis-40' : 'grid-cols-2 gap-x-item'
);
?>
<figure class="<?= e(class_names('chart relative w-full min-w-0 gap-item text-sm', $is_donut ? 'flex flex-wrap items-center justify-center' : 'grid', $props['class'])); ?>" data-type="<?= e($props['type']); ?>">
  <?php if ($is_donut): ?>
    <div class="<?= e(class_names('chart-ring relative shrink-0', variant($donut_sizes, $props['size']))); ?>">
      <svg class="size-full -rotate-90 forced-color-adjust-none" viewBox="0 0 100 100" aria-hidden="true">
        <?php foreach ($parts as $part): ?>
          <?php $share = $total > 0 ? $part['value'] / $total * 100 : 0; ?>
          <?php if ($share > 0): ?>
            <circle
              class="<?= e('chart-part ' . $part['color_class']); ?>"
              cx="50"
              cy="50"
              r="43"
              pathLength="100"
              fill="none"
              stroke="currentColor"
              stroke-width="13"
              stroke-dasharray="<?= e(round(max(0.5, $share - $gap), 3)); ?> 100"
              stroke-dashoffset="<?= e(round(-$offset, 3)); ?>"
            />
          <?php endif; ?>
          <?php $offset += $share; ?>
        <?php endforeach; ?>
      </svg>
      <?php if ($props['value'] !== ''): ?>
        <div class="chart-center absolute inset-0 grid content-center justify-items-center text-center">
          <span class="chart-value text-section-title text-strong"><?= e($props['value']); ?></span>
          <span class="chart-caption text-muted"><?= e($props['caption']); ?></span>
        </div>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="<?= e(class_names('chart-bar flex gap-0.5 overflow-hidden rounded-full forced-color-adjust-none', variant($meter_sizes, $props['size']))); ?>" aria-hidden="true">
      <?php foreach ($parts as $part): ?>
        <?php if ($part['value'] > 0): ?>
          <span
            class="<?= e('chart-part min-w-1 basis-0 bg-current ' . $part['color_class']); ?>"
            style="flex-grow: <?= e($part['value']); ?>"
          ></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <ul class="<?= e($legend_classes); ?>" role="list" aria-label="<?= e($props['label']); ?>">
    <?php foreach ($parts as $part): ?>
      <li class="chart-legend-item flex min-w-0 items-baseline gap-related">
        <span class="<?= e('chart-key size-2 shrink-0 rounded-full bg-current forced-color-adjust-none ' . $part['color_class']); ?>" aria-hidden="true"></span>
        <span class="chart-legend-label min-w-0 wrap-break-word"><?= e($part['label']); ?></span>
        <span class="<?= e(class_names('chart-legend-value shrink-0 font-medium text-strong tabular-nums', $is_donut ? 'ml-auto' : '')); ?>"><?= e($format_value($part['value'])); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</figure>
