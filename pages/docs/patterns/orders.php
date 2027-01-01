<?php
// Newest first. Delivery and refund states match the other patterns, such as order HM-2048 in Delivery.
$orders = [
  ['number' => 'HM-2054', 'person' => 'nadia', 'date' => '1 Jan', 'status' => 'pack', 'total' => '$38.00'],
  ['number' => 'HM-2053', 'person' => 'callum', 'date' => '1 Jan', 'status' => 'pack', 'total' => '$204.00'],
  ['number' => 'HM-2052', 'person' => 'kavitha', 'date' => '31 Dec', 'status' => 'pack', 'total' => '$84.00'],
  ['number' => 'HM-2051', 'person' => 'samuel', 'date' => '31 Dec', 'status' => 'returned', 'total' => '$120.00'],
  ['number' => 'HM-2050', 'person' => 'rania', 'date' => '30 Dec', 'status' => 'shipped', 'total' => '$66.00'],
  ['number' => 'HM-2049', 'person' => 'henry', 'date' => '29 Dec', 'status' => 'pack', 'total' => '$56.00'],
  ['number' => 'HM-2048', 'person' => 'grace', 'date' => '28 Dec', 'status' => 'shipped', 'total' => '$84.00'],
  ['number' => 'HM-2047', 'person' => 'ismail', 'date' => '28 Dec', 'status' => 'shipped', 'total' => '$150.00'],
  ['number' => 'HM-2046', 'person' => 'emma', 'date' => '27 Dec', 'status' => 'returned', 'total' => '$28.00'],
  ['number' => 'HM-2045', 'person' => 'marcus', 'date' => '27 Dec', 'status' => 'shipped', 'total' => '$240.00'],
  ['number' => 'HM-2044', 'person' => 'teresa', 'date' => '26 Dec', 'status' => 'pack', 'total' => '$32.00'],
  ['number' => 'HM-2043', 'person' => 'harpreet', 'date' => '24 Dec', 'status' => 'shipped', 'total' => '$168.00'],
  ['number' => 'HM-2042', 'person' => 'laila', 'date' => '23 Dec', 'status' => 'shipped', 'total' => '$74.00'],
  ['number' => 'HM-2041', 'person' => 'ryan', 'date' => '23 Dec', 'status' => 'returned', 'total' => '$18.00'],
  ['number' => 'HM-2040', 'person' => 'thandi', 'date' => '22 Dec', 'status' => 'shipped', 'total' => '$102.00'],
];
$statuses = [
  'pack'     => ['label' => 'To pack', 'variant' => 'warning'],
  'shipped'  => ['label' => 'Shipped', 'variant' => 'success'],
  'returned' => ['label' => 'Returned', 'variant' => 'neutral'],
];

// The page numbers work: they reload the wall and come back to this card.
$page_size   = 5;
$order_count = count($orders);
$page_count  = (int) ceil($order_count / $page_size);
$order_page  = max(1, min((int) ($_GET['orders_page'] ?? 1), $page_count));
$first_order = ($order_page - 1) * $page_size;

// The edges of the card belong to the tab list and the table, so both run from side to side.
$orders_table = function (string $label, array $orders) use ($statuses): string {
  $rows = [];

  foreach ($orders as $order) {
    $person   = sample_person($order['person']);
    $customer = '<span class="flex items-center gap-related">'
      . component_html('avatar', $person + ['size' => 'sm', 'decorative' => true])
      . e($person['name']) . '</span>';
    $badge    = component_html('badge', $statuses[$order['status']] + ['dot' => true]);
    $rows[]   = [
      ['label' => $order['number'], 'href' => '#orders-pattern'],
      ['html' => $customer],
      $order['date'],
      ['html' => $badge],
      $order['total'],
    ];
  }

  return component_html('table', [
    'label'     => $label,
    'variant'   => 'flush',
    'row_align' => 'center',
    'columns'   => [
      ['label' => 'Order'],
      ['label' => 'Customer'],
      ['label' => 'Date'],
      ['label' => 'Status'],
      ['label' => 'Total', 'align' => 'end'],
    ],
    'rows'      => $rows,
    // The line under the tabs is the top line of the table too.
    'class'     => '[&_.table-head]:border-t-0',
  ]);
};
?>
<?php ob_start(); ?>
<div class="px-(--card-spacing)">
  <?= $orders_table('All orders', array_slice($orders, $first_order, $page_size)); ?>
  <div class="-mx-(--card-spacing) flex gap-item border-t border-border px-(--card-spacing) pt-(--card-spacing) max-sm:flex-col sm:items-center">
    <p class="shrink-0 text-hint text-muted tabular-nums">
      <?= e($first_order + 1); ?> to <?= e(min($first_order + $page_size, $order_count)); ?> of <?= e($order_count); ?> orders
    </p>
    <?php component('pagination', [
      'page'       => $order_page,
      'page_count' => $page_count,
      'href'       => '#orders-pattern',
      'param'      => 'orders_page',
      'label'      => 'Pages of orders',
      'align'      => 'end',
      'class'      => 'max-sm:[&_.pagination-list]:justify-start',
    ]); ?>
  </div>
</div>
<?php $tabs = [['label' => 'All', 'content' => ob_get_clean()]]; ?>
<?php foreach ($statuses as $key => $status): ?>
  <?php
  $matches = array_filter($orders, fn ($order) => $order['status'] === $key);
  $tabs[]  = [
    'label'   => $status['label'],
    'content' => '<div class="-mb-(--card-spacing) px-(--card-spacing)">'
      . $orders_table($status['label'], $matches) . '</div>',
  ];
  ?>
<?php endforeach; ?>
<?php ob_start(); ?>
<div class="grid grid-cols-1 gap-item">
  <?php component('breadcrumb', [
    'label' => 'Breadcrumb of orders',
    'items' => [
      ['label' => 'Shop', 'href' => '#orders-pattern'],
      ['label' => 'Sales', 'href' => '#orders-pattern'],
      ['label' => 'Orders'],
    ],
  ]); ?>
  <div class="flex flex-wrap items-center justify-between gap-item">
    <h2 class="text-card-title text-strong">Orders</h2>
    <?php component('button-group', [
      'label' => 'Actions for orders',
      'items' => [
        ['label' => 'Export', 'icon' => 'download'],
        ['label' => 'New Order', 'icon' => 'plus'],
        [
          'component' => 'menu',
          'id'        => 'pattern-orders-menu',
          'align'     => 'end',
          'trigger'   => ['label' => 'More actions for orders', 'icon' => 'chevron-down', 'icon_only' => true],
          'items'     => [
            ['label' => 'Print Packing Slips', 'icon' => 'clipboard-list'],
            ['label' => 'Import Orders', 'icon' => 'upload'],
            ['label' => 'Order Settings', 'icon' => 'settings'],
          ],
        ],
      ],
    ]); ?>
  </div>
  <div class="-mx-(--card-spacing) [&_.tabs-list]:px-(--card-spacing)">
    <?php component('tabs', ['id' => 'pattern-orders', 'label' => 'Orders by status', 'tabs' => $tabs]); ?>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
