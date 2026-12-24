<?php

// The same look as input, for controls that have no component of their own.
$date_classes = class_names('h-control-md px-field-x pointer-coarse:h-control-lg', require __DIR__ . '/control-classes.php');

return [
  'title'         => 'Field',
  'description'   => 'Label, hint and error around one control. Every form component uses the same parts.',
  'demo'          => [
    'items' => [
      [
        'label'   => 'Date',
        'id'      => 'demo_date',
        'class'   => 'max-w-narrow',
        'hint'    => 'Choose a weekday.',
        'content' => '<input class="' . e($date_classes) . '" id="demo_date" name="demo_date" type="date" aria-describedby="demo_date-hint">',
      ],
    ],
    'code'  => <<<'CODE'
<?php
$control_classes = class_names(
  'h-control-md px-field-x pointer-coarse:h-control-lg',
  require APP_ROOT . '/components/field/control-classes.php'
);

component('field', [
  'label'   => 'Date',
  'id'      => 'demo_date',
  'class'   => 'max-w-narrow',
  'hint'    => 'Choose a weekday.',
  'content' => '<input class="' . e($control_classes) . '" id="demo_date" name="demo_date" type="date" aria-describedby="demo_date-hint">',
]);
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php
// Inside a new component. field_attributes() sets the ID, name, states and ARIA links.
component('field', [
  'label'    => $props['label'],
  'id'       => field_id($props),
  'content'  => '<input class="' . e($control_classes) . '"' . attributes(field_attributes($props)) . '>',
  'hint'     => $props['hint'],
  'error'    => $props['error'],
  'required' => $props['required'],
]);
CODE,
    'notes' => [
      'On a page, use input, select, textarea or slider. They already include a field.',
      'Use field itself only for a control without its own component. Its look is in components/field/control-classes.php.',
      'Put a format or a limit in the hint. It stays visible while people type and while they fix an error.',
      'Write errors that say how to fix the problem. Show them only while the value is wrong.',
      'A disabled control sends nothing with the form. To show a value that is still sent, use readonly on input or textarea.',
      'Search fields use the clear button of the browser, styled in components/field/field.css. Firefox may not show one.',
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
    'The control needs aria-describedby for the hint and error, and aria-invalid for an error. field_attributes() adds both.',
    'Screen readers read the hint first, then the error.',
    '“(required)” is written out, so it does not depend on color or a symbol.',
    'In a row, the hint moves under the label and the error stays under the control. Both are still read with it.',
  ],
  'examples'      => [
    [
      'title'       => 'Input',
      'description' => 'One line of text. The hint says what the value is for.',
      'component'   => 'input',
      'items'       => [
        [
          'label'      => 'Email',
          'name'       => 'field_email',
          'type'       => 'email',
          'class'      => 'max-w-narrow',
          'hint'       => 'We send the confirmation here.',
          'attributes' => ['autocomplete' => 'email'],
        ],
      ],
    ],
    [
      'title'       => 'Invalid',
      'description' => 'The border and the message change together. The hint stays.',
      'component'   => 'input',
      'items'       => [
        [
          'label'    => 'Phone number',
          'name'     => 'field_phone',
          'type'     => 'tel',
          'value'    => '012',
          'class'    => 'max-w-narrow',
          'hint'     => 'Include the area code.',
          'error'    => 'Enter a full phone number.',
          'required' => true,
        ],
      ],
    ],
    [
      'title'       => 'Textarea',
      'description' => 'More than one line. Say how much to write.',
      'component'   => 'textarea',
      'items'       => [
        [
          'label' => 'Feedback',
          'name'  => 'field_feedback',
          'rows'  => 3,
          'class' => 'max-w-narrow',
          'hint'  => 'One or two sentences are enough.',
        ],
      ],
    ],
    [
      'title'       => 'Select',
      'description' => 'One option from a longer list.',
      'component'   => 'select',
      'items'       => [
        [
          'label'       => 'Department',
          'name'        => 'field_department',
          'class'       => 'max-w-narrow',
          'placeholder' => 'Choose a department',
          'options'     => ['design' => 'Design', 'finance' => 'Finance', 'sales' => 'Sales', 'support' => 'Support'],
        ],
      ],
    ],
    [
      'title'       => 'Slider',
      'description' => 'An approximate number in a range.',
      'component'   => 'slider',
      'items'       => [
        ['label' => 'Volume', 'name' => 'field_volume', 'class' => 'max-w-narrow', 'value' => 40, 'unit' => '%'],
      ],
    ],
    [
      'title'       => 'Fieldset',
      'description' => 'Several fields that answer one question together.',
      'component'   => 'fieldset',
      'items'       => [
        [
          'legend'  => 'Address',
          'id'      => 'field_address',
          'class'   => 'max-w-narrow',
          'content' => component_html('field-group', [
            'content' => component_html('input', ['label' => 'Street', 'name' => 'field_street'])
              . component_html('input', ['label' => 'City', 'name' => 'field_city']),
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('fieldset', [
  'legend'  => 'Address',
  'id'      => 'field_address',
  'class'   => 'max-w-narrow',
  'content' => component_html('field-group', [
    'content' => component_html('input', ['label' => 'Street', 'name' => 'field_street'])
      . component_html('input', ['label' => 'City', 'name' => 'field_city']),
  ]),
]); ?>
CODE,
    ],
    [
      'title'       => 'Checkbox',
      'description' => 'One yes or no choice. The control comes before its label.',
      'component'   => 'checkbox',
      'items'       => [
        [
          'label' => 'Send me a copy',
          'name'  => 'field_copy',
          'class' => 'max-w-narrow',
          'hint'  => 'Goes to the email address above.',
        ],
      ],
    ],
    [
      'title'       => 'Radio',
      'description' => 'One option from a few. The legend asks the question.',
      'component'   => 'radio',
      'items'       => [
        [
          'legend'  => 'Contact by',
          'name'    => 'field_contact',
          'class'   => 'max-w-narrow',
          'options' => ['phone' => 'Phone', 'email' => 'Email'],
          'value'   => 'email',
        ],
      ],
    ],
    [
      'title'       => 'Switch',
      'description' => 'A setting that is on or off. The label comes before the control.',
      'component'   => 'switch',
      'items'       => [
        [
          'label'   => 'Email updates',
          'name'    => 'field_updates',
          'class'   => 'max-w-narrow',
          'hint'    => 'One email when something changes.',
          'checked' => true,
        ],
      ],
    ],
    [
      'title'       => 'Choice card',
      'description' => 'Options that need a short explanation. The whole card is clickable. Checkbox has the same variant.',
      'component'   => 'radio',
      'items'       => [
        [
          'legend'  => 'Who can see this',
          'name'    => 'field_visibility',
          'variant' => 'card',
          'class'   => 'max-w-narrow',
          'options' => [
            'private' => ['label' => 'Only me', 'description' => 'Nobody else can open it.'],
            'team'    => ['label' => 'My team', 'description' => 'Everyone in your team can open it.'],
          ],
          'value'   => 'private',
        ],
      ],
    ],
    [
      'title'       => 'Group',
      'description' => 'Even space between fields. A separator with “or” shows that one of them is enough.',
      'component'   => 'field-group',
      'items'       => [
        [
          'class'   => 'max-w-narrow',
          'content' => component_html('input', ['label' => 'Order number', 'name' => 'field_order'])
            . component_html('separator', ['label' => 'or'])
            . component_html('input', ['label' => 'Email', 'name' => 'field_order_email', 'type' => 'email']),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('field-group', [
  'class'   => 'max-w-narrow',
  'content' => component_html('input', ['label' => 'Order number', 'name' => 'field_order'])
    . component_html('separator', ['label' => 'or'])
    . component_html('input', ['label' => 'Email', 'name' => 'field_order_email', 'type' => 'email']),
]); ?>
CODE,
    ],
    [
      'title'       => 'Horizontal',
      'description' => 'Always a row. Use it only where the space is always wide enough.',
      'component'   => 'input',
      'items'       => [
        [
          'label'       => 'Job title',
          'name'        => 'field_job_title',
          'orientation' => 'horizontal',
          'class'       => 'max-w-medium',
          'hint'        => 'Shown under your name.',
        ],
      ],
    ],
    [
      'title'       => 'Responsive',
      'description' => 'A column in a narrow group, and a row once the group is 448px wide. It needs a field group around it.',
      'component'   => 'field-group',
      'items'       => [
        [
          'class'   => 'max-w-medium',
          'content' => component_html('input', ['label' => 'Display name', 'name' => 'field_display_name', 'hint' => 'Shown to your team.', 'orientation' => 'responsive'])
            . component_html('textarea', ['label' => 'About you', 'name' => 'field_about', 'rows' => 3, 'hint' => 'One or two sentences are enough.', 'orientation' => 'responsive']),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('field-group', [
  'class'   => 'max-w-medium',
  'content' => component_html('input', ['label' => 'Display name', 'name' => 'field_display_name', 'hint' => 'Shown to your team.', 'orientation' => 'responsive'])
    . component_html('textarea', ['label' => 'About you', 'name' => 'field_about', 'rows' => 3, 'hint' => 'One or two sentences are enough.', 'orientation' => 'responsive']),
]); ?>
CODE,
    ],
    [
      'title'       => 'File',
      'description' => 'Say which files you accept before people choose one.',
      'component'   => 'input',
      'items'       => [
        [
          'label'      => 'Upload a file',
          'name'       => 'field_file',
          'type'       => 'file',
          'class'      => 'max-w-narrow',
          'hint'       => 'PDF or JPG, up to 5 MB.',
          'attributes' => ['accept' => '.pdf,.jpg,.jpeg'],
        ],
      ],
    ],
  ],
  'related'       => ['field-group', 'fieldset', 'form', 'input'],
  'props'         => [
    ['label', 'string', "''", 'Visible label.'],
    ['id', 'string', "''", 'ID of the control inside.'],
    ['content', 'HTML string', "''", 'Raw HTML of the control. Escape dynamic values with e() first.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. It shows the text only; set aria-invalid on the control too.'],
    ['required', 'bool', 'false', 'Adds “(required)” to the label. Set required on the control too.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
  ],
];
