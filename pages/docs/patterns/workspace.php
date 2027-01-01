<?php
$workspace_link = '#workspace-pattern';
$products       = [
  ['name' => 'Dome Table Lamp', 'detail' => '2 sizes', 'stock' => '48 in stock', 'variant' => 'success', 'price' => '$84.00', 'src' => 'dome-table-lamp'],
  ['name' => 'Round Stool', 'detail' => 'Solid oak', 'stock' => '6 left', 'variant' => 'warning', 'price' => '$120.00', 'src' => 'round-stool'],
  ['name' => 'Rounded Vase', 'detail' => '3 colors', 'stock' => '31 in stock', 'variant' => 'success', 'price' => '$38.00', 'src' => 'rounded-vase'],
  ['name' => 'Everyday Mug', 'detail' => '4 colors', 'stock' => 'Sold out', 'variant' => 'danger', 'price' => '$18.00', 'src' => 'straight-sided-mug'],
  ['name' => 'Deep Bowl', 'detail' => '2 colors', 'stock' => '22 in stock', 'variant' => 'success', 'price' => '$28.00', 'src' => 'deep-bowl'],
  ['name' => 'Storage Canister', 'detail' => 'With a lid', 'stock' => '19 in stock', 'variant' => 'success', 'price' => '$32.00', 'src' => 'storage-canister'],
  ['name' => 'Stool Stack', 'detail' => 'Set of three', 'stock' => '4 left', 'variant' => 'warning', 'price' => '$330.00', 'src' => 'stool-stack'],
];
?>
<?php ob_start(); ?>
<h2 class="min-w-0 truncate text-card-title text-strong">Products</h2>
<?php component('button', ['label' => 'Add Product', 'icon' => 'plus', 'size' => 'sm', 'class' => 'ml-auto']); ?>
<?php $bar = ob_get_clean(); ?>
<?php ob_start(); ?>
<div class="grid gap-group p-container-md">
  <div class="grid grid-cols-2 gap-item">
    <?php component('stat', ['label' => 'Products', 'value' => '64', 'hint' => '5 added this month']); ?>
    <?php component('stat', ['label' => 'Low stock', 'value' => '7', 'hint' => '2 are sold out']); ?>
  </div>
  <ul class="grid divide-y divide-border border-t border-border" role="list">
    <?php foreach ($products as $product): ?>
      <li class="flex items-center gap-inset py-row-y-md last:pb-0">
        <div class="w-10 shrink-0">
          <?php component('image', ['src' => asset('samples/homeware/' . $product['src'] . '.webp'), 'ratio' => 'square']); ?>
        </div>
        <div class="grid min-w-0 flex-1 justify-items-start">
          <?php component('link', [
            'label'   => $product['name'],
            'href'    => $workspace_link,
            'variant' => 'standalone',
            'class'   => 'font-medium text-strong',
          ]); ?>
          <span class="text-hint text-muted"><?= e($product['detail']); ?></span>
        </div>
        <?php component('badge', ['label' => $product['stock'], 'variant' => $product['variant'], 'class' => 'shrink-0']); ?>
        <span class="w-16 shrink-0 text-right text-strong tabular-nums max-sm:hidden"><?= e($product['price']); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php $content = ob_get_clean(); ?>
<?php component('sidebar', [
  'id'          => 'pattern-workspace',
  'label'       => 'Shop workspace',
  'contained'   => true,
  'collapsible' => 'icon',
  'class'       => 'rounded-container-lg shadow-raised',
  'header'      => [
    'title'       => 'Northside Studio',
    'description' => 'Online shop',
    'icon'        => 'shapes',
    'href'        => $workspace_link,
  ],
  'groups'      => [
    [
      'items' => [
        ['label' => 'Home', 'href' => $workspace_link, 'icon' => 'house'],
        ['label' => 'Orders', 'href' => $workspace_link, 'icon' => 'inbox', 'badge' => '5'],
        [
          'label' => 'Catalog',
          'icon'  => 'package',
          'items' => [
            ['label' => 'Products', 'href' => $workspace_link, 'current' => true],
            ['label' => 'Collections', 'href' => $workspace_link],
            ['label' => 'Stock', 'href' => $workspace_link],
          ],
        ],
        ['label' => 'Customers', 'href' => $workspace_link, 'icon' => 'users'],
      ],
    ],
    [
      'title' => 'Sell',
      'items' => [
        ['label' => 'Discounts', 'href' => $workspace_link, 'icon' => 'tag'],
        ['label' => 'Reports', 'href' => $workspace_link, 'icon' => 'chart-column'],
        ['label' => 'Settings', 'href' => $workspace_link, 'icon' => 'settings'],
      ],
    ],
  ],
  'footer'      => [
    'title'       => $people['aisyah']['name'],
    'description' => 'aisyah@example.com',
    'avatar'      => $people['aisyah'],
    'menu'        => [
      'id'    => 'pattern-workspace-user',
      'items' => [
        ['label' => 'Your Account', 'icon' => 'user'],
        ['label' => 'Notifications', 'icon' => 'bell'],
      ],
    ],
  ],
  'bar'         => $bar,
  'content'     => $content,
]); ?>
