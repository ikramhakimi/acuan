<?php
// Navbar of the public site. Section links point to the home page, so they work from every site page.
// Search is a placeholder: it does nothing yet.
// Data: $page_current, and optional $navbar_links, set by a page to replace the links: label, href and current.
$navbar_links = $navbar_links ?? [
  ['label' => 'Home', 'href' => url(), 'current' => $page_current === 'home'],
  ['label' => 'Products', 'href' => url('shop'), 'current' => $page_current === 'shop'],
  ['label' => 'Treatments', 'href' => url('treatments'), 'current' => $page_current === 'treatments'],
  ['label' => 'Doctors', 'href' => url('doctors'), 'current' => $page_current === 'doctors'],
  ['label' => 'Contact', 'href' => url('contact'), 'current' => $page_current === 'contact'],
  ['label' => 'Flows', 'href' => url('flows'), 'current' => $page_current === 'flows'],
];

$search_action = [
  'label'     => 'Search',
  'variant'   => 'ghost',
  'size'      => 'compact',
  'icon'      => 'search',
  'icon_only' => true,
];

// Guests get a button to log in. Clients get their avatar, which opens the account menu.
$is_guest     = site_account() === null;
$login_action = ['label' => 'Login', 'href' => url('login')];

// Opens the cart drawer. On the cart page, and without JavaScript, it is a link to the cart.
$cart_count = cart_count();

ob_start();
?>
<span class="navbar-cart relative inline-flex js-cart-button">
  <?php component('button', [
    'label'      => cart_label($cart_count),
    'variant'    => 'ghost',
    'size'       => 'compact',
    'href'       => preview_order_url('cart'),
    'icon'       => 'shopping-bag',
    'icon_only'  => true,
    'class'      => 'js-dialog-open js-cart-open',
    'attributes' => ['data-dialog' => 'cart-drawer'],
  ]); ?>
  <span
    class="navbar-cart-count pointer-events-none absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-xs font-medium text-on-primary tabular-nums js-cart-count"
    aria-hidden="true"
    <?= attributes(['hidden' => $cart_count === 0]); ?>
  ><?= $cart_count; ?></span>
</span>
<?php
$cart_button = ob_get_clean();

// The logo: RR in a box, then the name.
$brand_classes = class_names(
  'navbar-brand-link inline-flex items-center gap-related rounded-control text-lg font-semibold whitespace-nowrap text-strong',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2'
);

ob_start();
?>
<a class="<?= e($brand_classes); ?>" href="<?= e(url()); ?>">
  <span class="navbar-brand-mark flex size-8 items-center justify-center rounded-control bg-inverse text-base text-on-inverse">RR</span>
  HairClinic
</a>
<?php
$brand_link = ob_get_clean();

// From lg: brand, centered menu and actions. The equal side columns keep the menu in the center.
$container_classes = class_names(
  'navbar-container hidden grid-cols-4 items-center gap-item',
  'py-row-y-lg lg:grid'
);

// Below lg the menu moves into a drawer. A link closes it, so a section on the same page comes into view.
ob_start();
?>
<nav class="navbar-drawer-menu grid gap-group" aria-label="Main">
  <div class="grid gap-tight">
    <p class="navbar-drawer-title font-semibold text-strong">Pages</p>
    <?php foreach ($navbar_links as $link): ?>
      <?php component('link', $link + ['variant' => 'nav', 'class' => 'js-dialog-close']); ?>
    <?php endforeach; ?>
  </div>
</nav>
<?php $drawer_content = ob_get_clean(); ?>
<header class="navbar w-full bg-background">
  <div class="navbar-bar mx-auto w-full max-w-page px-gutter">
    <div class="<?= e($container_classes); ?>">
      <div class="navbar-brand justify-self-start">
        <?= $brand_link; ?>
      </div>
      <nav class="navbar-pill col-span-2 flex justify-center" aria-label="Main">
        <ul class="navbar-pill-list flex items-center gap-tight rounded-full border border-border bg-surface p-popover">
          <?php foreach ($navbar_links as $link): ?>
            <?php
            $is_current   = $link['current'] ?? false;
            $link_classes = class_names(
              'navbar-pill-link block rounded-full px-control-x-md py-1.5 font-medium whitespace-nowrap text-strong outline-ring',
              'focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:py-row-y-md',
              $is_current ? 'bg-muted' : 'hover:bg-muted/60'
            );
            ?>
            <li>
              <a
                class="<?= e($link_classes); ?>"
                href="<?= e($link['href']); ?>"
                <?= attributes(['aria-current' => $is_current ? 'page' : '']); ?>
              ><?= e($link['label']); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="navbar-actions flex items-center gap-item justify-self-end">
        <div class="navbar-icons flex items-center gap-related">
          <?php component('button', $search_action); ?>
          <span class="navbar-divider h-5 w-px bg-field" aria-hidden="true"></span>
          <?= $cart_button; ?>
        </div>
        <?php if ($is_guest): ?>
          <?php component('button', $login_action + ['variant' => 'dark', 'size' => 'compact']); ?>
        <?php else: ?>
          <?php $account_menu_id = 'account-menu'; ?>
          <?php include __DIR__ . '/account-menu.php'; ?>
        <?php endif; ?>
      </div>
    </div>
    <div class="navbar-mobile flex items-center justify-between gap-item py-row-y-sm lg:hidden">
      <div class="navbar-brand">
        <?= $brand_link; ?>
      </div>
      <div class="navbar-actions flex items-center <?= $is_guest ? 'gap-related' : 'gap-tight'; ?>">
        <?php component('button', $search_action); ?>
        <?= $cart_button; ?>
        <?php if (!$is_guest): ?>
          <?php $account_menu_id = 'account-menu-mobile'; ?>
          <?php include __DIR__ . '/account-menu.php'; ?>
        <?php endif; ?>
        <?php component('button', [
          'label'      => 'Menu',
          'variant'    => 'ghost',
          'size'       => 'compact',
          'icon'       => 'menu',
          'icon_only'  => true,
          'class'      => 'js-dialog-open',
          'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'site-drawer'],
        ]); ?>
      </div>
    </div>
  </div>
</header>
<?php // Outside .navbar-mobile: an open drawer must not be hidden when the screen grows past lg. ?>
<?php component('drawer', [
  'id'                => 'site-drawer',
  'title'             => 'Menu',
  'content'           => $drawer_content,
  'actions'           => $is_guest ? [$login_action + ['variant' => 'dark', 'class' => 'w-full']] : [],
  'close_on_backdrop' => true,
]); ?>
