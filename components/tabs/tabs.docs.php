<?php

return [
  'title'         => 'Tabs',
  'description'   => 'Switches between views of the same content. Use links to go to another page.',
  'demo'          => [
    'items' => [
      [
        'id'    => 'demo-visit-tabs',
        'label' => 'Visits',
        'tabs'  => [
          ['label' => 'Upcoming', 'content' => '<p class="py-item">Sample upcoming visits.</p>'],
          ['label' => 'Past', 'content' => '<p class="py-item">Sample past visits.</p>'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('tabs', [
  'id'    => 'visit-tabs',
  'label' => 'Visit',
  'tabs'  => [
    ['label' => 'Details', 'content' => component_html('card', ['title' => 'Details', 'class' => 'mt-item'])],
    ['label' => 'Notes', 'content' => '<p class="py-item">' . e($notes) . '</p>'],
  ],
]); ?>
CODE,
    'notes' => [
      'Keep labels to one or two words, and the number of tabs small enough for a phone.',
      'Do not hide something people must read or fill in. Only one panel shows.',
      'The first tab is selected when the page loads.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['tabs', 'Wrapper. Framed adds a border.'],
    'parts' => [
      ['list', 'Row of tabs.'],
      ['tab', 'Button that shows its panel. A line marks the selected one.'],
      ['panel', 'One per tab, as raw HTML.'],
    ],
  ],
  'accessibility' => [
    'Tab reaches the selected tab, then moves into its panel.',
    'Left and Right move between tabs and select them. Home and End go to the first and last.',
    'A panel with only text can be focused, so keyboard users do not skip it.',
    'Without JavaScript only the first panel shows.',
  ],
  'examples'      => [
    [
      'title'       => 'Plain',
      'description' => 'Arrow keys, Home and End move between tabs.',
      'items'       => [
        [
          'id'    => 'plain-tabs',
          'label' => 'Visit',
          'tabs'  => [
            ['label' => 'Details', 'content' => '<p class="py-item">Sample details.</p>'],
            ['label' => 'Notes', 'content' => '<p class="py-item">Sample notes.</p>'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Framed',
      'description' => 'Adds a border around the tabs and the panel. The content sets its own padding.',
      'items'       => [
        [
          'id'      => 'framed-tabs',
          'label'   => 'Schedule',
          'variant' => 'framed',
          'tabs'    => [
            ['label' => 'Day', 'content' => '<p class="p-container">Sample day.</p>'],
            ['label' => 'Week', 'content' => '<p class="p-container">Sample week.</p>'],
            ['label' => 'Month', 'content' => '<p class="p-container">Sample month.</p>'],
          ],
        ],
      ],
    ],
  ],
  'related'       => ['card', 'menu', 'link'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['label', 'string', "''", 'Name of the tab list for screen readers. Required.'],
    ['tabs', 'array', '[]', 'List of tabs: label and content. Content is raw HTML, so escape dynamic values with e() first.'],
    ['variant', 'string', "'plain'", 'plain or framed.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
  ],
];
