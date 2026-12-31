<?php
/**
 * Avatar of the client, with a menu of their account pages and Log Out.
 * The menu component only opens from a button with text and cannot send a form, so this has its own markup with the same
 * look. Position, arrow keys and focus still come from components/menu/menu.js, through the .js-menu hooks.
 * Data: $account_menu_id, unique on the page.
 */
require_once APP_ROOT . '/pages/site/partials/account-page.php';

$menu_classes = class_names(
  'account-menu fixed inset-auto max-h-[calc(100dvh-1rem)] min-w-48 max-w-[calc(100vw-1rem)] gap-tight overflow-y-auto',
  'rounded-container border border-border-overlay bg-surface bg-clip-padding p-popover text-base text-strong',
  'shadow-popover open:grid',
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-menu'
);
$item_classes = class_names(
  'account-menu-item flex w-full cursor-pointer items-center gap-related rounded-item px-row-x py-row-y-sm text-left',
  'outline-ring hover:bg-hover focus-visible:outline-2 active:bg-pressed pointer-coarse:py-row-y-md js-menu-item'
);
?>
<button
  class="account-menu-trigger relative shrink-0 cursor-pointer rounded-full outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:after:absolute pointer-coarse:after:-inset-0.5 js-menu-trigger"
  id="<?= e($account_menu_id); ?>-trigger"
  type="button"
  popovertarget="<?= e($account_menu_id); ?>"
  aria-haspopup="menu"
  aria-expanded="false"
  aria-label="Your account"
>
  <?php component('avatar', [
    'name'       => site_account()['name'],
    'src'        => site_account()['photo'] ?? '',
    'decorative' => true,
    'class'      => 'size-10!',
  ]); ?>
</button>
<div
  class="<?= e($menu_classes); ?>"
  id="<?= e($account_menu_id); ?>"
  role="menu"
  aria-labelledby="<?= e($account_menu_id); ?>-trigger"
  data-align="end"
  popover
>
  <?php foreach (ACCOUNT_PAGES as $path => $page): ?>
    <a class="<?= e($item_classes); ?>" href="<?= e(preview_account_url(url($path))); ?>" role="menuitem" tabindex="-1">
      <?php component('icon', ['name' => $page['icon'], 'size' => 'sm', 'class' => 'opacity-60']); ?>
      <?= e($page['label']); ?>
    </a>
  <?php endforeach; ?>
  <form class="border-t border-border pt-tight" method="post" action="<?= e(url('logout')); ?>" role="none">
    <button class="<?= e($item_classes); ?>" type="submit" role="menuitem" tabindex="-1">
      <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm', 'class' => 'opacity-60']); ?>
      Log Out
    </button>
  </form>
</div>
