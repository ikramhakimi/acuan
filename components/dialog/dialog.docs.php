<?php

$close_actions = [
  ['label' => 'Continue', 'class' => 'js-dialog-close'],
  ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
];

$size_texts = [
  'sm'   => ['Small', '448px wide. For one question with two answers.'],
  'md'   => ['Medium', '512px wide. The default, for most decisions and short forms.'],
  'lg'   => ['Large', '672px wide. For a longer form or a summary.'],
  'xl'   => ['Extra large', '896px wide. For a table or a side-by-side comparison.'],
  'full' => ['Full screen', 'Fills the screen. For one focused task that needs the space.'],
];

$size_items = [];
foreach ($size_texts as $size => [$size_title, $size_description]) {
  $size_items[] = [
    'id'          => 'size-' . $size . '-dialog',
    'title'       => $size_title,
    'description' => $size_description,
    'size'        => $size,
    'trigger'     => ['label' => ucwords($size_title), 'variant' => 'secondary'],
    'content'     => '<p>Sample content.</p>',
    'actions'     => $close_actions,
  ];
}

$contact_form = component_html('form', [
  'method'     => 'dialog',
  'attributes' => ['id' => 'contact-form'],
  'content'    => component_html('input', [
    'label'      => 'Full name',
    'name'       => 'dialog_name',
    'required'   => true,
    'attributes' => ['autofocus' => true, 'autocomplete' => 'off', 'data-error' => 'Enter your full name.'],
  ]) . component_html('input', [
    'label'      => 'Email',
    'name'       => 'dialog_email',
    'type'       => 'email',
    'required'   => true,
    'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter an email address, such as name@example.com.'],
  ]) . component_html('textarea', ['label' => 'Note', 'name' => 'dialog_note']),
]);

$request_tabs = component_html('tabs', [
  'id'    => 'dialog-request-tabs',
  'label' => 'Request',
  'tabs'  => [
    ['label' => 'Summary', 'content' => '<p class="pt-item">Sample summary.</p>'],
    ['label' => 'Contact', 'content' => '<p class="pt-item">Sample contact details.</p>'],
    ['label' => 'History', 'content' => '<p class="pt-item">Sample history.</p>'],
  ],
]);

$long_content = '';
for ($number = 1; $number <= 10; $number++) {
  $long_content .= '<div class="grid gap-tight"><h3 class="text-group-title text-strong">Section ' . $number . '</h3>'
    . '<p>Sample text. It is here to make the content taller than the screen, so you can see what scrolls.</p></div>';
}
$long_content = '<div class="grid gap-item">' . $long_content . '</div>';

return [
  'title'         => 'Dialog',
  'description'   => 'Modal for a short task or a decision that needs an answer first.',
  'demo'          => [
    'overlay' => true,
    'items'   => [
      [
        'id'          => 'demo-dialog-preview',
        'title'       => 'Send this request?',
        'description' => 'You can still change it later.',
        'content'     => '<p>We send a copy to the email address in your request.</p>',
        'actions'     => [
          ['label' => 'Send Request'],
          ['label' => 'Go Back', 'variant' => 'secondary'],
        ],
        'preview'     => true,
      ],
      [
        'id'          => 'demo-dialog',
        'title'       => 'Send this request?',
        'description' => 'You can still change it later.',
        'trigger'     => ['label' => 'Open This Dialog', 'variant' => 'secondary'],
        'content'     => '<p>We send a copy to the email address in your request.</p>',
        'actions'     => [
          ['label' => 'Send Request', 'class' => 'js-dialog-close'],
          ['label' => 'Go Back', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
        ],
      ],
    ],
    'code'    => <<<'CODE'
<?php component('dialog', [
  'id'          => 'demo-dialog',
  'title'       => 'Send this request?',
  'description' => 'You can still change it later.',
  'trigger'     => ['label' => 'Open This Dialog', 'variant' => 'secondary'],
  'content'     => '<p>We send a copy to the email address in your request.</p>',
  'actions'     => [
    ['label' => 'Send Request', 'class' => 'js-dialog-close'],
    ['label' => 'Go Back', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php // Opens from a button elsewhere on the page. ?>
<?php component('button', [
  'label'      => 'Discard',
  'variant'    => 'secondary',
  'class'      => 'js-dialog-open',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'discard-dialog'],
]); ?>

<?php component('dialog', [
  'id'      => 'discard-dialog',
  'title'   => 'Discard this request?',
  'actions' => [
    ['label' => 'Discard Request', 'variant' => 'danger', 'class' => 'js-dialog-close'],
    ['label' => 'Keep Editing', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it only when people must answer before they go on.',
      'Ask the question in the title, and answer it on the buttons.',
      'Put the main action first, as in a form.',
      'Do not open one when the page loads, or from inside another dialog.',
      'Put long forms and long reading on a page of their own.',
      'For details or a form that belongs to the page behind it, use drawer.',
      'For a list of actions, use menu. To enlarge an image or video, use lightbox.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['dialog', 'Native <dialog>, with an optional trigger button before it.'],
    'parts' => [
      ['header', 'Title, description and close button. Always in view.'],
      ['content', 'Optional raw HTML. The only part that scrolls.'],
      ['actions', 'Row of buttons. Always in view.'],
    ],
  ],
  'accessibility' => [
    'Focus stays inside while it is open, and returns to the opener when it closes.',
    'Focus starts on the close button. Add autofocus to a field or button to start there instead.',
    'Escape closes it. A click outside does not, unless you set close_on_backdrop.',
    'The title names the dialog, and the description is read with it.',
    'Content that scrolls can be focused, so the arrow keys scroll it.',
    'Movement is off when the device asks for reduced motion.',
  ],
  'examples'      => [
    [
      'title'       => 'Confirm an action',
      'description' => 'Name the action on the button. Add autofocus to the safe choice.',
      'items'       => [
        [
          'id'          => 'delete-dialog',
          'title'       => 'Delete this note?',
          'description' => 'You cannot undo this.',
          'trigger'     => ['label' => 'Delete Note', 'variant' => 'danger'],
          'actions'     => [
            ['label' => 'Delete Note', 'variant' => 'danger', 'class' => 'js-dialog-close'],
            [
              'label'      => 'Keep Note',
              'variant'    => 'secondary',
              'class'      => 'js-dialog-close',
              'attributes' => ['autofocus' => true],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Sizes',
      'description' => 'Each size is a maximum width. On a phone, all but full screen look the same.',
      'items'       => $size_items,
      'code'        => <<<'CODE'
<?php // size is sm, md, lg, xl or full. ?>
<?php component('dialog', [
  'id'      => 'summary-dialog',
  'title'   => 'Large',
  'size'    => 'lg',
  'trigger' => ['label' => 'Large', 'variant' => 'secondary'],
  'content' => '<p>Sample content.</p>',
  'actions' => [
    ['label' => 'Continue', 'class' => 'js-dialog-close'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'With a form',
      'description' => 'Give the form an ID, and link the submit button to it. It closes only when every field is valid.',
      'items'       => [
        [
          'id'      => 'contact-dialog',
          'title'   => 'Edit contact details',
          'trigger' => ['label' => 'Edit Contact Details', 'variant' => 'secondary'],
          'content' => $contact_form,
          'actions' => [
            ['label' => 'Save Details', 'type' => 'submit', 'attributes' => ['form' => 'contact-form']],
            ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php // The dialog method only closes the dialog. To save, use post and set an action. ?>
<?php component('dialog', [
  'id'      => 'contact-dialog',
  'title'   => 'Edit contact details',
  'trigger' => ['label' => 'Edit Contact Details', 'variant' => 'secondary'],
  'content' => component_html('form', [
    'method'     => 'dialog',
    'attributes' => ['id' => 'contact-form'],
    'content'    => component_html('input', [
      'label'      => 'Full name',
      'name'       => 'name',
      'required'   => true,
      'attributes' => ['autofocus' => true, 'data-error' => 'Enter your full name.'],
    ]),
  ]),
  'actions' => [
    ['label' => 'Save Details', 'type' => 'submit', 'attributes' => ['form' => 'contact-form']],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'With tabs',
      'description' => 'For a few short views of one subject.',
      'items'       => [
        [
          'id'      => 'request-dialog',
          'title'   => 'Request details',
          'trigger' => ['label' => 'View Request', 'variant' => 'secondary'],
          'content' => $request_tabs,
          'actions' => [
            ['label' => 'Done', 'class' => 'js-dialog-close'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('dialog', [
  'id'      => 'request-dialog',
  'title'   => 'Request details',
  'trigger' => ['label' => 'View Request', 'variant' => 'secondary'],
  'content' => component_html('tabs', [
    'id'    => 'dialog-request-tabs',
    'label' => 'Request',
    'tabs'  => [
      ['label' => 'Summary', 'content' => '<p class="pt-item">Sample summary.</p>'],
      ['label' => 'Contact', 'content' => '<p class="pt-item">Sample contact details.</p>'],
    ],
  ]),
  'actions' => [
    ['label' => 'Done', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Long content',
      'description' => 'The content scrolls between the title and the buttons. Lines appear when there is more to see.',
      'items'       => [
        [
          'id'      => 'long-dialog',
          'title'   => 'Read before you continue',
          'trigger' => ['label' => 'Open Long Content', 'variant' => 'secondary'],
          'content' => $long_content,
          'actions' => $close_actions,
        ],
      ],
      'code'        => <<<'CODE'
<?php component('dialog', [
  'id'      => 'long-dialog',
  'title'   => 'Read before you continue',
  'trigger' => ['label' => 'Open Long Content', 'variant' => 'secondary'],
  'content' => $long_content,
  'actions' => [
    ['label' => 'Continue', 'class' => 'js-dialog-close'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Close on an outside click',
      'description' => 'Only when there is nothing to lose. Leave it off for forms and decisions.',
      'items'       => [
        [
          'id'                => 'info-dialog',
          'title'             => 'About this request',
          'close_on_backdrop' => true,
          'trigger'           => ['label' => 'About This Request', 'variant' => 'secondary'],
          'content'           => '<p>Sample information. Click outside to close it.</p>',
        ],
      ],
    ],
  ],
  'related'       => ['drawer', 'lightbox', 'form', 'menu', 'button', 'alert'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['title', 'string', "''", 'Heading. Also names the dialog for screen readers.'],
    ['description', 'string', "''", 'Short text under the title.'],
    ['content', 'HTML string', "''", 'Raw HTML body. Escape dynamic values with e() first.'],
    ['actions', 'array', '[]', 'List of button props. Add the class js-dialog-close to close the dialog.'],
    ['trigger', 'array', '[]', 'Button props. To open it from elsewhere, use js-dialog-open and data-dialog.'],
    ['size', 'string', "'md'", 'sm (448px), md (512px), lg (672px), xl (896px) or full.'],
    ['padding', 'string', "'md'", 'sm (16px), md (20px) or lg (24px). The same steps as card. Also sets the gaps between the parts.'],
    ['close_on_backdrop', 'bool', 'false', 'Closes the dialog on a click outside it.'],
    ['preview', 'bool', 'false', 'Shows the panel in the page, not as a dialog. For docs only. Everything in it works, except the close button.'],
    ['class', 'string', "''", 'Extra classes on the dialog.'],
  ],
];
