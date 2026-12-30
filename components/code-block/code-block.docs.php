<?php

return [
  'title'         => 'Code block',
  'description'   => 'Shows code with a button that copies it. Made for these docs.',
  'demo'          => [
    'items' => [
      ['label' => 'Button code', 'code' => "<?php component('button', ['label' => 'Save Changes']); ?>"],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('code-block', [
  'code'  => component_snippet('badge', ['label' => 'Pending']),
  'label' => 'Badge code',
]); ?>
CODE,
    'notes' => [
      'Give each block on a page its own label.',
      'Toast feedback needs the toast component on the page. The label starts the message, such as “Badge code copied”.',
      'For a word of code inside a sentence, use font-mono instead.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['code-block', 'Wrapper that keeps the button in place.'],
    'parts' => [
      ['content', 'The code, in a <pre> that scrolls sideways.'],
      ['status', 'Says “Copied”, or what to do when copying fails. A toast says it instead with toast feedback.'],
      ['copy', 'Button that copies all of the code. With toast feedback it has a tooltip, and a check for 10 seconds after copying.'],
    ],
  ],
  'accessibility' => [
    'The code can be focused, so arrow keys scroll it.',
    'The copy result is announced and also shown, beside the button or in a toast.',
    'If the browser blocks copying, the code is selected so it can be copied by keyboard.',
  ],
  'examples'      => [
    [
      'title'       => 'PHP',
      'description' => 'Names are dark and values are indigo. Colors are added on the server.',
      'items'       => [
        [
          'label' => 'Badge code',
          'code'  => "<?php component('badge', [\n  'label' => 'Pending', // Sample label\n]); ?>",
        ],
      ],
    ],
    [
      'title'       => 'Plain text',
      'description' => 'For commands and other languages.',
      'items'       => [
        ['label' => 'Development command', 'code' => 'npm run dev', 'language' => 'text'],
      ],
    ],
    [
      'title'       => 'Toast feedback',
      'description' => 'Confirms with a toast. The button has a tooltip and shows a check for 10 seconds.',
      'items'       => [
        ['label' => 'Build command', 'code' => 'npm run build', 'language' => 'text', 'feedback' => 'toast'],
      ],
    ],
  ],
  'related'       => ['tabs', 'button', 'toast', 'tooltip'],
  'props'         => [
    ['code', 'string', "''", 'The code to show. It is escaped for you.'],
    ['label', 'string', "'Code'", 'Name for screen readers. Say what the code is for.'],
    ['language', 'string', "'php'", 'php or text. Only php is colored.'],
    ['variant', 'string', "'framed'", 'framed, or flush inside another frame, such as framed tabs.'],
    ['feedback', 'string', "'inline'", 'inline, or toast to confirm with a toast.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
  ],
];
