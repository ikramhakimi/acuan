<?php
/** Showcase scene: a product page. Sample data only. */
$gallery_items = [
  ['src' => url('samples/square.svg'), 'alt' => 'Sample print of a square landscape in indigo'],
  ['src' => url('samples/landscape-1.svg'), 'alt' => 'Sample print of hills and a pale sun'],
  ['src' => url('samples/landscape-2.svg'), 'alt' => 'Second sample landscape print'],
  ['src' => url('samples/portrait.svg'), 'alt' => 'Sample portrait print'],
];

$product_details = [
  [
    'title'   => 'Paper and ink',
    'content' => '<p>Printed on 200 gsm matte paper with inks that keep their color for years.</p>',
    'open'    => true,
  ],
  ['title' => 'Delivery', 'content' => '<p>Sent flat in 2 to 4 working days. Free for orders over $80.</p>'],
  ['title' => 'Returns', 'content' => '<p>Send it back within 30 days for a full refund.</p>'],
];

$related_products = [
  ['title' => 'Morning Hills', 'price' => '$42.00', 'src' => url('samples/landscape-1.svg')],
  ['title' => 'Quiet Valley', 'price' => '$42.00', 'src' => url('samples/landscape-2.svg')],
  ['title' => 'Tall Horizon', 'price' => '$56.00', 'src' => url('samples/portrait.svg')],
  ['title' => 'Indigo Square', 'price' => '$48.00', 'src' => url('samples/square.svg')],
  ['title' => 'Evening Hills', 'price' => '$42.00', 'src' => url('samples/landscape-1.svg')],
];

$related_cards = [];
foreach ($related_products as $product) {
  $related_cards[] = component_html('card', [
    'title'         => $product['title'],
    'heading_level' => 4,
    'description'   => $product['price'],
    'padding'       => 'sm',
    'media'         => component_html('image', [
      'src'     => $product['src'],
      'ratio'   => 'photo',
      'variant' => 'flush',
    ]),
  ]);
}
?>
<div class="grid gap-section p-container-lg">
  <?php component('breadcrumb', [
    'label' => 'Sample product breadcrumb',
    'items' => [
      ['label' => 'Shop', 'href' => '#product'],
      ['label' => 'Prints', 'href' => '#product'],
      ['label' => 'Indigo Landscape'],
    ],
  ]); ?>
  <div class="grid items-start gap-section lg:grid-cols-2">
    <?php component('gallery', ['id' => 'showcase-gallery', 'label' => 'Pictures of Indigo Landscape', 'items' => $gallery_items]); ?>
    <div class="grid min-w-0 gap-group">
      <div class="grid justify-items-start gap-related">
        <?php component('badge', ['label' => 'In stock', 'variant' => 'success']); ?>
        <h3 class="text-3xl font-semibold tracking-tight text-strong">Indigo Landscape</h3>
        <p class="text-xl font-semibold text-strong">$48.00</p>
        <p>A calm print of hills at first light, for a wall that needs one good picture.</p>
      </div>
      <?php component('radio', [
        'legend'  => 'Size',
        'name'    => 'showcase_size',
        'variant' => 'card',
        'options' => [
          'small' => ['label' => 'Small', 'description' => '30 × 30 cm'],
          'large' => ['label' => 'Large', 'description' => '50 × 50 cm'],
        ],
        'value'   => 'small',
      ]); ?>
      <?php component('input-number', [
        'label' => 'Quantity',
        'name'  => 'showcase_quantity',
        'value' => 1,
        'min'   => 1,
        'max'   => 10,
        'class' => 'max-w-48',
      ]); ?>
      <div class="flex flex-wrap gap-related">
        <?php component('button', ['label' => 'Add to Cart', 'size' => 'lg', 'icon' => 'shopping-cart']); ?>
        <?php component('button', ['label' => 'Share', 'size' => 'lg', 'variant' => 'secondary', 'icon' => 'share-2']); ?>
      </div>
      <?php component('accordion', ['id' => 'showcase-details', 'heading_level' => 4, 'items' => $product_details]); ?>
    </div>
  </div>
  <?php component('carousel', ['title' => 'You may also like', 'heading_level' => 3, 'items' => $related_cards]); ?>
</div>
