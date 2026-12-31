<?php
/**
 * Component: popover
 * Purpose:   Small panel beside a button, for a few fields or details that belong to it. The page stays usable.
 * Structure: Trigger button, then a native popover > heading (title, description), content.
 *            Position and focus are in popover.js. The browser handles the toggle, Escape and outside clicks.
 * Data:      See popover.docs.php. `content` is raw HTML.
 */
$props = array_merge([
  'id'          => '',
  'title'       => '',
  'description' => '',
  'content'     => '',
  'trigger'     => [],
  'side'        => 'bottom',
  'align'       => 'start',
  'size'        => 'md',
  'class'       => '',
], $props);

$trigger_id      = $props['id'] . '-trigger';
$has_title       = $props['title'] !== '';
$has_description = $props['description'] !== '';

$sizes = [
  'md' => 'w-72',
  'lg' => 'w-96',
];

$popover_classes = class_names(
  'popover fixed inset-auto max-h-[calc(100dvh-1rem)] max-w-[calc(100vw-1rem)] gap-item overflow-y-auto',
  variant($sizes, $props['size']),
  'rounded-container border border-border-overlay bg-surface bg-clip-padding p-container text-left text-base text-body',
  'shadow-popover open:grid',
  'font-normal wrap-anywhere whitespace-normal outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2',
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none',
  $props['class'],
  'js-popover'
);

$popover_attributes = [
  'id'               => $props['id'],
  'popover'          => 'auto',
  'role'             => 'dialog',
  'tabindex'         => '-1',
  'aria-labelledby'  => $has_title ? $props['id'] . '-title' : $trigger_id,
  'aria-describedby' => $has_description ? $props['id'] . '-description' : '',
  'data-side'        => $props['side'],
  'data-align'       => $props['align'],
];

component('button', array_merge(['variant' => 'secondary'], $props['trigger'], [
  'attributes' => [
    'id'            => $trigger_id,
    'popovertarget' => $props['id'],
    'aria-haspopup' => 'dialog',
    'aria-expanded' => 'false',
  ] + ($props['trigger']['attributes'] ?? []),
]));
?>
<div class="<?= e($popover_classes); ?>"<?= attributes($popover_attributes); ?>>
  <?php if ($has_title || $has_description): ?>
    <div class="popover-heading grid gap-tight">
      <?php if ($has_title): ?>
        <p class="popover-title text-group-title text-strong" id="<?= e($props['id']); ?>-title"><?= e($props['title']); ?></p>
      <?php endif; ?>
      <?php if ($has_description): ?>
        <p class="popover-description" id="<?= e($props['id']); ?>-description"><?= e($props['description']); ?></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($props['content'] !== ''): ?>
    <div class="popover-content min-w-0"><?= $props['content']; ?></div>
  <?php endif; ?>
</div>
