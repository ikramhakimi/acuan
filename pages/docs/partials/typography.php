<?php

// Font weights and text roles, shared by the Fonts page and /docs/overview.
return [
  // Weight class => [weight, usage].
  'weights' => [
    'font-normal'   => ['400', 'Body text.'],
    'font-medium'   => ['500', 'Labels, buttons and links in menus.'],
    'font-semibold' => ['600', 'Headings.'],
  ],

  // Text roles from most to least prominent: role => [classes, usage].
  'roles' => [
    'Page title'      => ['text-3xl font-semibold tracking-tight text-strong', 'One per page, in docs and dashboard.'],
    'Public title'    => ['text-4xl font-semibold tracking-tight text-strong sm:text-5xl', 'One per public page. 30px on phones, 36px from sm.'],
    'Display title'   => [
      'text-6xl font-semibold tracking-tight text-strong sm:text-7xl',
      'Instead of the public title, when a public page opens with a scene. At most one per page. text-8xl from lg for a few words.',
    ],
    'Section title'   => ['text-xl font-semibold text-strong', 'Main parts of a page.'],
    'Card title'      => ['text-lg font-semibold text-strong', 'Cards and dialogs.'],
    'Group title'     => ['text-base font-semibold text-strong', 'Groups inside a card or form.'],
    'Label'           => ['text-base font-medium text-strong', 'Fields and buttons.'],
    'Body'            => ['text-base text-body', 'Everything else.'],
    'Supporting text' => ['text-base text-body', 'Descriptions under a title.'],
    'Hint'            => ['text-sm text-body', 'Field hints and other help.'],
    'Metadata'        => ['text-sm text-muted', 'Table headings, timestamps and details people rarely need.'],
    'Link'            => ['rounded-item underline underline-offset-4 hover:decoration-2', 'Links inside text. Use the link component.'],
  ],
];
