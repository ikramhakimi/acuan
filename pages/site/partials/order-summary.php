<?php
/**
 * Products and total of an order, on the checkout pages.
 * Data: $order_lines (from cart_lines()) and $order_total.
 */
?>
<div class="order-summary grid gap-group">
  <ul class="order-lines grid gap-item" role="list">
    <?php foreach ($order_lines as ['product' => $line_product, 'quantity' => $line_quantity, 'amount' => $line_amount]): ?>
      <li class="order-line flex items-center gap-item">
        <div class="w-16 shrink-0">
          <?php component('image', ['src' => asset(product_photo($line_product['id'])), 'ratio' => 'square']); ?>
        </div>
        <div class="grid min-w-0 flex-1">
          <p class="font-medium text-strong"><?= e($line_product['name']); ?></p>
          <p>Quantity <?= e($line_quantity); ?></p>
        </div>
        <p class="font-medium text-strong tabular-nums"><?= e(site_price($line_amount)); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
  <dl class="order-totals grid gap-related">
    <div class="flex justify-between gap-item">
      <dt>Subtotal</dt>
      <dd class="tabular-nums"><?= e(site_price($order_total)); ?></dd>
    </div>
    <div class="flex justify-between gap-item">
      <dt>Delivery, 1–2 working days</dt>
      <dd>Free</dd>
    </div>
    <div class="flex justify-between gap-item text-lg font-semibold text-strong">
      <dt>Total</dt>
      <dd class="tabular-nums"><?= e(site_price($order_total)); ?></dd>
    </div>
  </dl>
</div>
