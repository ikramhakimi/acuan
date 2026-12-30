<?php
/** Showcase scene: overlays that open on press, then messages, alerts, loading and empty states. Sample data only. */
$close_action = ['variant' => 'secondary', 'class' => 'js-dialog-close'];

$alerts = [
  ['title' => 'Changes saved', 'message' => 'Everyone in the team can see them.', 'variant' => 'success'],
  ['title' => 'Report is being prepared', 'message' => 'We email you when it is ready.', 'variant' => 'info'],
  ['title' => 'Payment failed', 'message' => 'Check the card details, then try again.', 'variant' => 'danger'],
];

$toast = [
  'message' => 'Website refresh archived',
  'variant' => 'success',
  'action'  => ['label' => 'Undo'],
];

$messages = [
  [
    'name'    => 'Sam Lee',
    'avatar'  => ['name' => 'Sam Lee', 'src' => url('images/avatars/male-01.jpeg')],
    'bubbles' => [['text' => 'Can we move the review to Thursday?']],
  ],
  [
    'name'      => 'You',
    'hide_name' => true,
    'align'     => 'end',
    'avatar'    => ['name' => 'Alex Tan', 'src' => url('images/avatars/female-01.jpeg')],
    'bubbles'   => [['text' => 'Thursday at 10:00 works. I will update the invite.']],
    'status'    => ['label' => 'Delivered'],
  ],
];

$drawer_content = component_html('data-list', [
  'divided' => true,
  'items'   => [
    ['label' => 'Owner', 'value' => 'Alex Tan'],
    ['label' => 'Due', 'value' => '14 January'],
    ['label' => 'Budget', 'value' => '$12,400'],
    ['label' => 'State', 'content' => component_html('badge', ['label' => 'On track', 'variant' => 'success'])],
  ],
]);
?>
<div class="grid gap-section p-container-lg">
  <div class="flex flex-wrap gap-related">
    <?php component('dialog', [
      'id'          => 'showcase-dialog',
      'title'       => 'Delete this project?',
      'description' => 'Its tasks and files are deleted too. You cannot undo this.',
      'trigger'     => ['label' => 'Open Dialog', 'variant' => 'secondary'],
      'actions'     => [
        ['label' => 'Delete Project', 'variant' => 'danger', 'class' => 'js-dialog-close'],
        ['label' => 'Keep Project', 'attributes' => ['autofocus' => true]] + $close_action,
      ],
    ]); ?>
    <?php component('drawer', [
      'id'          => 'showcase-drawer',
      'title'       => 'Website refresh',
      'description' => 'Project details.',
      'trigger'     => ['label' => 'Open Drawer', 'variant' => 'secondary'],
      'content'     => $drawer_content,
      'actions'     => [['label' => 'Close'] + $close_action],
    ]); ?>
    <?php component('popover', [
      'id'          => 'showcase-popover',
      'title'       => 'Share project',
      'description' => 'Anyone with the link can view it.',
      'trigger'     => ['label' => 'Open Popover'],
      'content'     => component_html('input', [
        'label'    => 'Link',
        'name'     => 'showcase_link',
        'value'    => 'https://example.com/p/website-refresh',
        'readonly' => true,
      ]),
    ]); ?>
    <?php component('menu', [
      'id'      => 'showcase-menu',
      'trigger' => ['label' => 'Open Menu', 'icon' => 'chevron-down', 'icon_position' => 'end'],
      'items'   => [
        ['label' => 'Edit', 'icon' => 'pencil'],
        ['label' => 'Copy', 'icon' => 'copy'],
        ['label' => 'Delete', 'icon' => 'trash', 'variant' => 'danger'],
      ],
    ]); ?>
    <?php component('tooltip', [
      'id'      => 'showcase-tooltip',
      'content' => 'Opens on hover and keyboard focus.',
      'trigger' => ['label' => 'Show Tooltip'],
    ]); ?>
    <?php component('button', [
      'label'      => 'Show Toast',
      'variant'    => 'secondary',
      'class'      => 'js-toast-open',
      'attributes' => ['data-toast' => json_encode($toast)],
    ]); ?>
  </div>

  <div class="grid items-start gap-section lg:grid-cols-2">
    <div class="grid min-w-0 gap-group">
      <h3 class="text-lg font-semibold text-strong">Alerts</h3>
      <?php foreach ($alerts as $alert): ?>
        <?php component('alert', $alert); ?>
      <?php endforeach; ?>
    </div>
    <div class="grid min-w-0 gap-group">
      <h3 class="text-lg font-semibold text-strong">Conversation</h3>
      <?php foreach ($messages as $message): ?>
        <?php component('message', $message); ?>
      <?php endforeach; ?>
      <?php component('shimmer', ['text' => 'Sam is typing…']); ?>
    </div>
  </div>

  <div class="grid items-start gap-section lg:grid-cols-2">
    <?php component('empty', [
      'title'       => 'No files yet',
      'description' => 'Upload the first file, or create a document.',
      'icon'        => 'folder',
      'variant'     => 'outline',
      'actions'     => [['label' => 'Upload File', 'icon' => 'upload'], ['label' => 'Create Document', 'variant' => 'secondary']],
    ]); ?>
    <div class="grid min-w-0 content-start gap-group">
      <h3 class="text-lg font-semibold text-strong">Button and field states</h3>
      <div class="flex flex-wrap gap-related">
        <?php component('button', ['label' => 'Saving', 'loading' => true]); ?>
        <?php component('button', ['label' => 'Not Available', 'disabled' => true]); ?>
      </div>
      <?php component('input', [
        'label' => 'Email',
        'name'  => 'showcase_email',
        'type'  => 'email',
        'value' => 'alex@example',
        'error' => 'Enter a full email address, such as alex@example.com.',
      ]); ?>
      <?php component('input', ['label' => 'Account ID', 'name' => 'showcase_account', 'value' => 'AC-1042', 'disabled' => true]); ?>
    </div>
  </div>
</div>
