<?php
$measures = [
  ['label' => 'Conversion', 'value' => '3.2%', 'change' => '+0.4%', 'variant' => 'success', 'trend' => [22, 25, 24, 27, 26, 29, 28, 32, 31, 35, 34, 38]],
  ['label' => 'Average order', 'value' => '$37.60', 'change' => '−4.8%', 'variant' => 'danger', 'trend' => [44, 42, 45, 40, 41, 38, 39, 35, 36, 33, 32, 31]],
  ['label' => 'Repeat customers', 'value' => '41%', 'change' => '+2.3%', 'variant' => 'success', 'trend' => [30, 28, 32, 29, 33, 32, 36, 33, 37, 36, 40, 41]],
];
$mood       = 72;
$tick_count = 36;
?>
<?php ob_start(); ?>
<div class="divide-y divide-border">
  <?php foreach ($measures as $measure): ?>
    <?php component('stat', $measure + [
      'size'         => 'sm',
      'change_label' => 'compared with last month',
      'class'        => 'py-row-y-md first:pt-0 last:pb-0',
    ]); ?>
  <?php endforeach; ?>
</div>
<?php $numbers_html = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-inset">
  <div class="relative flex h-6 items-center justify-between" aria-hidden="true">
    <?php for ($tick = 0; $tick < $tick_count; $tick++): ?>
      <span class="h-3 w-0.5 rounded-full bg-field"></span>
    <?php endfor; ?>
    <span class="absolute inset-y-0 w-0.5 -translate-x-1/2 rounded-full bg-primary ring-2 ring-surface" style="left: <?= e($mood); ?>%"></span>
  </div>
  <div class="flex justify-between gap-item text-hint text-muted" aria-hidden="true"><span>Unhappy</span><span>Happy</span></div>
</div>
<?= $pattern_frame([
  'title'  => 'Shop overview',
  'panels' => [
    ['content' => $numbers_html],
    ['title' => 'Customer mood', 'description' => 'Happy, ' . $mood . ' of 100', 'content' => ob_get_clean()],
  ],
]); ?>
