<?php $numbers = ['Away' => '1.2 km', 'Closes' => '7 pm', 'Parking' => '12 bays']; ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="flex items-center gap-item">
    <span class="grid size-16 shrink-0 place-items-center rounded-container-lg bg-ink text-on-ink">
      <?php component('icon', ['name' => 'store', 'size' => 'lg']); ?>
    </span>
    <div class="grid min-w-0 gap-tight">
      <h2 class="text-card-title text-strong">Riverside Showroom</h2>
      <p class="flex items-center gap-tight text-hint text-muted">
        <?php component('icon', ['name' => 'star', 'size' => 'sm', 'class' => 'fill-current text-warning-bright']); ?>
        4.8 from 312 visitors
      </p>
    </div>
  </div>
  <p class="leading-content">Sit on the stools, switch on the lamps and take the bowls home the same day.</p>
  <div class="grid grid-cols-2 gap-related">
    <?php component('button', ['label' => 'Get Directions', 'variant' => 'dark']); ?>
    <?php component('button', ['label' => 'Call', 'icon' => 'phone', 'variant' => 'secondary']); ?>
  </div>
  <dl class="grid grid-cols-3 divide-x divide-border text-center">
    <?php foreach ($numbers as $label => $value): ?>
      <div class="flex flex-col-reverse gap-tight"><dt class="text-hint text-muted"><?= e($label); ?></dt><dd class="font-medium text-strong"><?= e($value); ?></dd></div>
    <?php endforeach; ?>
  </dl>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
