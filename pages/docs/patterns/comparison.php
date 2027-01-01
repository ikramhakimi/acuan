<?= $pattern_card([
  'title'       => 'One room, two hours',
  'description' => 'Drag the handle to see what a sofa, a side table and a lamp do.',
  'content'     => component_html('comparison', [
    'before' => ['src' => asset('samples/homeware/empty-room.webp'), 'alt' => 'Empty white room with a window', 'label' => 'Before'],
    'after'  => [
      'src'   => asset('samples/homeware/furnished-room.webp'),
      'alt'   => 'The same room with a sofa, a side table and a lamp',
      'label' => 'After',
    ],
    'label'  => 'Divider between the empty and furnished room',
  ]),
]); ?>
