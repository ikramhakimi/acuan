<?php
/**
 * Component: menu
 * Purpose:   Short list of actions or options behind a button.
 * Structure: Trigger button, then a native popover > items. Position and arrow keys are in menu.js.
 *            With a header, the popover holds the header and a second element with the menu role, because a menu may only
 *            contain items and separators.
 *            With preview, the open list stays in the page below the button, for docs.
 * Data:      See menu.docs.php. An item with `href` is a link, one with `checked` is an option, one with `separator`
 *            is a line, the rest are buttons. A trigger with `avatar` shows the picture of a person.
 */
$props = array_merge([
  'id'      => '',
  'trigger' => [],
  'header'  => [],
  'items'   => [],
  'align'   => 'start',
  'preview' => false,
], $props);

$panel_classes = class_names(
  'min-w-48 gap-tight rounded-container border border-border-overlay bg-surface bg-clip-padding p-popover text-base',
  'text-strong shadow-popover'
);

$menu_classes = class_names(
  'menu fixed inset-auto max-h-[calc(100dvh-1rem)] max-w-[calc(100vw-1rem)] overflow-y-auto open:grid',
  $panel_classes,
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-menu'
);

$item_classes = class_names(
  'menu-item group/item flex w-full cursor-pointer items-center gap-related rounded-item px-row-x py-row-y-sm text-left',
  'outline-ring focus-visible:outline-2 pointer-coarse:py-row-y-md'
);

$trigger_id = $props['id'] . '-trigger';
$has_header = $props['header'] !== [];
$header     = $props['header'] + ['title' => '', 'description' => '', 'avatar' => []];

$avatar_trigger_classes = class_names(
  'menu-trigger relative inline-flex shrink-0 cursor-pointer rounded-full outline-ring focus-visible:outline-2',
  'focus-visible:outline-offset-2 aria-expanded:outline-2 aria-expanded:outline-offset-2',
  'pointer-coarse:after:absolute pointer-coarse:after:-inset-1'
);

// The avatar is the whole button, so the label of the button names it.
$render_trigger = function (array $trigger) use ($avatar_trigger_classes): void {
  if (empty($trigger['avatar'])) {
    component('button', array_merge(['variant' => 'secondary'], $trigger));
    return;
  }

  echo '<button class="' . e(class_names($avatar_trigger_classes, $trigger['class'] ?? '')) . '" type="button"'
    . attributes(['aria-label' => $trigger['label'] ?? ''] + ($trigger['attributes'] ?? [])) . '>'
    . component_html('avatar', ['decorative' => true] + $trigger['avatar']) . '</button>';
};

$preview_aligns = [
  'start' => 'justify-items-start',
  'end'   => 'justify-items-end',
];
$preview_classes = class_names('menu-preview grid gap-tight', variant($preview_aligns, $props['align']));
?>
<?php ob_start(); ?>
<?php if ($has_header): ?>
  <div class="menu-header -mx-popover flex items-center gap-inset border-b border-border px-item pt-row-y-sm pb-row-y-md" id="<?= e($props['id']); ?>-header">
    <?php if ($header['avatar'] !== []): ?>
      <?php component('avatar', ['decorative' => true] + $header['avatar']); ?>
    <?php endif; ?>
    <div class="menu-header-text min-w-0">
      <p class="menu-header-title truncate font-medium text-strong"><?= e($header['title']); ?></p>
      <?php if ($header['description'] !== ''): ?>
        <p class="menu-header-description truncate text-sm text-muted"><?= e($header['description']); ?></p>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
<?php $header_html = ob_get_clean(); ?>
<?php ob_start(); ?>
<?php foreach ($props['items'] as $index => $item): ?>
  <?php if (!empty($item['separator'])): ?>
    <div class="menu-separator -mx-popover border-t border-border" role="separator"></div>
    <?php continue; ?>
  <?php endif; ?>
  <?php
  $is_option    = isset($item['checked']);
  $is_danger    = ($item['variant'] ?? '') === 'danger';
  $icon_class   = $is_danger ? '' : 'opacity-60';
  $classes      = class_names(
    $item_classes,
    $is_danger ? 'text-danger hover:bg-danger-subtle active:bg-danger-subtle' : 'hover:bg-hover active:bg-pressed',
    $is_option ? 'aria-checked:bg-selected aria-checked:font-medium' : '',
    $item['class'] ?? '',
    'js-menu-item'
  );
  $attributes   = [
    'role'         => $is_option ? 'menuitemradio' : 'menuitem',
    // No button opens a preview, so Tab has to reach its first item.
    'tabindex'     => $props['preview'] && $index === 0 ? '0' : '-1',
    'aria-checked' => $is_option ? ($item['checked'] ? 'true' : 'false') : '',
  ] + ($item['attributes'] ?? []);
  ?>
  <?php if (!empty($item['href'])): ?>
    <a class="<?= e($classes); ?>" href="<?= e($item['href']); ?>"<?= attributes($attributes); ?>>
      <?php if (!empty($item['icon'])): ?>
        <?php component('icon', ['name' => $item['icon'], 'size' => 'sm', 'class' => $icon_class]); ?>
      <?php endif; ?>
      <?= e($item['label']); ?>
    </a>
  <?php else: ?>
    <button class="<?= e($classes); ?>" type="button"<?= attributes($attributes); ?>>
      <?php if ($is_option): ?>
        <?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => 'invisible group-aria-checked/item:visible']); ?>
      <?php elseif (!empty($item['icon'])): ?>
        <?php component('icon', ['name' => $item['icon'], 'size' => 'sm', 'class' => $icon_class]); ?>
      <?php endif; ?>
      <?= e($item['label']); ?>
    </button>
  <?php endif; ?>
<?php endforeach; ?>
<?php $items = ob_get_clean(); ?>
<?php if ($props['preview']): ?>
  <div class="<?= e($preview_classes); ?>">
    <?php $render_trigger($props['trigger']); ?>
    <?php if ($has_header): ?>
      <div class="<?= e(class_names('menu grid max-w-full', $panel_classes, 'js-menu')); ?>" id="<?= e($props['id']); ?>">
        <?= $header_html; ?>
        <div class="menu-list grid gap-tight" role="menu" aria-label="<?= e($props['trigger']['label'] ?? ''); ?>" aria-describedby="<?= e($props['id']); ?>-header"><?= $items; ?></div>
      </div>
    <?php else: ?>
      <div class="<?= e(class_names('menu grid', $panel_classes, 'js-menu')); ?>" id="<?= e($props['id']); ?>" role="menu" aria-label="<?= e($props['trigger']['label'] ?? ''); ?>"><?= $items; ?></div>
    <?php endif; ?>
  </div>
  <?php return; ?>
<?php endif; ?>
<?php
$render_trigger(array_merge($props['trigger'], [
  'class'      => class_names($props['trigger']['class'] ?? '', 'js-menu-trigger'),
  'attributes' => [
    'id'            => $trigger_id,
    'popovertarget' => $props['id'],
    'aria-haspopup' => 'menu',
    'aria-expanded' => 'false',
  ] + ($props['trigger']['attributes'] ?? []),
]));
?>
<?php if ($has_header): ?>
  <div
    class="<?= e($menu_classes); ?>"
    id="<?= e($props['id']); ?>"
    data-align="<?= e($props['align']); ?>"
    popover
  >
    <?= $header_html; ?>
    <div class="menu-list grid gap-tight" role="menu" aria-labelledby="<?= e($trigger_id); ?>" aria-describedby="<?= e($props['id']); ?>-header"><?= $items; ?></div>
  </div>
  <?php return; ?>
<?php endif; ?>
<div
  class="<?= e($menu_classes); ?>"
  id="<?= e($props['id']); ?>"
  role="menu"
  aria-labelledby="<?= e($trigger_id); ?>"
  data-align="<?= e($props['align']); ?>"
  popover
><?= $items; ?></div>
