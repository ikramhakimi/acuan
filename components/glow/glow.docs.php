<?php

$glow_presets = json_decode((string) file_get_contents(__DIR__ . '/presets.json'), true);

$panel = [
  'class'   => 'grid min-h-64 w-full content-center justify-items-center gap-related rounded-container-lg p-container-lg text-center',
  'content' => '<p class="text-page-title text-balance">Make tonight a little warmer</p>'
    . '<p class="text-lg text-pretty">Lamps that dim with one touch.</p>',
];

// One small panel per preset, with its name. The pause button is off, because the demo at the top has one.
$preset_items = function (string $group) use ($glow_presets): array {
  $items = [];
  foreach ($glow_presets as $name => $preset) {
    if ($preset['group'] === $group) {
      $items[] = [
        'preset'  => $name,
        'motion'  => 'still',
        'class'   => 'grid aspect-3/2 w-full max-w-56 place-items-center rounded-container p-container',
        'content' => '<p class="text-group-title">' . e($preset['name']) . '</p>',
      ];
    }
  }

  return $items;
};

$preset_code = function (string $group) use ($glow_presets): string {
  $names = array_keys(array_filter($glow_presets, fn ($preset) => $preset['group'] === $group));

  return "<?php // " . implode(', ', $names) . " ?>\n<?php component('glow', [\n  'preset'  => '" . $names[0]
    . "',\n  'class'   => 'rounded-container-lg p-section',\n  'content' => \$content,\n]); ?>";
};

return [
  'title'         => 'Glow',
  'description'   => 'Panel with soft lights that move slowly behind its content, in 23 presets: light, solid and dark.',
  'demo'          => [
    'items' => [['preset' => 'dawn'] + $panel],
    'code'  => <<<'CODE'
<?php ob_start(); ?>
<p class="text-page-title text-balance">Make tonight a little warmer</p>
<p class="text-lg text-pretty">Lamps that dim with one touch.</p>
<?php component('glow', [
  'preset'  => 'dawn',
  'content' => ob_get_clean(),
  'class'   => 'grid min-h-64 content-center justify-items-center gap-related rounded-container-lg p-container-lg text-center',
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('glow', [
  'preset'  => 'midnight',
  'motion'  => 'sway',
  'class'   => 'rounded-container-lg p-section',
  'content' => $content,
]); ?>
CODE,
    'notes' => [
      'Use it for one panel on a public page, such as a hero or a call to action. Keep it out of forms and dashboards.',
      'Start from a preset. Change it in the glow editor at /docs/studio/glow, then copy the call from there.',
      'The panel has no padding or corners of its own. Set them with class.',
      'Let text take the color of the panel. Classes such as text-strong and text-body are too dark on a dark preset.',
      'Only transform and opacity move, so it is light to run. Grain costs a little more, and a large panel more than a small one.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['glow', '<div> that sets the text color and cuts off the lights.'],
    'parts' => [
      ['backdrop', 'The base color, behind the content.'],
      ['light', 'One soft ellipse. A glow has one to six.'],
      ['grain', 'Optional dots over the lights.'],
      ['control', 'Button that pauses the movement.'],
    ],
  ],
  'accessibility' => [
    'The lights are hidden from screen readers.',
    'Movement that lasts more than five seconds needs a way to stop it. Turn control off only when the page has its own pause button.',
    'With reduced motion the lights stay still, and the pause button is gone.',
    'The presets keep their text color at 4.5:1 or more. After a change, check the lowest contrast in the editor.',
    'In forced colors the lights are not shown, so the text stays easy to read.',
  ],
  'examples'      => [
    [
      'title'       => 'Light presets',
      'description' => 'A pale base with color at the edges. Shown without movement.',
      'items'       => $preset_items('light'),
      'code'        => $preset_code('light'),
    ],
    [
      'title'       => 'Solid presets',
      'description' => 'The base has the color too, so the whole panel is filled.',
      'items'       => $preset_items('solid'),
      'code'        => $preset_code('solid'),
    ],
    [
      'title'       => 'Dark presets',
      'description' => 'Deep colors. The text and the focus outline turn white.',
      'items'       => $preset_items('dark'),
      'code'        => $preset_code('dark'),
    ],
    [
      'title'       => 'Your own lights',
      'description' => 'Positions are percentages of the panel, and may be outside it. Width and height reach from the center out.',
      'items'       => [
        [
          'preset'   => 'abyss',
          'motion'   => 'drift',
          'seconds'  => 20,
          'lights'   => [
            ['x' => 15, 'y' => 100, 'width' => 60, 'height' => 90, 'color' => '#0e5d75'],
            ['x' => 90, 'y' => 0, 'width' => 50, 'height' => 80, 'color' => '#4b2f9f'],
          ],
        ] + $panel,
      ],
      'code'        => <<<'CODE'
<?php component('glow', [
  'preset'  => 'abyss',
  'motion'  => 'drift',
  'seconds' => 20,
  'lights'  => [
    ['x' => 15, 'y' => 100, 'width' => 60, 'height' => 90, 'color' => '#0e5d75'],
    ['x' => 90, 'y' => 0, 'width' => 50, 'height' => 80, 'color' => '#4b2f9f'],
  ],
  'class'   => 'rounded-container-lg p-section',
  'content' => $content,
]); ?>
CODE,
    ],
  ],
  'related'       => ['shimmer', 'card', 'image'],
  'props'         => [
    ['preset', 'string', "'lamp'", implode(', ', array_keys($glow_presets)) . '.'],
    ['content', 'string', "''", 'Raw HTML in front of the lights.'],
    ['tone', 'string', 'null', 'light or dark. The tone of the base: dark makes the text white. This and the settings below keep the value of the preset when null.'],
    ['base', 'string', 'null', 'Color behind the lights, such as #0b1026.'],
    ['motion', 'string', 'null', 'still, drift, sway, rise, breathe, orbit or candle.'],
    ['seconds', 'int', 'null', 'Time of one movement. 4 to 40 works well.'],
    ['distance', 'int', 'null', 'How far the lights move or grow, as a percentage of their size.'],
    ['lights', 'array', 'null', 'One to six lights: x, y, width, height, angle, color, opacity and fade. Only color is required.'],
    ['grain', 'bool', 'null', 'Adds dots over the lights.'],
    ['hardness', 'int', 'null', '0 to 100. How sharp the dots are.'],
    ['strength', 'int', 'null', '5 to 100. How dark the dots are.'],
    ['size', 'int', 'null', '1 to 10. How large the dots are.'],
    ['control', 'bool', 'true', 'Shows the pause button. A glow with motion still has none.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the wrapper.'],
  ],
];
