<?php
// Navbar of the public site. Section links point to the home page, so they work from every site page.
// Search, cart and Login are placeholders: they do nothing yet.
$services_menu = [
  'id'      => 'site-services',
  'trigger' => ['label' => 'Services', 'variant' => 'ghost', 'icon' => 'chevron-down', 'icon_position' => 'end'],
  'items'   => [
    ['label' => 'First service', 'href' => url('#services')],
    ['label' => 'Second service', 'href' => url('#services')],
    ['label' => 'Third service', 'href' => url('#services')],
  ],
];

$nav_links = [
  ['label' => 'How it works', 'href' => url('#how-it-works')],
  ['label' => 'Contact', 'href' => url('#contact')],
  ['label' => 'Design system', 'href' => url('docs')],
];

$icon_actions = [
  ['label' => 'Search', 'icon' => 'search'],
  ['label' => 'Cart', 'icon' => 'shopping-cart'],
];

// From lg: brand, centered menu and actions. The equal side columns keep the menu in the center.
$container_classes = class_names(
  'navbar-container mx-auto hidden min-h-16 w-full max-w-page grid-cols-[1fr_auto_1fr] items-center gap-item',
  'px-gutter py-row-y-md lg:grid'
);

// Below lg the menu moves into a drawer. A link closes it, so a section on the same page comes into view.
$drawer_groups = [
  'Services' => $services_menu['items'],
  'Pages'    => $nav_links,
];

ob_start();
?>
<nav class="navbar-drawer-menu grid gap-group" aria-label="Main">
  <?php foreach ($drawer_groups as $group => $links): ?>
    <div class="grid gap-tight">
      <p class="navbar-drawer-title font-semibold text-strong"><?= e($group); ?></p>
      <?php foreach ($links as $link): ?>
        <?php component('link', $link + ['variant' => 'nav', 'class' => 'js-dialog-close']); ?>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</nav>
<?php $drawer_content = ob_get_clean(); ?>
<header class="navbar border-b border-border bg-surface">
  <div class="<?= e($container_classes); ?>">
    <div class="navbar-brand justify-self-start">
      <?php component('link', [
        'label'   => 'Acuan',
        'href'    => url(),
        'variant' => 'standalone',
        'class'   => 'text-lg font-semibold text-strong',
      ]); ?>
    </div>
    <nav class="navbar-menu flex justify-center gap-tight" aria-label="Main">
      <?php component('menu', $services_menu); ?>
      <?php foreach ($nav_links as $link): ?>
        <?php component('button', $link + ['variant' => 'ghost']); ?>
      <?php endforeach; ?>
    </nav>
    <div class="navbar-actions flex items-center gap-related justify-self-end">
      <?php foreach ($icon_actions as $action): ?>
        <?php component('button', $action + ['variant' => 'ghost', 'icon_only' => true]); ?>
      <?php endforeach; ?>
      <?php component('button', ['label' => 'Login']); ?>
    </div>
  </div>
  <div class="navbar-mobile flex min-h-16 items-center justify-between gap-item px-gutter py-row-y-md lg:hidden">
    <div class="navbar-brand">
      <?php component('link', [
        'label'   => 'Acuan',
        'href'    => url(),
        'variant' => 'standalone',
        'class'   => 'text-lg font-semibold text-strong',
      ]); ?>
    </div>
    <div class="navbar-actions flex items-center gap-related">
      <?php foreach ($icon_actions as $action): ?>
        <?php component('button', $action + ['variant' => 'ghost', 'icon_only' => true]); ?>
      <?php endforeach; ?>
      <?php component('button', [
        'label'      => 'Menu',
        'variant'    => 'ghost',
        'icon'       => 'menu',
        'icon_only'  => true,
        'class'      => 'js-dialog-open',
        'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'site-drawer'],
      ]); ?>
    </div>
  </div>
</header>
<?php // Outside .navbar-mobile: an open drawer must not be hidden when the screen grows past lg. ?>
<?php component('drawer', [
  'id'                => 'site-drawer',
  'title'             => 'Menu',
  'content'           => $drawer_content,
  'actions'           => [['label' => 'Login', 'class' => 'w-full']],
  'close_on_backdrop' => true,
]); ?>
