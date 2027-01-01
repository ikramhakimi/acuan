<?php
/**
 * Block:     receipt
 * Purpose:   Shows what people paid for, how they paid, and where the order is.
 * Structure: slip: Section > paper (header, items, totals, details), then the actions.
 *            page: Section > toolbar, then white panels: header with the total, progress of the order,
 *            addresses, items and totals, payment, shortcuts. A note closes the page.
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
$links = [
  'track'    => '#receipt',
  'return'   => '#receipt',
  'help'     => '#receipt',
  'download' => '#receipt',
  'history'  => '#receipt',
];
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
  'payment_expiry'  => '04/28',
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
// The page view shows the time of every step. $progress_done is how many are behind us.
$progress      = [
  ['label' => 'Ordered', 'icon' => 'shopping-cart', 'time' => '18 December, 14:20'],
  ['label' => 'Paid', 'icon' => 'credit-card', 'time' => '18 December, 14:20'],
  ['label' => 'Packed', 'icon' => 'package', 'time' => '19 December, 10:05'],
  ['label' => 'On its way', 'icon' => 'truck', 'time' => '20 December, 08:40'],
  ['label' => 'Delivered', 'icon' => 'house', 'time' => 'By 24 December'],
];
$progress_done = 4;
$items         = [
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

$discount_label = 'Discount, code ' . $discount_code;
$amounts        = [
  'Subtotal'                       => $money($subtotal),
  $discount_label                  => $money(-$discount),
  'Delivery'                       => $delivery_fee > 0 ? $money($delivery_fee) : 'Free',
  'Tax (' . $tax_rate * 100 . '%)' => $money($tax),
];

$is_page         = $view === 'page';
$is_split        = $view === 'split';
$item_count      = array_sum(array_column($items, 'quantity'));
$item_count_text = $item_count . ($item_count === 1 ? ' item' : ' items');
$print_button    = [
  'label'      => 'Print or Save PDF',
  'icon'       => 'printer',
  'variant'    => 'secondary',
  'class'      => 'receipt-print',
  'attributes' => ['onclick' => 'window.print()'],
];
$track_button    = ['label' => 'Track Parcel', 'icon' => 'truck', 'href' => $links['track'], 'class' => 'receipt-track'];
$return_button   = [
  'label'   => 'Return Items',
  'icon'    => 'undo-2',
  'variant' => 'secondary',
  'href'    => $links['return'],
  'class'   => 'receipt-return',
];
$reorder_button  = [
  'label'      => 'Order Again',
  'icon'       => 'repeat',
  'variant'    => 'secondary',
  'class'      => 'receipt-reorder js-toast-open',
  'attributes' => [
    'data-toast' => json_encode([
      'message' => $item_count_text . ' added to cart',
      'variant' => 'success',
    ]),
  ],
];
$help_link_html  = component_html('link', [
  'label' => 'Get help with this order',
  'href'  => $links['help'],
  'class' => 'receipt-help-link text-strong',
]);

// Only in the page view.
$panel_classes    = 'rounded-container-lg border border-border bg-surface p-container-md print:break-inside-avoid';
$shortcut_classes = class_names(
  'receipt-shortcut flex w-full cursor-pointer items-center gap-inset rounded-container-lg border border-border bg-surface p-container',
  'text-left font-medium text-strong outline-ring transition-colors duration-fast',
  'hover:bg-hover focus-visible:outline-2 focus-visible:outline-offset-2 active:bg-pressed'
);
$toolbar_buttons  = [
  [
    'label'   => 'Download',
    'icon'    => 'download',
    'variant' => 'secondary',
    'size'    => 'sm',
    'href'    => $links['download'],
    'class'   => 'receipt-download',
  ],
  [
    'label'      => 'Email',
    'icon'       => 'mail',
    'variant'    => 'secondary',
    'size'       => 'sm',
    'class'      => 'receipt-send js-toast-open',
    'attributes' => [
      'data-toast' => json_encode(['message' => 'Receipt sent to ' . $order['email'], 'variant' => 'success']),
    ],
  ],
];
// Without href, a shortcut is the button that orders the same items again.
$shortcuts        = [
  ['label' => 'Track Parcel', 'icon' => 'truck', 'color' => 'bg-info-soft text-info', 'href' => $links['track']],
  ['label' => 'Order Again', 'icon' => 'repeat', 'color' => 'bg-success-soft text-success'],
  ['label' => 'Return Items', 'icon' => 'undo-2', 'color' => 'bg-caution-soft text-caution', 'href' => $links['return']],
  [
    'label' => 'Get Help',
    'icon'  => 'circle-question-mark',
    'color' => 'bg-highlight-soft text-highlight',
    'href'  => $links['help'],
  ],
];
?>
<?php // Every view shows the same items and totals. ?>
<?php ob_start(); ?>
<ul class="<?= e(class_names('receipt-items grid', $is_split ? 'gap-item' : 'gap-inset')); ?>" role="list">
  <?php foreach ($items as $item): ?>
    <?php $old_price = $item['old_price'] ?? 0; ?>
    <li class="receipt-item">
      <?php component('item-product', [
        'name'   => $item['name'],
        'detail' => $item['detail'] . ', quantity ' . $item['quantity'],
        'image'  => asset('samples/homeware/' . $item['picture'] . '.webp'),
        'fit'    => 'contain',
        'size'   => $is_split ? 'md' : 'sm',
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
    <div class="receipt-amount flex justify-between gap-item tabular-nums">
      <?php if ($is_page && $label === $discount_label): ?>
        <dt class="receipt-amount-label flex flex-wrap items-center gap-related">
          Discount
          <?php component('badge', ['label' => $discount_code, 'variant' => 'success', 'class' => 'receipt-discount-code -my-0.5']); ?>
        </dt>
        <dd class="receipt-amount-value shrink-0 font-medium text-success"><?= e($amount); ?></dd>
      <?php else: ?>
        <dt class="receipt-amount-label"><?= e($label); ?></dt>
        <dd class="receipt-amount-value shrink-0 text-strong"><?= e($amount); ?></dd>
      <?php endif; ?>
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
  <section class="receipt mx-auto w-full max-w-content px-item py-section text-base sm:px-gutter sm:py-page-y print:p-0" id="receipt" aria-labelledby="receipt-title">
    <div class="receipt-content grid gap-inset">
      <div class="receipt-toolbar flex items-center justify-between gap-item pb-tight">
        <p class="receipt-store-name flex min-w-0 items-center gap-related text-card-title text-strong">
          <?php component('icon', ['name' => 'store']); ?>
          <?= e($order['store']); ?>
        </p>
        <div class="receipt-actions flex shrink-0 gap-related print:hidden">
          <?php foreach ($toolbar_buttons as $button): ?>
            <?php // The label does not fit on a phone. Only one of the two buttons shows. ?>
            <?php component('button', ['class' => class_names($button['class'], 'max-sm:hidden')] + $button); ?>
            <?php component('button', ['class' => class_names($button['class'], 'sm:hidden'), 'icon_only' => true] + $button); ?>
          <?php endforeach; ?>
          <?php component('button', ['size' => 'sm', 'icon_only' => true] + $print_button); ?>
        </div>
      </div>

      <div class="receipt-header grid items-center gap-item sm:flex sm:justify-between <?= e($panel_classes); ?>">
        <div class="receipt-heading grid min-w-0 gap-related">
          <div class="receipt-status-line flex flex-wrap items-center gap-related">
            <?php component('badge', ['label' => 'Paid', 'variant' => 'success', 'dot' => true, 'class' => 'receipt-status']); ?>
            <p class="receipt-date text-hint text-muted">Placed on <?= e($order['date']); ?></p>
          </div>
          <h2 class="receipt-title text-page-title text-strong" id="receipt-title">Order <?= e($order['number']); ?></h2>
          <p class="receipt-description">
            We sent receipt <?= e($order['receipt']); ?> to
            <span class="receipt-email font-medium wrap-anywhere text-strong"><?= e($order['email']); ?></span>
          </p>
        </div>
        <div class="receipt-paid grid shrink-0 gap-tight sm:justify-items-end">
          <p class="receipt-paid-label text-hint text-muted">Total paid</p>
          <p class="receipt-paid-value text-public-title text-strong"><?= e($money($total)); ?></p>
          <p class="receipt-paid-method"><?= e($order['payment']); ?></p>
        </div>
      </div>

      <section class="receipt-progress grid gap-group print:hidden <?= e($panel_classes); ?>" aria-labelledby="receipt-progress-title">
        <div class="receipt-progress-header flex items-center justify-between gap-item">
          <h3 class="receipt-progress-title text-card-title text-strong" id="receipt-progress-title">Order progress</h3>
          <?php component('button', [
            'label'         => 'Track Parcel',
            'href'          => $links['track'],
            'icon'          => 'arrow-right',
            'icon_position' => 'end',
            'variant'       => 'secondary',
            'size'          => 'sm',
            'class'         => 'receipt-track',
          ]); ?>
        </div>
        <?php // A list down the side on phones, and a row from sm. The line runs from one marker to the next. ?>
        <ol class="receipt-steps grid sm:grid-flow-col sm:auto-cols-fr" role="list">
          <?php foreach ($progress as $index => $step): ?>
            <?php $is_done = $index < $progress_done; ?>
            <li
              class="receipt-step relative flex gap-inset pb-group last:pb-0 sm:flex-col sm:items-center sm:pb-0 sm:text-center"
              <?= attributes(['aria-current' => $index === $progress_done - 1 ? 'step' : '']); ?>
            >
              <span class="<?= e(class_names(
                'receipt-step-marker grid size-control-md shrink-0 place-items-center rounded-container',
                $is_done ? 'bg-primary text-on-primary' : 'bg-muted text-neutral-muted'
              )); ?>">
                <?php component('icon', ['name' => $step['icon'], 'size' => 'sm']); ?>
              </span>
              <div class="receipt-step-text grid min-w-0 gap-tight sm:px-tight">
                <p class="receipt-step-label font-medium text-strong">
                  <span class="receipt-step-state sr-only"><?= $is_done ? 'Done:' : 'Not yet:'; ?></span>
                  <?= e($step['label']); ?>
                </p>
                <p class="receipt-step-time text-hint text-muted"><?= e($step['time']); ?></p>
              </div>
              <?php if ($index < count($progress) - 1): ?>
                <span
                  class="<?= e(class_names(
                    'receipt-step-line absolute top-10 bottom-1 left-4.5 w-px',
                    'sm:top-4.5 sm:right-auto sm:bottom-auto sm:left-[calc(50%+1.875rem)] sm:h-px sm:w-[calc(100%-3.75rem)]',
                    $index < $progress_done - 1 ? 'bg-primary' : 'bg-border'
                  )); ?>"
                  aria-hidden="true"
                ></span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      </section>

      <?php // On phones, payment comes after the items. From lg it stands beside the addresses. ?>
      <div class="receipt-columns grid gap-inset sm:grid-cols-2 lg:grid-cols-3">
        <section class="receipt-delivery grid content-start gap-inset <?= e($panel_classes); ?>">
          <h3 class="receipt-delivery-title text-label text-body">Deliver to</h3>
          <?php $render_address($order['address']); ?>
        </section>
        <section class="receipt-billing grid content-start gap-inset <?= e($panel_classes); ?>">
          <h3 class="receipt-billing-title text-label text-body">Bill to</h3>
          <?php $render_address($order['billing_address']); ?>
        </section>
        <section class="receipt-order sm:col-span-2 <?= e($panel_classes); ?>">
          <h3 class="receipt-items-title text-hint text-muted">Order details</h3>
          <p class="receipt-items-count mt-tight text-card-title text-strong"><?= e($item_count_text); ?></p>
          <div class="receipt-items-body mt-container-md"><?= $items_html; ?></div>
          <div class="receipt-totals-body mt-container-md border-t border-border pt-container-md"><?= $totals_html; ?></div>
        </section>
        <section class="receipt-payment grid content-start gap-inset sm:col-span-2 lg:col-span-1 lg:col-start-3 lg:row-start-1 <?= e($panel_classes); ?>">
          <h3 class="receipt-payment-title text-label text-body">Payment</h3>
          <div class="receipt-payment-card flex items-center gap-inset">
            <?php component('icon-payment', ['name' => $order['payment_icon'], 'size' => 'md', 'class' => 'receipt-payment-icon']); ?>
            <div class="receipt-payment-text grid min-w-0">
              <p class="receipt-payment-name font-medium text-strong"><?= e($order['payment']); ?></p>
              <p class="receipt-payment-expiry text-hint text-muted">Expires <?= e($order['payment_expiry']); ?></p>
            </div>
          </div>
          <p class="receipt-payment-date text-hint text-muted">Charged on <?= e($order['date']); ?></p>
        </section>
        <ul class="receipt-shortcuts grid content-start gap-inset sm:col-span-2 sm:grid-cols-2 lg:col-span-1 lg:col-start-3 lg:row-start-2 lg:grid-cols-1 print:hidden" role="list">
          <?php foreach ($shortcuts as $shortcut): ?>
            <li class="receipt-shortcut-item">
              <?php ob_start(); ?>
              <span class="<?= e(class_names('receipt-shortcut-icon grid size-control-compact shrink-0 place-items-center rounded-container', $shortcut['color'])); ?>">
                <?php component('icon', ['name' => $shortcut['icon'], 'size' => 'sm']); ?>
              </span>
              <span class="receipt-shortcut-label min-w-0 flex-1"><?= e($shortcut['label']); ?></span>
              <?php component('icon', ['name' => 'chevron-right', 'size' => 'sm', 'class' => 'receipt-shortcut-arrow opacity-60']); ?>
              <?php $shortcut_html = ob_get_clean(); ?>
              <?php if (isset($shortcut['href'])): ?>
                <a class="<?= e($shortcut_classes); ?>" href="<?= e($shortcut['href']); ?>"><?= $shortcut_html; ?></a>
              <?php else: ?>
                <button class="<?= e(class_names($shortcut_classes, 'receipt-reorder js-toast-open')); ?>" type="button"<?= attributes($reorder_button['attributes']); ?>><?= $shortcut_html; ?></button>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <p class="receipt-footer mx-auto max-w-reading px-item py-related text-center text-hint text-balance text-neutral-muted print:hidden">
        We send updates about the parcel to <span class="receipt-footer-email font-medium wrap-anywhere"><?= e($order['email']); ?></span>.
        See your other orders in <?php component('link', ['label' => 'order history', 'href' => $links['history'], 'class' => 'receipt-history-link']); ?>.
      </p>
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
