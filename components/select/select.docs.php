<?php

return [
  'title'         => 'Select',
  'description'   => 'Form field for choosing one option from a list. Use radio for five options or fewer.',
  'demo'          => [
    'items' => [
      [
        'label'       => 'Room',
        'name'        => 'demo_room',
        'class'       => 'max-w-narrow',
        'placeholder' => 'Choose a room',
        'options'     => ['1' => 'Room 1', '2' => 'Room 2', '3' => 'Room 3'],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('select', [
  'label'       => 'Month',
  'name'        => 'month',
  'placeholder' => 'Choose a month',
  'options'     => $months, // value => label
  'value'       => $selected_month,
  'required'    => true,
  'attributes'  => ['data-error' => 'Choose a month.'],
]); ?>
CODE,
    'notes' => [
      'Put the options in an order people expect, such as by date or by name.',
      'Do not use the placeholder as the label.',
      'For a list of actions, use menu.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['select', 'A field with one control.'],
    'parts' => [
      ['label', 'Shows “(required)” when the field is required.'],
      ['control', 'Native <select> with a chevron.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'It is a native select, so the browser and device handle the keyboard and the open list.',
    'The label is tied to the control, so clicking it moves focus there.',
    'Screen readers read the hint first, then the error. An error also sets aria-invalid.',
    'On touch screens the control is 44px high with 16px text, so iOS does not zoom in.',
  ],
  'examples'      => [
    [
      'title'       => 'Default',
      'description' => 'A placeholder with required makes people choose.',
      'items'       => [
        [
          'label'       => 'Preferred time',
          'name'        => 'preferred_time',
          'placeholder' => 'Choose a time',
          'options'     => ['morning' => 'Morning', 'afternoon' => 'Afternoon'],
          'required'    => true,
        ],
      ],
    ],
    [
      'title' => 'Error',
      'items' => [
        [
          'label'       => 'Month',
          'name'        => 'month',
          'placeholder' => 'Choose a month',
          'options'     => ['1' => 'January', '2' => 'February', '3' => 'March'],
          'error'       => 'Choose a month.',
        ],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        ['label' => 'Language', 'name' => 'language', 'options' => ['en' => 'English'], 'disabled' => true],
      ],
    ],
  ],
  'related'       => ['combobox', 'radio', 'input', 'menu'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['options', 'array', '[]', 'List of value => label.'],
    ['value', 'string', "''", 'Selected value.'],
    ['placeholder', 'string', "''", 'First option, with an empty value.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the control. data-error sets the message form shows.'],
  ],
];
