<?php
/**
 * Partial:   sidebar item
 * Purpose:   One row of the navigation: a link, a button, or a title that opens a nested list.
 * Structure: <li> > row (icon, label, badge) and an optional action, or <details> > row and a list of sub-items.
 * Data:      The sidebar sets $item, $is_sub_item and the $icon_hidden and $icon_sr_only classes.
 */
$item = array_merge([
  'label'      => '',
  'href'       => '',
  'icon'       => '',
  'current'    => false,
  'badge'      => '',
  'action'     => [],
  'menu'       => [],
  'items'      => [],
  'open'       => false,
  'class'      => '',
  'attributes' => [],
], $item);

$has_sub_items  = !$is_sub_item && $item['items'] !== [];
$has_current    = $has_sub_items && in_array(true, array_column($item['items'], 'current'), true);
$has_row_action = !$has_sub_items && ($item['action'] !== [] || $item['menu'] !== []);

// The line on the left marks the current page without relying on color alone.
$current_classes = 'bg-selected font-medium text-strong before:absolute before:inset-y-1.5 before:left-0 before:w-0.5 before:rounded-full before:bg-inverse';

$row_classes = class_names(
  'sidebar-item relative flex min-h-8 w-full min-w-0 cursor-pointer items-center gap-related rounded-control px-row-x text-left',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 pointer-coarse:min-h-control-lg',
  $item['current'] ? $current_classes : 'hover:bg-hover hover:text-strong active:bg-pressed',
  $has_row_action ? class_names('pr-9', $is_icon ? 'lg:group-data-collapsed/sidebar:pr-row-x' : '') : '',
  $has_sub_items ? 'list-none [&::-webkit-details-marker]:hidden' : '',
  $has_current && $is_icon ? 'lg:group-data-collapsed/sidebar:bg-selected lg:group-data-collapsed/sidebar:text-strong' : '',
  $item['class'],
  $has_sub_items ? 'js-sidebar-item js-sidebar-parent' : 'js-sidebar-item'
);

// The icon is quieter than the label, except on the current page and when only the icon shows.
$icon_class = $item['current']
  ? ''
  : class_names('opacity-60', $is_icon ? 'lg:group-data-collapsed/sidebar:opacity-100' : '');

$row_attributes = [
  'data-label'   => $item['label'],
  'aria-current' => $item['current'] ? 'page' : '',
] + $item['attributes'];
?>
<?php ob_start(); ?>
<?php if ($item['icon'] !== ''): ?>
  <?php component('icon', ['name' => $item['icon'], 'size' => 'sm', 'class' => $icon_class]); ?>
<?php endif; ?>
<span class="<?= e(class_names('sidebar-item-label min-w-0 truncate', $icon_sr_only)); ?>"><?= e($item['label']); ?></span>
<?php if ((string) $item['badge'] !== ''): ?>
  <span class="<?= e(class_names('sidebar-item-badge ml-auto shrink-0 text-sm text-body tabular-nums', $icon_sr_only)); ?>"><?= e($item['badge']); ?></span>
<?php endif; ?>
<?php $row_content = ob_get_clean(); ?>
<li class="sidebar-list-item relative min-w-0">
  <?php if ($has_sub_items): ?>
    <details class="sidebar-sub group/sub"<?= attributes(['open' => $item['open'] || $has_current]); ?>>
      <summary class="<?= e($row_classes); ?>"<?= attributes($row_attributes); ?>>
        <?= $row_content; ?>
        <?php component('icon', [
          'name'  => 'chevron-right',
          'size'  => 'sm',
          'class' => class_names(
            'transition-transform duration-fast ease-move group-open/sub:rotate-90 motion-reduce:transition-none',
            (string) $item['badge'] === '' ? 'ml-auto' : '',
            $icon_hidden
          ),
        ]); ?>
      </summary>
      <?php // The line sits under the center of the parent icon. Sub-items reuse these variables, so read nothing after the loop. ?>
      <ul class="<?= e(class_names('sidebar-sub-list mt-0.5 ml-5 grid gap-0.5 border-l border-border pl-related', $icon_hidden)); ?>">
        <?php
        $sub_items   = $item['items'];
        $is_sub_item = true;
        ?>
        <?php foreach ($sub_items as $item): ?>
          <?php include __DIR__ . '/item.php'; ?>
        <?php endforeach; ?>
      </ul>
    </details>
  <?php else: ?>
    <?php if ($item['href'] !== ''): ?>
      <a class="<?= e($row_classes); ?>" href="<?= e($item['href']); ?>"<?= attributes($row_attributes); ?>><?= $row_content; ?></a>
    <?php else: ?>
      <button class="<?= e($row_classes); ?>" type="button"<?= attributes($row_attributes); ?>><?= $row_content; ?></button>
    <?php endif; ?>
    <?php if ($has_row_action): ?>
      <div class="<?= e(class_names('sidebar-item-action absolute top-0.5 right-1 pointer-coarse:top-2', $icon_hidden)); ?>">
        <?php if ($item['menu'] !== []): ?>
          <?php component('menu', array_merge($item['menu'], [
            'trigger' => ($item['menu']['trigger'] ?? []) + [
              'label'     => 'Options for ' . $item['label'],
              'variant'   => 'ghost',
              'size'      => 'sm',
              'icon'      => 'ellipsis',
              'icon_only' => true,
            ],
          ])); ?>
        <?php else: ?>
          <?php component('button', $item['action'] + ['variant' => 'ghost', 'size' => 'sm', 'icon_only' => true]); ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</li>
