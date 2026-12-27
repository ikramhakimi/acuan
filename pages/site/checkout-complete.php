<?php
/**
 * Order confirmation. Mockup: the order is in the session, and no email is sent.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Order Confirmed | RR HairClinic';
$page_current = 'checkout-complete';

$order = $_SESSION['order'] ?? null;

if ($order === null) {
  redirect_to('shop');
}

$order_lines = $order['lines'];
$order_total = $order['total'];
$details     = $order['details'];
$facts       = [
  ['label' => 'Order number', 'value' => $order['number']],
  ['label' => 'Order date', 'value' => $order['date']],
  ['label' => 'Payment', 'value' => $details['payment'] === 'atome' ? 'Atome' : 'Card or online banking'],
  ['label' => 'Deliver to', 'value' => $details['name'] . ', ' . $details['address'] . ', ' . $details['postcode'] . ' '
    . $details['city'] . ', ' . $details['state']],
];
?>
<section class="order-complete mx-auto grid w-full max-w-page gap-section px-gutter" aria-labelledby="order-complete-title">
  <div class="grid grid-cols-1 items-start gap-section lg:grid-cols-12">
    <div class="grid gap-group lg:col-span-7">
      <div class="grid gap-item">
        <h1 class="text-4xl font-semibold tracking-tight text-pretty text-strong sm:text-5xl" id="order-complete-title">
          Your order is confirmed
        </h1>
        <p class="max-w-reading text-lg text-pretty">
          We sent the details to <span class="font-medium wrap-anywhere text-strong"><?= e($details['email']); ?></span>.
          Expect a plain, unmarked box in 1–2 working days.
        </p>
      </div>
      <?php component('data-list', ['items' => $facts]); ?>
      <div class="flex flex-wrap gap-related">
        <?php component('button', ['label' => 'Continue Shopping', 'size' => 'lg', 'href' => url('shop')]); ?>
        <?php if (assessment_status() === 'none'): ?>
          <?php component('button', [
            'label'   => 'Start Free Assessment',
            'variant' => 'secondary',
            'size'    => 'lg',
            'href'    => url('assessment-quiz'),
            'class'   => 'js-assessment-start',
          ]); ?>
        <?php endif; ?>
      </div>
    </div>
    <section class="grid gap-group rounded-tile bg-mist p-container-lg lg:col-span-5 lg:p-container-xl" aria-labelledby="order-products-title">
      <h2 class="text-xl font-semibold text-strong" id="order-products-title">What you ordered</h2>
      <?php include __DIR__ . '/partials/order-summary.php'; ?>
    </section>
  </div>
</section>
