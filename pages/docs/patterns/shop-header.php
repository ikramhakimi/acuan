<?php
$shop_link  = '#shop-header-pattern';
$categories = [
  ['label' => 'Lamps', 'href' => $shop_link],
  ['label' => 'Stools', 'href' => $shop_link],
  ['label' => 'Tableware', 'href' => $shop_link],
  ['label' => 'Storage', 'href' => $shop_link],
];
$about      = [
  ['label' => 'Our studio', 'href' => $shop_link],
  ['label' => 'Materials', 'href' => $shop_link],
  ['label' => 'Repairs', 'href' => $shop_link],
];
$menu       = [
  ['label' => 'New', 'href' => $shop_link, 'current' => true],
  ['label' => 'Shop', 'items' => $categories],
  ['label' => 'Showrooms', 'href' => $shop_link],
  ['label' => 'About', 'items' => $about],
];
// The drawer has one level, so it lists the links of the dropdowns too.
$drawer_links = array_merge([$menu[0]], $categories, [$menu[2]], $about);
?>
<?php ob_start(); ?>
<nav aria-label="Shop menu">
  <ul class="grid gap-tight" role="list">
    <?php foreach ($drawer_links as $link): ?>
      <li><?php component('link', $link + ['variant' => 'nav-subtle']); ?></li>
    <?php endforeach; ?>
  </ul>
</nav>
<?php $drawer_content = ob_get_clean(); ?>
<?php // The top of a shop, cut off after its first section. ?>
<div class="overflow-hidden rounded-container border border-border bg-surface">
  <?php component('announcement', [
    'label'       => 'News from the shop',
    'message'     => 'Free delivery on every order until Sunday.',
    'link'        => ['label' => 'See the details', 'href' => $shop_link],
    'dismissible' => true,
  ]); ?>
  <div class="border-b border-border">
    <div class="mx-auto flex max-w-page items-center gap-group px-gutter py-inset">
      <p class="flex items-center gap-related font-semibold text-strong">
        <?php component('icon', ['name' => 'shapes']); ?> Northside Studio
      </p>
      <?php component('nav-menu', [
        'id'    => 'pattern-shop-nav',
        'label' => 'Shop',
        'items' => $menu,
        'class' => 'max-md:hidden',
      ]); ?>
      <div class="ml-auto flex items-center gap-tight">
        <?php component('button', ['label' => 'Search', 'icon' => 'search', 'icon_only' => true, 'variant' => 'ghost', 'class' => 'max-sm:hidden']); ?>
        <?php component('button', ['label' => 'Cart, 3 items', 'icon' => 'shopping-bag', 'icon_only' => true, 'variant' => 'ghost']); ?>
        <?php // A nav menu does not collapse, so small screens get a drawer with the same links. ?>
        <?php component('drawer', [
          'id'                => 'pattern-shop-menu',
          'title'             => 'Northside Studio',
          'content'           => $drawer_content,
          'close_on_backdrop' => true,
          'trigger'           => ['label' => 'Menu', 'icon' => 'menu', 'icon_only' => true, 'variant' => 'ghost', 'class' => 'md:hidden'],
        ]); ?>
      </div>
    </div>
  </div>
  <div class="mx-auto grid max-w-page gap-group px-gutter py-group md:grid-cols-2 md:items-center">
    <div class="grid justify-items-start gap-item">
      <h2 class="text-public-title text-balance text-strong">Light for slow evenings</h2>
      <p class="max-w-narrow text-lg leading-content">A new lamp in two sizes, spun from one sheet of steel. It dims with a touch and stays cool.</p>
      <?php component('button', ['label' => 'Shop the Lamp', 'href' => $shop_link, 'size' => 'lg']); ?>
    </div>
    <?php component('image', [
      'src'   => asset('samples/homeware/dome-table-lamp-pair.webp'),
      'alt'   => 'The large and small Dome Table Lamp side by side',
      'ratio' => 'photo',
    ]); ?>
  </div>
</div>
