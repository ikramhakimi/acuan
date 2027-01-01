<?php
$facts = [
  ['icon' => 'bed-double', 'text' => '2 bedrooms'],
  ['icon' => 'bath', 'text' => '1 bathroom'],
  ['icon' => 'maximize', 'text' => '78 m²'],
];
?>
<div class="grid overflow-hidden rounded-container border border-border bg-surface sm:grid-cols-2">
  <div class="grid content-center gap-group p-container-md max-sm:order-last">
    <div class="grid justify-items-start gap-related">
      <?php component('badge', ['label' => 'Available now', 'variant' => 'success', 'dot' => true]); ?>
      <h2 class="text-content-title text-pretty text-strong">Garden Row 14</h2>
      <p class="flex items-center gap-tight">
        <?php component('icon', ['name' => 'map-pin', 'size' => 'sm']); ?> Northside, 6 minutes from the station
      </p>
    </div>
    <ul class="flex flex-wrap gap-x-item gap-y-related" role="list">
      <?php foreach ($facts as $fact): ?>
        <li class="flex items-center gap-tight"><?php component('icon', ['name' => $fact['icon'], 'size' => 'sm']); ?> <?= e($fact['text']); ?></li>
      <?php endforeach; ?>
    </ul>
    <?php component('calendar', [
      'label'         => 'Viewing date',
      'name'          => 'pattern_viewing',
      'variant'       => 'picker',
      'value'         => date('Y-m-d', strtotime('+5 weekdays')),
      'min'           => date('Y-m-d'),
      'disabled_days' => [0],
    ]); ?>
    <div class="flex items-center justify-between gap-item">
      <p><span class="text-section-title text-strong">$1,450</span> a month</p>
      <?php component('button', ['label' => 'Book a Viewing']); ?>
    </div>
  </div>
  <div class="grid p-related max-sm:pb-0 sm:pl-0">
    <div class="relative min-h-64 overflow-hidden rounded-container bg-media">
      <img class="absolute inset-0 size-full object-cover" src="<?= e(asset('samples/homeware/furnished-room.webp')); ?>" alt="Bright living room with a sofa, a side table and a lamp" loading="lazy">
    </div>
  </div>
</div>
