<?php

return [
  'title'         => 'Image',
  'description'   => 'Image with a fixed ratio and an optional caption. To open it at full size, use Lightbox.',
  'demo'          => [
    'items' => [
      [
        'src'     => url('samples/homeware/wall-shelves.webp'),
        'alt'     => 'Two white shelves with a vase, a mug, a bowl, a canister and a lamp',
        'caption' => 'Sample caption.',
        'ratio'   => 'video',
        'class'   => 'max-w-medium',
      ],
    ],
    'code'  => <<<'CODE'
<?php component('image', [
  'src'     => url('samples/homeware/wall-shelves.webp'),
  'alt'     => 'Two white shelves with a vase, a mug, a bowl, a canister and a lamp',
  'caption' => 'Sample caption.',
  'ratio'   => 'video',
  'class'   => 'max-w-medium',
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php // Width and height keep the space free while an image with its own ratio loads. ?>
<?php component('image', [
  'src'        => asset('images/team.jpg'),
  'alt'        => 'Four people around a table',
  'attributes' => ['width' => 1600, 'height' => 1067],
]); ?>
CODE,
    'notes' => [
      'Set a ratio when images sit side by side, so they line up.',
      'cover crops to fill the ratio. Use contain when every part must show, such as a diagram.',
      'The edge keeps a pale picture apart from a pale page. Do not add a border or overlay-border around the component.',
      'Images load when they come near the screen. For the first one in view, pass loading as eager.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['image', '<figure> that sets the width.'],
    'parts' => [
      ['media', 'The <img>, with a thin edge, on the media background while it loads.'],
      ['caption', 'Optional text under the image.'],
    ],
  ],
  'accessibility' => [
    'Describe what the image shows in alt. Leave it empty only when the image is decoration.',
    'Do not repeat the caption in alt.',
  ],
  'examples'      => [
    [
      'title'       => 'Ratios',
      'description' => 'video is 16:9, photo is 4:3, square is 1:1 and portrait is 3:4. auto keeps the ratio of the file.',
      'items'       => array_map(fn ($ratio) => [
        'src'     => url('samples/homeware/desk-flat-lay.webp'),
        'alt'     => 'Blank notebook, pen, mug and bowl on a desk',
        'caption' => $ratio,
        'ratio'   => $ratio,
        'class'   => 'max-w-40',
      ], ['auto', 'video', 'photo', 'square', 'portrait']),
      'code'        => <<<'CODE'
<?php component('image', ['src' => $src, 'alt' => $alt, 'ratio' => 'square']); ?>
CODE,
    ],
    [
      'title'       => 'Fit',
      'description' => 'The same portrait in a 16:9 space: cover crops it, contain shows all of it.',
      'items'       => array_map(fn ($fit) => [
        'src'     => url('samples/homeware/stool-stack.webp'),
        'alt'     => 'Canister, bowl and mug stacked on a stool',
        'caption' => $fit,
        'ratio'   => 'video',
        'fit'     => $fit,
        'class'   => 'max-w-xs',
      ], ['cover', 'contain']),
      'code'        => <<<'CODE'
<?php component('image', ['src' => $src, 'alt' => $alt, 'ratio' => 'video', 'fit' => 'contain']); ?>
CODE,
    ],
    [
      'title'       => 'In a card',
      'description' => 'Use flush, so the card sets the corners and the edge.',
      'component'   => 'card',
      'items'       => [
        [
          'title'       => 'Sample card',
          'description' => 'Sample description.',
          'class'       => 'max-w-xs',
          'media'       => component_html('image', [
            'src'     => url('samples/homeware/rounded-vase.webp'),
            'ratio'   => 'video',
            'variant' => 'flush',
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'       => 'Sample card',
  'description' => 'Sample description.',
  'media'       => component_html('image', ['src' => $src, 'ratio' => 'video', 'variant' => 'flush']),
]); ?>
CODE,
    ],
  ],
  'related'       => ['lightbox', 'video', 'card'],
  'props'         => [
    ['src', 'string', "''", 'Image address. Required.'],
    ['alt', 'string', "''", 'What the image shows. Leave empty for decoration.'],
    ['caption', 'string', "''", 'Text under the image.'],
    ['ratio', 'string', "'auto'", 'auto, video, photo, square or portrait.'],
    ['fit', 'string', "'cover'", 'cover or contain.'],
    ['variant', 'string', "'default'", 'default has rounded corners and a thin edge. flush has neither.'],
    ['class', 'string', "''", 'Extra layout classes, such as a width.'],
    ['attributes', 'array', '[]', 'Extra attributes on the <img>, such as width, height, srcset or loading.'],
  ],
];
