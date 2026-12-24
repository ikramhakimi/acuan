<?php
/**
 * Partial:   sidebar identity
 * Purpose:   Header or footer of the sidebar: who or what this is, with an optional menu.
 * Structure: Link or text > avatar or icon, title and description. The menu button sits beside it, or below it as icons.
 * Data:      The sidebar sets $identity: title, description, icon, avatar (avatar props), href and menu (menu props).
 */
$identity = array_merge([
  'title'       => '',
  'description' => '',
  'icon'        => '',
  'avatar'      => [],
  'href'        => '',
  'menu'        => [],
], $identity);

$identity_classes = 'sidebar-identity-main relative flex min-h-10 min-w-0 flex-1 items-center gap-related rounded-control px-1.5';

$identity_link_classes = class_names(
  $identity_classes,
  'outline-ring hover:bg-hover focus-visible:outline-2 focus-visible:-outline-offset-2 active:bg-pressed',
  'js-sidebar-item'
);
?>
<?php ob_start(); ?>
<?php if ($identity['avatar'] !== []): ?>
  <?php component('avatar', ['size' => 'sm', 'decorative' => true] + $identity['avatar']); ?>
<?php elseif ($identity['icon'] !== ''): ?>
  <span class="sidebar-identity-icon flex size-control-sm shrink-0 items-center justify-center rounded-control bg-primary text-on-primary">
    <?php component('icon', ['name' => $identity['icon'], 'size' => 'sm']); ?>
  </span>
<?php endif; ?>
<span class="<?= e(class_names('sidebar-identity-text grid min-w-0', $icon_sr_only)); ?>">
  <span class="sidebar-identity-title truncate font-medium text-strong"><?= e($identity['title']); ?></span>
  <?php if ($identity['description'] !== ''): ?>
    <span class="sidebar-identity-description truncate text-sm text-body"><?= e($identity['description']); ?></span>
  <?php endif; ?>
</span>
<?php $identity_content = ob_get_clean(); ?>
<div class="<?= e(class_names('sidebar-identity flex min-w-0 flex-1 items-center gap-tight', $is_icon ? 'lg:group-data-collapsed/sidebar:flex-col' : '')); ?>">
  <?php if ($identity['href'] !== ''): ?>
    <a class="<?= e($identity_link_classes); ?>" href="<?= e($identity['href']); ?>" data-label="<?= e($identity['title']); ?>"><?= $identity_content; ?></a>
  <?php else: ?>
    <div class="<?= e($identity_classes); ?>"><?= $identity_content; ?></div>
  <?php endif; ?>
  <?php if ($identity['menu'] !== []): ?>
    <?php component('menu', array_merge(['align' => 'end'], $identity['menu'], [
      'trigger' => ($identity['menu']['trigger'] ?? []) + [
        'label'     => 'Options for ' . $identity['title'],
        'variant'   => 'ghost',
        'size'      => 'sm',
        'icon'      => 'chevrons-up-down',
        'icon_only' => true,
      ],
    ])); ?>
  <?php endif; ?>
</div>
