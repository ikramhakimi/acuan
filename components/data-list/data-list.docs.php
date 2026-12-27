<?php

// Placeholder content for the examples.
$profile = [
  ['label' => 'Name', 'value' => 'Alex Tan'],
  ['label' => 'Role', 'value' => 'Sample role'],
  ['label' => 'Email', 'value' => 'alex@example.com'],
];

$metrics = [
  ['New users', '120', 'People who signed up this month.'],
  ['Active users', '45', 'People who signed in during the last 7 days.'],
  ['Sessions', '380', 'Visits this month. One person can have several.'],
];

$metric_items = [];
foreach ($metrics as $index => [$metric_label, $metric_value, $metric_note]) {
  $metric_items[] = [
    'label'        => $metric_label,
    'value'        => $metric_value,
    'label_action' => component_html('tooltip', [
      'id'      => 'metric-' . $index . '-tooltip',
      'open_on' => 'click',
      'content' => e($metric_note),
      'trigger' => [
        'label'     => 'About ' . strtolower($metric_label),
        'icon'      => 'info',
        'icon_only' => true,
        'variant'   => 'ghost',
        'size'      => 'sm',
      ],
    ]),
  ];
}

return [
  'title'         => 'Data list',
  'description'   => 'Shows the details of one record as labels and values. To compare several records, use Table.',
  'demo'          => [
    'items' => [
      ['class' => 'max-w-narrow', 'items' => $profile],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('data-list', [
  'items' => [
    ['label' => 'Name', 'value' => $person['name']],
    ['label' => 'Email', 'value' => $person['email']],
  ],
]); ?>
CODE,
    'notes' => [
      'Use one list for one record, such as a profile or an order.',
      'Keep labels to one to three words, without a colon.',
      'Do not leave a value empty. Say what is missing, such as “Not set”.',
      'value is text and is escaped. content and label_action are raw HTML, so escape dynamic values with e().',
    ],
  ],
  'anatomy'       => [
    'root'  => ['data-list', '<dl> that sets the columns and the space between items.'],
    'parts' => [
      ['item', '<div> around one label and its value.'],
      ['label', '<dt>. As wide as the longest label, up to 40% of the list. With split columns, always 2 of 5 columns.'],
      ['label_action', 'Optional small button after the label.'],
      ['value', '<dd>. Text, or HTML such as a badge. Long values wrap.'],
    ],
  ],
  'accessibility' => [
    'It is a real description list, so screen readers can link each value to its label.',
    'Put a heading above the list to say which record it describes.',
    'The list takes no focus. Only links and buttons inside it do.',
    'An icon button after a label needs its own name, such as “About sessions”.',
    'The text of a badge or status must make sense without its color.',
  ],
  'examples'      => [
    [
      'title'       => 'Horizontal',
      'description' => 'The default, for short values. The values line up, whatever the length of the labels.',
      'items'       => [
        [
          'class' => 'max-w-narrow',
          'items' => [
            ['label' => 'Order', 'value' => 'Sample 001'],
            ['label' => 'Delivery method', 'value' => 'Pick up'],
            ['label' => 'Note', 'value' => 'Sample note with enough text to reach a second line and show how it lines up.'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Split columns',
      'description' => 'Labels take 2 of 5 columns and values take 3. For wide lists, and for lists near each other whose values should line up.',
      'items'       => [
        ['columns' => 'split', 'divided' => true, 'items' => $profile],
      ],
    ],
    [
      'title'       => 'Vertical',
      'description' => 'The label sits above the value. For narrow columns and long values.',
      'items'       => [
        ['orientation' => 'vertical', 'class' => 'max-w-xs', 'items' => $profile],
      ],
    ],
    [
      'title'       => 'Divided',
      'description' => 'Lines between the items, for longer lists. The first and last item have no outer space.',
      'items'       => [
        ['divided' => true, 'class' => 'max-w-narrow', 'items' => $profile],
      ],
    ],
    [
      'title'       => 'With a badge',
      'description' => 'Use content instead of value to show another component.',
      'items'       => [
        [
          'class' => 'max-w-narrow',
          'items' => [
            ['label' => 'Status', 'content' => component_html('status', ['label' => 'Online', 'variant' => 'success'])],
            ['label' => 'Plan', 'content' => component_html('badge', ['label' => 'Sample plan', 'variant' => 'info'])],
            ['label' => 'Region', 'value' => 'Sample region'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('data-list', [
  'class' => 'max-w-narrow',
  'items' => [
    ['label' => 'Status', 'content' => component_html('status', ['label' => 'Online', 'variant' => 'success'])],
    ['label' => 'Plan', 'content' => component_html('badge', ['label' => 'Sample plan', 'variant' => 'info'])],
    ['label' => 'Region', 'value' => 'Sample region'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'With an info button',
      'description' => 'A tooltip explains the label. Set open_on to click, so it also works on touch screens. '
        . 'Use divided, so the buttons are far enough apart to tap.',
      'items'       => [
        ['divided' => true, 'class' => 'max-w-narrow', 'items' => $metric_items],
      ],
      'code'        => <<<'CODE'
<?php component('data-list', [
  'divided' => true,
  'class'   => 'max-w-narrow',
  'items'   => [
    [
      'label'        => 'Sessions',
      'value'        => '380',
      'label_action' => component_html('tooltip', [
        'id'      => 'sessions-tooltip',
        'open_on' => 'click',
        'content' => 'Visits this month. One person can have several.',
        'trigger' => [
          'label'     => 'About sessions',
          'icon'      => 'info',
          'icon_only' => true,
          'variant'   => 'ghost',
          'size'      => 'sm',
        ],
      ]),
    ],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'In a card',
      'description' => 'The card title names the record.',
      'component'   => 'card',
      'items'       => [
        [
          'title'   => 'Sample profile',
          'class'   => 'max-w-narrow',
          'content' => component_html('data-list', ['divided' => true, 'items' => $profile]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'   => 'Sample profile',
  'class'   => 'max-w-narrow',
  'content' => component_html('data-list', [
    'divided' => true,
    'items'   => [
      ['label' => 'Name', 'value' => 'Alex Tan'],
      ['label' => 'Role', 'value' => 'Sample role'],
      ['label' => 'Email', 'value' => 'alex@example.com'],
    ],
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['table', 'card', 'badge', 'status', 'tooltip'],
  'props'         => [
    ['items', 'array', '[]', 'List of items: label and value, plus optional content (HTML instead of value) and label_action (HTML).'],
    ['orientation', 'string', "'horizontal'", 'horizontal puts the label beside the value, vertical puts it above.'],
    ['columns', 'string', "'fit'", 'fit makes the label column as wide as the longest label, split sets a 2:3 split. Horizontal only.'],
    ['divided', 'bool', 'false', 'Draws a line between the items.'],
    ['class', 'string', "''", 'Extra layout classes, such as a maximum width.'],
  ],
];
