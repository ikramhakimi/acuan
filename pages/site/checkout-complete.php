<?php
/**
 * Order confirmation. Mockup: the order is in the session, and no email is sent.
 */
require_once __DIR__ . '/data/account.php';
require_once __DIR__ . '/partials/page-shell.php';
cart_start();

$head_noindex  = true;
$page_title    = 'Order Confirmed | RR HairClinic';
$page_current  = 'checkout-complete';
$page_has_band = true;

$order = $_SESSION['order'] ?? null;

if ($order === null) {
  redirect_to('shop');
}

$details = $order['details'];
$facts   = [
  ['label' => 'Order number', 'value' => $order['number']],
  ['label' => 'Order date', 'value' => $order['date']],
  ['label' => 'Payment', 'value' => $details['payment'] === 'atome' ? 'Atome' : 'Card or online banking'],
  ['label' => 'Deliver to', 'value' => $details['name'] . ', ' . order_address($details)],
  ['label' => 'Confirmation sent to', 'value' => $details['email']],
];

// An order of a guest moves to the account they create. See save_account().
$account_button = site_account() === null
  ? ['label' => 'Create Account', 'href' => url('register')]
  : ['label' => 'See Your Orders', 'href' => preview_account_url(url('account/orders'))];

$order_step = 'complete';
ob_start();
include __DIR__ . '/partials/order-steps.php';
$header_steps = ob_get_clean();

ob_start();
component('card', [
  'title'         => 'Order Details',
  'heading_level' => 2,
  'padding'       => 'lg',
  'content'       => component_html('data-list', ['items' => $facts, 'columns' => 'split', 'divided' => true]),
  'class'         => ORDER_CARD_TITLE,
]);
?>
<div class="order-next flex flex-wrap gap-related">
  <?php component('button', $account_button); ?>
  <?php component('button', ['label' => 'Continue Shopping', 'variant' => 'secondary', 'href' => url('shop')]); ?>
  <?php if (assessment_status() === 'none'): ?>
    <?php component('button', [
      'label'   => 'Start Free Assessment',
      'variant' => 'secondary',
      'href'    => url('assessment-quiz'),
      'class'   => 'js-assessment-start',
    ]); ?>
  <?php endif; ?>
</div>
<?php
$content = ob_get_clean();

$order_lines        = $order['lines'];
$order_installments = false;
ob_start();
include __DIR__ . '/partials/sidebar-order.php';
$side_content = ob_get_clean();

page_shell([
  'header'  => [
    'title'   => 'Order Confirmed',
    'text'    => 'Expect a plain, unmarked box in 1–2 working days.',
    'actions' => $header_steps,
  ],
  'side'    => ['label' => 'Order Summary', 'content' => $side_content, 'is_last' => true],
  'content' => $content,
]);
