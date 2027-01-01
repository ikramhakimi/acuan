<?php

// Placeholder content for the examples.
$size_fields = component_html('field-group', [
  'content' => component_html('input', [
    'label'      => 'Width',
    'name'       => 'popover_width',
    'value'      => '100%',
    'attributes' => ['autofocus' => true],
  ]) . component_html('input', ['label' => 'Height', 'name' => 'popover_height', 'value' => '24px']),
]);

$rename_form = component_html('form', [
  'content' => component_html('input', [
    'label'      => 'Name',
    'name'       => 'popover_name',
    'required'   => true,
    'attributes' => ['autofocus' => true, 'data-error' => 'Enter a name.'],
  ]),
  'actions' => [
    ['label' => 'Save', 'type' => 'submit'],
    [
      'label'      => 'Cancel',
      'variant'    => 'secondary',
      'attributes' => ['popovertarget' => 'rename-popover', 'popovertargetaction' => 'hide'],
    ],
  ],
]);

$align_items = [];
foreach (['start', 'center', 'end'] as $align) {
  $align_items[] = [
    'id'          => 'align-' . $align . '-popover',
    'align'       => $align,
    'description' => 'Lines up with the ' . $align . ' of the button.',
    'trigger'     => ['label' => ucfirst($align)],
  ];
}

$side_items = [];
foreach (['top', 'right', 'bottom', 'left'] as $side) {
  $side_items[] = [
    'id'          => 'side-' . $side . '-popover',
    'side'        => $side,
    'align'       => 'center',
    'description' => 'Opens on the ' . $side . '.',
    'trigger'     => ['label' => ucfirst($side)],
  ];
}

return [
  'title'         => 'Popover',
  'description'   => 'Small panel beside a button, for a few fields or details. For a list of actions, use Menu.',
  'demo'          => [
    'items' => [
      [
        'id'          => 'demo-popover',
        'title'       => 'Dimensions',
        'description' => 'Set the size of the layer.',
        'content'     => $size_fields,
        'trigger'     => ['label' => 'Open Popover'],
      ],
    ],
    'code'  => <<<'CODE'
<?php component('popover', [
  'id'          => 'demo-popover',
  'title'       => 'Dimensions',
  'description' => 'Set the size of the layer.',
  'content'     => $size_fields,
  'trigger'     => ['label' => 'Open Popover'],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('popover', [
  'id'      => 'sharing',
  'title'   => 'Sharing',
  'content' => '<p>' . e($sharing_note) . '</p>',
  'trigger' => ['label' => 'Share'],
]); ?>
CODE,
    'notes' => [
      'Use it for something small that belongs to the button and can be left at any time.',
      'For a short note, use tooltip. For a longer task or a decision that needs an answer, use dialog.',
      'A click outside closes it. Do not put a long form in it.',
      'To close it with a button inside, set popovertarget to its ID and popovertargetaction to hide.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['popover', 'Trigger button, then a native popover.'],
    'parts' => [
      ['trigger', 'A button. Secondary by default.'],
      ['title', 'Optional. Also names the popover for screen readers.'],
      ['description', 'Optional short text under the title.'],
      ['content', 'Raw HTML.'],
    ],
  ],
  'accessibility' => [
    'Enter and Space on the trigger open and close it.',
    'Focus moves to the panel, or to the element inside with autofocus. Tab goes on through its content.',
    'Escape closes it and returns focus to the trigger. Tabbing past the end closes it too.',
    'It has the dialog role. Without a title, it takes its name from the trigger.',
    'The rest of the page is not blocked.',
  ],
  'examples'      => [
    [
      'title'       => 'Text',
      'description' => 'A title and description are enough for a short explanation.',
      'items'       => [
        [
          'id'          => 'text-popover',
          'title'       => 'Autosave',
          'description' => 'Your changes are saved every few seconds while you type.',
          'trigger'     => ['label' => 'Autosave Is On', 'icon' => 'info'],
        ],
      ],
    ],
    [
      'title'       => 'With a form',
      'description' => 'One or two fields. Set autofocus on the first, so people can type at once.',
      'items'       => [
        [
          'id'      => 'rename-popover',
          'title'   => 'Rename',
          'content' => $rename_form,
          'trigger' => ['label' => 'Rename', 'icon' => 'pencil'],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('popover', [
  'id'      => 'rename-popover',
  'title'   => 'Rename',
  'trigger' => ['label' => 'Rename', 'icon' => 'pencil'],
  'content' => component_html('form', [
    'content' => component_html('input', [
      'label'      => 'Name',
      'name'       => 'popover_name',
      'required'   => true,
      'attributes' => ['autofocus' => true, 'data-error' => 'Enter a name.'],
    ]),
    'actions' => [
      ['label' => 'Save', 'type' => 'submit'],
      [
        'label'      => 'Cancel',
        'variant'    => 'secondary',
        'attributes' => ['popovertarget' => 'rename-popover', 'popovertargetaction' => 'hide'],
      ],
    ],
  ]),
]); ?>
CODE,
    ],
    [
      'title'       => 'Align',
      'description' => 'Start by default. Use end when the trigger is at the right edge of the page.',
      'items'       => $align_items,
    ],
    [
      'title'       => 'Side',
      'description' => 'Bottom by default. Without enough room, it opens on the opposite side.',
      'items'       => $side_items,
    ],
    [
      'title'       => 'Sizes',
      'description' => 'The width is fixed: 288px for md and 384px for lg. It is never wider than the screen.',
      'items'       => [
        [
          'id'          => 'md-popover',
          'title'       => 'Medium',
          'description' => 'For short text and one column of fields.',
          'trigger'     => ['label' => 'Medium'],
        ],
        [
          'id'          => 'lg-popover',
          'size'        => 'lg',
          'title'       => 'Large',
          'description' => 'For longer text and wider content.',
          'trigger'     => ['label' => 'Large'],
        ],
      ],
    ],
  ],
  'related'       => ['tooltip', 'menu', 'dialog', 'button-group'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['trigger', 'array', '[]', 'Button props. Secondary by default. Do not set href.'],
    ['title', 'string', "''", 'Heading text.'],
    ['description', 'string', "''", 'Short text under the title.'],
    ['content', 'string', "''", 'Raw HTML, so escape dynamic values with e() first.'],
    ['side', 'string', "'bottom'", 'top, right, bottom or left. The side of the trigger it opens on.'],
    ['align', 'string', "'start'", 'start, center or end. The edge of the trigger it lines up with.'],
    ['size', 'string', "'md'", 'md or lg.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['preview', 'bool', 'false', 'Shows it open in the page. For docs only. Everything in it works, but it does not close.'],
  ],
];
