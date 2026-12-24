<?php

return [
  'title'         => 'Input Password',
  'description'   => 'Password field that shows asterisks, with a button to show the text.',
  'demo'          => [
    'items' => [
      [
        'label' => 'Password',
        'name'  => 'demo_password',
        'value' => 'sample-only',
        'class' => 'max-w-narrow',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('input-password', [
  'label'    => 'Password',
  'name'     => 'password',
  'required' => true,
]); ?>
CODE,
    'notes' => [
      'Use it for passwords and other secrets, such as an API key.',
      'Set autocomplete to new-password when people choose a password, so password managers can suggest one.',
      'Say the password rules in the hint, before people type.',
      'Do not print a saved password in value. Anyone can read it in the page source.',
      'Let people paste. Password managers need it.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['input-password', 'An input group with a password control.'],
    'parts' => [
      ['control', 'Native <input type="password">. It becomes a text input while the password is shown.'],
      ['toggle', 'Button that shows or hides the password.'],
      ['hint, error', 'Below the box, as in every field.'],
    ],
  ],
  'accessibility' => [
    'It is a real password field, so screen readers do not read out the characters while they are hidden.',
    'The button keeps one name, “Show password”, and is announced as pressed or not pressed.',
    'Tab goes from the field to the button. Enter and Space press it.',
    'A click on the button leaves focus and the cursor in the field.',
    'The password is hidden again when the form is sent or reset, and when the page is left.',
  ],
  'examples'      => [
    [
      'title'       => 'New password',
      'description' => 'For sign-up and password changes. The hint gives the rule, and minlength checks it.',
      'items'       => [
        [
          'label'        => 'New password',
          'name'         => 'password_new',
          'autocomplete' => 'new-password',
          'required'     => true,
          'class'        => 'max-w-narrow',
          'hint'         => 'At least 12 characters.',
          'attributes'   => ['minlength' => 12, 'data-error' => 'Enter at least 12 characters.'],
        ],
      ],
    ],
    [
      'title'       => 'Other secrets',
      'description' => 'Turn autocomplete off, and name the button after the secret.',
      'items'       => [
        [
          'label'        => 'API key',
          'name'         => 'password_api_key',
          'value'        => 'sample-key-001',
          'autocomplete' => 'off',
          'toggle_label' => 'Show API key',
          'class'        => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Error',
      'description' => 'After a failed sign-in, do not say which of the two is wrong.',
      'items'       => [
        [
          'label'    => 'Password',
          'name'     => 'password_error',
          'required' => true,
          'class'    => 'max-w-narrow',
          'error'    => 'The email or password is wrong. Try again.',
        ],
      ],
    ],
    [
      'title'       => 'Read-only',
      'description' => 'The value can be shown and copied, but not changed.',
      'items'       => [
        [
          'label'        => 'Recovery code',
          'name'         => 'password_recovery',
          'value'        => 'SAMPLE-001',
          'autocomplete' => 'off',
          'toggle_label' => 'Show recovery code',
          'readonly'     => true,
          'class'        => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'The button is disabled too. Say why in the hint.',
      'items'       => [
        [
          'label'    => 'Password',
          'name'     => 'password_disabled',
          'value'    => 'sample-only',
          'disabled' => true,
          'class'    => 'max-w-narrow',
          'hint'     => 'You sign in with your company account.',
        ],
      ],
    ],
  ],
  'related'       => ['input', 'input-group', 'field', 'form'],
  'props'         => [
    ['label', 'string', "'Password'", 'Visible label.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'string', "''", 'Current value. Leave it empty for a saved password.'],
    ['autocomplete', 'string', "'current-password'", 'current-password to sign in, new-password to choose one, or off.'],
    ['toggle_label', 'string', "'Show password'", 'Name of the button for screen readers.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['readonly', 'bool', 'false', 'Shows the value without letting people change it. The button still works.'],
    ['disabled', 'bool', 'false', 'Disables the control and the button.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the input. data-error sets the message form shows.'],
  ],
];
