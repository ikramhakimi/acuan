<?php
$page_title   = 'Hair Transplant & Hair Loss Treatment in Malaysia';
$page_current = 'home';

// Content from the Wireland project. Pictures are placeholders.
$highlights = [
  'New growth often shows within 4–8 months',
  'Prescription-strength ingredients',
  'Online assessment, ongoing doctor support',
];

$room_controls = [
  ['label' => 'Sound', 'icon' => 'volume-2', 'variant' => 'secondary'],
  ['label' => 'Unmute microphone', 'icon' => 'mic-off', 'variant' => 'secondary'],
  ['label' => 'End call', 'icon' => 'x', 'variant' => 'danger'],
];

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

// One before and after comparison for each month.
$month_tabs = [];
foreach ([3, 6, 12] as $month) {
  $month_tabs[] = [
    'label'   => 'Month ' . $month,
    'content' => component_html('comparison', [
      'label'  => 'Divider between month 0 and month ' . $month,
      'before' => ['content' => '<div class="size-full bg-pressed"></div>', 'label' => 'Month 0'],
      'after'  => ['content' => '<div class="size-full bg-hover"></div>', 'label' => 'Month ' . $month],
      'class'  => 'pt-inset',
    ]),
  ];
}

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
<div class="home grid gap-page-y">
  <section class="home-hero grid gap-group">
    <div class="home-hero-proof flex flex-wrap items-center gap-item">
      <?php component('avatar-group', ['label' => 'Patients', 'items' => [[], [], []]]); ?>
      <p class="flex items-center gap-related">
        <?php component('icon', ['name' => 'star', 'size' => 'sm', 'class' => 'fill-current']); ?>
        <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
      </p>
    </div>

    <div class="home-hero-intro grid gap-group lg:grid-cols-[3fr_2fr] lg:gap-section">
      <div class="grid content-start gap-group">
        <h1 class="home-hero-title text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl lg:text-6xl">
          Hair Transplant &amp; Hair Loss Treatment in Malaysia
        </h1>
        <p class="home-hero-note text-lg text-muted">Free Online Assessment · Doctor review within 24 hours</p>
      </div>
      <div class="grid content-start justify-items-start gap-group">
        <ul class="home-hero-highlights grid gap-related">
          <?php foreach ($highlights as $highlight): ?>
            <li class="flex items-start gap-related">
              <?php component('icon', ['name' => 'circle-check']); ?>
              <?= e($highlight); ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="home-hero-actions flex flex-wrap gap-related">
          <?php component('button', [
            'label'         => 'Start Free Assessment',
            'size'          => 'lg',
            'icon'          => 'arrow-right',
            'icon_position' => 'end',
          ]); ?>
          <?php component('button', [
            'label'   => 'Shop Hair Care',
            'href'    => '#products',
            'variant' => 'secondary',
            'size'    => 'lg',
          ]); ?>
        </div>
      </div>
    </div>

    <div class="home-hero-media grid gap-inset lg:grid-cols-[2fr_3fr]">
      <div class="home-room relative min-h-96 rounded-container-lg bg-muted">
        <div class="home-room-self absolute top-inset left-inset h-44 w-32 rounded-container bg-hover"></div>
        <div class="home-room-controls absolute bottom-group left-1/2 flex -translate-x-1/2 gap-related rounded-container-lg bg-surface p-popover">
          <?php foreach ($room_controls as $control): ?>
            <?php component('button', $control + ['icon_only' => true, 'size' => 'lg']); ?>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="home-results relative min-w-0 self-start">
        <?php component('tabs', ['id' => 'home-results', 'label' => 'Treatment month', 'tabs' => $month_tabs]); ?>
        <div class="home-results-person pointer-events-none absolute bottom-item left-item flex items-center gap-related">
          <?php component('avatar', ['decorative' => true]); ?>
          <p>
            <span class="block font-medium text-strong">Raul Gonzalez</span>
            Age 45 · Hair thinning
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="home-products grid scroll-mt-section grid-cols-[minmax(0,1fr)] gap-group" id="products">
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
  </section>
</div>
