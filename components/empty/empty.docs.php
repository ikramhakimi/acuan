<?php

$sample_people = [
  ['name' => 'Alex Tan', 'src' => url('images/avatars/female-01.jpeg')],
  ['name' => 'Sam Lee'],
  ['name' => 'Kim Wong'],
];

$search_html = '<div class="grid gap-item"><div class="text-left">'
  . component_html('input', ['label' => 'Search pages', 'name' => 'empty_search', 'type' => 'search'])
  . '</div><p>Need help? '
  . component_html('link', ['label' => 'Contact support', 'href' => '#example-with-content'])
  . '.</p></div>';

return [
  'title'         => 'Empty',
  'description'   => 'Fills the place of content that is not there yet, and says what to do next.',
  'demo'          => [
    'items' => [
      [
        'title'         => 'No projects yet',
        'heading_level' => 2,
        'description'   => 'Create your first project, or import one you already have.',
        'icon'          => 'folder',
        'actions'       => [
          ['label' => 'Create Project'],
          ['label' => 'Import Project', 'variant' => 'secondary'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php if ($projects === []): ?>
  <?php component('empty', [
    'title'       => 'No projects yet',
    'description' => 'Create your first project to get started.',
    'icon'        => 'folder',
    'actions'     => [
      ['label' => 'Create Project', 'href' => url('projects/new')],
    ],
  ]); ?>
<?php endif; ?>
CODE,
    'notes' => [
      'Show it in the place of the list or table, not above an empty one.',
      'Say what is missing in the title, and what to do next in the description.',
      'Use one main action. Leave actions out when there is nothing to do.',
      'After a search or filter, name what had no results and offer a way to clear it.',
      'When content failed to load, use Alert. Empty means that loading worked.',
      'media and content are raw HTML. Escape dynamic values with e().',
    ],
  ],
  'anatomy'       => [
    'root'  => ['empty', 'Centered column. Parts without content are not rendered.'],
    'parts' => [
      ['header', 'Holds the media, title and description.'],
      ['media', 'An icon on a tile, or your own HTML such as an avatar.'],
      ['title', 'Heading that says what is missing.'],
      ['description', 'One or two short sentences.'],
      ['content', 'Optional raw HTML, such as a search field.'],
      ['actions', 'Row of buttons.'],
    ],
  ],
  'accessibility' => [
    'The title is a real heading. Set heading_level to one below the heading around it.',
    'The icon is decoration, so screen readers skip it. The title must make sense without it.',
    'When a script swaps results for this message, put it inside an element with role="status" that is '
      . 'already on the page, so screen readers announce it.',
  ],
  'examples'      => [
    [
      'title'       => 'Plain',
      'description' => 'No border or fill, for a page or a container that has its own.',
      'items'       => [
        [
          'title'         => 'No projects yet',
          'heading_level' => 4,
          'description'   => 'Create your first project to get started.',
          'icon'          => 'folder',
          'actions'       => [
            ['label' => 'Create Project', 'icon' => 'plus'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Outline',
      'description' => 'A dashed border marks the area that the content will fill.',
      'items'       => [
        [
          'title'         => 'No files yet',
          'heading_level' => 4,
          'description'   => 'Upload files to open them from any device.',
          'icon'          => 'upload',
          'variant'       => 'outline',
          'actions'       => [
            ['label' => 'Upload Files', 'variant' => 'secondary'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Muted',
      'description' => 'A quiet fill, for a panel with nothing to do.',
      'items'       => [
        [
          'title'         => 'No notifications',
          'heading_level' => 4,
          'description'   => 'You are all caught up. New notifications appear here.',
          'icon'          => 'bell',
          'variant'       => 'muted',
        ],
      ],
    ],
    [
      'title'       => 'With an avatar',
      'description' => 'Set media to replace the icon. The title holds the name, so the avatar is decorative.',
      'items'       => [
        [
          'title'         => 'Alex Tan is offline',
          'heading_level' => 4,
          'description'   => 'Leave a message for Alex to read later.',
          'media'         => component_html('avatar', ['name' => 'Alex Tan', 'size' => 'lg', 'decorative' => true]),
          'actions'       => [
            ['label' => 'Leave a Message'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('empty', [
  'title'       => 'Alex Tan is offline',
  'description' => 'Leave a message for Alex to read later.',
  'media'       => component_html('avatar', ['name' => 'Alex Tan', 'size' => 'lg', 'decorative' => true]),
  'actions'     => [
    ['label' => 'Leave a Message'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'With an avatar group',
      'description' => 'Shows who could be added.',
      'items'       => [
        [
          'title'         => 'No team members yet',
          'heading_level' => 4,
          'description'   => 'Invite people to work on this project with you.',
          'media'         => component_html('avatar-group', [
            'label' => 'Suggested people',
            'items' => $sample_people,
            'size'  => 'lg',
          ]),
          'actions'       => [
            ['label' => 'Invite People', 'icon' => 'plus'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('empty', [
  'title'       => 'No team members yet',
  'description' => 'Invite people to work on this project with you.',
  'media'       => component_html('avatar-group', [
    'label' => 'Suggested people',
    'items' => $people,
    'size'  => 'lg',
  ]),
  'actions'     => [
    ['label' => 'Invite People', 'icon' => 'plus'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'With content',
      'description' => 'Set content for a field, a link or other HTML. Align a field to the left.',
      'items'       => [
        [
          'title'         => 'Page not found',
          'heading_level' => 4,
          'description'   => 'The page may have moved. Search for it here.',
          'content'       => $search_html,
        ],
      ],
      'code'        => <<<'CODE'
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="text-left">
    <?php component('input', ['label' => 'Search pages', 'name' => 'search', 'type' => 'search']); ?>
  </div>
  <p>Need help? <?php component('link', ['label' => 'Contact support', 'href' => url('contact')]); ?>.</p>
</div>
<?php component('empty', [
  'title'       => 'Page not found',
  'description' => 'The page may have moved. Search for it here.',
  'content'     => ob_get_clean(),
]); ?>
CODE,
    ],
    [
      'title'       => 'In a card',
      'description' => 'The card has the border, so use plain. Set the heading one level below the card title.',
      'component'   => 'card',
      'items'       => [
        [
          'title'         => 'Messages',
          'heading_level' => 3,
          'class'         => 'max-w-narrow',
          'content'       => component_html('empty', [
            'title'         => 'No messages',
            'heading_level' => 4,
            'description'   => 'Messages from your team appear here.',
            'icon'          => 'mail',
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'         => 'Messages',
  'heading_level' => 3,
  'content'       => component_html('empty', [
    'title'         => 'No messages',
    'heading_level' => 4,
    'description'   => 'Messages from your team appear here.',
    'icon'          => 'mail',
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['alert', 'card', 'table'],
  'props'         => [
    ['title', 'string', "''", 'Says what is missing. Required.'],
    ['heading_level', 'int', '3', '2, 3 or 4, to match the page outline.'],
    ['description', 'string', "''", 'What to do next, or when content will appear.'],
    ['icon', 'string', "''", 'Icon name, shown on a tile above the title.'],
    ['media', 'string', "''", 'Raw HTML that replaces the icon.'],
    ['content', 'string', "''", 'Raw HTML between the description and the actions.'],
    ['actions', 'array', '[]', 'List of buttons. Each takes the props of Button.'],
    ['variant', 'string', "'plain'", 'plain, outline or muted.'],
    ['class', 'string', "''", 'Extra layout classes, such as a minimum height.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the root element.'],
  ],
];
