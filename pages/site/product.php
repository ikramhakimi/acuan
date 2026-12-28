<?php
/**
 * Product page: /product?id=RR-001. The buy column stays in view beside the gallery and the information cards.
 * Order: gallery, buy column, information cards, reviews, routine, questions, related.
 * Sample reviews, doctor's note and product facts: confirm or replace them with the clinic before launch.
 */
require_once __DIR__ . '/data/data.php';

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
$can_buy      = can_add_to_cart($product);
$is_accessory = ($details['format'] ?? '') === 'Accessory';
$pills        = array_filter([$details['format'] ?? '', $product['size'] ?? '']);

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

// The smallest set in stock with this product in it.
$sets = array_filter(
  $products,
  fn (array $item): bool => $item['type'] === 'set' && can_add_to_cart($item) && in_array($product_id, $item['items'], true)
);
usort($sets, fn (array $a, array $b): int => count($a['items']) <=> count($b['items']));
$set = $sets[0] ?? null;

// The products of a set, or the first routine with this product in it. Drafts are left out.
$find_products = fn (array $ids): array => array_values(array_filter(array_map(fn (string $id): array => $products[$id] ?? [], $ids)));
$set_products  = $find_products($product['items'] ?? []);
$routines      = array_filter($shop['routines'], fn (array $ids): bool => in_array($product_id, $ids, true));
$routine       = $set_products !== [] ? $set_products : $find_products(reset($routines) ?: []);

// Products in stock of the same category first, then others.
$related = array_filter($products, fn (array $item): bool => $item['id'] !== $product_id && $item['stock'] > 0);
$same    = array_filter($related, fn (array $item): bool => $item['category'] === $product['category']);
$related = array_slice($same + $related, 0, 8);

$faqs = array_map(
  fn (array $faq): array => ['title' => $faq['question'], 'content' => '<p class="max-w-reading text-pretty">' . e($faq['answer']) . '</p>', 'open' => true],
  array_merge($details['faqs'] ?? [], $shop['faqs'])
);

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
    <div class="product-layout grid grid-cols-1 gap-group lg:grid-cols-12 lg:gap-x-section">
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

  <?php if ($routine !== []): ?>
    <?php include __DIR__ . '/partials/product-routine.php'; ?>
  <?php endif; ?>

  <section class="product-faq mx-auto grid w-full max-w-page gap-group px-gutter lg:grid-cols-12 lg:gap-section" aria-labelledby="product-faq-title">
    <div class="grid content-start gap-inset lg:col-span-4">
      <h2 class="text-3xl font-semibold tracking-tight text-pretty text-strong lg:text-4xl" id="product-faq-title">Questions about this product</h2>
      <p>
        Still not sure?
        <?php component('link', [
          'label'      => 'Message us on WhatsApp',
          'href'       => $whatsapp_href,
          'class'      => 'font-medium text-strong',
          'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Message us on WhatsApp (opens in a new tab)'],
        ]); ?>
      </p>
    </div>
    <div class="min-w-0 lg:col-span-8">
      <?php component('accordion', [
        'id'       => 'product-faq',
        'items'    => $faqs,
        'multiple' => true,
        'variant'  => 'bordered',
        'class'    => $accordion_classes,
      ]); ?>
    </div>
  </section>

  <div class="product-related mx-auto w-full max-w-page px-gutter">
    <?php component('carousel', ['title' => 'You may also like', 'items' => array_map($render_card, array_values($related))]); ?>
  </div>
</div>

<?php if ($can_buy): ?>
  <?php // Its button sends the form in the buy column, so both use the same quantity. ?>
  <div
    class="product-bar fixed inset-x-0 bottom-0 z-sticky translate-y-full border-t border-border bg-surface pb-[env(safe-area-inset-bottom)] transition-transform duration-slow ease-move data-visible:translate-y-0 motion-reduce:transition-none js-product-bar"
    role="region"
    aria-label="Buy <?= e($product['name']); ?>"
    inert
  >
    <div class="mx-auto flex w-full max-w-page items-center justify-between gap-item px-gutter py-row-y-md">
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
