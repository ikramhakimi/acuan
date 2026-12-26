<?php
/**
 * Product card of the public site.
 * Data: $product (record from data/products.php), $product_label (small text above the name) and
 *       $product_level (3 or 4, one below the heading around the card).
 */

// Sample photos, picked at random on each page load: replace with real product photos before launch.
$sample_photos = [
  'images/products/white-supplement-bottle.png',
  'images/products/airless-pump-bottle.png',
];

// The button shows on hover where there is a mouse, and always on touch screens.
$cart_classes = class_names(
  'product-card-cart absolute inset-x-inset bottom-inset flex justify-center transition-opacity duration-normal',
  'motion-reduce:transition-none pointer-fine:opacity-0 pointer-fine:group-hover/product:opacity-100',
  'pointer-fine:focus-within:opacity-100'
);
?>
<article class="product-card group/product grid gap-inset">
  <div class="product-card-media relative rounded-container overlay-border">
    <?php component('image', ['src' => asset($sample_photos[array_rand($sample_photos)]), 'ratio' => 'square']); ?>
    <?php if ($product['stock'] > 0): ?>
      <div class="<?= e($cart_classes); ?>">
        <?php component('button', [
          'label'      => 'Add to Cart',
          'variant'    => 'dark',
          'shape'      => 'pill',
          'attributes' => ['aria-label' => 'Add ' . $product['name'] . ' to cart'],
        ]); ?>
      </div>
    <?php endif; ?>
  </div>
  <div class="grid">
    <p class="product-card-label text-xs text-muted mb-1"><?= e($product_label); ?></p>
    <?php if ($product_level === 4): ?>
      <h4 class="product-card-name text-lg font-bold text-strong"><?= e($product['name']); ?></h4>
    <?php else: ?>
      <h3 class="product-card-name text-lg font-bold text-strong"><?= e($product['name']); ?></h3>
    <?php endif; ?>
    <p class="product-card-price flex flex-wrap items-baseline gap-related">
      <?= e(site_price($product['price'])); ?>
      <?php if (!empty($product['regular_price'])): ?>
        <s class="text-xs text-muted">
          <span class="sr-only">Regular price </span><?= e(site_price($product['regular_price'])); ?>
        </s>
      <?php endif; ?>
    </p>
  </div>
</article>
