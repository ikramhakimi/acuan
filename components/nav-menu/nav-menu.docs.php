<?php

$sample_items = [
  [
    'label' => 'Products',
    'items' => [
      ['label' => 'First product', 'href' => '#usage'],
      ['label' => 'Second product', 'href' => '#usage'],
    ],
  ],
  ['label' => 'Pricing', 'href' => '#usage'],
  ['label' => 'Contact', 'href' => '#usage'],
];

// Links with an icon and a description, for a dropdown.
$services = [
  ['label' => 'Home Setup', 'href' => '#example-rich-links', 'icon' => 'house', 'description' => 'We carry, build and place it'],
  ['label' => 'Repairs', 'href' => '#example-rich-links', 'icon' => 'refresh-cw', 'description' => 'Free for the first two years'],
  ['label' => 'Delivery', 'href' => '#example-rich-links', 'icon' => 'truck', 'description' => 'To your door in 2 to 4 days'],
];

$rooms_href = '#example-pictures';
$rooms      = [
  ['label' => 'Living Room', 'href' => $rooms_href, 'description' => 'Soft seats and low light', 'image' => asset('samples/homeware/furnished-room.webp')],
  ['label' => 'Home Office', 'href' => $rooms_href, 'description' => 'A desk for small spaces', 'image' => asset('samples/homeware/design-studio.webp')],
  ['label' => 'Kitchen', 'href' => $rooms_href, 'description' => 'Shelves within easy reach', 'image' => asset('samples/homeware/wall-shelves.webp')],
];

$shop_href    = '#example-columns';
$shop_columns = [
  [
    'title' => 'Lighting',
    'items' => [
      ['label' => 'Table lamps', 'href' => $shop_href, 'badge' => ['label' => 'New']],
      ['label' => 'Floor lamps', 'href' => $shop_href],
      ['label' => 'Shades', 'href' => $shop_href],
      ['label' => 'Bulbs', 'href' => $shop_href],
    ],
  ],
  [
    'title' => 'Tableware',
    'items' => [
      ['label' => 'Mugs', 'href' => $shop_href],
      ['label' => 'Bowls', 'href' => $shop_href],
      ['label' => 'Vases', 'href' => $shop_href],
      ['label' => 'Canisters', 'href' => $shop_href],
    ],
  ],
  [
    'title' => 'Furniture',
    'items' => [
      ['label' => 'Stools', 'href' => $shop_href],
      ['label' => 'Shelves', 'href' => $shop_href],
      ['label' => 'Desks', 'href' => $shop_href],
      ['label' => 'Beds', 'href' => $shop_href],
    ],
  ],
];

return [
  'title'         => 'Nav menu',
  'description'   => 'Row of navigation links, with dropdowns or wide panels of links. For a list of actions, use Menu.',
  'demo'          => [
    'items' => [
      ['id' => 'demo-nav-menu', 'label' => 'Sample', 'items' => $sample_items],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('nav-menu', [
  'id'    => 'site-nav',
  'label' => 'Main',
  'items' => [
    ['label' => 'Services', 'items' => [['label' => 'First service', 'href' => url('#services')]]],
    ['label' => 'Contact', 'href' => url('#contact')],
  ],
]); ?>
CODE,
    'notes' => [
      'An item has href, items or columns. Dropdowns and panels are one level deep.',
      'Use items for up to about seven links, and columns when the links need groups.',
      'Give every link in a list an icon, or none, so the labels line up.',
      'Give each nav menu its own id.',
      'The row does not collapse. On small screens, put the links in a drawer.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['nav-menu', '<nav> with a list.'],
    'parts' => [
      ['item', 'A link, or a trigger for a dropdown.'],
      ['trigger', 'Button with a chevron.'],
      ['panel', 'Native popover with a list of links, or one list per column.'],
      ['picture', 'Optional. The image of the active link, beside the list.'],
      ['column', 'Optional title and its links.'],
      ['featured', 'Optional card after the columns. The whole card is one link.'],
      ['footer', 'Optional row of links below the columns.'],
    ],
  ],
  'accessibility' => [
    'Links and triggers are reached with Tab. Enter and Space open a dropdown.',
    'Escape or a click outside closes it.',
    'The dropdown is a plain list of links, not a menu, so arrow keys do not move between them.',
    'current adds aria-current="page" to a link.',
  ],
  'examples'      => [
    [
      'title'       => 'Rich links',
      'description' => 'An icon and a short description help when the names alone do not explain the difference.',
      'items'       => [
        [
          'id'    => 'rich-nav-menu',
          'label' => 'Services',
          'items' => [
            ['label' => 'Services', 'items' => $services],
            ['label' => 'Showrooms', 'href' => '#example-rich-links'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Pictures',
      'description' => 'The picture follows the link under the pointer or with focus. Use it when people choose by looks. Give every link an image, in landscape.',
      'items'       => [
        [
          'id'    => 'pictures-nav-menu',
          'label' => 'Rooms',
          'items' => [
            ['label' => 'Rooms', 'items' => $rooms],
            ['label' => 'Showrooms', 'href' => $rooms_href],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Columns',
      'description' => 'A wide panel for a site with many pages. Add a featured card for one thing worth seeing, and a footer for links to everything.',
      'items'       => [
        [
          'id'    => 'columns-nav-menu',
          'label' => 'Shop',
          'items' => [
            [
              'label'    => 'Shop',
              'align'    => 'center',
              'columns'  => $shop_columns,
              'featured' => [
                'title'       => 'Light for slow evenings',
                'description' => 'See the new lamp in two sizes.',
                'href'        => $shop_href,
                'image'       => asset('samples/homeware/evening-lamp.webp'),
              ],
              'footer'   => [
                ['label' => 'All Products', 'href' => $shop_href, 'icon' => 'shapes'],
                ['label' => 'Gift Cards', 'href' => $shop_href, 'icon' => 'credit-card'],
                ['label' => 'Find a Showroom', 'href' => $shop_href, 'icon' => 'map-pin'],
              ],
            ],
            ['label' => 'Showrooms', 'href' => $shop_href],
            ['label' => 'About', 'href' => $shop_href],
          ],
        ],
      ],
    ],
  ],
  'related'       => ['menu', 'finder', 'link', 'drawer'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required when an item has items.'],
    ['label', 'string', "'Main'", 'Name of the navigation for screen readers.'],
    ['items', 'array', '[]', 'List of items: label, plus href and optional current, items (a list of links) or columns.'],
    ['items: link', 'array', '', 'label and href, plus optional icon, description, badge (badge props), current and image. Images show beside the list, one at a time. Not for links in columns.'],
    ['items: columns', 'array', '', 'One to four lists, each with items and an optional title. Opens a wide panel.'],
    ['items: featured', 'array', '', 'title and href, plus optional description and image. A card after the columns.'],
    ['items: footer', 'array', '', 'List of links below the columns: label, href and optional icon.'],
    ['items: align', 'string', "'start'", 'start, center or end. The edge of the trigger the panel lines up with.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
