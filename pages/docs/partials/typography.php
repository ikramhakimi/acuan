<?php

// Font weights and text roles, shared by the Fonts page and /docs/overview.
return [
  // Weight class => [weight, usage].
  'weights' => [
    'font-normal'   => ['400', 'Body text, metadata, badges and links in menus.'],
    'font-medium'   => ['500', 'Labels, buttons, item titles and the current item.'],
    'font-semibold' => ['600', 'Headings only.'],
  ],

  // Text roles from most to least prominent: role => [classes, usage].
  'roles' => [
    'Page title'      => ['text-3xl font-semibold tracking-tight text-strong', 'One per page, in docs and dashboard.'],
    'Public title'    => ['text-4xl font-semibold tracking-tight text-strong sm:text-5xl', 'One per public page. 32px on phones, 40px from sm.'],
    'Section title'   => ['text-xl font-semibold text-strong', 'Main parts of a page.'],
    'Card title'      => ['text-lg font-semibold text-strong', 'Cards and dialogs.'],
    'Group title'     => ['text-base font-semibold text-strong', 'Groups inside a card or form.'],
    'Item title'      => ['text-base font-medium text-strong', 'Rows and items in a list.'],
    'Label'           => ['text-base font-medium text-strong', 'Fields and buttons.'],
    'Interface text'  => ['text-base text-body', 'Controls, lists, tables and short text. The default.'],
    'Content'         => ['text-base leading-content text-body', 'Text people read: paragraphs, descriptions and lists of sentences.'],
    'Hint'            => ['text-sm text-muted', 'Field hints, captions, breadcrumbs, table headings, counts and timestamps.'],
    'Link'            => ['rounded-item underline underline-offset-4 hover:decoration-2', 'Links inside text. Use the link component.'],
  ],
];
