<?php
/**
 * Component: toast
 * Purpose:   Short messages that confirm an action, above everything else on the page, without moving focus.
 * Structure: Toaster > one list per position > toasts (item.php), and a template that toast.js copies for new ones.
 *            After it, two hidden live regions that announce each toast.
 *            With preview, only the toasts show, in the page, for docs.
 *            Put it once at the end of <body>. Opening, timers, focus and use over a dialog are in toast.js.
 * Data:      See toast.docs.php. `toasts` are messages from the server, oldest first.
 */
$props = array_merge([
  'toasts'   => [],
  'position' => 'bottom-right',
  'tone'     => 'dark',
  'limit'    => 3,
  'preview'  => false,
], $props);
?>
<?php if ($props['preview']): ?>
  <ol class="toaster-preview grid w-full gap-related" aria-label="Notifications">
    <?php foreach ($props['toasts'] as $toast): ?>
      <?php
      $toast      += ['tone' => $props['tone'], 'preview' => true];
      $is_template = false;
      include __DIR__ . '/item.php';
      ?>
    <?php endforeach; ?>
  </ol>
  <?php return; ?>
<?php endif; ?>
<?php

// On phones every list is full width. From sm, each one has its own column.
$positions = [
  'bottom-right'  => 'sm:col-start-3 sm:justify-self-end',
  'bottom-center' => 'sm:col-start-2 sm:justify-self-center',
  'bottom-left'   => 'sm:col-start-1 sm:justify-self-start',
  'top-right'     => 'sm:col-start-3 sm:justify-self-end',
  'top-center'    => 'sm:col-start-2 sm:justify-self-center',
  'top-left'      => 'sm:col-start-1 sm:justify-self-start',
];

$default_position = isset($positions[$props['position']]) ? $props['position'] : 'bottom-right';
if ($default_position !== $props['position']) {
  trigger_error('Unknown toast position "' . $props['position'] . '".', E_USER_WARNING);
}

$toasts_by_position = array_fill_keys(array_keys($positions), []);
foreach ($props['toasts'] as $toast) {
  $position = $toast['position'] ?? $default_position;
  $toasts_by_position[isset($positions[$position]) ? $position : $default_position][] = $toast;
}

// The toaster covers the screen but lets clicks through. It scrolls when long messages do not fit.
// Without JavaScript nothing can close a toast, so the toaster sticks to the bottom and ends up below the content.
$toaster_classes = class_names(
  'toaster pointer-events-none fixed inset-0 z-toast m-0 flex size-auto max-w-none flex-col gap-related',
  'overflow-y-auto overscroll-contain border-0 bg-transparent not-has-[li]:hidden print:hidden',
  'pt-[max(var(--spacing-container),env(safe-area-inset-top))]',
  'pr-[max(var(--spacing-container),env(safe-area-inset-right))]',
  'pb-[max(var(--spacing-container),env(safe-area-inset-bottom))]',
  'pl-[max(var(--spacing-container),env(safe-area-inset-left))]',
  'noscript:sticky noscript:inset-auto noscript:bottom-0 noscript:col-span-full',
  'js-toaster'
);

$edges = [
  'top'    => 'toaster-top grid gap-related sm:grid-cols-3',
  'bottom' => 'toaster-bottom mt-auto grid items-end gap-related sm:grid-cols-3',
];

$toaster_attributes = [
  'data-position' => $default_position,
  'data-tone'     => $props['tone'],
  'data-limit'    => max(1, (int) $props['limit']),
];
?>
<section class="<?= e($toaster_classes); ?>" aria-label="Notifications (F8)"<?= attributes($toaster_attributes); ?>>
  <?php foreach ($edges as $edge => $edge_classes): ?>
    <div class="<?= e($edge_classes); ?>">
      <?php foreach ($positions as $position => $position_classes): ?>
        <?php
        if (strpos($position, $edge) !== 0) {
          continue;
        }

        // The newest toast is closest to the edge of the screen.
        $toasts       = $toasts_by_position[$position];
        $toasts       = $edge === 'top' ? array_reverse($toasts) : $toasts;
        $list_classes = class_names(
          'toaster-list group/toasts grid w-full min-w-0 gap-related empty:hidden sm:row-start-1 sm:w-96',
          $position_classes,
          'js-toaster-list'
        );
        ?>
        <ol class="<?= e($list_classes); ?>" data-position="<?= e($position); ?>" data-edge="<?= e($edge); ?>"><?php
          foreach ($toasts as $toast) {
            $toast      += ['tone' => $props['tone']];
            $is_template = false;
            include __DIR__ . '/item.php';
          }
        ?></ol>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  <template class="js-toast-template"><?php
    $toast       = ['tone' => $props['tone']];
    $is_template = true;
    include __DIR__ . '/item.php';
  ?></template>
</section>
<div class="toast-announcer sr-only js-toast-announcer">
  <div class="js-toast-status" role="status" aria-atomic="false"></div>
  <div class="js-toast-alert" role="alert" aria-atomic="false"></div>
</div>
