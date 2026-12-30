<?php
/**
 * Component: menu
 * Purpose:   Short list of actions or options behind a button.
 * Structure: Trigger button, then a native popover > items. Position and arrow keys are in menu.js.
 * Data:      See menu.docs.php. An item with `href` is a link, one with `checked` is an option, the rest are buttons.
 */
$props = array_merge([
  'id'      => '',
  'trigger' => [],
  'items'   => [],
  'align'   => 'start',
], $props);

$menu_classes = class_names(
  'menu fixed inset-auto max-h-[calc(100dvh-1rem)] min-w-48 max-w-[calc(100vw-1rem)] gap-tight overflow-y-auto',
  'rounded-container border border-border-overlay bg-surface bg-clip-padding p-popover text-base text-strong',
  'shadow-popover open:grid',
  'opacity-0 open:opacity-100 starting:open:opacity-0',
  'transition-[opacity,overlay,display] transition-discrete duration-normal ease-exit open:ease-enter',
  'motion-reduce:transition-none js-menu'
);

$item_classes = class_names(
  'menu-item group/item flex w-full cursor-pointer items-center gap-related rounded-item px-row-x py-row-y-sm text-left',
  'outline-ring focus-visible:outline-2 pointer-coarse:py-row-y-md'
);

$trigger_id = $props['id'] . '-trigger';

component('button', array_merge(['variant' => 'secondary'], $props['trigger'], [
  'class'      => class_names($props['trigger']['class'] ?? '', 'js-menu-trigger'),
  'attributes' => [
    'id'            => $trigger_id,
    'popovertarget' => $props['id'],
    'aria-haspopup' => 'menu',
    'aria-expanded' => 'false',
  ] + ($props['trigger']['attributes'] ?? []),
]));
?>
<div
  class="<?= e($menu_classes); ?>"
  id="<?= e($props['id']); ?>"
  role="menu"
  aria-labelledby="<?= e($trigger_id); ?>"
  data-align="<?= e($props['align']); ?>"
  popover
>
  <?php foreach ($props['items'] as $item): ?>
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
      'tabindex'     => '-1',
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
</div>
