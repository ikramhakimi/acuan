<?php

return [
  'title'         => 'Radio',
  'description'   => 'Choosing one option when all of them should be visible.',
  'demo'          => [
    'items' => [
      [
        'legend'  => 'Reminder',
        'name'    => 'demo_reminder',
        'class'   => 'max-w-narrow',
        'options' => ['day' => 'One day before', 'week' => 'One week before', 'none' => 'No reminder'],
        'value'   => 'day',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('radio', [
  'legend'     => 'Contact by',
  'name'       => 'contact_by',
  'options'    => ['phone' => 'Phone', 'email' => 'Email'],
  'required'   => true,
  'attributes' => ['data-error' => 'Choose how we should contact you.'],
]); ?>
CODE,
    'notes' => [
      'Use it for five options or fewer. For more, use select.',
      'Select an option in advance only when it is right for most people.',
      'People cannot clear a radio, so add an option such as “None” when that is a valid answer.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['radio', 'A fieldset with one question.'],
    'parts' => [
      ['legend', 'The question. Shows “(required)” when set.'],
      ['option', 'Label with the circle and the text. All of it is clickable.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'Tab reaches the group once. Arrow keys move between options and select them.',
    'The legend is read with the options, so each label can be short.',
    'A description is read after the label. It is not part of the name.',
    'An error marks the whole group. Its link in the form summary goes to the first option.',
    'On touch screens every option is at least 44px high.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        [
          'legend'  => 'Contact by',
          'name'    => 'contact_by',
          'options' => ['phone' => 'Phone', 'email' => 'Email'],
          'value'   => 'phone',
          'hint'    => 'We use this for booking updates only.',
        ],
      ],
    ],
    [
      'title'       => 'Cards',
      'description' => 'For options that need a short explanation. The whole card is clickable.',
      'items'       => [
        [
          'legend'  => 'Delivery',
          'name'    => 'delivery',
          'variant' => 'card',
          'class'   => 'max-w-narrow',
          'options' => [
            'standard' => ['label' => 'Standard', 'description' => 'Arrives in three to five days.'],
            'pickup'   => ['label' => 'Pick up', 'description' => 'Collect it from the front desk.'],
          ],
          'value'   => 'standard',
        ],
      ],
    ],
    [
      'title'       => 'Segmented',
      'description' => 'Two to four short options in one row, such as a period or a billing cycle. To switch between panels, use Tabs.',
      'items'       => [
        [
          'legend'  => 'Billing',
          'name'    => 'billing',
          'variant' => 'segmented',
          'class'   => 'max-w-narrow',
          'options' => ['monthly' => 'Monthly', 'yearly' => 'Yearly'],
          'value'   => 'yearly',
          'hint'    => 'Yearly costs two months less.',
        ],
      ],
    ],
    [
      'title' => 'Error',
      'items' => [
        [
          'legend'   => 'Time of day',
          'name'     => 'time_of_day',
          'options'  => ['morning' => 'Morning', 'afternoon' => 'Afternoon'],
          'required' => true,
          'error'    => 'Choose a time of day.',
        ],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        [
          'legend'   => 'Visit type',
          'name'     => 'visit_type',
          'options'  => ['first' => 'First visit', 'return' => 'Return visit'],
          'value'    => 'first',
          'disabled' => true,
        ],
      ],
    ],
  ],
  'related'       => ['tabs', 'select', 'checkbox', 'switch', 'fieldset'],
  'props'         => [
    ['legend', 'string', "''", 'Question or name of the group.'],
    ['legend_hidden', 'bool', 'false', 'Hides the legend from view. Only when the text around it says the same.'],
    ['name', 'string', "''", 'Field name shared by all options.'],
    ['id', 'string', 'name', 'ID of the first option. The others add -2, -3 and so on.'],
    ['options', 'array', '[]', 'List of value => label, or value => an array with label and description.'],
    ['value', 'string', "''", 'Selected value.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['disabled', 'bool', 'false', 'Disables every option.'],
    ['variant', 'string', "'default'", 'default, card or segmented. Segmented shows labels only, without descriptions.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on every option. data-error sets the message form shows.'],
  ],
];
