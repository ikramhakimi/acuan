<?php

return [
  'title'         => 'Switch',
  'description'   => 'Turns one setting on or off.',
  'demo'          => [
    'items' => [
      [
        'label'   => 'Email updates',
        'name'    => 'demo_updates',
        'class'   => 'max-w-narrow',
        'hint'    => 'One email when something changes.',
        'checked' => true,
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('switch', [
  'label'   => 'Email updates',
  'name'    => 'email_updates',
  'hint'    => 'One email when something changes.',
  'checked' => $email_updates,
]); ?>
CODE,
    'notes' => [
      'Use it for a setting that is either on or off.',
      'To agree to something, or to choose several options, use checkbox.',
      'Name the setting, not the action: “Email updates”, not “Turn on email updates”.',
      'A switch that is off sends nothing with the form.',
      'It does not save by itself. Put it in a form, or save the change with your own code.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['switch', 'Wrapper around one setting.'],
    'parts' => [
      ['label', 'Holds the text and the switch. All of it is clickable.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'It is a native checkbox with role="switch", so screen readers say “on” or “off”. Space changes it.',
    'The position of the thumb shows the state, so it does not depend on color.',
    'Keep the label the same in both states.',
    'On touch screens the label is at least 44px high. With reduced motion the thumb does not slide.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        ['label' => 'Show archived items', 'name' => 'show_archived', 'class' => 'max-w-narrow'],
        ['label' => 'Weekly summary', 'name' => 'weekly_summary', 'class' => 'max-w-narrow', 'checked' => true],
      ],
    ],
    [
      'title'       => 'Error',
      'description' => 'For a problem the server reports, such as a setting that could not be saved.',
      'items'       => [
        [
          'label' => 'Share with the team',
          'name'  => 'share_team',
          'class' => 'max-w-narrow',
          'error' => 'Add a team member first, then turn this on.',
        ],
      ],
    ],
    [
      'title' => 'Disabled',
      'items' => [
        ['label' => 'Unavailable setting', 'name' => 'setting_off', 'class' => 'max-w-narrow', 'disabled' => true],
        [
          'label'    => 'Always on',
          'name'     => 'setting_on',
          'class'    => 'max-w-narrow',
          'checked'  => true,
          'disabled' => true,
        ],
      ],
    ],
  ],
  'related'       => ['checkbox', 'radio', 'field'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. The whole label is clickable.'],
    ['name', 'string', "''", 'Field name.'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'string', "'1'", 'Value sent when on.'],
    ['checked', 'bool', 'false', 'Starts on.'],
    ['hint', 'string', "''", 'Help text below the label.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['disabled', 'bool', 'false', 'Disables the switch.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the control.'],
  ],
];
