<?php
/** Showcase scene: a product page. Sample data only. */
$gallery_items = [
  ['src' => url('samples/homeware/dome-table-lamp.webp'), 'alt' => 'White table lamp with a dome shade'],
  ['src' => url('samples/homeware/dome-table-lamp-three-quarter.webp'), 'alt' => 'The lamp from slightly above'],
  ['src' => url('samples/homeware/dome-table-lamp-pair.webp'), 'alt' => 'The large and small lamp side by side'],
  ['src' => url('samples/homeware/design-studio.webp'), 'alt' => 'The lamp on a worktable'],
];

$product_details = [
  [
    'title'   => 'Material and light',
    'content' => '<p>Powder-coated steel in matte white. Takes one E27 bulb, up to 40 W.</p>',
    'open'    => true,
  ],
  ['title' => 'Delivery', 'content' => '<p>Arrives in 2 to 4 working days. Free for orders over $80.</p>'],
  ['title' => 'Returns', 'content' => '<p>Send it back within 30 days for a full refund.</p>'],
];

$related_products = [
  ['title' => 'Rounded Vase', 'price' => '$38.00', 'src' => url('samples/homeware/rounded-vase.webp')],
  ['title' => 'Round Stool', 'price' => '$120.00', 'src' => url('samples/homeware/round-stool.webp')],
  ['title' => 'Storage Canister', 'price' => '$32.00', 'src' => url('samples/homeware/storage-canister.webp')],
  ['title' => 'Deep Bowl', 'price' => '$28.00', 'src' => url('samples/homeware/deep-bowl.webp')],
  ['title' => 'Everyday Mug', 'price' => '$18.00', 'src' => url('samples/homeware/straight-sided-mug.webp')],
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
      ['label' => 'Lighting', 'href' => '#product'],
      ['label' => 'Dome Table Lamp'],
    ],
  ]); ?>
  <div class="grid items-start gap-section lg:grid-cols-2">
    <?php component('gallery', ['id' => 'showcase-gallery', 'label' => 'Pictures of Dome Table Lamp', 'items' => $gallery_items]); ?>
    <div class="grid min-w-0 gap-group">
      <div class="grid justify-items-start gap-related">
        <?php component('badge', ['label' => 'In stock', 'variant' => 'success']); ?>
        <h3 class="text-3xl font-semibold tracking-tight text-strong">Dome Table Lamp</h3>
        <p class="text-xl font-semibold text-strong">$89.00</p>
        <p class="leading-content">A small lamp with a soft, wide glow, for a desk, a shelf or a bedside.</p>
      </div>
      <?php component('radio', [
        'legend'  => 'Size',
        'name'    => 'showcase_size',
        'variant' => 'card',
        'options' => [
          'small' => ['label' => 'Small', 'description' => '28 cm high'],
          'large' => ['label' => 'Large', 'description' => '42 cm high'],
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
