<?php

return [
  'title'         => 'Icon',
  'description'   => 'Inline SVG icon that takes the current text color. See Foundations for the full set.',
  'demo'          => [
    'items' => [
      ['name' => 'calendar', 'size' => 'lg'],
      ['name' => 'clock', 'size' => 'lg'],
      ['name' => 'map-pin', 'size' => 'lg'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<p class="flex items-center gap-related">
  <?php component('icon', ['name' => 'clock']); ?>
  Opening hours
</p>
CODE,
    'notes' => [
      'Pair an icon with text unless its meaning is obvious, such as close or search.',
      'In a button, use the button’s own icon prop.',
      'To add one, save its Lucide SVG in components/icon/svg/.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['icon', 'A single <svg> that takes the text color.'],
    'parts' => [
      ['label', 'Optional name for screen readers. Not visible.'],
    ],
  ],
  'accessibility' => [
    'Without a label, screen readers skip the icon. That is right beside text.',
    'With a label, it is announced as an image.',
    'For an icon-only action, label the button, not the icon.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'Use sm beside text-xs and text-sm, and in menu and list rows. Use md beside other body text, and lg beside text-lg or on its own.',
      'items'       => [
        ['name' => 'calendar', 'size' => 'sm'],
        ['name' => 'calendar', 'size' => 'md'],
        ['name' => 'calendar', 'size' => 'lg'],
      ],
    ],
    [
      'title'       => 'Color',
      'description' => 'Set a text color on the icon or its parent.',
      'items'       => [
        ['name' => 'circle-check', 'class' => 'text-success'],
        ['name' => 'circle-alert', 'class' => 'text-danger'],
      ],
    ],
    [
      'title'       => 'Label',
      'description' => 'Set a label only when the icon has no text beside it.',
      'items'       => [
        ['name' => 'phone', 'label' => 'Phone'],
      ],
    ],
  ],
  'related'       => ['button', 'link'],
  'props'         => [
    ['name', 'string', "''", 'File name in components/icon/svg/, without .svg.'],
    ['size', 'string', "'md'", 'sm (16px), md (20px) or lg (24px).'],
    ['label', 'string', "''", 'Text for screen readers. Leave empty for decorative icons.'],
    ['class', 'string', "''", 'Extra classes, such as a text color.'],
  ],
];
