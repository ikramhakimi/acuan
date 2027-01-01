<?php
/**
 * Component: tooltip
 * Purpose:   Short note about a button. Opens on hover and keyboard focus, or on click.
 * Structure: Trigger button, then a native popover > content, arrow. Position and hover behaviour are in tooltip.js.
 *            The popover is a <span>, so a tooltip can sit inside a paragraph.
 *            With preview, the open note stays beside the button in the page, for docs.
 * Data:      See tooltip.docs.php. `content` is raw inline HTML.
 */
$props = array_merge([
  'id'      => '',
  'content' => '',
  'trigger' => [],
  'open_on' => 'hover',
  'side'    => 'top',
  'preview' => false,
], $props);

$trigger_id = $props['id'] . '-trigger';

// An icon button is already announced by its label, so a tooltip with the same text is not announced again.
$label         = $props['trigger']['label'] ?? '';
$repeats_label = html_entity_decode(strip_tags($props['content']), ENT_QUOTES, 'UTF-8') === $label;

$trigger_modes = [
  'hover' => [
    'data-tooltip'     => $props['id'],
    'aria-describedby' => $repeats_label ? '' : $props['id'],
  ],
  'click' => [
    'popovertarget' => $props['id'],
    'aria-haspopup' => 'dialog',
    'aria-expanded' => 'false',
  ],
];

// A manual popover leaves an open menu alone. An auto popover closes on Escape and outside clicks by itself.
$tooltip_modes = [
  'hover' => ['popover' => 'manual', 'role' => 'tooltip'],
  'click' => ['popover' => 'auto', 'role' => 'dialog', 'aria-labelledby' => $trigger_id, 'tabindex' => '-1'],
];

if (!isset($tooltip_modes[$props['open_on']])) {
  throw new InvalidArgumentException('Unknown open_on: ' . $props['open_on'] . '. Use hover or click.');
}

$note_classes = class_names(
  'tooltip group/tooltip w-max max-w-64 rounded-control bg-inverse px-row-x py-row-y-sm text-left text-sm font-normal',
  'wrap-anywhere whitespace-normal text-on-inverse shadow-popover'
);

$tooltip_classes = class_names(
  'pointer-events-none fixed inset-auto overflow-visible',
  $note_classes,
  '[--color-ring:var(--text-color-on-inverse)]',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2',
  'opacity-0 open:pointer-events-auto open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-tooltip'
);

$arrow_classes = class_names(
  'tooltip-arrow absolute size-2 rotate-45 bg-inverse',
  'group-data-[placement=top]/tooltip:-bottom-1 group-data-[placement=bottom]/tooltip:-top-1',
  'group-data-[placement=left]/tooltip:-right-1 group-data-[placement=right]/tooltip:-left-1',
  'js-tooltip-arrow'
);

$tooltip_attributes = [
  'id'        => $props['id'],
  'data-side' => $props['side'],
] + $tooltip_modes[$props['open_on']];

// Side => [note, arrow]. Outside a preview, tooltip.js sets these positions.
$preview_sides = [
  'top'    => ['bottom-full left-1/2 mb-related -translate-x-1/2', 'left-1/2 -translate-x-1/2'],
  'right'  => ['top-1/2 left-full ml-related -translate-y-1/2', 'top-1/2 -translate-y-1/2'],
  'bottom' => ['top-full left-1/2 mt-related -translate-x-1/2', 'left-1/2 -translate-x-1/2'],
  'left'   => ['top-1/2 right-full mr-related -translate-y-1/2', 'top-1/2 -translate-y-1/2'],
];
?>
<?php if ($props['preview']): ?>
  <?php [$note_position, $arrow_position] = $preview_sides[$props['side']]; ?>
  <span class="tooltip-preview relative inline-flex">
    <?php component('button', array_merge(['variant' => 'secondary'], $props['trigger'], [
      'attributes' => ['aria-describedby' => $repeats_label ? '' : $props['id']] + ($props['trigger']['attributes'] ?? []),
    ])); ?>
    <span class="<?= e(class_names('absolute', $note_position, $note_classes)); ?>" id="<?= e($props['id']); ?>" role="tooltip" data-placement="<?= e($props['side']); ?>">
      <span class="tooltip-content"><?= $props['content']; ?></span>
      <span class="<?= e(class_names($arrow_classes, $arrow_position)); ?>" aria-hidden="true"></span>
    </span>
  </span>
  <?php return; ?>
<?php endif; ?>
<?php
component('button', array_merge(['variant' => 'secondary'], $props['trigger'], [
  'class'      => class_names($props['trigger']['class'] ?? '', 'js-tooltip-trigger'),
  'attributes' => ['id' => $trigger_id] + $trigger_modes[$props['open_on']] + ($props['trigger']['attributes'] ?? []),
]));
?>
<span class="<?= e($tooltip_classes); ?>"<?= attributes($tooltip_attributes); ?>>
  <span class="tooltip-content"><?= $props['content']; ?></span>
  <span class="<?= e($arrow_classes); ?>" aria-hidden="true"></span>
</span>
