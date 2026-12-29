<?php
/**
 * Component: sidebar
 * Purpose:   Main navigation beside the content of an app. It collapses to icons or out of view.
 * Structure: Layout > panel (header, <nav> with groups of items, footer) and main (bar with toggles, content).
 *            Below lg the panel is a native popover, opened from the bar. From lg it is a column.
 *            sidebar.js collapses the column. identity.php renders the header and footer, item.php one item.
 * Data:      See sidebar.docs.php. `bar` and `content` are raw HTML.
 */
$props = array_merge([
  'id'          => '',
  'label'       => 'Main',
  'groups'      => [],
  'header'      => [],
  'footer'      => [],
  'bar'         => '',
  'content'     => '',
  'side'        => 'left',
  'variant'     => 'sidebar',
  'collapsible' => 'offcanvas',
  'collapsed'   => false,
  'remember'    => false,
  'shortcut'    => false,
  'contained'   => false,
  'class'       => '',
], $props);

$panel_id     = $props['id'] . '-panel';
$cookie_name  = 'sidebar-' . $props['id'];
$is_right     = $props['side'] === 'right';
$is_icon      = $props['collapsible'] === 'icon';
$is_floating  = $props['variant'] === 'floating';
$can_collapse = $props['collapsible'] !== 'none';

// sidebar.js saves the state in a cookie, so the first paint already has the right width.
$saved_state  = $props['remember'] ? ($_COOKIE[$cookie_name] ?? '') : '';
$is_collapsed = $can_collapse && ($saved_state !== '' ? $saved_state === 'collapsed' : $props['collapsed']);

$layout_variants = [
  'sidebar'  => 'bg-background',
  'floating' => 'bg-background',
  'inset'    => 'bg-muted',
];

// The icon width is one row: 8px list padding, 12px row padding and a 16px icon, mirrored.
$collapsed_widths = [
  'offcanvas' => 'lg:group-data-collapsed/sidebar:invisible lg:group-data-collapsed/sidebar:w-0',
  'icon'      => $is_floating ? 'lg:group-data-collapsed/sidebar:w-18' : 'lg:group-data-collapsed/sidebar:w-14',
  'none'      => '',
];

// Below lg the panel slides in like a drawer. From lg only its width changes.
$panel_classes = class_names(
  'sidebar-panel fixed inset-y-0 h-dvh w-72 max-w-[calc(100%-2rem)] overflow-clip bg-transparent text-base text-body',
  'shadow-modal backdrop:bg-overlay open:flex',
  $is_right
    ? 'right-0 left-auto translate-x-full open:translate-x-0 starting:open:translate-x-full'
    : 'right-auto left-0 -translate-x-full open:translate-x-0 starting:open:-translate-x-full',
  'transition-[translate,overlay,display] transition-discrete duration-slow ease-exit open:ease-enter',
  'backdrop:opacity-0 open:backdrop:opacity-100 starting:open:backdrop:opacity-0',
  'backdrop:transition-[opacity,overlay,display] backdrop:transition-discrete backdrop:duration-slow',
  'lg:inset-auto lg:flex lg:max-w-none lg:shrink-0 lg:translate-x-0 lg:shadow-none',
  'lg:transition-[width,visibility] lg:duration-normal lg:ease-move',
  'motion-reduce:transition-none motion-reduce:backdrop:transition-none',
  $props['contained'] ? 'lg:relative lg:h-auto' : 'lg:sticky lg:top-0 lg:h-svh',
  $is_right ? '' : 'lg:justify-end',
  $is_floating ? 'lg:w-68' : 'lg:w-64',
  variant($collapsed_widths, $props['collapsible'])
);

$surface_variants = [
  'sidebar'  => $is_right ? 'border-l bg-surface' : 'border-r bg-surface',
  'floating' => class_names(
    'bg-surface lg:m-related lg:rounded-container-lg lg:border',
    $is_right ? 'border-l' : 'border-r'
  ),
  'inset'    => $is_right ? 'border-l bg-muted lg:border-l-0' : 'border-r bg-muted lg:border-r-0',
];

// Below lg it covers the page, so its border is translucent like that of a drawer.
// Out of view, the surface keeps its width, so its content does not wrap while the panel closes.
$surface_classes = class_names(
  'sidebar-surface flex min-w-0 flex-1 flex-col border-border-overlay bg-clip-padding lg:border-border',
  variant($surface_variants, $props['variant']),
  $is_icon ? '' : 'lg:w-64 lg:flex-none'
);

$main_variants = [
  'sidebar'  => '',
  'floating' => '',
  'inset'    => class_names(
    'bg-surface lg:m-related lg:rounded-container-lg lg:border lg:border-border',
    $is_right ? 'lg:mr-0' : 'lg:ml-0',
    $is_icon ? '' : ($is_right ? 'lg:group-data-collapsed/sidebar:mr-related' : 'lg:group-data-collapsed/sidebar:ml-related')
  ),
];

$main_classes = class_names(
  'sidebar-main flex min-w-0 flex-1 flex-col',
  $props['contained'] ? 'overflow-y-auto' : '',
  variant($main_variants, $props['variant'])
);

// Classes for the icon state. Text stays available to screen readers.
$icon_hidden  = $is_icon ? 'lg:group-data-collapsed/sidebar:hidden' : '';
$icon_sr_only = $is_icon ? 'lg:group-data-collapsed/sidebar:sr-only' : '';

$nav_classes = class_names(
  'sidebar-nav grid min-h-0 flex-1 content-start gap-item overflow-x-clip overflow-y-auto overscroll-contain p-related',
  'scrollbar-thin scrollbar-thumb-transparent hover:scrollbar-thumb-border has-focus-visible:scrollbar-thumb-border',
  $is_icon ? 'lg:group-data-collapsed/sidebar:[scrollbar-width:none]' : ''
);

$group_title_classes = class_names(
  'sidebar-group-title flex min-h-8 items-center gap-related px-row-x text-sm font-medium text-body',
  $icon_hidden
);

// A closed group still shows its items as icons, because its title is hidden then.
$group_details_classes = class_names(
  'sidebar-group-details group/group',
  $is_icon ? 'lg:group-data-collapsed/sidebar:details-content:[content-visibility:visible]' : ''
);

$summary_classes = class_names(
  'cursor-pointer list-none rounded-control outline-ring hover:bg-hover hover:text-strong active:bg-pressed',
  'focus-visible:outline-2 focus-visible:-outline-offset-2 pointer-coarse:min-h-control-lg',
  '[&::-webkit-details-marker]:hidden'
);

$loading_widths = ['w-3/4', 'w-1/2', 'w-2/3', 'w-3/5'];

$toggle = [
  'label'     => 'Toggle sidebar',
  'variant'   => 'ghost',
  'size'      => 'sm',
  'icon'      => $is_right ? 'panel-right' : 'panel-left',
  'icon_only' => true,
];

$layout_attributes = [
  'id'             => $props['id'],
  'data-collapsed' => $is_collapsed,
  'data-cookie'    => $props['remember'] ? $cookie_name : '',
  'data-shortcut'  => $props['shortcut'],
];
?>
<?php ob_start(); ?>
<div class="<?= e($panel_classes); ?>" id="<?= e($panel_id); ?>" popover>
  <div class="<?= e($surface_classes); ?>">
    <?php // Without a header this row only holds the close button, for small screens. ?>
    <div class="<?= e(class_names('sidebar-header flex shrink-0 items-start gap-tight p-related', $props['header'] === [] ? 'lg:hidden' : '')); ?>">
      <?php if ($props['header'] !== []): ?>
        <?php $identity = $props['header']; ?>
        <?php include __DIR__ . '/identity.php'; ?>
      <?php endif; ?>
      <?php component('button', [
        'label'      => 'Close sidebar',
        'variant'    => 'ghost',
        'size'       => 'sm',
        'icon'       => 'x',
        'icon_only'  => true,
        'class'      => 'my-1.5 ml-auto lg:hidden',
        'attributes' => ['popovertarget' => $panel_id, 'popovertargetaction' => 'hide'],
      ]); ?>
    </div>
    <nav class="<?= e($nav_classes); ?>" aria-label="<?= e($props['label']); ?>">
      <?php foreach ($props['groups'] as $group_index => $group): ?>
        <?php
        $group = array_merge([
          'title'       => '',
          'items'       => [],
          'action'      => [],
          'collapsible' => false,
          'open'        => true,
          'loading'     => 0,
        ], $group);

        $has_title      = $group['title'] !== '';
        $is_collapsible = $has_title && $group['collapsible'];
        $group_title_id = $props['id'] . '-group-' . $group_index;
        ?>
        <?php ob_start(); ?>
        <?php if ($group['loading'] > 0): ?>
          <p class="sr-only">Loading</p>
          <div class="sidebar-loading grid gap-0.5" aria-hidden="true">
            <?php for ($row = 0; $row < $group['loading']; $row++): ?>
              <div class="flex min-h-8 animate-pulse items-center gap-related px-row-x motion-reduce:animate-none">
                <span class="size-4 shrink-0 rounded-item bg-hover"></span>
                <span class="<?= e(class_names('h-3 rounded-item bg-hover', $loading_widths[$row % 4], $icon_hidden)); ?>"></span>
              </div>
            <?php endfor; ?>
          </div>
        <?php else: ?>
          <ul class="sidebar-list grid gap-0.5"<?= attributes(['aria-labelledby' => $has_title ? $group_title_id : '']); ?>>
            <?php foreach ($group['items'] as $item): ?>
              <?php $is_sub_item = false; ?>
              <?php include __DIR__ . '/item.php'; ?>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php $group_list = ob_get_clean(); ?>
        <div class="sidebar-group relative min-w-0">
          <?php if ($is_collapsible): ?>
            <details class="<?= e($group_details_classes); ?>"<?= attributes(['open' => $group['open']]); ?>>
              <summary class="<?= e(class_names($group_title_classes, $summary_classes, $group['action'] !== [] ? 'pr-9' : '')); ?>">
                <span class="min-w-0 truncate" id="<?= e($group_title_id); ?>"><?= e($group['title']); ?></span>
                <?php component('icon', [
                  'name'  => 'chevron-right',
                  'size'  => 'sm',
                  'class' => 'ml-auto transition-transform duration-fast ease-move group-open/group:rotate-90 motion-reduce:transition-none',
                ]); ?>
              </summary>
              <?= $group_list; ?>
            </details>
          <?php else: ?>
            <?php if ($has_title): ?>
              <p class="<?= e(class_names($group_title_classes, $group['action'] !== [] ? 'pr-9' : '')); ?>">
                <span class="min-w-0 truncate" id="<?= e($group_title_id); ?>"><?= e($group['title']); ?></span>
              </p>
            <?php endif; ?>
            <?= $group_list; ?>
          <?php endif; ?>
          <?php if ($has_title && $group['action'] !== []): ?>
            <div class="<?= e(class_names('sidebar-group-action absolute top-0.5 right-1', $is_collapsible ? 'pointer-coarse:top-2' : '', $icon_hidden)); ?>">
              <?php component('button', $group['action'] + ['variant' => 'ghost', 'size' => 'sm', 'icon_only' => true]); ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </nav>
    <?php if ($props['footer'] !== []): ?>
      <div class="sidebar-footer flex shrink-0 border-t border-border p-related">
        <?php $identity = $props['footer']; ?>
        <?php include __DIR__ . '/identity.php'; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php $panel = ob_get_clean(); ?>
<?php ob_start(); ?>
<?php component('button', array_merge($toggle, [
  'class'      => class_names('lg:hidden', $is_right ? 'ml-auto' : '', 'js-sidebar-open'),
  'attributes' => ['popovertarget' => $panel_id],
])); ?>
<?php if ($can_collapse): ?>
  <?php component('button', array_merge($toggle, [
    'class'      => class_names('max-lg:hidden', $is_right ? 'ml-auto' : '', 'js-sidebar-toggle'),
    'attributes' => [
      'aria-controls'     => $panel_id,
      'aria-expanded'     => $is_collapsed ? 'false' : 'true',
      'aria-keyshortcuts' => $props['shortcut'] ? 'Control+B Meta+B' : '',
    ],
  ])); ?>
<?php endif; ?>
<?php $toggles = ob_get_clean(); ?>
<?php // A right sidebar comes after the content in the markup too, so the Tab order matches the screen. ?>
<div
  class="<?= e(class_names(
    'sidebar-layout group/sidebar flex w-full min-w-0 text-base text-body',
    $props['contained'] ? 'overflow-hidden' : 'min-h-svh',
    variant($layout_variants, $props['variant']),
    $props['class'],
    'js-sidebar'
  )); ?>"
  <?= attributes($layout_attributes); ?>
>
  <?= $is_right ? '' : $panel; ?>
  <div class="<?= e($main_classes); ?>">
    <div class="sidebar-bar flex min-h-14 shrink-0 items-center gap-related border-b border-border px-container">
      <?= $is_right ? '' : $toggles; ?>
      <?= $props['bar']; ?>
      <?= $is_right ? $toggles : ''; ?>
    </div>
    <div class="sidebar-content min-w-0 flex-1"><?= $props['content']; ?></div>
  </div>
  <?= $is_right ? $panel : ''; ?>
</div>
