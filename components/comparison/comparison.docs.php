<?php

$sample_before = [
  'src' => url('samples/garden/bare-bed.webp'),
  'alt' => 'Wooden garden bed with bare soil, next to a watering can',
];

$sample_after = [
  'src' => url('samples/garden/planted-bed.webp'),
  'alt' => 'The same bed full of cabbages, lettuces, carrots, tomatoes and marigolds',
];

$sample_wireframe = <<<'HTML'
<div class="flex size-full flex-col items-center justify-center gap-item bg-muted p-container-lg">
  <div class="h-6 w-32 rounded-item bg-pressed"></div>
  <div class="h-5 w-40 rounded-item bg-hover"></div>
  <div class="h-9 w-32 rounded-control bg-pressed"></div>
</div>
HTML;

$sample_layout = <<<'HTML'
<div class="flex size-full flex-col items-center justify-center gap-item bg-inverse p-container-lg text-on-inverse">
  <p class="text-card-title">Sample title</p>
  <p>Sample description.</p>
  <span class="flex h-control-md w-32 items-center justify-center rounded-control bg-primary font-medium text-on-primary">Sample Action</span>
</div>
HTML;

$sample_tabs = [
  ['label' => 'Version 1', 'after' => $sample_after],
  ['label' => 'Version 2', 'after' => ['alt' => 'The planted bed in a warm tone', 'class' => 'sepia'] + $sample_after],
  ['label' => 'Version 3', 'after' => ['alt' => 'The planted bed in dim light', 'class' => 'brightness-75'] + $sample_after],
];

return [
  'title'         => 'Comparison',
  'description'   => 'Two versions of a picture or layout in one frame, with a divider that moves between them.',
  'demo'          => [
    'items' => [
      [
        'before' => $sample_before + ['label' => 'Before'],
        'after'  => $sample_after + ['label' => 'After'],
        'label'  => 'Divider between the bare and planted garden bed',
        'class'  => 'max-w-medium',
      ],
    ],
    'code'  => <<<'CODE'
<?php component('comparison', [
  'before' => [
    'src'   => url('samples/garden/bare-bed.webp'),
    'alt'   => 'Wooden garden bed with bare soil, next to a watering can',
    'label' => 'Before',
  ],
  'after'  => [
    'src'   => url('samples/garden/planted-bed.webp'),
    'alt'   => 'The same bed full of cabbages, lettuces, carrots, tomatoes and marigolds',
    'label' => 'After',
  ],
  'label'  => 'Divider between the bare and planted garden bed',
  'class'  => 'max-w-medium',
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('comparison', [
  'before'  => ['src' => asset('images/scan.jpg'), 'alt' => 'Scanned photo with scratches', 'label' => 'Scan'],
  'after'   => ['src' => asset('images/restored.jpg'), 'alt' => 'The same photo without scratches', 'label' => 'Restored'],
  'label'   => 'Divider between scan and restored photo',
  'ratio'   => 'photo',
  'caption' => 'Drag to compare the scan with the restored photo.',
]); ?>
CODE,
    'notes' => [
      'Use two versions with the same framing, so every point lines up across the divider.',
      'Both images are cropped to fill the ratio. Choose the ratio closest to the files.',
      'For pictures that do not line up, show two images side by side or use lightbox.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['comparison', '<figure> that sets the width.'],
    'parts' => [
      ['frame', 'Keeps the ratio and takes the drag, on its whole surface.'],
      ['before', 'Left layer: an image or HTML, with an optional label.'],
      ['after', 'Right layer, built the same way.'],
      ['control', 'Visually hidden range input that holds the position.'],
      ['handle', 'The line and its round grip.'],
      ['info', 'Optional avatar, title and detail over the bottom of the frame.'],
      ['tabs', 'Optional radio buttons on a dark see-through bar. They swap the after layer.'],
      ['caption', 'Optional text under the frame.'],
    ],
  ],
  'accessibility' => [
    'The divider is a native slider from 0 to 100%. Name both versions in label.',
    'Arrow keys move it by one step, and Page Up and Page Down move it further. Home and End go to the edges.',
    'Screen readers read both layers, whatever the divider hides. Describe the difference in alt.',
    'Tabs are native radio buttons: Tab reaches the chosen one and arrow keys change it.',
    'The avatar is decorative, because the title beside it says the same.',
    'On touch screens, a sideways drag moves the divider and an up or down drag scrolls the page.',
  ],
  'examples'      => [
    [
      'title'       => 'Without labels',
      'description' => 'Leave the labels out when the difference is clear. This one starts at 25%.',
      'items'       => [
        [
          'before'  => $sample_before,
          'after'   => $sample_after,
          'label'   => 'Divider between the bare and planted garden bed, without labels',
          'value'   => 25,
          'caption' => 'Sample caption.',
          'class'   => 'max-w-medium',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('comparison', [
  'before'  => ['src' => $before_src, 'alt' => $before_alt],
  'after'   => ['src' => $after_src, 'alt' => $after_alt],
  'label'   => 'Divider between the bare and planted garden bed',
  'value'   => 25,
  'caption' => 'Sample caption.',
]); ?>
CODE,
    ],
    [
      'title'       => 'Ratio on desktop',
      'description' => 'Taller on phones, wider from 1024px. Resize the window to see it change.',
      'items'       => [
        [
          'before'        => $sample_before,
          'after'         => $sample_after,
          'label'         => 'Divider between the bare and planted garden bed, with two ratios',
          'ratio'         => 'photo',
          'ratio_desktop' => 'video',
          'class'         => 'max-w-medium',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('comparison', [
  'before'        => ['src' => $before_src, 'alt' => $before_alt],
  'after'         => ['src' => $after_src, 'alt' => $after_alt],
  'label'         => 'Divider between the bare and planted garden bed',
  'ratio'         => 'photo',
  'ratio_desktop' => 'video',
]); ?>
CODE,
    ],
    [
      'title'       => 'With tabs',
      'description' => 'Each tab swaps the right picture and its label. The left picture stays.',
      'items'       => [
        [
          'id'     => 'comparison-tabs',
          'before' => $sample_before + ['label' => 'Before'],
          'tabs'   => $sample_tabs,
          'label'  => 'Divider between the bare garden bed and the chosen version',
          'ratio'  => 'square',
          'class'  => 'max-w-narrow',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('comparison', [
  'id'     => 'progress',
  'before' => ['src' => $before_src, 'alt' => $before_alt, 'label' => 'Before'],
  'tabs'   => [
    ['label' => 'Version 1', 'after' => ['src' => $first_src, 'alt' => $first_alt]],
    ['label' => 'Version 2', 'after' => ['src' => $second_src, 'alt' => $second_alt]],
  ],
  'label'  => 'Divider between before and the chosen version',
  'ratio'  => 'square',
]); ?>
CODE,
    ],
    [
      'title'       => 'With avatar and info',
      'description' => 'A short title and one line of detail over the pictures. It can be combined with tabs.',
      'items'       => [
        [
          'before' => $sample_before + ['label' => 'Before'],
          'after'  => $sample_after + ['label' => 'After'],
          'info'   => ['title' => 'Sample title', 'meta' => 'Sample detail'],
          'label'  => 'Divider between the bare and planted garden bed, with info',
          'ratio'  => 'square',
          'class'  => 'max-w-narrow',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('comparison', [
  'before' => ['src' => $before_src, 'alt' => $before_alt, 'label' => 'Before'],
  'after'  => ['src' => $after_src, 'alt' => $after_alt, 'label' => 'After'],
  'info'   => ['title' => 'Sample title', 'meta' => 'Sample detail', 'avatar' => ['src' => $avatar_src]],
  'label'  => 'Divider between before and after',
  'ratio'  => 'square',
]); ?>
CODE,
    ],
    [
      'title'       => 'Hover',
      'description' => 'The divider follows the mouse. Use drag when people need to stop at an exact spot.',
      'items'       => [
        [
          'before' => $sample_before,
          'after'  => $sample_after,
          'label'  => 'Divider between the bare and planted garden bed, on hover',
          'mode'   => 'hover',
          'class'  => 'max-w-medium',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('comparison', [
  'before' => ['src' => $before_src, 'alt' => $before_alt],
  'after'  => ['src' => $after_src, 'alt' => $after_alt],
  'label'  => 'Divider between the bare and planted garden bed',
  'mode'   => 'hover',
]); ?>
CODE,
    ],
    [
      'title'       => 'HTML content',
      'description' => 'content replaces the image. Leave out links and controls, because the layers cannot be clicked.',
      'items'       => [
        [
          'before' => ['content' => $sample_wireframe, 'label' => 'Wireframe'],
          'after'  => ['content' => $sample_layout, 'label' => 'Design'],
          'label'  => 'Divider between wireframe and design',
          'class'  => 'max-w-medium',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('comparison', [
  'before' => ['content' => $wireframe_html, 'label' => 'Wireframe'],
  'after'  => ['content' => $design_html, 'label' => 'Design'],
  'label'  => 'Divider between wireframe and design',
]); ?>
CODE,
    ],
  ],
  'related'       => ['image', 'lightbox', 'slider'],
  'props'         => [
    ['before', 'array', '[]', 'Left layer: src, alt, label and class for the image. content takes trusted HTML instead of an image. Required.'],
    ['after', 'array', '[]', 'Right layer, with the same keys. Required.'],
    ['id', 'string', "''", 'Unique ID. Required with tabs.'],
    ['tabs', 'array', '[]', 'List of tabs: label and after (same keys as after). Replaces the after prop.'],
    ['tabs_label', 'string', "'Version'", 'Name of the tab group for screen readers.'],
    ['info', 'array', '[]', 'title, plus optional meta and avatar (avatar props). Use a square or portrait ratio.'],
    ['label', 'string', "'Divider position'", 'Name of the divider for screen readers.'],
    ['value', 'int', '50', 'Where the divider starts, from 0 (all after) to 100 (all before).'],
    ['step', 'int|float', '1', 'Percent moved by one arrow key. Dragging also stops on these steps.'],
    ['mode', 'string', "'drag'", 'drag or hover. Touch always drags.'],
    ['caption', 'string', "''", 'Text under the frame.'],
    ['ratio', 'string', "'video'", 'video, photo, square or portrait.'],
    ['ratio_desktop', 'string', "''", 'Another ratio from 1024px (lg), with the same options. Leave empty to keep ratio.'],
    ['variant', 'string', "'default'", 'default has rounded corners. flush has none.'],
    ['class', 'string', "''", 'Extra layout classes, such as a width.'],
  ],
];
