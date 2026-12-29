<?php
/**
 * Orders of the client, newest first. One card per order, with every product in it, the total, delivery and tracking.
 * A client without orders sees the demo orders, with the empty message below them.
 */
require_once __DIR__ . '/partials/account-page.php';

account_or_login();
$head_noindex  = true;
$page_title    = 'Your Orders | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$order_states = [
  'ordered'   => ['label' => 'Order placed', 'variant' => 'info'],
  'shipped'   => ['label' => 'On its way', 'variant' => 'info'],
  'delivered' => ['label' => 'Delivered', 'variant' => 'success'],
];

$render_order = function (array $order): void {
  $facts = array_values(array_filter([
    ['label' => 'Delivery', 'value' => $order['arrival']],
    ['label' => 'Tracking', 'value' => $order['tracking']],
    ['label' => 'Deliver to', 'value' => order_address($order['details'])],
    ['label' => 'Total', 'value' => site_price($order['total'])],
  ], fn (array $item): bool => $item['value'] !== ''));
  ?>
  <ul class="<?= e(ACCOUNT_TILE . ' ' . ACCOUNT_ROWS); ?>" role="list" aria-label="Products in this order">
    <?php foreach ($order['lines'] as $line): ?>
      <?php
      account_product_row(
        $line['product'],
        'Quantity ' . $line['quantity'] . ($line['product']['prescription'] ? ', prescription' : ''),
        '<p class="font-medium text-strong tabular-nums">' . e(site_price($line['amount'])) . '</p>'
      );
      ?>
    <?php endforeach; ?>
  </ul>
  <?php account_facts($facts); ?>
  <?php if ($order['state'] === 'delivered'): ?>
    <div class="<?= e(ACCOUNT_TILE); ?>">
      <div class="py-row-y-md">
        <?php account_cart_form(['action' => 'reorder', 'id' => $order['number']], [
          'label'      => 'Buy Again',
          'variant'    => 'secondary',
          'attributes' => ['aria-label' => 'Buy Again: everything in order ' . $order['number']],
        ]); ?>
      </div>
    </div>
  <?php endif; ?>
  <?php
};

ob_start();
foreach (account_orders(true) as $order) {
  page_section_card(
    'order-' . strtolower($order['number']),
    'Order ' . $order['number'],
    $order['date'] . ', ' . order_count_label($order),
    fn () => $render_order($order),
    '',
    component_html('status', $order_states[$order['state']])
  );
}
if (account_orders() === []) {
  page_section_card('orders-empty', 'No Orders Yet', 'Your orders and their delivery show here.', function (): void {
    account_empty('Shampoo, scalp care and sets arrive in 1–2 working days.', ['label' => 'Browse Products', 'href' => url('shop')]);
  });
}

account_page([
  'current' => 'account/orders',
  'title'   => 'Your Orders',
  'text'    => 'Follow your deliveries, and buy the same products again.',
  'content' => ob_get_clean(),
]);
