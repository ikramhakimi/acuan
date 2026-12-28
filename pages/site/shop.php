<?php
/**
 * Shop: every published product by category, then the sets, then the assessment for people who are not sure.
 * Sample products and prices: confirm them with the clinic before launch.
 */
require_once __DIR__ . '/data/data.php';

$page_title       = 'Shop | RR HairClinic';
$page_description = 'Hair care and scalp care, on their own or as a set.';
$page_current     = 'shop';

$products    = shop_products();
$in_category = fn (string $category): array => array_filter(
  $products,
  fn (array $item): bool => $item['type'] === 'single' && $item['category'] === $category
);

$shop_groups = [
  [
    'id'       => 'hair-care',
    'title'    => 'Hair care',
    'text'     => 'Wash, style and treat. Rx products need a doctor’s review first.',
    'products' => $in_category('Hair Care'),
  ],
  [
    'id'       => 'scalp-care',
    'title'    => 'Scalp care',
    'text'     => 'Leave-in care for your scalp.',
    'products' => $in_category('Scalp Care'),
  ],
  [
    'id'       => 'accessories',
    'title'    => 'Accessories',
    'text'     => 'Tools for washing, drying and detangling.',
    'products' => $in_category('Accessories'),
  ],
  [
    'id'       => 'sets',
    'title'    => 'Routine sets',
    'text'     => 'Products that go together, for less than buying each on its own.',
    'products' => array_filter($products, fn (array $item): bool => $item['type'] === 'set'),
    'is_scene' => true,
  ],
];

// A category without products does not show.
$shop_groups = array_filter($shop_groups, fn (array $group): bool => $group['products'] !== []);
?>
<div class="shop grid grid-cols-1 gap-page-y">
  <header class="shop-header mx-auto grid w-full max-w-page gap-group px-gutter">
    <div class="grid gap-item">
      <h1 class="max-w-reading text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl">
        Everyday care for your hair and scalp
      </h1>
      <p class="max-w-reading text-lg text-pretty">Choose a single product, or save with a set.</p>
    </div>
    <nav class="shop-categories" aria-label="Product categories">
      <ul class="flex flex-wrap gap-related" role="list">
        <?php foreach ($shop_groups as $group): ?>
          <li>
            <?php component('button', [
              'label'   => ucwords($group['title']),
              'variant' => 'secondary',
              'shape'   => 'pill',
              'href'    => '#' . $group['id'],
            ]); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <?php foreach ($shop_groups as $group): ?>
    <?php
    $is_scene      = $group['is_scene'] ?? false;
    $group_classes = class_names(
      'shop-group scroll-mt-section',
      $is_scene ? 'bg-mist py-page-y md:mx-inset md:rounded-scene [&_.text-muted]:text-body' : ''
    );
    ?>
    <section class="<?= e($group_classes); ?>" id="<?= e($group['id']); ?>" aria-labelledby="<?= e($group['id']); ?>-title">
      <div class="mx-auto grid w-full max-w-page gap-group px-gutter">
        <div class="shop-group-heading grid gap-tight">
          <h2 class="text-3xl font-semibold tracking-tight text-strong" id="<?= e($group['id']); ?>-title"><?= e($group['title']); ?></h2>
          <p class="text-pretty"><?= e($group['text']); ?></p>
        </div>
        <ul class="shop-group-list grid grid-cols-2 gap-x-inset gap-y-group lg:grid-cols-4" role="list">
          <?php foreach ($group['products'] as $product): ?>
            <li class="shop-group-item min-w-0">
              <?php
              $product_label = $product['type'] === 'set' ? count($product['items']) . ' items' : $product['size'];
              $product_label .= $product['stock'] > 0 ? '' : ' · Sold out';
              $product_level = 3;
              include __DIR__ . '/partials/product-card.php';
              ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endforeach; ?>

  <?php include __DIR__ . '/partials/product-assessment.php'; ?>
</div>
