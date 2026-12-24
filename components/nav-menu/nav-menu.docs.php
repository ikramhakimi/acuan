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

return [
  'title'         => 'Nav menu',
  'description'   => 'Row of navigation links, with dropdowns of links. For a list of actions, use Menu.',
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
      'An item has either href or items. Dropdowns are one level deep.',
      'Give each nav menu its own id.',
      'The row does not collapse. On small screens, put the links in a drawer.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['nav-menu', '<nav> with a list.'],
    'parts' => [
      ['item', 'A link, or a trigger for a dropdown.'],
      ['trigger', 'Button with a chevron.'],
      ['panel', 'Native popover with a list of links.'],
    ],
  ],
  'accessibility' => [
    'Links and triggers are reached with Tab. Enter and Space open a dropdown.',
    'Escape or a click outside closes it.',
    'The dropdown is a plain list of links, not a menu, so arrow keys do not move between them.',
    'current adds aria-current="page" to a link.',
  ],
  'related'       => ['menu', 'link', 'drawer'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required when an item has items.'],
    ['label', 'string', "'Main'", 'Name of the navigation for screen readers.'],
    ['items', 'array', '[]', 'List of items: label, plus href and optional current, or items (a list of links).'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
