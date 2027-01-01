<?php // The line through the steps ties them together, so the timeline needs no edge around it. ?>
<?php ob_start(); ?>
<div class="grid gap-tight">
  <h2 class="text-content-title text-strong">Out for delivery</h2>
  <p class="leading-content">Order HM-2048, one table lamp</p>
</div>
<?php component('stepper', [
  'label'   => 'Delivery',
  'variant' => 'vertical',
  'current' => 3,
  'steps'   => [
    ['label' => 'Ordered', 'description' => '28 Dec, 09:24'],
    ['label' => 'Shipped', 'description' => '30 Dec, 14:02'],
    ['label' => 'Out for delivery', 'description' => 'Today, 07:48', 'icon' => 'truck'],
    ['label' => 'Delivered', 'description' => 'Expected by 18:00'],
  ],
]); ?>
<?= $pattern_open(ob_get_clean(), 'grid gap-group px-container-md py-container-md'); ?>
