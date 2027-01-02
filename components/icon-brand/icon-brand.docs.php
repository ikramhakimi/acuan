<?php
$providers = require __DIR__ . '/providers.php';
$marks     = [];
foreach ($providers as $name => $label) {
  $marks[] = ['name' => $name, 'label' => $label, 'size' => 'lg'];
}

return [
  'title'         => 'Icon Brand',
  'description'   => 'Provider logos for account access, connected apps and integrations.',
  'demo'          => ['items' => $marks],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('icon-brand', ['name' => 'google', 'label' => 'Google']); ?>
CODE,
    'notes' => [
      'Choose google, apple, github, microsoft, facebook or discord.',
      'Apple and GitHub follow the text color. Keep the other marks in their own colors on a light surface.',
      'Use Button Social for a sign-in action. See SOURCES.md for the artwork credits.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['icon-brand', 'Inline SVG with a square box and the original logo proportions.'],
    'parts' => [['label', 'Optional accessible name.']],
  ],
  'accessibility' => [
    'Set label when the logo stands alone. Leave it out when the same name appears beside the logo.',
    'For an icon button, put the action in the button label.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'Use sm in buttons, md beside body text and lg in a logo row.',
      'items'       => [
        ['name' => 'google', 'size' => 'sm', 'label' => 'Google'],
        ['name' => 'google', 'size' => 'md', 'label' => 'Google'],
        ['name' => 'google', 'size' => 'lg', 'label' => 'Google'],
      ],
    ],
    [
      'title'       => 'On dark surfaces',
      'description' => 'Monochrome marks inherit the foreground color.',
      'scene'       => 'ink',
      'items'       => [$marks[1], $marks[2]],
    ],
  ],
  'related'       => ['button-social', 'icon', 'icon-payment'],
  'props'         => [
    ['name', 'string', 'required', 'Provider key from providers.php.'],
    ['size', 'string', "'md'", 'sm (16px), md (20px) or lg (24px).'],
    ['label', 'string', "''", 'Accessible name. Empty makes the SVG decorative.'],
    ['class', 'string', "''", 'Extra classes on the SVG.'],
  ],
];
