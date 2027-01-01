<?php
/**
 * Block:     checkout
 * Purpose:   Asks where to send an order and how it is paid, with the total in view all the time.
 * Structure: page:  Section > heading, then four cards (contact, address, delivery, payment) beside the order summary.
 *            steps: Section > heading, then the same fields in three steps beside the order summary.
 *            split: Section > the order on a gray half, and the form on a white half with quick ways to pay on top.
 *            All views > a message when the order is placed. On a small screen the summary is a bar that stays on top
 *            and opens to show the products.
 * Data:      $view, $products and $shop. price and old_price are for one piece, in dollars. discount comes from the cart,
 *            so leave it empty when there is none. $deliveries and $payments are the choices. The first is chosen.
 * Behavior:  checkout.js, beside this file, updates the total, writes card numbers in groups and checks them. Load it in
 *            scripts/app.js. It never sends the form: every order is placed after a short wait, except with the card
 *            4000 0000 0000 0002, which is declined. 4242 4242 4242 4242 is accepted.
 * Payment:   The card fields have no name, so a browser never sends them. In a real shop, put the fields of your payment
 *            provider in their place, and work out the amounts on the server.
 */

// page, steps or split.
$view = $view ?? 'page';

// Sample content. Replace it with the order, and your own links and choices.
$links    = [
  'cart'    => '#checkout',
  'shop'    => '#checkout',
  'receipt' => '#checkout',
  'terms'   => '#checkout',
];
$products = [
  ['name' => 'Dome Table Lamp', 'detail' => 'Chalk, 32 cm', 'quantity' => 1, 'price' => 84, 'picture' => 'dome-table-lamp'],
  [
    'name'      => 'Rounded Vase',
    'detail'    => 'Sand stoneware',
    'quantity'  => 1,
    'price'     => 30,
    'old_price' => 38,
    'picture'   => 'rounded-vase',
  ],
  ['name' => 'Everyday Mug', 'detail' => 'White', 'quantity' => 1, 'price' => 18, 'picture' => 'straight-sided-mug'],
];

// tax_rate is a percentage.
$shop       = [
  'tax_rate' => 6,
  'discount' => ['code' => 'WELCOME10', 'amount' => 13.20],
];
$deliveries = [
  'standard' => ['label' => 'Standard', 'time' => 'Arrives in 2 to 4 days', 'fee' => 9],
  'express'  => ['label' => 'Express', 'time' => 'Arrives tomorrow', 'fee' => 18],
];
$payments   = [
  'card'   => ['label' => 'Card', 'description' => 'Visa, Mastercard or American Express'],
  'paypal' => ['label' => 'PayPal', 'description' => 'Log in to PayPal to finish'],
];
$countries  = [
  'AU' => 'Australia', 'CA' => 'Canada', 'DE' => 'Germany', 'ID' => 'Indonesia', 'IE' => 'Ireland', 'MY' => 'Malaysia',
  'NL' => 'Netherlands', 'NZ' => 'New Zealand', 'SG' => 'Singapore', 'GB' => 'United Kingdom', 'US' => 'United States',
];
$card_logos = ['visa', 'mastercard', 'american-express'];
$wallets    = ['google-pay' => 'Google Pay', 'paypal' => 'PayPal'];

// The first totals. checkout.js repeats this when the delivery changes.
$money        = fn (float $amount): string => '$' . number_format($amount, 2);
$subtotal     = array_sum(array_map(fn ($product) => $product['price'] * $product['quantity'], $products));
$units        = array_sum(array_column($products, 'quantity'));
$has_discount = !empty($shop['discount']);
$amount       = $subtotal - ($has_discount ? $shop['discount']['amount'] : 0);
$tax          = round($amount * $shop['tax_rate'] / 100, 2);
$delivery     = (string) key($deliveries);
$fee          = $deliveries[$delivery]['fee'];
$total        = $money($amount + $tax + $fee);
$fee_label    = fn (float $fee): string => $fee > 0 ? $money($fee) : 'Free';

$is_steps  = $view === 'steps';
$is_split  = $view === 'split';
$pay_label = 'Pay ' . $total;

$root_attributes = [
  'data-amount' => $amount + $tax,
  'data-fees'   => json_encode(array_map(fn ($choice) => $choice['fee'], $deliveries)),
];

// Every field is required, and says how to fix it.
$text_field = fn (string $name, string $label, string $error, array $attributes = [], array $props = []): string =>
  component_html('input', $props + [
    'label'      => $label,
    'name'       => $name,
    'id'         => 'checkout-' . str_replace('_', '-', $name),
    'required'   => true,
    'attributes' => $attributes + ['data-error' => $error],
  ]);

// The same address twice: for the parcel, and for the bill.
$address_html = function (string $prefix, string $purpose) use ($text_field, $countries): string {
  ob_start();
  ?>
  <div class="checkout-address grid gap-item">
    <?= $text_field($prefix . 'name', 'Full name', 'Enter a full name.', ['autocomplete' => $purpose . ' name']); ?>
    <?= $text_field(
      $prefix . 'street',
      'Street and number',
      'Enter a street and number.',
      ['autocomplete' => $purpose . ' street-address'],
      ['hint' => 'Add the floor or the flat, if there is one.']
    ); ?>
    <div class="checkout-address-row grid gap-item sm:grid-cols-2">
      <?= $text_field($prefix . 'postcode', 'Postcode', 'Enter a postcode.', ['autocomplete' => $purpose . ' postal-code']); ?>
      <?= $text_field($prefix . 'city', 'City', 'Enter a city.', ['autocomplete' => $purpose . ' address-level2']); ?>
    </div>
    <?php component('select', [
      'label'       => 'Country',
      'name'        => $prefix . 'country',
      'id'          => 'checkout-' . str_replace('_', '-', $prefix) . 'country',
      'options'     => $countries,
      'placeholder' => 'Choose a country',
      'required'    => true,
      'attributes'  => ['autocomplete' => $purpose . ' country', 'data-error' => 'Choose a country.'],
    ]); ?>
  </div>
  <?php
  return ob_get_clean();
};
?>

<?php ob_start(); ?>
<div class="checkout-contact grid gap-item sm:grid-cols-2">
  <?= $text_field(
    'email',
    'Email',
    'Enter an email address, such as name@example.com.',
    ['autocomplete' => 'email'],
    ['type' => 'email', 'hint' => 'We send your receipt here.']
  ); ?>
  <?= $text_field(
    'phone',
    'Phone number',
    'Enter a phone number, with at least 7 digits.',
    ['autocomplete' => 'tel', 'pattern' => '(?:[^0-9]*[0-9]){7,15}[^0-9]*'],
    ['type' => 'tel', 'hint' => 'For the courier only.']
  ); ?>
</div>
<?php $contact_html = ob_get_clean(); ?>

<?php
$delivery_html = component_html('radio', [
  'legend'        => 'Delivery',
  'legend_hidden' => true,
  'name'          => 'delivery',
  'id'            => 'checkout-delivery',
  'variant'       => 'card',
  'options'       => array_map(fn ($choice) => [
    'label'       => $choice['label'] . ', ' . $fee_label($choice['fee']),
    'description' => $choice['time'],
  ], $deliveries),
  'value'         => $delivery,
  'required'      => true,
  'class'         => 'checkout-choices sm:[&_.radio-options]:grid-cols-2',
]);
?>

<?php ob_start(); ?>
<div class="checkout-payment grid gap-group">
  <?php // Takes focus after a payment that failed, so people hear what went wrong. ?>
  <div class="checkout-declined rounded-container outline-ring focus:outline-2 focus:outline-offset-2 js-checkout-declined" tabindex="-1" hidden>
    <?php component('alert', [
      'variant' => 'danger',
      'title'   => 'Your card was declined',
      'message' => 'You have not been charged. Try another card, or ask your bank why.',
    ]); ?>
  </div>
  <?php if (!$is_split): ?>
    <?php component('radio', [
      'legend'        => 'Pay with',
      'legend_hidden' => true,
      'name'          => 'payment',
      'id'            => 'checkout-payment',
      'variant'       => 'card',
      'options'       => $payments,
      'value'         => key($payments),
      'required'      => true,
      'class'         => 'checkout-choices sm:[&_.radio-options]:grid-cols-2',
    ]); ?>
  <?php endif; ?>
  <?php // Turned off while people pay in another way, so its fields are not checked. ?>
  <fieldset class="checkout-card grid min-w-0 gap-item js-checkout-card">
    <legend class="checkout-card-legend sr-only">Card details</legend>
    <div class="checkout-card-number relative">
      <?= $text_field(
        '',
        'Card number',
        'Enter the card number.',
        ['autocomplete' => 'cc-number', 'inputmode' => 'numeric'],
        ['id' => 'checkout-card-number', 'class' => 'js-checkout-number']
      ); ?>
      <?php // The logo of the card stays clear, and the others fade. Only for the eye: the number is what counts. ?>
      <span class="checkout-card-logos absolute top-0 right-0 flex h-5 items-center gap-tight">
        <?php foreach ($card_logos as $logo): ?>
          <span class="checkout-card-logo transition-opacity duration-fast motion-reduce:transition-none data-off:opacity-25 js-checkout-logo" data-brand="<?= e($logo); ?>">
            <?php component('icon-payment', ['name' => $logo]); ?>
          </span>
        <?php endforeach; ?>
      </span>
    </div>
    <div class="checkout-card-row grid grid-cols-2 gap-item">
      <?= $text_field(
        '',
        'Expiry date',
        'Enter the expiry date.',
        ['autocomplete' => 'cc-exp', 'inputmode' => 'numeric'],
        ['id' => 'checkout-card-expiry', 'hint' => 'Month and year, such as 04/28.', 'class' => 'js-checkout-expiry']
      ); ?>
      <?= $text_field(
        '',
        'CVC',
        'Enter the CVC.',
        ['autocomplete' => 'cc-csc', 'inputmode' => 'numeric', 'maxlength' => 4],
        ['id' => 'checkout-card-code', 'hint' => '3 digits on the back of the card.', 'class' => 'js-checkout-code']
      ); ?>
    </div>
    <?= $text_field(
      '',
      'Name on card',
      'Enter the name on the card.',
      ['autocomplete' => 'cc-name'],
      ['id' => 'checkout-card-name']
    ); ?>
  </fieldset>
  <div class="checkout-billing grid gap-item">
    <?php component('checkbox', [
      'label'   => 'The billing address is the same',
      'name'    => 'same_address',
      'id'      => 'checkout-same-address',
      'checked' => true,
      'class'   => 'js-checkout-same',
    ]); ?>
    <fieldset class="checkout-billing-address min-w-0 js-checkout-billing" hidden disabled>
      <legend class="checkout-billing-legend mb-item text-group-title text-strong">Billing address</legend>
      <?= $address_html('billing_', 'billing'); ?>
    </fieldset>
  </div>
</div>
<?php $payment_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<p class="checkout-terms text-hint text-muted">
  By placing your order you agree to our <?php component('link', ['label' => 'terms of sale', 'href' => $links['terms']]); ?>.
</p>
<?php $terms_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="checkout-actions grid gap-item">
  <?php component('button', [
    'label' => $pay_label,
    'type'  => 'submit',
    'size'  => 'lg',
    'icon'  => 'lock',
    'class' => 'checkout-pay w-full js-checkout-pay',
  ]); ?>
  <?= $terms_html; ?>
</div>
<?php $actions_html = ob_get_clean(); ?>

<?php
// Title => fields. Every view shows these four, in this order.
$sections = [
  'Contact'          => $contact_html,
  'Delivery address' => $address_html('', 'shipping'),
  'Delivery'         => $delivery_html,
  'Payment'          => $payment_html,
];
$section_html = fn (string $title): string => '<div class="checkout-group grid gap-item">'
  . '<h3 class="checkout-group-title text-card-title text-strong">' . e($title) . '</h3>' . $sections[$title] . '</div>';
?>

<?php ob_start(); ?>
<?php if ($is_steps): ?>
  <?php ob_start(); ?>
  <?php // What people chose in the steps before, with a way back. checkout.js fills in the text. ?>
  <dl class="checkout-review rounded-control bg-muted px-inset">
    <?php foreach (['address' => ['Deliver to', 1], 'delivery' => ['Delivery', 2]] as $name => [$label, $step]): ?>
      <div class="checkout-review-row flex items-start justify-between gap-item border-t border-border py-row-y-md first:border-t-0">
        <div class="checkout-review-text grid min-w-0 gap-tight">
          <dt class="checkout-review-label text-hint text-muted"><?= e($label); ?></dt>
          <dd class="checkout-review-value wrap-anywhere text-strong js-checkout-review-<?= e($name); ?>"></dd>
        </div>
        <dd class="checkout-review-action shrink-0">
          <?php component('button', [
            'label'      => 'Change',
            'variant'    => 'secondary',
            'size'       => 'sm',
            'class'      => 'checkout-review-change js-checkout-change',
            'attributes' => ['aria-label' => 'Change ' . strtolower($label), 'data-step' => $step],
          ]); ?>
        </dd>
      </div>
    <?php endforeach; ?>
  </dl>
  <?php $review_html = ob_get_clean(); ?>
  <div class="checkout-panel rounded-container border border-border bg-surface p-container-md sm:p-container-lg">
    <?php component('stepper', [
      'label'        => 'Checkout',
      'variant'      => 'inline',
      'submit_label' => $pay_label,
      'class'        => 'checkout-stepper max-lg:[&_.stepper-panel]:scroll-mt-24',
      'steps'        => [
        ['label' => 'Address', 'content' => $section_html('Contact') . $section_html('Delivery address')],
        ['label' => 'Delivery', 'content' => $section_html('Delivery')],
        ['label' => 'Payment', 'content' => $review_html . $section_html('Payment') . $terms_html],
      ],
    ]); ?>
  </div>
<?php elseif ($is_split): ?>
  <div class="checkout-express grid gap-item">
    <div class="checkout-wallets grid grid-cols-2 gap-related">
      <?php // The button component takes only line icons, so these use its classes around a logo. ?>
      <?php foreach ($wallets as $logo => $wallet): ?>
        <button class="checkout-wallet button button-secondary button-lg js-button js-checkout-wallet" type="button">
          <?php component('icon-payment', ['name' => $logo]); ?>
          <span class="checkout-wallet-label"><span class="sr-only">Pay with </span><?= e($wallet); ?></span>
        </button>
      <?php endforeach; ?>
    </div>
    <?php component('separator', ['label' => 'or pay by card']); ?>
  </div>
  <?php foreach (array_keys($sections) as $title): ?>
    <?= $section_html($title); ?>
  <?php endforeach; ?>
  <?= $actions_html; ?>
<?php else: ?>
  <?php foreach ($sections as $title => $fields): ?>
    <?php component('card', ['title' => $title, 'content' => $fields, 'padding' => 'lg', 'class' => 'checkout-section']); ?>
  <?php endforeach; ?>
  <?= $actions_html; ?>
<?php endif; ?>
<?php $fields_html = ob_get_clean(); ?>

<?php
$form_html = component_html('form', [
  'action'     => '#checkout',
  'content'    => $fields_html,
  // A field that gets focus from an error stays clear of the top, with its label and the bar on a small screen.
  'class'      => class_names(
    'checkout-form [&_:is(input,select,.form-summary)]:scroll-mt-28',
    $is_split ? 'gap-section' : ''
  ),
  'attributes' => ['id' => 'checkout-form'],
]);

// Label => [amount, class of the amount].
$amounts = ['Subtotal (' . $units . ($units === 1 ? ' item)' : ' items)') => [$money($subtotal), 'text-strong']];
if ($has_discount) {
  $amounts[$shop['discount']['code']] = ['−' . $money($shop['discount']['amount']), 'text-success'];
}
$amounts['Delivery'] = [$fee_label($fee), 'text-strong js-checkout-fee'];
$amounts['Tax']      = [$money($tax), 'text-strong'];
?>

<?php ob_start(); ?>
<div class="checkout-order grid gap-item max-lg:max-h-[60dvh] max-lg:overflow-y-auto max-lg:px-gutter max-lg:pb-item">
  <ul class="checkout-products grid gap-item" role="list">
    <?php foreach ($products as $product): ?>
      <li class="checkout-product">
        <?php component('item-product', [
          'name'   => $product['name'],
          'detail' => $product['detail'] . ', quantity ' . $product['quantity'],
          'image'  => asset('samples/homeware/' . $product['picture'] . '.webp'),
          'price'  => [
            'current' => $money($product['price'] * $product['quantity']),
            'old'     => isset($product['old_price']) ? $money($product['old_price'] * $product['quantity']) : '',
          ],
        ]); ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <dl class="checkout-amounts grid gap-related border-t border-border pt-item tabular-nums">
    <?php foreach ($amounts as $label => [$value, $value_class]): ?>
      <div class="checkout-amount flex justify-between gap-item">
        <dt class="checkout-amount-label"><?= e($label); ?></dt>
        <dd class="checkout-amount-value <?= e($value_class); ?>"><?= e($value); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
  <?php // The bar on a small screen, and the top of the split view, show the total already. ?>
  <?php if (!$is_split): ?>
    <dl class="checkout-total hidden items-baseline justify-between gap-item border-t border-border pt-item text-strong lg:flex">
      <dt class="checkout-total-label font-medium">Total</dt>
      <dd class="checkout-total-value text-page-title js-checkout-total"><?= e($total); ?></dd>
    </dl>
  <?php endif; ?>
</div>
<?php $order_html = ob_get_clean(); ?>

<?php // A bar that opens on a small screen, and always open from lg. It comes before the form, so its button does too. ?>
<?php ob_start(); ?>
<aside class="<?= e(class_names(
  'checkout-summary max-lg:sticky max-lg:top-0 max-lg:z-sticky max-lg:border-b max-lg:border-border max-lg:bg-surface',
  'lg:sticky lg:self-start',
  $is_split
    ? 'lg:top-0 lg:ml-auto lg:w-full lg:max-w-medium lg:px-gutter-lg lg:py-page-y'
    : 'max-lg:-mx-gutter max-lg:border-t lg:top-group lg:order-last lg:rounded-container lg:border lg:border-border lg:bg-surface lg:p-container-md'
)); ?>" aria-labelledby="checkout-summary-title">
  <div class="checkout-bar flex items-center justify-between gap-item px-gutter py-row-y-sm lg:hidden">
    <?php component('collapse', [
      'id'      => 'checkout-order',
      'trigger' => [
        'label'      => 'Show Order',
        'open_label' => 'Hide Order',
        'variant'    => 'ghost',
        'class'      => 'checkout-bar-toggle -ml-control-x-md',
      ],
    ]); ?>
    <p class="checkout-bar-total flex items-baseline gap-related text-strong">
      <span class="checkout-bar-label text-hint text-muted">Total</span>
      <span class="checkout-bar-value text-section-title js-checkout-total"><?= e($total); ?></span>
    </p>
  </div>
  <?php if ($is_split): ?>
    <div class="checkout-amount-due mb-section hidden gap-tight lg:grid">
      <h3 class="checkout-summary-title text-label text-body" id="checkout-summary-title">Order total</h3>
      <p class="checkout-amount-due-value text-5xl font-semibold tracking-tight text-strong js-checkout-total"><?= e($total); ?></p>
    </div>
  <?php else: ?>
    <h3 class="checkout-summary-title mb-item hidden text-card-title text-strong lg:block" id="checkout-summary-title">Order summary</h3>
  <?php endif; ?>
  <?php component('collapse', [
    'id'      => 'checkout-order',
    'content' => $order_html,
    'class'   => class_names(
      'checkout-order-collapse lg:[&>.collapse-panel]:h-auto!',
      'lg:[&>.collapse-panel]:[content-visibility:visible]!'
    ),
  ]); ?>
</aside>
<?php $summary_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="checkout-header flex flex-wrap items-end justify-between gap-item">
  <h2 class="checkout-title text-public-title text-strong" id="checkout-title">Checkout</h2>
  <?php component('button', [
    'label'   => 'Back to Cart',
    'href'    => $links['cart'],
    'variant' => 'secondary',
    'icon'    => 'arrow-left',
    'class'   => 'checkout-back',
  ]); ?>
</div>
<?php $header_html = ob_get_clean(); ?>

<section class="checkout js-checkout" id="checkout" aria-labelledby="checkout-title"<?= attributes($root_attributes); ?>>
  <?php if ($is_split): ?>
    <?php // The summary comes first here, so on a small screen the bar is above the heading. ?>
    <div class="checkout-body flex flex-col lg:grid lg:min-h-dvh lg:grid-cols-2 js-checkout-filled">
      <?= $summary_html; ?>
      <div class="checkout-main flex-1 border-border bg-surface lg:border-l">
        <div class="checkout-main-content grid w-full gap-section px-gutter py-section max-lg:mx-auto sm:max-w-reading lg:px-gutter-lg lg:py-page-y">
          <?= $header_html; ?>
          <?= $form_html; ?>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="checkout-inner mx-auto w-full max-w-page px-gutter py-section sm:py-page-y js-checkout-filled">
      <?= $header_html; ?>
      <div class="checkout-body mt-group flex flex-col gap-group lg:grid lg:grid-cols-3">
        <?= $summary_html; ?>
        <div class="checkout-main min-w-0 lg:col-span-2"><?= $form_html; ?></div>
      </div>
    </div>
  <?php endif; ?>

  <div class="checkout-done mx-auto max-w-page px-gutter py-page-y outline-none js-checkout-done" tabindex="-1" hidden>
    <?php component('empty', [
      'title'         => 'Order placed',
      'heading_level' => 2,
      'description'   => 'Thank you. We sent your receipt by email, and write again when your parcel is on its way.',
      'icon'          => 'circle-check',
      'actions'       => [
        ['label' => 'View Receipt', 'href' => $links['receipt']],
        ['label' => 'Continue Shopping', 'href' => $links['shop'], 'variant' => 'secondary'],
      ],
    ]); ?>
  </div>
  <p class="checkout-status sr-only js-checkout-status" role="status"></p>
</section>
