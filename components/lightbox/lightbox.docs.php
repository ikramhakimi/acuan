<?php

$sample_video = [
  'type'    => 'video',
  'src'     => url('samples/homeware/lamp-push-in.mp4'),
  'alt'     => 'A table lamp turning on in a white room',
  'poster'  => url('samples/homeware/lamp-push-in-poster.webp'),
  'caption' => 'Videos pause when you move on or close the lightbox.',
];

$sample_items = [
  [
    'src'     => url('samples/homeware/design-studio.webp'),
    'alt'     => 'White worktable with a lamp, a stool and a wall shelf',
    'caption' => 'Each item can have its own caption.',
  ],
  ['src' => url('samples/homeware/stool-stack.webp'), 'alt' => 'Canister, bowl and mug stacked on a stool'],
  ['src' => url('samples/homeware/dome-table-lamp.webp'), 'alt' => 'White table lamp with a dome shade'],
  $sample_video,
];

return [
  'title'         => 'Lightbox',
  'description'   => 'Shows images and videos at full size above the page, one at a time.',
  'demo'          => [
    'items' => [
      ['id' => 'demo-lightbox', 'label' => 'Sample gallery', 'items' => $sample_items],
    ],
    'code'  => <<<'CODE'
<?php component('lightbox', [
  'id'    => 'demo-lightbox',
  'label' => 'Sample gallery',
  'items' => [
    [
      'src'     => url('samples/homeware/design-studio.webp'),
      'alt'     => 'White worktable with a lamp, a stool and a wall shelf',
      'caption' => 'Each item can have its own caption.',
    ],
    ['src' => url('samples/homeware/stool-stack.webp'), 'alt' => 'Canister, bowl and mug stacked on a stool'],
    ['src' => url('samples/homeware/dome-table-lamp.webp'), 'alt' => 'White table lamp with a dome shade'],
    [
      'type'    => 'video',
      'src'     => url('samples/homeware/lamp-push-in.mp4'),
      'alt'     => 'A table lamp turning on in a white room',
      'poster'  => url('samples/homeware/lamp-push-in-poster.webp'),
      'caption' => 'Videos pause when you move on or close the lightbox.',
    ],
  ],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php // Opens on the third item from a button elsewhere on the page. ?>
<?php component('button', [
  'label'      => 'See the floor plan',
  'class'      => 'js-dialog-open',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'building-lightbox', 'data-lightbox-index' => '2'],
]); ?>

<?php component('lightbox', [
  'id'         => 'building-lightbox',
  'label'      => 'Building',
  'items'      => $items,
  'thumbnails' => false,
]); ?>
CODE,
    'notes' => [
      'Use it to look closer. People must not need it to understand the page.',
      'Pass small files as thumb when the originals are large.',
      'For text, forms or a decision, use dialog.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['lightbox', 'Native <dialog> that fills the screen, with its thumbnails or trigger button before it.'],
    'parts' => [
      ['toolbar', 'Count and close button.'],
      ['stage', 'The current item with its caption, and the previous and next buttons.'],
      ['strip', 'A small button for every item. Only with two or more.'],
    ],
  ],
  'accessibility' => [
    'Left and Right move between items. In a video they move through the video instead.',
    'Escape, the close button or a click beside the item closes it. Focus returns to the opener.',
    'The new item and its position are announced when it changes.',
    'The alt text also names the thumbnail, so every item needs one.',
    'Movement is off when the device asks for reduced motion.',
  ],
  'examples'      => [
    [
      'title'       => 'Gallery',
      'description' => 'Each thumbnail opens its own item. After the last item comes the first.',
      'items'       => [
        ['id' => 'gallery-lightbox', 'label' => 'Sample gallery', 'items' => $sample_items],
      ],
      'code'        => <<<'CODE'
<?php component('lightbox', ['id' => 'gallery-lightbox', 'label' => 'Sample gallery', 'items' => $items]); ?>
CODE,
    ],
    [
      'title'       => 'One image',
      'description' => 'One item has no count, arrows or strip.',
      'items'       => [
        [
          'id'    => 'image-lightbox',
          'label' => 'Sample image',
          'class' => 'max-w-xs',
          'items' => [$sample_items[0]],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('lightbox', [
  'id'    => 'image-lightbox',
  'label' => 'Sample image',
  'class' => 'max-w-xs',
  'items' => [
    ['src' => $src, 'alt' => $alt, 'caption' => 'Each item can have its own caption.'],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Video from a button',
      'description' => 'A trigger replaces the thumbnails.',
      'items'       => [
        [
          'id'      => 'video-lightbox',
          'label'   => 'Sample video',
          'trigger' => ['label' => 'Watch the Video', 'variant' => 'secondary', 'icon' => 'play'],
          'items'   => [$sample_video],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('lightbox', [
  'id'      => 'video-lightbox',
  'label'   => 'Sample video',
  'trigger' => ['label' => 'Watch the Video', 'variant' => 'secondary', 'icon' => 'play'],
  'items'   => [
    ['type' => 'video', 'src' => $src, 'alt' => $alt, 'poster' => $poster],
  ],
]); ?>
CODE,
    ],
  ],
  'related'       => ['image', 'video', 'dialog'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required.'],
    ['label', 'string', "''", 'Name of the lightbox for screen readers. Required.'],
    ['items', 'array', '[]', 'List of items: src, alt, caption and thumb. A video also takes type, poster, mime and tracks.'],
    ['trigger', 'array', '[]', 'Button props. Replaces the thumbnails.'],
    ['thumbnails', 'bool', 'true', 'Shows thumbnails that open the lightbox. Turn off to open it from elsewhere.'],
    ['class', 'string', "''", 'Extra layout classes on the thumbnails, such as a width.'],
    ['preview', 'bool', 'false', 'Shows it open in the page. For docs only. Everything in it works, except the close button.'],
  ],
];
