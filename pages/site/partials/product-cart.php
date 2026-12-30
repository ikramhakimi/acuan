<?php
/**
 * The parts of the product page that change with the cart: whether the product is in it, the main button and the bar.
 * Returns their HTML by name: status ('' when the product is not in the cart), actions and bar. See product_cart_parts().
 * With the most that people can order in the cart, the button opens the cart instead of adding more.
 * Data: $product.
 */
$in_cart      = cart_quantity($product['id']);
$left         = cart_limit($product) - $in_cart;
$is_full      = $left < 1;
$add_label    = $in_cart > 0 ? 'Add More' : 'Add to Cart';
$status_label = $is_full ? 'In your cart' : $in_cart . ' in your cart';

$cart_link = [
  'href'       => preview_order_url('cart'),
  'attributes' => ['data-dialog' => 'cart-drawer'],
];

ob_start();
if ($in_cart > 0): ?>
  <p class="product-in-cart flex flex-wrap items-center gap-x-related text-strong">
    <?php component('status', ['label' => $status_label, 'variant' => 'success', 'icon' => 'check', 'class' => 'font-medium']); ?>
    <?php if (!$is_full): ?>
      <span aria-hidden="true">·</span>
      <?php component('link', [
        'label' => 'View cart',
        'class' => 'pointer-coarse:py-row-y-md js-dialog-open js-cart-open',
      ] + $cart_link); ?>
    <?php endif; ?>
  </p>
<?php endif;
$status = trim((string) ob_get_clean());

ob_start();
if (!$is_full && !$product['prescription']) {
  component('input-number', [
    'label' => 'Quantity',
    'name'  => 'quantity',
    'id'    => 'product-quantity',
    'value' => '1',
    'min'   => 1,
    'max'   => $left,
    // The side space of the (-) and (+) buttons matches the 7px above and below them inside the 44px box.
    'class' => class_names(
      'max-w-36 [&_.input-group-box]:h-control-lg',
      'pointer-fine:[&_.input-group-start]:pl-[calc((var(--spacing-control-lg)-var(--spacing-control-sm)-2px)/2)]',
      'pointer-fine:[&_.input-group-end]:pr-[calc((var(--spacing-control-lg)-var(--spacing-control-sm)-2px)/2)]'
    ),
  ]);
}
component('button', ($is_full ? $cart_link : ['type' => 'submit']) + [
  'label' => $is_full ? 'View Cart' : $add_label,
  'size'  => 'lg',
  'class' => class_names('min-w-0 flex-1 js-product-cart-button', $is_full ? 'js-dialog-open js-cart-open' : ''),
]);
$actions = trim((string) ob_get_clean());

ob_start();
?>
<div class="grid min-w-0">
  <p class="truncate font-medium text-strong"><?= e($product['name']); ?></p>
  <p class="text-sm tabular-nums">
    <?= e(site_price($product['price'])); ?>
    <?php if ($in_cart > 0): ?>
      <span class="whitespace-nowrap">· <?= e($status_label); ?></span>
    <?php endif; ?>
  </p>
</div>
<div class="flex shrink-0 items-center gap-group">
  <p class="hidden md:block">Free delivery · 1–2 working days</p>
  <?php // Sends the form in the buy column, so both buttons use the same quantity. ?>
  <?php component('button', ($is_full ? $cart_link : ['type' => 'submit', 'attributes' => ['form' => 'product-form']]) + [
    'label' => $is_full ? 'View Cart' : $add_label,
    'class' => class_names(
      'pointer-coarse:h-control-lg js-product-cart-button',
      $is_full ? 'js-dialog-open js-cart-open' : ''
    ),
  ]); ?>
</div>
<?php
return ['status' => $status, 'actions' => $actions, 'bar' => trim((string) ob_get_clean())];
