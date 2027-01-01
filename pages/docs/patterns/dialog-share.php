<?php
$access = [
  ['person' => 'aisyah', 'email' => 'aisyah@example.com', 'role' => 'Owner'],
  ['person' => 'oliver', 'email' => 'oliver@example.com', 'role' => 'Can edit'],
  ['person' => 'mei_ling', 'email' => 'mei.ling@example.com', 'role' => 'Can view'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('input-group', [
    'label'      => 'Add people',
    'name'       => 'pattern_share_email',
    'type'       => 'email',
    'start'      => [['icon' => 'mail']],
    'end'        => [['label' => 'Invite', 'variant' => 'secondary']],
    'attributes' => ['placeholder' => 'name@example.com', 'autocomplete' => 'off'],
  ]); ?>
  <ul class="divide-y divide-border" role="list">
    <?php foreach ($access as $member): ?>
      <?php $person = $people[$member['person']]; ?>
      <li class="flex items-center gap-inset py-row-y-md">
        <?php component('avatar', $person + ['decorative' => true]); ?>
        <span class="grid min-w-0 flex-1">
          <span class="font-medium text-strong"><?= e($person['name']); ?></span>
          <span class="truncate text-sm text-muted"><?= e($member['email']); ?></span>
        </span>
        <?php if ($member['role'] === 'Owner'): ?>
          <span class="shrink-0 text-muted">Owner</span>
        <?php else: ?>
          <?php component('button', [
            'label'         => $member['role'],
            'variant'       => 'ghost',
            'size'          => 'sm',
            'icon'          => 'chevron-down',
            'icon_position' => 'end',
            'class'         => '-mr-2 shrink-0',
          ]); ?>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php component('select', [
    'label'   => 'Anyone with the link',
    'name'    => 'pattern_share_link',
    'options' => ['none' => 'No access', 'view' => 'Can view', 'edit' => 'Can edit'],
    'value'   => 'view',
  ]); ?>
</div>
<?= $pattern_dialog([
  'id'          => 'pattern-dialog-share',
  'title'       => 'Share “Summer lamps”',
  'description' => '12 products and 3 notes.',
  'content'     => ob_get_clean(),
  'actions'     => [
    ['label' => 'Done'],
    ['label' => 'Copy Link', 'icon' => 'link', 'variant' => 'secondary'],
  ],
]); ?>
