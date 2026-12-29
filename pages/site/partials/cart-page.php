<?php
/**
 * The cart page: products, the summary, then a set to swap to or single products. cart.js replaces it after every change.
 * Every form here includes cart-view.php, so the answer is this file and not the contents of the drawer.
 */
require_once __DIR__ . '/page-shell.php';

$cart_view        = 'page';
$cart_lines       = cart_lines();
$cart_count       = cart_count();
$cart_empty_level = 2;
$suggest_offer    = cart_set_offer();
$cart_shop        = require __DIR__ . '/../data/shop.php';

// One section below the cart: the set, or single products when there is no set to offer.
$cart_suggestions = cart_suggestions($cart_lines);

ob_start();
include __DIR__ . '/cart-undo.php';

if ($cart_lines === []): ?>
  <div class="cart-empty rounded-container border border-border bg-surface [&_.empty-actions]:max-w-narrow">
    <?php include __DIR__ . '/cart-empty.php'; ?>
  </div>
<?php else: ?>
  <?php page_section_card('cart-items', 'Items', '', function () use ($cart_lines, $cart_shop, $cart_view): void { ?>
    <ul class="contents" role="list">
      <?php foreach ($cart_lines as ['product' => $product, 'quantity' => $quantity, 'amount' => $amount]): ?>
        <?php
        $id     = $product['id'];
        $saving = product_saving($product) * $quantity;
        $items  = array_map(fn (string $item): string => shop_products()[$item]['name'] ?? '', $product['items'] ?? []);
        $facts  = [$product['format'], $items === [] ? $product['size'] : count($items) . ' items'];
        ?>
        <li class="cart-line flex items-start gap-item rounded-container bg-muted p-container">
          <div class="cart-line-photo w-20 shrink-0 sm:w-32">
            <?php component('image', ['src' => asset(product_photo($id)), 'ratio' => 'square']); ?>
          </div>
          <div class="cart-line-body grid min-w-0 flex-1 gap-inset sm:min-h-32 sm:content-between">
            <div class="flex items-start justify-between gap-related">
              <div class="grid min-w-0 gap-related">
                <h3 class="text-lg font-semibold text-strong">
                  <?php component('link', ['label' => $product['name'], 'href' => product_url($id), 'variant' => 'standalone']); ?>
                </h3>
                <ul class="flex flex-wrap gap-tight" role="list" aria-label="Product details">
                  <?php foreach ($facts as $fact): ?>
                    <li class="flex"><?php component('badge', ['label' => $fact, 'class' => 'bg-surface!']); ?></li>
                  <?php endforeach; ?>
                  <?php if ($product['stock'] <= $cart_shop['low_stock']): ?>
                    <li class="flex"><?php component('badge', ['label' => 'Only ' . $product['stock'] . ' left', 'variant' => 'warning']); ?></li>
                  <?php endif; ?>
                </ul>
                <?php if ($items !== []): ?>
                  <p class="text-pretty"><?= e(implode(' + ', $items)); ?></p>
                <?php endif; ?>
              </div>
              <form class="cart-line-remove -mt-tight -mr-tight shrink-0 js-cart-form" method="post" action="<?= e(url('cart')); ?>">
                <?php include __DIR__ . '/cart-view.php'; ?>
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="id" value="<?= e($id); ?>">
                <?php component('button', [
                  'label'      => 'Remove ' . $product['name'],
                  'type'       => 'submit',
                  'variant'    => 'ghost',
                  'size'       => 'compact',
                  'icon'       => 'x',
                  'icon_only'  => true,
                  'attributes' => ['id' => 'cart-remove-' . $id],
                ]); ?>
              </form>
            </div>
            <div class="flex flex-wrap items-center gap-x-item gap-y-related">
              <form class="cart-line-quantity flex items-center gap-related js-cart-form js-cart-quantity" method="post" action="<?= e(url('cart')); ?>">
                <?php include __DIR__ . '/cart-view.php'; ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= e($id); ?>">
                <div class="w-32">
                  <?php component('input-number', [
                    'label' => 'Quantity of ' . $product['name'],
                    'name'  => 'quantity',
                    'id'    => 'cart-quantity-' . $id,
                    'value' => (string) $quantity,
                    'min'   => 1,
                    'max'   => cart_limit($product),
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
              <div class="cart-line-price grid tabular-nums">
                <p class="flex flex-wrap items-baseline gap-x-related">
                  <span class="text-lg font-semibold text-strong"><?= e(site_price($amount)); ?></span>
                  <?php if ($quantity > 1): ?>
                    <span><?= e(site_price($product['price'])); ?> each</span>
                  <?php endif; ?>
                </p>
                <?php if ($saving > 0): ?>
                  <p class="flex flex-wrap items-baseline gap-x-related text-sm">
                    <s><span class="sr-only">Regular price </span><?= e(site_price($amount + $saving)); ?></s>
                    <span class="font-medium text-success">Save <?= e(site_price($saving)); ?></span>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php }); ?>
  <div class="cart-continue">
    <?php component('button', [
      'label'   => 'Continue Shopping',
      'href'    => url('shop'),
      'variant' => 'secondary',
      'icon'    => 'arrow-left',
    ]); ?>
  </div>
<?php endif; ?>
<?php
$cart_content = ob_get_clean();
$cart_side    = [];

if ($cart_lines !== []) {
  $order_lines  = $cart_lines;
  // Small screens have the button in the bar at the bottom.
  $order_action = [
    'label'         => 'Proceed to Checkout',
    'href'          => url('checkout'),
    'icon'          => 'arrow-right',
    'icon_position' => 'end',
    'class'         => 'max-lg:hidden',
  ];

  ob_start();
  include __DIR__ . '/sidebar-order.php';
  $cart_side = ['label' => 'Order Summary', 'content' => ob_get_clean(), 'is_last' => true];
}

ob_start();
?>
<?php if ($suggest_offer !== null): ?>
  <?php $suggest_in_section = true; ?>
  <section class="cart-set-section mx-auto grid w-full max-w-page gap-group px-gutter" aria-labelledby="cart-set-title">
    <div class="flex flex-wrap items-center justify-between gap-x-item gap-y-related">
      <h2 class="text-3xl font-display font-normal text-strong" id="cart-set-title"><?= e($suggest_offer['title']); ?></h2>
      <?php if ($suggest_offer['saving'] > 0): ?>
        <?php component('badge', ['label' => 'Save ' . site_price($suggest_offer['saving']), 'variant' => 'success']); ?>
      <?php endif; ?>
    </div>
    <div class="[&_.cart-suggestions]:mt-0"><?php include __DIR__ . '/cart-set-offer.php'; ?></div>
  </section>
<?php elseif ($cart_suggestions['items'] !== []): ?>
  <?php
  // One product fills the row, so a short list does not leave a gap.
  $suggest_columns = [1 => '', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3'][count($cart_suggestions['items'])];
  ?>
  <section class="cart-more mx-auto grid w-full max-w-page gap-group px-gutter" aria-labelledby="cart-more-title">
    <h2 class="text-3xl font-display font-normal text-strong" id="cart-more-title"><?= e($cart_suggestions['title']); ?></h2>
    <ul class="<?= e(class_names('cart-more-list grid grid-cols-1 gap-inset', $suggest_columns)); ?>" role="list">
      <?php foreach ($cart_suggestions['items'] as $item): ?>
        <li class="cart-more-item flex items-center gap-item rounded-container border border-border bg-surface p-inset">
          <div class="w-24 shrink-0 sm:w-32">
            <?php component('image', ['src' => asset(product_photo($item['id'])), 'ratio' => 'square']); ?>
          </div>
          <div class="grid min-w-0 flex-1 gap-inset">
            <div class="grid gap-tight">
              <h3 class="text-lg font-semibold text-strong">
                <?php component('link', ['label' => $item['name'], 'href' => product_url($item['id']), 'variant' => 'standalone']); ?>
              </h3>
              <p class="text-pretty"><?= e($item['summary']); ?></p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-x-item gap-y-related">
              <p class="flex flex-wrap items-baseline gap-x-related tabular-nums">
                <span class="font-medium text-strong"><?= e(site_price($item['price'])); ?></span>
                <?php if (product_saving($item) > 0): ?>
                  <s class="text-sm"><span class="sr-only">Regular price </span><?= e(site_price($item['regular_price'])); ?></s>
                <?php endif; ?>
              </p>
              <form class="js-cart-form" method="post" action="<?= e(url('cart')); ?>">
                <?php include __DIR__ . '/cart-view.php'; ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= e($item['id']); ?>">
                <?php component('button', [
                  'label'      => 'Add to Cart',
                  'type'       => 'submit',
                  'variant'    => 'secondary',
                  'attributes' => ['id' => 'cart-suggest-' . $item['id'], 'aria-label' => 'Add to Cart: ' . $item['name']],
                ]); ?>
              </form>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>
<?php if ($cart_lines !== []): ?>
  <?php // Quiet and last, so it does not compete with the checkout. An empty cart has its own button. ?>
  <?php if (assessment_status() === 'none'): ?>
    <p class="cart-assessment mx-auto w-full max-w-page px-gutter text-pretty">
      Not sure what your hair needs?
      <?php component('link', [
        'label' => 'Take the free assessment',
        'href'  => url('assessment-quiz'),
        'class' => 'font-medium text-strong',
      ]); ?>
    </p>
  <?php endif; ?>
  <div class="cart-bar fixed inset-x-0 bottom-0 z-sticky flex items-center justify-between gap-item border-t border-border bg-surface px-gutter py-inset lg:hidden">
    <p class="grid">
      Total
      <span class="text-lg font-semibold text-strong tabular-nums"><?= e(site_price(array_sum(array_column($cart_lines, 'amount')))); ?></span>
    </p>
    <?php component('button', ['label' => 'Checkout', 'href' => url('checkout'), 'size' => 'lg', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
  </div>
<?php endif; ?>
<?php
$cart_after = ob_get_clean();
$cart_steps = '';

// An empty cart has no order to follow yet.
if ($cart_lines !== []) {
  $order_step = 'cart';
  ob_start();
  include __DIR__ . '/order-steps.php';
  $cart_steps = ob_get_clean();
}

// The bottom space and the scroll margins keep the last line and the focused element clear of the bar.
$cart_page_classes = $cart_lines === [] ? '' : class_names(
  'max-lg:pb-16 max-lg:[&_a]:scroll-mb-24 max-lg:[&_button]:scroll-mb-24 max-lg:[&_input]:scroll-mb-24'
);
?>
<div class="<?= e(class_names('cart-page [&_.cart-undo]:mb-0', ORDER_CARD_TITLE, $cart_page_classes)); ?>">
  <?php page_shell([
    'header'  => [
      'title'   => 'Your Cart',
      'text'    => $cart_lines === []
        ? 'Delivery is free on every order.'
        : $cart_count . ($cart_count === 1 ? ' item' : ' items') . ', with free delivery in 1–2 working days.',
      'actions' => $cart_steps,
    ],
    'side'    => $cart_side,
    'content' => $cart_content,
    'after'   => $cart_after,
  ]); ?>
</div>
