<?php
/**
 * Block:     cart-summary
 * Purpose:   Lets people check what they are about to buy, change it, and see what it costs before checkout.
 * Structure: page:   Section > heading, then the lines beside three cards: free delivery, promo code and order summary.
 *                    Each line can be left out of the order.
 *            table:  Section > heading, then lines with a price, quantity and total in columns, and the summary below.
 *            drawer: A cart button, and a drawer with the lines and the subtotal.
 *            All views > a line to undo a removal, and a message when the cart is empty.
 * Data:      $view, $products and $shop. price and old_price are for one piece, in dollars. stock is the most people can
 *            order, and a low one shows a badge. sold_out takes a product out of the total, so say in detail when it is
 *            back. $shop has the delivery fee, the amount for free delivery, the tax and the promo codes.
 * Behavior:  cart-summary.js, beside this file, updates the totals. Load it in scripts/app.js. Nothing is saved. In a
 *            real shop, check the prices, stock and promo codes on the server, and keep the codes out of the page.
 */

// page, table or drawer.
$view = $view ?? 'page';

// Sample content. Replace it with your own products, prices and links.
$shop_link     = '#cart-summary';
$product_link  = '#cart-summary';
$checkout_link = '#checkout';
$products      = [
  [
    'id'       => 'dome-table-lamp',
    'name'     => 'Dome Table Lamp',
    'detail'   => 'Chalk, 32 cm',
    'price'    => 84,
    'quantity' => 1,
    'stock'    => 8,
    'picture'  => 'dome-table-lamp',
  ],
  [
    'id'        => 'rounded-vase',
    'name'      => 'Rounded Vase',
    'detail'    => 'Sand stoneware',
    'price'     => 30,
    'old_price' => 38,
    'quantity'  => 1,
    'stock'     => 3,
    'picture'   => 'rounded-vase',
  ],
  [
    'id'       => 'everyday-mug',
    'name'     => 'Everyday Mug',
    'detail'   => 'White, dishwasher safe',
    'price'    => 18,
    'quantity' => 1,
    'stock'    => 24,
    'picture'  => 'straight-sided-mug',
  ],
  [
    'id'       => 'round-stool',
    'name'     => 'Round Stool',
    'detail'   => 'Back in February',
    'sold_out' => true,
    'picture'  => 'round-stool',
  ],
];

// tax_rate is a percentage. A promo code takes off a percent or an amount, from a minimum when it has one.
$shop = [
  'delivery_fee'  => 9,
  'free_delivery' => 150,
  'tax_rate'      => 6,
  'promo_codes'   => [
    'WELCOME10' => ['percent' => 10],
    'HOME20'    => ['amount' => 20, 'minimum' => 200],
  ],
];
$low_stock = 3;

// The first totals. cart-summary.js repeats this after each change.
$money     = fn (float $amount): string => '$' . number_format($amount, 2);
$available = array_filter($products, fn ($product) => empty($product['sold_out']));
$sum       = fn (callable $price): float => array_sum(array_map(
  fn ($product) => $price($product) * $product['quantity'],
  $available
));

$subtotal = $sum(fn ($product) => $product['price']);
$saving   = $sum(fn ($product) => $product['old_price'] ?? $product['price']) - $subtotal;
$units    = array_sum(array_column($available, 'quantity'));
$is_free  = $subtotal >= $shop['free_delivery'];
$delivery = $available === [] || $is_free ? 0 : $shop['delivery_fee'];
$tax      = round($subtotal * $shop['tax_rate'] / 100, 2);
$total    = $subtotal + $delivery + $tax;

$is_empty    = $products === [];
$count_label = count($products) . (count($products) === 1 ? ' product' : ' products');
$free_text   = $is_free
  ? 'You have free delivery'
  : $money($shop['free_delivery'] - $subtotal) . ' more for free delivery';

$root_attributes = [
  'data-delivery-fee'  => $shop['delivery_fee'],
  'data-free-delivery' => $shop['free_delivery'],
  'data-tax-rate'      => $shop['tax_rate'],
  'data-promo-codes'   => json_encode($shop['promo_codes']),
];

$line_attributes = fn (array $product): string => attributes([
  'data-name'      => $product['name'],
  'data-price'     => $product['price'] ?? null,
  'data-old-price' => $product['old_price'] ?? null,
]);

// What one line costs. The note is for more than one piece, so the script hides it until then.
$line_price = function (array $product) use ($money): array {
  $has_old = isset($product['old_price']);

  return [
    'current' => $money($product['price'] * $product['quantity']),
    'old'     => $has_old ? $money($product['old_price'] * $product['quantity']) : '',
    'note'    => $money($product['price']) . ' each',
    'align'   => 'end',
    'class'   => 'cart-summary-line-price shrink-0 js-cart-summary-line-price',
  ];
};

$quantity_html = fn (array $product): string => '<div class="cart-summary-quantity w-32 js-cart-summary-quantity">'
  . component_html('input-number', [
    'label' => 'Quantity of ' . $product['name'],
    'name'  => 'quantity[' . $product['id'] . ']',
    'id'    => 'cart-summary-quantity-' . $product['id'],
    'value' => $product['quantity'],
    'min'   => 1,
    'max'   => $product['stock'],
    'class' => '[&_.field-label]:sr-only',
  ]) . '</div>';

$remove = fn (array $product): array => [
  'label'     => 'Remove ' . $product['name'],
  'icon'      => 'trash',
  'icon_only' => true,
  'variant'   => 'ghost',
  'size'      => 'md',
  'class'     => 'cart-summary-remove js-cart-summary-remove',
];

// The table has its own columns for the price, the quantity and the button. $parts adds them for the other views.
$product_html = fn (array $product, array $parts = []): string => component_html('item-product', $parts + [
  'name'     => $product['name'],
  'href'     => $product_link,
  'detail'   => $product['detail'],
  'image'    => asset('samples/homeware/' . $product['picture'] . '.webp'),
  'badges'   => !empty($product['stock']) && $product['stock'] <= $low_stock
    ? [['label' => 'Only ' . $product['stock'] . ' left', 'variant' => 'warning']]
    : [],
  'sold_out' => !empty($product['sold_out']),
  'class'    => 'cart-summary-product',
]);
?>
<?php ob_start(); ?>
<li class="cart-summary-undo-row flex items-center justify-between gap-item border-t border-border py-row-y-md js-cart-summary-undo-row" hidden>
  <p class="cart-summary-undo-text min-w-0"><span class="cart-summary-undo-name font-medium text-strong js-cart-summary-undo-name"></span> removed</p>
  <?php component('button', [
    'label'   => 'Undo',
    'variant' => 'secondary',
    'size'    => 'sm',
    'icon'    => 'undo-2',
    'class'   => 'cart-summary-undo js-cart-summary-undo',
  ]); ?>
</li>
<?php $undo_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<?php // One line for the page and the drawer. Only the page lets people leave a product out of the order. ?>
<?php foreach ($products as $product): ?>
  <?php $is_sold_out = !empty($product['sold_out']); ?>
  <li class="cart-summary-item flex items-start gap-inset border-t border-border py-row-y-lg js-cart-summary-item"<?= $line_attributes($product); ?>>
    <?php if ($view === 'page'): ?>
      <?php // As tall as the picture, so the box stands beside its middle. ?>
      <div class="cart-summary-select flex h-16 shrink-0 items-center js-cart-summary-select">
        <?php component('checkbox', [
          'label'    => $is_sold_out ? $product['name'] . ' is sold out' : 'Buy ' . $product['name'],
          'name'     => 'products[]',
          'id'       => 'cart-summary-select-' . $product['id'],
          'value'    => $product['id'],
          'checked'  => !$is_sold_out,
          'disabled' => $is_sold_out,
          'class'    => '[&_.checkbox-text]:sr-only',
        ]); ?>
      </div>
    <?php endif; ?>
    <?= $product_html($product, $is_sold_out ? ['action' => $remove($product)] : [
      'price'    => $line_price($product),
      'controls' => $quantity_html($product),
      'action'   => $remove($product),
    ]); ?>
  </li>
<?php endforeach; ?>
<?= $undo_html; ?>
<?php $items_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="cart-summary-free-delivery js-cart-summary-free-delivery">
  <?php component('progress', [
    'label'        => 'Free delivery',
    'label_hidden' => true,
    'value'        => min($subtotal, $shop['free_delivery']),
    'max'          => $shop['free_delivery'],
    'value_text'   => $free_text,
    'value_hidden' => true,
    'hint'         => $free_text,
    'variant'      => $is_free ? 'success' : 'primary',
  ]); ?>
</div>
<?php $free_delivery_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<form class="cart-summary-promo flex items-start gap-related js-cart-summary-promo" autocomplete="off">
  <?php component('input', [
    'label'      => 'Promo code',
    'name'       => 'promo',
    'id'         => 'cart-summary-promo',
    'hint'       => 'First order? WELCOME10 takes 10% off.',
    'class'      => 'min-w-0 flex-1',
    'attributes' => ['autocapitalize' => 'characters', 'spellcheck' => 'false'],
  ]); ?>
  <?php // Lines up with the field: the label is 20px high, with a related gap below it. ?>
  <?php component('button', [
    'label'   => 'Apply',
    'type'    => 'submit',
    'variant' => 'secondary',
    'class'   => 'cart-summary-promo-apply mt-7',
  ]); ?>
</form>
<?php $promo_html = ob_get_clean(); ?>

<?php
// Name => [label, amount, note]. The note opens from a button beside the label.
$amounts = [
  'delivery' => [
    'Delivery',
    $available !== [] && $delivery === 0 ? 'Free' : $money($delivery),
    'Arrives in 2 to 4 days. Free from ' . $money($shop['free_delivery']) . ', after any discount.',
  ],
  'tax'      => [
    'Estimated tax',
    $money($tax),
    $shop['tax_rate'] . '% of your products. You see the final tax after you enter your address.',
  ],
];
?>
<?php ob_start(); ?>
<div class="cart-summary-totals grid gap-item">
  <dl class="cart-summary-amounts grid gap-related tabular-nums">
    <div class="cart-summary-amount flex justify-between gap-item">
      <dt class="cart-summary-amount-label">Subtotal (<span class="cart-summary-units js-cart-summary-units"><?= e($units . ($units === 1 ? ' item' : ' items')); ?></span>)</dt>
      <dd class="cart-summary-amount-value text-strong js-cart-summary-subtotal"><?= e($money($subtotal)); ?></dd>
    </div>
    <div class="cart-summary-amount flex items-center justify-between gap-item js-cart-summary-discount-row" hidden>
      <dt class="cart-summary-amount-label flex items-center gap-tight">
        <span class="cart-summary-discount-code font-medium text-strong js-cart-summary-discount-code"></span>
        <?php component('button', [
          'label'     => 'Remove promo code',
          'icon'      => 'x',
          'icon_only' => true,
          'variant'   => 'ghost',
          'size'      => 'sm',
          'class'     => 'cart-summary-discount-remove -my-1 js-cart-summary-discount-remove',
        ]); ?>
      </dt>
      <dd class="cart-summary-amount-value text-right text-success js-cart-summary-discount"></dd>
    </div>
    <?php foreach ($amounts as $name => [$label, $amount, $note]): ?>
      <div class="cart-summary-amount flex items-center justify-between gap-item">
        <dt class="cart-summary-amount-label flex items-center gap-tight">
          <?= e($label); ?>
          <?php component('tooltip', [
            'id'      => 'cart-summary-' . $name . '-note',
            'open_on' => 'click',
            'content' => e($note),
            'trigger' => [
              'label'     => 'About ' . strtolower($label),
              'icon'      => 'info',
              'icon_only' => true,
              'variant'   => 'ghost',
              'size'      => 'sm',
              'class'     => 'cart-summary-amount-note -my-1',
            ],
          ]); ?>
        </dt>
        <dd class="cart-summary-amount-value text-strong js-cart-summary-<?= e($name); ?>"><?= e($amount); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
  <div class="cart-summary-total grid gap-tight border-t border-border pt-item">
    <dl class="cart-summary-total-line flex items-baseline justify-between gap-item text-strong">
      <dt class="cart-summary-total-label font-medium">Total</dt>
      <dd class="cart-summary-total-value text-page-title js-cart-summary-total"><?= e($money($total)); ?></dd>
    </dl>
    <p class="cart-summary-saving text-right font-medium text-success js-cart-summary-saving"<?= attributes(['hidden' => $saving <= 0]); ?>>
      You save <?= e($money($saving)); ?>
    </p>
  </div>
</div>
<?php $totals_html = ob_get_clean(); ?>

<?php
// A link cannot be turned off, so a disabled button takes its place while nothing is selected.
$checkout_button = ['label' => 'Check Out', 'size' => 'lg'];
$checkout_html   = fn (string $class = ''): string => '<div class="' . e(class_names('cart-summary-checkout', $class)) . '">'
  . component_html('button', $checkout_button + [
    'href'       => $checkout_link,
    'class'      => 'cart-summary-checkout-link w-full js-cart-summary-checkout',
    'attributes' => ['hidden' => $available === []],
  ])
  . component_html('button', $checkout_button + [
    'disabled'   => true,
    'class'      => 'cart-summary-checkout-off w-full js-cart-summary-checkout-off',
    'attributes' => ['hidden' => $available !== []],
  ]) . '</div>';

$continue = ['label' => 'Continue Shopping', 'variant' => 'secondary'];
?>

<?php ob_start(); ?>
<div class="cart-summary-empty js-cart-summary-empty"<?= attributes(['hidden' => !$is_empty]); ?>>
  <?php component('empty', [
    'title'       => 'Your cart is empty',
    'description' => 'Products you add show up here, with their total.',
    'icon'        => 'shopping-cart',
    'actions'     => [
      $view === 'drawer'
        ? ['label' => 'Continue Shopping', 'class' => 'js-dialog-close']
        : ['label' => 'Continue Shopping', 'href' => $shop_link],
      ['label' => 'Undo', 'variant' => 'secondary', 'icon' => 'undo-2', 'class' => 'cart-summary-undo js-cart-summary-undo'],
    ],
  ]); ?>
</div>
<?php $empty_html = ob_get_clean(); ?>

<?php $status_html = '<p class="cart-summary-status sr-only js-cart-summary-status" role="status"></p>'; ?>

<?php if ($view === 'drawer'): ?>
  <section class="cart-summary mx-auto w-full max-w-page px-gutter py-section js-cart-summary" id="cart-summary" aria-labelledby="cart-summary-title"<?= attributes($root_attributes); ?>>
    <?php // Stands for the header of your page. ?>
    <div class="cart-summary-header flex items-center justify-between gap-item">
      <h2 class="cart-summary-title text-section-title text-strong" id="cart-summary-title">Made for everyday rooms</h2>
      <?php component('button', [
        'label'      => 'Open Cart',
        'variant'    => 'secondary',
        'icon'       => 'shopping-cart',
        'class'      => 'cart-summary-open js-dialog-open',
        'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'cart-summary-drawer'],
      ]); ?>
    </div>

    <?php ob_start(); ?>
    <div class="cart-summary-content">
      <div class="cart-summary-lines grid gap-item js-cart-summary-filled"<?= attributes(['hidden' => $is_empty]); ?>>
        <?= $free_delivery_html; ?>
        <ul class="cart-summary-items" role="list"><?= $items_html; ?></ul>
      </div>
      <?= $empty_html; ?>
      <?= $status_html; ?>
    </div>
    <?php $drawer_content = ob_get_clean(); ?>

    <?php ob_start(); ?>
    <div class="cart-summary-footer grid gap-item js-cart-summary-filled"<?= attributes(['hidden' => $is_empty]); ?>>
      <div class="cart-summary-subtotal grid gap-tight">
        <dl class="cart-summary-subtotal-line flex items-baseline justify-between gap-item text-strong">
          <dt class="cart-summary-subtotal-label font-medium">Subtotal</dt>
          <dd class="cart-summary-subtotal-value text-section-title js-cart-summary-subtotal"><?= e($money($subtotal)); ?></dd>
        </dl>
        <p class="cart-summary-subtotal-note text-hint text-muted">Delivery and tax are added at checkout.</p>
      </div>
      <?= $checkout_html(); ?>
    </div>
    <?php $drawer_footer = ob_get_clean(); ?>

    <?php component('drawer', [
      'id'      => 'cart-summary-drawer',
      'title'   => 'Your cart',
      'content' => $drawer_content,
      'footer'  => $drawer_footer,
      'class'   => 'cart-summary-drawer',
    ]); ?>
  </section>
<?php else: ?>
  <section class="cart-summary js-cart-summary" id="cart-summary" aria-labelledby="cart-summary-title"<?= attributes($root_attributes); ?>>
    <div class="cart-summary-inner mx-auto w-full max-w-page px-gutter py-section sm:py-page-y">
      <div class="cart-summary-header flex flex-wrap items-end justify-between gap-item">
        <div class="cart-summary-heading grid gap-tight">
          <h2 class="cart-summary-title text-public-title text-strong" id="cart-summary-title">Your cart</h2>
          <p class="cart-summary-count text-lg js-cart-summary-count"><?= e($count_label); ?></p>
        </div>
        <?php component('button', $continue + [
          'href'  => $shop_link,
          'icon'  => 'arrow-left',
          'class' => 'cart-summary-continue',
        ]); ?>
      </div>

      <?php if ($view === 'table'): ?>
        <div class="cart-summary-body mt-group grid gap-group js-cart-summary-filled"<?= attributes(['hidden' => $is_empty]); ?>>
          <div class="cart-summary-lines rounded-container border border-border bg-surface px-container-md">
            <?php // Only for the eye. Each value has its own label, which shows when the columns stack. ?>
            <div class="cart-summary-columns hidden grid-cols-12 gap-item py-row-y-md text-sm text-muted md:grid" aria-hidden="true">
              <span class="cart-summary-column col-span-5">Product</span>
              <span class="cart-summary-column col-span-2">Price</span>
              <span class="cart-summary-column col-span-2">Quantity</span>
              <span class="cart-summary-column col-span-2 text-right">Total</span>
            </div>
            <ul class="cart-summary-items max-md:-mt-px" role="list">
              <?php foreach ($products as $product): ?>
                <?php $is_sold_out = !empty($product['sold_out']); ?>
                <li class="cart-summary-item relative grid grid-cols-2 items-center gap-x-item gap-y-inset border-t border-border py-row-y-lg md:grid-cols-12 js-cart-summary-item"<?= $line_attributes($product); ?>>
                  <div class="cart-summary-cell col-span-2 pr-control-lg md:col-span-5 md:pr-0"><?= $product_html($product); ?></div>
                  <?php if ($is_sold_out): ?>
                    <p class="cart-summary-cell col-span-2 text-muted md:col-span-6">Not in your total</p>
                  <?php else: ?>
                    <p class="cart-summary-cell hidden text-body tabular-nums md:col-span-2 md:block">
                      <span class="cart-summary-cell-label sr-only">Price </span><?= e($money($product['price'])); ?>
                    </p>
                    <div class="cart-summary-cell md:col-span-2"><?= $quantity_html($product); ?></div>
                    <?php // The unit price has its own column from md, so the note is for small screens. ?>
                    <div class="cart-summary-cell justify-self-end tabular-nums md:col-span-2 md:[&_.price-note]:hidden">
                      <span class="cart-summary-cell-label sr-only">Total </span><?php component('price', $line_price($product)); ?>
                    </div>
                  <?php endif; ?>
                  <div class="cart-summary-cell absolute top-row-y-lg right-0 -mr-2 md:static md:justify-self-end"><?php component('button', $remove($product)); ?></div>
                </li>
              <?php endforeach; ?>
              <?= $undo_html; ?>
            </ul>
          </div>
          <div class="cart-summary-side grid items-start gap-group md:grid-cols-2">
            <div class="cart-summary-extras grid gap-group md:max-w-narrow"><?= $free_delivery_html; ?><?= $promo_html; ?></div>
            <div class="cart-summary-order grid gap-item"><?= $totals_html; ?><?= $checkout_html('max-md:hidden'); ?></div>
          </div>
        </div>
      <?php else: ?>
        <div class="cart-summary-body mt-group grid gap-group lg:grid-cols-3 js-cart-summary-filled"<?= attributes(['hidden' => $is_empty]); ?>>
          <div class="cart-summary-lines self-start rounded-container border border-border bg-surface px-container-md lg:col-span-2">
            <div class="cart-summary-select-all py-row-y-md js-cart-summary-select-all">
              <?php component('checkbox', [
                'label'   => 'Select all',
                'name'    => 'select_all',
                'id'      => 'cart-summary-select-all',
                'checked' => $available !== [],
              ]); ?>
            </div>
            <ul class="cart-summary-items" role="list"><?= $items_html; ?></ul>
          </div>
          <div class="cart-summary-side grid gap-item lg:sticky lg:top-group lg:self-start">
            <?php component('card', ['content' => $free_delivery_html, 'class' => 'cart-summary-free-delivery-card']); ?>
            <?php component('card', ['content' => $promo_html, 'class' => 'cart-summary-promo-card']); ?>
            <?php component('card', [
              'title'   => 'Order summary',
              'content' => '<div class="cart-summary-order grid gap-group">' . $totals_html . $checkout_html('max-lg:hidden')
                . '</div>',
              'class'   => 'cart-summary-order-card',
            ]); ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="cart-summary-empty-place mt-group"><?= $empty_html; ?></div>
      <?= $status_html; ?>
    </div>

    <?php // Follows the screen until the end of the cart, so the total and the button are always within reach. ?>
    <div class="<?= e(class_names(
      'cart-summary-bar sticky bottom-0 z-sticky border-t border-border bg-surface px-gutter pt-row-y-md',
      'pb-[max(var(--spacing-row-y-md),env(safe-area-inset-bottom))] js-cart-summary-filled',
      $view === 'table' ? 'md:hidden' : 'lg:hidden'
    )); ?>"<?= attributes(['hidden' => $is_empty]); ?>>
      <div class="cart-summary-bar-content flex items-center justify-between gap-item">
        <p class="cart-summary-bar-total grid">
          <span class="cart-summary-bar-label text-hint text-muted">Total</span>
          <span class="cart-summary-bar-value text-section-title text-strong js-cart-summary-total"><?= e($money($total)); ?></span>
        </p>
        <?= $checkout_html('min-w-40'); ?>
      </div>
    </div>
  </section>
<?php endif; ?>
