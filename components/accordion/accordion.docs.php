<?php

// Sample content from the shadcn/ui accordion examples.
$subscription_items = [
  [
    'title'   => 'What subscription plans do you offer?',
    'content' => '<p>We offer three subscription tiers: Starter ($9/month), Professional ($29/month), and Enterprise '
      . '($99/month). Each plan includes increasing storage limits, API access, priority support, and team '
      . 'collaboration features.</p>',
    'open'    => true,
  ],
  [
    'title'   => 'How does billing work?',
    'content' => '<p>Billing occurs automatically at the start of each billing cycle. We accept all major credit cards, '
      . 'PayPal, and ACH transfers for enterprise customers. You\'ll receive an invoice via email after each payment.</p>',
  ],
  [
    'title'   => 'How do I cancel my subscription?',
    'content' => '<p>You can cancel your subscription anytime from your account settings. There are no cancellation fees '
      . 'or penalties. Your access will continue until the end of your current billing period.</p>',
  ],
];

return [
  'title'         => 'Accordion',
  'description'   => 'Stacked headings that each open a section of content. To switch between views in one place, use Tabs.',
  'demo'          => [
    'items' => [
      [
        'id'            => 'demo-accordion',
        'heading_level' => 2,
        'class'         => 'max-w-medium',
        'items'         => [
          [
            'title'   => 'How do I reset my password?',
            'content' => '<p>Click on \'Forgot Password\' on the login page, enter your email address, and we\'ll send '
              . 'you a link to reset your password. The link will expire in 24 hours.</p>',
            'open'    => true,
          ],
          [
            'title'   => 'Can I change my subscription plan?',
            'content' => '<p>Yes, you can upgrade or downgrade your plan at any time from your account settings. '
              . 'Changes will be reflected in your next billing cycle.</p>',
          ],
          [
            'title'   => 'What payment methods do you accept?',
            'content' => '<p>We accept all major credit cards, PayPal, and bank transfers. All payments are processed '
              . 'securely through our payment partners.</p>',
          ],
        ],
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('accordion', [
  'id'    => 'help',
  'items' => [
    ['title' => 'How do I reset my password?', 'content' => '<p>' . e($password_answer) . '</p>', 'open' => true],
    ['title' => 'Can I change my subscription plan?', 'content' => '<p>' . e($plan_answer) . '</p>'],
  ],
]); ?>
CODE,
    'notes' => [
      'Use it for content people scan and read in part, such as questions and answers or long settings.',
      'Do not hide something everyone must read. Show it on the page instead.',
      'Every item can be closed. Set open on an item to start with it open.',
      'Give each accordion its own id. Two with the same id close each other\'s items.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['accordion', 'Wrapper with a line between items. Bordered adds a border.'],
    'parts' => [
      ['item', 'Native details element.'],
      ['trigger', 'Full-width row that opens and closes the panel.'],
      ['start', 'Optional number, icon or status before the title.'],
      ['title', 'Heading inside the trigger.'],
      ['meta', 'Optional short text or status at the end of the trigger.'],
      ['chevron', 'Points down when closed and up when open.'],
      ['panel', 'Raw HTML content.'],
    ],
  ],
  'accessibility' => [
    'Tab moves between triggers. Enter and Space open and close the focused one.',
    'Titles are real headings. Set heading_level to one below the heading around the accordion.',
    'Do not put links or buttons in a title, start or meta. Put them in the panel.',
    'Screen readers read start and meta as part of the trigger. Give an icon in them a hidden label.',
    'A disabled item cannot be focused and its content is left out of the page. Say nearby why it is not available.',
    'Works without JavaScript. With reduced motion, panels open at once.',
  ],
  'examples'      => [
    [
      'title'       => 'Multiple',
      'description' => 'Set multiple to let several items stay open at the same time.',
      'items'       => [
        [
          'id'       => 'multiple-accordion',
          'multiple' => true,
          'class'    => 'max-w-medium',
          'items'    => [
            [
              'title'   => 'Notification Settings',
              'content' => '<p>Manage how you receive notifications. You can enable email alerts for updates or push '
                . 'notifications for mobile devices.</p>',
              'open'    => true,
            ],
            [
              'title'   => 'Privacy & Security',
              'content' => '<p>Control your privacy settings and security preferences. Enable two-factor '
                . 'authentication, manage connected devices, review active sessions, and configure data sharing '
                . 'preferences. You can also download your data or delete your account.</p>',
            ],
            [
              'title'   => 'Billing & Subscription',
              'content' => '<p>View your current plan, payment history, and upcoming invoices. Update your payment '
                . 'method, change your subscription tier, or cancel your subscription.</p>',
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'Set disabled on an item that is not available. It stays closed.',
      'items'       => [
        [
          'id'    => 'disabled-accordion',
          'class' => 'max-w-medium',
          'items' => [
            [
              'title'   => 'Can I access my account history?',
              'content' => '<p>Yes, you can view your complete account history including all transactions, plan '
                . 'changes, and support tickets in the Account History section of your dashboard.</p>',
            ],
            [
              'title'    => 'Premium feature information',
              'content'  => '<p>This section contains information about premium features. Upgrade your plan to access '
                . 'this content.</p>',
              'disabled' => true,
            ],
            [
              'title'   => 'How do I update my email address?',
              'content' => '<p>You can update your email address in your account settings. You\'ll receive a '
                . 'verification email at your new address to confirm the change.</p>',
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Bordered',
      'description' => 'Adds a border around the items. Use it when the accordion stands alone on a page.',
      'items'       => [
        [
          'id'      => 'bordered-accordion',
          'variant' => 'bordered',
          'class'   => 'max-w-medium',
          'items'   => [
            [
              'title'   => 'How does billing work?',
              'content' => '<p>We offer monthly and annual subscription plans. Billing is charged at the beginning of '
                . 'each cycle, and you can cancel anytime. All plans include automatic backups, 24/7 support, and '
                . 'unlimited team members.</p>',
              'open'    => true,
            ],
            [
              'title'   => 'Is my data secure?',
              'content' => '<p>Yes. We use end-to-end encryption, SOC 2 Type II compliance, and regular third-party '
                . 'security audits. All data is encrypted at rest and in transit using industry-standard protocols.</p>',
            ],
            [
              'title'   => 'What integrations do you support?',
              'content' => '<p>We integrate with 500+ popular tools including Slack, Zapier, Salesforce, HubSpot, and '
                . 'more. You can also build custom integrations using our REST API and webhooks.</p>',
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'Start and meta',
      'description' => 'Set start to show a number or a status before the title, and meta for a short text after it.',
      'items'       => [
        [
          'id'      => 'meta-accordion',
          'variant' => 'bordered',
          'class'   => 'max-w-medium',
          'items'   => [
            [
              'title'   => 'Set up your account',
              'start'   => component_html('status', [
                'label'        => 'Done',
                'label_hidden' => true,
                'variant'      => 'success',
                'icon'         => 'check',
              ]),
              'meta'    => '3 of 3',
              'content' => '<p>Your name, email address and password are saved.</p>',
            ],
            [
              'title'   => 'Invite your team',
              'start'   => '<span class="w-4 text-center">2</span>',
              'meta'    => '2 of 5',
              'content' => '<p>Two people joined. Three invitations are waiting for a reply.</p>',
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'In a card',
      'description' => 'Use the plain variant, because the card already has a border.',
      'component'   => 'card',
      'items'       => [
        [
          'title'       => 'Subscription & Billing',
          'description' => 'Common questions about your account, plans, payments and cancellations.',
          'class'       => 'max-w-narrow',
          'content'     => component_html('accordion', [
            'id'            => 'card-accordion',
            'heading_level' => 4,
            'items'         => $subscription_items,
          ]),
        ],
      ],
      'code'        => <<<'CODE'
<?php component('card', [
  'title'       => 'Subscription & Billing',
  'description' => 'Common questions about your account, plans, payments and cancellations.',
  'class'       => 'max-w-narrow',
  'content'     => component_html('accordion', [
    'id'            => 'card-accordion',
    'heading_level' => 4,
    'items'         => $subscription_items,
  ]),
]); ?>
CODE,
    ],
  ],
  'related'       => ['collapse', 'tabs', 'card', 'frame'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required, because it links the items so only one is open at a time.'],
    ['items', 'array', '[]', 'List of items: title, start, meta, content, open and disabled. Start, meta and content are raw HTML, so escape dynamic values with e() first.'],
    ['multiple', 'bool', 'false', 'Lets several items stay open at the same time.'],
    ['heading_level', 'int', '3', '2, 3 or 4. One level below the heading around the accordion. The size stays the same.'],
    ['variant', 'string', "'plain'", 'plain or bordered.'],
    ['class', 'string', "''", 'Extra layout classes, such as margin or width.'],
  ],
];
