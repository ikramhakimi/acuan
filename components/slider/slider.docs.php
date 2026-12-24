<?php

return [
  'title'         => 'Slider',
  'description'   => 'Choosing an approximate number in a range.',
  'demo'          => [
    'items' => [
      ['label' => 'Volume', 'name' => 'demo_volume', 'class' => 'max-w-narrow', 'value' => 40, 'unit' => '%'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('slider', [
  'label' => 'Search distance',
  'name'  => 'distance',
  'min'   => 5,
  'max'   => 50,
  'step'  => 5,
  'value' => $distance,
  'unit'  => ' km',
]); ?>
CODE,
    'notes' => [
      'Use it when the exact number matters less than trying a few values.',
      'For an exact number, use input with type number.',
      'Start unit with a space when it needs one: “ km”, but “%”.',
      'A slider always sends a value, so it cannot be left empty or required.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['slider', 'A field with one control.'],
    'parts' => [
      ['label', 'Name of the value.'],
      ['control', 'Native range input.'],
      ['value', 'The current number and its unit.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'It is a native range input. Arrow keys move one step, and Home and End go to the ends.',
    'Screen readers read the value with its unit. The number beside the slider is hidden from them, so it is not read twice.',
    'On touch screens the control is 44px high.',
    'Without JavaScript the slider still works, but the number beside it does not show.',
  ],
  'examples'      => [
    [
      'title'       => 'Range and steps',
      'description' => 'Choose steps that are easy to hit. Ten to twenty positions are enough for most ranges.',
      'items'       => [
        [
          'label' => 'Search distance',
          'name'  => 'distance',
          'class' => 'max-w-narrow',
          'min'   => 5,
          'max'   => 50,
          'step'  => 5,
          'value' => 15,
          'unit'  => ' km',
          'hint'  => 'Measured in a straight line.',
        ],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        ['label' => 'Brightness', 'name' => 'brightness', 'class' => 'max-w-narrow', 'value' => 70, 'unit' => '%', 'disabled' => true],
      ],
    ],
  ],
  'related'       => ['input', 'field', 'select'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'number', 'min', 'Current value.'],
    ['min', 'number', '0', 'Lowest value.'],
    ['max', 'number', '100', 'Highest value.'],
    ['step', 'number', '1', 'Distance between two values.'],
    ['unit', 'string', "''", 'Text after the number. Include a space when it needs one.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message, for problems the server reports.'],
    ['disabled', 'bool', 'false', 'Disables the slider.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the control.'],
  ],
];
