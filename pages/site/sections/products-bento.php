<?php
// Copy of products-compare.php with a bento: testimonials and the Google rating on the left, a product quiz on the right.
// Routine sets and what comes with a treatment follow below.
require_once __DIR__ . '/../data/data.php';

$products     = shop_products();
$testimonials = site_data('testimonials');
$product_quiz = require __DIR__ . '/../data/product-quiz.php';
$in_stock     = array_filter($products, fn (array $item): bool => $item['stock'] > 0);

// Up to three single products, then up to two sets.
$featured_products = array_slice(array_filter($in_stock, fn (array $item): bool => $item['type'] === 'single'), 0, 3);
$routine_sets      = array_slice(
  array_filter($products, fn (array $item): bool => $item['type'] === 'set'),
  0,
  2
);

// Sample rating, review count and pictures: replace with the real Google figures and approved photos before launch.
$google_reviews   = ['rating' => 5, 'total' => '500+'];
$google_reviewers = array_map(fn (string $photo): array => ['src' => asset('images/avatars/' . $photo . '.jpeg')], [
  'female-04',
  'male-03',
  'female-07',
  'male-06',
  'female-10',
]);

// What comes with a treatment: four picture cards, then a checklist.
// The cards hold the place of pictures, so each one shows an icon and names its topic for screen readers.
$support_cards = [
  ['label' => 'Doctor care', 'icon' => 'shield-check'],
  ['label' => 'Personalised plan', 'icon' => 'calendar'],
  ['label' => 'Messages with your doctor', 'icon' => 'message-square'],
  ['label' => 'Delivery', 'icon' => 'package'],
];

$support_benefits = [
  'Prescribed by Malaysian-registered doctors',
  'New growth often shows within 4–8 months',
  'A personalised treatment plan',
  'Message your doctor, with replies within 24 hours',
  'Fast delivery across Malaysia',
];
?>
<section class="home-products scroll-mt-section md:mx-inset md:rounded-container-lg md:bg-surface md:py-page-y" id="products-bento">
  <div class="home-products-container mx-auto w-full max-w-page px-gutter grid grid-cols-1 gap-section lg:gap-page-y">
    <div class="home-products-featured grid gap-section">
      <div class="home-products-heading grid gap-item sm:justify-items-center sm:text-center">
        <p class="text-xs text-muted uppercase">Our Products</p>
        <h2 class="max-w-reading text-3xl font-semibold tracking-tight text-balance text-strong lg:text-5xl">
          Shop everyday hair care on its own or save more with a routine set
        </h2>
      </div>
      <ul class="home-products-list grid grid-cols-2 gap-x-inset gap-y-group lg:grid-cols-3">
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
      <div class="home-products-reviews flex min-w-0 flex-col gap-inset">
        <div class="home-products-testimonials grid flex-1 [&>.testimonials]:rounded-container">
          <?php include __DIR__ . '/../partials/testimonials.php'; ?>
        </div>
        <div class="google-rating flex items-center justify-between gap-item rounded-container bg-muted p-container-lg sm:p-container-xl md:max-lg:p-container-lg">
          <div class="google-rating-summary grid min-w-0 gap-related">
            <?php
            $star_rating = $google_reviews['rating'];
            include __DIR__ . '/../partials/rating-stars.php';
            ?>
            <p class="text-xs text-pretty">From <?= e($google_reviews['total']); ?> verified Google Reviews</p>
          </div>
          <div class="google-rating-reviewers shrink-0" aria-hidden="true">
            <?php component('avatar-group', ['items' => $google_reviewers]); ?>
          </div>
        </div>
      </div>
      <div class="home-products-quiz grid min-w-0">
        <?php include __DIR__ . '/../partials/product-quiz.php'; ?>
      </div>
    </div>

    <div class="home-sets grid gap-group">
      <div class="home-sets-heading flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight border-b border-border pb-row-y-md">
        <h3 class="text-lg font-semibold text-strong">Routine Sets</h3>
        <p class="text-muted">Pair your daily essentials and save on your routine.</p>
      </div>
      <ul class="home-sets-list grid gap-x-inset gap-y-group sm:grid-cols-2">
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

    <div class="home-products-support grid gap-section">
      <ul class="home-products-support-cards mx-auto grid w-full max-w-content grid-cols-4 gap-related">
        <?php foreach ($support_cards as $card): ?>
          <li class="home-products-support-card grid aspect-3/4 place-items-center rounded-container-lg bg-muted text-muted">
            <?php component('icon', ['name' => $card['icon'], 'size' => 'lg']); ?>
            <span class="sr-only"><?= e($card['label']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="home-products-support-content mx-auto grid w-full max-w-reading gap-item">
        <h3 class="home-products-support-title text-center text-2xl font-semibold tracking-tight text-pretty text-strong lg:text-4xl">
          Everything that comes with your treatment
        </h3>
        <p class="home-products-support-intro text-center">Along with medication, if eligible, you get:</p>
        <ul class="home-products-support-benefits grid gap-related">
          <?php foreach ($support_benefits as $benefit): ?>
            <li class="home-products-support-benefit flex items-center justify-between gap-item rounded-container bg-muted px-container-lg py-row-y-lg">
              <span><?= e($benefit); ?></span>
              <span class="shrink-0 text-success"><?php component('icon', ['name' => 'circle-check', 'size' => 'lg']); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
