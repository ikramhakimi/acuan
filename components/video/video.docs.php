<?php

$sample = [
  'src'    => url('samples/homeware/lamp-push-in.mp4'),
  'label'  => 'A table lamp turning on in a white room',
  'poster' => url('samples/homeware/lamp-push-in-poster.webp'),
];

return [
  'title'         => 'Video',
  'description'   => 'Video file in the browser’s own player. To open it at full size, use Lightbox.',
  'demo'          => [
    'items' => [$sample + ['class' => 'max-w-medium']],
    'code'  => <<<'CODE'
<?php component('video', [
  'src'    => url('samples/homeware/lamp-push-in.mp4'),
  'label'  => 'A table lamp turning on in a white room',
  'poster' => url('samples/homeware/lamp-push-in-poster.webp'),
  'class'  => 'max-w-medium',
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('video', [
  'src'    => asset('videos/tour.mp4'),
  'label'  => 'Tour of the building',
  'poster' => asset('videos/tour.jpg'),
  'tracks' => [
    ['src' => asset('videos/tour.vtt'), 'srclang' => 'en', 'label' => 'English', 'default' => true],
  ],
]); ?>
CODE,
    'notes' => [
      'Use MP4 with H.264, which every current browser plays.',
      'Always set a poster. The video then loads only when someone plays it.',
      'Do not start a video on its own.',
      'It plays files only. YouTube and similar players are not supported.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['video', '<figure> that sets the width.'],
    'parts' => [
      ['media', 'The <video>, with its source and captions.'],
      ['caption', 'Optional text under the video.'],
    ],
  ],
  'accessibility' => [
    'The label names the video for screen readers.',
    'Add captions to any video with speech, using tracks.',
    'The browser’s own controls work with a keyboard.',
    'In a dialog or lightbox, the video pauses when it closes.',
  ],
  'examples'      => [
    [
      'title'       => 'Captions',
      'description' => 'Each track is a WebVTT file. Mark one as default to show it from the start.',
      'items'       => [
        $sample + [
          'caption' => 'Sample caption under the video.',
          'class'   => 'max-w-medium',
          'tracks'  => [
            [
              'src'     => url('samples/homeware/lamp-push-in.vtt'),
              'srclang' => 'en',
              'label'   => 'English',
              'default' => true,
            ],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('video', [
  'src'     => url('samples/homeware/lamp-push-in.mp4'),
  'label'   => 'A table lamp turning on in a white room',
  'poster'  => url('samples/homeware/lamp-push-in-poster.webp'),
  'caption' => 'Sample caption under the video.',
  'tracks'  => [
    ['src' => url('samples/homeware/lamp-push-in.vtt'), 'srclang' => 'en', 'label' => 'English', 'default' => true],
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Ratios',
      'description' => 'video is 16:9, photo is 4:3, square is 1:1 and portrait is 9:16. contain adds bars, cover crops.',
      'items'       => [
        $sample + ['ratio' => 'square', 'caption' => 'square, contain', 'class' => 'max-w-56'],
        $sample + ['ratio' => 'square', 'fit' => 'cover', 'caption' => 'square, cover', 'class' => 'max-w-56'],
      ],
      'code'        => <<<'CODE'
<?php component('video', ['src' => $src, 'label' => $label, 'poster' => $poster, 'ratio' => 'square', 'fit' => 'cover']); ?>
CODE,
    ],
  ],
  'related'       => ['lightbox', 'image', 'card'],
  'props'         => [
    ['src', 'string', "''", 'Video address. Required.'],
    ['type', 'string', "'video/mp4'", 'File type of the video.'],
    ['label', 'string', "''", 'Name for screen readers. Required.'],
    ['poster', 'string', "''", 'Image to show before the video plays.'],
    ['tracks', 'array', '[]', 'List of <track> attributes: src, srclang, label and default. kind is captions unless set.'],
    ['caption', 'string', "''", 'Text under the video.'],
    ['ratio', 'string', "'video'", 'video, auto, photo, square or portrait.'],
    ['fit', 'string', "'contain'", 'contain or cover.'],
    ['variant', 'string', "'default'", 'default has rounded corners. flush has none.'],
    ['class', 'string', "''", 'Extra layout classes, such as a width.'],
    ['attributes', 'array', '[]', 'Extra attributes on the <video>, such as loop or muted.'],
  ],
];
