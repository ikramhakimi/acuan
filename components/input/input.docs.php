<?php

return [
  'title'         => 'Input',
  'description'   => 'Single-line form field with a label, optional hint and error message.',
  'demo'          => [
    'items' => [
      [
        'label'      => 'Email',
        'name'       => 'demo_email',
        'type'       => 'email',
        'class'      => 'max-w-narrow',
        'hint'       => 'We send the booking confirmation here.',
        'attributes' => ['autocomplete' => 'email'],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('input', [
  'label'      => 'Phone number',
  'name'       => 'phone',
  'type'       => 'tel',
  'required'   => true,
  'attributes' => [
    'autocomplete' => 'tel',
    'data-error'   => 'Enter a full phone number.',
  ],
]); ?>
CODE,
    'notes' => [
      'Set type, so phones show the right keyboard.',
      'Set autocomplete for personal details, so browsers can fill them in.',
      'For more than one line, use textarea.',
      'A form with a file needs method post and enctype="multipart/form-data" in its attributes.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['input', 'A field with one control.'],
    'parts' => [
      ['label', 'Shows “(required)” when the field is required.'],
      ['control', 'Native <input>.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'The label is tied to the control, so clicking it moves focus there.',
    'Screen readers read the hint first, then the error. An error also sets aria-invalid.',
    'On touch screens the control is 44px high with 16px text, so iOS does not zoom in.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        ['label' => 'Full name', 'name' => 'full_name', 'attributes' => ['autocomplete' => 'name']],
      ],
    ],
    [
      'title'       => 'Hint',
      'description' => 'Use a hint for format or context. Do not put it in a placeholder.',
      'items'       => [
        [
          'label'    => 'Email',
          'name'     => 'email',
          'type'     => 'email',
          'hint'     => 'We send the booking confirmation here.',
          'required' => true,
        ],
      ],
    ],
    [
      'title'       => 'Error',
      'description' => 'Say what is wrong and how to fix it.',
      'items'       => [
        [
          'label' => 'Phone number',
          'name'  => 'phone',
          'type'  => 'tel',
          'value' => '012',
          'error' => 'Enter a full phone number, including the area code.',
        ],
      ],
    ],
    [
      'title'       => 'File',
      'description' => 'Say which files you accept and how large they can be. Check both again on the server.',
      'items'       => [
        [
          'label'      => 'Upload a file',
          'name'       => 'upload',
          'type'       => 'file',
          'hint'       => 'PDF or JPG, up to 5 MB.',
          'attributes' => ['accept' => '.pdf,.jpg,.jpeg'],
        ],
      ],
    ],
    [
      'title'       => 'Read-only',
      'description' => 'The value can be read, copied and sent, but not changed.',
      'items'       => [
        ['label' => 'Booking number', 'name' => 'booking_number', 'value' => 'SAMPLE-001', 'readonly' => true],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        ['label' => 'Reference number', 'name' => 'reference', 'value' => 'REF-001', 'disabled' => true],
      ],
    ],
  ],
  'related'       => ['input-group', 'input-number', 'input-password', 'file-upload', 'textarea', 'select', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Always set one.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['type', 'string', "'text'", 'Any single-line HTML input type.'],
    ['value', 'string', "''", 'Current value. Ignored for a file.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['readonly', 'bool', 'false', 'Shows the value without letting people change it. Browsers ignore it for a file.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the input. data-error sets the message form shows.'],
  ],
];
