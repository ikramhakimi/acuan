<?php

return [
  'title'         => 'Button Group',
  'description'   => 'Joins related buttons into one control, also with a menu or a field.',
  'demo'          => [
    'items' => [
      [
        'label' => 'Message actions',
        'items' => [
          ['label' => 'Archive'],
          ['label' => 'Report'],
          [
            'component' => 'menu',
            'id'        => 'demo-group-menu',
            'align'     => 'end',
            'trigger'   => ['label' => 'More actions', 'icon' => 'ellipsis', 'icon_only' => true],
            'items'     => [
              ['label' => 'Mark as read', 'icon' => 'check'],
              ['label' => 'Snooze', 'icon' => 'clock'],
              ['label' => 'Delete', 'icon' => 'trash', 'variant' => 'danger'],
            ],
          ],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('button-group', [
  'label' => 'Message actions',
  'items' => [
    ['label' => 'Archive'],
    ['label' => 'Report'],
    ['label' => 'Snooze'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it for actions on the same thing. For unrelated actions, use separate buttons with gap-related.',
      'Set variant and size on the group, so every button matches.',
      'To pick one option and keep it selected, use radio. To switch between views, use tabs.',
      'A joined group does not wrap. Keep it to a few short labels, and move the rest into a menu.',
      'There is no ghost variant. Ghost buttons have no edge to join.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['button-group', 'Wrapper with the group role and its name.'],
    'parts' => [
      ['button', 'The default item. Takes the props of button.'],
      ['menu, popover', 'Optional. The trigger joins the group.'],
      ['input, select', 'Optional, also input-group. The label is for screen readers only.'],
      ['text', 'Optional short text, such as a unit or a prefix.'],
      ['button-group', 'Optional. Groups inside a group get space between them.'],
    ],
  ],
  'accessibility' => [
    'The wrapper has the group role. Always set a label, so screen readers can say what the buttons are for.',
    'Tab moves through the buttons one by one, as with separate buttons.',
    'Input and select still need a label. It is not visible, so the text around the group must make the purpose clear.',
    'A text item is not linked to the field beside it. Repeat it in the field label, such as “Price in dollars”.',
    'On touch screens joined buttons grow to 44px high and at least 44px wide.',
  ],
  'examples'      => [
    [
      'title'       => 'Variants',
      'description' => 'Secondary buttons share a border. Primary, dark and danger buttons get a thin gap between them.',
      'items'       => [
        [
          'label' => 'Secondary example',
          'items' => [['label' => 'Archive'], ['label' => 'Report']],
        ],
        [
          'label'   => 'Primary example',
          'variant' => 'primary',
          'items'   => [['label' => 'Copy', 'icon' => 'copy'], ['label' => 'Download', 'icon' => 'download']],
        ],
      ],
    ],
    [
      'title'       => 'Sizes',
      'description' => 'The size of the group applies to every button and text in it.',
      'items'       => [
        [
          'label' => 'Small example',
          'size'  => 'sm',
          'items' => [
            ['label' => 'Small'],
            ['label' => 'Group'],
            ['label' => 'Add', 'icon' => 'plus', 'icon_only' => true],
          ],
        ],
        [
          'label' => 'Medium example',
          'size'  => 'md',
          'items' => [
            ['label' => 'Medium'],
            ['label' => 'Group'],
            ['label' => 'Add', 'icon' => 'plus', 'icon_only' => true],
          ],
        ],
        [
          'label' => 'Large example',
          'size'  => 'lg',
          'items' => [
            ['label' => 'Large'],
            ['label' => 'Group'],
            ['label' => 'Add', 'icon' => 'plus', 'icon_only' => true],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Vertical',
      'description' => 'Set orientation to vertical to stack the buttons. Use it for buttons and menus, not fields.',
      'items'       => [
        [
          'label'       => 'Zoom',
          'orientation' => 'vertical',
          'items'       => [
            ['label' => 'Zoom in', 'icon' => 'plus', 'icon_only' => true],
            ['label' => 'Zoom out', 'icon' => 'minus', 'icon_only' => true],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Split button',
      'description' => 'The main action, with related choices in a menu.',
      'items'       => [
        [
          'label'   => 'Save',
          'variant' => 'primary',
          'items'   => [
            ['label' => 'Save Changes'],
            [
              'component' => 'menu',
              'id'        => 'split-group-menu',
              'align'     => 'end',
              'trigger'   => ['label' => 'More ways to save', 'icon' => 'chevron-down', 'icon_only' => true],
              'items'     => [
                ['label' => 'Save as draft'],
                ['label' => 'Save as a copy'],
              ],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Nested',
      'description' => 'Put groups in a group to make a toolbar. They wrap when there is no room.',
      'items'       => [
        [
          'label' => 'Pages',
          'items' => [
            [
              'component' => 'button-group',
              'label'     => 'Page numbers',
              'items'     => [['label' => '1'], ['label' => '2'], ['label' => '3']],
            ],
            [
              'component' => 'button-group',
              'label'     => 'Previous and next',
              'items'     => [
                ['label' => 'Previous page', 'icon' => 'arrow-left', 'icon_only' => true],
                ['label' => 'Next page', 'icon' => 'arrow-right', 'icon_only' => true],
              ],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'With an input',
      'description' => 'Fields come in one size, so keep the group at md. The group takes the full width; limit it with class.',
      'items'       => [
        [
          'label' => 'Search',
          'class' => 'max-w-narrow',
          'items' => [
            [
              'component'  => 'input',
              'label'      => 'Search messages',
              'name'       => 'group_search',
              'type'       => 'search',
              'attributes' => ['placeholder' => 'Search messages'],
            ],
            ['label' => 'Search', 'icon' => 'search', 'icon_only' => true],
          ],
        ],
      ],
    ],
    [
      'title'       => 'With a select and text',
      'description' => 'Use a text item for a fixed unit, and a select when people can change it.',
      'items'       => [
        [
          'label' => 'Price',
          'class' => 'max-w-narrow',
          'items' => [
            [
              'component' => 'select',
              'label'     => 'Currency',
              'name'      => 'group_currency',
              'options'   => ['usd' => 'USD', 'eur' => 'EUR', 'gbp' => 'GBP'],
            ],
            [
              'component'  => 'input',
              'label'      => 'Price per month',
              'name'       => 'group_price',
              'value'      => '10.00',
              'attributes' => ['inputmode' => 'decimal'],
            ],
            ['text' => '/mo'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'With an input group and a popover',
      'description' => 'An input group keeps its own items inside. The trigger of a popover joins like a button.',
      'items'       => [
        [
          'label' => 'Project search',
          'class' => 'max-w-narrow',
          'items' => [
            [
              'component'  => 'input-group',
              'label'      => 'Search projects',
              'name'       => 'group_projects',
              'type'       => 'search',
              'start'      => [['icon' => 'search']],
              'attributes' => ['placeholder' => 'Search projects'],
            ],
            [
              'component'   => 'popover',
              'id'          => 'group-popover',
              'align'       => 'end',
              'title'       => 'Search tips',
              'description' => 'Search by project name or owner.',
              'trigger'     => ['label' => 'Search tips', 'icon' => 'info', 'icon_only' => true],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'Set disabled on one item. The others keep working.',
      'items'       => [
        [
          'label' => 'History',
          'items' => [['label' => 'Undo'], ['label' => 'Redo', 'disabled' => true], ['label' => 'Reset']],
        ],
      ],
    ],
  ],
  'related'       => ['button', 'menu', 'popover', 'input-group', 'tabs'],
  'props'         => [
    ['label', 'string', "''", 'Name of the group for screen readers. Required.'],
    [
      'items',
      'array',
      '[]',
      'List of button props. Set component to menu, popover, input, input-group, select or button-group for another '
        . 'item, with that component\'s props. Set only text for a short text.',
    ],
    ['orientation', 'string', "'horizontal'", 'horizontal or vertical.'],
    ['variant', 'string', "'secondary'", 'secondary, primary, dark or danger. Use secondary with fields and text.'],
    ['size', 'string', "'md'", 'sm, compact, md or lg. Use md with fields.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes.'],
  ],
];
