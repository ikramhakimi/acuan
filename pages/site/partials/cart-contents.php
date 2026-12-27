<?php
// Lines and total of the cart, in the drawer and on the cart page. cart.js replaces it after every change.
$cart_lines = cart_lines();
$cart_total = array_sum(array_column($cart_lines, 'amount'));

// The product removed last, once, so people can put it back.
$cart_removed = $_SESSION['cart_removed'] ?? null;
if ($cart_removed !== null) {
  unset($_SESSION['cart_removed']);
}
$cart_removed_name = site_data('products')[$cart_removed['id'] ?? '']['name'] ?? '';

$cart_shop_action = ['label' => 'Browse Products', 'href' => url('shop'), 'class' => 'w-full max-w-narrow'];

$cart_summary_classes = class_names(
  'cart-summary grid gap-item pt-item',
  'in-[.drawer]:relative in-[.drawer]:-bottom-container-lg in-[.drawer]:-mx-container-lg in-[.drawer]:mt-auto',
  'in-[.drawer]:-mb-container-lg in-[.drawer]:bg-surface in-[.drawer]:px-container-lg in-[.drawer]:pb-container-lg',
  '[@media(min-height:30rem)]:in-[.drawer]:sticky',
  'before:pointer-events-none before:absolute before:inset-x-0 before:bottom-full before:hidden before:h-group',
  'before:bg-linear-to-t before:from-surface before:to-transparent in-[.drawer]:before:block'
);

// What an empty cart offers depends on the assessment: not sent, with the doctor, or reviewed.
$cart_empty_states = [
  'none'     => [
    'description' => 'Not sure what your hair needs? Answer 10 short questions and a doctor will review them for free.',
    'actions'     => [
      ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'w-full max-w-narrow js-assessment-start'],
      ['variant' => 'secondary'] + $cart_shop_action,
    ],
  ],
  'pending'  => [
    'description' => 'Your answers are with our doctor. Browse everyday care while you wait.',
    'actions'     => [
      $cart_shop_action,
      ['label' => 'View Assessment', 'variant' => 'secondary', 'href' => url('account'), 'class' => 'w-full max-w-narrow'],
    ],
  ],
  'reviewed' => [
    'description' => 'Our doctor has reviewed your answers and picked the products below.',
    'actions'     => [
      ['label' => 'View Assessment', 'href' => url('account'), 'class' => 'w-full max-w-narrow'],
      ['variant' => 'secondary'] + $cart_shop_action,
    ],
  ],
];
?>
<?php if ($cart_removed_name !== ''): ?>
  <form class="cart-undo mb-item flex items-center justify-between gap-item rounded-container bg-muted py-related pr-related pl-item js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= e($cart_removed['id']); ?>">
    <input type="hidden" name="quantity" value="<?= e($cart_removed['quantity']); ?>">
    <p class="min-w-0"><?= e($cart_removed_name); ?> removed</p>
    <?php component('button', [
      'label'      => 'Undo',
      'type'       => 'submit',
      'variant'    => 'secondary',
      'size'       => 'sm',
      'attributes' => ['aria-label' => 'Undo: put ' . $cart_removed_name . ' back'],
    ]); ?>
  </form>
<?php endif; ?>
<?php if ($cart_lines === []): ?>
  <?php component('empty', $cart_empty_states[assessment_status()] + [
    'icon'          => 'shopping-bag',
    'title'         => 'Your cart is empty',
    'heading_level' => 3,
    'class'         => '[&_.empty-actions]:w-full',
  ]); ?>
  <?php include __DIR__ . '/cart-suggestions.php'; ?>
<?php else: ?>
  <ul class="cart-lines grid gap-related" role="list">
    <?php foreach ($cart_lines as ['product' => $line_product, 'quantity' => $line_quantity, 'amount' => $line_amount]): ?>
      <?php $line_id = $line_product['id']; ?>
      <li class="cart-line flex gap-inset rounded-container-lg bg-mist p-inset">
        <div class="cart-line-photo w-16 shrink-0">
          <?php component('image', ['src' => asset(product_photo($line_id)), 'ratio' => 'square']); ?>
        </div>
        <div class="cart-line-body grid min-w-0 flex-1 gap-related">
          <div class="flex items-start justify-between gap-item">
            <?php component('link', [
              'label'   => $line_product['name'],
              'href'    => product_url($line_id),
              'variant' => 'standalone',
              'class'   => 'font-medium text-strong',
            ]); ?>
            <p class="shrink-0 font-medium text-strong tabular-nums"><?= e(site_price($line_amount)); ?></p>
          </div>
          <div class="flex flex-wrap items-center justify-between gap-x-item gap-y-related">
            <form class="cart-line-quantity flex items-center gap-related js-cart-form js-cart-quantity" method="post" action="<?= e(url('cart')); ?>">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= e($line_id); ?>">
              <div class="w-32">
                <?php component('input-number', [
                  'label' => 'Quantity of ' . $line_product['name'],
                  'name'  => 'quantity',
                  'id'    => 'cart-quantity-' . $line_id,
                  'value' => (string) $line_quantity,
                  'min'   => 1,
                  'max'   => $line_product['stock'],
                  'class' => '[&_.field-label]:sr-only',
                ]); ?>
              </div>
              <?php component('button', [
                'label'   => 'Update',
                'type'    => 'submit',
                'variant' => 'secondary',
                'class'   => '[@media(scripting:enabled)]:hidden',
              ]); ?>
            </form>
            <form class="cart-line-remove js-cart-form" method="post" action="<?= e(url('cart')); ?>">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="id" value="<?= e($line_id); ?>">
              <?php component('button', [
                'label'      => 'Remove',
                'type'       => 'submit',
                'variant'    => 'ghost',
                'size'       => 'sm',
                'class'      => '-mr-control-x-sm',
                'attributes' => ['id' => 'cart-remove-' . $line_id, 'aria-label' => 'Remove ' . $line_product['name']],
              ]); ?>
            </form>
          </div>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php include __DIR__ . '/cart-suggestions.php'; ?>
  <?php // In the drawer the summary stays in view while the products scroll, unless the screen is too short for both. ?>
  <div class="<?= e($cart_summary_classes); ?>">
    <p class="cart-delivery flex items-baseline justify-between gap-item">Delivery, 1–2 working days <span>Free</span></p>
    <p class="cart-total flex items-baseline justify-between gap-item text-lg font-semibold text-strong">
      Total <span class="tabular-nums"><?= e(site_price($cart_total)); ?></span>
    </p>
    <?php component('button', [
      'label'         => 'Proceed to Checkout',
      'size'          => 'lg',
      'shape'         => 'pill',
      'href'          => url('checkout'),
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
      'class'         => 'w-full',
    ]); ?>
  </div>
<?php endif; ?>
