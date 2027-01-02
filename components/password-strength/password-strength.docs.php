<?php
return [
  'title'         => 'Password Strength',
  'description'   => 'A new password field with a live estimate and a checklist of requirements.',
  'demo'          => [
    'items' => [[
      'name'     => 'demo_strength',
      'rules'    => ['letter', 'number'],
      'required' => true,
      'class'    => 'max-w-narrow',
    ]],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('password-strength', [
  'name'     => 'password',
  'minimum'  => 15,
  'required' => true,
]); ?>
CODE,
    'notes' => [
      'Use this for registration or a password change. Use Input Password alone for returning users.',
      'Start with length alone. Only add character rules if the application already requires them.',
      'The meter estimates strength from length, repetition and a few common patterns. It cannot detect leaked passwords.',
      'Only the checklist and required affect validity. Enforce your policy on the server as well.',
      'The field allows paste and password managers. Never put a real password in sample data.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['password-strength', 'Input Password with feedback underneath.'],
    'parts' => [
      ['track', 'Four segments and a text rating.'],
      ['requirements', 'The same rules drive the checklist and the HTML pattern.'],
    ],
  ],
  'accessibility' => [
    'The status announces changes without reading out the password. A check mark identifies each completed rule.',
    'Tab reaches the Show password button. Enter or Space toggles visibility.',
    'Without JavaScript the rules stay visible and the browser can still check the pattern.',
  ],
  'examples'      => [
    [
      'title'       => 'Passphrase',
      'description' => 'Try a phrase with spaces. A single length rule leaves room for different writing systems.',
      'items'       => [[
        'name'  => 'strength_phrase',
        'hint'  => 'Try several unrelated words.',
        'class' => 'max-w-narrow',
      ]],
    ],
    [
      'title'       => 'Existing password policy',
      'description' => 'Use only the requirements your service checks. Edit the sample to see each rule change.',
      'items'       => [[
        'name'    => 'strength_policy',
        'value'   => 'Sample text 42',
        'minimum' => 12,
        'rules'   => ['upper', 'lower', 'number', 'symbol'],
        'class'   => 'max-w-narrow',
      ]],
    ],
    [
      'title'       => 'Server error',
      'description' => 'Show the reason a password was rejected even when the visible rules are met.',
      'items'       => [[
        'name'  => 'strength_error',
        'error' => 'You used this password before. Choose a different one.',
        'class' => 'max-w-narrow',
      ]],
    ],
  ],
  'related'       => ['input-password', 'form', 'field'],
  'props'         => [
    ['name', 'string', 'required', 'Field name and default ID.'],
    ['id', 'string', 'name', 'Unique field ID. Also names the checklist.'],
    ['label', 'string', "'New password'", 'Visible field label.'],
    ['minimum', 'int', '15', 'Minimum length in Unicode code points.'],
    ['rules', 'array', '[]', 'Optional letter, upper, lower, number and symbol checks.'],
    ['required', 'bool', 'false', 'Require a value.'],
    ['hint, error', 'string', "''", 'Help or validation message passed to Input Password.'],
    ['disabled, readonly', 'bool', 'false', 'Input Password states.'],
    ['class', 'string', "''", 'Extra classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra input attributes. The component sets pattern and uses new-password.'],
  ],
];
