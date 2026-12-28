<?php
/**
 * Price of a product with its regular price and saving.
 * Data: $product (record from data/products.php) and $shop (data/shop.php).
 */
$saving = ($product['regular_price'] ?? 0) - $product['price'];
?>
<div class="product-price grid gap-tight tracking-tight">
  <p class="flex flex-wrap items-baseline gap-x-inset gap-y-tight">
    <span class="text-3xl font-bold text-strong tabular-nums"><?= e(site_price($product['price'])); ?></span>
    <?php if ($saving > 0): ?>
      <s class="tabular-nums"><span class="sr-only">Regular price </span><?= e(site_price($product['regular_price'])); ?></s>
      <span class="font-medium text-success tabular-nums">Save <?= e(site_price($saving)); ?></span>
    <?php endif; ?>
  </p>
  <?php if ($shop['installments'] > 0): ?>
    <p class="flex flex-wrap items-center gap-x-tight">
      or <?= e($shop['installments']); ?> payments of
      <span class="font-medium text-strong tabular-nums"><?= e(site_price($product['price'] / $shop['installments'])); ?></span>
      with <?php include __DIR__ . '/atome-logo.php'; ?><span class="sr-only">Atome</span>
    </p>
  <?php endif; ?>
</div>
