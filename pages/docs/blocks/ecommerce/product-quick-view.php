<?php
/**
 * Block:     product-quick-view
 * Purpose:   Lets people look closer at a product, choose a color and size, and add it to the cart without leaving the
 *            list.
 * Structure: Section > products with a plus button, then one dialog for each product.
 *            Dialog > pictures (thumbnails beside one large picture), then details (name, price, options, actions).
 * Data:      $view and $products. The first picture is the main one. cover fills the frame, for a photo of a room.
 *            A price belongs to a size. A product with one size does not show the choice. sold_out takes away the cart.
 * Behavior:  dialog.js opens and closes the dialogs. The chosen picture, color and price are CSS only: $shown_by has
 *            the classes that show a part when the radio at the same position is checked, for up to four choices.
 * Colors:    The sample pictures are white cut-outs, so a color tints them. With a photo for each color, show that
 *            photo in place of the tint.
 * Layout:    The page needs the toast component once, to confirm what was added.
 */

// card or plain.
$view = $view ?? 'card';

// Sample content. Replace it with your own products, prices and links.
$product_link = '#product-quick-view';
$products     = [
  [
    'id'          => 'dome-table-lamp',
    'name'        => 'Dome Table Lamp',
    'label'       => 'Lighting',
    'description' => 'A soft, even light for desks and bedside tables. Touch the base to dim it, and hold to turn it off.',
    'rating'      => ['value' => 4.6, 'count' => '128 reviews'],
    'stock'       => ['label' => 'In stock', 'variant' => 'success'],
    'colors'      => ['Chalk' => '#ffffff', 'Sage' => '#a9b8a0', 'Clay' => '#d59a7c', 'Slate' => '#8492a6'],
    'sizes'       => [
      ['label' => '24 cm', 'price' => 64],
      ['label' => '32 cm', 'price' => 84],
      ['label' => '40 cm', 'price' => 112],
    ],
    'pictures'    => [
      ['src' => 'dome-table-lamp', 'alt' => 'Table lamp with a dome shade and a round base'],
      ['src' => 'dome-table-lamp-three-quarter', 'alt' => 'The lamp from slightly above'],
      ['src' => 'dome-table-lamp-pair', 'alt' => 'A large and a small lamp side by side'],
    ],
  ],
  [
    'id'          => 'rounded-vase',
    'name'        => 'Rounded Vase',
    'label'       => 'Decor',
    'description' => 'Wide enough for a full bunch, and steady when it is empty. Glazed inside, so it holds water.',
    'rating'      => ['value' => 4.8, 'count' => '64 reviews'],
    'stock'       => ['label' => 'Only 3 left', 'variant' => 'warning'],
    'colors'      => ['Chalk' => '#ffffff', 'Sand' => '#dcc7a3', 'Clay' => '#d59a7c'],
    'sizes'       => [
      ['label' => 'Small', 'price' => 30, 'old_price' => 38],
      ['label' => 'Large', 'price' => 46, 'old_price' => 58],
    ],
    'pictures'    => [
      ['src' => 'rounded-vase', 'alt' => 'Round vase with a short neck'],
      ['src' => 'wall-shelves', 'alt' => 'The vase on a shelf beside a mug and a bowl', 'cover' => true],
    ],
  ],
  [
    'id'          => 'everyday-mug',
    'name'        => 'Everyday Mug',
    'label'       => 'Tableware',
    'description' => 'Straight sides and a handle with room for three fingers. It fits under most coffee machines.',
    'rating'      => ['value' => 4.4, 'count' => '212 reviews'],
    'stock'       => ['label' => 'In stock', 'variant' => 'success'],
    'colors'      => ['Chalk' => '#ffffff', 'Sage' => '#a9b8a0', 'Sand' => '#dcc7a3', 'Slate' => '#8492a6'],
    'sizes'       => [['label' => '350 ml', 'price' => 18]],
    'pictures'    => [
      ['src' => 'straight-sided-mug', 'alt' => 'Mug with straight sides and a large handle'],
      ['src' => 'desk-flat-lay', 'alt' => 'The mug on a desk with a notebook and a bowl, from above', 'cover' => true],
      ['src' => 'wall-shelves', 'alt' => 'The mug on a shelf between a vase and a bowl', 'cover' => true],
    ],
  ],
  [
    'id'          => 'round-stool',
    'name'        => 'Round Stool',
    'label'       => 'Furniture',
    'description' => 'A seat, a side table or a step to the top shelf. The rounded edge is easy to grip when you move it.',
    'rating'      => ['value' => 4.7, 'count' => '91 reviews'],
    'stock'       => ['label' => 'Back in February'],
    'sold_out'    => 'Back in February',
    'colors'      => ['Chalk' => '#ffffff', 'Clay' => '#d59a7c'],
    'sizes'       => [['label' => '45 cm', 'price' => 120]],
    'pictures'    => [['src' => 'round-stool', 'alt' => 'Stool with a round seat and three thick legs']],
  ],
];
$services     = [
  ['icon' => 'truck', 'label' => 'Free delivery over $50'],
  ['icon' => 'undo-2', 'label' => 'Free returns for 30 days'],
];

$money   = fn (float $amount): string => '$' . number_format($amount, 2);
$picture = fn (string $name): string => asset('samples/homeware/' . $name . '.webp');

$list_classes = [
  'card'  => 'gap-item',
  'plain' => 'gap-x-item gap-y-group',
];

// Written out in full, because Tailwind reads the class names from this file.
$shown_by = [
  'picture' => [
    'group-has-[.product-quick-view-thumb:nth-child(1)_:checked]/quick:visible group-has-[.product-quick-view-thumb:nth-child(1)_:checked]/quick:opacity-100',
    'group-has-[.product-quick-view-thumb:nth-child(2)_:checked]/quick:visible group-has-[.product-quick-view-thumb:nth-child(2)_:checked]/quick:opacity-100',
    'group-has-[.product-quick-view-thumb:nth-child(3)_:checked]/quick:visible group-has-[.product-quick-view-thumb:nth-child(3)_:checked]/quick:opacity-100',
    'group-has-[.product-quick-view-thumb:nth-child(4)_:checked]/quick:visible group-has-[.product-quick-view-thumb:nth-child(4)_:checked]/quick:opacity-100',
  ],
  'tint'    => [
    'group-has-[.product-quick-view-swatch:nth-child(1)_:checked]/quick:opacity-100',
    'group-has-[.product-quick-view-swatch:nth-child(2)_:checked]/quick:opacity-100',
    'group-has-[.product-quick-view-swatch:nth-child(3)_:checked]/quick:opacity-100',
    'group-has-[.product-quick-view-swatch:nth-child(4)_:checked]/quick:opacity-100',
  ],
  'color'   => [
    'group-has-[.product-quick-view-swatch:nth-child(1)_:checked]/quick:inline',
    'group-has-[.product-quick-view-swatch:nth-child(2)_:checked]/quick:inline',
    'group-has-[.product-quick-view-swatch:nth-child(3)_:checked]/quick:inline',
    'group-has-[.product-quick-view-swatch:nth-child(4)_:checked]/quick:inline',
  ],
  'size'    => [
    'group-has-[.product-quick-view-sizes_.radio-label:nth-child(1)_:checked]/quick:block',
    'group-has-[.product-quick-view-sizes_.radio-label:nth-child(2)_:checked]/quick:block',
    'group-has-[.product-quick-view-sizes_.radio-label:nth-child(3)_:checked]/quick:block',
    'group-has-[.product-quick-view-sizes_.radio-label:nth-child(4)_:checked]/quick:block',
  ],
];

$dialog_classes = class_names(
  'product-quick-view-dialog group/quick m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-content flex-col',
  'overflow-hidden rounded-container-lg border border-border-overlay bg-surface bg-clip-padding text-base text-body',
  'shadow-modal backdrop:bg-overlay open:flex',
  require APP_ROOT . '/components/dialog/motion-classes.php',
  'js-dialog'
);
?>
<section class="product-quick-view mx-auto w-full max-w-page px-gutter py-section sm:py-page-y" id="product-quick-view" aria-labelledby="product-quick-view-heading">
  <h2 class="product-quick-view-heading text-public-title text-balance text-strong" id="product-quick-view-heading">New this season</h2>
  <ul class="<?= e(class_names('product-quick-view-list mt-group grid grid-cols-2 sm:mt-section lg:grid-cols-4', variant($list_classes, $view))); ?>" role="list">
    <?php foreach ($products as $product): ?>
      <?php
      $first_size  = $product['sizes'][0];
      $is_plain    = $view === 'plain';
      $open_button = [
        'label'      => 'Quick view: ' . $product['name'],
        'variant'    => 'secondary',
        'size'       => 'sm',
        'icon'       => 'plus',
        'icon_only'  => true,
        'class'      => 'product-quick-view-open js-dialog-open',
        'attributes' => [
          'aria-haspopup' => 'dialog',
          'data-dialog'   => 'product-quick-view-' . $product['id'],
        ],
      ];
      ?>
      <li class="product-quick-view-item relative">
        <?php // Card Product puts an icon action on the picture, which is its place in the plain view. ?>
        <?php component('card-product', [
          'name'     => $product['name'],
          'href'     => $product_link,
          'image'    => $picture($product['pictures'][0]['src']),
          'fit'      => 'contain',
          'detail'   => $product['sold_out'] ?? $product['label'],
          'price'    => [
            'current' => (count($product['sizes']) > 1 ? 'From ' : '') . $money($first_size['price']),
            'old'     => isset($first_size['old_price']) ? $money($first_size['old_price']) : '',
          ],
          'sold_out' => isset($product['sold_out']),
          'variant'  => $view,
          'action'   => $is_plain ? $open_button : [],
          // In the card view the padding keeps a long price clear of the button.
          'class'    => class_names('product-quick-view-card', $is_plain ? '' : '[&_.card-product-price]:pr-control-md'),
        ]); ?>
        <?php if (!$is_plain): ?>
          <div class="product-quick-view-corner absolute right-inset bottom-inset flex">
            <?php component('button', $open_button); ?>
          </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php foreach ($products as $product): ?>
    <?php
    $id          = 'product-quick-view-' . $product['id'];
    $has_thumbs  = count($product['pictures']) > 1;
    $has_sizes   = count($product['sizes']) > 1;
    $is_sold_out = isset($product['sold_out']);
    ?>
    <dialog class="<?= e($dialog_classes); ?>" id="<?= e($id); ?>" aria-labelledby="<?= e($id); ?>-title" data-close-on-backdrop>
      <?php component('button', [
        'label'     => 'Close',
        'variant'   => 'secondary',
        'size'      => 'sm',
        'icon'      => 'x',
        'icon_only' => true,
        'class'     => 'product-quick-view-close absolute top-container right-container z-1 js-dialog-close',
      ]); ?>
      <div class="product-quick-view-scroller min-h-0 flex-1 overflow-y-auto overscroll-contain outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 js-dialog-scroller">
        <div class="product-quick-view-content grid gap-container-md p-container-md md:grid-cols-2">
          <div class="product-quick-view-gallery flex flex-col-reverse gap-related md:h-full md:flex-row">
            <?php if ($has_thumbs): ?>
              <fieldset class="product-quick-view-thumbs shrink-0">
                <legend class="product-quick-view-thumbs-legend sr-only">Picture</legend>
                <div class="product-quick-view-thumbs-list flex gap-related md:flex-col">
                  <?php foreach ($product['pictures'] as $index => $item): ?>
                    <label class="<?= e(class_names(
                      'product-quick-view-thumb relative block size-16 cursor-pointer overflow-hidden rounded-container bg-media',
                      'border-2 border-transparent hover:border-control has-checked:border-inverse',
                      'transition-colors duration-fast motion-reduce:transition-none',
                      'outline-ring has-focus-visible:outline-2 has-focus-visible:outline-offset-2'
                    )); ?>">
                      <input
                        class="product-quick-view-thumb-control sr-only"
                        type="radio"
                        name="<?= e($id); ?>-picture"
                        value="<?= $index + 1; ?>"
                        aria-label="<?= e($item['alt']); ?>"
                        <?= $index === 0 ? 'checked' : ''; ?>
                      >
                      <img class="product-quick-view-thumb-image size-full object-cover" src="<?= e($picture($item['src'])); ?>" alt="" loading="lazy">
                    </label>
                  <?php endforeach; ?>
                </div>
              </fieldset>
            <?php endif; ?>
            <div class="product-quick-view-stage relative isolate aspect-4/3 min-w-0 overflow-hidden rounded-container bg-media overlay-border md:aspect-auto md:min-h-120 md:flex-1">
              <?php foreach ($product['pictures'] as $index => $item): ?>
                <?php
                $src             = $picture($item['src']);
                $is_cover        = $item['cover'] ?? false;
                $picture_classes = class_names('product-quick-view-picture absolute inset-0', $has_thumbs ? class_names(
                  'invisible opacity-0 transition-[opacity,visibility] duration-normal motion-reduce:transition-none',
                  $shown_by['picture'][$index]
                ) : '');
                ?>
                <div class="<?= e($picture_classes); ?>">
                  <img
                    class="<?= e(class_names('product-quick-view-image absolute inset-0 size-full', $is_cover ? 'object-cover' : 'object-contain')); ?>"
                    src="<?= e($src); ?>"
                    alt="<?= e($item['alt']); ?>"
                    loading="lazy"
                    decoding="async"
                  >
                  <?php // One tint for each color after the first. The first color is the picture itself. ?>
                  <?php foreach ($is_cover ? [] : array_slice(array_values($product['colors']), 1, null, true) as $color_index => $color): ?>
                    <span
                      class="<?= e(class_names(
                        'product-quick-view-tint absolute inset-0 opacity-0 mix-blend-multiply',
                        'transition-opacity duration-normal motion-reduce:transition-none',
                        $shown_by['tint'][$color_index]
                      )); ?>"
                      style="background-color: <?= e($color); ?>; mask: url('<?= e($src); ?>') center / contain no-repeat"
                      aria-hidden="true"
                    ></span>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="product-quick-view-details grid min-w-0 content-start gap-item">
            <?php // The padding leaves room for the close button. ?>
            <div class="product-quick-view-intro grid gap-related md:pr-group">
              <p class="product-quick-view-label text-hint text-muted"><?= e($product['label']); ?></p>
              <h2 class="product-quick-view-title text-content-title text-pretty text-strong" id="<?= e($id); ?>-title"><?= e($product['name']); ?></h2>
              <div class="product-quick-view-facts flex flex-wrap items-center gap-related">
                <?php component('rating', $product['rating'] + ['size' => 'sm', 'class' => 'product-quick-view-rating']); ?>
                <?php component('badge', $product['stock'] + ['class' => 'product-quick-view-stock']); ?>
              </div>
            </div>

            <div class="product-quick-view-prices" aria-live="polite">
              <?php foreach ($product['sizes'] as $index => $size): ?>
                <?php $old_price = $is_sold_out ? 0 : ($size['old_price'] ?? 0); ?>
                <div class="<?= e(class_names('product-quick-view-price', $has_sizes ? 'hidden ' . $shown_by['size'][$index] : '')); ?>">
                  <?php component('price', [
                    'current' => $money($size['price']),
                    'old'     => $old_price > 0 ? $money($old_price) : '',
                    'saving'  => $old_price > 0 ? 'Save $' . ($old_price - $size['price']) : '',
                    'size'    => 'xl',
                    'tone'    => $is_sold_out ? 'muted' : 'strong',
                  ]); ?>
                </div>
              <?php endforeach; ?>
            </div>

            <p class="product-quick-view-description text-pretty leading-content"><?= e($product['description']); ?></p>
            <hr class="product-quick-view-divider border-border">

            <?php ob_start(); ?>
            <div class="product-quick-view-swatches flex flex-wrap items-center gap-tight">
              <?php foreach (array_keys($product['colors']) as $index => $color): ?>
                <label class="<?= e(class_names(
                  'product-quick-view-swatch grid size-8 cursor-pointer place-items-center rounded-full pointer-coarse:size-11',
                  'border-2 border-transparent hover:border-control has-checked:border-inverse',
                  'transition-colors duration-fast motion-reduce:transition-none',
                  'outline-ring has-focus-visible:outline-2 has-focus-visible:outline-offset-2'
                )); ?>">
                  <input
                    class="product-quick-view-swatch-control sr-only"
                    type="radio"
                    name="<?= e($id); ?>-color"
                    value="<?= e($color); ?>"
                    aria-label="<?= e($color); ?>"
                    <?= $index === 0 ? 'checked' : ''; ?>
                  >
                  <span
                    class="product-quick-view-swatch-color size-5 rounded-full overlay-border forced-color-adjust-none pointer-coarse:size-8"
                    style="background-color: <?= e($product['colors'][$color]); ?>"
                  ></span>
                </label>
              <?php endforeach; ?>
              <span class="product-quick-view-color ml-related text-body" aria-hidden="true">
                <?php foreach (array_keys($product['colors']) as $index => $color): ?>
                  <span class="<?= e(class_names('product-quick-view-color-name hidden', $shown_by['color'][$index])); ?>"><?= e($color); ?></span>
                <?php endforeach; ?>
              </span>
            </div>
            <?php component('fieldset', [
              'legend'  => 'Color',
              'id'      => $id . '-color',
              'content' => ob_get_clean(),
              'class'   => 'product-quick-view-colors',
            ]); ?>
            <?php if ($has_sizes): ?>
              <?php component('radio', [
                'legend'  => 'Size',
                'name'    => $id . '-size',
                'variant' => 'segmented',
                'options' => array_column($product['sizes'], 'label', 'label'),
                'value'   => $product['sizes'][0]['label'],
                'class'   => 'product-quick-view-sizes',
              ]); ?>
            <?php endif; ?>

            <?php // Stays at the bottom edge while the rest scrolls, so the cart is always within reach. ?>
            <div class="<?= e(class_names(
              'product-quick-view-actions sticky bottom-0 -mx-container-md grid grid-cols-2 gap-related px-container-md py-inset',
              'border-t border-transparent bg-surface group-data-scrollable/quick:border-border'
            )); ?>">
              <?php if ($is_sold_out): ?>
                <?php component('button', [
                  'label'    => 'Sold Out',
                  'size'     => 'lg',
                  'disabled' => true,
                  'class'    => 'product-quick-view-add w-full',
                ]); ?>
              <?php else: ?>
                <?php component('button', [
                  'label'      => 'Add to Cart',
                  'icon'       => 'shopping-cart',
                  'size'       => 'lg',
                  'class'      => 'product-quick-view-add w-full js-toast-open js-dialog-close',
                  'attributes' => [
                    'data-toast' => json_encode(['message' => $product['name'] . ' added to cart', 'variant' => 'success']),
                  ],
                ]); ?>
              <?php endif; ?>
              <?php component('button', [
                'label'      => 'View Details',
                'href'       => $product_link,
                'variant'    => 'secondary',
                'size'       => 'lg',
                'class'      => 'product-quick-view-link w-full js-dialog-close',
                'attributes' => ['aria-label' => 'View Details: ' . $product['name']],
              ]); ?>
            </div>

            <ul class="product-quick-view-services flex flex-wrap gap-x-item gap-y-tight" role="list">
              <?php foreach ($services as $service): ?>
                <li class="product-quick-view-service flex items-center gap-related text-hint">
                  <?php component('icon', ['name' => $service['icon'], 'size' => 'sm', 'class' => 'text-muted']); ?>
                  <?= e($service['label']); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </dialog>
  <?php endforeach; ?>
</section>
