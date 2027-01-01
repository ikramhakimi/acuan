<?php
/** Showcase scene: an app dashboard. Sample data only. */
$people = [
  'aisyah'   => sample_person('aisyah'),
  'oliver'   => sample_person('oliver'),
  'mei_ling' => sample_person('mei_ling'),
  'arjun'    => sample_person('arjun'),
  'salmah'   => sample_person('salmah'),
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
    ['Website refresh', 'Aisyah Rahman', '14 January', '$12,400'],
    ['Mobile app launch', 'Oliver Hughes', '28 January', '$38,000'],
    ['Customer survey', 'Mei Ling Tan', '3 February', '$4,250'],
    ['Office move', 'Arjun Pillai', '20 February', '$21,900'],
    ['Help center rewrite', 'Salmah Idris', '27 February', '$7,600'],
    ['Partner portal', 'Oliver Hughes', '6 March', '$29,500'],
    ['Billing upgrade', 'Aisyah Rahman', '13 March', '$16,200'],
    ['Security review', 'Arjun Pillai', '20 March', '$9,800'],
    ['Spring campaign', 'Mei Ling Tan', '2 April', '$18,300'],
    ['Data migration', 'Oliver Hughes', '10 April', '$24,000'],
    ['Staff training', 'Salmah Idris', '24 April', '$5,400'],
    ['Product photos', 'Mei Ling Tan', '8 May', '$3,900'],
  ],
  'Completed' => [
    ['Annual report', 'Salmah Idris', '12 December', '$6,800'],
    ['Team handbook', 'Aisyah Rahman', '5 December', '$1,500'],
  ],
];

$updates = [
  ['person' => 'oliver', 'text' => 'moved Mobile app launch to testing', 'status' => ['label' => 'In testing', 'variant' => 'info']],
  ['person' => 'mei_ling', 'text' => 'sent the survey to 240 customers', 'status' => ['label' => 'Sent', 'variant' => 'success']],
  ['person' => 'arjun', 'text' => 'is waiting for the lease to be signed', 'status' => ['label' => 'Waiting', 'variant' => 'warning']],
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

// The page number is for the Active tab, the only one with more than one page.
$projects_per_page = 4;

$tabs = [];
foreach ($project_tabs as $label => $rows) {
  $page_count = (int) ceil(count($rows) / $projects_per_page);
  $page       = max(1, min((int) ($_GET['projects_page'] ?? 1), $page_count));
  $first      = ($page - 1) * $projects_per_page;
  $page_rows  = array_slice($rows, $first, $projects_per_page);

  $pagination_html = component_html('pagination', [
    'page'       => $page,
    'page_count' => $page_count,
    'href'       => '#showcase-projects-tab-0',
    'param'      => 'projects_page',
    'label'      => $label . ' projects pages',
    'align'      => 'end',
    'class'      => 'sm:flex-1',
  ]);

  $range = ($first + 1) . '–' . ($first + count($page_rows)) . ' of ' . count($rows) . ' projects';

  $tabs[] = [
    'label'   => $label,
    'content' => component_html('table', [
      'label'   => $label . ' projects',
      'columns' => $project_columns,
      'rows'    => $page_rows,
      'class'   => 'mt-item',
    ]) . '<div class="mt-item flex flex-col items-end gap-item sm:flex-row sm:items-center">'
      . '<p class="text-hint text-muted tabular-nums">' . e($range) . '</p>' . $pagination_html . '</div>',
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
      <h3 class="text-card-title text-strong">Good morning, Aisyah</h3>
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
    'title'       => 'Aisyah Rahman',
    'description' => 'aisyah@example.com',
    'avatar'      => $people['aisyah'],
    'menu'        => [
      'id'    => 'showcase-sidebar-user',
      'items' => [['label' => 'Account', 'icon' => 'user'], ['label' => 'Notifications', 'icon' => 'bell']],
    ],
  ],
  'bar'         => '<p class="font-medium text-strong">Overview</p>',
  'content'     => $dashboard_content,
]); ?>
