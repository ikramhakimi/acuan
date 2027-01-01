<?php
// The stats cards with more room: what the number is compared with, two facts, and a bar for each month of the year.
// The last bar is this month, so it is the number above. Bars start at 0.
// Each number has its own chart color: full for this month, soft for the others.
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$stats  = [
  [
    'color'  => 'bg-chart-1',
    'soft'   => 'bg-chart-1-soft',
    'stat'   => ['label' => 'Sales', 'value' => '$48,290', 'change' => '+12.4%', 'variant' => 'success', 'hint' => '$42,960 in November'],
    'facts'  => ['Average order' => '$37.60', 'Best day' => '19 Dec'],
    'values' => [30100, 34400, 39200, 36600, 42300, 45800, 41100, 47750, 53900, 50200, 42960, 48290],
    'trend'  => 'Sales by month, from $30,100 in January to $48,290 in December. The highest was $53,900 in September.',
  ],
  [
    'color'  => 'bg-chart-2',
    'soft'   => 'bg-chart-2-soft',
    'stat'   => ['label' => 'Orders', 'value' => '1,284', 'change' => '+3.1%', 'variant' => 'success', 'hint' => '1,245 in November'],
    'facts'  => ['Per day' => '41', 'First orders' => '214'],
    'values' => [842, 910, 1016, 988, 1104, 1172, 1090, 1215, 1362, 1298, 1245, 1284],
    'trend'  => 'Orders by month, from 842 in January to 1,284 in December. The highest was 1,362 in September.',
  ],
  [
    'color'  => 'bg-chart-3',
    'soft'   => 'bg-chart-3-soft',
    'stat'   => ['label' => 'Returns', 'value' => '1.8%', 'change' => '+0.4%', 'variant' => 'danger', 'hint' => '1.4% in November'],
    'facts'  => ['Orders returned' => '23', 'Main reason' => 'Damaged'],
    'values' => [2.6, 2.4, 2.5, 2.1, 2.2, 1.9, 2.0, 1.7, 1.6, 1.5, 1.4, 1.8],
    'trend'  => 'Returns by month, from 2.6% in January to 1.8% in December. The lowest was 1.4% in November.',
  ],
];
?>
<h2 class="sr-only">December in detail</h2>
<div class="grid gap-item sm:grid-cols-3">
  <?php foreach ($stats as $item): ?>
    <?php $peak = max($item['values']); ?>
    <?php ob_start(); ?>
    <div class="grid gap-container-md">
      <?php component('stat', $item['stat'] + ['size' => 'lg']); ?>
      <dl class="divide-y divide-border border-y border-border">
        <?php foreach ($item['facts'] as $label => $value): ?>
          <div class="flex justify-between gap-related py-row-y-sm">
            <dt><?= e($label); ?></dt>
            <dd class="font-medium text-strong tabular-nums"><?= e($value); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <div class="grid gap-related">
        <div class="flex h-24 items-end gap-tight forced-color-adjust-none" role="img" aria-label="<?= e($item['trend']); ?>">
          <?php foreach ($item['values'] as $index => $value): ?>
            <span
              class="<?= e(class_names('min-w-0 flex-1 rounded-t-item', $index === count($months) - 1 ? $item['color'] : $item['soft'])); ?>"
              style="height: <?= e(round($value / $peak * 100, 1)); ?>%"
            ></span>
          <?php endforeach; ?>
        </div>
        <div class="flex justify-between text-hint text-muted" aria-hidden="true">
          <span><?= e($months[0]); ?></span>
          <span><?= e($months[count($months) - 1]); ?></span>
        </div>
      </div>
    </div>
    <?= $pattern_card(['content' => ob_get_clean()]); ?>
  <?php endforeach; ?>
</div>
