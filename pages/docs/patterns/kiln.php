<?php
$details = ['Now' => '780 °C', 'Pieces' => '48', 'Glaze' => 'Ash white'];
$heated  = 62;
?>
<?php // An instrument on a wall: two large numbers and the line between them, with nothing around it. ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="flex items-center justify-between gap-item">
    <h2 class="text-content-title text-strong">Kiln 2</h2>
    <?php component('badge', ['label' => 'Firing', 'variant' => 'warning', 'dot' => true]); ?>
  </div>
  <div class="flex justify-between gap-item">
    <div class="grid gap-tight"><span class="text-5xl font-semibold tracking-tight text-strong">24°</span><span class="text-hint text-muted">Start</span></div>
    <div class="grid gap-tight text-right"><span class="text-5xl font-semibold tracking-tight text-strong">1,240°</span><span class="text-hint text-muted">Peak</span></div>
  </div>
  <div class="relative h-5" role="img" aria-label="<?= e($heated); ?>% of the way to the peak">
    <span class="absolute top-1/2 h-0.5 w-full -translate-y-1/2 rounded-full bg-track"></span>
    <span class="absolute top-1/2 h-0.5 -translate-y-1/2 rounded-full bg-primary" style="width: <?= e($heated); ?>%"></span>
    <span class="absolute -translate-x-1/2 bg-muted px-tight text-primary" style="left: <?= e($heated); ?>%">
      <?php component('icon', ['name' => 'flame']); ?>
    </span>
  </div>
  <div class="flex justify-between gap-item text-hint"><span>Lit at 07:10</span><span>Peak at 15:40</span></div>
  <dl class="grid grid-cols-3 gap-item border-t border-border pt-item">
    <?php foreach ($details as $label => $value): ?>
      <div class="grid gap-tight"><dt class="text-hint text-muted"><?= e($label); ?></dt><dd class="font-medium text-strong"><?= e($value); ?></dd></div>
    <?php endforeach; ?>
  </dl>
</div>
<?= $pattern_open(ob_get_clean(), 'px-container-md py-container-md'); ?>
