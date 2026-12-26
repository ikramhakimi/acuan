<?php

$sample_items = [
  ['label' => 'Home', 'href' => '#usage'],
  ['label' => 'Guides', 'href' => '#usage'],
  ['label' => 'Plan a meeting'],
];

return [
  'title'         => 'Breadcrumb',
  'description'   => 'Shows where a page sits in the site, with links to the pages above it.',
  'demo'          => [
    'items' => [['items' => $sample_items]],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('breadcrumb', [
  'items' => [
    ['label' => 'Home', 'href' => url()],
    ['label' => 'Guides', 'href' => url('guides')],
    ['label' => $page_title],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it on pages two or more levels below the home page.',
      'Put it above the page title. The last item is the page itself, so it never links.',
      'It follows the structure of the site, not the pages someone has visited.',
      'Keep it to four levels. The current page is cut off first when space runs out.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['breadcrumb', 'Native <nav> with an ordered list.'],
    'parts' => [
      ['item', 'One level: a link, or text when the level has no page.'],
      ['separator', 'Chevron between two levels.'],
      ['current', 'The page itself, as text.'],
    ],
  ],
  'accessibility' => [
    'It is a navigation landmark named Breadcrumb, apart from the main menu.',
    'The last item has aria-current, so screen readers announce it as the current page.',
    'The chevrons are hidden from screen readers.',
    'On touch screens each link has a hit area 44px high.',
  ],
  'examples'      => [
    [
      'title'       => 'Links',
      'description' => 'Every level above the page links to its own page.',
      'items'       => [['items' => $sample_items]],
    ],
    [
      'title'       => 'Level without a page',
      'description' => 'Leave out href, and the level shows as text.',
      'items'       => [
        [
          'items' => [
            ['label' => 'Home', 'href' => '#usage'],
            ['label' => 'Archive'],
            ['label' => 'Notes from March'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Long title',
      'description' => 'The current page is cut off, so the links above it stay whole.',
      'items'       => [
        [
          'class' => 'max-w-xs',
          'items' => [
            ['label' => 'Home', 'href' => '#usage'],
            ['label' => 'Guides', 'href' => '#usage'],
            ['label' => 'How to plan a meeting that ends on time'],
          ],
        ],
      ],
    ],
  ],
  'related'       => ['link', 'nav-menu'],
  'props'         => [
    ['items', 'array', '[]', 'Levels from the top down: label and href. The last one is the current page.'],
    ['label', 'string', "'Breadcrumb'", 'Name of the navigation for screen readers.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
