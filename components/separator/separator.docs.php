<?php

return [
  'title'         => 'Separator',
  'description'   => 'Line between two groups, with an optional word such as “or”.',
  'demo'          => [
    'items' => [
      ['label' => 'or', 'class' => 'max-w-narrow'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('separator', ['label' => 'or']); ?>
CODE,
    'notes' => [
      'Try spacing first. See Foundations, Dividers.',
      'Use a label only between two alternatives.',
      'It has no space of its own. The gap or margin around it sets that.',
      'For lines between list rows or table rows, use the divide utilities.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['separator', 'A single line, or a row when there is a label.'],
    'parts' => [
      ['line', 'One on each side of the label.'],
      ['label', 'Optional short text.'],
    ],
  ],
  'accessibility' => [
    'Without a label it is an <hr>, which screen readers announce as a separator.',
    'With a label, only the text is read. The lines are hidden.',
  ],
  'examples'      => [
    [
      'title'       => 'With a label',
      'description' => 'Between two ways to do the same thing.',
      'items'       => [['label' => 'or', 'class' => 'max-w-narrow']],
    ],
    [
      'title'       => 'Line only',
      'description' => 'When the topic changes and no heading says so.',
      'items'       => [['class' => 'max-w-narrow']],
    ],
  ],
  'related'       => ['field-group', 'fieldset', 'card'],
  'props'         => [
    ['label', 'string', "''", 'Text in the middle of the line.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
