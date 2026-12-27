<?php
/**
 * Suggestions below the cart in the drawer: a set to swap to, with its products and which of them are in the cart,
 * then products that go with the cart. An empty cart gets a few single products to start with.
 * Data: $cart_lines (from cart_lines()). Variables start with suggest_ so they do not replace those of the page.
 */
$suggest_products = site_data('products');
$suggest_shop     = require __DIR__ . '/../data/shop.php';
$suggest_cart     = array_column(array_column($cart_lines, 'product'), 'id');

// What the person already has, counting the products inside a set.
$suggest_owned = $suggest_cart;
foreach ($cart_lines as $suggest_line) {
  $suggest_owned = array_merge($suggest_owned, $suggest_line['product']['items'] ?? []);
}

$suggest_offer = cart_set_offer();

if ($suggest_offer !== null) {
  // The offer already shows its products, so the list below leaves them out.
  $suggest_owned  = array_merge($suggest_owned, $suggest_offer['set']['items']);
  $suggest_set    = $suggest_offer['set'];
  $suggest_extra  = $suggest_offer['extra'];
  $suggest_labels = [];

  foreach ($suggest_offer['items'] as $suggest_item) {
    if (in_array($suggest_item['id'], $suggest_offer['owned'], true)) {
      $suggest_labels[] = '1 ' . $suggest_item['name'];
    }
  }

  $suggest_last  = array_pop($suggest_labels);
  $suggest_swap  = $suggest_labels === [] ? $suggest_last : implode(', ', $suggest_labels) . ' and ' . $suggest_last;
  $suggest_price = site_price(abs($suggest_extra)) . ($suggest_extra < 0 ? ' less' : ' more');
}

$suggest_can_buy = fn (array $item): bool => $item['stock'] > 0 && !in_array($item['id'], $suggest_owned, true);

// The rest of the first routine with a product of the cart in it. Without one, other single products.
$suggest_routines = array_filter(
  $suggest_shop['routines'],
  fn (array $ids): bool => array_intersect($ids, $suggest_cart) !== []
);
$suggest_items    = array_filter(
  array_map(fn (string $id): ?array => $suggest_products[$id] ?? null, reset($suggest_routines) ?: []),
  fn (?array $item): bool => $item !== null && $suggest_can_buy($item)
);
$suggest_title    = 'Complete your routine';

if ($suggest_items === [] && $suggest_offer === null) {
  $suggest_items = array_filter(
    $suggest_products,
    fn (array $item): bool => $item['type'] !== 'set' && $suggest_can_buy($item)
  );
  $suggest_title = $cart_lines === [] ? 'Everyday hair care' : 'You may also like';
}

// After the review, an empty cart starts with what the doctor picked.
$suggest_picks = $cart_lines === [] ? doctor_picks() : [];
if ($suggest_picks !== []) {
  $suggest_items = $suggest_picks;
  $suggest_title = 'Picked for you by our doctor';
}

$suggest_items = array_slice($suggest_items, 0, 3);
?>
<?php if ($suggest_offer !== null): ?>
  <?php ob_start(); ?>
  <div class="cart-set grid gap-item">
    <div class="cart-set-header flex items-start justify-between gap-item">
      <?php component('link', [
        'label' => $suggest_set['name'],
        'href'  => product_url($suggest_set['id']),
        'class' => 'font-medium text-strong',
      ]); ?>
      <p class="flex shrink-0 flex-wrap items-baseline justify-end gap-x-related tabular-nums">
        <?php if ($suggest_offer['saving'] > 0): ?>
          <s class="text-sm">
            <span class="sr-only">Bought separately </span><?= e(site_price($suggest_set['price'] + $suggest_offer['saving'])); ?>
          </s>
        <?php endif; ?>
        <span class="font-medium text-strong"><?= e(site_price($suggest_set['price'])); ?></span>
      </p>
    </div>
    <ul class="cart-set-items grid gap-related" role="list">
      <?php foreach ($suggest_offer['items'] as $suggest_item): ?>
        <li class="cart-set-item flex items-center gap-inset">
          <div class="w-12 shrink-0">
            <?php component('image', [
              'src'   => asset(product_photo($suggest_item['id'])),
              'ratio' => 'square',
            ]); ?>
          </div>
          <div class="grid min-w-0 flex-1">
            <p class="font-medium text-strong"><?= e($suggest_item['name']); ?></p>
            <?php if (in_array($suggest_item['id'], $suggest_offer['owned'], true)): ?>
              <p class="flex items-center gap-tight text-sm font-medium text-success">
                <?php component('icon', ['name' => 'check', 'size' => 'sm']); ?>
                In your cart
              </p>
            <?php else: ?>
              <p class="text-sm tabular-nums"><?= e(site_price($suggest_item['price'])); ?> on its own</p>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php $suggest_panel = ob_get_clean(); ?>
  <?php ob_start(); ?>
  <p id="cart-set-note">
    Replaces <?= e($suggest_swap); ?> in your cart.
    <?php if (abs($suggest_extra) >= 0.01): ?>
      You pay <strong class="font-medium whitespace-nowrap text-strong tabular-nums"><?= e($suggest_price); ?></strong>.
    <?php endif; ?>
  </p>
  <?php $suggest_note = ob_get_clean(); ?>
  <form class="cart-suggestions mt-group js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <input type="hidden" name="action" value="swap">
    <input type="hidden" name="id" value="<?= e($suggest_set['id']); ?>">
    <?php // The title is one size smaller than the drawer title above it. ?>
    <?php component('frame', [
      'title'         => count($suggest_offer['owned']) === count($suggest_offer['items']) ? 'Pay less with the set' : 'Complete the set',
      'heading_level' => 3,
      'header_action' => $suggest_offer['saving'] > 0
        ? component_html('badge', ['label' => 'Save ' . site_price($suggest_offer['saving']), 'variant' => 'success'])
        : '',
      'panels'        => [['content' => $suggest_panel]],
      'footer'        => $suggest_note,
      'actions'       => [
        [
          'label'      => 'Swap to Set',
          'type'       => 'submit',
          'variant'    => 'secondary',
          'class'      => 'w-full',
          'attributes' => ['id' => 'cart-swap-' . $suggest_set['id'], 'aria-describedby' => 'cart-set-note'],
        ],
      ],
      'class'         => '[&_.frame-title]:text-base [&_.frame-actions]:w-full',
    ]); ?>
  </form>
<?php endif; ?>
<?php if ($suggest_items !== []): ?>
  <section class="cart-suggestions mt-group grid gap-item" aria-labelledby="cart-suggestions-title">
    <h3 class="text-base font-semibold text-strong" id="cart-suggestions-title"><?= e($suggest_title); ?></h3>
    <ul class="cart-suggestions-list grid gap-item" role="list">
      <?php foreach ($suggest_items as $suggest_item): ?>
        <li class="cart-suggestion flex items-center gap-item">
          <div class="w-16 shrink-0">
            <?php component('image', [
              'src'   => asset(product_photo($suggest_item['id'])),
              'ratio' => 'square',
            ]); ?>
          </div>
          <div class="grid min-w-0 flex-1">
            <?php component('link', [
              'label'   => $suggest_item['name'],
              'href'    => product_url($suggest_item['id']),
              'variant' => 'standalone',
              'class'   => 'font-medium text-strong',
            ]); ?>
            <p class="tabular-nums"><?= e(site_price($suggest_item['price'])); ?></p>
          </div>
          <form class="shrink-0 js-cart-form" method="post" action="<?= e(url('cart')); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= e($suggest_item['id']); ?>">
            <?php component('button', [
              'label'      => 'Add',
              'type'       => 'submit',
              'variant'    => 'secondary',
              'size'       => 'sm',
              'attributes' => [
                'id'         => 'cart-suggest-' . $suggest_item['id'],
                'aria-label' => 'Add to cart: ' . $suggest_item['name'],
              ],
            ]); ?>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>
