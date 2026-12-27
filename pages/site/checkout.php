<?php
/**
 * Checkout: contact, delivery and payment method beside the order. Next: /checkout/payment.
 * Mockup: the details stay in the session. See data/account.php.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Checkout | RR HairClinic';
$page_current = 'checkout';

$order_lines = cart_lines();
$order_total = array_sum(array_column($order_lines, 'amount'));

if ($order_lines === []) {
  redirect_to('cart');
}

$sections     = require __DIR__ . '/data/checkout.php';
$shop         = require __DIR__ . '/data/shop.php';
$all_fields   = $sections['contact'] + $sections['delivery'];
$installment  = site_price($order_total / max(1, $shop['installments']));
$pay_options  = [
  'atome' => ['label' => 'Atome', 'description' => $shop['installments'] . ' payments of ' . $installment],
  'card'  => ['label' => 'Card or online banking', 'description' => 'Pay ' . site_price($order_total) . ' now'],
];
$values       = ($_SESSION['checkout'] ?? []) + (site_account() ?? []) + ['payment' => 'atome'];
$errors       = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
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

ob_start();
?>
<section class="checkout-contact grid gap-item" aria-labelledby="checkout-contact-title">
  <div class="flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
    <h2 class="text-xl font-semibold text-strong" id="checkout-contact-title">Contact</h2>
    <?php if (site_account() === null): ?>
      <p>
        Have an account?
        <?php component('link', ['label' => 'Log in', 'href' => url('login?from=checkout'), 'class' => 'font-medium text-strong']); ?>
      </p>
    <?php endif; ?>
  </div>
  <div class="grid items-start gap-item sm:grid-cols-2">
    <?php foreach ($sections['contact'] as $name => $field): ?>
      <?php $render_field($name, $field); ?>
    <?php endforeach; ?>
  </div>
</section>
<section class="checkout-delivery grid gap-item" aria-labelledby="checkout-delivery-title">
  <h2 class="text-xl font-semibold text-strong" id="checkout-delivery-title">Delivery</h2>
  <?php $render_field('name', $sections['delivery']['name']); ?>
  <?php $render_field('address', $sections['delivery']['address']); ?>
  <div class="grid items-start gap-item sm:grid-cols-3">
    <?php foreach (['postcode', 'city', 'state'] as $name): ?>
      <?php $render_field($name, $sections['delivery'][$name]); ?>
    <?php endforeach; ?>
  </div>
</section>
<section class="checkout-payment grid gap-item" aria-labelledby="checkout-payment-title">
  <h2 class="text-xl font-semibold text-strong" id="checkout-payment-title">Payment</h2>
  <?php component('radio', [
    'legend'   => 'How would you like to pay?',
    'name'     => 'payment',
    'variant'  => 'card',
    'options'  => $pay_options,
    'value'    => $values['payment'] ?? '',
    'error'    => $errors['payment'] ?? '',
    'required' => true,
  ]); ?>
</section>
<?php $form_content = ob_get_clean(); ?>
<div class="checkout mx-auto grid w-full max-w-page gap-group px-gutter">
  <h1 class="checkout-title text-4xl font-semibold tracking-tight text-strong">Checkout</h1>
  <div class="grid grid-cols-1 items-start gap-section lg:grid-cols-12">
    <div class="checkout-form min-w-0 lg:col-span-7">
      <?php component('form', [
        'action'  => url('checkout'),
        'content' => $form_content,
        'errors'  => $errors,
        'actions' => [['label' => 'Continue to Payment', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
        'class'   => 'gap-section',
      ]); ?>
    </div>
    <section
      class="checkout-order grid min-w-0 gap-group rounded-tile bg-mist p-container-lg max-lg:order-first lg:col-span-5 lg:p-container-xl"
      aria-labelledby="checkout-order-title"
    >
      <div class="flex items-baseline justify-between gap-item">
        <h2 class="text-xl font-semibold text-strong" id="checkout-order-title">Your order</h2>
        <?php component('link', ['label' => 'Edit cart', 'href' => url('cart'), 'class' => 'font-medium text-strong']); ?>
      </div>
      <?php include __DIR__ . '/partials/order-summary.php'; ?>
    </section>
  </div>
</div>
