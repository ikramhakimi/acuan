<?php
require_once __DIR__ . '/../data/data.php';

$products     = site_data('products');
$testimonials = site_data('testimonials');
$in_stock     = array_filter($products, fn (array $item): bool => $item['stock'] > 0);

// Four single products, then the three sets of the Care Collections.
$featured_products = array_slice(array_filter($in_stock, fn (array $item): bool => $item['type'] === 'single'), 0, 4);
$routine_sets      = array_slice(
  array_filter($products, fn (array $item): bool => $item['category'] === 'Care Collections'),
  0,
  3
);

// Not links yet: the shop and treatment pages do not exist.
$browse_cards = [
  [
    'title' => 'Browse All Products',
    'text'  => 'Everyday hair and scalp care, no assessment.',
    'count' => count($in_stock) . ' items',
  ],
  [
    'title' => 'Explore Treatments',
    'text'  => 'Clinic treatments, after a free assessment.',
    'count' => count(site_data('treatments')) . ' treatments',
  ],
];
?>
<section class="home-products scroll-mt-section" id="products">
  <div class="home-products-container mx-auto w-full max-w-page px-gutter grid grid-cols-1 gap-section lg:gap-page-y">
    <div class="home-products-featured grid gap-group">
      <div class="home-products-heading grid gap-related sm:justify-items-center sm:text-center">
        <p class="text-xs text-muted uppercase">Our Products</p>
        <h2 class="max-w-reading text-3xl font-semibold tracking-tight text-balance text-strong lg:text-5xl">
          Shop everyday hair care on its own or save more with a routine set
        </h2>
      </div>
      <ul class="home-products-list grid grid-cols-2 gap-x-inset gap-y-group lg:grid-cols-4">
        <?php foreach ($featured_products as $product): ?>
          <li class="home-products-item min-w-0">
            <?php
            $product_label = $product['category'];
            $product_level = 3;
            include __DIR__ . '/../partials/product-card.php';
            ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="home-products-bento mx-auto grid w-full max-w-content gap-inset md:grid-cols-2">
      <?php include __DIR__ . '/../partials/testimonials.php'; ?>
      <div class="home-browse grid gap-inset">
        <?php foreach ($browse_cards as $card): ?>
          <?php // The gray fill and the icon hold the place of a picture. ?>
          <div class="home-browse-card relative flex min-h-60 flex-col justify-end gap-tight rounded-container-lg bg-hover p-container-lg">
            <?php component('icon', ['name' => 'image', 'size' => 'lg', 'class' => 'absolute top-container right-container']); ?>
            <h3 class="text-lg font-semibold text-strong"><?= e($card['title']); ?></h3>
            <p><?= e($card['text']); ?></p>
            <p class="mt-tight text-xs"><?= e($card['count']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="home-sets grid gap-group">
      <div class="home-sets-heading flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight border-b border-border pb-row-y-md">
        <h3 class="text-lg font-semibold text-strong">Routine Sets</h3>
        <p class="text-muted">Pair your daily essentials and save on your routine.</p>
      </div>
      <ul class="home-sets-list grid gap-x-inset gap-y-group sm:grid-cols-3">
        <?php foreach ($routine_sets as $product): ?>
          <li class="home-sets-item min-w-0">
            <?php
            $product_label = 'Save RM ' . ($product['regular_price'] - $product['price'])
              . ' · ' . count($product['items']) . ' items';
            $product_level = 4;
            include __DIR__ . '/../partials/product-card.php';
            ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
