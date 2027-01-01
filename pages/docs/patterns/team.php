<?php
$members = [
  ['person' => 'aisyah', 'email' => 'aisyah@example.com', 'role' => 'Owner', 'status' => 'Active', 'variant' => 'success'],
  ['person' => 'oliver', 'email' => 'oliver@example.com', 'role' => 'Admin', 'status' => 'Active', 'variant' => 'success'],
  ['person' => 'mei_ling', 'email' => 'mei.ling@example.com', 'role' => 'Editor', 'status' => 'Invited', 'variant' => 'warning'],
  ['person' => 'arjun', 'email' => 'arjun@example.com', 'role' => 'Viewer', 'status' => 'Inactive', 'variant' => 'neutral'],
];
$rows = [];
?>
<?php foreach ($members as $member): ?>
  <?php $person = $people[$member['person']]; ?>
  <?php ob_start(); ?>
  <span class="flex items-center gap-inset whitespace-normal">
    <?php component('avatar', $person + ['decorative' => true, 'class' => 'max-sm:hidden']); ?>
    <span class="grid min-w-0">
      <span><?= e($person['name']); ?></span>
      <span class="text-sm font-normal text-muted max-sm:hidden"><?= e($member['email']); ?></span>
    </span>
  </span>
  <?php
  $name   = ob_get_clean();
  $status = component_html('badge', ['label' => $member['status'], 'variant' => $member['variant'], 'dot' => true]);
  $menu   = component_html('menu', [
    'id'      => 'pattern-team-' . $member['person'],
    'align'   => 'end',
    'trigger' => [
      'label'     => 'Actions for ' . $person['name'],
      'icon'      => 'ellipsis',
      'icon_only' => true,
      'variant'   => 'ghost',
      'size'      => 'sm',
      // The dots line up with the edge of the button above, not their empty hit area.
      'class'     => '-mr-2',
    ],
    'items'   => [
      ['label' => 'Change Role', 'icon' => 'pencil'],
      ['label' => 'Send a Message', 'icon' => 'mail'],
      ['label' => 'Remove', 'icon' => 'trash', 'variant' => 'danger'],
    ],
  ]);
  $rows[] = [['html' => $name], $member['role'], ['html' => $status], ['html' => $menu]];
  ?>
<?php endforeach; ?>
<?= $pattern_card([
  'title'         => 'Team members',
  'description'   => 'Manage who has access to this workspace.',
  'header_action' => component_html('button', ['label' => 'Invite', 'icon' => 'plus']),
  'content'       => component_html('table', [
    'label'     => 'Team members',
    'variant'   => 'flush',
    'row_align' => 'center',
    'columns'   => [
      ['label' => 'Member'],
      ['label' => 'Role'],
      ['label' => 'Status'],
      ['label' => 'Actions', 'label_hidden' => true, 'align' => 'end'],
    ],
    'rows'      => $rows,
    // The last row ends at the edge of the card.
    'class'     => '-mb-(--card-spacing)',
  ]),
]); ?>
