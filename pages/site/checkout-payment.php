<?php
/**
 * Stands in for the payment provider, so the flow can be clicked through.
 * Mockup: no payment is taken and no card details are asked for. Confirming places the order in the session.
 */
require_once __DIR__ . '/data/account.php';
require_once __DIR__ . '/partials/page-shell.php';
cart_start();

$head_noindex  = true;
$page_title    = 'Payment | RR HairClinic';
$page_current  = 'checkout';
$page_has_band = true;

// Also when the order is placed: the doctor may have stopped the treatment since this page was opened.
require_cart_approval();
$details     = $_SESSION['checkout'] ?? null;
$order_lines = cart_lines();
$total       = array_sum(array_column($order_lines, 'amount'));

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

$order_step = 'payment';
ob_start();
include __DIR__ . '/partials/order-steps.php';
$header_steps = ob_get_clean();

$atome_logo = '';
if ($is_atome) {
  ob_start();
  include __DIR__ . '/partials/atome-logo.php';
  $atome_logo = ob_get_clean();
}

$cards = [
  [
    'title'         => $is_atome ? 'Payment Schedule' : 'Amount to Pay',
    'header_action' => $atome_logo,
    'content'       => component_html('data-list', ['items' => $payments, 'columns' => 'split', 'divided' => true]),
  ],
  [
    'title'         => 'Delivery Details',
    'header_action' => component_html('link', [
      'label'      => 'Edit',
      'href'       => preview_order_url('checkout'),
      'class'      => 'text-base font-medium text-strong',
      'attributes' => ['aria-label' => 'Edit delivery details'],
    ]),
    'content'       => component_html('data-list', [
      'items'   => [
        ['label' => 'Name', 'value' => $details['name']],
        ['label' => 'Address', 'value' => order_address($details)],
        ['label' => 'Phone number', 'value' => $details['phone']],
        ['label' => 'Email', 'value' => $details['email']],
      ],
      'columns' => 'split',
      'divided' => true,
    ]),
  ],
];

ob_start();
foreach ($cards as $card) {
  component('card', $card + ['heading_level' => 2, 'padding' => 'lg', 'class' => ORDER_CARD_TITLE]);
}
?>
<form id="payment-form" method="post" action="<?= e(url('checkout/payment')); ?>">
  <?php component('button', [
    'label'   => 'Back to Checkout',
    'href'    => preview_order_url('checkout'),
    'variant' => 'secondary',
    'icon'    => 'arrow-left',
  ]); ?>
</form>
<?php
$content = ob_get_clean();

// The button is in the side panel, outside the form, so it names the form it sends.
$order_edit         = true;
$order_installments = false;
$order_action       = [
  'label'      => 'Confirm Payment',
  'type'       => 'submit',
  'attributes' => ['form' => 'payment-form'],
];

ob_start();
include __DIR__ . '/partials/sidebar-order.php';
$side_content = ob_get_clean();

page_shell([
  'header'  => [
    'title'   => $is_atome ? 'Split Your Payment with Atome' : 'Pay by Card or Online Banking',
    'text'    => $is_atome
      ? 'Pay the first part today and the rest later.'
      : 'Check the amount, then confirm to place your order.',
    'actions' => $header_steps,
  ],
  'side'    => ['label' => 'Order Summary', 'content' => $side_content, 'is_last' => true],
  'content' => $content,
]);
