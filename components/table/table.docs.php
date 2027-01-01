<?php

return [
  'title'         => 'Table',
  'description'   => 'Shows records or reference data that people compare across columns.',
  'demo'          => [
    'items' => [
      [
        'label'   => 'Sample visits',
        'columns' => [
          ['label' => 'Visit'],
          ['label' => 'Room'],
          ['label' => 'Time', 'align' => 'end'],
        ],
        'rows'    => [
          ['First visit', 'Room 1', '09:00'],
          ['Follow-up visit', 'Room 2', '10:30'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('table', [
  'label'   => 'Rooms',
  'columns' => [
    ['label' => 'Room'],
    ['label' => 'Beds', 'align' => 'end'],
  ],
  'rows'    => array_map(fn ($room) => [$room['name'], $room['beds']], $rooms),
]); ?>
CODE,
    'notes' => [
      'Put what identifies the row in the first column.',
      'Put a title above the table. label is only for screen readers.',
      'A cell is text, or a link with label and href. For a badge, an avatar or a menu, use html.',
      'In a card, use the flush variant. A frame in a card is a box in a box.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['table', 'Bordered frame that scrolls sideways.'],
    'parts' => [
      ['heading', 'One per column. Small and grey.'],
      ['group', 'Optional heading row above the rows that belong together.'],
      ['row', 'First cell names the row. The rest are its values.'],
    ],
  ],
  'accessibility' => [
    'Each value is read with its column heading and row heading.',
    'A group title is the heading of every row in its group.',
    'The frame can be focused, so arrow keys scroll a wide table.',
    'label names the frame for screen readers.',
  ],
  'examples'      => [
    [
      'title'       => 'Records',
      'description' => 'The first column names each row. Align numbers to the end, so digits line up.',
      'items'       => [
        [
          'label'   => 'Sample stock',
          'columns' => [
            ['label' => 'Item'],
            ['label' => 'Location'],
            ['label' => 'Quantity', 'align' => 'end'],
          ],
          'rows'    => [
            ['Sample item A', 'Room 1', '120'],
            ['Sample item B', 'Room 2', '45'],
            ['Sample item C', 'Room 2', '8'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Links',
      'description' => 'Give a cell a label and an href to open the record. Link the first column, which names the row.',
      'items'       => [
        [
          'label'   => 'Sample rooms',
          'columns' => [
            ['label' => 'Room'],
            ['label' => 'Beds', 'align' => 'end'],
          ],
          'rows'    => [
            [['label' => 'Room 1', 'href' => '#props-title'], '2'],
            [['label' => 'Room 2', 'href' => '#props-title'], '4'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Groups',
      'description' => 'Use groups instead of rows when records belong under a few headings. The columns stay aligned.',
      'items'       => [
        [
          'label'   => 'Sample stock by location',
          'columns' => [
            ['label' => 'Item'],
            ['label' => 'Quantity', 'align' => 'end'],
          ],
          'groups'  => [
            'Room 1' => [['Sample item A', '120'], ['Sample item B', '45']],
            'Room 2' => [['Sample item C', '8']],
          ],
        ],
      ],
    ],
    [
      'title'       => 'In a card, with components',
      'description' => 'The flush variant has no frame and lines up with the card. A cell with html can hold any component.',
      'items'       => [
        [
          'title'   => 'Sample orders',
          'class'   => 'max-w-medium',
          'content' => component_html('table', [
            'label'     => 'Sample orders',
            'variant'   => 'flush',
            'row_align' => 'center',
            'columns'   => [
              ['label' => 'Order'],
              ['label' => 'Status'],
              ['label' => 'Total', 'align' => 'end'],
            ],
            'rows'      => [
              ['Order 1', ['html' => component_html('badge', ['label' => 'Paid', 'variant' => 'success'])], '$120.00'],
              ['Order 2', ['html' => component_html('badge', ['label' => 'Waiting', 'variant' => 'warning'])], '$38.00'],
            ],
          ]),
        ],
      ],
      'component'   => 'card',
      'code'        => <<<'CODE'
<?php component('card', [
  'title'   => 'Orders',
  'content' => component_html('table', [
    'label'     => 'Orders',
    'variant'   => 'flush',
    'row_align' => 'center',
    'columns'   => [
      ['label' => 'Order'],
      ['label' => 'Status'],
    ],
    'rows'      => [
      ['Order 1', ['html' => component_html('badge', ['label' => 'Paid', 'variant' => 'success'])]],
    ],
  ]),
]); ?>
CODE,
    ],
    [
      'title'       => 'Code and long text',
      'description' => 'Use mono for code. Use wide for sentences, so they wrap. A table that does not fit scrolls sideways.',
      'items'       => [
        [
          'label'   => 'Sample settings',
          'columns' => [
            ['label' => 'Name', 'mono' => true],
            ['label' => 'Default', 'mono' => true],
            ['label' => 'Description', 'wide' => true],
          ],
          'rows'    => [
            ['label', "''", 'Text shown to the user. Required.'],
            ['size', "'md'", 'sm, md or lg.'],
          ],
        ],
      ],
    ],
  ],
  'related'       => ['pagination', 'data-list', 'card', 'code-block'],
  'props'         => [
    ['label', 'string', "''", 'Name of the table for screen readers. Required.'],
    ['columns', 'array', '[]', 'List of columns: label, plus optional align (start or end), mono, wide and label_hidden.'],
    ['rows', 'array', '[]', 'List of rows. Each row is a list of cells in column order: text, label and href for a link, or html for raw HTML. Escape dynamic values in html with e() first.'],
    ['groups', 'array', '[]', 'Rows under headings, used instead of rows: group title => list of rows.'],
    ['variant', 'string', "'framed'", 'framed, or flush for a table that runs to both edges of a card.'],
    ['row_align', 'string', "'start'", 'start or center. Use center when a cell is taller than its text, such as an avatar.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin.'],
  ],
];
