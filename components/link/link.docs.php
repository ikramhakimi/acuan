<?php

return [
  'title'         => 'Link',
  'description'   => 'Goes to another page or section. Use button for actions.',
  'demo'          => [
    'items' => [
      ['label' => 'See how to use it', 'href' => '#usage'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<p>
  See the
  <?php component('link', ['label' => 'opening hours', 'href' => url('opening-hours')]); ?>.
</p>
CODE,
    'notes' => [
      'Write a label that makes sense on its own, not “click here”.',
      'Use url() for pages on this site.',
      'For an action, or a link that should stand out, use button.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['link', 'A single <a>.'],
    'parts' => [
      ['icon', 'Optional, 16px, before the label. For the nav and nav-subtle variants.'],
      ['label', 'The text. Always required.'],
    ],
  ],
  'accessibility' => [
    'Enter follows the link.',
    'current adds aria-current="page", so screen readers announce the current page.',
    'Inline links are underlined, so they do not depend on color.',
    'Screen readers can list the links on a page, so two links with the same label should go to the same place.',
  ],
  'examples'      => [
    [
      'title'       => 'Inline',
      'description' => 'Always underlined, so it stands out from the text without color.',
      'items'       => [
        ['label' => 'Opening hours', 'href' => '#props-title'],
      ],
    ],
    [
      'title'       => 'Standalone',
      'description' => 'For headers and footers, where position already shows that it is a link.',
      'items'       => [
        ['label' => 'Contact', 'href' => '#props-title', 'variant' => 'standalone'],
      ],
    ],
    [
      'title'       => 'Navigation',
      'description' => 'For a list of pages, such as a sidebar. Set current on the page people are on.',
      'items'       => [
        ['label' => 'Calendar', 'href' => '#props-title', 'variant' => 'nav', 'icon' => 'calendar', 'current' => true, 'class' => 'w-full max-w-narrow'],
        ['label' => 'Team', 'href' => '#props-title', 'variant' => 'nav', 'icon' => 'users', 'class' => 'w-full max-w-narrow'],
        ['label' => 'Settings', 'href' => '#props-title', 'variant' => 'nav', 'icon' => 'settings', 'class' => 'w-full max-w-narrow'],
      ],
    ],
    [
      'title'       => 'Subtle navigation',
      'description' => 'For a long, nested list of pages, such as the menu of these docs. The current page has a neutral fill and heavier, darker text.',
      'items'       => [
        ['label' => 'Input', 'href' => '#props-title', 'variant' => 'nav-subtle', 'icon' => 'text-cursor', 'current' => true, 'class' => 'w-full max-w-narrow'],
        ['label' => 'Select', 'href' => '#props-title', 'variant' => 'nav-subtle', 'icon' => 'chevrons-up-down', 'class' => 'w-full max-w-narrow'],
        ['label' => 'Checkbox', 'href' => '#props-title', 'variant' => 'nav-subtle', 'icon' => 'square-check', 'class' => 'w-full max-w-narrow'],
      ],
    ],
  ],
  'related'       => ['button', 'menu'],
  'props'         => [
    ['label', 'string', "''", 'Link text. It should make sense on its own.'],
    ['href', 'string', "''", 'Address.'],
    ['variant', 'string', "'inline'", 'inline, standalone, nav or nav-subtle.'],
    ['icon', 'string', "''", 'Icon name, shown before the label. Use it with nav or nav-subtle.'],
    ['current', 'bool', 'false', 'Marks the current page. Only nav and nav-subtle change their look.'],
    ['class', 'string', "''", 'Extra classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes.'],
  ],
];
