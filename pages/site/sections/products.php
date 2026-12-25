<?php
$products = [
  ['name' => 'Daily Balance Shampoo', 'category' => 'Hair Care', 'price' => 'RM 68.00', 'regular' => 'RM 80.00'],
  ['name' => 'Gentle Scalp Shampoo', 'category' => 'Scalp Care', 'price' => 'RM 78.00'],
  ['name' => 'Daily Soft Conditioner', 'category' => 'Hair Care', 'price' => 'RM 72.00', 'regular' => 'RM 90.00'],
  ['name' => 'Scalp Hydration Serum', 'category' => 'Scalp Care', 'price' => 'RM 98.00'],
  ['name' => 'Hair Density Tonic', 'category' => 'Scalp Care', 'price' => 'RM 118.00', 'sold_out' => true],
  ['name' => 'Scalp Care Foam', 'category' => 'Scalp Care', 'price' => 'RM 88.00'],
  ['name' => 'Weekly Hair Mask', 'category' => 'Hair Care', 'price' => 'RM 85.00', 'regular' => 'RM 100.00'],
  ['name' => 'Leave-in Hair Mist', 'category' => 'Hair Care', 'price' => 'RM 65.00'],
];

// The button shows on hover where there is a mouse, and always on touch screens.
$cart_classes = class_names(
  'home-product-cart absolute inset-x-inset bottom-inset flex justify-center transition-opacity duration-normal',
  'motion-reduce:transition-none pointer-fine:opacity-0 pointer-fine:group-hover/product:opacity-100',
  'pointer-fine:focus-within:opacity-100'
);

$product_items = [];
foreach ($products as $product) {
  ob_start();
  ?>
  <article class="home-product group/product grid gap-inset">
    <div class="home-product-media relative grid aspect-square place-items-center rounded-container bg-muted text-muted">
      <?php component('icon', ['name' => 'image', 'size' => 'lg']); ?>
      <?php if (empty($product['sold_out'])): ?>
        <div class="<?= e($cart_classes); ?>">
          <?php component('button', [
            'label'      => 'Add to Cart',
            'variant'    => 'secondary',
            'class'      => 'rounded-full!',
            'attributes' => ['aria-label' => 'Add ' . $product['name'] . ' to cart'],
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="grid gap-tight">
      <p class="home-product-category text-xs text-muted"><?= e($product['category']); ?></p>
      <h3 class="home-product-name font-semibold text-strong"><?= e($product['name']); ?></h3>
      <p class="home-product-price flex flex-wrap items-baseline gap-related">
        <?= e($product['price']); ?>
        <?php if (!empty($product['regular'])): ?>
          <s class="text-xs text-muted"><span class="sr-only">Regular price </span><?= e($product['regular']); ?></s>
        <?php endif; ?>
      </p>
    </div>
  </article>
  <?php
  $product_items[] = ob_get_clean();
}
?>
<section class="home-products scroll-mt-section" id="products">
  <div class="home-products-container mx-auto w-full max-w-page px-gutter grid grid-cols-[minmax(0,1fr)] gap-group">
    <div class="home-products-heading grid gap-related sm:justify-items-center sm:text-center">
      <p class="text-xs text-muted uppercase">Our Products</p>
      <h2 class="max-w-reading text-3xl font-semibold tracking-tight text-balance text-strong lg:text-4xl">
        Shop everyday hair care on its own or save more with a routine set
      </h2>
    </div>
    <ul class="home-products-list grid snap-x snap-mandatory auto-cols-[75%] grid-flow-col gap-inset overflow-x-auto py-tight sm:auto-cols-[30%] lg:auto-cols-[calc((100%-3*var(--spacing-inset))/4)]">
      <?php foreach ($product_items as $item): ?>
        <li class="home-products-item relative min-w-0 snap-start"><?= $item; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
