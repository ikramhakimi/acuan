<?php

$alex_photo = url('images/avatars/female-01.jpeg');
$sam_photo  = url('images/avatars/male-01.jpeg');
$kim_photo  = url('images/avatars/female-02.jpeg');

return [
  'title'         => 'Avatar',
  'description'   => 'Small round picture of a person, with initials when there is no picture.',
  'demo'          => [
    'items' => [
      ['name' => 'Alex Tan', 'src' => $alex_photo],
      ['name' => 'Alex Tan'],
      ['name' => 'Alex Tan', 'src' => $alex_photo, 'status' => ['label' => 'online', 'variant' => 'success']],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('avatar', ['name' => 'Alex Tan', 'src' => $photo_url]); ?>

<?php // The name is already beside it, so screen readers skip the avatar. ?>
<div class="flex items-center gap-related">
  <?php component('avatar', ['name' => 'Alex Tan', 'src' => $photo_url, 'decorative' => true]); ?>
  <span class="font-medium text-strong">Alex Tan</span>
</div>
CODE,
    'notes' => [
      'Always pass the name, even with a picture. The initials come from it.',
      'Use a square picture at least 88px wide, so it stays sharp. Other shapes are cropped to the middle.',
      'Use a picture without transparent parts. The initials behind it would show through.',
      'For several people together, use Avatar group.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['avatar', '<span> that sets the size.'],
    'parts' => [
      ['media', 'The round frame. It cuts off what falls outside.'],
      ['initials', 'Shown while the picture loads, when it fails and when there is none. Without a name, a person icon.'],
      ['image', 'The picture, on top of the initials.'],
      ['status', 'Optional dot or icon at the bottom right.'],
    ],
  ],
  'accessibility' => [
    'Screen readers get one image with the name and the status label, such as “Alex Tan, online”.',
    'When the name is written beside the avatar, set decorative. Otherwise it is read twice.',
    'A decorative avatar hides its status too. Write the status in the text.',
    'An avatar cannot be clicked. Put it inside a link or button that has its own name and focus outline.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'The same heights as buttons and fields: 28, 36 and 44px.',
      'items'       => [
        ['name' => 'Alex Tan', 'src' => $alex_photo, 'size' => 'sm'],
        ['name' => 'Alex Tan', 'src' => $alex_photo, 'size' => 'md'],
        ['name' => 'Alex Tan', 'src' => $alex_photo, 'size' => 'lg'],
      ],
    ],
    [
      'title'       => 'Fallback',
      'description' => 'Initials from the name, your own initials, a picture that fails to load, and no name.',
      'items'       => [
        ['name' => 'Alex Morgan Tan'],
        ['name' => 'Sample Team', 'initials' => 'S1'],
        ['name' => 'Sam Lee', 'src' => url('samples/missing.jpg')],
        [],
      ],
    ],
    [
      'title'       => 'Status',
      'description' => 'The color is only a cue, so always set a label.',
      'items'       => [
        ['name' => 'Alex Tan', 'src' => $alex_photo, 'status' => ['label' => 'online', 'variant' => 'success']],
        ['name' => 'Sam Lee', 'src' => $sam_photo, 'status' => ['label' => 'away', 'variant' => 'warning']],
        ['name' => 'Kim Wong', 'src' => $kim_photo, 'status' => ['label' => 'offline', 'variant' => 'neutral']],
      ],
    ],
    [
      'title'       => 'Status with icon',
      'description' => 'An icon tells the statuses apart without color. Use the medium or large size.',
      'items'       => [
        ['name' => 'Alex Tan', 'src' => $alex_photo, 'size' => 'lg',
          'status' => ['label' => 'verified', 'variant' => 'success', 'icon' => 'check']],
        ['name' => 'Sam Lee', 'src' => $sam_photo, 'size' => 'lg',
          'status' => ['label' => 'new', 'variant' => 'primary', 'icon' => 'plus']],
      ],
    ],
    [
      'title'       => 'In a card',
      'description' => 'The title holds the name, so the avatar is decorative.',
      'component'   => 'card',
      'items'       => [
        [
          'title'         => 'Alex Tan',
          'description'   => 'Sample role',
          'class'         => 'w-full max-w-xs',
          'header_action' => component_html('avatar', [
            'name'       => 'Alex Tan',
            'src'        => $alex_photo,
            'decorative' => true,
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'         => 'Alex Tan',
  'description'   => 'Sample role',
  'header_action' => component_html('avatar', ['name' => 'Alex Tan', 'src' => $src, 'decorative' => true]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['avatar-group', 'image', 'badge'],
  'props'         => [
    ['name', 'string', "''", 'Name of the person. Used for the initials and by screen readers.'],
    ['src', 'string', "''", 'Picture address. Leave empty to show the initials.'],
    ['initials', 'string', "''", 'Replaces the initials from the name. Use one to three characters.'],
    ['size', 'string', "'md'", 'sm, md or lg.'],
    ['status', 'array', '[]', 'label, plus optional variant (neutral, primary, info, success, warning or danger) and icon.'],
    ['decorative', 'bool', 'false', 'Hides the avatar from screen readers. Use it when the name is beside it.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the root element.'],
  ],
];
