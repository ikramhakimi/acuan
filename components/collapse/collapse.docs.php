<?php

// Sample content for the demos.
$delivery_fields = component_html('input', [
  'label'      => 'Delivery address',
  'name'       => 'collapse_address',
  'required'   => true,
  'attributes' => ['autocomplete' => 'street-address', 'data-error' => 'Enter a delivery address.'],
]);

$advanced_fields = component_html('input', [
  'label'      => 'Contact number for the courier',
  'name'       => 'collapse_contact',
  'type'       => 'tel',
  'required'   => true,
  'attributes' => ['autocomplete' => 'tel', 'data-error' => 'Enter a number the courier can call.'],
]) . component_html('textarea', [
  'label' => 'Delivery note',
  'name'  => 'collapse_note',
  'rows'  => 3,
  'hint'  => 'For example, where to leave the parcel.',
]);

$long_text = '<p>The workshop starts with paper. You learn how the grain runs, how to fold a clean section, and how to press '
  . 'the pages so that the book lies flat. Every tool is on the table when you arrive.</p>'
  . '<p>After lunch you sew the sections together and glue the spine. The covers dry overnight, so you collect the '
  . 'finished book the next day, or we send it to you. Read the '
  . '<a class="font-medium text-strong underline underline-offset-4 outline-ring focus-visible:outline-2 focus-visible:outline-offset-2" '
  . 'href="#usage">booking terms</a> before you choose a date.</p>'
  . '<p>No experience is needed. Wear something that can take a little glue, and tell us in advance if you work '
  . 'left-handed so we can set up your place.</p>';

$short_text = '<p>Bring an apron and a pencil. We have everything else.</p>';

$order_rows = '<dl class="grid gap-related">'
  . '<div class="flex justify-between gap-item"><dt>Bookbinding kit</dt><dd class="text-strong">$42.00</dd></div>'
  . '<div class="flex justify-between gap-item"><dt>Linen thread, 2 rolls</dt><dd class="text-strong">$9.00</dd></div>'
  . '<div class="flex justify-between gap-item"><dt>Delivery</dt><dd class="text-strong">$5.00</dd></div>'
  . '</dl>';

$order_summary = '<div class="flex flex-wrap items-center justify-between gap-item">'
  . '<p><span class="text-muted">Total</span> <span class="font-semibold text-strong">$56.00</span></p>'
  . component_html('collapse', [
    'id'      => 'collapse-order',
    'trigger' => ['label' => 'Show Items', 'open_label' => 'Hide Items', 'variant' => 'ghost', 'size' => 'sm'],
  ])
  . '</div>'
  . component_html('collapse', [
    'id'      => 'collapse-order',
    'content' => '<div class="mt-item border-t border-border pt-item">' . $order_rows . '</div>',
  ]);

$nested_content = '<p>Backups run every night at 02:00 and stay for 30 days.</p>'
  . component_html('collapse', [
    'id'      => 'collapse-nested-inner',
    'trigger' => ['label' => 'Storage Details', 'size' => 'sm'],
    'content' => '<p>Each backup is encrypted and kept in two regions.</p>',
  ]);

return [
  'title'         => 'Collapse',
  'description'   => 'One button that shows or hides one panel. For a list of headings that open, use Accordion.',
  'demo'          => [
    'items' => [
      [
        'id'      => 'demo-collapse',
        'class'   => 'max-w-medium',
        'trigger' => ['label' => 'What Is Included'],
        'content' => '<p class="leading-content">Paper, thread, linen for the cover, and the use of all tools. '
          . 'Tea and lunch are included too.</p>',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('collapse', [
  'id'      => 'advanced',
  'trigger' => ['label' => 'Advanced Options'],
  'content' => component_html('input', ['label' => 'Reference', 'name' => 'reference']),
]); ?>
CODE,
    'notes' => [
      'Use it for one part that most people can skip, such as advanced options or the rest of a long text.',
      'For two or more in a row, or when the title must be a heading, use Accordion.',
      'Name what the button opens. Use open_label only when the label no longer fits, such as Show Less.',
      'Set open to start with it open. A panel with a field that has an error from the server always starts open.',
      'With preview, wrap the text in paragraphs. Do not add a preview to a form.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['collapse', 'Wrapper. Its class is collapse-root, because Tailwind uses collapse to hide elements.'],
    'parts' => [
      ['trigger', 'Button. Above the panel, below a preview, or elsewhere on the page.'],
      ['panel', 'Opens and closes. Its ID is the id you set.'],
      ['content', 'Raw HTML content, with a gap between its elements.'],
    ],
  ],
  'accessibility' => [
    'Enter and Space open and close the panel. The button has aria-expanded and aria-controls.',
    'Closed content is out of the tab order and hidden from screen readers.',
    'In a preview, everything below the cut is hidden the same way. A paragraph that crosses the cut is still read in full, without its hidden links.',
    'If focus is inside a panel when it closes, focus moves to the button.',
    'It opens when a field inside has an error, and when a link points to something inside, such as one in the error summary of a form.',
    'Find in page also searches closed content, and opens it at a match, in browsers that support hidden="until-found".',
    'With reduced motion, panels open at once.',
    'Without JavaScript all content shows, and the button does not.',
  ],
  'examples'      => [
    [
      'title'       => 'Closed and open',
      'description' => 'Closed at first. Set open to start with it open.',
      'items'       => [
        [
          'id'      => 'collapse-closed',
          'class'   => 'max-w-medium',
          'trigger' => ['label' => 'Delivery Details'],
          'content' => '<p class="leading-content">Arrives in 2 to 4 working days.</p>',
        ],
        [
          'id'      => 'collapse-open',
          'open'    => true,
          'class'   => 'max-w-medium',
          'trigger' => ['label' => 'Return Details'],
          'content' => '<p class="leading-content">Send it back within 30 days for a full refund.</p>',
        ],
      ],
    ],
    [
      'title'       => 'Advanced options in a form',
      'description' => 'A required field is inside the closed panel. Send the form empty, and the panel opens to show the error.',
      'component'   => 'card',
      'items'       => [
        [
          'class'   => 'w-full max-w-medium',
          'padding' => 'lg',
          'content' => component_html('form', [
            'method'  => 'get',
            'content' => $delivery_fields . component_html('collapse', [
              'id'      => 'collapse-advanced',
              'trigger' => ['label' => 'Advanced Options'],
              'content' => $advanced_fields,
            ]),
            'actions' => [['label' => 'Request Delivery', 'type' => 'submit']],
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'action'  => url('delivery'),
  'content' => $delivery_fields . component_html('collapse', [
    'id'      => 'advanced',
    'trigger' => ['label' => 'Advanced Options'],
    'content' => $advanced_fields,
  ]),
  'actions' => [['label' => 'Request Delivery', 'type' => 'submit']],
]); ?>
CODE,
    ],
    [
      'title'       => 'Preview of a long text',
      'description' => 'Set preview to the number of lines that show while closed. The last line fades out.',
      'items'       => [
        [
          'id'      => 'collapse-preview',
          'preview' => 4,
          'class'   => 'max-w-medium',
          'trigger' => ['label' => 'Show More', 'open_label' => 'Show Less', 'size' => 'sm'],
          'content' => $long_text,
        ],
      ],
      'code'        => <<<'CODE'
<?php component('collapse', [
  'id'      => 'about-workshop',
  'preview' => 4,
  'trigger' => ['label' => 'Show More', 'open_label' => 'Show Less', 'size' => 'sm'],
  'content' => $long_text,
]); ?>
CODE,
    ],
    [
      'title'       => 'Text that already fits',
      'description' => 'The same props with a short text. The button does not show until the text is longer than the preview, for example on a narrower screen.',
      'items'       => [
        [
          'id'      => 'collapse-preview-short',
          'preview' => 4,
          'class'   => 'max-w-medium',
          'trigger' => ['label' => 'Show More', 'open_label' => 'Show Less', 'size' => 'sm'],
          'content' => $short_text,
        ],
      ],
    ],
    [
      'title'       => 'Button away from the panel',
      'description' => 'Use the same id twice: once with only a trigger, and once with only content. Put space above the content inside it, so none is left when it closes.',
      'component'   => 'card',
      'items'       => [['class' => 'w-full max-w-medium', 'content' => $order_summary]],
      'code'        => <<<'CODE'
<div class="flex items-center justify-between gap-item">
  <p>Total $56.00</p>
  <?php component('collapse', [
    'id'      => 'order-items',
    'trigger' => ['label' => 'Show Items', 'open_label' => 'Hide Items', 'variant' => 'ghost', 'size' => 'sm'],
  ]); ?>
</div>
<?php component('collapse', [
  'id'      => 'order-items',
  'content' => '<div class="mt-item border-t border-border pt-item">' . $order_rows . '</div>',
]); ?>
CODE,
    ],
    [
      'title'       => 'Inside a dialog',
      'description' => 'The dialog grows with the panel, and scrolls when it runs out of room.',
      'component'   => 'dialog',
      'items'       => [
        [
          'id'      => 'collapse-dialog',
          'title'   => 'Export project',
          'trigger' => ['label' => 'Export Project', 'variant' => 'secondary'],
          'content' => '<p class="mb-item">Saves all files as one ZIP archive.</p>' . component_html('collapse', [
            'id'      => 'collapse-dialog-options',
            'trigger' => ['label' => 'Export Options'],
            'content' => component_html('checkbox', ['label' => 'Include comments', 'name' => 'collapse_comments'])
              . component_html('checkbox', ['label' => 'Include earlier versions', 'name' => 'collapse_versions']),
          ]),
          'actions' => [['label' => 'Export', 'class' => 'js-dialog-close']],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('dialog', [
  'id'      => 'export',
  'title'   => 'Export project',
  'trigger' => ['label' => 'Export Project', 'variant' => 'secondary'],
  'content' => component_html('collapse', [
    'id'      => 'export-options',
    'trigger' => ['label' => 'Export Options'],
    'content' => $option_fields,
  ]),
  'actions' => [['label' => 'Export', 'class' => 'js-dialog-close']],
]); ?>
CODE,
    ],
    [
      'title'       => 'One inside another',
      'description' => 'Each opens on its own. A link to something in the inner panel opens both. Avoid more than two levels.',
      'items'       => [
        [
          'id'      => 'collapse-nested',
          'class'   => 'max-w-medium',
          'trigger' => ['label' => 'Backup Settings'],
          'content' => $nested_content,
        ],
      ],
      'code'        => <<<'CODE'
<?php component('collapse', [
  'id'      => 'backups',
  'trigger' => ['label' => 'Backup Settings'],
  'content' => '<p>Backups run every night at 02:00.</p>' . component_html('collapse', [
    'id'      => 'backup-storage',
    'trigger' => ['label' => 'Storage Details', 'size' => 'sm'],
    'content' => '<p>Each backup is encrypted.</p>',
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['accordion', 'button', 'form'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID of the panel. Required, because it links the button to it.'],
    ['trigger', 'array', '[]', 'Button props, and open_label for the label while open. The default is a secondary button with a chevron. Leave it out to render only the panel.'],
    ['content', 'HTML string', "''", 'Raw HTML, so escape dynamic values with e() first. Leave it out to render only the button.'],
    ['open', 'bool', 'false', 'Starts open. Set it on both parts when the button is away from the panel.'],
    ['preview', 'int', '0', 'Lines of text that show while closed. 0 hides everything.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper, such as margin or width.'],
  ],
];
