<?php
/**
 * Product card of the public site.
 * Data: $product (record from data/products.php), $product_label (small text above the name) and
 *       $product_level (3 or 4, one below the heading around the card).
 * Prescription products show an Rx label. Their links open the dialog of rx-dialog.js where the page has one.
 */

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
  'class'      => $product['prescription'] ? 'js-rx-open js-rx-main' : '',
  'attributes' => ['aria-haspopup' => $product['prescription'] ? 'dialog' : ''],
]);
?>
<article class="product-card group/product grid gap-inset"<?= attributes(rx_attributes($product)); ?>>
  <div class="product-card-media relative rounded-container overlay-border">
    <?php // The name below links to the same page, so keyboards and screen readers skip this one. ?>
    <a<?= attributes(['class' => $product['prescription'] ? 'js-rx-open' : '']); ?> href="<?= e(product_url($product['id'])); ?>" tabindex="-1" aria-hidden="true">
      <?php component('image', ['src' => asset(product_photo($product['id'])), 'ratio' => 'square']); ?>
    </a>
    <?php if ($product['prescription']): ?>
      <div class="product-card-prescription pointer-events-none absolute top-inset left-inset flex">
        <?php include __DIR__ . '/prescription-label.php'; ?>
      </div>
      <div class="<?= e($cart_classes); ?>">
        <?php component('button', [
          'label'      => 'Start Assessment',
          'href'       => url(assessment_quiz_path($product['id'])),
          'variant'    => 'dark',
          'shape'      => 'pill',
          'class'      => 'js-assessment-start js-rx-open',
          'attributes' => ['aria-label' => 'Start Assessment for ' . $product['name'], 'aria-haspopup' => 'dialog'],
        ]); ?>
      </div>
    <?php elseif (can_add_to_cart($product)): ?>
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
    <p class="product-card-label text-xs text-muted mb-1"><?= e($product_label); ?></p>
    <?php if ($product_level === 4): ?>
      <h4 class="product-card-name text-lg font-semibold text-strong"><?= $name_link; ?></h4>
    <?php else: ?>
      <h3 class="product-card-name text-lg font-semibold text-strong"><?= $name_link; ?></h3>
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
