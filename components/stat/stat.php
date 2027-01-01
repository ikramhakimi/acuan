<?php
/**
 * Component: stat
 * Purpose:   One important number with its name, how it changed and an optional trend.
 * Structure: <dl> > label, value with the change, hint. The icon and the sparkline sit at the end.
 * Data:      See stat.docs.php. It has no surface of its own: put it in a card, or in a row with others.
 */
$props = array_merge([
  'label'        => '',
  'value'        => '',
  'change'       => '',
  'change_label' => '',
  'variant'      => 'neutral',
  'hint'         => '',
  'icon'         => '',
  'trend'        => [],
  'trend_color'  => 1,
  'size'         => 'md',
  'class'        => '',
], $props);

$sizes = [
  'md' => 'text-2xl font-semibold',
  'sm' => 'text-lg font-semibold',
  'lg' => 'text-page-title',
];

$has_trend = $props['trend'] !== [];
?>
<div class="<?= e(class_names('stat flex w-full min-w-0 items-start justify-between gap-item text-base', $props['class'])); ?>">
  <dl class="stat-text grid min-w-0 gap-tight">
    <dt class="stat-label text-body"><?= e($props['label']); ?></dt>
    <dd class="stat-number flex flex-wrap items-center gap-x-related gap-y-tight">
      <span class="<?= e(class_names('stat-value text-strong', variant($sizes, $props['size']))); ?>"><?= e($props['value']); ?></span>
      <?php if ($props['change'] !== ''): ?>
        <?php component('badge', ['label' => $props['change'], 'variant' => $props['variant'], 'class' => 'tabular-nums']); ?>
      <?php endif; ?>
      <?php if ($props['change_label'] !== ''): ?>
        <span class="sr-only"><?= e($props['change_label']); ?></span>
      <?php endif; ?>
    </dd>
    <?php if ($props['hint'] !== ''): ?>
      <dd class="stat-hint text-hint text-muted"><?= e($props['hint']); ?></dd>
    <?php endif; ?>
  </dl>
  <?php if ($has_trend): ?>
    <?php component('chart', [
      'type'   => 'sparkline',
      'series' => [['values' => $props['trend'], 'color' => $props['trend_color']]],
      'class'  => 'self-center',
    ]); ?>
  <?php elseif ($props['icon'] !== ''): ?>
    <?php component('icon', ['name' => $props['icon'], 'class' => 'text-muted']); ?>
  <?php endif; ?>
</div>
