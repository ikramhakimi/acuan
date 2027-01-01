<?php

// Placeholder content for the examples.
$seats_note = 'Everyone who can sign in uses a seat. ' . component_html('link', [
  'label' => 'See the props',
  'href'  => '#props-title',
]);

$side_items = [];
foreach (['top', 'right', 'bottom', 'left'] as $side) {
  $side_items[] = [
    'id'      => 'side-' . $side . '-tooltip',
    'side'    => $side,
    'content' => 'Opens on the ' . $side . '.',
    'trigger' => ['label' => ucfirst($side)],
  ];
}

return [
  'title'         => 'Tooltip',
  'description'   => 'Short note about a button. Opens on hover, or on click. For a list of actions, use Menu.',
  'demo'          => [
    'items' => [
      [
        'id'      => 'demo-hover-tooltip',
        'content' => 'Opens on hover and keyboard focus.',
        'trigger' => ['label' => 'Hover'],
      ],
      [
        'id'      => 'demo-click-tooltip',
        'open_on' => 'click',
        'content' => 'Opens on click or tap. Closes on a second click, a click outside or Escape.',
        'trigger' => ['label' => 'Click'],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('tooltip', [
  'id'      => 'seats-info',
  'open_on' => 'click',
  'content' => e($seats_note),
  'trigger' => ['label' => 'About seats', 'icon' => 'info', 'icon_only' => true, 'variant' => 'ghost', 'size' => 'sm'],
]); ?>
CODE,
    'notes' => [
      'Use hover to name an icon button or add a small hint. The button still has its own action.',
      'Use click when the button only explains something, or when the note has a link. It also works on touch screens.',
      'Hover tooltips do not show on touch screens. Never put anything there that people need to finish a task.',
      'Keep it to one or two short sentences. For more, use Dialog.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['tooltip', 'Trigger button, then a native popover.'],
    'parts' => [
      ['trigger', 'A button. Secondary by default.'],
      ['content', 'Raw inline HTML.'],
      ['arrow', 'Points at the trigger.'],
    ],
  ],
  'accessibility' => [
    'Hover: opens after 300ms, or at once on keyboard focus. It stays open while the pointer is on the note.',
    'Hover: screen readers read the note after the button label, unless both have the same text.',
    'Click: Enter and Space open and close it. Focus moves to the note, and Tab goes on to a link inside.',
    'Escape closes both kinds. From a click tooltip, focus returns to the trigger.',
    'A disabled button cannot open a tooltip. Say next to the button why it is not available.',
  ],
  'examples'      => [
    [
      'title'       => 'Hover',
      'description' => 'The default. Names an icon button, or adds a hint to a button with a label.',
      'items'       => [
        [
          'id'      => 'edit-tooltip',
          'content' => 'Edit',
          'trigger' => ['label' => 'Edit', 'icon' => 'pencil', 'icon_only' => true],
        ],
        [
          'id'      => 'download-tooltip',
          'content' => 'Downloads a CSV file.',
          'trigger' => ['label' => 'Download', 'icon' => 'download'],
        ],
      ],
    ],
    [
      'title'       => 'Click',
      'description' => 'Set open_on to click. The note stays open until it is closed.',
      'items'       => [
        [
          'id'      => 'info-tooltip',
          'open_on' => 'click',
          'content' => 'Counts each visitor once a day.',
          'trigger' => [
            'label'     => 'About visitors',
            'icon'      => 'info',
            'icon_only' => true,
            'variant'   => 'ghost',
          ],
        ],
      ],
    ],
    [
      'title'       => 'With a link',
      'description' => 'Use click, so people can reach the link with a keyboard and on touch screens.',
      'items'       => [
        [
          'id'      => 'link-tooltip',
          'open_on' => 'click',
          'content' => $seats_note,
          'trigger' => ['label' => 'How Are Seats Counted?'],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('tooltip', [
  'id'      => 'link-tooltip',
  'open_on' => 'click',
  'content' => 'Everyone who can sign in uses a seat. ' . component_html('link', [
    'label' => 'See the props',
    'href'  => '#props-title',
  ]),
  'trigger' => ['label' => 'How Are Seats Counted?'],
]); ?>
CODE,
    ],
    [
      'title'       => 'Side',
      'description' => 'Top by default. Without enough room, it opens on the opposite side.',
      'items'       => $side_items,
    ],
  ],
  'related'       => ['button', 'menu', 'popover', 'dialog'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['content', 'string', "''", 'Raw inline HTML, so escape dynamic values with e() first. Use links only with click.'],
    ['trigger', 'array', '[]', 'Button props. Secondary by default.'],
    ['open_on', 'string', "'hover'", 'hover or click. Hover also opens on keyboard focus.'],
    ['side', 'string', "'top'", 'top, right, bottom or left. The side of the trigger the note opens on.'],
    ['preview', 'bool', 'false', 'Shows it open in the page. For docs only. The button works, but the note stays.'],
  ],
];
