<?php
$cart = [
  ['name' => 'Rounded Vase', 'detail' => 'Sand, 1 item', 'price' => '$38.00', 'src' => 'samples/homeware/rounded-vase.webp'],
  ['name' => 'Everyday Mug', 'detail' => 'White, 2 items', 'price' => '$36.00', 'src' => 'samples/homeware/straight-sided-mug.webp'],
  ['name' => 'Deep Bowl', 'detail' => 'Oat, 1 item', 'price' => '$28.00', 'src' => 'samples/homeware/deep-bowl.webp'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <ul class="grid gap-item" role="list">
    <?php foreach ($cart as $item): ?>
      <li class="flex items-center gap-inset">
        <img class="size-14 shrink-0 rounded-control bg-media object-cover overlay-border" src="<?= e(asset($item['src'])); ?>" alt="" loading="lazy">
        <div class="grid min-w-0 flex-1">
          <span class="font-medium text-strong"><?= e($item['name']); ?></span>
          <span class="text-hint text-muted"><?= e($item['detail']); ?></span>
        </div>
        <span class="shrink-0 text-strong tabular-nums"><?= e($item['price']); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="flex items-end gap-related">
    <?php component('input', ['label' => 'Promo code', 'name' => 'pattern_promo', 'class' => 'min-w-0 flex-1']); ?>
    <?php component('button', ['label' => 'Apply', 'variant' => 'secondary']); ?>
  </div>
  <dl class="grid gap-related border-t border-border pt-item">
    <div class="flex justify-between gap-item"><dt>Delivery</dt><dd class="text-strong">Free</dd></div>
    <div class="flex items-baseline justify-between gap-item text-strong"><dt class="font-medium">Total</dt><dd class="text-section-title tabular-nums">$102.00</dd></div>
  </dl>
  <?php component('button', ['label' => 'Check Out', 'size' => 'lg']); ?>
</div>
<?= $pattern_card(['title' => 'Your cart', 'content' => ob_get_clean()]); ?>
