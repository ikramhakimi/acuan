<?php
/**
 * Suggestions below the cart in the drawer: a set to swap to, then products that go with the cart.
 * An empty cart gets a few single products to start with. The cart page lays out the same data in cart-page.php.
 * Data: $cart_lines (from cart_lines()). Variables start with suggest_ so they do not replace those of the page.
 */
$suggest_offer = cart_set_offer();
['title' => $suggest_title, 'items' => $suggest_items] = cart_suggestions($cart_lines, $suggest_offer);
?>
<?php include __DIR__ . '/cart-set-offer.php'; ?>
<?php if ($suggest_items !== []): ?>
  <section class="cart-suggestions mt-group grid gap-item" aria-labelledby="cart-suggestions-title">
    <h3 class="text-base font-semibold text-strong" id="cart-suggestions-title"><?= e($suggest_title); ?></h3>
    <ul class="cart-suggestions-list grid gap-item" role="list">
      <?php foreach ($suggest_items as $suggest_item): ?>
        <li class="cart-suggestion flex items-center gap-item">
          <div class="w-16 shrink-0 rounded-container overlay-border">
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
