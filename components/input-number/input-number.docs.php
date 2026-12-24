<?php

return [
  'title'         => 'Input Number',
  'description'   => 'Number field with buttons to lower and raise the value.',
  'demo'          => [
    'items' => [
      [
        'label' => 'Quantity',
        'name'  => 'demo_quantity',
        'value' => 1,
        'min'   => 1,
        'max'   => 10,
        'class' => 'max-w-48',
        'hint'  => 'Up to 10 per order.',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('input-number', [
  'label' => 'Quantity',
  'name'  => 'quantity',
  'value' => 1,
  'min'   => 1,
  'max'   => 10,
]); ?>
CODE,
    'notes' => [
      'Use it for amounts that people adjust by a little. For a rough choice in a range, use slider.',
      'For phone numbers, postcodes and codes, use input. They are not amounts, and can start with 0.',
      'A typed value outside the range moves to the nearest limit when the person leaves the field. Say the limits in the hint.',
      'Steps count from min. Without min, they count from the starting value.',
      'The form sends the number only, without prefix or suffix. Check the range again on the server.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['input-number', 'An input group with a number control.'],
    'parts' => [
      ['decrease, increase', 'Buttons on each side. They turn off at the limits, and repeat while held.'],
      ['control', 'Native <input type="number">, without the browser’s own arrows.'],
      ['prefix, suffix', 'Optional text, such as a currency or unit.'],
      ['hint, error', 'Below the box, as in every field.'],
    ],
  ],
  'accessibility' => [
    'Up and Down change the value by one step. Page Up, Page Down, and Shift with an arrow change it by ten.',
    'Home and End go to the lowest and highest value, when min and max are set.',
    'Tab skips the buttons, because the arrow keys do the same. Screen readers can still reach them.',
    'Each button is named after the field, such as “Increase Quantity”.',
    'Prefix and suffix are read after the label, together with the hint and error.',
    'On touch screens the buttons are 44px wide and high.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        ['label' => 'Guests', 'name' => 'number_guests', 'value' => 2, 'min' => 0, 'class' => 'max-w-48'],
      ],
    ],
    [
      'title'       => 'Range',
      'description' => 'The buttons stop at min and max.',
      'items'       => [
        [
          'label' => 'Score',
          'name'  => 'number_score',
          'value' => 10,
          'min'   => 0,
          'max'   => 10,
          'class' => 'max-w-48',
          'hint'  => 'From 0 to 10.',
        ],
      ],
    ],
    [
      'title'       => 'Step',
      'description' => 'A typed value is rounded to the nearest step. Decimals work too.',
      'items'       => [
        [
          'label'  => 'Duration',
          'name'   => 'number_duration',
          'value'  => 30,
          'min'    => 0,
          'step'   => 15,
          'suffix' => 'min',
          'class'  => 'max-w-48',
        ],
        [
          'label' => 'Line width',
          'name'  => 'number_line_width',
          'value' => '0.5',
          'min'   => 0,
          'step'  => '0.1',
          'class' => 'max-w-48',
        ],
      ],
    ],
    [
      'title'       => 'Prefix and suffix',
      'description' => 'For a currency or unit. The text is not part of the value.',
      'items'       => [
        [
          'label'  => 'Budget',
          'name'   => 'number_budget',
          'value'  => 100,
          'min'    => 0,
          'step'   => 10,
          'prefix' => 'RM',
          'class'  => 'max-w-48',
        ],
      ],
    ],
    [
      'title'       => 'Without buttons',
      'description' => 'Set buttons to false when people type most values, or when space is tight. The keys still work.',
      'items'       => [
        [
          'label'   => 'Weight',
          'name'    => 'number_weight',
          'min'     => 0,
          'step'    => '0.1',
          'suffix'  => 'kg',
          'buttons' => false,
          'class'   => 'max-w-48',
        ],
      ],
    ],
    [
      'title'       => 'Error',
      'description' => 'For a rule the range does not cover, such as stock checked on the server.',
      'items'       => [
        [
          'label'    => 'Quantity',
          'name'     => 'number_quantity',
          'value'    => 25,
          'min'      => 1,
          'required' => true,
          'class'    => 'max-w-48',
          'error'    => 'Only 20 left. Enter 20 or less.',
        ],
      ],
    ],
    [
      'title'       => 'Read-only',
      'description' => 'The value can be read, copied and sent, but not changed.',
      'items'       => [
        ['label' => 'Seats', 'name' => 'number_seats', 'value' => 4, 'readonly' => true, 'class' => 'max-w-48'],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'The value is not sent with the form.',
      'items'       => [
        ['label' => 'Rooms', 'name' => 'number_rooms', 'value' => 1, 'disabled' => true, 'class' => 'max-w-48'],
      ],
    ],
  ],
  'related'       => ['input', 'input-group', 'slider', 'field'],
  'props'         => [
    ['label', 'string', "''", 'Visible label, also used to name the buttons. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'int|float|string', "''", 'Current value. Leave empty for no value.'],
    ['min', 'int|float|string', "''", 'Lowest value. Empty for no limit.'],
    ['max', 'int|float|string', "''", 'Highest value. Empty for no limit.'],
    ['step', 'int|float|string', '1', 'Size of one step, above 0. “any” is not supported.'],
    ['prefix', 'string', "''", 'Text before the number, such as a currency.'],
    ['suffix', 'string', "''", 'Text after the number, such as a unit.'],
    ['buttons', 'bool', 'true', 'Shows the decrease and increase buttons.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['readonly', 'bool', 'false', 'Shows the value without letting people change it.'],
    ['disabled', 'bool', 'false', 'Disables the control and the buttons.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the input. data-error sets the message form shows.'],
  ],
];
