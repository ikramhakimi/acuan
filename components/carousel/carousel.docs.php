<?php

$sample_item = fn (int $number): string => component_html('card', [
  'title'       => 'Guide ' . $number,
  'description' => 'A short description of the guide.',
  'media'       => component_html('image', [
    'src'     => url($number % 2 === 0 ? 'samples/homeware/desk-flat-lay.webp' : 'samples/homeware/wall-shelves.webp'),
    'ratio'   => 'photo',
    'variant' => 'flush',
  ]),
]);

$sample_code = <<<'CODE'
<?php component('carousel', [
  'title' => 'More guides',
  'items' => array_map(fn ($guide) => component_html('card', $guide), $guides),
]); ?>
CODE;

return [
  'title'         => 'Carousel',
  'description'   => 'Row of similar items that scrolls sideways when they do not all fit.',
  'demo'          => [
    'items' => [
      ['title' => 'More guides', 'columns' => 3, 'items' => array_map($sample_item, range(1, 6))],
    ],
    'code'  => $sample_code,
  ],
  'usage'         => [
    'code'  => $sample_code,
    'notes' => [
      'Use it for extra items that people can miss, such as related pages. Show anything important in a grid.',
      'Keep the items alike, with the same parts in the same order.',
      'It never moves by itself.',
      'For pictures of one subject, use gallery.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['carousel', 'Wrapper.'],
    'parts' => [
      ['header', 'Title with the previous and next buttons.'],
      ['list', 'Native <ul> that scrolls sideways and stops at an item.'],
      ['item', 'One <li> per item, with your own content.'],
    ],
  ],
  'accessibility' => [
    'The list is named after the title, and screen readers announce how many items it has.',
    'The arrow keys scroll the list when it has focus. Tab moves through the links inside it.',
    'A button turns off at the end of the list, and the focus moves to the other one.',
    'Without JavaScript the buttons are hidden, and the list still scrolls.',
    'It moves at once when the device asks for reduced motion.',
  ],
  'examples'      => [
    [
      'title'       => 'Columns',
      'description' => 'Set columns to 2, 3 or 4 for wide screens. Smaller screens show fewer, with part of the next one.',
      'items'       => [
        ['title' => 'Two columns', 'heading_level' => 3, 'columns' => 2, 'items' => array_map($sample_item, range(1, 4))],
      ],
      'code'        => <<<'CODE'
<?php component('carousel', [
  'title'         => 'Two columns',
  'heading_level' => 3,
  'columns'       => 2,
  'items'         => $items,
]); ?>
CODE,
    ],
    [
      'title'       => 'Everything fits',
      'description' => 'The buttons show only when there is more to see.',
      'items'       => [
        ['title' => 'Two guides', 'heading_level' => 3, 'columns' => 4, 'items' => array_map($sample_item, [1, 2])],
      ],
      'code'        => <<<'CODE'
<?php component('carousel', ['title' => 'Two guides', 'heading_level' => 3, 'items' => $items]); ?>
CODE,
    ],
  ],
  'related'       => ['gallery', 'card'],
  'props'         => [
    ['title', 'string', "''", 'Heading above the items. Also names the list and the buttons. Required.'],
    ['heading_level', 'int', '2', '2 or 3.'],
    ['items', 'array', '[]', 'List of raw HTML, one per item.'],
    ['columns', 'int', '4', 'Items in view on wide screens: 2, 3 or 4.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
