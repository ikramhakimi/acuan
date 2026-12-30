<?php
/**
 * Product page: /product?id=RR-001. The buy column stays in view beside the gallery and the information cards.
 * Order: gallery, buy column, information cards with the questions, reviews, set, related.
 * Sample reviews, doctor's note and product facts: confirm or replace them with the clinic before launch.
 */
require_once __DIR__ . '/data/sets.php';

// The set section shows what is in the cart.
cart_start();

$products   = shop_products();
$product_id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$product    = $products[$product_id] ?? null;

if ($product === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title       = $product['name'] . ' | RR HairClinic';
$page_description = $product['summary'];
$page_current     = 'product';

$shop         = require __DIR__ . '/data/shop.php';
$details      = $product;
$reviews      = (require __DIR__ . '/data/product-reviews.php')[$product_id] ?? [];
$rating       = $reviews === [] ? 0 : array_sum(array_column($reviews, 'rating')) / count($reviews);
$rx_state     = $product['prescription'] ? rx_state($product) : '';
$can_buy      = $product['prescription']
  ? $rx_state === 'recommended' && can_order($product)
  : can_add_to_cart($product);
$is_accessory = ($details['format'] ?? '') === 'Accessory';
$pills        = array_filter([$details['format'] ?? '', $product['size'] ?? '']);

// The products in a set, in its own order. Empty for a single product.
$set_products = array_values(array_filter(array_map(
  fn (string $id): array => $products[$id] ?? [],
  $product['items'] ?? []
)));

$whatsapp_href = whatsapp_url($shop['whatsapp'], 'Hi, I have a question about ' . $product['name'] . '.');

$breadcrumb = [
  ['label' => 'Home', 'href' => url()],
  ['label' => $product['category']],
  ['label' => $product['name']],
];

// The product's own photo, then the texture of its format. Formats without a texture show one photo.
// Sample photos: replace with real product photos before launch.
$texture_photos = [
  'Liquid' => ['src' => 'images/products/texture-liquid.jpg', 'alt' => 'Pool of clear liquid with a few bubbles'],
  'Serum'  => ['src' => 'images/products/texture-serum.jpg', 'alt' => 'Three clear drops of serum'],
  'Cream'  => ['src' => 'images/products/texture-cream.jpg', 'alt' => 'Swipe of thick white cream'],
  'Foam'   => ['src' => 'images/products/texture-foam.jpg', 'alt' => 'Mound of fine white foam'],
];

$photos = $details['photos'] ?? array_values(array_filter([
  ['src' => product_photo($product_id), 'alt' => 'Sample photo of ' . $product['name']],
  $texture_photos[$details['format'] ?? ''] ?? [],
]));
$photos = array_map(fn (array $photo): array => ['src' => asset($photo['src'])] + $photo, $photos);

// Complete the Set. Stays in the page when it is empty, because cart.js updates it when the cart changes.
$product_set = set_steps_html($product_id);

// Products in stock of the same category first, then others.
$related = array_filter($products, fn (array $item): bool => $item['id'] !== $product_id && $item['stock'] > 0);
$same    = array_filter($related, fn (array $item): bool => $item['category'] === $product['category']);
$related = array_slice($same + $related, 0, 8);

// White icon in a circle with a soft ring, for the benefits and who the product is for. Add the colors, and a top margin that
// centers it on the first line of text.
$mark_classes = 'rounded-full stroke-4 p-0.75 text-on-inverse ring-3';

// Makes the accordion chevron look like a small secondary icon button. The whole heading row stays the click target.
// The chevron turns upside down when open, so its shadow is flipped to still fall downwards.
$accordion_classes = class_names(
  '[&_.accordion-trigger]:items-center [&_.accordion-trigger]:py-row-y-md',
  '[&_.accordion-chevron]:mt-0 [&_.accordion-chevron]:size-control-sm [&_.accordion-chevron]:p-1.25',
  '[&_.accordion-chevron]:rounded-control [&_.accordion-chevron]:border [&_.accordion-chevron]:border-border-overlay',
  '[&_.accordion-chevron]:bg-surface [&_.accordion-chevron]:bg-clip-padding [&_.accordion-chevron]:shadow-raised',
  '[&_[open]_.accordion-chevron]:shadow-[0_-1px_2px_rgb(24_24_27/0.1)]',
  '[&_summary:hover_.accordion-chevron]:bg-hover [&_summary:active_.accordion-chevron]:bg-pressed'
);

$render_card = function (array $product): string {
  $product_label = $product['category'];
  $product_level = 3;
  ob_start();
  include __DIR__ . '/partials/product-card.php';
  return (string) ob_get_clean();
};
?>
<div class="product grid grid-cols-1 gap-page-y">
  <?php // The negative margin brings the photo closer to the navbar, so the price and button come into view sooner. ?>
  <div class="product-main mx-auto -mt-section grid w-full max-w-page grid-cols-1 gap-item px-gutter">
    <?php component('breadcrumb', ['items' => $breadcrumb]); ?>
    <?php // The buy column spans both rows on large screens, so it stays in view until the information cards end. ?>
    <div class="product-layout grid grid-cols-1 gap-group lg:grid-cols-12">
      <div class="product-media relative min-w-0 self-start lg:col-span-7">
        <?php component('gallery', [
          'id'    => 'product-gallery',
          'label' => 'Photos of ' . $product['name'],
          'items' => $photos,
        ]); ?>
        <?php if ($pills !== []): ?>
          <ul class="product-pills pointer-events-none absolute top-inset right-inset flex flex-wrap justify-end gap-tight" aria-label="Format and size">
            <?php foreach ($pills as $pill): ?>
              <li class="flex"><?php component('badge', ['label' => $pill, 'class' => 'border-transparent bg-surface']); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
      <div class="product-side min-w-0 lg:col-span-5 lg:col-start-8 lg:row-span-2 lg:row-start-1">
        <div class="product-column lg:sticky lg:top-group js-product-column">
          <?php include __DIR__ . '/partials/product-buy.php'; ?>
        </div>
      </div>
      <div class="product-information min-w-0 lg:col-span-7 lg:row-start-2">
        <?php include __DIR__ . '/partials/product-information.php'; ?>
      </div>
    </div>
  </div>

  <?php if ($reviews !== []): ?>
    <?php include __DIR__ . '/partials/product-reviews.php'; ?>
  <?php endif; ?>

  <div class="product-set js-product-set" data-product="<?= e($product_id); ?>"<?= $product_set === '' ? ' hidden' : ''; ?>>
    <?= $product_set; ?>
  </div>

  <div class="product-related mx-auto w-full max-w-page px-gutter">
    <?php component('carousel', ['title' => 'You may also like', 'items' => array_map($render_card, array_values($related))]); ?>
  </div>
</div>

<?php if ($can_buy): ?>
  <?php // Its button sends the form in the buy column, so both use the same quantity. ?>
  <div
    class="product-bar fixed inset-x-0 bottom-0 z-sticky translate-y-full px-gutter pt-inset pb-[calc(var(--spacing-gutter)+env(safe-area-inset-bottom))] pointer-events-none transition-transform duration-slow ease-move data-visible:translate-y-0 motion-reduce:transition-none js-product-bar"
    role="region"
    aria-label="Buy <?= e($product['name']); ?>"
    inert
  >
    <div class="product-bar-card pointer-events-auto mx-auto flex w-full max-w-content items-center justify-between gap-item rounded-container bg-surface/70 px-container-lg py-row-y-lg shadow-modal ring-1 ring-inverse/10 backdrop-blur-xl backdrop-saturate-150">
      <div class="grid min-w-0">
        <p class="truncate font-medium text-strong"><?= e($product['name']); ?></p>
        <p class="text-sm tabular-nums"><?= e(site_price($product['price'])); ?></p>
      </div>
      <div class="flex shrink-0 items-center gap-group">
        <p class="hidden md:block">Free delivery · 1–2 working days</p>
        <?php component('button', [
          'label'      => 'Add to Cart',
          'type'       => 'submit',
          'class'      => 'pointer-coarse:h-control-lg',
          'attributes' => ['form' => 'product-form'],
        ]); ?>
      </div>
    </div>
  </div>
<?php endif; ?>
