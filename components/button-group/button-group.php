<?php
/**
 * Component: button-group
 * Purpose:   Joins related buttons into one control, also with a menu, a field or a short text.
 * Structure: role="group" > items. Only the outer corners stay round, and neighbors share one line.
 *            A group that holds other groups does not join them. It puts space between them instead.
 * Data:      See button-group.docs.php. An item is button props, unless it sets `component` or `text`.
 */
$props = array_merge([
  'label'       => '',
  'items'       => [],
  'orientation' => 'horizontal',
  'variant'     => 'secondary',
  'size'        => 'md',
  'class'       => '',
  'attributes'  => [],
], $props);

$orientation = $props['orientation'];
$types       = array_map(fn ($item) => $item['component'] ?? (isset($item['text']) ? 'text' : 'button'), $props['items']);
$is_nested   = in_array('button-group', $types, true);
$has_field   = array_intersect(['input', 'input-group', 'select'], $types) !== [];

$layouts = [
  'horizontal' => 'items-start',
  'vertical'   => 'flex-col items-stretch',
];

// Secondary buttons have a translucent border, so neighbors overlap by 1px and only the first one draws the shared line. Filled ones have none, so a 1px gap is the line.
// A disabled button keeps its full border.
$overlaps = [
  'horizontal' => '-ml-px not-disabled:border-l-transparent',
  'vertical'   => '-mt-px not-disabled:border-t-transparent',
];

$seams = [
  'secondary' => '',
  'primary'   => 'gap-px',
  'dark'      => 'gap-px',
  'danger'    => 'gap-px',
];

// Corners that touch a neighbor are square. A field is a wrapper, so its control needs its own selectors.
$square_starts = [
  'horizontal' => class_names(
    'rounded-l-none [&_.input-control]:rounded-l-none [&_.select-control]:rounded-l-none',
    '[&_.input-group-box]:rounded-l-none'
  ),
  'vertical'   => class_names(
    'rounded-t-none [&_.input-control]:rounded-t-none [&_.select-control]:rounded-t-none',
    '[&_.input-group-box]:rounded-t-none'
  ),
];

$square_ends = [
  'horizontal' => class_names(
    'rounded-r-none [&_.input-control]:rounded-r-none [&_.select-control]:rounded-r-none',
    '[&_.input-group-box]:rounded-r-none'
  ),
  'vertical'   => class_names(
    'rounded-b-none [&_.input-control]:rounded-b-none [&_.select-control]:rounded-b-none',
    '[&_.input-group-box]:rounded-b-none'
  ),
];

// On touch screens joined buttons grow to 44px, because extended hit areas would cover the neighbors.
// z-1 and -z-1 stay inside the group (isolate): focus shows on top, and a disabled border goes below its neighbor.
$button_classes = class_names(
  'focus-visible:z-1 disabled:-z-1',
  'pointer-coarse:min-h-control-lg pointer-coarse:min-w-control-lg pointer-coarse:after:hidden'
);

// The label of a field is for screen readers only. Its control lines up with the buttons.
$field_classes = 'relative focus-within:z-1 [&>.field-label]:sr-only';

$text_sizes = [
  'sm'      => 'min-h-control-sm text-sm',
  'compact' => 'min-h-control-compact text-base',
  'md'      => 'min-h-control-md text-base',
  'lg'      => 'min-h-control-lg text-base',
];

$text_classes = class_names(
  'button-group-text flex shrink-0 items-center rounded-control border border-border-overlay',
  'bg-muted bg-clip-padding px-field-x whitespace-nowrap text-body shadow-raised pointer-coarse:min-h-control-lg',
  variant($text_sizes, $props['size'])
);

$group_classes = class_names(
  'button-group isolate flex max-w-full',
  $has_field ? 'w-full' : 'w-fit',
  variant($layouts, $orientation),
  $is_nested ? 'flex-wrap gap-related' : variant($seams, $props['variant']),
  $props['class']
);

$inherited  = ['variant' => $props['variant'], 'size' => $props['size']];
$has_border = $props['variant'] === 'secondary';
$last_index = count($props['items']) - 1;
?>
<div
  class="<?= e($group_classes); ?>"
  role="group"
  <?= attributes(['aria-label' => $props['label']] + $props['attributes']); ?>
>
  <?php foreach (array_values($props['items']) as $index => $item): ?>
    <?php
    $type  = $item['component'] ?? (isset($item['text']) ? 'text' : 'button');
    $edges = $is_nested ? '' : class_names(
      $index > 0 ? variant($square_starts, $orientation) : '',
      $index < $last_index ? variant($square_ends, $orientation) : '',
      $index > 0 && $has_border ? variant($overlaps, $orientation) : ''
    );
    $button_item_classes = $is_nested ? '' : class_names($button_classes, $edges);
    ?>
    <?php if ($type === 'text'): ?>
      <span class="<?= e(class_names($text_classes, $edges)); ?>"><?= e($item['text']); ?></span>
    <?php elseif ($type === 'button-group'): ?>
      <?php component('button-group', $item + $inherited); ?>
    <?php elseif ($type === 'menu' || $type === 'popover'): ?>
      <?php
      $trigger          = ($item['trigger'] ?? []) + $inherited;
      $trigger['class'] = class_names($button_item_classes, $trigger['class'] ?? '');
      component($type, ['trigger' => $trigger] + $item);
      ?>
    <?php elseif (in_array($type, ['input', 'input-group', 'select'], true)): ?>
      <?php
      $width         = $type === 'select' ? 'max-w-fit' : 'min-w-0 flex-1';
      $item['class'] = class_names($field_classes, $width, $edges, $item['class'] ?? '');
      component($type, $item);
      ?>
    <?php elseif ($type === 'button'): ?>
      <?php
      $item['class'] = class_names($button_item_classes, $item['class'] ?? '');
      component('button', $item + $inherited);
      ?>
    <?php else: ?>
      <?php throw new InvalidArgumentException('Button group cannot hold: ' . $type); ?>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
