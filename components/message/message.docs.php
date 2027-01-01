<?php

// Sample content based on the shadcn/ui message and bubble examples.
$sample_photo = sample_person('aisyah')['src'];

$long_text = <<<'TEXT'
The accessibility review found two focus states that are too subtle.

I checked the dialog, the menu and the tabs, because each one has controls inside a layered surface.

The dialog and tabs are fine. The menu needs separate hover and focus styles, so keyboard focus stays visible when nobody uses a mouse.

I recommend changing the style and leaving the markup as it is.
TEXT;

$image_html = '<div class="w-60 max-w-full">'
  . component_html('image', ['src' => url('samples/homeware/desk-flat-lay.webp'), 'alt' => 'Blank notebook, pen, mug and bowl on a desk', 'ratio' => 'photo'])
  . '</div>';

$file_html = '<div class="flex items-center gap-item">'
  . component_html('icon', ['name' => 'file-text'])
  . '<div class="min-w-0"><p class="font-medium">sample-report.pdf</p><p class="text-hint text-muted">PDF, 2.4 MB</p></div>'
  . component_html('button', [
    'label'     => 'Download sample-report.pdf',
    'variant'   => 'ghost',
    'size'      => 'sm',
    'icon'      => 'download',
    'icon_only' => true,
  ])
  . '</div>';

$rich_html = '<div class="grid gap-related"><p>The build failed for two reasons:</p>'
  . '<ul class="grid list-square gap-tight pl-indent-list"><li>The lock file is missing.</li>'
  . '<li>One package has no version.</li></ul><p>Add the lock file first, then run the build again.</p></div>';

return [
  'title'         => 'Message',
  'description'   => 'One person\'s turn in a conversation, in one or more bubbles.',
  'demo'          => [
    'items' => [
      [
        'name'      => 'You',
        'hide_name' => true,
        'align'     => 'end',
        'avatar'    => ['name' => 'Aisyah Rahman', 'src' => $sample_photo],
        'bubbles'   => [['text' => 'Deploying to production real quick.']],
      ],
      [
        'name'    => 'Oliver Hughes',
        'avatar'  => ['name' => 'Oliver Hughes'],
        'bubbles' => [['text' => 'It is 4:55 PM. On a Friday.']],
      ],
      [
        'name'      => 'You',
        'hide_name' => true,
        'align'     => 'end',
        'avatar'    => ['name' => 'Aisyah Rahman', 'src' => $sample_photo],
        'bubbles'   => [['text' => 'It is a one-line change.']],
        'status'    => ['label' => 'Delivered'],
      ],
      [
        'name'    => 'Oliver Hughes',
        'avatar'  => ['name' => 'Oliver Hughes'],
        'bubbles' => [
          ['text' => 'It is always a one-line change.'],
          ['text' => 'Alright, let me take a look.'],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<div class="grid gap-group" role="log" aria-label="Conversation with Oliver Hughes" tabindex="0">
  <?php component('message', [
    'name'    => 'Oliver Hughes',
    'avatar'  => ['src' => $photo_url],
    'bubbles' => [
      ['text' => 'Can you share the exact error?'],
    ],
  ]); ?>

  <?php component('message', [
    'name'      => 'You',
    'hide_name' => true,
    'align'     => 'end',
    'bubbles'   => [
      ['text' => 'Here it is, from the logs.'],
    ],
    'status'    => ['label' => 'Read yesterday'],
  ]); ?>
</div>
CODE,
    'notes' => [
      'Use align end for the person reading the page, and start for everyone else.',
      'Put messages that follow each other from the same person in one message, as several bubbles.',
      'Give every message on one side an avatar, or none of them. Otherwise the bubbles do not line up.',
      'Place the conversation on a surface. Muted bubbles are hard to see on the background color.',
      'Give every tooltip on the page its own id, for example with the message number in it.',
      'The buttons do nothing on their own. Set href, or add a js- class or attribute for your script.',
      'text is escaped and keeps its line breaks. content is raw HTML, so escape dynamic values with e().',
    ],
  ],
  'anatomy'       => [
    'root'  => ['message', 'Grid that places the avatar on the left or right.'],
    'parts' => [
      ['name', 'Who sent it. With hide_name, only screen readers get it.'],
      ['avatar', 'Optional. Lines up with the bottom of the last bubble.'],
      ['bubbles', 'Column with one or more bubbles from the same person.'],
      ['bubble', 'As wide as its text, up to 80% of the row. A ghost bubble can fill the row.'],
      ['more', 'Optional “Show more” button for a long text.'],
      ['footer', 'Optional row with a status and actions.'],
    ],
  ],
  'accessibility' => [
    'Always set the name. The side and color show who is speaking only to people who can see them.',
    'The avatar is hidden from screen readers, because the name is already there. Its status is hidden too.',
    'Put the conversation in an element with role="log" and a label, so new messages are announced. '
      . 'If it scrolls, add tabindex="0" so the keyboard can scroll it.',
    'Color alone does not explain an error. Say what failed in the text of a danger bubble or status.',
    'Actions show only their icon. The label is still required, and screen readers read it.',
    'Hover tooltips do not show on touch screens. Set open_on to click when the note says more than the label.',
    'Screen readers always get the full text of a collapsible bubble.',
  ],
  'examples'      => [
    [
      'title'       => 'Variants',
      'description' => 'Without a variant, start is muted and end is tinted. Ghost has no frame, for long or rich content.',
      'items'       => [
        ['name' => 'Oliver Hughes', 'hide_name' => true, 'bubbles' => [['text' => 'Muted, for other people.']]],
        ['name' => 'You', 'hide_name' => true, 'align' => 'end', 'bubbles' => [['text' => 'Primary, for the reader.']]],
        [
          'name'      => 'Oliver Hughes',
          'hide_name' => true,
          'variant'   => 'outline',
          'bubbles'   => [['text' => 'Outline, for files and other content.']],
        ],
        [
          'name'      => 'You',
          'hide_name' => true,
          'align'     => 'end',
          'variant'   => 'tinted',
          'bubbles'   => [['text' => 'Tinted, a softer primary.']],
        ],
        [
          'name'      => 'Oliver Hughes',
          'hide_name' => true,
          'variant'   => 'danger',
          'bubbles'   => [['text' => 'Danger, for something that failed.']],
        ],
        [
          'name'      => 'Assistant',
          'hide_name' => true,
          'variant'   => 'ghost',
          'bubbles'   => [['text' => 'Ghost, for text without a frame. It can use the full width of the row.']],
        ],
      ],
    ],
    [
      'title'       => 'Several bubbles',
      'description' => 'One message holds everything a person sent in a row, with one name and one avatar.',
      'items'       => [
        [
          'name'    => 'Oliver Hughes',
          'avatar'  => ['name' => 'Oliver Hughes'],
          'bubbles' => [
            ['text' => 'Here is the error from the logs.'],
            ['text' => 'Something went wrong with the build. The packages are not installed correctly.'],
          ],
        ],
        [
          'name'      => 'You',
          'hide_name' => true,
          'align'     => 'end',
          'avatar'    => ['name' => 'Aisyah Rahman', 'src' => $sample_photo],
          'bubbles'   => [
            ['text' => 'It worked yesterday.'],
            ['text' => 'Try running the build again.'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Name and status',
      'description' => 'The status sits under the last bubble. The avatar stays beside the bubble.',
      'items'       => [
        [
          'name'    => 'Oliver Hughes',
          'avatar'  => ['name' => 'Oliver Hughes'],
          'bubbles' => [['text' => 'I already checked the logs.']],
          'status'  => ['label' => '4:32 PM'],
        ],
        [
          'name'    => 'You',
          'align'   => 'end',
          'avatar'  => ['name' => 'Aisyah Rahman', 'src' => $sample_photo],
          'bubbles' => [['text' => 'Thanks. Send the report to the team.']],
          'status'  => ['label' => 'Read yesterday'],
        ],
      ],
    ],
    [
      'title'       => 'Actions',
      'description' => 'Small ghost buttons by default. Add a tooltip to name the icon on hover.',
      'items'       => [
        [
          'name'    => 'Assistant',
          'bubbles' => [['text' => 'The install failure comes from the workspace package.']],
          'actions' => [
            ['label' => 'Copy', 'icon' => 'copy', 'tooltip' => ['id' => 'copy-tooltip']],
            ['label' => 'Good answer', 'icon' => 'thumbs-up', 'tooltip' => ['id' => 'good-tooltip']],
            ['label' => 'Bad answer', 'icon' => 'thumbs-down', 'tooltip' => ['id' => 'bad-tooltip']],
          ],
        ],
        [
          'name'      => 'You',
          'hide_name' => true,
          'align'     => 'end',
          'bubbles'   => [['text' => 'Okay, send me a link. Taking a look.']],
          'status'    => ['label' => 'Failed to send', 'variant' => 'danger'],
          'actions'   => [
            ['label' => 'Send again', 'icon' => 'refresh-cw', 'tooltip' => ['id' => 'retry-tooltip']],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Details in a tooltip',
      'description' => 'Set open_on to click for details such as a read time or a full error, so they also open on touch.',
      'items'       => [
        [
          'name'      => 'You',
          'hide_name' => true,
          'align'     => 'end',
          'bubbles'   => [['text' => 'Run the build script.']],
          'status'    => ['label' => 'Read'],
          'actions'   => [
            [
              'label'   => 'Read time',
              'icon'    => 'check',
              'tooltip' => [
                'id'      => 'read-tooltip',
                'open_on' => 'click',
                'content' => 'Read on 5 January 2026 at 4:32 PM',
              ],
            ],
          ],
        ],
        [
          'name'      => 'Assistant',
          'hide_name' => true,
          'variant'   => 'danger',
          'bubbles'   => [['text' => 'The build script failed.']],
          'actions'   => [
            [
              'label'   => 'Error details',
              'icon'    => 'info',
              'tooltip' => [
                'id'      => 'error-tooltip',
                'open_on' => 'click',
                'content' => 'Exit code 1. The file pnpm-lock.yaml does not exist.',
              ],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Links and buttons',
      'description' => 'Set href for a link, or button for an action such as a suggested reply.',
      'items'       => [
        ['name' => 'Support', 'bubbles' => [['text' => 'How can I help you today?']]],
        [
          'name'      => 'Suggested replies',
          'hide_name' => true,
          'align'     => 'end',
          'variant'   => 'tinted',
          'bubbles'   => [
            ['text' => 'I forgot my password', 'button' => true],
            ['text' => 'I need help with my subscription', 'button' => true],
            ['text' => 'Read the message docs', 'href' => '#usage'],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Show more',
      'description' => 'collapsible shows the first four lines. Use it only for text that is longer than that.',
      'items'       => [
        [
          'name'    => 'Oliver Hughes',
          'bubbles' => [['text' => $long_text, 'collapsible' => true]],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('message', [
  'name'    => 'Oliver Hughes',
  'bubbles' => [
    ['text' => $long_text, 'collapsible' => true],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Attachments',
      'description' => 'Put an image in a ghost bubble and a file in an outline bubble.',
      'items'       => [
        [
          'name'      => 'You',
          'hide_name' => true,
          'align'     => 'end',
          'bubbles'   => [
            ['content' => $image_html, 'variant' => 'ghost'],
            ['text' => 'Here is the image. Can you add it to the cover page?'],
          ],
        ],
        [
          'name'    => 'Oliver Hughes',
          'bubbles' => [
            ['text' => 'Done. Here is the PDF with the new cover.'],
            ['content' => $file_html, 'variant' => 'outline'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('message', [
  'name'      => 'You',
  'hide_name' => true,
  'align'     => 'end',
  'bubbles'   => [
    ['content' => $image_html, 'variant' => 'ghost'],
    ['text' => 'Here is the image. Can you add it to the cover page?'],
  ],
]); ?>

<?php component('message', [
  'name'    => 'Oliver Hughes',
  'bubbles' => [
    ['text' => 'Done. Here is the PDF with the new cover.'],
    ['content' => $file_html, 'variant' => 'outline'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Rich content',
      'description' => 'content takes your own HTML, such as lists and paragraphs.',
      'items'       => [
        [
          'name'    => 'Assistant',
          'variant' => 'ghost',
          'bubbles' => [['content' => $rich_html]],
          'actions' => [
            ['label' => 'Copy', 'icon' => 'copy'],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('message', [
  'name'    => 'Assistant',
  'variant' => 'ghost',
  'bubbles' => [['content' => $answer_html]],
  'actions' => [
    ['label' => 'Copy', 'icon' => 'copy'],
  ],
]); ?>
CODE,
    ],
  ],
  'related'       => ['avatar', 'button', 'tooltip', 'image'],
  'props'         => [
    ['name', 'string', "''", 'Who sent the message. Required.'],
    ['hide_name', 'bool', 'false', 'Shows the name to screen readers only.'],
    ['avatar', 'array', '[]', 'Props of Avatar. Leave empty for no avatar. The name comes from the message unless set.'],
    ['align', 'string', "'start'", 'start or end.'],
    ['variant', 'string', "''", 'primary, muted, tinted, outline, danger or ghost. Empty means muted at the start, tinted at the end.'],
    [
      'bubbles',
      'array',
      '[]',
      'List of text or content (raw HTML), plus optional variant, collapsible (text only), href, button and attributes.',
    ],
    ['status', 'array', '[]', 'label, plus optional variant (neutral or danger).'],
    [
      'actions',
      'array',
      '[]',
      'List of buttons. Each takes the props of Button, plus optional tooltip. With an icon, only the icon shows.',
    ],
    [
      'actions[].tooltip',
      'array',
      '[]',
      'Props of Tooltip except trigger. id is required. Without content (raw HTML), it shows the label. side is bottom by default.',
    ],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the root element.'],
  ],
];
