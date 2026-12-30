<?php

$sample_items = [
  ['src' => url('samples/homeware/dome-table-lamp.webp'), 'alt' => 'White table lamp with a dome shade'],
  ['src' => url('samples/homeware/dome-table-lamp-three-quarter.webp'), 'alt' => 'The lamp from slightly above'],
  ['src' => url('samples/homeware/dome-table-lamp-pair.webp'), 'alt' => 'The large and small lamp side by side'],
  ['src' => url('samples/homeware/design-studio.webp'), 'alt' => 'The lamp on a worktable'],
];

return [
  'title'         => 'Gallery',
  'description'   => 'Pictures of one subject: one large picture, with a thumbnail for each.',
  'demo'          => [
    'items' => [
      ['id' => 'demo-gallery', 'label' => 'Sample pictures', 'class' => 'max-w-medium', 'items' => $sample_items],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('gallery', [
  'id'    => 'room-gallery',
  'label' => 'Pictures of the room',
  'items' => [
    ['src' => asset('images/room-front.jpg'), 'alt' => 'The room from the door'],
    ['src' => asset('images/room-window.jpg'), 'alt' => 'The window side with two desks'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it when people need to look at several pictures of one subject, such as a product or a room.',
      'Put the most useful picture first. It loads before the others.',
      'Pictures are cropped to one ratio. The full picture shows in the lightbox.',
      'Up to five thumbnails fit in one row. More continue on the next row.',
      'For separate items with text, use carousel.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['gallery', 'Named group around the parts.'],
    'parts' => [
      ['stage', 'The large picture. Swipe to see the next, or press it for the full size.'],
      ['count', 'Position of the picture. Only on small screens.'],
      ['thumbs', 'One button per picture. Hidden on small screens.'],
      ['lightbox', 'The lightbox component, with every picture at full size.'],
    ],
  ],
  'accessibility' => [
    'Every picture needs an alt text. It also names its thumbnail and the button that opens it.',
    'The current thumbnail has aria-current and a border, so it does not depend on color alone.',
    'Only the large picture in view takes the Tab key.',
    'Without JavaScript the pictures still swipe, and the thumbnails are hidden.',
    'It moves at once when the device asks for reduced motion.',
  ],
  'examples'      => [
    [
      'title'       => 'Ratio',
      'description' => 'Set ratio to any ratio of the image component.',
      'items'       => [
        [
          'id'    => 'ratio-gallery',
          'label' => 'Sample pictures',
          'ratio' => 'photo',
          'class' => 'max-w-medium',
          'items' => $sample_items,
        ],
      ],
    ],
    [
      'title'       => 'One picture',
      'description' => 'One picture has no thumbnails or count, and still opens at full size.',
      'items'       => [
        ['id' => 'single-gallery', 'label' => 'Sample picture', 'class' => 'max-w-xs', 'items' => [$sample_items[0]]],
      ],
    ],
  ],
  'related'       => ['lightbox', 'carousel', 'image'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['label', 'string', "''", 'Name of the gallery for screen readers. Required.'],
    ['items', 'array', '[]', 'List of pictures: src, alt, caption and thumb. The caption shows in the lightbox.'],
    ['ratio', 'string', "'square'", 'square, photo, portrait or video.'],
    ['class', 'string', "''", 'Extra layout classes, such as a width.'],
  ],
];
