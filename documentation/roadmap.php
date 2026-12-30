<?php

return [
  'sprint'     => 'Sprint 01',
  'goal'       => 'Components first, then UI review',
  'reviewed'   => '2026-12-30',
  'tasks'      => [
    [
      'title'  => 'Build the Pagination component',
      'status' => 'done',
      'detail' => 'Links work without JavaScript and keep filters. Fits at 390px with five-digit page numbers.',
    ],
    [
      'title'  => 'Review the docs at desktop and mobile widths',
      'status' => 'done',
      'detail' => 'Overview, Components and Showcase had no page overflow at 1440px or 390px.',
    ],
    [
      'title'  => 'Audit foundations',
      'status' => 'planned',
      'detail' => 'Check mobile color labels and compare the font guide with the font-sans token.',
    ],
    [
      'title'  => 'Check form controls',
      'status' => 'planned',
      'detail' => 'Compare focus, error and disabled states across buttons, inputs and choice controls.',
    ],
    [
      'title'  => 'Review containers and overlays',
      'status' => 'planned',
      'detail' => 'Check card spacing, keyboard dismissal and focus return for dialogs, drawers and popovers.',
    ],
    [
      'title'  => 'Review navigation',
      'status' => 'planned',
      'detail' => 'Check keyboard navigation and clarify why the sidebar count includes the Overview link.',
    ],
    [
      'title'  => 'Check data and feedback states',
      'status' => 'planned',
      'detail' => 'Review narrow tables, status labels, alerts and empty states with long content.',
    ],
    [
      'title'  => 'Test the five showcase screens',
      'status' => 'planned',
      'detail' => 'Walk through each screen on mobile and desktop. Record remaining issues by severity.',
    ],
  ],
  'components' => [
    'Pagination' => ['P1', 'done', 'Navigate long tables and search results.'],
    'Combobox'   => ['P1', 'planned', 'Search long option lists with keyboard support.'],
    'Toast'      => ['P2', 'planned', 'Confirm actions without moving focus.'],
    'Progress'   => ['P2', 'done', 'Shows completion for uploads and quizzes. Quiz keeps its own question bar.'],
    'Stepper'    => ['P3', 'done', 'Show the current step in a multi-step form.'],
  ],
  'consider'   => [
    'Skeleton'     => 'Reserve space while product cards load.',
    'Rating'       => 'Display customer ratings on product pages.',
    'Toggle group' => 'Switch between grid and list views.',
    'Input OTP'    => 'Enter a verification code during sign-in.',
    'Timeline'     => 'Show order history or account activity.',
  ],
  'blocks'     => [
    'Marketing'    => [
      'Navbar'   => 'planned',
      'Hero'     => 'planned',
      'Features' => 'planned',
      'FAQ'      => 'planned',
      'CTA'      => 'planned',
      'Footer'   => 'planned',
    ],
    'Dashboard UI' => [
      'App shell'     => 'planned',
      'Stats summary' => 'planned',
      'Data table'    => 'planned',
    ],
    'Ecommerce'    => [
      'Product grid'   => 'planned',
      'Product detail' => 'planned',
      'Cart summary'   => 'planned',
    ],
    'Applications' => [
      'Sign in'          => 'planned',
      'Account settings' => 'planned',
    ],
  ],
  'gallery'    => [
    'priority' => 'P3',
    'status'   => 'planned',
    'layouts'  => [
      '3 columns' => 'Input, Button, Checkbox, Select',
      '2 columns' => 'Alert, Card, Empty state',
      '1 column'  => 'Accordion, Table, Navbar',
    ],
  ],
  'later'      => [
    'P1' => ['Fix confirmed accessibility and responsive layout issues'],
    'P2' => ['Improve component discovery in the docs'],
    'P3' => ['Assess dark mode support'],
  ],
];
