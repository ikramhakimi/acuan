<?php
/** Showcase scene: an app dashboard. Sample data only. */
$people = [
  'alex'  => ['name' => 'Alex Tan', 'src' => url('images/avatars/female-01.jpeg')],
  'sam'   => ['name' => 'Sam Lee', 'src' => url('images/avatars/male-01.jpeg')],
  'kim'   => ['name' => 'Kim Wong', 'src' => url('images/avatars/female-02.jpeg')],
  'robin' => ['name' => 'Robin Shah', 'src' => url('images/avatars/male-02.jpeg')],
  'jamie' => ['name' => 'Jamie Lim', 'src' => url('images/avatars/female-03.jpeg')],
];

$stats = [
  ['label' => 'Active projects', 'value' => '12', 'badge' => ['label' => '2 new', 'variant' => 'info']],
  ['label' => 'Tasks completed', 'value' => '148', 'badge' => ['label' => 'Up 12%', 'variant' => 'success']],
  ['label' => 'Due this week', 'value' => '9', 'badge' => ['label' => '3 today', 'variant' => 'warning']],
  ['label' => 'Overdue', 'value' => '2', 'badge' => ['label' => 'Needs action', 'variant' => 'danger']],
];

$project_columns = [
  ['label' => 'Project'],
  ['label' => 'Owner'],
  ['label' => 'Due'],
  ['label' => 'Budget', 'align' => 'end'],
];

$project_tabs = [
  'Active'    => [
    ['Website refresh', 'Alex Tan', '14 January', '$12,400'],
    ['Mobile app launch', 'Sam Lee', '28 January', '$38,000'],
    ['Customer survey', 'Kim Wong', '3 February', '$4,250'],
    ['Office move', 'Robin Shah', '20 February', '$21,900'],
  ],
  'Completed' => [
    ['Annual report', 'Jamie Lim', '12 December', '$6,800'],
    ['Team handbook', 'Alex Tan', '5 December', '$1,500'],
  ],
];

$updates = [
  ['person' => 'sam', 'text' => 'moved Mobile app launch to testing', 'status' => ['label' => 'In testing', 'variant' => 'info']],
  ['person' => 'kim', 'text' => 'sent the survey to 240 customers', 'status' => ['label' => 'Sent', 'variant' => 'success']],
  ['person' => 'robin', 'text' => 'is waiting for the lease to be signed', 'status' => ['label' => 'Waiting', 'variant' => 'warning']],
];

$sidebar_groups = [
  [
    'title' => 'Workspace',
    'items' => [
      ['label' => 'Overview', 'href' => '#dashboard', 'icon' => 'panel-top', 'current' => true],
      ['label' => 'Inbox', 'href' => '#dashboard', 'icon' => 'inbox', 'badge' => '24'],
      ['label' => 'Calendar', 'href' => '#dashboard', 'icon' => 'calendar'],
      [
        'label' => 'Documents',
        'icon'  => 'file-text',
        'open'  => true,
        'items' => [
          ['label' => 'Drafts', 'href' => '#dashboard'],
          ['label' => 'Published', 'href' => '#dashboard'],
        ],
      ],
    ],
  ],
  [
    'title' => 'Manage',
    'items' => [
      ['label' => 'Members', 'href' => '#dashboard', 'icon' => 'users'],
      ['label' => 'Settings', 'href' => '#settings', 'icon' => 'settings'],
    ],
  ],
];

$tabs = [];
foreach ($project_tabs as $label => $rows) {
  $tabs[] = [
    'label'   => $label,
    'content' => component_html('table', [
      'label'   => $label . ' projects',
      'columns' => $project_columns,
      'rows'    => $rows,
      'class'   => 'mt-item',
    ]),
  ];
}
?>
<?php ob_start(); ?>
<ul class="grid gap-item">
  <?php foreach ($updates as $update): ?>
    <?php $person = $people[$update['person']]; ?>
    <li class="flex items-start gap-related">
      <?php component('avatar', $person + ['size' => 'sm', 'decorative' => true]); ?>
      <div class="grid min-w-0 gap-tight">
        <p><span class="font-medium text-strong"><?= e($person['name']); ?></span> <?= e($update['text']); ?></p>
        <?php component('status', $update['status'] + ['size' => 'sm']); ?>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
<?php $updates_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="grid gap-group p-container">
  <?php component('breadcrumb', [
    'label' => 'Sample breadcrumb',
    'items' => [
      ['label' => 'Home', 'href' => '#dashboard'],
      ['label' => 'Product team', 'href' => '#dashboard'],
      ['label' => 'Overview'],
    ],
  ]); ?>
  <div class="flex flex-wrap items-center justify-between gap-item">
    <div class="grid gap-tight">
      <h3 class="text-lg font-semibold text-strong">Good morning, Alex</h3>
      <p class="text-muted">Three tasks are due today.</p>
    </div>
    <div class="flex flex-wrap items-center gap-related">
      <?php component('avatar-group', ['label' => 'Product team', 'items' => array_values($people), 'max' => 3]); ?>
      <?php component('menu', [
        'id'      => 'showcase-project-menu',
        'trigger' => ['label' => 'Actions', 'icon' => 'chevron-down', 'icon_position' => 'end'],
        'items'   => [
          ['label' => 'Edit Team', 'icon' => 'pencil'],
          ['label' => 'Download Report', 'icon' => 'download'],
          ['label' => 'Delete Team', 'icon' => 'trash', 'variant' => 'danger'],
        ],
      ]); ?>
      <?php component('button', ['label' => 'New Project', 'icon' => 'plus']); ?>
    </div>
  </div>
  <dl class="grid grid-cols-2 gap-item xl:grid-cols-4">
    <?php foreach ($stats as $stat): ?>
      <div class="grid content-start justify-items-start gap-related rounded-container border border-border bg-surface p-container">
        <dt class="text-muted"><?= e($stat['label']); ?></dt>
        <dd class="text-3xl font-semibold text-strong"><?= e($stat['value']); ?></dd>
        <dd><?php component('badge', $stat['badge']); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
  <div class="grid items-start gap-group xl:grid-cols-3">
    <div class="min-w-0 xl:col-span-2">
      <?php component('tabs', ['id' => 'showcase-projects', 'label' => 'Projects', 'tabs' => $tabs]); ?>
    </div>
    <?php component('card', ['title' => 'Latest updates', 'heading_level' => 4, 'content' => $updates_content]); ?>
  </div>
</div>
<?php $dashboard_content = ob_get_clean(); ?>

<?php component('sidebar', [
  'id'          => 'showcase-sidebar',
  'label'       => 'Sample workspace',
  'collapsible' => 'icon',
  'contained'   => true,
  'header'      => ['title' => 'Example workspace', 'description' => 'Team plan', 'icon' => 'shapes', 'href' => '#dashboard'],
  'groups'      => $sidebar_groups,
  'footer'      => [
    'title'       => 'Alex Tan',
    'description' => 'alex@example.com',
    'avatar'      => $people['alex'],
    'menu'        => [
      'id'    => 'showcase-sidebar-user',
      'items' => [['label' => 'Account', 'icon' => 'user'], ['label' => 'Notifications', 'icon' => 'bell']],
    ],
  ],
  'bar'         => '<p class="font-medium text-strong">Overview</p>',
  'content'     => $dashboard_content,
]); ?>
