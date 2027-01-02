<?php

return [
  'title'         => 'Menu',
  'description'   => 'Short list of actions or options behind a button. Use select inside forms.',
  'demo'          => [
    'items' => [
      [
        'id'      => 'demo-menu',
        'trigger' => ['label' => 'Options', 'icon' => 'chevron-down', 'icon_position' => 'end'],
        'items'   => [
          ['label' => 'Edit', 'icon' => 'pencil'],
          ['label' => 'Download', 'icon' => 'download'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('menu', [
  'id'      => 'visit-menu',
  'align'   => 'end',
  'trigger' => ['label' => 'Actions', 'icon' => 'chevron-down', 'icon_position' => 'end'],
  'items'   => [
    ['label' => 'View visit', 'href' => url('dashboard')],
    [
      'label'      => 'Delete visit',
      'variant'    => 'danger',
      'class'      => 'js-dialog-open',
      'attributes' => ['data-dialog' => 'delete-visit'],
    ],
  ],
]); ?>
CODE,
    'notes' => [
      'Use align end when the trigger is at the right edge of the page.',
      'For one or two actions, show buttons instead.',
      'An item can open a dialog with js-dialog-open and data-dialog.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['menu', 'Trigger button or avatar, then a native popover.'],
    'parts' => [
      ['trigger', 'A button. Secondary by default.'],
      ['header', 'Optional. Who is signed in: an avatar, a name and a line such as the email address.'],
      ['separator', 'Optional line between groups of items.'],
      ['item', 'Button, or a link when href is set.'],
      ['icon', 'Optional, 16px, before the label. Quieter than the label, except on a danger item. Options show a check instead.'],
    ],
  ],
  'accessibility' => [
    'When it opens, focus moves to the checked option, or to the first item.',
    'Up and Down move between items. Home and End go to the first and last. Typing finds an item by its name.',
    'Escape closes the menu and returns focus to the trigger. Tab closes it too.',
    'The header describes the menu, so screen readers read it once when the menu opens. Arrow keys skip it.',
    'On touch screens every item is at least 44px high.',
  ],
  'examples'      => [
    [
      'title'       => 'Actions',
      'description' => 'Arrow keys move between items, Escape closes. Put a destructive action last.',
      'items'       => [
        [
          'id'      => 'actions-menu',
          'trigger' => ['label' => 'Actions', 'icon' => 'chevron-down', 'icon_position' => 'end'],
          'items'   => [
            ['label' => 'Edit', 'icon' => 'pencil'],
            ['label' => 'Download', 'icon' => 'download'],
            ['label' => 'Delete', 'icon' => 'trash', 'variant' => 'danger'],
          ],
        ],
        [
          'id'      => 'more-menu',
          'trigger' => ['label' => 'More actions', 'icon' => 'ellipsis', 'icon_only' => true],
          'items'   => [
            ['label' => 'View props', 'href' => '#props-title', 'icon' => 'list'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Options',
      'description' => 'A check marks the current option.',
      'items'       => [
        [
          'id'      => 'view-menu',
          'trigger' => ['label' => 'View', 'icon' => 'chevron-down', 'icon_position' => 'end'],
          'items'   => [
            ['label' => 'Day', 'checked' => true],
            ['label' => 'Week', 'checked' => false],
            ['label' => 'Month', 'checked' => false],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Account',
      'description' => 'The menu of someone who is signed in. The avatar opens it, and the label names the button. Separators group the items, with Sign Out last.',
      'items'       => [
        [
          'id'      => 'account-menu',
          'align'   => 'end',
          'trigger' => [
            'label'  => 'Account of Maya Lindqvist',
            'avatar' => ['name' => 'Maya Lindqvist'],
          ],
          'header'  => [
            'title'       => 'Maya Lindqvist',
            'description' => 'maya@example.com',
            'avatar'      => ['name' => 'Maya Lindqvist'],
          ],
          'items'   => [
            ['label' => 'Orders', 'icon' => 'package', 'href' => '#example-account'],
            ['label' => 'Wishlist', 'icon' => 'heart', 'href' => '#example-account'],
            ['label' => 'Settings', 'icon' => 'settings', 'href' => '#example-account'],
            ['separator' => true],
            ['label' => 'Sign Out', 'icon' => 'log-out'],
          ],
        ],
      ],
    ],
  ],
  'related'       => ['button', 'avatar', 'popover', 'dialog', 'select'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['trigger', 'array', '[]', 'Button props. Secondary by default. With avatar (avatar props), the picture is the button and label names it.'],
    ['header', 'array', '[]', 'title, plus optional description and avatar (avatar props). Plain text above the items.'],
    ['items', 'array', '[]', 'List of items: label, plus optional icon, href, checked, variant (danger), class and attributes. Use separator => true for a line.'],
    ['align', 'string', "'start'", 'start or end. The edge of the trigger the menu lines up with.'],
    ['preview', 'bool', 'false', 'Shows it open in the page. For docs only. The items and arrow keys work, but it does not close.'],
  ],
];
