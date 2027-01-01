<?php
/**
 * Component: drawer
 * Purpose:   Panel that slides in from an edge of the screen, for details or a task that belongs to the page behind it.
 * Structure: Optional trigger button, then native <dialog> > header (title, close button), scroller > content,
 *            footer, actions.
 *            Only the scroller scrolls. dialog.js opens and closes it, and shows the dividers.
 *            With preview, the same panel shows in the page without a <dialog>, for docs. Its parent must be a flex row.
 * Data:      See drawer.docs.php. `content` and `footer` are raw HTML.
 */
$props = array_merge([
  'id'                => '',
  'title'             => '',
  'description'       => '',
  'content'           => '',
  'footer'            => '',
  'actions'           => [],
  'trigger'           => [],
  'side'              => 'right',
  'size'              => 'sm',
  'padding'           => 'md',
  'inset'             => false,
  'close_button'      => true,
  'close_on_backdrop' => false,
  'preview'           => false,
  'class'             => '',
], $props);

$has_description = $props['description'] !== '';
$has_content     = $props['content'] !== '';
$has_footer      = $props['footer'] !== '';
$has_actions     = $props['actions'] !== [] || $has_footer;
$is_vertical     = in_array($props['side'], ['top', 'bottom'], true);

// Each side sets the edge, the border facing the page, and the direction it slides.
$sides = [
  'right'  => 'mr-0 ml-auto border-l translate-x-full open:translate-x-0 starting:open:translate-x-full',
  'left'   => 'mr-auto ml-0 border-r -translate-x-full open:translate-x-0 starting:open:-translate-x-full',
  'top'    => 'mt-0 mb-auto border-b -translate-y-full open:translate-y-0 starting:open:-translate-y-full',
  'bottom' => 'mt-auto mb-0 border-t translate-y-full open:translate-y-0 starting:open:translate-y-full',
];

// Inset drawers float with a gap on every side. The slide covers the gap too, so they leave the screen completely.
$inset_sides = [
  'right'  => 'my-(--drawer-gap) mr-(--drawer-gap) ml-auto translate-x-[calc(100%+var(--drawer-gap))]'
    . ' open:translate-x-0 starting:open:translate-x-[calc(100%+var(--drawer-gap))]',
  'left'   => 'my-(--drawer-gap) mr-auto ml-(--drawer-gap) translate-x-[calc(-100%-var(--drawer-gap))]'
    . ' open:translate-x-0 starting:open:translate-x-[calc(-100%-var(--drawer-gap))]',
  'top'    => 'mx-(--drawer-gap) mt-(--drawer-gap) mb-auto translate-y-[calc(-100%-var(--drawer-gap))]'
    . ' open:translate-y-0 starting:open:translate-y-[calc(-100%-var(--drawer-gap))]',
  'bottom' => 'mx-(--drawer-gap) mt-auto mb-(--drawer-gap) translate-y-[calc(100%+var(--drawer-gap))]'
    . ' open:translate-y-0 starting:open:translate-y-[calc(100%+var(--drawer-gap))]',
];

// The same widths as dialog. Top and bottom drawers are always as wide as the screen.
$sizes = [
  'sm' => 'max-w-narrow',
  'md' => 'max-w-medium',
  'lg' => 'max-w-reading',
];

// The same steps as card. The padding also sets the gaps between the header, the content and the actions.
$paddings = [
  'md' => '[--drawer-spacing:var(--spacing-container-md)]',
  'sm' => '[--drawer-spacing:var(--spacing-container)]',
  'lg' => '[--drawer-spacing:var(--spacing-container-lg)]',
];

// Part of the page always stays in view, so people can see where they came from.
$frame_classes = $is_vertical
  ? 'h-fit max-h-[calc(100dvh-4rem)] w-full max-w-none'
  : class_names('h-dvh max-h-none w-[calc(100%-2rem)]', variant($sizes, $props['size']));

if ($props['inset']) {
  $frame_classes = class_names(
    'rounded-container-lg [--drawer-gap:var(--spacing-related)] sm:[--drawer-gap:var(--spacing-item)]',
    'w-[calc(100%-2*var(--drawer-gap))]',
    $is_vertical
      ? 'h-fit max-h-[calc(100dvh-4rem)] max-w-none'
      : 'h-[calc(100dvh-2*var(--drawer-gap))] max-h-none ' . variant($sizes, $props['size'])
  );
}

$panel_classes = 'overflow-hidden border-border-overlay bg-surface bg-clip-padding text-base text-body shadow-modal';

$drawer_classes = class_names(
  'drawer group/drawer flex-col open:flex',
  $frame_classes,
  variant($props['inset'] ? $inset_sides : $sides, $props['side']),
  $panel_classes,
  'backdrop:bg-overlay',
  'transition-[translate,overlay,display] transition-discrete duration-slow ease-exit open:ease-enter',
  'backdrop:opacity-0 open:backdrop:opacity-100 starting:open:backdrop:opacity-0',
  'backdrop:transition-[opacity,overlay,display] backdrop:transition-discrete backdrop:duration-slow',
  'motion-reduce:transition-none motion-reduce:backdrop:transition-none',
  variant($paddings, $props['padding']),
  $props['class'],
  'js-dialog'
);

// A preview sits on the same edge of its parent, and does not move.
$preview_sides = [
  'right'  => 'ml-auto',
  'left'   => 'mr-auto',
  'top'    => 'self-start',
  'bottom' => 'self-end',
];
$preview_borders = [
  'right'  => 'border-l',
  'left'   => 'border-r',
  'top'    => 'border-b',
  'bottom' => 'border-t',
];

$preview_width = $props['inset'] ? 'w-[calc(100%-2*var(--drawer-gap))]' : 'w-[calc(100%-2rem)]';

$preview_classes = class_names(
  'drawer drawer-preview relative flex flex-col',
  $is_vertical && !$props['inset'] ? 'w-full' : $preview_width,
  $is_vertical ? '' : variant($sizes, $props['size']),
  variant($preview_sides, $props['side']),
  $props['inset']
    ? 'my-(--drawer-gap) rounded-container-lg [--drawer-gap:var(--spacing-related)] sm:[--drawer-gap:var(--spacing-item)]'
    : variant($preview_borders, $props['side']),
  $props['inset'] && $props['side'] !== 'left' ? 'mr-(--drawer-gap)' : '',
  $props['inset'] && $props['side'] !== 'right' ? 'ml-(--drawer-gap)' : '',
  $panel_classes,
  variant($paddings, $props['padding']),
  $props['class']
);

// The scroller has pt-related and pb-related, so the part beside it adds the rest of the gap.
$gap_above = 'pt-[calc(var(--drawer-spacing)-var(--spacing-related))]';
$gap_below = 'pb-[calc(var(--drawer-spacing)-var(--spacing-related))]';

// The side facing the scroller always has a border. It gets its color when the content overflows.
$header_classes = class_names(
  'drawer-header flex shrink-0 items-start justify-between gap-item border-b border-transparent px-(--drawer-spacing)',
  'pt-(--drawer-spacing) group-data-scrollable/drawer:border-border',
  $has_content || $has_actions ? $gap_below : 'pb-(--drawer-spacing)'
);

// The padding above and below also keeps focus outlines from being cut off.
$scroller_classes = class_names(
  'drawer-scroller min-h-0 flex-1 overflow-y-auto overscroll-contain px-(--drawer-spacing) pt-related',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2',
  $has_actions ? 'pb-related' : 'pb-(--drawer-spacing)',
  'js-dialog-scroller'
);

$actions_classes = class_names(
  'drawer-actions mt-auto flex shrink-0 flex-wrap gap-related border-t border-transparent px-(--drawer-spacing)',
  'pb-(--drawer-spacing) group-data-scrollable/drawer:border-border',
  $has_content ? $gap_above : 'pt-related'
);

$preview_attributes = [
  'id'               => $props['id'],
  'aria-labelledby'  => $props['id'] . '-title',
  'aria-describedby' => $has_description ? $props['id'] . '-description' : '',
];

$drawer_attributes = [
  'id'                     => $props['id'],
  'aria-labelledby'        => $props['id'] . '-title',
  'aria-describedby'       => $has_description ? $props['id'] . '-description' : '',
  'data-close-on-backdrop' => $props['close_on_backdrop'],
];
?>
<?php ob_start(); ?>
<div class="<?= e($header_classes); ?>">
  <div class="drawer-heading grid min-w-0 gap-tight wrap-anywhere">
    <h2 class="drawer-title text-card-title text-strong" id="<?= e($props['id']); ?>-title"><?= e($props['title']); ?></h2>
    <?php if ($has_description): ?>
      <p class="drawer-description leading-content text-body" id="<?= e($props['id']); ?>-description">
        <?= e($props['description']); ?>
      </p>
    <?php endif; ?>
  </div>
  <?php if ($props['close_button']): ?>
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
  <?php endif; ?>
</div>
<?php if ($has_content): ?>
  <div class="<?= e($scroller_classes); ?>">
    <div class="drawer-content"><?= $props['content']; ?></div>
  </div>
<?php endif; ?>
<?php if ($has_actions): ?>
  <div class="<?= e($actions_classes); ?>">
    <?php if ($has_footer): ?>
      <div class="drawer-footer w-full"><?= $props['footer']; ?></div>
    <?php endif; ?>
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
<dialog class="<?= e($drawer_classes); ?>"<?= attributes($drawer_attributes); ?>><?= $panel; ?></dialog>
