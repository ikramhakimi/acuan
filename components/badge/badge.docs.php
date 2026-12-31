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
      ['dot', 'Optional. A small circle in a softer shade of the text color, before the label.'],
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
        ['label' => 'At risk', 'variant' => 'caution'],
        ['label' => 'Cancelled', 'variant' => 'danger'],
        ['label' => 'New', 'variant' => 'highlight'],
      ],
    ],
    [
      'title'       => 'Sizes',
      'description' => 'Small is the default. Medium matches interface text, for a badge beside a title or on its own.',
      'items'       => [
        ['label' => 'Confirmed', 'variant' => 'success', 'size' => 'sm'],
        ['label' => 'Confirmed', 'variant' => 'success', 'size' => 'md'],
        ['label' => 'Confirmed', 'variant' => 'success', 'size' => 'md', 'dot' => true],
      ],
    ],
    [
      'title'       => 'With a dot',
      'description' => 'Set dot for a status, so it stands apart from a category.',
      'items'       => [
        ['label' => 'Draft', 'variant' => 'neutral', 'dot' => true],
        ['label' => 'Scheduled', 'variant' => 'info', 'dot' => true],
        ['label' => 'Confirmed', 'variant' => 'success', 'dot' => true],
        ['label' => 'Pending', 'variant' => 'warning', 'dot' => true],
        ['label' => 'Cancelled', 'variant' => 'danger', 'dot' => true],
      ],
    ],
  ],
  'related'       => ['status', 'alert', 'card', 'button'],
  'props'         => [
    ['label', 'string', "''", 'Badge text.'],
    ['variant', 'string', "'neutral'", 'neutral, info, success, warning, caution, danger or highlight.'],
    ['size', 'string', "'sm'", 'sm (12px text, 24px high) or md (14px text, 26px high).'],
    ['dot', 'bool', 'false', 'Shows a dot before the label.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
