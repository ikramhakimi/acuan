<?php

return [
  'title'         => 'Form',
  'description'   => 'Fields and actions with one error summary. See Foundations, Forms for the rules.',
  'demo'          => [
    'items' => [
      [
        'method'  => 'get',
        'class'   => 'max-w-narrow',
        'content' => component_html('input', [
          'label'      => 'Full name',
          'name'       => 'demo_name',
          'required'   => true,
          'attributes' => ['data-error' => 'Enter your full name.'],
        ]),
        'actions' => [
          ['label' => 'Send Request', 'type' => 'submit'],
        ],
      ],
    ],
    'code'  => <<<'CODE'
<?php component('form', [
  'method'  => 'get',
  'class'   => 'max-w-narrow',
  'content' => component_html('input', [
    'label'      => 'Full name',
    'name'       => 'demo_name',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter your full name.'],
  ]),
  'actions' => [
    ['label' => 'Send Request', 'type' => 'submit'],
  ],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php ob_start(); ?>
<?php component('input', ['label' => 'Full name', 'name' => 'full_name', 'required' => true]); ?>
<?php component('textarea', ['label' => 'Notes', 'name' => 'notes']); ?>
<?php component('form', [
  'action'  => url('dashboard'),
  'content' => ob_get_clean(),
  'actions' => [
    ['label' => 'Save Changes', 'type' => 'submit'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'href' => url('dashboard')],
  ],
]); ?>
CODE,
    'notes' => [
      'Rules come from HTML attributes, such as required and type.',
      'Set data-error on a control to replace the browser’s own message. A message set with setCustomValidity comes first.',
      'Always check the data again on the server.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['form', 'Native <form>.'],
    'parts' => [
      ['summary', 'Hidden until there are errors. Links to each field.'],
      ['content', 'The fields, as raw HTML.'],
      ['actions', 'Row of buttons.'],
    ],
  ],
  'accessibility' => [
    'When a form with errors is sent, focus moves to the summary.',
    'Each summary link goes to its field, and the field shows the same message.',
    'A field with an error is checked again on every change, not before the first send.',
    'Without JavaScript, the browser checks the fields instead.',
  ],
  'examples'      => [
    [
      'title'       => 'Validation',
      'description' => 'Send it empty to see the summary and field errors. A valid form reloads this page.',
      'items'       => [
        [
          'method'  => 'get',
          'class'   => 'max-w-narrow',
          'content' => component_html('input', [
            'label'      => 'Email',
            'name'       => 'form_email',
            'type'       => 'email',
            'required'   => true,
            'attributes' => ['data-error' => 'Enter an email address, such as name@example.com.'],
          ]),
          'actions' => [
            ['label' => 'Send', 'type' => 'submit'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'method'  => 'get',
  'class'   => 'max-w-narrow',
  'content' => component_html('input', [
    'label'      => 'Email',
    'name'       => 'form_email',
    'type'       => 'email',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter an email address, such as name@example.com.'],
  ]),
  'actions' => [
    ['label' => 'Send', 'type' => 'submit'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Errors from the server',
      'description' => 'Set the same message on the field and in errors.',
      'items'       => [
        [
          'method'  => 'get',
          'class'   => 'max-w-narrow',
          'errors'  => ['form_phone' => 'Enter a full phone number.'],
          'content' => component_html('input', [
            'label' => 'Phone number',
            'name'  => 'form_phone',
            'type'  => 'tel',
            'value' => '012',
            'error' => 'Enter a full phone number.',
          ]),
          'actions' => [
            ['label' => 'Save Changes', 'type' => 'submit'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'method'  => 'get',
  'class'   => 'max-w-narrow',
  'errors'  => ['form_phone' => 'Enter a full phone number.'],
  'content' => component_html('input', [
    'label' => 'Phone number',
    'name'  => 'form_phone',
    'type'  => 'tel',
    'value' => '012',
    'error' => 'Enter a full phone number.',
  ]),
  'actions' => [
    ['label' => 'Save Changes', 'type' => 'submit'],
  ],
]); ?>
CODE,
    ],
  ],
  'related'       => ['input', 'fieldset', 'button'],
  'props'         => [
    ['content', 'HTML string', "''", 'Raw HTML of the fields, usually from component_html().'],
    ['actions', 'array', '[]', 'List of button props. Put the submit button first.'],
    ['action', 'string', "''", 'URL that receives the form. Empty means the current page.'],
    ['method', 'string', "'post'", 'post or get.'],
    ['errors', 'array', '[]', 'Field ID => message, for errors from the server.'],
    ['class', 'string', "''", 'Extra layout classes, such as max-w-narrow.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the form.'],
  ],
];
