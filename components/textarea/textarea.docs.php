<?php

return [
  'title'         => 'Textarea',
  'description'   => 'Form field for text longer than one line.',
  'demo'          => [
    'items' => [
      [
        'label' => 'Reason for visit',
        'name'  => 'demo_reason',
        'class' => 'max-w-narrow',
        'rows'  => 3,
        'hint'  => 'One or two sentences are enough.',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('textarea', [
  'label'      => 'Notes',
  'name'       => 'notes',
  'rows'       => 6,
  'value'      => $notes,
  'attributes' => ['maxlength' => '500'],
]); ?>
CODE,
    'notes' => [
      'Use a hint to say what to include and how much.',
      'People can make it taller, but not wider.',
      'For one line of text, use input.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['textarea', 'A field with one control.'],
    'parts' => [
      ['label', 'Shows “(required)” when the field is required.'],
      ['control', 'Native <textarea>.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'The label is tied to the control, so clicking it moves focus there.',
    'Screen readers read the hint first, then the error. An error also sets aria-invalid.',
    'Enter adds a line and does not send the form.',
    'On touch screens the text is 16px, so iOS does not zoom in.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        ['label' => 'Notes', 'name' => 'notes', 'hint' => 'Include anything we should know before the visit.'],
      ],
    ],
    [
      'title' => 'Error',
      'items' => [
        ['label' => 'Reason', 'name' => 'reason', 'rows' => 3, 'required' => true, 'error' => 'Enter a reason.'],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        ['label' => 'Comments', 'name' => 'comments', 'value' => 'Sample text', 'rows' => 2, 'disabled' => true],
      ],
    ],
  ],
  'related'       => ['input', 'field', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'string', "''", 'Current value.'],
    ['rows', 'int', '4', 'Visible lines. Match the length of a typical answer.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['readonly', 'bool', 'false', 'Shows the value without letting people change it.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the control. data-error sets the message form shows.'],
  ],
];
