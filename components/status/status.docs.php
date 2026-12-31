<?php

return [
  'title'         => 'Status',
  'description'   => 'Small colored dot with a label, for the current state of something.',
  'demo'          => [
    'items' => [
      ['label' => 'Online', 'variant' => 'success'],
      ['label' => 'Syncing', 'variant' => 'info'],
      ['label' => 'Offline', 'variant' => 'danger'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('status', ['label' => 'Online', 'variant' => 'success']); ?>

<?php // Inside another component, component_html() returns the status as HTML. ?>
<?php component('card', [
  'title'         => 'Sample service',
  'header_action' => component_html('status', ['label' => 'Online', 'variant' => 'success']),
]); ?>
CODE,
    'notes' => [
      'Keep the label to one or two words.',
      'Use the same variant for the same status on every page.',
      'Use a status for a state that can change, such as a service or a connection. For a category, use Badge.',
      'For the status of a person with a picture, use the status prop of Avatar.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['status', '<span> that sets the text size. The text color comes from around it.'],
    'parts' => [
      ['dot', 'The variant sets the color. Can hold an icon.'],
      ['label', 'The text. Can be hidden from view.'],
    ],
  ],
  'accessibility' => [
    'Color is only an extra cue. The label carries the meaning.',
    'Screen readers skip the dot and read the label.',
    'Leave the label empty only when the same text is already beside the dot.',
    'A hidden label helps screen readers only. Others see just the color, so add an icon or explain the dots nearby.',
    'If the label changes while the page is open, set role to status in attributes, so the new label is announced.',
  ],
  'examples'      => [
    [
      'title'       => 'Variants',
      'description' => 'The label must make sense without the color.',
      'items'       => [
        ['label' => 'Draft', 'variant' => 'neutral'],
        ['label' => 'Syncing', 'variant' => 'info'],
        ['label' => 'Online', 'variant' => 'success'],
        ['label' => 'Almost full', 'variant' => 'warning'],
        ['label' => 'At risk', 'variant' => 'caution'],
        ['label' => 'Failed', 'variant' => 'danger'],
        ['label' => 'Featured', 'variant' => 'highlight'],
      ],
    ],
    [
      'title'       => 'Sizes',
      'description' => 'Small for dense lists, medium beside body text, large beside a title.',
      'items'       => [
        ['label' => 'Online', 'variant' => 'success', 'size' => 'sm'],
        ['label' => 'Online', 'variant' => 'success', 'size' => 'md'],
        ['label' => 'Online', 'variant' => 'success', 'size' => 'lg'],
      ],
    ],
    [
      'title'       => 'With icon',
      'description' => 'An icon tells the statuses apart without color. The dot grows to fit it.',
      'items'       => [
        ['label' => 'Passed', 'variant' => 'success', 'icon' => 'check'],
        ['label' => 'Paused', 'variant' => 'neutral', 'icon' => 'minus'],
        ['label' => 'Failed', 'variant' => 'danger', 'icon' => 'x'],
      ],
    ],
    [
      'title'       => 'Hidden label',
      'description' => 'For tight spaces. Screen readers still read the label.',
      'items'       => [
        ['label' => 'Passed', 'label_hidden' => true, 'variant' => 'success', 'icon' => 'check'],
        ['label' => 'Failed', 'label_hidden' => true, 'variant' => 'danger', 'icon' => 'x'],
      ],
    ],
    [
      'title'       => 'In a card',
      'description' => 'The title names the thing, and the status shows its state.',
      'component'   => 'card',
      'items'       => [
        [
          'title'         => 'Sample service',
          'description'   => 'Sample description',
          'class'         => 'w-full max-w-xs',
          'header_action' => component_html('status', ['label' => 'Online', 'variant' => 'success']),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'         => 'Sample service',
  'description'   => 'Sample description',
  'header_action' => component_html('status', ['label' => 'Online', 'variant' => 'success']),
]); ?>
CODE,
    ],
  ],
  'related'       => ['badge', 'avatar', 'alert'],
  'props'         => [
    ['label', 'string', "''", 'Status text. Leave empty only when the text is already beside the dot.'],
    ['label_hidden', 'bool', 'false', 'Hides the label from view. Screen readers still read it.'],
    ['variant', 'string', "'neutral'", 'neutral, info, success, warning, caution, danger or highlight.'],
    ['size', 'string', "'md'", 'sm, md or lg. Sets the dot and the text.'],
    ['icon', 'string', "''", 'Icon name, shown inside the dot.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the root element.'],
  ],
];
