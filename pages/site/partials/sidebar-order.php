<?php
/**
 * Side panel: products, saving and total of an order, with the button to the next step. On the cart, checkout, payment
 * and confirmation pages. The subtotal is at regular prices, so subtotal minus saving gives the total.
 * Data: $order_lines (from cart_lines()). Optional: $order_action (props of the button; without it the panel is a record
 *       of the order), $order_edit (true adds a link to the cart) and $order_installments (false hides the Atome line).
 */
require_once __DIR__ . '/../data/data.php';

$order_shop    = require __DIR__ . '/../data/shop.php';
$order_total   = array_sum(array_column($order_lines, 'amount'));
$order_saving  = array_sum(array_map(
  fn (array $line): float => product_saving($line['product']) * $line['quantity'],
  $order_lines
));
$order_trust   = array_filter(
  $order_shop['assurances'],
  fn (array $item): bool => in_array($item['icon'], ['lock', 'package', 'refresh-cw'], true)
);
?>
<div class="flex items-baseline justify-between gap-item">
  <h2 class="text-2xl font-display font-semibold text-strong">Order Summary</h2>
  <?php if ($order_edit ?? false): ?>
    <?php component('link', [
      'label' => 'Edit cart',
      'href'  => preview_order_url('cart'),
      'class' => 'font-medium text-strong',
    ]); ?>
  <?php endif; ?>
</div>
<ul class="order-products grid gap-related" role="list">
  <?php foreach ($order_lines as $line): ?>
    <li class="flex items-baseline justify-between gap-item">
      <span class="min-w-0"><?= e($line['product']['name']); ?>&nbsp;×&nbsp;<?= e($line['quantity']); ?></span>
      <span class="shrink-0 text-strong tabular-nums">
        <?= e(site_price($line['amount'] + product_saving($line['product']) * $line['quantity'])); ?>
      </span>
    </li>
  <?php endforeach; ?>
</ul>
<dl class="order-totals grid gap-related border-t border-border pt-group">
  <div class="flex justify-between gap-item">
    <dt>Subtotal</dt>
    <dd class="tabular-nums"><?= e(site_price($order_total + $order_saving)); ?></dd>
  </div>
  <?php if ($order_saving > 0): ?>
    <div class="flex justify-between gap-item font-medium text-success">
      <dt>You save</dt>
      <dd class="tabular-nums">−<?= e(site_price($order_saving)); ?></dd>
    </div>
  <?php endif; ?>
  <div class="flex justify-between gap-item">
    <dt>Delivery, 1–2 working days</dt>
    <dd>Free</dd>
  </div>
  <div class="flex justify-between gap-item pt-related text-xl font-semibold text-strong">
    <dt>Total</dt>
    <dd class="tabular-nums"><?= e(site_price($order_total)); ?></dd>
  </div>
</dl>
<?php if ($order_shop['installments'] > 0 && ($order_installments ?? true)): ?>
  <p class="order-installments flex flex-wrap items-center justify-between gap-x-related gap-y-tight rounded-container bg-surface px-inset py-row-y-md">
    <span>
      or <?= e($order_shop['installments']); ?> payments of
      <span class="font-medium whitespace-nowrap text-strong tabular-nums"><?= e(site_price($order_total / $order_shop['installments'])); ?></span>
    </span>
    <span class="sr-only">with</span>
    <?php include __DIR__ . '/atome-logo.php'; ?><span class="sr-only">Atome</span>
  </p>
<?php endif; ?>
<?php if (isset($order_action)): ?>
  <?php component('button', ['size' => 'lg', 'class' => class_names('w-full', $order_action['class'] ?? '')] + $order_action); ?>
  <ul class="order-assurances grid gap-related" role="list" aria-label="Buying from us">
    <?php foreach ($order_trust as $item): ?>
      <li class="flex items-center gap-related">
        <?php component('icon', ['name' => $item['icon'], 'size' => 'sm']); ?>
        <?= e($item['title']); ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
