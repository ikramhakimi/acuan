<?php
/**
 * Component: data-list
 * Purpose:   Shows the details of one record as labels and values.
 * Structure: <dl> > one <div> per item > <dt> (label, optional label action) and <dd> (value).
 *            Horizontal items share the columns of the list (subgrid), so every value starts at the same line.
 * Data:      See data-list.docs.php. `content` and `label_action` are raw HTML: escape dynamic values with e().
 */
$props = array_merge([
  'items'       => [],
  'orientation' => 'horizontal',
  'divided'     => false,
  'class'       => '',
], $props);

$orientations = [
  'horizontal' => 'grid-cols-[fit-content(40%)_minmax(0,1fr)] gap-x-item',
  'vertical'   => 'grid-cols-1',
];

$item_layouts = [
  'horizontal' => 'col-span-full grid-cols-subgrid items-baseline',
  'vertical'   => 'grid-cols-1 gap-tight',
];

$gaps = [
  'horizontal' => 'gap-y-related',
  'vertical'   => 'gap-y-item',
];

// With lines, the space is padding on each item, so the line sits in the middle.
$list_classes = class_names(
  'data-list grid w-full text-base',
  variant($orientations, $props['orientation']),
  $props['divided'] ? 'divide-y divide-border' : variant($gaps, $props['orientation']),
  $props['class']
);

$item_classes = class_names(
  'data-list-item grid',
  variant($item_layouts, $props['orientation']),
  $props['divided'] ? 'py-row-y-md first:pt-0 last:pb-0' : ''
);
?>
<dl class="<?= e($list_classes); ?>">
  <?php foreach ($props['items'] as $item): ?>
    <?php $item += ['label' => '', 'label_action' => '', 'value' => '', 'content' => '']; ?>
    <div class="<?= e($item_classes); ?>">
      <dt class="data-list-label flex min-w-0 items-center gap-tight text-body">
        <span class="data-list-label-text min-w-0 wrap-break-word"><?= e($item['label']); ?></span>
        <?php if ($item['label_action'] !== ''): ?>
          <?php // The negative margin keeps a small button from making the row taller. ?>
          <span class="data-list-label-action -my-1 flex shrink-0"><?= $item['label_action']; ?></span>
        <?php endif; ?>
      </dt>
      <dd class="data-list-value min-w-0 font-medium wrap-anywhere text-strong"><?= $item['content'] !== '' ? $item['content'] : e($item['value']); ?></dd>
    </div>
  <?php endforeach; ?>
</dl>
