<?php
/**
 * Block:     product-listing
 * Purpose:   Lets people compare products by picture and price, and add one to the cart.
 * Structure: Section > heading with a link to all products, then the products in a grid or a list.
 * Data:      $view and $products. old_price puts a product on sale. sold_out takes away the cart button, so say in
 *            detail when it is back. Only the list views show the description. Pictures are cut out, so they use contain.
 * Layout:    The page needs the toast component once, to confirm what was added.
 */

// card, plain, list-card or list-plain.
$view = $view ?? 'card';

// Sample content. Replace it with your own products, prices and links.
$section_link = '#product-listing';
$products     = [
  [
    'name'        => 'Dome Table Lamp',
    'detail'      => 'Dims with one touch',
    'description' => 'A soft, even light for desks and bedside tables.',
    'price'       => 84,
    'picture'     => 'dome-table-lamp',
  ],
  [
    'name'        => 'Rounded Vase',
    'detail'      => 'Sand stoneware',
    'description' => 'Wide enough for a full bunch, and steady when it is empty.',
    'price'       => 30,
    'old_price'   => 38,
    'picture'     => 'rounded-vase',
  ],
  [
    'name'        => 'Round Stool',
    'detail'      => 'Back in February',
    'description' => 'A seat, a side table or a step to the top shelf.',
    'price'       => 120,
    'sold_out'    => true,
    'picture'     => 'round-stool',
  ],
  [
    'name'        => 'Deep Bowl',
    'detail'      => 'Holds 1.5 liters',
    'description' => 'Deep sides keep soup and salad where they belong.',
    'price'       => 28,
    'picture'     => 'deep-bowl',
  ],
  [
    'name'        => 'Storage Canister',
    'detail'      => 'With a tight lid',
    'description' => 'Keeps coffee, tea and flour dry on an open shelf.',
    'price'       => 32,
    'picture'     => 'storage-canister',
  ],
  [
    'name'        => 'Everyday Mug',
    'detail'      => 'Dishwasher safe',
    'description' => 'Straight sides and a handle with room for three fingers.',
    'price'       => 18,
    'picture'     => 'straight-sided-mug',
  ],
  [
    'name'        => 'First Home Set',
    'detail'      => 'Stool, canister, bowl and mug',
    'description' => 'Four pieces for a first kitchen, for less than one by one.',
    'price'       => 165,
    'old_price'   => 198,
    'picture'     => 'stool-stack',
  ],
  [
    'name'        => 'Table Lamp Pair',
    'detail'      => 'One large, one small',
    'description' => 'The same lamp in two sizes, for both ends of a sideboard.',
    'price'       => 150,
    'picture'     => 'dome-table-lamp-pair',
  ],
];

$is_list      = in_array($view, ['list-card', 'list-plain'], true);
$list_classes = [
  'card'       => 'grid grid-cols-2 gap-item lg:grid-cols-4',
  'plain'      => 'grid grid-cols-2 gap-x-item gap-y-group lg:grid-cols-4',
  'list-card'  => 'grid gap-item',
  'list-plain' => 'divide-y divide-border border-y border-border',
];
?>
<section class="product-listing mx-auto w-full max-w-page px-gutter py-section sm:py-page-y" id="product-listing" aria-labelledby="product-listing-title">
  <div class="product-listing-header flex flex-wrap items-end justify-between gap-item">
    <div class="product-listing-heading grid max-w-reading gap-related">
      <h2 class="product-listing-title text-public-title text-balance text-strong" id="product-listing-title">Made for everyday rooms</h2>
      <p class="product-listing-description text-lg text-body">Lamps, stools and tableware in quiet shapes that go together.</p>
    </div>
    <?php component('button', [
      'label'         => 'View All Products',
      'href'          => $section_link,
      'variant'       => 'secondary',
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
      'class'         => 'product-listing-link',
    ]); ?>
  </div>

  <ul class="<?= e(class_names('product-listing-list mt-group sm:mt-section', variant($list_classes, $view))); ?>" role="list">
    <?php foreach ($products as $product): ?>
      <?php
      $old_price   = $product['old_price'] ?? 0;
      $is_sold_out = $product['sold_out'] ?? false;
      $add_to_cart = [
        'label'      => 'Add ' . $product['name'] . ' to cart',
        'icon'       => 'shopping-cart',
        'icon_only'  => true,
        'class'      => 'js-toast-open',
        'attributes' => [
          'data-toast' => json_encode(['message' => $product['name'] . ' added to cart', 'variant' => 'success']),
        ],
      ];
      $props       = [
        'name'     => $product['name'],
        'href'     => $section_link,
        'image'    => asset('samples/homeware/' . $product['picture'] . '.webp'),
        'fit'      => 'contain',
        'detail'   => $product['detail'],
        'price'    => [
          'current' => '$' . number_format($product['price'], 2),
          'old'     => $old_price > 0 ? '$' . number_format($old_price, 2) : '',
        ],
        'badges'   => $old_price > 0 ? [['label' => 'Save $' . ($old_price - $product['price']), 'variant' => 'caution']] : [],
        'sold_out' => $is_sold_out,
        'action'   => $is_sold_out ? [] : $add_to_cart,
      ];
      ?>
      <li class="<?= e(class_names('product-listing-item', $view === 'list-plain' ? 'py-item' : '')); ?>">
        <?php if ($is_list): ?>
          <?php // The name leads, as in the grid, so the price is quieter than in a cart. ?>
          <?php $props['price'] += ['size' => 'md', 'tone' => $is_sold_out ? 'muted' : 'body']; ?>
          <?php component('item-product', $props + [
            'variant'       => $view === 'list-card' ? 'outline' : 'plain',
            'size'          => 'lg',
            'heading_level' => 3,
            'description'   => $product['description'],
            'class'         => 'product-listing-row',
          ]); ?>
        <?php else: ?>
          <?php component('card-product', $props + ['variant' => $view, 'class' => 'product-listing-card']); ?>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
