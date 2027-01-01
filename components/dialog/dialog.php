<?php
/**
 * Component: dialog
 * Purpose:   Modal for a short task or a decision that needs an answer first.
 * Structure: Optional trigger button, then native <dialog> > header (title, close button), scroller > content, actions.
 *            Only the scroller scrolls. Open, close and divider behaviour is in dialog.js.
 *            With preview, the same panel shows in the page without a <dialog>, for docs.
 * Data:      See dialog.docs.php. `content` is raw HTML.
 */
$props = array_merge([
  'id'                => '',
  'title'             => '',
  'description'       => '',
  'content'           => '',
  'actions'           => [],
  'trigger'           => [],
  'size'              => 'md',
  'padding'           => 'md',
  'close_on_backdrop' => false,
  'preview'           => false,
  'class'             => '',
], $props);

$has_description = $props['description'] !== '';
$has_content     = $props['content'] !== '';
$has_actions     = $props['actions'] !== [];

$sizes = [
  'md'   => 'max-w-medium',
  'sm'   => 'max-w-narrow',
  'lg'   => 'max-w-reading',
  'xl'   => 'max-w-content',
  'full' => 'max-w-none',
];

// The same steps as card. The padding also sets the gaps between the header, the content and the actions.
$paddings = [
  'md' => '[--dialog-spacing:var(--spacing-container-md)]',
  'sm' => '[--dialog-spacing:var(--spacing-container)]',
  'lg' => '[--dialog-spacing:var(--spacing-container-lg)]',
];

$frame_classes = $props['size'] === 'full'
  ? 'm-0 h-dvh max-h-none w-full'
  : 'm-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] rounded-container-lg border border-border-overlay';

// bg-clip-padding keeps the fill from under the translucent border, so the edge blends with what is behind it.
$panel_classes = 'overflow-hidden bg-surface bg-clip-padding text-base text-body shadow-modal';

$dialog_classes = class_names(
  'dialog group/dialog flex-col open:flex',
  $frame_classes,
  variant($sizes, $props['size']),
  $panel_classes,
  variant($paddings, $props['padding']),
  'backdrop:bg-overlay',
  require __DIR__ . '/motion-classes.php',
  $props['class'],
  'js-dialog'
);

$preview_classes = class_names(
  'dialog dialog-preview flex w-full flex-col rounded-container-lg border border-border-overlay',
  variant($sizes, $props['size']),
  $panel_classes,
  variant($paddings, $props['padding']),
  $props['class']
);

// The scroller has pt-related and pb-related, so the part beside it adds the rest of the gap.
$gap_above = 'pt-[calc(var(--dialog-spacing)-var(--spacing-related))]';
$gap_below = 'pb-[calc(var(--dialog-spacing)-var(--spacing-related))]';

// The side facing the scroller always has a border. It gets its color when the content overflows.
$header_classes = class_names(
  'dialog-header flex shrink-0 items-start justify-between gap-item border-b border-transparent px-(--dialog-spacing)',
  'pt-(--dialog-spacing) group-data-scrollable/dialog:border-border',
  $has_content || $has_actions ? $gap_below : 'pb-(--dialog-spacing)'
);

// The padding above and below also keeps focus outlines from being cut off.
$scroller_classes = class_names(
  'dialog-scroller min-h-0 flex-1 overflow-y-auto overscroll-contain px-(--dialog-spacing) pt-related',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2',
  $has_actions ? 'pb-related' : 'pb-(--dialog-spacing)',
  'js-dialog-scroller'
);

$actions_classes = class_names(
  'dialog-actions flex shrink-0 flex-wrap gap-related border-t border-transparent px-(--dialog-spacing) pb-(--dialog-spacing)',
  'group-data-scrollable/dialog:border-border',
  $has_content ? $gap_above : 'pt-related'
);

$preview_attributes = [
  'id'               => $props['id'],
  'aria-labelledby'  => $props['id'] . '-title',
  'aria-describedby' => $has_description ? $props['id'] . '-description' : '',
];

$dialog_attributes = [
  'id'                     => $props['id'],
  'aria-labelledby'        => $props['id'] . '-title',
  'aria-describedby'       => $has_description ? $props['id'] . '-description' : '',
  'data-close-on-backdrop' => $props['close_on_backdrop'],
];
?>
<?php ob_start(); ?>
<div class="<?= e($header_classes); ?>">
  <div class="dialog-heading grid min-w-0 gap-tight wrap-anywhere">
    <h2 class="dialog-title text-card-title text-strong" id="<?= e($props['id']); ?>-title"><?= e($props['title']); ?></h2>
    <?php if ($has_description): ?>
      <p class="dialog-description leading-content text-body" id="<?= e($props['id']); ?>-description">
        <?= e($props['description']); ?>
      </p>
    <?php endif; ?>
  </div>
  <?php component('button', [
    'label'      => 'Close',
    'variant'    => 'secondary',
    'size'       => 'sm',
    'icon'       => 'x',
    'icon_only'  => true,
    'class'      => '-mt-1 js-dialog-close',
    // A preview cannot close, so its close button is only for show.
    'attributes' => ['inert' => $props['preview']],
  ]); ?>
</div>
<?php if ($has_content): ?>
  <div class="<?= e($scroller_classes); ?>">
    <div class="dialog-content"><?= $props['content']; ?></div>
  </div>
<?php endif; ?>
<?php if ($has_actions): ?>
  <div class="<?= e($actions_classes); ?>">
    <?php foreach ($props['actions'] as $action): ?>
      <?php component('button', $action); ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php $panel = ob_get_clean(); ?>
<?php if ($props['preview']): ?>
  <div class="<?= e($preview_classes); ?>" role="group"<?= attributes($preview_attributes); ?>><?= $panel; ?></div>
  <?php return; ?>
<?php endif; ?>
<?php if ($props['trigger'] !== []): ?>
  <?php component('button', array_merge($props['trigger'], [
    'class'      => class_names($props['trigger']['class'] ?? '', 'js-dialog-open'),
    'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => $props['id']] + ($props['trigger']['attributes'] ?? []),
  ])); ?>
<?php endif; ?>
<dialog class="<?= e($dialog_classes); ?>"<?= attributes($dialog_attributes); ?>><?= $panel; ?></dialog>
