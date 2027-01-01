<?php

// Placeholder content for the examples.
$terms = [
  'Sample term one. Replace this text with the real terms.',
  'Sample term two. A long list scrolls inside the card.',
  'Sample term three. The lines run from edge to edge.',
  'Sample term four. The text stays aligned with the title.',
  'Sample term five. The actions stay in view below.',
];

$terms_html = '<div class="-mx-(--card-spacing) max-h-32 overflow-y-auto border-y border-border px-(--card-spacing) '
  . 'py-row-y-md outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2" tabindex="0" role="region" '
  . 'aria-label="Sample terms"><p>' . implode('</p><p class="mt-related">', array_map('e', $terms)) . '</p></div>';

return [
  'title'         => 'Card',
  'description'   => 'Groups related content and actions about one subject. For several panels under one heading, use Frame.',
  'demo'          => [
    'items' => [
      [
        'title'         => 'Follow-up visit',
        'heading_level' => 2,
        'description'   => 'Sample content.',
        'class'         => 'max-w-narrow',
        'content'       => '<p>Sample details of the visit.</p>',
        'actions'       => [
          ['label' => 'Confirm'],
          ['label' => 'Reschedule', 'variant' => 'secondary'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('card', [
  'title'         => 'Visit details',
  'heading_level' => 2,
  'content'       => '<p>' . e($visit_note) . '</p>',
]); ?>
CODE,
    'notes' => [
      'Use one card for one subject.',
      'Keep the title to one line: two to four words, without a full stop. The rules are on the Fonts page, under Card titles.',
      'Do not put a card inside a card. Use a gap, a divider or an inset instead.',
      'content, media and header_action are raw HTML. Escape dynamic values with e().',
    ],
  ],
  'anatomy'       => [
    'root'  => ['card', 'Box with an outline by default. Parts without content are not rendered.'],
    'parts' => [
      ['media', 'Optional. Flush with the top edge.'],
      ['header', 'Title, description and header_action.'],
      ['content', 'Raw HTML body.'],
      ['actions', 'Row of buttons.'],
    ],
  ],
  'accessibility' => [
    'The title is a real heading. Set heading_level to one below the heading around the card.',
    'Give an image in media alt text, or an empty alt when it is decoration.',
    'Content that scrolls inside a card needs tabindex, a role and a name, as in Edge to edge.',
  ],
  'examples'      => [
    [
      'title' => 'Default',
      'items' => [
        [
          'title'       => 'Opening hours',
          'description' => 'Sample content.',
          'content'     => '<p>Monday to Friday, 9am to 5pm.</p>',
        ],
      ],
    ],
    [
      'title'       => 'Header action',
      'description' => 'For something small, such as a link or a badge. The main action goes in actions.',
      'items'       => [
        [
          'title'         => 'Meeting request',
          'description'   => 'Sample content.',
          'header_action' => component_html('badge', ['label' => 'Pending', 'variant' => 'warning']),
          'content'       => '<p>Sample details of the request.</p>',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'         => 'Meeting request',
  'description'   => 'Sample content.',
  'header_action' => component_html('badge', ['label' => 'Pending', 'variant' => 'warning']),
  'content'       => '<p>Sample details of the request.</p>',
]); ?>
CODE,
    ],
    [
      'title'       => 'Actions',
      'description' => 'Each action takes the same props as the button component.',
      'items'       => [
        [
          'title'       => 'Meeting request',
          'description' => 'Review the details before you confirm.',
          'actions'     => [
            ['label' => 'Confirm'],
            ['label' => 'Reschedule', 'variant' => 'secondary'],
          ],
        ],
        [
          'title'       => 'Full-width action',
          'description' => 'Add the w-full class to the button.',
          'class'       => 'max-w-narrow',
          'actions'     => [
            ['label' => 'Continue', 'class' => 'w-full'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Padding',
      'description' => 'md (20px) is the default. Use sm (16px) in dense grids, and lg (24px) for a card with a form, '
        . 'or one that stands alone.',
      'items'       => [
        ['title' => 'Small', 'description' => 'padding: sm', 'padding' => 'sm'],
        ['title' => 'Medium', 'description' => 'padding: md'],
        ['title' => 'Large', 'description' => 'padding: lg', 'padding' => 'lg'],
      ],
    ],
    [
      'title'       => 'Plain tone',
      'description' => 'No outline and 12px corners, for public pages. Needs a color behind it, such as bg-muted: on '
        . 'bg-surface it disappears. Add shadow-lifted to class only when the card overlaps something.',
      'scene'       => 'muted',
      'items'       => [
        [
          'title'       => 'Sample title',
          'description' => 'Sample content.',
          'padding'     => 'lg',
          'tone'        => 'plain',
          'class'       => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Scene tone',
      'description' => 'A light fill made from the text color around it, for a card on bg-ink. Set the text '
        . 'color on the scene, such as text-on-ink. Avoid ghost buttons here: their text stays dark.',
      'scene'       => 'ink',
      'items'       => [
        [
          'title'       => 'Sample title',
          'description' => 'Sample content.',
          'padding'     => 'lg',
          'tone'        => 'scene',
          'class'       => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Edge to edge',
      'description' => 'Content can reach the card edges with -mx-(--card-spacing) and px-(--card-spacing).',
      'items'       => [
        [
          'title'   => 'Terms',
          'class'   => 'max-w-narrow',
          'content' => $terms_html,
          'actions' => [
            ['label' => 'Accept'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php ob_start(); ?>
<div
  class="-mx-(--card-spacing) max-h-32 overflow-y-auto border-y border-border px-(--card-spacing) py-row-y-md
    outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2"
  tabindex="0"
  role="region"
  aria-label="Sample terms"
>
  <p>Sample term one.</p>
</div>
<?php component('card', [
  'title'   => 'Terms',
  'class'   => 'max-w-narrow',
  'content' => ob_get_clean(),
  'actions' => [
    ['label' => 'Accept'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Media',
      'description' => 'Sits flush with the top edge. Give an image w-full, aspect-video, object-cover and alt text.',
      'items'       => [
        [
          'title'       => 'Sample title',
          'description' => 'Sample content.',
          'class'       => 'max-w-narrow',
          'media'       => '<div class="grid aspect-video place-items-center bg-muted text-body">Image placeholder</div>',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'       => 'Sample title',
  'description' => 'Sample content.',
  'class'       => 'max-w-narrow',
  'media'       => '<img class="aspect-video w-full object-cover" src="' . e(asset('sample.jpg')) . '" alt="">',
]); ?>
CODE,
    ],
  ],
  'related'       => ['frame', 'badge', 'button'],
  'props'         => [
    ['title', 'string', "''", 'Heading of the card.'],
    ['heading_level', 'int', '3', '2, 3 or 4. One level below the heading around the card. The size stays the same.'],
    ['description', 'string', "''", 'Short text under the title.'],
    ['header_action', 'HTML string', "''", 'Small item in the top corner, such as a badge or link.'],
    ['media', 'HTML string', "''", 'Image or other media above the header, flush with the edges.'],
    ['content', 'HTML string', "''", 'Raw HTML body. Escape dynamic values with e() first.'],
    ['actions', 'array', '[]', 'List of button props.'],
    ['padding', 'string', "'md'", 'sm (16px), md (20px) or lg (24px). Sets the gaps too. sm has a smaller title.'],
    ['tone', 'string', "'outline'", 'outline, plain or scene. Use outline in docs and dashboard.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
