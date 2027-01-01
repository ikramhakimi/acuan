<?php
/**
 * Block:     product-listing
 * Purpose:   Lets people narrow down products, compare them by picture and price, and add one to the cart.
 * Structure: Section > heading with a link to all products, then the filters beside the results.
 *            Results > count and filters button, products in a grid or a list, and a message when nothing matches.
 * Data:      $view, $products and $materials. old_price puts a product on sale. sold_out takes away the cart button, so
 *            say in detail when it is back. A product can have several materials, and one match is enough. Only the list
 *            views show the description. Pictures are cut out, so they use contain.
 * Behavior:  product-listing.js, beside this file, filters the products and updates the count. Load it in
 *            scripts/app.js. Below lg it moves the one form into the drawer. Without JavaScript all products show.
 *            Clear buttons reset the form, so its first state must be without filters.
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
    'materials'   => ['steel'],
    'picture'     => 'dome-table-lamp',
  ],
  [
    'name'        => 'Rounded Vase',
    'detail'      => 'Sand stoneware',
    'description' => 'Wide enough for a full bunch, and steady when it is empty.',
    'price'       => 30,
    'old_price'   => 38,
    'materials'   => ['ceramic'],
    'picture'     => 'rounded-vase',
  ],
  [
    'name'        => 'Round Stool',
    'detail'      => 'Back in February',
    'description' => 'A seat, a side table or a step to the top shelf.',
    'price'       => 120,
    'sold_out'    => true,
    'materials'   => ['wood'],
    'picture'     => 'round-stool',
  ],
  [
    'name'        => 'Deep Bowl',
    'detail'      => 'Holds 1.5 liters',
    'description' => 'Deep sides keep soup and salad where they belong.',
    'price'       => 28,
    'materials'   => ['ceramic'],
    'picture'     => 'deep-bowl',
  ],
  [
    'name'        => 'Storage Canister',
    'detail'      => 'With a tight lid',
    'description' => 'Keeps coffee, tea and flour dry on an open shelf.',
    'price'       => 32,
    'materials'   => ['ceramic'],
    'picture'     => 'storage-canister',
  ],
  [
    'name'        => 'Everyday Mug',
    'detail'      => 'Dishwasher safe',
    'description' => 'Straight sides and a handle with room for three fingers.',
    'price'       => 18,
    'materials'   => ['ceramic'],
    'picture'     => 'straight-sided-mug',
  ],
  [
    'name'        => 'First Home Set',
    'detail'      => 'Stool, canister, bowl and mug',
    'description' => 'Four pieces for a first kitchen, for less than one by one.',
    'price'       => 165,
    'old_price'   => 198,
    'materials'   => ['wood', 'ceramic'],
    'picture'     => 'stool-stack',
  ],
  [
    'name'        => 'Table Lamp Pair',
    'detail'      => 'One large, one small',
    'description' => 'The same lamp in two sizes, for both ends of a sideboard.',
    'price'       => 150,
    'materials'   => ['steel'],
    'picture'     => 'dome-table-lamp-pair',
  ],
];

// Value in a product => label of its filter.
$materials = ['ceramic' => 'Ceramic', 'wood' => 'Wood', 'steel' => 'Steel'];

// The slider starts at the highest price, which leaves nothing out, and always keeps the cheapest product.
$price_step = 10;
$prices     = array_column($products, 'price');
$price_min  = (int) ceil(min($prices) / $price_step) * $price_step;
$price_max  = (int) ceil(max($prices) / $price_step) * $price_step;

$total       = count($products);
$total_label = $total . ($total === 1 ? ' product' : ' products');
$form_id     = 'product-listing-filters';
$clear       = ['type' => 'reset', 'attributes' => ['form' => $form_id]];

$is_list      = in_array($view, ['list-card', 'list-plain'], true);
$list_classes = [
  'card'       => 'grid grid-cols-2 gap-item lg:grid-cols-3',
  'plain'      => 'grid grid-cols-2 gap-x-item gap-y-group lg:grid-cols-3',
  'list-card'  => 'grid gap-item',
  // Each row has its own line on top, because divide-y would leave a double line when the last row is filtered out.
  'list-plain' => 'border-b border-border',
];
?>
<section class="product-listing mx-auto w-full max-w-page px-gutter py-section sm:py-page-y js-product-listing" id="product-listing" aria-labelledby="product-listing-title">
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

  <div class="product-listing-body mt-group grid gap-group sm:mt-section lg:grid-cols-4">
    <?php // Stays in view beside a long list. Below lg only the form is used, in the drawer. ?>
    <div class="product-listing-sidebar hidden lg:sticky lg:top-group lg:block lg:self-start">
      <div class="product-listing-sidebar-header flex items-center justify-between gap-item pb-item">
        <h3 class="product-listing-sidebar-title text-content-title text-strong" id="product-listing-filters-title">Filter products</h3>
        <?php component('button', $clear + [
          'label'   => 'Clear',
          'variant' => 'ghost',
          'class'   => 'product-listing-clear -mr-control-x-md',
        ]); ?>
      </div>
      <div class="product-listing-sidebar-content border-y border-border py-item js-product-listing-sidebar">
        <form
          class="product-listing-filters grid gap-item js-product-listing-form"
          id="<?= e($form_id); ?>"
          aria-labelledby="product-listing-filters-title"
          autocomplete="off"
        >
          <?php ob_start(); ?>
          <?php foreach ($materials as $value => $label): ?>
            <?php component('checkbox', [
              'label' => $label,
              'name'  => 'material',
              'id'    => 'product-listing-material-' . $value,
              'value' => $value,
            ]); ?>
          <?php endforeach; ?>
          <?php component('fieldset', [
            'legend'  => 'Material',
            'id'      => 'product-listing-material',
            'content' => ob_get_clean(),
            'class'   => 'product-listing-material',
          ]); ?>
          <?php component('slider', [
            'label' => 'Highest price',
            'name'  => 'price',
            'id'    => 'product-listing-price',
            'value' => $price_max,
            'min'   => $price_min,
            'max'   => $price_max,
            'step'  => $price_step,
            'unit'  => ' dollars',
            'class' => 'product-listing-price border-t border-border pt-item',
          ]); ?>
          <div class="product-listing-switches grid gap-item border-t border-border pt-item pointer-coarse:gap-0">
            <?php component('switch', ['label' => 'On sale', 'name' => 'sale', 'id' => 'product-listing-sale']); ?>
            <?php component('switch', ['label' => 'In stock', 'name' => 'in_stock', 'id' => 'product-listing-in-stock']); ?>
          </div>
          <?php // Part of the form, so it also speaks in the drawer, where the page behind is silent. ?>
          <p class="product-listing-status sr-only js-product-listing-status" role="status"></p>
        </form>
      </div>
    </div>

    <div class="product-listing-results min-w-0 lg:col-span-3">
      <div class="product-listing-toolbar mb-item flex min-h-control-md items-center justify-between gap-item">
        <p
          class="product-listing-count rounded-item text-body outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-product-listing-count"
          tabindex="-1"
        ><?= e($total_label); ?></p>
        <?php component('drawer', [
          'id'      => 'product-listing-drawer',
          'title'   => 'Filters',
          'side'    => 'bottom',
          'content' => '<div class="product-listing-drawer-content js-product-listing-drawer"></div>',
          'trigger' => [
            'label'   => 'Filters',
            'count'   => '0',
            'icon'    => 'sliders-horizontal',
            'variant' => 'secondary',
            'class'   => 'product-listing-open not-data-filtered:[&_.button-count]:hidden lg:hidden js-product-listing-open',
          ],
          'actions' => [
            [
              'label' => 'Show ' . $total . ($total === 1 ? ' Product' : ' Products'),
              'class' => 'product-listing-show js-dialog-close js-product-listing-show',
            ],
            $clear + ['label' => 'Clear All', 'variant' => 'secondary', 'class' => 'product-listing-clear'],
          ],
        ]); ?>
      </div>

      <ul class="<?= e(class_names('product-listing-list', variant($list_classes, $view), 'js-product-listing-list')); ?>" role="list">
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
          <li
            class="<?= e(class_names(
              'product-listing-item min-w-0',
              $view === 'list-plain' ? 'border-t border-border py-item' : '',
              'js-product-listing-item'
            )); ?>"
            <?= attributes([
              'data-price'     => $product['price'],
              'data-materials' => implode(' ', $product['materials']),
              'data-sale'      => $old_price > 0 && !$is_sold_out,
              'data-in-stock'  => !$is_sold_out,
            ]); ?>
          >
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

      <?php component('empty', [
        'title'       => 'No products match',
        'description' => 'Try a higher price, or turn off a filter.',
        'icon'        => 'search',
        'variant'     => 'outline',
        'actions'     => [$clear + ['label' => 'Clear Filters', 'variant' => 'secondary', 'class' => 'product-listing-clear']],
        'class'       => 'product-listing-empty js-product-listing-empty',
        'attributes'  => ['hidden' => true],
      ]); ?>
    </div>
  </div>
</section>
