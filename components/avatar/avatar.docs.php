<?php

$aisyah       = sample_person('aisyah');
$aisyah_large = sample_person('aisyah', 'md');
$oliver       = sample_person('oliver');
$oliver_large = sample_person('oliver', 'md');
$mei_ling     = sample_person('mei_ling');

$people_html = '<ul class="grid w-full gap-x-group divide-y divide-border sm:grid-cols-2 sm:divide-y-0" role="list">';
foreach (sample_people() as $key => $person) {
  $people_html .= '<li class="flex items-start gap-inset py-row-y-md first:pt-0 last:pb-0 sm:border-t sm:border-border sm:nth-[-n+2]:border-t-0 sm:nth-[-n+2]:pt-0 sm:nth-last-[-n+2]:pb-0">'
    . component_html('avatar', sample_person($key, 'md') + ['size' => 'lg', 'decorative' => true])
    . '<div class="grid min-w-0 gap-tight">'
    . '<p class="font-medium text-strong">' . e($person['name']) . '</p>'
    . '<p>' . e($person['sex'] . ', ' . $person['age'] . ', ' . $person['race']) . '</p>'
    . '<p class="text-hint text-muted">' . e(ucfirst($person['look'])) . '.</p>'
    . '<p class="font-mono text-sm text-muted">' . e($key . ', ' . $person['picture']) . '</p>'
    . '</div></li>';
}
$people_html .= '</ul>';

return [
  'title'         => 'Avatar',
  'description'   => 'Small round picture of a person, with initials when there is no picture.',
  'demo'          => [
    'items' => [
      $aisyah,
      ['name' => 'Aisyah Rahman'],
      $aisyah + ['status' => ['label' => 'online', 'variant' => 'success']],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('avatar', ['name' => 'Aisyah Rahman', 'src' => $photo_url]); ?>

<?php // The name is already beside it, so screen readers skip the avatar. ?>
<div class="flex items-center gap-related">
  <?php component('avatar', ['name' => 'Aisyah Rahman', 'src' => $photo_url, 'decorative' => true]); ?>
  <span class="font-medium text-strong">Aisyah Rahman</span>
</div>
CODE,
    'notes' => [
      'Always pass the name, even with a picture. The initials come from it.',
      'Use a square picture at least 88px wide, so it stays sharp. Other shapes are cropped to the middle.',
      'Sample people are in public/images/avatars: female-01 to female-14 and male-01 to male-14, in three files each. '
        . 'Use -sm.webp (96px) for small and medium avatars and -md.webp (192px) for large ones. The file without a '
        . 'suffix is 600px, for a picture bigger than an avatar.',
      'Each picture has its own name, sex, age, race and look, listed under Sample people. In samples, call '
        . 'sample_person() with the key, so a face never gets the wrong name.',
      'A cut-out picture gets the media background behind it, so it follows the neutral color and hides the initials.',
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
    'Screen readers get one image with the name and the status label, such as “Aisyah Rahman, online”.',
    'When the name is written beside the avatar, set decorative. Otherwise it is read twice.',
    'A decorative avatar hides its status too. Write the status in the text.',
    'An avatar cannot be clicked. Put it inside a link or button that has its own name and focus outline.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'The same heights as buttons and fields: 28, 36 and 44px.',
      'items'       => [
        $aisyah + ['size' => 'sm'],
        $aisyah + ['size' => 'md'],
        $aisyah_large + ['size' => 'lg'],
      ],
    ],
    [
      'title'       => 'Fallback',
      'description' => 'Initials from the name, your own initials, a picture that fails to load, and no name.',
      'items'       => [
        ['name' => 'Mei Ling Tan'],
        ['name' => 'Sample Team', 'initials' => 'S1'],
        ['name' => 'Oliver Hughes', 'src' => url('samples/missing.jpg')],
        [],
      ],
    ],
    [
      'title'       => 'Status',
      'description' => 'The color is only a cue, so always set a label.',
      'items'       => [
        $aisyah + ['status' => ['label' => 'online', 'variant' => 'success']],
        $oliver + ['status' => ['label' => 'away', 'variant' => 'warning']],
        $mei_ling + ['status' => ['label' => 'offline', 'variant' => 'neutral']],
      ],
    ],
    [
      'title'       => 'Status with icon',
      'description' => 'An icon tells the statuses apart without color. Use the medium or large size.',
      'items'       => [
        $aisyah_large + ['size' => 'lg', 'status' => ['label' => 'verified', 'variant' => 'success', 'icon' => 'check']],
        $oliver_large + ['size' => 'lg', 'status' => ['label' => 'new', 'variant' => 'primary', 'icon' => 'plus']],
      ],
    ],
    [
      'title'       => 'In a card',
      'description' => 'The title holds the name, so the avatar is decorative.',
      'component'   => 'card',
      'items'       => [
        [
          'title'         => 'Aisyah Rahman',
          'description'   => 'Sample role',
          'class'         => 'w-full max-w-xs',
          'header_action' => component_html('avatar', $aisyah + ['decorative' => true]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'         => 'Aisyah Rahman',
  'description'   => 'Sample role',
  'header_action' => component_html('avatar', ['name' => 'Aisyah Rahman', 'src' => $src, 'decorative' => true]),
]); ?>
CODE,
    ],
    [
      'title'       => 'Sample people',
      'description' => 'Fictional profiles for the 28 pictures, from pages/docs/partials/sample-people.php.',
      'component'   => 'card',
      'items'       => [['content' => $people_html]],
      'code'        => <<<'CODE'
<?php component('avatar', sample_person('aisyah')); ?>

<?php // Large avatars need the 192px file. ?>
<?php component('avatar', sample_person('aisyah', 'md') + ['size' => 'lg']); ?>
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
