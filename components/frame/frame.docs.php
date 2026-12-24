<?php

return [
  'title'         => 'Frame',
  'description'   => 'One section of a page with several panels under a shared heading. For one subject, use Card.',
  'demo'          => [
    'items' => [
      [
        'title'       => 'Notifications',
        'description' => 'Sample content.',
        'class'       => 'max-w-medium',
        'panels'      => [
          ['title' => 'Email', 'description' => 'Sample settings for email.'],
          ['title' => 'Text message', 'description' => 'Sample settings for text messages.'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('frame', [
  'title'  => 'Company details',
  'panels' => [
    ['title' => 'Contact', 'content' => '<p>' . e($contact) . '</p>'],
    ['title' => 'Address', 'content' => '<p>' . e($address) . '</p>'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it when several panels belong to one heading.',
      'Do not put cards inside panels. A panel is already a surface.',
      'header_action, footer and panel content are raw HTML. Escape dynamic values with e().',
    ],
  ],
  'anatomy'       => [
    'root'  => ['frame', 'Tinted <section>. Parts without content are not rendered.'],
    'parts' => [
      ['header', 'Title, description and header_action.'],
      ['panel', 'One or more. Title, description and content.'],
      ['footer', 'Optional text and row of buttons.'],
    ],
  ],
  'accessibility' => [
    'The titles are real headings. Panel titles are one level below the frame title.',
    'Set heading_level to 3 when the frame sits under a section title.',
    'Give the frame a title when its panels have titles, so no heading level is skipped.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        [
          'title'       => 'Section title',
          'description' => 'Short description of the section.',
          'class'       => 'max-w-medium',
          'panels'      => [
            ['title' => 'Panel title', 'description' => 'Sample content.'],
          ],
          'footer'      => '<p>Sample footer note.</p>',
        ],
      ],
    ],
    [
      'title'       => 'Separate panels',
      'description' => 'Panels stack with a 4px gap. Header and footer are optional.',
      'items'       => [
        [
          'title'  => 'Company details',
          'class'  => 'max-w-medium',
          'panels' => [
            ['title' => 'First panel', 'description' => 'Sample content.'],
            ['title' => 'Second panel', 'description' => 'Sample content.'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Header action',
      'description' => 'For one small action that applies to the whole section.',
      'items'       => [
        [
          'title'         => 'Team members',
          'description'   => 'Sample content.',
          'class'         => 'max-w-medium',
          'header_action' => component_html('button', ['label' => 'Add member', 'variant' => 'secondary', 'size' => 'sm']),
          'panels'        => [
            ['content' => '<p>Sample list of members.</p>'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('frame', [
  'title'         => 'Team members',
  'description'   => 'Sample content.',
  'class'         => 'max-w-medium',
  'header_action' => component_html('button', ['label' => 'Add member', 'variant' => 'secondary', 'size' => 'sm']),
  'panels'        => [
    ['content' => '<p>Sample list of members.</p>'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Form',
      'description' => 'Put the whole frame inside a form. One submit button in the footer sends every panel.',
      'items'       => [
        [
          'title'   => 'Edit details',
          'class'   => 'max-w-medium',
          'panels'  => [
            ['title' => 'Contact', 'content' => component_html('input', ['label' => 'Email', 'name' => 'frame_email'])],
            ['title' => 'Address', 'content' => component_html('input', ['label' => 'City', 'name' => 'frame_city'])],
          ],
          'footer'  => '<p>Nothing is saved.</p>',
          'actions' => [
            ['label' => 'Save changes', 'type' => 'submit'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('form', [
  'method'  => 'get',
  'class'   => 'max-w-medium',
  'content' => component_html('frame', [
    'title'   => 'Edit details',
    'panels'  => [
      ['title' => 'Contact', 'content' => component_html('input', ['label' => 'Email', 'name' => 'frame_email'])],
      ['title' => 'Address', 'content' => component_html('input', ['label' => 'City', 'name' => 'frame_city'])],
    ],
    'footer'  => '<p>Nothing is saved.</p>',
    'actions' => [
      ['label' => 'Save changes', 'type' => 'submit'],
    ],
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['card', 'form', 'button'],
  'props'         => [
    ['title', 'string', "''", 'Heading of the section.'],
    ['heading_level', 'int', '2', '2 or 3. Panel titles are one level below.'],
    ['description', 'string', "''", 'Short text under the title.'],
    ['header_action', 'HTML string', "''", 'Small item beside the heading, such as a button.'],
    ['panels', 'array', '[]', 'List of panels. Each takes title, description and content (raw HTML).'],
    ['footer', 'HTML string', "''", 'Note under the panels. Escape dynamic values with e() first.'],
    ['actions', 'array', '[]', 'List of button props, shown in the footer.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
