<?php

return [
  'title'         => 'Field group',
  'description'   => 'Even space between fields, and the width that responsive fields follow.',
  'demo'          => [
    'items' => [
      [
        'class'   => 'max-w-medium',
        'content' => component_html('input', ['label' => 'Display name', 'name' => 'demo_display_name', 'hint' => 'Shown to your team.', 'orientation' => 'responsive'])
          . component_html('select', ['label' => 'Language', 'name' => 'demo_language', 'options' => ['en' => 'English', 'ms' => 'Malay'], 'orientation' => 'responsive']),
      ],
    ],
    'code'  => <<<'CODE'
<?php component('field-group', [
  'class'   => 'max-w-medium',
  'content' => component_html('input', ['label' => 'Display name', 'name' => 'demo_display_name', 'hint' => 'Shown to your team.', 'orientation' => 'responsive'])
    . component_html('select', ['label' => 'Language', 'name' => 'demo_language', 'options' => ['en' => 'English', 'ms' => 'Malay'], 'orientation' => 'responsive']),
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php ob_start(); ?>
<?php component('input', ['label' => 'Display name', 'name' => 'display_name', 'orientation' => 'responsive']); ?>
<?php component('input', ['label' => 'Job title', 'name' => 'job_title', 'orientation' => 'responsive']); ?>
<?php component('field-group', ['content' => ob_get_clean()]); ?>
CODE,
    'notes' => [
      'Form already spaces its fields. Add a field group for responsive fields, or for fields outside a form.',
      'Responsive fields change to a row when the group is at least 448px wide (--container-narrow).',
      'Use the same orientation for every field in a group.',
      'To name the group for everyone, use fieldset.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['field-group', 'Grid with the same space between every part.'],
    'parts' => [
      ['content', 'Fields, fieldsets and separators, as raw HTML.'],
    ],
  ],
  'accessibility' => [
    'It only sets the layout. Screen readers do not announce it.',
    'Label, hint and error stay linked to their control in a row and in a column.',
  ],
  'examples'      => [
    [
      'title'       => 'With a separator',
      'description' => 'Two ways to give the same information.',
      'items'       => [
        [
          'class'   => 'max-w-narrow',
          'content' => component_html('input', ['label' => 'Booking number', 'name' => 'group_booking'])
            . component_html('separator', ['label' => 'or'])
            . component_html('input', ['label' => 'Email', 'name' => 'group_email', 'type' => 'email']),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('field-group', [
  'class'   => 'max-w-narrow',
  'content' => component_html('input', ['label' => 'Booking number', 'name' => 'group_booking'])
    . component_html('separator', ['label' => 'or'])
    . component_html('input', ['label' => 'Email', 'name' => 'group_email', 'type' => 'email']),
]); ?>
CODE,
    ],
  ],
  'related'       => ['field', 'fieldset', 'separator'],
  'props'         => [
    ['content', 'HTML string', "''", 'Raw HTML, usually from component_html().'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
