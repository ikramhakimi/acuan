<?php

return [
  'title'         => 'Dialog',
  'description'   => 'Modal for a short task or a decision that needs an answer first.',
  'demo'          => [
    'items' => [
      [
        'id'          => 'demo-dialog',
        'title'       => 'Send this request?',
        'description' => 'You can still change it later.',
        'trigger'     => ['label' => 'Send request'],
        'actions'     => [
          ['label' => 'Send request', 'class' => 'js-dialog-close'],
          ['label' => 'Go back', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
        ],
      ],
    ],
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
    ['label' => 'Discard request', 'variant' => 'danger', 'class' => 'js-dialog-close'],
    ['label' => 'Keep editing', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it only when people must answer before they go on.',
      'Ask the question in the title, and answer it on the buttons.',
      'For a list of actions, use menu.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['dialog', 'Native <dialog>, with an optional trigger button before it.'],
    'parts' => [
      ['header', 'Title, description and close button.'],
      ['content', 'Optional raw HTML.'],
      ['actions', 'Row of buttons.'],
    ],
  ],
  'accessibility' => [
    'Focus stays inside while it is open, and returns to the opener when it closes.',
    'Escape closes it. A click outside does not, so a half-filled form is not lost.',
    'The title names the dialog, and the description is read with it.',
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
          'trigger'     => ['label' => 'Delete note', 'variant' => 'danger'],
          'actions'     => [
            ['label' => 'Delete note', 'variant' => 'danger', 'class' => 'js-dialog-close'],
            [
              'label'      => 'Keep note',
              'variant'    => 'secondary',
              'class'      => 'js-dialog-close',
              'attributes' => ['autofocus' => true],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'With content',
      'description' => 'Long content scrolls inside the dialog.',
      'items'       => [
        [
          'id'      => 'note-dialog',
          'title'   => 'Add a note',
          'trigger' => ['label' => 'Add note', 'variant' => 'secondary'],
          'content' => component_html('textarea', ['label' => 'Note', 'name' => 'dialog_note']),
          'actions' => [
            ['label' => 'Add note', 'class' => 'js-dialog-close'],
            ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('dialog', [
  'id'      => 'note-dialog',
  'title'   => 'Add a note',
  'trigger' => ['label' => 'Add note', 'variant' => 'secondary'],
  'content' => component_html('textarea', ['label' => 'Note', 'name' => 'dialog_note']),
  'actions' => [
    ['label' => 'Add note', 'class' => 'js-dialog-close'],
    ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
  ],
]); ?>
CODE,
    ],
  ],
  'related'       => ['menu', 'button', 'alert'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['title', 'string', "''", 'Heading. Also names the dialog for screen readers.'],
    ['description', 'string', "''", 'Short text under the title.'],
    ['content', 'HTML string', "''", 'Raw HTML body. Escape dynamic values with e() first.'],
    ['actions', 'array', '[]', 'List of button props. Add the class js-dialog-close to close the dialog.'],
    ['trigger', 'array', '[]', 'Button props. To open it from elsewhere, use js-dialog-open and data-dialog.'],
    ['class', 'string', "''", 'Extra classes on the dialog.'],
  ],
];
