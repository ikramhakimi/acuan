<?php
/**
 * Component: dialog
 * Purpose:   Modal for a short task or a decision that needs an answer first.
 * Structure: Optional trigger button, then native <dialog> > title and close button, content, actions.
 *            Open and close behaviour is in dialog.js.
 * Data:      See dialog.docs.php. `content` is raw HTML.
 */
$props = array_merge([
  'id'          => '',
  'title'       => '',
  'description' => '',
  'content'     => '',
  'actions'     => [],
  'trigger'     => [],
  'class'       => '',
], $props);

$has_description = $props['description'] !== '';

$classes = class_names(
  'dialog m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-medium overflow-y-auto rounded-container-lg border',
  'border-border bg-surface p-container-lg text-base text-body shadow-modal backdrop:bg-overlay',
  'translate-y-4 opacity-0 open:translate-y-0 open:opacity-100 starting:open:translate-y-4 starting:open:opacity-0',
  'transition-[opacity,translate,overlay,display] transition-discrete duration-slow ease-exit open:ease-enter',
  'backdrop:opacity-0 open:backdrop:opacity-100 starting:open:backdrop:opacity-0',
  'backdrop:transition-[opacity,overlay,display] backdrop:transition-discrete backdrop:duration-slow',
  'motion-reduce:transition-none motion-reduce:backdrop:transition-none',
  $props['class'],
  'js-dialog'
);

$dialog_attributes = [
  'id'               => $props['id'],
  'aria-labelledby'  => $props['id'] . '-title',
  'aria-describedby' => $has_description ? $props['id'] . '-description' : '',
];
?>
<?php if ($props['trigger'] !== []): ?>
  <?php component('button', array_merge($props['trigger'], [
    'class'      => class_names($props['trigger']['class'] ?? '', 'js-dialog-open'),
    'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => $props['id']] + ($props['trigger']['attributes'] ?? []),
  ])); ?>
<?php endif; ?>
<dialog class="<?= e($classes); ?>"<?= attributes($dialog_attributes); ?>>
  <div class="dialog-body grid gap-group">
    <div class="dialog-header flex items-start justify-between gap-item">
      <div class="dialog-heading grid gap-tight">
        <h2 class="dialog-title text-lg font-semibold text-strong" id="<?= e($props['id']); ?>-title"><?= e($props['title']); ?></h2>
        <?php if ($has_description): ?>
          <p class="dialog-description text-body" id="<?= e($props['id']); ?>-description">
            <?= e($props['description']); ?>
          </p>
        <?php endif; ?>
      </div>
      <?php component('button', [
        'label'     => 'Close',
        'variant'   => 'ghost',
        'size'      => 'sm',
        'icon'      => 'x',
        'icon_only' => true,
        'class'     => '-mt-tight -mr-tight js-dialog-close',
      ]); ?>
    </div>
    <?php if ($props['content'] !== ''): ?>
      <div class="dialog-content"><?= $props['content']; ?></div>
    <?php endif; ?>
    <?php if ($props['actions'] !== []): ?>
      <div class="dialog-actions flex flex-wrap gap-related">
        <?php foreach ($props['actions'] as $action): ?>
          <?php component('button', $action); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</dialog>
