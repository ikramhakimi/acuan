<?php
$members = [
  ['person' => 'aisyah', 'email' => 'aisyah@example.com', 'role' => 'Owner', 'status' => 'Active', 'variant' => 'success'],
  ['person' => 'oliver', 'email' => 'oliver@example.com', 'role' => 'Admin', 'status' => 'Active', 'variant' => 'success'],
  ['person' => 'mei_ling', 'email' => 'mei.ling@example.com', 'role' => 'Editor', 'status' => 'Invited', 'variant' => 'warning'],
  ['person' => 'arjun', 'email' => 'arjun@example.com', 'role' => 'Viewer', 'status' => 'Inactive', 'variant' => 'neutral'],
];
$heading_class = 'px-row-x py-row-y-sm text-left text-sm font-normal text-muted first:pl-(--card-spacing)';
$cell_class    = 'px-row-x py-row-y-md';
?>
<?php ob_start(); ?>
<div class="-mx-(--card-spacing) -mb-(--card-spacing)">
  <table class="w-full">
    <thead class="border-y border-border bg-background">
      <tr>
        <th class="<?= e($heading_class); ?>" scope="col">Member</th>
        <th class="<?= e($heading_class); ?>" scope="col">Role</th>
        <th class="<?= e($heading_class); ?>" scope="col">Status</th>
        <td></td>
      </tr>
    </thead>
    <tbody class="divide-y divide-border">
      <?php foreach ($members as $member): ?>
        <?php $person = $people[$member['person']]; ?>
        <tr>
          <th class="<?= e($cell_class); ?> pl-(--card-spacing) text-left font-normal" scope="row">
            <span class="flex items-center gap-inset">
              <?php component('avatar', $person + ['decorative' => true, 'class' => 'max-sm:hidden']); ?>
              <span class="grid min-w-0">
                <span class="font-medium text-strong"><?= e($person['name']); ?></span>
                <span class="text-sm text-muted max-sm:hidden"><?= e($member['email']); ?></span>
              </span>
            </span>
          </th>
          <td class="<?= e($cell_class); ?>"><?= e($member['role']); ?></td>
          <td class="<?= e($cell_class); ?>">
            <?php component('badge', ['label' => $member['status'], 'variant' => $member['variant'], 'dot' => true]); ?>
          </td>
          <td class="pr-(--card-spacing) text-right">
            <?php component('menu', [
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
            ]); ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= $pattern_card([
  'title'         => 'Team members',
  'description'   => 'Manage who has access to this workspace.',
  'header_action' => component_html('button', ['label' => 'Invite', 'icon' => 'plus']),
  'content'       => ob_get_clean(),
]); ?>
