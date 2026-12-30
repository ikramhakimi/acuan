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
      'Cells are text. Buttons, links and badges are not supported yet.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['table', 'Bordered frame that scrolls sideways.'],
    'parts' => [
      ['heading', 'One per column. Small and grey.'],
      ['row', 'First cell names the row. The rest are its values.'],
    ],
  ],
  'accessibility' => [
    'Each value is read with its column heading and row heading.',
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
    ['columns', 'array', '[]', 'List of columns: label, plus optional align (start or end), mono and wide.'],
    ['rows', 'array', '[]', 'List of rows. Each row is a list of text cells in column order.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin.'],
  ],
];
