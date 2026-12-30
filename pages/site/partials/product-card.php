<?php
/**
 * Product card of the public site.
 * Data: $product (record from data/products.php), $product_label (small text above the name) and
 *       $product_level (3 or 4, one below the heading around the card).
 * Prescription products show an Rx label. Recommended, refill and sold-out products link straight to the product page.
 */
require_once __DIR__ . '/../data/account.php';

$card_state   = $product['prescription'] ? rx_state($product) : '';
$card_rx      = rx_attributes($product, true, $card_state);
$opens_dialog = $card_rx !== [];
$can_add      = $product['prescription']
  ? $card_state === 'recommended' && can_order($product)
  : can_add_to_cart($product);

$card_label = '';
if ($opens_dialog) {
  $card_label = rx_dialog_copy($product, $card_state)['label'];
  $card_href  = $card_state === 'start'
    ? $card_rx['data-rx-assessment']
    : preview_account_url(assessment_url(own_assessment_number()));
} elseif ($card_state === 'refill' || ($card_state === 'recommended' && !$can_add)) {
  $card_label = 'View Product';
  $card_href  = product_url($product['id']);
}

// The button shows on hover where there is a mouse, and always on touch screens.
$cart_classes = class_names(
  'product-card-cart absolute inset-x-inset bottom-inset flex justify-center transition-opacity duration-normal',
  'motion-reduce:transition-none pointer-fine:opacity-0 pointer-fine:group-hover/product:opacity-100',
  'pointer-fine:focus-within:opacity-100'
);

$name_link = component_html('link', [
  'label'      => $product['name'],
  'href'       => product_url($product['id']),
  'variant'    => 'standalone',
  'class'      => $opens_dialog ? 'js-rx-open js-rx-main' : '',
  'attributes' => ['aria-haspopup' => $opens_dialog ? 'dialog' : ''],
]);
?>
<article class="product-card group/product grid gap-inset"<?= attributes($card_rx); ?>>
  <div class="product-card-media relative">
    <?php // The name below links to the same page, so keyboards and screen readers skip this one. ?>
    <a<?= attributes(['class' => $opens_dialog ? 'js-rx-open' : '']); ?> href="<?= e(product_url($product['id'])); ?>" tabindex="-1" aria-hidden="true">
      <?php component('image', ['src' => asset(product_photo($product['id'])), 'ratio' => 'square']); ?>
    </a>
    <?php if ($product['prescription']): ?>
      <div class="product-card-prescription pointer-events-none absolute inset-x-inset top-inset flex flex-wrap gap-tight">
        <?php include __DIR__ . '/prescription-label.php'; ?>
        <?php if ($card_state === 'recommended'): ?>
          <?php component('badge', ['label' => 'Recommended for You', 'variant' => 'success', 'class' => 'text-center']); ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <?php if ($card_label !== ''): ?>
      <div class="<?= e($cart_classes); ?>">
        <?php component('button', [
          'label'      => $card_label,
          'href'       => $card_href,
          'variant'    => 'dark',
          'shape'      => 'pill',
          'class'      => class_names(
            $card_state === 'start'
              ? 'js-assessment-start'
              : 'h-fit min-h-control-md max-w-full px-related text-center whitespace-normal!',
            $opens_dialog ? 'js-rx-open' : ''
          ),
          'attributes' => [
            'aria-label'    => $card_label . ': ' . $product['name'],
            'aria-haspopup' => $opens_dialog ? 'dialog' : '',
          ],
        ]); ?>
      </div>
    <?php elseif ($can_add): ?>
      <form class="<?= e($cart_classes); ?> js-cart-form" method="post" action="<?= e(url('cart')); ?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?= e($product['id']); ?>">
        <?php component('button', [
          'label'      => 'Add to Cart',
          'type'       => 'submit',
          'variant'    => 'dark',
          'shape'      => 'pill',
          'attributes' => ['aria-label' => 'Add to Cart: ' . $product['name']],
        ]); ?>
      </form>
    <?php endif; ?>
  </div>
  <div class="grid">
    <p class="product-card-label text-sm text-muted mb-1"><?= e($product_label); ?></p>
    <?php if ($product_level === 4): ?>
      <h4 class="product-card-name text-lg font-semibold text-strong"><?= $name_link; ?></h4>
    <?php else: ?>
      <h3 class="product-card-name text-lg font-semibold text-strong"><?= $name_link; ?></h3>
    <?php endif; ?>
    <p class="product-card-price flex flex-wrap items-baseline gap-related">
      <?= e(site_price($product['price'])); ?>
      <?php if (!empty($product['regular_price'])): ?>
        <s class="text-sm text-muted">
          <span class="sr-only">Regular price </span><?= e(site_price($product['regular_price'])); ?>
        </s>
      <?php endif; ?>
    </p>
  </div>
</article>
