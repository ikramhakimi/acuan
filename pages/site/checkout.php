<?php
/**
 * Checkout: contact, delivery and payment method beside the order. Next: /checkout/payment.
 * Mockup: the details stay in the session. See data/account.php.
 */
require_once __DIR__ . '/data/account.php';
require_once __DIR__ . '/partials/page-shell.php';
cart_start();

$head_noindex  = true;
$page_title    = 'Checkout | RR HairClinic';
$page_current  = 'checkout';
$page_has_band = true;

$sections   = require __DIR__ . '/data/checkout.php';
$all_fields = $sections['contact'] + $sections['delivery'];
$draft      = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $draft = array_intersect_key(posted_fields(), $all_fields + ['payment' => '']);
}
require_cart_approval($draft);

$order_lines = cart_lines();
$order_total = array_sum(array_column($order_lines, 'amount'));

if ($order_lines === []) {
  redirect_to('cart');
}

$shop         = require __DIR__ . '/data/shop.php';
$installment  = site_price($order_total / max(1, $shop['installments']));
$pay_options  = [
  'atome' => ['label' => 'Atome', 'description' => $shop['installments'] . ' payments of ' . $installment],
  'card'  => ['label' => 'Card or online banking', 'description' => 'Pay ' . site_price($order_total) . ' now'],
];
$values       = ($_SESSION['checkout_draft'] ?? []) + ($_SESSION['checkout'] ?? []) + (site_account() ?? []) + ['payment' => 'atome'];
$errors       = [];

if (preview_state() === 'checkout-errors') {
  $values            = [];
  $errors            = array_map(fn (array $field): string => $field['error'], $all_fields);
  $errors['payment'] = 'Choose how to pay.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $values = posted_fields();

  foreach ($all_fields as $name => $field) {
    $value    = $values[$name] ?? '';
    $is_valid = $value !== ''
      && (($field['type'] ?? '') !== 'email' || filter_var($value, FILTER_VALIDATE_EMAIL) !== false)
      && (!isset($field['pattern']) || preg_match('/^' . $field['pattern'] . '$/D', $value) === 1)
      && (!isset($field['options']) || isset($field['options'][$value]));

    if (!$is_valid) {
      $errors[$name] = $field['error'];
    }
  }

  if (!isset($pay_options[$values['payment'] ?? ''])) {
    $errors['payment'] = 'Choose how to pay.';
  }

  if ($errors === []) {
    $_SESSION['checkout'] = array_intersect_key($values, $all_fields + ['payment' => '']);
    unset($_SESSION['checkout_draft']);
    redirect_to('checkout/payment');
  }
}

$render_field = function (string $name, array $field) use ($values, $errors): void {
  $props = [
    'label'      => $field['label'],
    'name'       => $name,
    'value'      => $values[$name] ?? '',
    'error'      => $errors[$name] ?? '',
    'required'   => true,
    'attributes' => [
      'autocomplete' => $field['autocomplete'],
      'pattern'      => $field['pattern'] ?? '',
      'inputmode'    => $name === 'postcode' ? 'numeric' : '',
      'data-error'   => $field['error'],
    ],
  ];

  if (isset($field['options'])) {
    component('select', $props + ['options' => $field['options'], 'placeholder' => 'Choose a state']);
    return;
  }

  component('input', $props + ['type' => $field['type'] ?? 'text']);
};

$order_step = 'checkout';
ob_start();
include __DIR__ . '/partials/order-steps.php';
$header_steps = ob_get_clean();

ob_start();
?>
<div class="grid items-start gap-item sm:grid-cols-2">
  <?php foreach ($sections['contact'] as $name => $field): ?>
    <?php $render_field($name, $field); ?>
  <?php endforeach; ?>
</div>
<?php
$contact_fields = ob_get_clean();

ob_start();
?>
<div class="grid gap-item">
  <?php $render_field('name', $sections['delivery']['name']); ?>
  <?php $render_field('address', $sections['delivery']['address']); ?>
  <div class="grid items-start gap-item sm:grid-cols-3">
    <?php foreach (['postcode', 'city', 'state'] as $name): ?>
      <?php $render_field($name, $sections['delivery'][$name]); ?>
    <?php endforeach; ?>
  </div>
</div>
<?php
$delivery_fields = ob_get_clean();

$login_link = site_account() !== null ? '' : component_html('link', [
  'label' => 'Log in',
  'href'  => url('login?from=checkout'),
  'class' => 'font-medium text-strong',
]);

$form_cards = [
  [
    'title'         => 'Contact',
    'header_action' => $login_link === '' ? '' : '<p class="text-base">Have an account? ' . $login_link . '</p>',
    'content'       => $contact_fields,
  ],
  ['title' => 'Delivery', 'content' => $delivery_fields],
  [
    'title'   => 'Payment',
    'content' => component_html('radio', [
      'legend'   => 'How would you like to pay?',
      'name'     => 'payment',
      'variant'  => 'card',
      'options'  => $pay_options,
      'value'    => $values['payment'] ?? '',
      'error'    => $errors['payment'] ?? '',
      'required' => true,
    ]),
  ],
];

ob_start();
foreach ($form_cards as $card) {
  component('card', $card + ['heading_level' => 2, 'padding' => 'lg', 'class' => ORDER_CARD_TITLE]);
}
$form_content = ob_get_clean();

// The button is in the side panel, outside the form, so it names the form it sends.
$order_edit   = true;
$order_action = [
  'label'      => 'Continue to Payment',
  'type'       => 'submit',
  'attributes' => ['form' => 'checkout-form'],
];

ob_start();
include __DIR__ . '/partials/sidebar-order.php';
$side_content = ob_get_clean();

page_shell([
  'header'  => [
    'title'   => 'Checkout',
    'text'    => 'Add your contact and delivery details, then choose how to pay.',
    'actions' => $header_steps,
  ],
  'side'    => ['label' => 'Order Summary', 'content' => $side_content, 'is_last' => true],
  'content' => component_html('form', [
    'action'     => url('checkout'),
    'content'    => $form_content,
    'errors'     => $errors,
    'class'      => 'gap-inset!',
    'attributes' => ['id' => 'checkout-form'],
  ]),
]);
