<?php

$sample_link = '#props-title';

// Sample content shared by the examples. The names and pages are made up.
$sample_content = '<div class="grid gap-item p-container"><div class="h-24 rounded-container bg-muted"></div>'
  . '<div class="h-40 rounded-container bg-muted"></div></div>';

$inset_content = '<p class="p-container">The content sits in a panel of its own.</p>';

$basic_items = [
  ['label' => 'Home', 'href' => $sample_link, 'icon' => 'panel-top', 'current' => true],
  ['label' => 'Inbox', 'href' => $sample_link, 'icon' => 'inbox'],
  ['label' => 'Calendar', 'href' => $sample_link, 'icon' => 'calendar'],
  ['label' => 'Settings', 'href' => $sample_link, 'icon' => 'settings'],
];

// Props every example shares, so it fits in the preview.
$preview = [
  'contained' => true,
  'class'     => 'h-96 rounded-container border border-border',
];

return [
  'title'         => 'Sidebar',
  'description'   => 'Main navigation beside the content of an app. It collapses to icons or out of view, and opens as a panel on small screens.',
  'demo'          => [
    'items' => [
      [
        'id'          => 'demo-sidebar',
        'label'       => 'Demo',
        'collapsible' => 'icon',
        'shortcut'    => true,
        'header'      => [
          'title'       => 'Example workspace',
          'description' => 'Team plan',
          'icon'        => 'shapes',
          'href'        => $sample_link,
        ],
        'groups'      => [
          [
            'title' => 'Workspace',
            'items' => [
              ['label' => 'Overview', 'href' => $sample_link, 'icon' => 'panel-top', 'current' => true],
              ['label' => 'Inbox', 'href' => $sample_link, 'icon' => 'inbox', 'badge' => '24'],
              [
                'label' => 'Documents',
                'icon'  => 'file-text',
                'open'  => true,
                'items' => [
                  ['label' => 'Drafts', 'href' => $sample_link],
                  ['label' => 'Published', 'href' => $sample_link],
                ],
              ],
            ],
          ],
          [
            'title' => 'Manage',
            'items' => [
              ['label' => 'Members', 'href' => $sample_link, 'icon' => 'users'],
              ['label' => 'Settings', 'href' => $sample_link, 'icon' => 'settings'],
            ],
          ],
        ],
        'footer'      => [
          'title'       => 'Alex Tan',
          'description' => 'alex@example.com',
          'avatar'      => ['name' => 'Alex Tan'],
          'menu'        => [
            'id'    => 'demo-sidebar-user',
            'items' => [
              ['label' => 'Account', 'icon' => 'user'],
              ['label' => 'Notifications', 'icon' => 'bell'],
            ],
          ],
        ],
        'bar'         => '<p class="font-medium text-strong">Overview</p>',
        'content'     => $sample_content,
        'contained'   => true,
        'class'       => 'h-120 rounded-container border border-border',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('sidebar', [
  'id'          => 'app',
  'label'       => 'Main',
  'collapsible' => 'icon',
  'remember'    => true,
  'shortcut'    => true,
  'header'      => ['title' => 'Example workspace', 'icon' => 'shapes', 'href' => url('dashboard')],
  'groups'      => [
    [
      'title' => 'Workspace',
      'items' => [
        ['label' => 'Overview', 'href' => url('dashboard'), 'icon' => 'panel-top', 'current' => true],
        ['label' => 'Example form', 'href' => url('dashboard/example-form'), 'icon' => 'pencil'],
      ],
    ],
  ],
  'content'     => '<main id="main" tabindex="-1">' . $content . '</main>',
]); ?>
CODE,
    'notes' => [
      'Use it once per page, in the layout. It wraps the content, so put your main element in content.',
      'Below 1024px it is hidden, and the button in the bar opens it over the page.',
      'Set remember to keep it collapsed on the next page. It saves a cookie named sidebar- and the id.',
      'Set shortcut to toggle it with Ctrl+B, or Cmd+B on a Mac. It replaces what the browser does with those keys.',
      'Give every item an icon when collapsible is icon. Without one, a collapsed row is empty.',
      'For details or a task beside the page, use Drawer.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['sidebar', 'Layout that holds the panel and the content.'],
    'parts' => [
      ['panel', 'Column from lg. A native popover on smaller screens.'],
      ['header', 'Name of the app or workspace, with an optional menu.'],
      ['nav', 'Groups of items. Only this part scrolls.'],
      ['group', 'Optional title and action above a list of items.'],
      ['item', 'Link, button, or a title that opens a nested list.'],
      ['footer', 'Often the signed-in person, with a menu.'],
      ['bar', 'Row above the content with the toggle button.'],
      ['content', 'Raw HTML content.'],
    ],
  ],
  'accessibility' => [
    'The items sit in a nav element. Set label to a name that no other navigation on the page has.',
    'The current page has a line and heavier text as well as a color, and aria-current for screen readers.',
    'The toggle button tells screen readers if the sidebar is expanded. Out of view, its items cannot be focused.',
    'As icons, items keep their label and badge for screen readers. On hover, the browser shows the label.',
    'People who use a keyboard do not see that label, so choose icons that are easy to recognize.',
    'On small screens, Escape or a tap outside closes the panel and focus returns to the button.',
    'With reduced motion, it opens and closes at once.',
  ],
  'examples'      => [
    [
      'title'       => 'Out of view',
      'description' => 'The default. Collapsing it gives the whole width to the content.',
      'items'       => [
        $preview + [
          'id'      => 'offcanvas-sidebar',
          'label'   => 'Out of view example',
          'groups'  => [['items' => $basic_items]],
          'content' => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Icons',
      'description' => 'Set collapsible to icon to keep a narrow column. Set collapsed to start that way.',
      'items'       => [
        $preview + [
          'id'          => 'icon-sidebar',
          'label'       => 'Icons example',
          'collapsible' => 'icon',
          'collapsed'   => true,
          'groups'      => [['title' => 'Workspace', 'items' => $basic_items]],
          'content'     => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Always open',
      'description' => 'Set collapsible to none. On small screens it still opens from the bar.',
      'items'       => [
        $preview + [
          'id'          => 'fixed-sidebar',
          'label'       => 'Always open example',
          'collapsible' => 'none',
          'groups'      => [['items' => $basic_items]],
          'bar'         => '<p class="font-medium text-strong">Home</p>',
          'content'     => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Floating',
      'description' => 'The sidebar has space and a border on every side.',
      'items'       => [
        $preview + [
          'id'          => 'floating-sidebar',
          'label'       => 'Floating example',
          'variant'     => 'floating',
          'collapsible' => 'icon',
          'groups'      => [['items' => $basic_items]],
          'content'     => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Inset',
      'description' => 'The content sits in a panel, and the sidebar is part of the background.',
      'items'       => [
        $preview + [
          'id'      => 'inset-sidebar',
          'label'   => 'Inset example',
          'variant' => 'inset',
          'groups'  => [['items' => $basic_items]],
          'content' => $inset_content,
        ],
      ],
    ],
    [
      'title'       => 'Right side',
      'description' => 'Set side to right. It then comes after the content for the keyboard too.',
      'items'       => [
        $preview + [
          'id'      => 'right-sidebar',
          'label'   => 'Right side example',
          'side'    => 'right',
          'groups'  => [['items' => $basic_items]],
          'bar'     => '<p class="font-medium text-strong">Home</p>',
          'content' => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Groups',
      'description' => 'A group can have an action beside its title. Set collapsible on a group to let people close it.',
      'items'       => [
        $preview + [
          'id'      => 'groups-sidebar',
          'label'   => 'Groups example',
          'groups'  => [
            [
              'title'  => 'Projects',
              'action' => ['label' => 'Add project', 'icon' => 'plus'],
              'items'  => [
                ['label' => 'Website', 'href' => $sample_link, 'icon' => 'folder', 'current' => true],
                ['label' => 'Mobile app', 'href' => $sample_link, 'icon' => 'folder'],
              ],
            ],
            [
              'title'       => 'Help',
              'collapsible' => true,
              'items'       => [
                ['label' => 'Guides', 'href' => $sample_link, 'icon' => 'file-text'],
                ['label' => 'Contact support', 'href' => $sample_link, 'icon' => 'mail'],
              ],
            ],
          ],
          'content' => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Nested items',
      'description' => 'Give an item its own items. It opens by itself when one of them is the current page. One level only.',
      'items'       => [
        $preview + [
          'id'          => 'nested-sidebar',
          'label'       => 'Nested items example',
          'collapsible' => 'icon',
          'groups'      => [
            [
              'items' => [
                ['label' => 'Home', 'href' => $sample_link, 'icon' => 'panel-top'],
                [
                  'label' => 'Documents',
                  'icon'  => 'file-text',
                  'items' => [
                    ['label' => 'Drafts', 'href' => $sample_link],
                    ['label' => 'Published', 'href' => $sample_link, 'current' => true],
                  ],
                ],
                [
                  'label' => 'Settings',
                  'icon'  => 'settings',
                  'items' => [
                    ['label' => 'General', 'href' => $sample_link],
                    ['label' => 'Members', 'href' => $sample_link],
                  ],
                ],
              ],
            ],
          ],
          'content'     => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Badges and actions',
      'description' => 'A badge shows a short count. An item can also have one button, or a menu with several actions.',
      'items'       => [
        $preview + [
          'id'      => 'actions-sidebar',
          'label'   => 'Badges and actions example',
          'groups'  => [
            [
              'items' => [
                ['label' => 'Inbox', 'href' => $sample_link, 'icon' => 'inbox', 'badge' => '24', 'current' => true],
                [
                  'label'  => 'Documents',
                  'href'   => $sample_link,
                  'icon'   => 'file-text',
                  'action' => ['label' => 'Add document', 'icon' => 'plus'],
                ],
                [
                  'label' => 'Website',
                  'href'  => $sample_link,
                  'icon'  => 'folder',
                  'badge' => '3',
                  'menu'  => [
                    'id'    => 'website-options',
                    'items' => [
                      ['label' => 'Rename', 'icon' => 'pencil'],
                      ['label' => 'Delete', 'icon' => 'trash', 'variant' => 'danger'],
                    ],
                  ],
                ],
              ],
            ],
          ],
          'content' => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Header and footer menus',
      'description' => 'Add a menu to switch workspace or open account options. Both stay in view while the items scroll.',
      'items'       => [
        $preview + [
          'id'          => 'menus-sidebar',
          'label'       => 'Header and footer example',
          'collapsible' => 'icon',
          'header'      => [
            'title' => 'Example workspace',
            'icon'  => 'shapes',
            'menu'  => [
              'id'    => 'workspace-options',
              'items' => [
                ['label' => 'Example workspace', 'checked' => true],
                ['label' => 'Second workspace', 'checked' => false],
              ],
            ],
          ],
          'groups'      => [['items' => $basic_items]],
          'footer'      => [
            'title'       => 'Alex Tan',
            'description' => 'alex@example.com',
            'avatar'      => ['name' => 'Alex Tan'],
            'menu'        => [
              'id'    => 'account-options',
              'items' => [
                ['label' => 'Account', 'icon' => 'user'],
                ['label' => 'Notifications', 'icon' => 'bell'],
              ],
            ],
          ],
          'content'     => $sample_content,
        ],
      ],
    ],
    [
      'title'       => 'Loading',
      'description' => 'Set loading on a group to the number of rows to expect, until its items are ready.',
      'items'       => [
        $preview + [
          'id'      => 'loading-sidebar',
          'label'   => 'Loading example',
          'groups'  => [['title' => 'Projects', 'loading' => 5]],
          'content' => $sample_content,
        ],
      ],
    ],
  ],
  'related'       => ['drawer', 'menu', 'link', 'avatar'],
  'props'         => [
    ['id', 'string', "''", 'Unique ID. Required, because it links the buttons to the panel and names the cookie.'],
    ['label', 'string', "'Main'", 'Name of the navigation for screen readers.'],
    ['groups', 'array', '[]', 'List of groups: title, items, action, collapsible, open and loading. Action takes button props. Open is true by default.'],
    ['groups[].items', 'array', '[]', 'List of items: label, href, icon, current, badge, action, menu, items, open, class and attributes. Without href an item is a button. An item with its own items opens them, so its href, action and menu are not used.'],
    ['header', 'array', '[]', 'title, description, icon or avatar, href and menu. Avatar and menu take the props of those components.'],
    ['footer', 'array', '[]', 'The same keys as header.'],
    ['bar', 'string', "''", 'Raw HTML beside the toggle button, such as a page title. Escape dynamic values with e() first.'],
    ['content', 'string', "''", 'Raw HTML beside the sidebar. Escape dynamic values with e() first.'],
    ['side', 'string', "'left'", 'left or right.'],
    ['variant', 'string', "'sidebar'", 'sidebar, floating or inset.'],
    ['collapsible', 'string', "'offcanvas'", 'offcanvas, icon or none.'],
    ['collapsed', 'bool', 'false', 'Starts collapsed. A state saved by remember comes first.'],
    ['remember', 'bool', 'false', 'Saves the state in a cookie for one year.'],
    ['shortcut', 'bool', 'false', 'Toggles with Ctrl+B or Cmd+B. Set it on one sidebar per page.'],
    ['contained', 'bool', 'false', 'Fits the sidebar to its box instead of the screen, for previews. Set the height with class.'],
    ['class', 'string', "''", 'Extra layout classes for the layout, such as height.'],
  ],
];
