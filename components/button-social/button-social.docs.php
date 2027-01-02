<?php
return [
  'title'         => 'Button Social',
  'description'   => 'Pair a provider logo with a sign-in, sign-up or account connection action.',
  'demo'          => [
    'items' => [
      ['provider' => 'google', 'class' => 'w-full max-w-narrow'],
      ['provider' => 'apple', 'variant' => 'dark', 'class' => 'w-full max-w-narrow'],
      ['provider' => 'github', 'class' => 'w-full max-w-narrow'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('button-social', [
  'provider' => 'google',
  'action'   => 'login',
  'class'    => 'w-full',
]); ?>
CODE,
    'notes' => [
      'The demos show the control only. Supply your own click handler or set href to your sign-in route.',
      'Check the provider’s brand guidelines before launch. Keep multicolor logos on light surfaces.',
      'Use a button for a pending action. A link navigates immediately and has no loading state.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['button-social', 'A Button with the secondary style by default.'],
    'parts' => [
      ['icon-brand', 'The provider mark. A spinner takes its place while loading.'],
      ['label', 'An action followed by the provider name.'],
    ],
  ],
  'accessibility' => [
    'The button keeps its full accessible name in icon-only mode. Prefer text if space allows.',
    'Enter and Space activate buttons. Enter follows links. A busy button keeps focus and ignores clicks.',
  ],
  'examples'      => [
    [
      'title'       => 'Sign in',
      'description' => 'Choose one provider or offer several.',
      'items'       => [
        ['provider' => 'microsoft', 'action' => 'login'],
        ['provider' => 'facebook', 'action' => 'login'],
        ['provider' => 'discord', 'action' => 'login'],
      ],
    ],
    [
      'title'       => 'Create an account',
      'description' => 'Use the same provider order on the sign-in and registration pages.',
      'items'       => [
        ['provider' => 'google', 'action' => 'register', 'size' => 'lg'],
        ['provider' => 'github', 'action' => 'register', 'size' => 'lg', 'variant' => 'dark'],
      ],
    ],
    [
      'title'       => 'Compact actions',
      'description' => 'Keep the provider in the accessible name when only the logo is visible.',
      'items'       => [
        ['provider' => 'google', 'icon_only' => true],
        ['provider' => 'apple', 'icon_only' => true],
        ['provider' => 'github', 'icon_only' => true],
      ],
    ],
    [
      'title'       => 'Connection states',
      'description' => 'Keep the action in place while a connection is pending or unavailable.',
      'items'       => [
        ['provider' => 'github', 'label' => 'Connect GitHub', 'loading' => true],
        ['provider' => 'discord', 'label' => 'Connect Discord', 'disabled' => true],
      ],
    ],
  ],
  'related'       => ['button', 'icon-brand', 'separator'],
  'props'         => [
    ['provider', 'string', "'google'", 'google, apple, github, microsoft, facebook or discord.'],
    ['action', 'string', "'continue'", 'continue, login or register.'],
    ['label', 'string', "''", 'Custom action including the provider name. Overrides action.'],
    ['variant', 'string', "'secondary'", 'Button variant. Use dark with Apple or GitHub.'],
    ['icon_only', 'bool', 'false', 'Keep the label for screen readers only.'],
    ['size', 'string', "'md'", 'sm, compact, md or lg.'],
    ['href', 'string', "''", 'Render a link to a provider route.'],
    ['disabled', 'bool', 'false', 'Make the action unavailable.'],
    ['loading', 'bool', 'false', 'Show a spinner on a busy button.'],
    ['class', 'string', "''", 'Extra classes such as w-full.'],
    ['attributes', 'array', '[]', 'Extra Button attributes. Other Button options pass through except icon and icon_type.'],
  ],
];
