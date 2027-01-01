<?php

return [
  'title'         => 'Checkbox',
  'description'   => 'One yes or no choice. Put related checkboxes inside a fieldset.',
  'demo'          => [
    'items' => [
      ['label' => 'Email me a copy', 'name' => 'demo_copy', 'class' => 'max-w-narrow', 'checked' => true],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('checkbox', [
  'label'      => 'I have checked these details',
  'name'       => 'details_checked',
  'required'   => true,
  'attributes' => ['data-error' => 'Check the details, then tick the box.'],
]); ?>
CODE,
    'notes' => [
      'Write the label so that ticking the box means yes.',
      'To choose one of several options, use radio.',
      'For a setting that is on or off, use switch.',
      'An unchecked box sends nothing with the form. A partly checked box sends its value only when it is also checked.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['checkbox', 'Wrapper around one choice.'],
    'parts' => [
      ['label', 'Holds the box and the text. All of it is clickable.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'It is a native checkbox, so Space turns it on and off.',
    'Screen readers read the hint first, then the error. An error also sets aria-invalid.',
    'On touch screens the label is at least 44px high.',
    'Several checkboxes need a fieldset, so screen readers know the question.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        ['label' => 'Send me a reminder', 'name' => 'reminder', 'hint' => 'One day before the visit.'],
        ['label' => 'Remember my choice', 'name' => 'remember', 'checked' => true],
      ],
    ],
    [
      'title'       => 'Card',
      'description' => 'For a choice that needs a short explanation. The hint moves inside the card.',
      'items'       => [
        [
          'label'   => 'Gift wrapping',
          'name'    => 'gift_wrapping',
          'variant' => 'card',
          'class'   => 'max-w-narrow',
          'hint'    => 'Plain paper, with a card for your message.',
          'checked' => true,
        ],
        [
          'label'   => 'Paper receipt',
          'name'    => 'paper_receipt',
          'variant' => 'card',
          'class'   => 'max-w-narrow',
          'hint'    => 'You always get one by email.',
        ],
      ],
    ],
    [
      'title'       => 'Partly checked',
      'description' => 'For a box that selects a whole list, while only some of the list is checked.',
      'items'       => [
        ['label' => 'Select all products', 'name' => 'select_all', 'indeterminate' => true],
      ],
    ],
    [
      'title' => 'Error',
      'items' => [
        [
          'label'    => 'I have checked these details',
          'name'     => 'details_checked',
          'required' => true,
          'error'    => 'Check the details, then tick the box.',
        ],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        ['label' => 'Unavailable option', 'name' => 'unavailable', 'disabled' => true],
        ['label' => 'Always included', 'name' => 'included', 'checked' => true, 'disabled' => true],
      ],
    ],
  ],
  'related'       => ['fieldset', 'radio', 'switch', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. The whole label is clickable.'],
    ['name', 'string', "''", 'Field name. Use name[] with a unique id for several checkboxes.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'string', "'1'", 'Value sent when checked.'],
    ['checked', 'bool', 'false', 'Starts checked.'],
    ['indeterminate', 'bool', 'false', 'Starts partly checked. Later, set control.indeterminate in your script.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['disabled', 'bool', 'false', 'Disables the checkbox.'],
    ['variant', 'string', "'default'", 'default or card.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the control. data-error sets the message form shows.'],
  ],
];
