<?php

return [
  'title'         => 'Badge',
  'description'   => 'Short, non-interactive label for a status or category.',
  'demo'          => [
    'items' => [
      ['label' => 'Confirmed', 'variant' => 'success'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('badge', ['label' => 'Pending', 'variant' => 'warning']); ?>

<?php // Inside another component, component_html() returns the badge as HTML. ?>
<?php component('card', [
  'title'         => 'Meeting request',
  'header_action' => component_html('badge', ['label' => 'Pending', 'variant' => 'warning']),
]); ?>
CODE,
    'notes' => [
      'Keep the label to one or two words.',
      'Use the same variant for the same status on every page.',
      'A badge cannot be clicked. For an action, use a small button.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['badge', 'A single <span>. The variant sets the color.'],
    'parts' => [
      ['label', 'The text. Always required.'],
    ],
  ],
  'accessibility' => [
    'Color is only an extra cue. The label carries the meaning.',
    'It is plain text to screen readers, so place it beside the thing it describes.',
  ],
  'examples'      => [
    [
      'title'       => 'Variants',
      'description' => 'The label must make sense without the color.',
      'items'       => [
        ['label' => 'Draft', 'variant' => 'neutral'],
        ['label' => 'Scheduled', 'variant' => 'info'],
        ['label' => 'Confirmed', 'variant' => 'success'],
        ['label' => 'Pending', 'variant' => 'warning'],
        ['label' => 'Cancelled', 'variant' => 'danger'],
      ],
    ],
  ],
  'related'       => ['status', 'alert', 'card', 'button'],
  'props'         => [
    ['label', 'string', "''", 'Badge text.'],
    ['variant', 'string', "'neutral'", 'neutral, info, success, warning or danger.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
