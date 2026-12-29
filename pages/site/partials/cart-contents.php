<?php
// Lines and total of the cart in the drawer. cart.js replaces it after every change. The cart page has cart-page.php.
$cart_lines = cart_lines();
$cart_total = array_sum(array_column($cart_lines, 'amount'));

$cart_summary_classes = class_names(
  'cart-summary grid gap-item pt-item',
  'in-[.drawer]:relative in-[.drawer]:-bottom-container-lg in-[.drawer]:-mx-container-lg in-[.drawer]:mt-auto',
  'in-[.drawer]:-mb-container-lg in-[.drawer]:bg-mist in-[.drawer]:px-container-lg in-[.drawer]:pb-container-lg',
  '[@media(min-height:30rem)]:in-[.drawer]:sticky',
  'before:pointer-events-none before:absolute before:inset-x-0 before:bottom-full before:hidden before:h-group',
  'before:bg-linear-to-t before:from-mist before:to-transparent in-[.drawer]:before:block'
);
?>
<?php include __DIR__ . '/cart-undo.php'; ?>
<?php if ($cart_lines === []): ?>
  <?php include __DIR__ . '/cart-empty.php'; ?>
  <?php include __DIR__ . '/cart-suggestions.php'; ?>
<?php else: ?>
  <ul class="cart-lines grid gap-related" role="list">
    <?php foreach ($cart_lines as ['product' => $line_product, 'quantity' => $line_quantity, 'amount' => $line_amount]): ?>
      <?php $line_id = $line_product['id']; ?>
      <li class="cart-line flex gap-inset rounded-container-lg bg-mist p-inset in-[.drawer]:bg-surface">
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
                  'max'   => cart_limit($line_product),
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
      'href'          => preview_order_url('checkout'),
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
      'class'         => 'w-full',
    ]); ?>
  </div>
<?php endif; ?>
