<?php

/**
 * The samples on this page work. A link reloads the page with ?example=<name>&page=<number>,
 * so only the sample that was used moves, and the others keep their starting page.
 */
$sample = function (string $name, string $anchor, int $page, int $page_count, array $extra = []): array {
  $is_used = ($_GET['example'] ?? '') === $name;

  return [
    'page'       => $is_used ? (int) ($_GET['page'] ?? 1) : $page,
    'page_count' => $page_count,
    'href'       => '#' . $anchor,
    'query'      => ['example' => $name],
  ] + $extra;
};

// Code for a sample, with the address a real page would use.
$sample_code = fn (array ...$calls): string => implode("\n\n", array_map(
  fn ($props) => component_snippet('pagination', $props + ['href' => '/orders']),
  $calls
));

// Sample content, all fictional: [order, customer, status, total].
$orders = [
  ['1052', 'Alex Tan', 'Paid', '$48.00'],
  ['1051', 'Sam Rivera', 'Paid', '$126.50'],
  ['1050', 'Jordan Lee', 'Refunded', '$32.00'],
  ['1049', 'Morgan Diaz', 'Paid', '$74.20'],
  ['1048', 'Casey Wong', 'Paid', '$18.90'],
  ['1047', 'Riley Shah', 'Paid', '$210.00'],
  ['1046', 'Jamie Cole', 'Paid', '$64.00'],
  ['1045', 'Taylor Kim', 'Refunded', '$95.40'],
  ['1044', 'Robin Patel', 'Paid', '$27.50'],
  ['1043', 'Drew Santos', 'Paid', '$150.00'],
  ['1042', 'Avery Lim', 'Paid', '$41.80'],
  ['1041', 'Quinn Baker', 'Paid', '$88.00'],
  ['1040', 'Reese Nair', 'Refunded', '$19.00'],
  ['1039', 'Hayden Cruz', 'Paid', '$72.60'],
];

$orders_table = function () use ($orders, $sample): string {
  $anchor   = 'example-with-a-table';
  $per_page = 4;
  $is_used  = ($_GET['example'] ?? '') === 'orders';
  $status   = $is_used && in_array($_GET['status'] ?? '', ['Paid', 'Refunded'], true) ? $_GET['status'] : '';
  $matches  = array_values(array_filter($orders, fn ($order) => $status === '' || $order[2] === $status));

  $pagination = $sample('orders', $anchor, 1, (int) ceil(count($matches) / $per_page), [
    'label' => 'Orders pages',
    'align' => 'end',
    'class' => 'sm:flex-1',
  ]);

  $pagination['page']  = max(1, min($pagination['page'], $pagination['page_count']));
  $pagination['query'] += array_filter(['status' => $status]);

  $first = ($pagination['page'] - 1) * $per_page;
  $rows  = array_slice($matches, $first, $per_page);

  ob_start();
  ?>
  <div class="grid gap-item">
    <div class="flex flex-wrap gap-related pointer-coarse:gap-item" role="group" aria-label="Filter orders by status">
      <?php foreach (['' => 'All', 'Paid' => 'Paid', 'Refunded' => 'Refunded'] as $value => $label): ?>
        <?php component('button', [
          'label'      => $label,
          'href'       => '?' . http_build_query(array_filter(['example' => 'orders', 'status' => $value])) . '#' . $anchor,
          'variant'    => $value === $status ? 'dark' : 'secondary',
          'size'       => 'sm',
          'attributes' => ['aria-current' => $value === $status ? 'true' : ''],
        ]); ?>
      <?php endforeach; ?>
    </div>
    <?php component('table', [
      'label'   => 'Orders',
      'columns' => [
        ['label' => 'Order'],
        ['label' => 'Customer'],
        ['label' => 'Status'],
        ['label' => 'Total', 'align' => 'end'],
      ],
      'rows'    => $rows,
    ]); ?>
    <div class="flex flex-col items-end gap-item sm:flex-row sm:items-center">
      <p class="text-hint text-muted tabular-nums">
        <?= e($first + 1); ?>–<?= e($first + count($rows)); ?> of <?= e(count($matches)); ?> orders
      </p>
      <?php component('pagination', $pagination); ?>
    </div>
  </div>
  <?php
  return (string) ob_get_clean();
};

return [
  'title'         => 'Pagination',
  'description'   => 'Links to the pages of a long table, search results or a product listing.',
  'demo'          => [
    'items' => [$sample('demo', 'demo-panel-0', 4, 12)],
    'code'  => $sample_code(['page' => 4, 'page_count' => 12]),
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php
$per_page   = 20;
$page_count = max(1, (int) ceil($order_count / $per_page));
$page       = max(1, min((int) ($_GET['page'] ?? 1), $page_count));

component('pagination', [
  'page'       => $page,
  'page_count' => $page_count,
  'href'       => url('orders'),
  'query'      => $_GET,
]);
?>
CODE,
    'notes' => [
      'Pass $_GET as query, and filters, search words and sorting stay in every link.',
      'A new filter or search starts at page 1, so leave the page number out of those links.',
      'Page 1 has no page number in its address, so the first page is not published at two addresses.',
      'With one page nothing is shown. Keep the number of results visible, so people know the list is complete.',
      'Put it below the list. For steps in a task, or one article after another, use buttons or links.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['pagination', 'Native <nav> with a list of links.'],
    'parts' => [
      ['previous', 'One page back. Unavailable on the first page.'],
      ['link', 'A page number.'],
      ['current', 'The page people are on, as text with a dark border.'],
      ['gap', 'Three dots for the pages that are hidden.'],
      ['next', 'One page on. Unavailable on the last page.'],
    ],
  ],
  'accessibility' => [
    'It is a navigation landmark. With two on a page, give each its own label, such as “Orders pages”.',
    'The current page has aria-current, so screen readers announce it. It is not a link.',
    'Numbers are read as “Page 4”, and the arrows as “Previous page” and “Next page”, also when only the icon shows.',
    'Unavailable previous and next links keep their place. They are announced as unavailable, and Tab skips them.',
    'Gaps are hidden from screen readers.',
    'On touch screens every link has a hit area of at least 44 × 44px.',
  ],
  'examples'      => [
    [
      'title'       => 'Many pages',
      'description' => 'The first and last page always show, with the pages around the current one. A gap hides the rest.',
      'items'       => [$sample('many', 'example-many-pages', 12, 24, ['label' => 'Many pages example'])],
      'code'        => $sample_code(['page' => 12, 'page_count' => 24]),
    ],
    [
      'title'       => 'First and last page',
      'description' => 'Previous or next becomes unavailable, but stays in place so the other links do not move.',
      'items'       => [
        $sample('first', 'example-first-and-last-page', 1, 24, ['label' => 'First page example']),
        $sample('last', 'example-first-and-last-page', 24, 24, ['label' => 'Last page example']),
      ],
      'code'        => $sample_code(['page' => 1, 'page_count' => 24], ['page' => 24, 'page_count' => 24]),
    ],
    [
      'title'       => 'Few pages',
      'description' => 'Up to seven pages show without a gap, or up to five in a narrow space.',
      'items'       => [$sample('few', 'example-few-pages', 2, 3, ['label' => 'Few pages example'])],
      'code'        => $sample_code(['page' => 2, 'page_count' => 3]),
    ],
    [
      'title'       => 'Large page numbers',
      'description' => 'Links grow with their number.',
      'items'       => [
        $sample('large', 'example-large-page-numbers', 6240, 12480, ['label' => 'Large numbers example']),
      ],
      'code'        => $sample_code(['page' => 6240, 'page_count' => 12480]),
    ],
    [
      'title'       => 'Narrow space',
      'description' => 'It follows the space it is in, not the screen. Below 576px it shows fewer numbers, and icons for previous and next.',
      'items'       => [
        $sample('narrow', 'example-narrow-space', 12, 24, ['label' => 'Narrow example', 'class' => 'max-w-xs']),
      ],
      'code'        => $sample_code(['page' => 12, 'page_count' => 24, 'class' => 'max-w-xs']),
    ],
    [
      'title'       => 'Alignment',
      'description' => 'Center it under a product grid. Use start or end to line it up with a table or text.',
      'items'       => [
        $sample('start', 'example-alignment', 2, 3, ['align' => 'start', 'label' => 'Start example']),
        $sample('end', 'example-alignment', 2, 3, ['align' => 'end', 'label' => 'End example']),
      ],
      'code'        => $sample_code(
        ['page' => 2, 'page_count' => 3, 'align' => 'start'],
        ['page' => 2, 'page_count' => 3, 'align' => 'end']
      ),
    ],
    [
      'title'       => 'With a table',
      'description' => 'Choose Paid, then change the page: the filter stays. Refunded fits on one page, so only the count is left.',
      'component'   => 'card',
      'items'       => [['title' => 'Orders', 'heading_level' => 4, 'content' => $orders_table()]],
      'code'        => <<<'CODE'
<?php
$first = ($page - 1) * $per_page;
$rows  = array_slice($orders, $first, $per_page);

component('table', [
  'label'   => 'Orders',
  'columns' => [
    ['label' => 'Order'],
    ['label' => 'Customer'],
    ['label' => 'Status'],
    ['label' => 'Total', 'align' => 'end'],
  ],
  'rows'    => $rows,
]);
?>
<div class="mt-item flex flex-col items-end gap-item sm:flex-row sm:items-center">
  <p class="text-hint text-muted tabular-nums">
    <?= e($first + 1); ?>–<?= e($first + count($rows)); ?> of <?= e(count($orders)); ?> orders
  </p>
  <?php component('pagination', [
    'page'       => $page,
    'page_count' => $page_count,
    'href'       => url('orders'),
    'query'      => $_GET,
    'label'      => 'Orders pages',
    'align'      => 'end',
    'class'      => 'sm:flex-1',
  ]); ?>
</div>
CODE,
    ],
  ],
  'related'       => ['table', 'button', 'breadcrumb'],
  'props'         => [
    ['page', 'int', '1', 'Current page. A number outside the range becomes the first or last page.'],
    ['page_count', 'int', '1', 'Number of pages. With 1 or less, nothing is rendered.'],
    ['href', 'string', "''", 'Address of the list, without the page number. It can end in a #fragment.'],
    ['query', 'array', '[]', 'Query parameters to keep, usually $_GET. The page number in it is replaced.'],
    ['param', 'string', "'page'", 'Name of the page parameter. Change it when one page has two lists.'],
    ['label', 'string', "'Pagination'", 'Name of the navigation for screen readers.'],
    ['align', 'string', "'center'", 'center, start or end.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
  ],
];
