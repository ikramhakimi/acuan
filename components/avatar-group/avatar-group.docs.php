<?php

$sample_people = [
  ['name' => 'Alex Tan', 'src' => url('images/avatars/female-01.jpeg')],
  ['name' => 'Sam Lee', 'src' => url('images/avatars/male-01.jpeg')],
  ['name' => 'Kim Wong', 'src' => url('images/avatars/female-02.jpeg')],
  ['name' => 'Robin Shah', 'src' => url('images/avatars/male-02.jpeg')],
  ['name' => 'Jamie Lim', 'src' => url('images/avatars/female-03.jpeg')],
];

return [
  'title'         => 'Avatar group',
  'description'   => 'Several people in a row of overlapping avatars, with a count for the rest.',
  'demo'          => [
    'items' => [
      ['label' => 'Sample team', 'items' => $sample_people, 'max' => 3],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('avatar-group', [
  'label' => 'Project members',
  'max'   => 3,
  'items' => [
    ['name' => 'Alex Tan', 'src' => $photo_url],
    ['name' => 'Sam Lee'],
    ['name' => 'Kim Wong'],
    ['name' => 'Robin Shah'],
  ],
]); ?>
CODE,
    'notes' => [
      'Show three to five avatars, and let the count cover the rest.',
      'Leave out status. The next avatar covers part of it.',
      'When people need to read the names, use a list with the name beside each avatar.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['avatar-group', '<ul> that sets the overlap.'],
    'parts' => [
      ['item', '<li> with one avatar.'],
      ['count', 'Optional last item, such as +2.'],
    ],
  ],
  'accessibility' => [
    'Screen readers get a list with every name shown, and the count as “2 more”.',
    'Set a label that says who the people are.',
    'The count cannot be clicked. To show everyone, put a link or button beside the group.',
  ],
  'examples'      => [
    [
      'title'       => 'All avatars',
      'description' => 'Without max, everyone in the list is shown.',
      'items'       => [
        ['label' => 'Sample team', 'items' => array_slice($sample_people, 0, 3)],
      ],
    ],
    [
      'title'       => 'Count',
      'description' => 'Set total when the full number is larger than the list you pass.',
      'items'       => [
        ['label' => 'Sample team', 'items' => array_slice($sample_people, 0, 3), 'total' => 24],
      ],
    ],
    [
      'title'       => 'Sizes',
      'description' => 'The size applies to every avatar and the count.',
      'items'       => array_map(fn ($size) => [
        'label' => 'Sample team, ' . $size,
        'items' => $sample_people,
        'max'   => 3,
        'size'  => $size,
      ], ['sm', 'md', 'lg']),
      'code'        => <<<'CODE'
<?php component('avatar-group', ['label' => 'Sample team', 'items' => $people, 'max' => 3, 'size' => 'sm']); ?>
CODE,
    ],
  ],
  'related'       => ['avatar', 'badge', 'table'],
  'props'         => [
    ['label', 'string', "''", 'Names the group for screen readers. Required.'],
    ['items', 'array', '[]', 'List of avatars. Each takes the props of Avatar.'],
    ['max', 'int', '0', 'How many avatars to show before the count. 0 shows all.'],
    ['total', 'int', '0', 'Full number of people, when it is larger than the list.'],
    ['size', 'string', "'md'", 'sm, md or lg.'],
    ['class', 'string', "''", 'Extra layout classes.'],
  ],
];
