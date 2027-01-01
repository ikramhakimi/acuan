<?php
$items = [
  ['name' => 'Dome Table Lamp', 'detail' => '32 cm, 1 item', 'price' => '$84.00', 'src' => 'samples/homeware/dome-table-lamp.webp'],
  ['name' => 'Everyday Mug', 'detail' => 'White, 2 items', 'price' => '$36.00', 'src' => 'samples/homeware/straight-sided-mug.webp'],
];

$orders = component_html('table', [
  'label'   => 'Orders',
  'columns' => [
    ['label' => 'Order'],
    ['label' => 'Customer'],
    ['label' => 'Status'],
    ['label' => 'Total', 'align' => 'end'],
  ],
  'rows'    => [
    ['1284', 'Mei Ling Tan', 'Paid', '$120.00'],
    ['1283', 'Oliver Hughes', 'Sent', '$38.00'],
    ['1282', 'Aisyah Rahman', 'Sent', '$204.00'],
    ['1281', 'Arjun Pillai', 'Delivered', '$56.00'],
    ['1280', 'Oliver Hughes', 'Delivered', '$84.00'],
    ['1279', 'Mei Ling Tan', 'Refunded', '$32.00'],
    ['1278', 'Aisyah Rahman', 'Delivered', '$148.00'],
    ['1277', 'Arjun Pillai', 'Delivered', '$28.00'],
    ['1276', 'Oliver Hughes', 'Delivered', '$66.00'],
  ],
]);
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <ul class="divide-y divide-border border-y border-border" role="list">
    <?php foreach ($items as $item): ?>
      <li class="flex items-center gap-inset py-row-y-md">
        <img class="size-14 shrink-0 rounded-control bg-media object-cover overlay-border" src="<?= e(asset($item['src'])); ?>" alt="" loading="lazy">
        <div class="grid min-w-0 flex-1">
          <p class="font-medium text-strong"><?= e($item['name']); ?></p>
          <p class="text-muted"><?= e($item['detail']); ?></p>
        </div>
        <p class="text-strong tabular-nums"><?= e($item['price']); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php component('data-list', [
    'items' => [
      ['label' => 'Customer', 'value' => 'Mei Ling Tan'],
      ['label' => 'Deliver to', 'value' => '14 Garden Row, Northside'],
      ['label' => 'Delivery', 'value' => 'Standard, 2 to 4 days'],
      ['label' => 'Payment', 'value' => 'Visa 4242, $120.00'],
    ],
  ]); ?>
</div>
<?= $pattern_drawer(
  '<div class="grid gap-item"><p class="text-section-title text-strong">Orders</p>' . $orders . '</div>',
  [
    'id'          => 'pattern-drawer-order',
    'title'       => 'Order 1284',
    'description' => 'Paid on 18 December at 14:20.',
    'content'     => ob_get_clean(),
    'actions'     => [
      ['label' => 'Mark as Sent', 'icon' => 'truck'],
      ['label' => 'Print Label', 'variant' => 'secondary'],
    ],
  ]
); ?>
