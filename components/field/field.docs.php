<?php

return [
  'title'         => 'Field',
  'description'   => 'Label, hint and error around one control. Use it to build new field components.',
  'demo'          => [
    'items' => [
      [
        'label'   => 'Date',
        'id'      => 'demo_date',
        'class'   => 'max-w-narrow',
        'hint'    => 'Sample control. Not styled yet.',
        'content' => '<input class="w-full" id="demo_date" type="date" aria-describedby="demo_date-hint">',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php // Inside a new component. field_attributes() sets the ID, name, states and ARIA links. ?>
<?php component('field', [
  'label'    => $props['label'],
  'id'       => field_id($props),
  'content'  => '<input type="date"' . attributes(field_attributes($props)) . '>',
  'hint'     => $props['hint'],
  'error'    => $props['error'],
  'required' => $props['required'],
]); ?>
CODE,
    'notes' => [
      'On a page, use input, select or textarea. They already include a field.',
      'For the shared look of a control, use components/field/control-classes.php.',
      'For a group of controls with one question, use fieldset.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['field', 'Wrapper around one control.'],
    'parts' => [
      ['label', 'Shows “(required)” when the field is required.'],
      ['content', 'The control, as raw HTML.'],
      ['hint', 'Optional help text.'],
      ['error', 'Hidden until there is an error.'],
    ],
  ],
  'accessibility' => [
    'The label only works when the control has the same id as the field.',
    'The control needs aria-describedby for the hint and error. field_attributes() adds it.',
    '“(required)” is written out, so it does not depend on color or a symbol.',
  ],
  'examples'      => [
    [
      'title'       => 'Custom control',
      'description' => 'input, select and textarea already use this. Give the control the same ID as the field.',
      'items'       => [
        [
          'label'   => 'Upload a file',
          'id'      => 'sample_file',
          'hint'    => 'Sample control. Not styled yet.',
          'content' => '<input class="w-full" id="sample_file" type="file" aria-describedby="sample_file-hint">',
        ],
      ],
    ],
  ],
  'related'       => ['input', 'fieldset', 'form'],
  'props'         => [
    ['label', 'string', "''", 'Visible label.'],
    ['id', 'string', "''", 'ID of the control inside.'],
    ['content', 'HTML string', "''", 'Raw HTML of the control. Escape dynamic values with e() first.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
  ],
];
