<?php

return [
  'title'         => 'Input OTP',
  'description'   => 'Field for a short code that someone receives by email, text message or an app.',
  'demo'          => [
    'items' => [['label' => 'Verification code', 'name' => 'demo_code', 'hint' => 'We sent it to your email.', 'class' => 'max-w-80']],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('input-otp', [
  'label'      => 'Verification code',
  'name'       => 'code',
  'hint'       => 'We sent it to your email.',
  'required'   => true,
  'attributes' => ['data-error' => 'Enter all 6 digits.'],
]); ?>
CODE,
    'notes' => [
      'Use it for codes of four to eight digits. For a code with letters, use Input.',
      'Say where the code was sent, and offer a way to send it again.',
      'Keep a button to continue. Do not send the form by itself after the last digit, so people can check the code.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['input-otp', 'Field with a label, hint and error.'],
    'parts' => [
      ['control', 'One native input on top of the boxes.'],
      ['slot', 'Box that shows one digit. The next one has the focus look.'],
      ['separator', 'Optional line between groups of digits.'],
    ],
  ],
  'accessibility' => [
    'It is one text field, so screen readers read one label and one value, not six fields.',
    'A code pasted with spaces or dashes works. Only the digits stay.',
    'Phones show the number keyboard and can fill in a code from a message.',
    'Without JavaScript it is a normal field.',
  ],
  'examples'      => [
    [
      'title' => 'Groups',
      'description' => 'A line after every three digits makes a code easier to compare.',
      'items' => [['label' => 'Code from your app', 'name' => 'app_code', 'group' => 3, 'value' => '4821', 'class' => 'max-w-80']],
    ],
    [
      'title' => 'Four digits',
      'items' => [['label' => 'PIN', 'name' => 'pin_code', 'length' => 4, 'class' => 'max-w-48']],
    ],
    [
      'title' => 'Error',
      'items' => [
        [
          'label' => 'Verification code',
          'name'  => 'wrong_code',
          'value' => '128904',
          'error' => 'This code has expired. Ask for a new one.',
          'class' => 'max-w-80',
        ],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [['label' => 'Verification code', 'name' => 'disabled_code', 'disabled' => true, 'class' => 'max-w-80']],
    ],
  ],
  'related'       => ['input', 'input-password', 'form'],
  'props'         => [
    ['label', 'string', "'Code'", 'Visible label.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'string', "''", 'Current value.'],
    ['length', 'int', '6', 'Number of digits.'],
    ['group', 'int', '0', 'Puts a line after every so many digits. 0 for none.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the input. data-error sets the message form shows.'],
  ],
];
