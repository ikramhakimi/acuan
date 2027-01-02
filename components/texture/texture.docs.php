<?php

$title = fn (string $text): string => '<p class="text-page-title text-strong">' . e($text) . '</p>';

// One card with a texture behind a short title.
$card = fn (array $texture, string $text, string $class = 'max-w-72'): array => [
  'class'   => 'relative isolate min-h-48 content-center! text-center ' . $class,
  'content' => component_html('texture', $texture) . $title($text),
];

$patterns = ['dots', 'grid', 'graph', 'plus', 'diagonal', 'rings', 'contour', 'checker'];
$fades    = ['center', 'edges', 'top', 'bottom', 'none'];

return [
  'title'         => 'Texture',
  'description'   => 'Still pattern behind a section, card or glow, in eight patterns that fade out where you choose.',
  'demo'          => [
    'component' => 'card',
    'items'     => [$card(['pattern' => 'contour'], 'Plan the next walk', 'min-h-72')],
    'code'      => <<<'CODE'
<section class="relative isolate">
  <?php component('texture', ['pattern' => 'contour']); ?>
  <h2 class="text-page-title text-strong">Plan the next walk</h2>
</section>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<section class="relative isolate bg-background">
  <?php component('texture', ['pattern' => 'grid', 'fade' => 'top']); ?>
  ...
</section>
CODE,
    'notes' => [
      'Give the parent relative and isolate. The texture fills it, and sits above its background and below its content.',
      'Use one texture in a view. Behind long text, choose the edges fade or put the text on a surface.',
      'For light and color that move, use Glow. The two work together.',
      'Change strength before color when a pattern is too loud.',
      'To switch the pattern or fade with a script, change data-pattern or data-fade on the element.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['texture', 'An empty <span> that fills its parent. It takes the corners of the parent.'],
    'parts' => [],
  ],
  'accessibility' => [
    'The pattern is hidden from screen readers and does not catch clicks.',
    'It does not move, so it needs no pause button.',
    'Check that text over a strong pattern still has a contrast of 4.5:1 where a line passes behind it.',
  ],
  'examples'      => [
    [
      'title'       => 'Patterns',
      'description' => 'Each has its own size and strength to start from.',
      'component'   => 'card',
      'items'       => array_map(fn ($name) => $card(['pattern' => $name, 'fade' => 'none'], ucfirst($name)), $patterns),
      'code'        => "<?php // " . implode(', ', $patterns) . " ?>\n<?php component('texture', ['pattern' => 'grid', 'fade' => 'none']); ?>",
    ],
    [
      'title'       => 'Fade',
      'description' => 'Names the part where the pattern stays visible.',
      'component'   => 'card',
      'items'       => array_map(fn ($name) => $card(['pattern' => 'grid', 'fade' => $name], ucfirst($name)), $fades),
      'code'        => "<?php // " . implode(', ', $fades) . " ?>\n<?php component('texture', ['pattern' => 'grid', 'fade' => 'edges']); ?>",
    ],
    [
      'title'       => 'Color, size and strength',
      'description' => 'Primary follows the brand. Size is in pixels, and strength is a percentage.',
      'component'   => 'card',
      'items'       => [
        $card(['pattern' => 'plus', 'color' => 'primary', 'strength' => 50], 'Primary'),
        $card(['pattern' => 'dots', 'size' => 10], 'Small'),
        $card(['pattern' => 'rings', 'size' => 24, 'strength' => 100], 'Strong'),
      ],
      'code'        => <<<'CODE'
<?php component('texture', ['pattern' => 'plus', 'color' => 'primary', 'strength' => 50]); ?>
<?php component('texture', ['pattern' => 'dots', 'size' => 10]); ?>
<?php component('texture', ['pattern' => 'rings', 'size' => 24, 'strength' => 100]); ?>
CODE,
    ],
    [
      'title'       => 'On a glow',
      'description' => 'Put it in the content of the glow. Use white on a dark preset.',
      'component'   => 'glow',
      'items'       => [
        [
          'preset'  => 'midnight',
          'class'   => 'grid min-h-64 w-full max-w-md place-items-center rounded-container-lg p-container-lg',
          'content' => component_html('texture', ['pattern' => 'grid', 'color' => 'white', 'strength' => 15])
            . '<p class="text-page-title">Midnight and grid</p>',
        ],
        [
          'preset'  => 'apricot',
          'class'   => 'grid min-h-64 w-full max-w-md place-items-center rounded-container-lg p-container-lg',
          'content' => component_html('texture', ['pattern' => 'contour', 'color' => 'white', 'strength' => 60])
            . '<p class="text-page-title">Apricot and contour</p>',
        ],
      ],
      'code'        => <<<'CODE'
<?php component('glow', [
  'preset'  => 'midnight',
  'class'   => 'rounded-container-lg p-section',
  'content' => component_html('texture', ['pattern' => 'grid', 'color' => 'white', 'strength' => 15]) . $content,
]); ?>
CODE,
    ],
  ],
  'related'       => ['glow', 'card', 'image'],
  'props'         => [
    ['pattern', 'string', "'dots'", implode(', ', $patterns) . '.'],
    ['fade', 'string', "'center'", 'Where the pattern stays visible: ' . implode(', ', $fades) . '. None shows it everywhere.'],
    ['color', 'string', "'neutral'", 'neutral, primary or white.'],
    ['size', 'int', 'null', 'Pixels between the marks. Uses the size of the pattern when null.'],
    ['strength', 'int', 'null', 'Opacity from 0 to 100. Uses the strength of the pattern when null.'],
    ['class', 'string', "''", 'Extra classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes.'],
  ],
];
