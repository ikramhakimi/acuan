<?php

return [
  'title'         => 'Input Group',
  'description'   => 'Form field with icons, text or buttons inside its border.',
  'demo'          => [
    'items' => [
      [
        'label'      => 'Search',
        'name'       => 'demo_group_search',
        'type'       => 'search',
        'class'      => 'max-w-narrow',
        'start'      => [['icon' => 'search']],
        'end'        => [['text' => '12 results']],
        'attributes' => ['placeholder' => 'Search projects'],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('input-group', [
  'label' => 'Website',
  'name'  => 'website',
  'start' => [['text' => 'https://']],
]); ?>
CODE,
    'notes' => [
      'Takes the props of input, plus items around the control: start, end, top and bottom.',
      'Text in the group is not sent with the form. Add it to the value on the server.',
      'Keep one or two items on each side, so there is room to type.',
      'For a button joined to the outside of a field, use button-group.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['input-group', 'A field with one box around the control and its items.'],
    'parts' => [
      ['control', 'An input, or a textarea with multiline.'],
      ['start, end', 'Items in the same row as the control.'],
      ['top, bottom', 'Items in a row of their own. Use these with multiline.'],
      ['hint, error', 'Below the box, as in every field.'],
    ],
  ],
  'accessibility' => [
    'The label is always visible and linked to the control.',
    'Text items are read after the label, together with the hint and error.',
    'Icons are hidden from screen readers. The label must be clear without them.',
    'Tab goes through the control and the buttons in the order they appear.',
    'A click on an icon or text focuses the control.',
  ],
  'examples'      => [
    [
      'title'       => 'Icon',
      'description' => 'A hint at what to type. It does not replace the label.',
      'items'       => [
        [
          'label' => 'Email',
          'name'  => 'group_email',
          'type'  => 'email',
          'class' => 'max-w-narrow',
          'start' => [['icon' => 'mail']],
        ],
      ],
    ],
    [
      'title'       => 'Text',
      'description' => 'For a fixed part of the value, such as a prefix or a unit.',
      'items'       => [
        [
          'label' => 'Website',
          'name'  => 'group_website',
          'class' => 'max-w-narrow',
          'start' => [['text' => 'https://']],
          'end'   => [['text' => '.com']],
        ],
        [
          'label'      => 'Weight',
          'name'       => 'group_weight',
          'class'      => 'max-w-narrow',
          'end'        => [['text' => 'kg']],
          'attributes' => ['inputmode' => 'decimal'],
        ],
      ],
    ],
    [
      'title'       => 'Button',
      'description' => 'An item with a label is a button. Small and ghost by default.',
      'items'       => [
        [
          'label' => 'Invite link',
          'name'  => 'group_invite',
          'class' => 'max-w-narrow',
          'end'   => [['label' => 'Create new link', 'icon' => 'refresh-cw', 'icon_only' => true]],
        ],
        [
          'label' => 'Discount code',
          'name'  => 'group_code',
          'class' => 'max-w-narrow',
          'end'   => [['label' => 'Apply', 'variant' => 'secondary']],
        ],
      ],
    ],
    [
      'title'       => 'Menu and tooltip',
      'description' => 'Set component to menu, popover or tooltip. Its trigger becomes a small ghost button.',
      'items'       => [
        [
          'label' => 'File name',
          'name'  => 'group_file',
          'class' => 'max-w-narrow',
          'end'   => [
            [
              'component' => 'tooltip',
              'id'        => 'group-file-tooltip',
              'open_on'   => 'click',
              'content'   => 'Letters, numbers and dashes only.',
              'trigger'   => ['label' => 'About file names', 'icon' => 'info', 'icon_only' => true],
            ],
            [
              'component' => 'menu',
              'id'        => 'group-file-menu',
              'align'     => 'end',
              'trigger'   => ['label' => 'More actions', 'icon' => 'ellipsis', 'icon_only' => true],
              'items'     => [['label' => 'Copy name'], ['label' => 'Reset name']],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Multiline',
      'description' => 'Set multiline for a textarea, and put its actions in bottom. A class of ml-auto moves an item to the right.',
      'items'       => [
        [
          'label'      => 'Message',
          'name'       => 'group_message',
          'multiline'  => true,
          'class'      => 'max-w-narrow',
          'bottom'     => [
            ['label' => 'Attach a file', 'icon' => 'plus', 'icon_only' => true],
            ['label' => 'Send', 'variant' => 'primary', 'class' => 'ml-auto'],
          ],
          'attributes' => ['placeholder' => 'Write a message'],
        ],
      ],
    ],
    [
      'title'       => 'Hint and error',
      'description' => 'The same as in input. The whole box gets the error border.',
      'items'       => [
        [
          'label'    => 'Username',
          'name'     => 'group_username',
          'value'    => 'sam lee',
          'required' => true,
          'class'    => 'max-w-narrow',
          'start'    => [['text' => '@']],
          'hint'     => 'Other people see this name.',
          'error'    => 'Remove the space from the username.',
        ],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'The buttons in the group are disabled too.',
      'items'       => [
        [
          'label'    => 'Discount code',
          'name'     => 'group_code_disabled',
          'disabled' => true,
          'class'    => 'max-w-narrow',
          'start'    => [['icon' => 'tag']],
          'end'      => [['label' => 'Apply', 'variant' => 'secondary']],
        ],
      ],
    ],
  ],
  'related'       => ['input', 'textarea', 'button-group', 'field'],
  'props'         => [
    ['label', 'string', "''", 'Field label. Required.'],
    ['name', 'string', "''", 'Name of the field. Also the ID when id is empty.'],
    ['id', 'string', "''", 'Unique ID. Set it when two fields share a name.'],
    ['start', 'array', '[]', 'Items before the control. See items below.'],
    ['end', 'array', '[]', 'Items after the control.'],
    ['top', 'array', '[]', 'Items in a row above the control.'],
    ['bottom', 'array', '[]', 'Items in a row below the control.'],
    [
      'item',
      'array',
      '[]',
      'One item in the lists above. icon, text or both; button props with a label; or component set to menu, popover '
        . 'or tooltip, with its props. Takes class.',
    ],
    ['type', 'string', "'text'", 'Input type, such as email, tel or search. Not file.'],
    ['value', 'string', "''", 'Current value.'],
    ['multiline', 'bool', 'false', 'Renders a textarea.'],
    ['rows', 'int', '3', 'Visible lines with multiline.'],
    ['hint', 'string', "''", 'Help text below the box.'],
    ['error', 'string', "''", 'Error message. Marks the control as invalid.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['readonly', 'bool', 'false', 'The value can be read and copied, not changed.'],
    ['disabled', 'bool', 'false', 'Disables the control and the buttons.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. See field.'],
    ['class', 'string', "''", 'Extra layout classes for the field.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes for the control.'],
  ],
];
