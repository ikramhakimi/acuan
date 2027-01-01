<?php
// The shop page behind a drawer. Data: $products_class, the columns of the grid.
$shop_products = [
  ['name' => 'Dome Table Lamp', 'price' => '$84.00', 'src' => 'samples/homeware/dome-table-lamp.webp'],
  ['name' => 'Rounded Vase', 'price' => '$38.00', 'src' => 'samples/homeware/rounded-vase.webp'],
  ['name' => 'Round Stool', 'price' => '$120.00', 'src' => 'samples/homeware/round-stool.webp'],
  ['name' => 'Everyday Mug', 'price' => '$18.00', 'src' => 'samples/homeware/straight-sided-mug.webp'],
  ['name' => 'Storage Canister', 'price' => '$32.00', 'src' => 'samples/homeware/storage-canister.webp'],
  ['name' => 'Deep Bowl', 'price' => '$28.00', 'src' => 'samples/homeware/deep-bowl.webp'],
];
?>
<div class="grid gap-item">
  <p class="text-section-title text-strong">Products</p>
  <div class="<?= e('grid gap-item ' . $products_class); ?>">
    <?php foreach ($shop_products as $product): ?>
      <div class="grid content-start gap-related">
        <img class="aspect-square w-full rounded-container bg-media object-cover" src="<?= e(asset($product['src'])); ?>" alt="" loading="lazy">
        <div class="grid">
          <span class="font-medium text-strong"><?= e($product['name']); ?></span>
          <span><?= e($product['price']); ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
