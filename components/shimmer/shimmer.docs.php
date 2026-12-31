<?php

return [
  'title'         => 'Shimmer',
  'description'   => 'Text with a band of light moving across it, for work that is still in progress.',
  'demo'          => [
    'items' => [
      ['text' => 'Thinking…', 'attributes' => ['role' => 'status']],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('shimmer', ['text' => 'Thinking…', 'attributes' => ['role' => 'status']]); ?>

<?php // The size and color come from the text around it. ?>
<p class="text-hint text-muted">
  <?php component('shimmer', ['text' => 'Reading 4 files']); ?>
</p>
CODE,
    'notes' => [
      'Use it for short status text while something is running. Do not use it as decoration.',
      'Say what is happening, such as “Reading 4 files”, not only “Loading”.',
      'Show one shimmer at a time, next to the content it is about.',
      'To stop it while the page is open, set data-active to false on the element, then update the text.',
      'For a button that is working, use the loading state of Button.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['shimmer', '<span> that holds the text. The size and color come from around it.'],
    'parts' => [],
  ],
  'accessibility' => [
    'The effect says nothing to screen readers. The text carries the meaning.',
    'If the text changes while the page is open, set role to status in attributes, so the new text is announced.',
    'With reduced motion, the text stays still in its own color. The same applies in forced colors and in print.',
    'The soft band lowers the contrast of the letters it passes. Use the primary variant for text that people must read quickly.',
    'Stop the shimmer when the work ends. Movement that never stops makes the rest of the page harder to read.',
  ],
  'examples'      => [
    [
      'title'       => 'Variants',
      'description' => 'Soft fades the text as the band passes. Primary colors it.',
      'items'       => [
        ['text' => 'Generating a summary', 'variant' => 'soft'],
        ['text' => 'Generating a summary', 'variant' => 'primary'],
      ],
    ],
    [
      'title'       => 'Speed',
      'description' => 'One sweep takes 3 seconds, 2 seconds or 1 second.',
      'items'       => [
        ['text' => 'Slow sweep', 'speed' => 'slow'],
        ['text' => 'Normal sweep', 'speed' => 'normal'],
        ['text' => 'Fast sweep', 'speed' => 'fast'],
      ],
    ],
    [
      'title'       => 'Spread',
      'description' => 'The width of the band. It grows with the text size.',
      'items'       => [
        ['text' => 'Searching the sample files', 'spread' => 'sm'],
        ['text' => 'Searching the sample files', 'spread' => 'md'],
        ['text' => 'Searching the sample files', 'spread' => 'lg'],
      ],
    ],
    [
      'title'       => 'Reverse',
      'description' => 'Moves from right to left, for text in a right-to-left language.',
      'items'       => [
        ['text' => 'Syncing changes', 'reverse' => true],
      ],
    ],
    [
      'title'       => 'Once',
      'description' => 'One sweep, then the text stays still. Reload the page to see it again.',
      'items'       => [
        ['text' => 'Summary updated', 'once' => true],
      ],
    ],
    [
      'title'       => 'Stopped',
      'description' => 'The same element after the work ends, without the effect.',
      'items'       => [
        ['text' => 'Read 4 files', 'active' => false],
      ],
    ],
    [
      'title'       => 'In a message',
      'description' => 'Shows that a reply is on its way.',
      'component'   => 'message',
      'items'       => [
        [
          'name'    => 'Assistant',
          'bubbles' => [
            [
              'variant' => 'ghost',
              'content' => component_html('shimmer', ['text' => 'Thinking…', 'attributes' => ['role' => 'status']]),
            ],
          ],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('message', [
  'name'    => 'Assistant',
  'bubbles' => [
    [
      'variant' => 'ghost',
      'content' => component_html('shimmer', ['text' => 'Thinking…', 'attributes' => ['role' => 'status']]),
    ],
  ],
]); ?>
CODE,
    ],
  ],
  'related'       => ['status', 'message', 'button'],
  'props'         => [
    ['text', 'string', "''", 'The text to show.'],
    ['variant', 'string', "'soft'", 'soft or primary. Sets the color of the band.'],
    ['speed', 'string', "'normal'", 'slow, normal or fast.'],
    ['spread', 'string', "'md'", 'sm, md or lg. Sets the width of the band.'],
    ['once', 'bool', 'false', 'Plays one sweep instead of a loop.'],
    ['reverse', 'bool', 'false', 'Moves the band from right to left.'],
    ['active', 'bool', 'true', 'Turns the effect on. Sets data-active on the element.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the element.'],
  ],
];
