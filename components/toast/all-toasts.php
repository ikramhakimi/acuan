<?php
/**
 * Every look of a toast on the docs page of toast, drawn in the page instead of over it.
 * Structure: Groups in two columns > name, list of toasts (item.php).
 * Data:      $toast_groups is group name => toasts, with the options in toast.docs.php.
 *            The toasts are only pictures, so each list is inert: their buttons do nothing and take no focus.
 */
?>
<div class="toast-overview grid w-full items-start gap-group lg:grid-cols-2">
  <?php foreach ($toast_groups as $group_name => $group_toasts): ?>
    <div class="toast-overview-group grid min-w-0 gap-related">
      <p class="font-medium text-strong"><?= e($group_name); ?></p>
      <ul class="grid gap-related" inert>
        <?php
        foreach ($group_toasts as $toast) {
          $is_template = false;
          include __DIR__ . '/item.php';
        }
        ?>
      </ul>
    </div>
  <?php endforeach; ?>
</div>
