<?php

$sales = [
  'label'        => 'Sales',
  'value'        => '$48,290',
  'change'       => '+12.4%',
  'change_label' => 'compared with last month',
  'variant'      => 'success',
];

return [
  'title'         => 'Stat',
  'description'   => 'One important number with its name and how it changed.',
  'demo'          => [
    'items' => [$sales + ['trend' => [18, 21, 20, 24, 23, 27, 31], 'class' => 'max-w-narrow']],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('stat', [
  'label'        => 'Sales',
  'value'        => '$48,290',
  'change'       => '+12.4%',
  'change_label' => 'compared with last month',
  'variant'      => 'success',
]); ?>
CODE,
    'notes' => [
      'Use it for the two to four numbers people check first. For more, use Table or Data list.',
      'Start the change with + or −, so it does not depend on color.',
      'Choose the variant by what the change means: fewer returns is a success, although the number went down.',
      'It has no surface. Put it in a card, or above a chart.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['stat', 'Row with the text, and the trend or icon at the end.'],
    'parts' => [
      ['label', 'Name of the number.'],
      ['value', 'The number, already formatted.'],
      ['change', 'Badge with the difference.'],
      ['hint', 'Optional text, such as the period.'],
      ['trend', 'Optional sparkline. Replaces the icon.'],
    ],
  ],
  'accessibility' => [
    'The label and the value are a description list, so they are read together.',
    'change_label tells screen readers what the change is compared with. Leave it out when the hint says it.',
    'The sparkline and the icon are hidden from screen readers.',
  ],
  'examples'      => [
    [
      'title' => 'Change',
      'items' => [
        $sales + ['class' => 'max-w-48'],
        ['label' => 'Returns', 'value' => '1.8%', 'change' => '−0.4%', 'variant' => 'success', 'hint' => 'Since last month', 'class' => 'max-w-48'],
        ['label' => 'New customers', 'value' => '214', 'change' => '−6.2%', 'variant' => 'danger', 'hint' => 'Since last month', 'class' => 'max-w-48'],
      ],
    ],
    [
      'title'       => 'Trend',
      'description' => 'Seven to twelve values are enough for the shape.',
      'items'       => [$sales + ['trend' => [18, 21, 20, 24, 23, 27, 31], 'class' => 'max-w-narrow']],
    ],
    [
      'title' => 'Sizes',
      'items' => [
        ['label' => 'Small', 'value' => '2,814', 'size' => 'sm', 'icon' => 'users', 'class' => 'max-w-48'],
        ['label' => 'Medium', 'value' => '2,814', 'icon' => 'users', 'class' => 'max-w-48'],
        ['label' => 'Large', 'value' => '2,814', 'size' => 'lg', 'icon' => 'users', 'class' => 'max-w-48'],
      ],
    ],
  ],
  'related'       => ['chart', 'data-list', 'card'],
  'props'         => [
    ['label', 'string', "''", 'Name of the number. Required.'],
    ['value', 'string', "''", 'The number, with its currency or unit.'],
    ['change', 'string', "''", 'The difference, with its sign.'],
    ['change_label', 'string', "''", 'What the change is compared with, for screen readers.'],
    ['variant', 'string', "'neutral'", 'Color of the change. Any variant of Badge, usually success, danger or neutral.'],
    ['hint', 'string', "''", 'Short text below the number.'],
    ['icon', 'string', "''", 'Icon name, shown at the end.'],
    ['trend', 'array', '[]', 'Numbers for a sparkline, oldest first.'],
    ['trend_color', 'int|string', '1', 'Color of the sparkline, as in Chart.'],
    ['size', 'string', "'md'", 'sm, md or lg.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
