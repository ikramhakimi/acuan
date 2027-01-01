<?php
/**
 * Block:     receipt
 * Purpose:   Shows what people paid for, how they paid, and where the order is.
 * Structure: slip: Section > paper (header, items, totals, details), then the actions.
 *            page: Section > header with the total and actions, progress of the order, then items and totals beside
 *            the details.
 *            split: Section > main (header, items, addresses), and a dark panel (totals, progress, actions).
 * Data:      $view, $order, $items and the amounts. The totals are worked out from the items. old_price is the price
 *            before a sale. current_step counts from 1. One more than the number of steps means delivered.
 * Layout:    The page needs the toast component once, to confirm a reorder.
 * Print:     The button opens the print window of the browser, which can also save a PDF. Actions and progress are not
 *            printed.
 */

// slip, page or split.
$view = $view ?? 'slip';

// Sample content. Replace it with the order, and work out the amounts on the server.
$links = ['track' => '#receipt', 'return' => '#receipt', 'help' => '#receipt'];
$order = [
  'store'           => 'Northside Home',
  'number'          => '1284',
  'receipt'         => 'RC-20931',
  'date'            => '18 December 2026, 14:20',
  'name'            => 'Mei Ling Tan',
  'first_name'      => 'Mei Ling',
  'email'           => 'meiling@example.com',
  'address'         => ['14 Garden Row', 'Northside 20450'],
  'billing_address' => ['8 Harbor Lane, Studio 2', 'Northside 20400'],
  'payment'         => 'Visa ending in 4242',
  'payment_icon'    => 'visa',
  'delivery'        => '22 to 24 December',
  'tracking'        => 'NS 4096 1284 77',
  'current_step'    => 3,
  'steps'           => [
    ['label' => 'Ordered', 'description' => '18 December'],
    ['label' => 'Packed', 'description' => '19 December'],
    ['label' => 'On its way', 'description' => 'Left on 20 December'],
    ['label' => 'Delivered', 'description' => 'By 24 December'],
  ],
];
$items = [
  ['name' => 'Dome Table Lamp', 'detail' => '32 cm', 'quantity' => 1, 'price' => 84, 'picture' => 'dome-table-lamp'],
  ['name' => 'Everyday Mug', 'detail' => 'White', 'quantity' => 2, 'price' => 18, 'picture' => 'straight-sided-mug'],
  [
    'name'      => 'Rounded Vase',
    'detail'    => 'Sand stoneware',
    'quantity'  => 1,
    'price'     => 30,
    'old_price' => 38,
    'picture'   => 'rounded-vase',
  ],
];
$discount_code = 'WELCOME10';
$discount_rate = 0.1;
$delivery_fee  = 6;
$tax_rate      = 0.06;

$money    = fn (float $amount): string => ($amount < 0 ? '−' : '') . '$' . number_format(abs($amount), 2);
$subtotal = array_sum(array_map(fn ($item) => $item['price'] * $item['quantity'], $items));
$discount = round($subtotal * $discount_rate, 2);
$tax      = round(($subtotal - $discount) * $tax_rate, 2);
$total    = $subtotal - $discount + $delivery_fee + $tax;

$amounts = [
  'Subtotal'                         => $money($subtotal),
  'Discount, code ' . $discount_code => $money(-$discount),
  'Delivery'                         => $delivery_fee > 0 ? $money($delivery_fee) : 'Free',
  'Tax (' . $tax_rate * 100 . '%)'   => $money($tax),
];

$is_page       = $view === 'page';
$is_split      = $view === 'split';
$item_count    = array_sum(array_column($items, 'quantity'));
$print_button  = [
  'label'      => 'Print or Save PDF',
  'icon'       => 'printer',
  'variant'    => 'secondary',
  'class'      => 'receipt-print',
  'attributes' => ['onclick' => 'window.print()'],
];
$track_button  = ['label' => 'Track Parcel', 'icon' => 'truck', 'href' => $links['track'], 'class' => 'receipt-track'];
$return_button = [
  'label'   => 'Return Items',
  'icon'    => 'undo-2',
  'variant' => 'secondary',
  'href'    => $links['return'],
  'class'   => 'receipt-return',
];
$reorder_button = [
  'label'      => 'Order Again',
  'icon'       => 'repeat',
  'variant'    => 'secondary',
  'class'      => 'receipt-reorder js-toast-open',
  'attributes' => [
    'data-toast' => json_encode([
      'message' => $item_count . ($item_count === 1 ? ' item' : ' items') . ' added to cart',
      'variant' => 'success',
    ]),
  ],
];
$help_link_html = component_html('link', [
  'label' => 'Get help with this order',
  'href'  => $links['help'],
  'class' => 'receipt-help-link text-strong',
]);
?>
<?php // Every view shows the same items and totals. ?>
<?php ob_start(); ?>
<ul class="<?= e(class_names('receipt-items grid', $view === 'slip' ? 'gap-inset' : 'gap-item')); ?>" role="list">
  <?php foreach ($items as $item): ?>
    <?php $old_price = $item['old_price'] ?? 0; ?>
    <li class="receipt-item">
      <?php component('item-product', [
        'name'   => $item['name'],
        'detail' => $item['detail'] . ', quantity ' . $item['quantity'],
        'image'  => asset('samples/homeware/' . $item['picture'] . '.webp'),
        'fit'    => 'contain',
        'size'   => $view === 'slip' ? 'sm' : 'md',
        'price'  => [
          'current' => $money($item['price'] * $item['quantity']),
          'old'     => $old_price > 0 ? $money($old_price * $item['quantity']) : '',
        ],
      ]); ?>
    </li>
  <?php endforeach; ?>
</ul>
<?php $items_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<dl class="receipt-totals grid gap-related">
  <?php foreach ($amounts as $label => $amount): ?>
    <div class="receipt-amount flex justify-between gap-item">
      <dt class="receipt-amount-label"><?= e($label); ?></dt>
      <dd class="receipt-amount-value shrink-0 text-strong"><?= e($amount); ?></dd>
    </div>
  <?php endforeach; ?>
  <div class="receipt-total mt-related flex items-baseline justify-between gap-item border-t border-border pt-item text-strong">
    <dt class="receipt-total-label font-medium">Total paid</dt>
    <dd class="receipt-total-value shrink-0 text-section-title"><?= e($money($total)); ?></dd>
  </div>
</dl>
<?php $totals_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="receipt-store flex items-center justify-between gap-item">
  <p class="receipt-store-name flex min-w-0 items-center gap-related font-medium text-strong">
    <?php component('icon', ['name' => 'store', 'size' => 'sm']); ?>
    <?= e($order['store']); ?>
  </p>
  <?php component('badge', ['label' => 'Paid', 'variant' => 'success', 'dot' => true, 'class' => 'receipt-status shrink-0']); ?>
</div>
<?php $store_html = ob_get_clean(); ?>

<?php // What people do once the order is paid. ?>
<?php ob_start(); ?>
<div class="receipt-after-actions flex flex-wrap gap-related">
  <?php component('button', $reorder_button); ?>
  <?php component('button', $return_button); ?>
</div>
<?php $after_html = ob_get_clean(); ?>

<?php // The text sets the baseline, so the logo does not move the row in the slip. ?>
<?php ob_start(); ?>
<span class="receipt-payment-method flex items-start gap-related">
  <?php component('icon-payment', ['name' => $order['payment_icon'], 'class' => 'receipt-payment-icon mt-px']); ?>
  <span class="receipt-payment-name min-w-0 self-baseline"><?= e($order['payment']); ?></span>
</span>
<?php $payment_html = ob_get_clean(); ?>

<?php $render_address = function (array $lines) use ($order): void { ?>
  <address class="receipt-address not-italic">
    <span class="receipt-address-name block font-medium text-strong"><?= e($order['name']); ?></span>
    <?php foreach ($lines as $line): ?>
      <span class="receipt-address-line block"><?= e($line); ?></span>
    <?php endforeach; ?>
  </address>
<?php }; ?>

<?php if ($is_page): ?>
  <section class="receipt mx-auto w-full max-w-page px-gutter py-section sm:py-page-y print:p-0" id="receipt" aria-labelledby="receipt-title">
    <div class="receipt-header grid items-end gap-group lg:flex lg:justify-between">
      <div class="receipt-heading grid max-w-reading justify-items-start gap-related">
        <?php component('badge', ['label' => 'Paid', 'variant' => 'success', 'dot' => true, 'class' => 'receipt-status']); ?>
        <h2 class="receipt-title text-public-title text-balance text-strong" id="receipt-title">
          Thank you, <?= e($order['first_name']); ?>. Your order is on its way.
        </h2>
        <p class="receipt-description text-lg text-body">
          Receipt <?= e($order['receipt']); ?> for order <?= e($order['number']); ?>, <?= e($order['date']); ?>.
          We sent a copy to <span class="receipt-email wrap-anywhere text-strong"><?= e($order['email']); ?></span>.
        </p>
      </div>
      <div class="receipt-side grid shrink-0 gap-item lg:justify-items-end lg:text-right">
        <div class="receipt-paid grid gap-tight">
          <p class="receipt-paid-label text-hint text-muted">Total paid</p>
          <p class="receipt-paid-value text-page-title text-strong"><?= e($money($total)); ?></p>
        </div>
        <div class="receipt-actions flex flex-wrap gap-related print:hidden">
          <?php component('button', $track_button); ?>
          <?php component('button', $print_button); ?>
        </div>
      </div>
    </div>

    <div class="receipt-progress mt-group rounded-container border border-border bg-surface p-container-lg sm:mt-section print:hidden">
      <?php component('stepper', [
        'label'   => 'Progress of the order',
        'current' => $order['current_step'],
        'steps'   => $order['steps'],
      ]); ?>
    </div>

    <div class="receipt-columns mt-item grid items-start gap-item lg:grid-cols-3">
      <section class="receipt-order rounded-container border border-border bg-surface p-container-lg lg:col-span-2" aria-labelledby="receipt-items-title">
        <h3 class="receipt-items-title text-card-title text-strong" id="receipt-items-title">Items</h3>
        <div class="receipt-items-body mt-item"><?= $items_html; ?></div>
        <div class="receipt-totals-body mt-container-lg border-t border-border pt-container-lg"><?= $totals_html; ?></div>
      </section>

      <div class="receipt-details grid divide-y divide-border rounded-container border border-border bg-surface px-container-lg print:break-inside-avoid print:grid-cols-3 print:gap-item print:divide-y-0">
        <section class="receipt-delivery grid content-start gap-related py-container-lg">
          <h3 class="receipt-delivery-title text-card-title text-strong">Delivery</h3>
          <?php $render_address($order['address']); ?>
          <p class="receipt-tracking text-hint text-muted">Parcel <?= e($order['tracking']); ?></p>
        </section>
        <section class="receipt-billing grid content-start gap-related py-container-lg">
          <h3 class="receipt-billing-title text-card-title text-strong">Billing</h3>
          <?php $render_address($order['billing_address']); ?>
        </section>
        <section class="receipt-payment grid content-start gap-related py-container-lg">
          <h3 class="receipt-payment-title text-card-title text-strong">Payment</h3>
          <p class="receipt-payment-text"><?= $payment_html; ?></p>
          <p class="receipt-payment-date text-hint text-muted">Charged on <?= e($order['date']); ?></p>
        </section>
        <section class="receipt-help grid gap-item py-container-lg print:hidden">
          <div class="receipt-help-heading grid gap-related">
            <h3 class="receipt-help-title text-card-title text-strong">Need something else?</h3>
            <p class="receipt-help-text">You can return items within 30 days.</p>
          </div>
          <?= $after_html; ?>
          <p class="receipt-help-more"><?= $help_link_html; ?></p>
        </section>
      </div>
    </div>
  </section>
<?php elseif ($is_split): ?>
  <section class="receipt grid lg:min-h-dvh lg:grid-cols-5" id="receipt" aria-labelledby="receipt-title">
    <div class="receipt-main bg-surface px-gutter py-section sm:py-page-y lg:col-span-3 lg:px-gutter-lg print:p-0">
      <div class="receipt-main-content mx-auto grid max-w-reading gap-section lg:mr-0">
        <div class="receipt-header grid gap-group">
          <?= $store_html; ?>
          <div class="receipt-heading grid gap-related">
            <h2 class="receipt-title text-public-title text-balance text-strong" id="receipt-title">
              Thank you, <?= e($order['first_name']); ?>. Your order is on its way.
            </h2>
            <p class="receipt-description text-lg text-body">
              Receipt <?= e($order['receipt']); ?> for order <?= e($order['number']); ?>, <?= e($order['date']); ?>.
            </p>
          </div>
        </div>

        <section class="receipt-order grid gap-item" aria-labelledby="receipt-items-title">
          <h3 class="receipt-items-title text-section-title text-strong" id="receipt-items-title">In your parcel</h3>
          <?= $items_html; ?>
        </section>

        <div class="receipt-details grid gap-group border-t border-border pt-group sm:grid-cols-3 print:grid-cols-3">
          <section class="receipt-delivery grid content-start gap-related">
            <h3 class="receipt-delivery-title text-group-title text-strong">Deliver to</h3>
            <?php $render_address($order['address']); ?>
          </section>
          <section class="receipt-billing grid content-start gap-related">
            <h3 class="receipt-billing-title text-group-title text-strong">Bill to</h3>
            <?php $render_address($order['billing_address']); ?>
          </section>
          <section class="receipt-payment grid content-start gap-related">
            <h3 class="receipt-payment-title text-group-title text-strong">Payment</h3>
            <p class="receipt-payment-text"><?= $payment_html; ?></p>
          </section>
        </div>

        <div class="receipt-after flex flex-wrap items-center justify-between gap-item print:hidden">
          <?= $after_html; ?>
          <p class="receipt-help"><?= $help_link_html; ?></p>
        </div>
      </div>
    </div>

    <?php // A browser prints no background, so the ink colors are for the screen only. ?>
    <div class="receipt-panel px-gutter py-section not-print:bg-ink not-print:text-on-ink-body sm:py-page-y lg:col-span-2 lg:px-gutter-lg print:px-0 print:py-group">
      <div class="receipt-panel-content mx-auto grid max-w-reading gap-group lg:ml-0 lg:max-w-narrow">
        <section class="receipt-summary grid gap-item not-print:[--color-border:color-mix(in_oklab,var(--text-color-on-ink)_20%,transparent)] not-print:[--text-color-strong:var(--text-color-on-ink)]" aria-labelledby="receipt-summary-title">
          <h3 class="receipt-summary-title text-section-title text-strong" id="receipt-summary-title">Summary</h3>
          <?= $totals_html; ?>
        </section>
        <section class="receipt-progress grid gap-item rounded-container-lg bg-surface p-container-lg text-body print:hidden" aria-labelledby="receipt-progress-title">
          <h3 class="receipt-progress-title text-card-title text-strong" id="receipt-progress-title">Arrives <?= e($order['delivery']); ?></h3>
          <?php component('stepper', [
            'label'   => 'Progress of the order',
            'variant' => 'vertical',
            'current' => $order['current_step'],
            'steps'   => $order['steps'],
          ]); ?>
          <p class="receipt-tracking text-hint text-muted">Parcel <?= e($order['tracking']); ?></p>
        </section>
        <?php // Both buttons are white, because the primary color is too close to ink. The focus ring is white too. ?>
        <div class="receipt-actions flex flex-wrap gap-related [--color-ring:var(--text-color-on-ink)] print:hidden">
          <?php component('button', ['variant' => 'secondary'] + $track_button); ?>
          <?php component('button', $print_button); ?>
        </div>
      </div>
    </div>
  </section>
<?php else: ?>
  <section class="receipt mx-auto grid w-full max-w-narrow gap-group px-gutter py-section sm:px-0 sm:py-page-y print:p-0" id="receipt" aria-labelledby="receipt-title">
    <?php // The mask cuts the torn edge. It would cut a border or shadow too, so the wrapper draws the shadow around it. ?>
    <div class="receipt-shadow filter-[drop-shadow(0_0_1px_rgb(24_24_27/0.3))_drop-shadow(0_4px_8px_rgb(24_24_27/0.08))] print:filter-none">
      <div class="receipt-paper divide-y divide-dashed divide-field rounded-t-container bg-surface px-container-lg pb-related mask-[conic-gradient(from_-45deg_at_bottom,transparent,black_1deg_89deg,transparent_90deg)] mask-size-[1rem_100%] mask-repeat-round print:mask-none">
        <header class="receipt-header grid gap-group py-container-lg">
          <?= $store_html; ?>
          <div class="receipt-heading grid gap-tight">
            <h2 class="receipt-title text-label text-body" id="receipt-title">Receipt for order <?= e($order['number']); ?></h2>
            <p class="receipt-paid text-public-title text-strong"><?= e($money($total)); ?></p>
            <p class="receipt-date text-hint text-muted"><?= e($order['date']); ?></p>
          </div>
        </header>
        <section class="receipt-order py-container-lg" aria-label="Items"><?= $items_html; ?></section>
        <section class="receipt-summary py-container-lg" aria-label="Totals"><?= $totals_html; ?></section>
        <section class="receipt-details py-container-lg" aria-label="Payment and delivery">
          <?php component('data-list', [
            'items' => [
              ['label' => 'Receipt', 'value' => $order['receipt']],
              ['label' => 'Paid with', 'content' => $payment_html],
              ['label' => 'Bill to', 'value' => implode(', ', array_merge([$order['name']], $order['billing_address']))],
              ['label' => 'Deliver to', 'value' => implode(', ', array_merge([$order['name']], $order['address']))],
              ['label' => 'Arrives', 'value' => $order['delivery']],
              ['label' => 'Parcel', 'value' => $order['tracking']],
            ],
          ]); ?>
        </section>
      </div>
    </div>

    <div class="receipt-footer grid justify-items-center gap-item print:hidden">
      <div class="receipt-actions flex flex-wrap justify-center gap-related">
        <?php component('button', $track_button); ?>
        <?php component('button', $print_button); ?>
      </div>
      <?= $after_html; ?>
      <p class="receipt-help text-center"><?= $help_link_html; ?></p>
    </div>
  </section>
<?php endif; ?>
