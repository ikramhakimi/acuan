<?php

return [
  'title'         => 'Fieldset',
  'description'   => 'Names a group of related choices or fields.',
  'demo'          => [
    'items' => [
      [
        'legend'  => 'Reminders',
        'id'      => 'demo-reminders',
        'class'   => 'max-w-narrow',
        'content' => component_html('checkbox', ['label' => 'Email', 'name' => 'demo_reminders[]', 'id' => 'demo-reminders-email', 'value' => 'email'])
          . component_html('checkbox', ['label' => 'Text message', 'name' => 'demo_reminders[]', 'id' => 'demo-reminders-text', 'value' => 'text']),
      ],
    ],
    'code'  => <<<'CODE'
<?php component('fieldset', [
  'legend'  => 'Reminders',
  'id'      => 'demo-reminders',
  'class'   => 'max-w-narrow',
  'content' => component_html('checkbox', ['label' => 'Email', 'name' => 'demo_reminders[]', 'id' => 'demo-reminders-email', 'value' => 'email'])
    . component_html('checkbox', ['label' => 'Text message', 'name' => 'demo_reminders[]', 'id' => 'demo-reminders-text', 'value' => 'text']),
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php ob_start(); ?>
<?php component('input', ['label' => 'Street', 'name' => 'street']); ?>
<?php component('input', ['label' => 'City', 'name' => 'city']); ?>
<?php component('fieldset', [
  'legend'  => 'Address',
  'id'      => 'address',
  'content' => ob_get_clean(),
]); ?>
CODE,
    'notes' => [
      'Write the legend as a question or a short name.',
      'Radio has a fieldset built in, so do not add another.',
      'HTML has no rule for “choose at least one”. Check that on the server.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['fieldset', 'Native <fieldset>.'],
    'parts' => [
      ['legend', 'Name of the group. Shows “(required)” when set.'],
      ['content', 'The controls, as raw HTML.'],
      ['hint', 'Optional help text for the group.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'Screen readers read the legend when focus enters the group.',
    'The hint and error are linked to the group with aria-describedby.',
    'required adds the text only. It does not stop the form.',
  ],
  'examples'      => [
    [
      'title'       => 'Several checkboxes',
      'description' => 'Give each checkbox its own ID, and share the name with [] at the end.',
      'items'       => [
        [
          'legend'  => 'Available days',
          'id'      => 'days',
          'hint'    => 'Choose any that suit you.',
          'content' => component_html('checkbox', ['label' => 'Monday', 'name' => 'days[]', 'id' => 'days-mon', 'value' => 'mon'])
            . component_html('checkbox', ['label' => 'Tuesday', 'name' => 'days[]', 'id' => 'days-tue', 'value' => 'tue']),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('fieldset', [
  'legend'  => 'Available days',
  'id'      => 'days',
  'hint'    => 'Choose any that suit you.',
  'content' => component_html('checkbox', ['label' => 'Monday', 'name' => 'days[]', 'id' => 'days-mon', 'value' => 'mon'])
    . component_html('checkbox', ['label' => 'Tuesday', 'name' => 'days[]', 'id' => 'days-tue', 'value' => 'tue']),
]); ?>
CODE,
    ],
  ],
  'related'       => ['checkbox', 'radio', 'field'],
  'props'         => [
    ['legend', 'string', "''", 'Name of the group.'],
    ['legend_hidden', 'bool', 'false', 'Hides the legend from view. Screen readers still read it.'],
    ['id', 'string', "''", 'Unique prefix for the hint and error IDs.'],
    ['content', 'HTML string', "''", 'Raw HTML, usually from component_html().'],
    ['hint', 'string', "''", 'Help text below the group.'],
    ['error', 'string', "''", 'Error message for the whole group.'],
    ['required', 'bool', 'false', 'Marks the group as required. It does not check the answer.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the fieldset.'],
  ],
];
