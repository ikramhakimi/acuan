<?php
$products = [
  ['name' => 'Rounded Vase', 'detail' => 'Sand', 'price' => '$38.00', 'src' => 'rounded-vase'],
  ['name' => 'Round Stool', 'detail' => 'Solid oak', 'price' => '$120.00', 'src' => 'round-stool'],
  ['name' => 'Deep Bowl', 'detail' => 'Oat', 'price' => '$28.00', 'src' => 'deep-bowl'],
  ['name' => 'Storage Canister', 'detail' => 'With a lid', 'price' => '$32.00', 'src' => 'storage-canister'],
  ['name' => 'Everyday Mug', 'detail' => 'White', 'price' => '$18.00', 'src' => 'straight-sided-mug'],
  ['name' => 'Stool Stack', 'detail' => 'Set of three', 'price' => '$330.00', 'src' => 'stool-stack'],
];
$items = [];
?>
<?php foreach ($products as $product): ?>
  <?php ob_start(); ?>
  <div class="grid gap-inset">
    <div><?php component('image', ['src' => asset('samples/homeware/' . $product['src'] . '.webp'), 'ratio' => 'square']); ?></div>
    <div class="flex items-start justify-between gap-related">
      <div class="grid min-w-0 gap-tight">
        <h3 class="font-medium text-strong">
          <?php component('link', ['label' => $product['name'], 'href' => '#also-like-pattern', 'variant' => 'standalone']); ?>
        </h3>
        <p class="text-hint text-muted"><?= e($product['detail']); ?></p>
      </div>
      <p class="shrink-0 text-strong tabular-nums"><?= e($product['price']); ?></p>
    </div>
  </div>
  <?php $items[] = ob_get_clean(); ?>
<?php endforeach; ?>
<?php // A shelf: the pictures line up with the cards above, so the row needs no card of its own. ?>
<?= $pattern_open(
  component_html('carousel', ['title' => 'You may also like', 'columns' => 3, 'items' => $items]),
  'py-container-md'
); ?>
