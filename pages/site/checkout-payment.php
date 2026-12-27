<?php
/**
 * Stands in for the payment provider, so the flow can be clicked through.
 * Mockup: no payment is taken and no card details are asked for. Confirming places the order in the session.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Payment | RR HairClinic';
$page_current = 'checkout';

$details = $_SESSION['checkout'] ?? null;
$total   = array_sum(array_column(cart_lines(), 'amount'));

if ($details === null || $total <= 0) {
  redirect_to('checkout');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  place_order($details);
  redirect_to('checkout/complete');
}

$is_atome = $details['payment'] === 'atome';
$count    = $is_atome ? (require __DIR__ . '/data/shop.php')['installments'] : 1;

// Whole sen: the first payment takes what is left after dividing.
$part     = floor($total * 100 / $count) / 100;
$payments = [];

for ($index = 0; $index < $count; $index++) {
  $payments[] = [
    'label' => $index === 0 ? 'Today' : date('j F Y', strtotime('+' . ($index * 30) . ' days')),
    'value' => site_price($index === 0 ? $total - $part * ($count - 1) : $part),
  ];
}
?>
<section class="payment mx-auto grid w-full max-w-medium gap-group px-gutter" aria-labelledby="payment-title">
  <div class="grid gap-item">
    <?php if ($is_atome): ?>
      <div class="[&_svg]:h-6"><?php include __DIR__ . '/partials/atome-logo.php'; ?></div>
    <?php endif; ?>
    <h1 class="text-4xl font-semibold tracking-tight text-pretty text-strong" id="payment-title">
      <?= $is_atome ? 'Split your payment with Atome' : 'Pay by card or online banking'; ?>
    </h1>
    <p class="text-lg text-pretty">
      <?= $is_atome ? 'Pay the first part today and the rest later.' : 'Check the amount, then confirm to place your order.'; ?>
    </p>
  </div>
  <dl class="payment-schedule grid gap-item rounded-tile bg-mist p-container-xl">
    <?php foreach ($payments as $payment): ?>
      <div class="flex items-baseline justify-between gap-item">
        <dt><?= e($payment['label']); ?></dt>
        <dd class="text-lg font-semibold text-strong tabular-nums"><?= e($payment['value']); ?></dd>
      </div>
    <?php endforeach; ?>
    <?php if ($is_atome): ?>
      <div class="flex items-baseline justify-between gap-item font-medium text-strong">
        <dt>Total</dt>
        <dd class="tabular-nums"><?= e(site_price($total)); ?></dd>
      </div>
    <?php endif; ?>
  </dl>
  <form class="payment-form grid gap-related" method="post" action="<?= e(url('checkout/payment')); ?>">
    <?php component('button', ['label' => 'Confirm Payment', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']); ?>
    <?php component('button', ['label' => 'Back to Checkout', 'variant' => 'ghost', 'size' => 'lg', 'href' => url('checkout'), 'class' => 'w-full']); ?>
  </form>
</section>
