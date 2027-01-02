<?php
/**
 * Block:     navbar
 * Purpose:   The top of every page: where people are, where they can go, and the one thing to do next.
 * Structure: dropdown: Header > brand, links with a dropdown of services, account, main action.
 *            mega:     Header > brand, links with wide panels, finder, account.
 *            shop:     Header > brand, finder, account, wishlist and cart, then a row of categories with wide panels.
 *                      Followed by a drawer for the wishlist and one for the cart.
 *            floating: Header > rounded bar over the first picture. It turns solid and narrower on scroll.
 *            simple:   Header > brand, links, main action.
 *            preview:  Header > brand, links with dropdowns that show a picture of each link, main action.
 *            contact:  Header > strip with the opening hours, address and email, then brand, links, phone and main action.
 *                      The strip scrolls away and the rest stays.
 *            overlay:  Header > brand, main action, Menu. Menu opens a panel with large links, a picture and contact
 *                      details, on every screen.
 *            Other views > a drawer with the same links for small screens. Each submenu opens in place.
 * Data:      $view, $shop, $hours, $menus, $account_links, $products and $pages. One menu feeds the bar and the drawer.
 *            $is_signed_in is the state at the start. In a real project, render only the state that applies.
 *            $over is what the floating bar lies on: dark for white text, or light.
 * Layout:    Put it before <main>, not inside it, as a direct child of <body>. Otherwise it stops sticking too early.
 * Behavior:  navbar.js, beside this file, runs the sign-in, the two lists and the floating bar, and closes the
 *            drawer after a link. Load it in scripts/app.js. The pictures need only Nav menu. Sign In is simulated: nothing is sent or saved. Link it to your own page instead.
 */

// dropdown, mega, shop, floating, simple, preview, contact or overlay.
$view         = $view ?? 'dropdown';
$is_signed_in = false;
$over         = 'dark';

// Sample content. Replace it with your own details and links.
$shop          = [
  'name'      => 'Northside Home',
  'home'      => '#navbar',
  'phone'     => '+1 555 014 2020',
  'email'     => 'hello@example.com',
  'address'   => '14 Garden Row, Northside',
  'time_zone' => 'Asia/Kuala_Lumpur',
];
$register_link = url('docs/blocks/marketing/register/preview');
$checkout_link = url('docs/blocks/ecommerce/checkout/preview');
$person        = sample_person('thandi') + ['email' => 'thandi@example.com'];
$sample_image  = fn (string $name): string => asset('samples/homeware/' . $name . '.webp');
// Labels only, because every link goes to the same place in this sample.
$to_links      = fn (array $labels): array => array_map(fn ($label) => ['label' => $label, 'href' => '#navbar'], $labels);

// Opening and closing hour per day, from Monday, which is 1. A day that is missing is closed.
$hours = [1 => [10, 19], 2 => [10, 19], 3 => [10, 19], 4 => [10, 19], 5 => [10, 19], 6 => [10, 17]];

$services = [
  ['label' => 'Home Setup', 'href' => '#navbar', 'icon' => 'house', 'description' => 'We carry, build and place it'],
  ['label' => 'Interior Advice', 'href' => '#navbar', 'icon' => 'palette', 'description' => 'An hour with a stylist, free'],
  ['label' => 'Repairs', 'href' => '#navbar', 'icon' => 'refresh-cw', 'description' => 'Five years on every lamp'],
  ['label' => 'Trade Accounts', 'href' => '#navbar', 'icon' => 'store', 'description' => 'For hotels, offices and studios', 'badge' => ['label' => 'New']],
];
$help     = [
  ['label' => 'Delivery', 'href' => '#navbar', 'icon' => 'truck', 'description' => 'Dates, costs and large items'],
  ['label' => 'Returns', 'href' => '#navbar', 'icon' => 'undo-2', 'description' => '30 days, and we pay the parcel'],
  ['label' => 'Care Guides', 'href' => '#navbar', 'icon' => 'file-text', 'description' => 'Keep wood and clay beautiful'],
  ['label' => 'Contact Us', 'href' => '#navbar', 'icon' => 'message-square', 'description' => 'Replies within one day'],
];
$footer   = [
  ['label' => 'All Products', 'href' => '#navbar', 'icon' => 'shapes'],
  ['label' => 'Gift Cards', 'href' => '#navbar', 'icon' => 'credit-card'],
  ['label' => 'Find a Showroom', 'href' => '#navbar', 'icon' => 'map-pin'],
];

// An item has href, items or columns, as in Nav menu.
$menus = [
  'dropdown' => [
    ['label' => 'Services', 'items' => $services],
    ['label' => 'Projects', 'href' => '#navbar'],
    ['label' => 'Pricing', 'href' => '#navbar'],
    ['label' => 'Journal', 'href' => '#navbar'],
  ],
  'mega'     => [
    [
      'label'    => 'Products',
      'columns'  => [
        ['title' => 'Lighting', 'items' => $to_links(['Table lamps', 'Floor lamps', 'Wall lights', 'Bulbs'])],
        ['title' => 'Furniture', 'items' => $to_links(['Side tables', 'Stools', 'Shelves', 'Benches'])],
        ['title' => 'Tableware', 'items' => $to_links(['Mugs', 'Bowls', 'Vases', 'Canisters'])],
      ],
      'featured' => [
        'title'       => 'Light for slow evenings',
        'description' => 'The Dome Table Lamp, now in two sizes.',
        'href'        => '#navbar',
        'image'       => $sample_image('evening-lamp'),
      ],
      'footer'   => $footer,
    ],
    [
      'label'   => 'Support',
      'columns' => [['title' => 'Services', 'items' => $services], ['title' => 'Help', 'items' => $help]],
    ],
    ['label' => 'Showrooms', 'href' => '#navbar'],
    ['label' => 'Journal', 'href' => '#navbar'],
  ],
  'shop'     => [
    ['label' => 'New', 'href' => '#navbar'],
    [
      'label'    => 'Lighting',
      'columns'  => [
        ['title' => 'By type', 'items' => $to_links(['Table lamps', 'Floor lamps', 'Wall lights', 'Ceiling lights'])],
        ['title' => 'By room', 'items' => $to_links(['Bedroom', 'Living room', 'Home office', 'Dining room'])],
      ],
      'featured' => ['title' => 'The evening edit', 'description' => 'Warm light, from $89.', 'href' => '#navbar', 'image' => $sample_image('evening-lamp')],
    ],
    [
      'label'    => 'Furniture',
      'columns'  => [
        ['title' => 'Seats and tables', 'items' => $to_links(['Sofas', 'Stools', 'Side tables', 'Desks'])],
        ['title' => 'Storage', 'items' => $to_links(['Shelves', 'Cabinets', 'Benches', 'Wall rails'])],
      ],
      'featured' => ['title' => 'A desk for small rooms', 'description' => 'See the home office set.', 'href' => '#navbar', 'image' => $sample_image('design-studio')],
    ],
    [
      'label'    => 'Tableware',
      'columns'  => [
        ['title' => 'For the table', 'items' => $to_links(['Mugs', 'Bowls', 'Plates', 'Serving'])],
        ['title' => 'For the shelf', 'items' => $to_links(['Vases', 'Canisters', 'Trays', 'Candles'])],
      ],
      'featured' => ['title' => 'Stoneware, six shapes', 'description' => 'Made in small batches.', 'href' => '#navbar', 'image' => $sample_image('wall-shelves')],
    ],
    ['label' => 'Gifts', 'href' => '#navbar'],
    ['label' => 'Sale', 'href' => '#navbar'],
  ],
  'floating' => [
    ['label' => 'Collection', 'href' => '#navbar'],
    ['label' => 'Services', 'items' => $services],
    ['label' => 'Showrooms', 'href' => '#navbar'],
    ['label' => 'Journal', 'href' => '#navbar'],
  ],
  'simple'   => $to_links(['Collection', 'Projects', 'Pricing', 'Journal']),
  'preview'  => [
    [
      'label' => 'Rooms',
      'items' => [
        ['label' => 'Living Room', 'href' => '#navbar', 'description' => 'Soft seats and low light', 'image' => $sample_image('furnished-room')],
        ['label' => 'Home Office', 'href' => '#navbar', 'description' => 'A desk for small spaces', 'image' => $sample_image('design-studio')],
        ['label' => 'Kitchen', 'href' => '#navbar', 'description' => 'Shelves within easy reach', 'image' => $sample_image('wall-shelves')],
        ['label' => 'After Dark', 'href' => '#navbar', 'description' => 'One lamp, and the day is over', 'image' => $sample_image('evening-room')],
      ],
    ],
    [
      'label' => 'Collections',
      'items' => [
        ['label' => 'Dome Lamps', 'href' => '#navbar', 'description' => 'Two sizes in four colors', 'image' => $sample_image('dome-table-lamp-pair-sage')],
        ['label' => 'Stoneware', 'href' => '#navbar', 'description' => 'Made for every day', 'image' => $sample_image('desk-flat-lay')],
        ['label' => 'Oak Stools', 'href' => '#navbar', 'description' => 'A seat, a table or a step', 'image' => $sample_image('round-stool')],
      ],
    ],
    ['label' => 'Showrooms', 'href' => '#navbar'],
    ['label' => 'Journal', 'href' => '#navbar'],
  ],
  'contact'  => [
    ['label' => 'Services', 'items' => $services],
    ['label' => 'Prices', 'href' => '#navbar'],
    ['label' => 'Our Team', 'href' => '#navbar'],
    ['label' => 'Questions', 'href' => '#navbar'],
  ],
  // The pictures stand upright here.
  'overlay'  => [
    ['label' => 'Collection', 'href' => '#navbar', 'image' => $sample_image('room-living')],
    ['label' => 'Projects', 'href' => '#navbar', 'image' => $sample_image('room-dining')],
    ['label' => 'Services', 'href' => '#navbar', 'image' => $sample_image('room-entry')],
    ['label' => 'Showrooms', 'href' => '#navbar', 'image' => $sample_image('room-bedroom')],
    ['label' => 'Journal', 'href' => '#navbar', 'image' => $sample_image('room-reading')],
  ],
];

$account_links = [
  ['label' => 'Orders', 'icon' => 'package', 'href' => '#navbar'],
  ['label' => 'Addresses', 'icon' => 'map-pin', 'href' => '#navbar'],
  ['label' => 'Settings', 'icon' => 'settings', 'href' => '#navbar'],
];

// The finder of the mega and shop views. list is where a product starts in the shop view: cart, wishlist or neither.
$products = [
  'lamp'     => ['name' => 'Dome Table Lamp', 'detail' => 'Lighting, sage', 'price' => 129, 'image' => 'dome-table-lamp-sage', 'keywords' => 'light bedside desk', 'list' => 'cart'],
  'mug'      => ['name' => 'Straight-Sided Mug', 'detail' => 'Tableware, stoneware', 'price' => 22, 'image' => 'straight-sided-mug', 'keywords' => 'cup coffee tea', 'list' => 'cart'],
  'stool'    => ['name' => 'Round Stool', 'detail' => 'Furniture, solid oak', 'price' => 89, 'image' => 'round-stool', 'keywords' => 'chair seat wood', 'list' => 'wishlist'],
  'vase'     => ['name' => 'Rounded Vase', 'detail' => 'Tableware, stoneware', 'price' => 48, 'image' => 'rounded-vase', 'keywords' => 'flowers ceramic', 'list' => 'wishlist'],
  'bowl'     => ['name' => 'Deep Bowl', 'detail' => 'Tableware, stoneware', 'price' => 28, 'image' => 'deep-bowl', 'keywords' => 'soup plate dish', 'list' => ''],
  'canister' => ['name' => 'Storage Canister', 'detail' => 'Kitchen, with lid', 'price' => 34, 'image' => 'storage-canister', 'keywords' => 'jar box', 'list' => ''],
];
$pages    = [
  ['label' => 'Delivery and returns', 'icon' => 'truck', 'href' => '#navbar', 'keywords' => 'shipping refund exchange'],
  ['label' => 'Find a showroom', 'icon' => 'map-pin', 'href' => '#navbar', 'keywords' => 'store location address'],
  ['label' => 'Book a repair', 'icon' => 'refresh-cw', 'href' => '#navbar', 'keywords' => 'broken warranty fix'],
];

$menu        = $menus[$view];
$money       = fn (int $amount): string => '$' . number_format($amount);
$item_count  = fn (int $count): string => $count . ($count === 1 ? ' item' : ' items');
$cart        = array_filter($products, fn ($product) => $product['list'] === 'cart');
$wishlist    = array_filter($products, fn ($product) => $product['list'] === 'wishlist');
$is_floating = $view === 'floating';
$is_overlay  = $view === 'overlay';
$has_account = in_array($view, ['dropdown', 'mega', 'shop', 'floating'], true);
$phone_href  = 'tel:' . preg_replace('/[^+\d]/', '', $shop['phone']);

// Says if someone is there now, or when they are back, in the time zone of the shop.
$get_opening = function (array $hours, string $time_zone): string {
  $now = new DateTimeImmutable('now', new DateTimeZone($time_zone));

  foreach (range(0, 7) as $offset) {
    $date = $now->modify('+' . $offset . ' days');
    [$open, $close] = $hours[(int) $date->format('N')] ?? [0, 0];
    $hour = $offset === 0 ? (int) $now->format('G') : -1;

    if ($close === 0 || $hour >= $close) {
      continue;
    }
    if ($hour >= $open) {
      return 'Open today until ' . $close . ':00';
    }

    $days = [0 => 'today', 1 => 'tomorrow'];
    return 'Closed now, opens ' . ($days[$offset] ?? $date->format('l')) . ' at ' . $open . ':00';
  }

  return 'Closed';
};

$finder = [
  'id'          => 'navbar-finder',
  'label'       => 'Search the shop',
  'placeholder' => 'Search lamps, stools, help…',
  'shortcut'    => true,
  'recent'      => true,
  'popular'     => ['Lamp', 'Stoneware'],
  'groups'      => [
    [
      'title'       => 'Products',
      'search_only' => true,
      'items'       => array_map(fn ($product) => [
        'label'    => $product['name'],
        'detail'   => $product['detail'],
        'meta'     => $money($product['price']),
        'image'    => $sample_image($product['image']),
        'keywords' => $product['keywords'],
        'href'     => '#navbar',
      ], array_values($products)),
    ],
    ['title' => 'Help', 'items' => $pages],
  ],
];

// The links of one submenu, for the drawer: a group per column, and the featured card and footer as plain links.
$submenu_groups = function (array $item): array {
  $groups = $item['columns'] ?? [['items' => $item['items']]];
  $extra  = array_merge(
    isset($item['featured']) ? [['label' => $item['featured']['title'], 'href' => $item['featured']['href']]] : [],
    $item['footer'] ?? []
  );

  return $extra === [] ? $groups : array_merge($groups, [['title' => 'More', 'items' => $extra]]);
};

$brand_classes = class_names(
  'navbar-brand flex shrink-0 items-center gap-related rounded-item font-semibold text-strong outline-ring',
  'focus-visible:outline-2 focus-visible:outline-offset-4 pointer-coarse:min-h-control-lg'
);
$row_classes   = 'navbar-row mx-auto flex max-w-wide items-center gap-item px-gutter';

// A solid bar is the normal look. data-top is there only while the page is at its top, and names what is behind.
// The bar then sets its own text and hover colors. Popovers inside it go back to the normal ones.
$floating_classes = class_names(
  'navbar-bar mx-auto flex h-15 max-w-content items-center gap-item rounded-full border border-border-overlay bg-surface',
  'bg-clip-padding pr-related pl-container-md shadow-popover',
  'transition-[max-width,background-color,border-color,box-shadow] duration-slow ease-move motion-reduce:transition-none',
  'group-data-top/navbar:max-w-page group-data-top/navbar:border-transparent group-data-top/navbar:bg-transparent',
  'group-data-top/navbar:shadow-none',
  'group-data-[top=dark]/navbar:[--text-color-strong:var(--color-white)]',
  'group-data-[top=dark]/navbar:[--color-hover:rgb(255_255_255/0.16)]',
  'group-data-[top=dark]/navbar:[--color-pressed:rgb(255_255_255/0.24)]',
  'group-data-[top=dark]/navbar:[--color-ring:var(--color-white)]',
  '[&_[popover]]:[--text-color-strong:var(--navbar-strong)]! [&_[popover]]:[--color-hover:var(--navbar-hover)]!',
  '[&_[popover]]:[--color-pressed:var(--navbar-pressed)]! [&_[popover]]:[--color-ring:var(--navbar-ring)]!'
);
// The contact strip is 36px high. The header sticks that much above the edge, so only the bar stays.
$sticky_top       = $view === 'contact' ? '-top-9' : 'top-0';
$header_classes   = $is_floating
  ? class_names(
    'navbar group/navbar fixed inset-x-0 top-0 z-sticky px-item pt-item noscript:absolute',
    '[--navbar-strong:var(--text-color-strong)] [--navbar-hover:var(--color-hover)]',
    '[--navbar-pressed:var(--color-pressed)] [--navbar-ring:var(--color-ring)]'
  )
  : class_names('navbar sticky z-sticky border-b border-border bg-surface', $sticky_top);

$strip_link_classes = class_names(
  'navbar-strip-link relative flex items-center gap-related rounded-item underline-offset-4 outline-current hover:underline',
  'focus-visible:outline-2 pointer-coarse:after:absolute pointer-coarse:after:-inset-y-3 pointer-coarse:after:inset-x-0'
);

$drawer_link_classes = class_names(
  'navbar-drawer-link flex min-h-control-lg items-center gap-inset rounded-item py-row-y-sm text-strong outline-ring',
  'hover:underline underline-offset-4 focus-visible:outline-2'
);
$summary_classes     = class_names(
  'navbar-drawer-summary flex min-h-control-lg cursor-pointer list-none items-center justify-between gap-item rounded-item',
  'py-row-y-md text-lg font-medium text-strong outline-ring focus-visible:outline-2 [&::-webkit-details-marker]:hidden'
);
$details_classes     = class_names(
  'navbar-drawer-menu [interpolate-size:allow-keywords] open:[&>summary>svg]:rotate-180',
  'details-content:h-0 details-content:overflow-y-clip open:details-content:h-auto',
  'details-content:transition-[height,content-visibility] details-content:transition-discrete',
  'details-content:duration-normal details-content:ease-move motion-reduce:details-content:transition-none'
);

// What only guests or members see. navbar.js swaps them.
$guest_attributes  = ['hidden' => $is_signed_in];
$member_attributes = ['hidden' => !$is_signed_in];
?>

<?php ob_start(); ?>
<a class="<?= e($brand_classes); ?>" href="<?= e($shop['home']); ?>">
  <?php component('icon', ['name' => 'shapes']); ?>
  <?= e($shop['name']); ?>
</a>
<?php $brand_html = ob_get_clean(); ?>

<?php // Sign In gives way to the picture of the person, in the same place. ?>
<?php ob_start(); ?>
<div class="navbar-guest flex items-center gap-related max-lg:hidden js-navbar-guest"<?= attributes($guest_attributes); ?>>
  <?php component('button', [
    'label'   => 'Sign In',
    'variant' => 'ghost',
    'shape'   => $is_floating ? 'pill' : 'default',
    'class'   => 'navbar-sign-in js-navbar-sign-in',
  ]); ?>
  <?php if (in_array($view, ['mega', 'shop'], true)): ?>
    <?php component('button', [
      'label'   => 'Create Account',
      'href'    => $register_link,
      'variant' => $view === 'mega' ? 'dark' : 'secondary',
      'class'   => 'navbar-register',
    ]); ?>
  <?php endif; ?>
</div>
<div class="navbar-member flex items-center max-lg:hidden js-navbar-member"<?= attributes($member_attributes); ?>>
  <?php component('menu', [
    'id'      => 'navbar-account',
    'align'   => 'end',
    'trigger' => [
      'label'  => 'Account of ' . $person['name'],
      'avatar' => ['name' => $person['name'], 'src' => $person['src']],
    ],
    'header'  => ['title' => $person['name'], 'description' => $person['email']],
    'items'   => array_merge($account_links, [
      ['separator' => true],
      ['label' => 'Sign Out', 'icon' => 'log-out', 'class' => 'js-navbar-sign-out'],
    ]),
  ]); ?>
</div>
<?php $account_html = ob_get_clean(); ?>

<?php // The overlay has no other way to its links, so there the button shows its name, on every screen. ?>
<?php ob_start(); ?>
<?php component('button', [
  'label'      => 'Menu',
  'icon'       => 'menu',
  'icon_only'  => !$is_overlay,
  'variant'    => $is_overlay ? 'secondary' : 'ghost',
  'shape'      => $is_floating ? 'pill' : 'default',
  'class'      => class_names('navbar-menu-button', $is_overlay ? '' : 'lg:hidden', 'js-dialog-open'),
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'navbar-drawer'],
]); ?>
<?php $menu_button_html = ob_get_clean(); ?>

<header class="<?= e(class_names($header_classes, 'js-navbar')); ?>" id="navbar"<?= attributes(['data-top' => $is_floating ? $over : '']); ?>>
  <?php if ($is_floating): ?>
    <div class="<?= e($floating_classes); ?>">
      <?= $brand_html; ?>
      <?php component('nav-menu', [
        'id'    => 'navbar-nav',
        'items' => $menu,
        'class' => 'navbar-nav mx-auto max-lg:hidden [&_.nav-menu-item>a]:rounded-full [&_.nav-menu-item>button]:rounded-full',
      ]); ?>
      <div class="navbar-actions flex items-center gap-related max-lg:ml-auto">
        <?= $account_html; ?>
        <?php component('button', [
          'label'   => 'Book a Visit',
          'href'    => '#navbar',
          'shape'   => 'pill',
          // White on a dark picture. The solid bar is white, so there it takes the main color.
          'class'   => class_names(
            'navbar-action group-data-[top=dark]/navbar:[--button-fill:var(--color-white)]',
            'group-data-[top=dark]/navbar:[--button-fill-hover:var(--navbar-hover)]',
            'group-data-[top=dark]/navbar:[--button-fill-pressed:var(--navbar-pressed)]',
            'group-data-[top=dark]/navbar:[--button-text:var(--navbar-strong)]'
          ),
        ]); ?>
        <?= $menu_button_html; ?>
      </div>
    </div>
  <?php elseif ($view === 'shop'): ?>
    <?php // On phones the finder takes a row of its own, because search is the main way around a shop. ?>
    <div class="<?= e(class_names($row_classes, 'flex-wrap gap-y-inset py-row-y-md lg:flex-nowrap')); ?>">
      <?= $brand_html; ?>
      <?php component('finder', ['variant' => 'field', 'class' => 'navbar-finder max-lg:order-last lg:mx-auto lg:max-w-medium'] + $finder); ?>
      <div class="navbar-actions flex shrink-0 items-center gap-related max-lg:ml-auto">
        <?= $account_html; ?>
        <?php component('button', [
          'label'      => 'Wishlist, ' . $item_count(count($wishlist)),
          'count'      => count($wishlist),
          'icon'       => 'heart',
          'icon_only'  => true,
          'variant'    => 'ghost',
          'class'      => 'navbar-wishlist-button max-sm:hidden js-dialog-open js-navbar-count',
          'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'navbar-wishlist', 'data-list' => 'wishlist', 'data-name' => 'Wishlist'],
        ]); ?>
        <?php component('button', [
          'label'      => 'Cart, ' . $item_count(count($cart)),
          'count'      => count($cart),
          'icon'       => 'shopping-bag',
          'icon_only'  => true,
          'variant'    => 'ghost',
          'class'      => 'navbar-cart-button js-dialog-open js-navbar-count',
          'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'navbar-cart', 'data-list' => 'cart', 'data-name' => 'Cart'],
        ]); ?>
        <?= $menu_button_html; ?>
      </div>
    </div>
    <div class="navbar-categories border-t border-border max-lg:hidden">
      <?php component('nav-menu', [
        'id'    => 'navbar-nav',
        'label' => 'Categories',
        'items' => $menu,
        // The padding of the first link lines its text up with the brand.
        'class' => 'navbar-nav mx-auto max-w-wide px-row-x py-row-y-xs',
      ]); ?>
    </div>
  <?php elseif ($is_overlay): ?>
    <?php // As wide as the panel, so Close shows up where Menu was. ?>
    <div class="navbar-row flex h-16 items-center justify-between gap-item px-container-lg">
      <?= $brand_html; ?>
      <div class="navbar-actions flex items-center gap-related">
        <?php component('button', ['label' => 'Book a Visit', 'href' => '#navbar', 'class' => 'navbar-action max-sm:hidden']); ?>
        <?= $menu_button_html; ?>
      </div>
    </div>
  <?php else: ?>
    <?php if ($view === 'contact'): ?>
      <div class="navbar-strip bg-ink text-on-ink">
        <div class="navbar-strip-row mx-auto flex h-9 max-w-wide items-center gap-group px-gutter text-sm">
          <p class="navbar-strip-hours flex items-center gap-related">
            <?php component('icon', ['name' => 'clock', 'size' => 'sm']); ?>
            <?= e($get_opening($hours, $shop['time_zone'])); ?>
          </p>
          <a class="<?= e(class_names($strip_link_classes, 'ml-auto max-md:hidden')); ?>" href="#navbar">
            <?php component('icon', ['name' => 'map-pin', 'size' => 'sm']); ?>
            <?= e($shop['address']); ?>
          </a>
          <a class="<?= e(class_names($strip_link_classes, 'max-md:hidden')); ?>" href="mailto:<?= e($shop['email']); ?>">
            <?php component('icon', ['name' => 'mail', 'size' => 'sm']); ?>
            <?= e($shop['email']); ?>
          </a>
        </div>
      </div>
    <?php endif; ?>
    <div class="<?= e(class_names($row_classes, 'h-16')); ?>">
      <?= $brand_html; ?>
      <?php component('nav-menu', [
        'id'    => 'navbar-nav',
        'items' => $menu,
        'class' => class_names('navbar-nav max-lg:hidden', in_array($view, ['mega', 'contact'], true) ? '' : 'mx-auto'),
      ]); ?>
      <div class="navbar-actions ml-auto flex items-center gap-related lg:ml-0<?= in_array($view, ['mega', 'contact'], true) ? ' lg:ml-auto' : ''; ?>">
        <?php if ($view === 'mega'): ?>
          <?php component('finder', $finder); ?>
        <?php endif; ?>
        <?= $has_account ? $account_html : ''; ?>
        <?php if ($view === 'contact'): ?>
          <?php // The number is there to read on a computer, and to press on a phone. ?>
          <?php component('button', [
            'label'   => $shop['phone'],
            'href'    => $phone_href,
            'icon'    => 'phone',
            'variant' => 'ghost',
            'class'   => 'navbar-phone tabular-nums max-sm:hidden',
          ]); ?>
          <?php component('button', [
            'label'     => 'Call ' . $shop['phone'],
            'href'      => $phone_href,
            'icon'      => 'phone',
            'icon_only' => true,
            'variant'   => 'secondary',
            'class'     => 'navbar-phone sm:hidden',
          ]); ?>
        <?php endif; ?>
        <?php if ($view !== 'mega'): ?>
          <?php component('button', [
            'label' => 'Book a Visit',
            'href'  => '#navbar',
            'class' => class_names('navbar-action', $view === 'contact' ? 'max-sm:hidden' : ''),
          ]); ?>
        <?php endif; ?>
        <?= $menu_button_html; ?>
      </div>
    </div>
  <?php endif; ?>
</header>

<?php if ($is_overlay): ?>
  <?php ob_start(); ?>
  <div class="navbar-overlay grid gap-section pb-item lg:grid-cols-12 js-nav-menu-preview">
    <nav class="navbar-overlay-nav lg:col-span-6" aria-label="Main">
      <ul class="navbar-overlay-list grid gap-related" role="list">
        <?php foreach ($menu as $link): ?>
          <li class="navbar-overlay-item">
            <a
              class="navbar-overlay-link inline-block rounded-item py-tight text-4xl font-semibold tracking-tight text-strong underline-offset-8 outline-ring hover:underline focus-visible:outline-2 sm:text-5xl"
              href="<?= e($link['href']); ?>"
              <?= attributes(['data-picture' => $link['image']]); ?>
            ><?= e($link['label']); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="navbar-overlay-contact grid content-end gap-group lg:col-span-3">
      <div class="navbar-overlay-group">
        <p class="navbar-overlay-group-title text-sm font-medium text-muted">Visit</p>
        <p class="navbar-overlay-address mt-tight text-lg text-strong"><?= e($shop['address']); ?></p>
        <p class="navbar-overlay-hours mt-tight"><?= e($get_opening($hours, $shop['time_zone'])); ?></p>
      </div>
      <div class="navbar-overlay-group">
        <p class="navbar-overlay-group-title text-sm font-medium text-muted">Talk to us</p>
        <a class="<?= e(class_names($drawer_link_classes, 'text-lg')); ?>" href="<?= e($phone_href); ?>"><?= e($shop['phone']); ?></a>
        <a class="<?= e(class_names($drawer_link_classes, 'text-lg')); ?>" href="mailto:<?= e($shop['email']); ?>"><?= e($shop['email']); ?></a>
      </div>
      <?php component('button', ['label' => 'Book a Visit', 'href' => '#navbar', 'size' => 'lg', 'class' => 'navbar-overlay-action sm:justify-self-start']); ?>
    </div>
    <?php // Follows the link under the pointer or with focus. It repeats the links, so screen readers skip it. ?>
    <div class="navbar-overlay-pictures relative aspect-3/4 overflow-hidden rounded-container-lg bg-media max-lg:hidden lg:col-span-3" aria-hidden="true">
      <?php foreach ($menu as $index => $link): ?>
        <img
          class="navbar-overlay-picture absolute inset-0 size-full object-cover opacity-0 transition-opacity duration-slow ease-move data-active:opacity-100 motion-reduce:transition-none js-nav-menu-picture"
          src="<?= e($link['image']); ?>"
          alt=""
          loading="lazy"
          <?= attributes(['data-picture' => $link['image'], 'data-active' => $index === 0]); ?>
        >
      <?php endforeach; ?>
    </div>
  </div>
  <?php component('drawer', [
    'id'                => 'navbar-drawer',
    'title'             => $shop['name'],
    'content'           => ob_get_clean(),
    'side'              => 'top',
    'padding'           => 'lg',
    'close_on_backdrop' => true,
    'class'             => 'navbar-drawer js-navbar-drawer',
  ]); ?>
<?php else: ?>
<?php // Small screens: the same links, one under the other. ?>
<?php ob_start(); ?>
<nav class="navbar-drawer-nav" aria-label="Main">
  <ul class="navbar-drawer-list divide-y divide-border border-y border-border" role="list">
    <?php foreach ($menu as $item): ?>
      <li class="navbar-drawer-item">
        <?php if (isset($item['href'])): ?>
          <a class="<?= e(class_names($drawer_link_classes, 'text-lg font-medium')); ?>" href="<?= e($item['href']); ?>"><?= e($item['label']); ?></a>
        <?php else: ?>
          <details class="<?= e($details_classes); ?>" name="navbar-drawer-menu">
            <summary class="<?= e($summary_classes); ?>">
              <?= e($item['label']); ?>
              <?php component('icon', ['name' => 'chevron-down', 'size' => 'sm', 'class' => 'transition-transform duration-normal ease-move motion-reduce:transition-none']); ?>
            </summary>
            <div class="navbar-drawer-groups grid gap-item pb-item">
              <?php foreach ($submenu_groups($item) as $group): ?>
                <div class="navbar-drawer-group">
                  <?php if (!empty($group['title'])): ?>
                    <p class="navbar-drawer-group-title text-sm font-medium text-muted"><?= e($group['title']); ?></p>
                  <?php endif; ?>
                  <ul class="navbar-drawer-links" role="list">
                    <?php foreach ($group['items'] as $link): ?>
                      <li>
                        <a class="<?= e($drawer_link_classes); ?>" href="<?= e($link['href']); ?>">
                          <?php if (!empty($link['icon'])): ?>
                            <?php component('icon', ['name' => $link['icon'], 'size' => 'sm', 'class' => 'opacity-60']); ?>
                          <?php endif; ?>
                          <?= e($link['label']); ?>
                          <?php if (!empty($link['badge'])): ?>
                            <?php component('badge', $link['badge'] + ['variant' => 'info']); ?>
                          <?php endif; ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endforeach; ?>
            </div>
          </details>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
<?php if ($view === 'shop'): ?>
  <?php component('button', [
    'label'      => 'Wishlist',
    'count'      => count($wishlist),
    'icon'       => 'heart',
    'variant'    => 'secondary',
    'class'      => 'navbar-drawer-wishlist mt-item w-full sm:hidden js-dialog-open js-navbar-count',
    'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'navbar-wishlist', 'data-list' => 'wishlist'],
  ]); ?>
<?php endif; ?>
<?php if ($has_account): ?>
<div class="navbar-drawer-account mt-group js-navbar-member"<?= attributes($member_attributes); ?>>
  <div class="navbar-drawer-person flex items-center gap-inset">
    <?php component('avatar', ['name' => $person['name'], 'src' => $person['src'], 'decorative' => true]); ?>
    <div class="navbar-drawer-person-text min-w-0">
      <p class="navbar-drawer-person-name truncate font-medium text-strong"><?= e($person['name']); ?></p>
      <p class="navbar-drawer-person-email truncate text-sm text-muted"><?= e($person['email']); ?></p>
    </div>
  </div>
  <ul class="navbar-drawer-links mt-related" role="list">
    <?php foreach ($account_links as $link): ?>
      <li>
        <a class="<?= e($drawer_link_classes); ?>" href="<?= e($link['href']); ?>">
          <?php component('icon', ['name' => $link['icon'], 'size' => 'sm', 'class' => 'opacity-60']); ?>
          <?= e($link['label']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>
<?php $drawer_content = ob_get_clean(); ?>
<?php ob_start(); ?>
<?php if ($has_account): ?>
<div class="navbar-drawer-guest grid w-full grid-cols-2 gap-related js-navbar-guest"<?= attributes($guest_attributes); ?>>
  <?php component('button', ['label' => 'Sign In', 'variant' => 'secondary', 'size' => 'lg', 'class' => 'navbar-sign-in js-navbar-sign-in']); ?>
  <?php component('button', ['label' => 'Create Account', 'href' => $register_link, 'size' => 'lg', 'class' => 'navbar-register']); ?>
</div>
<div class="navbar-drawer-member w-full js-navbar-member"<?= attributes($member_attributes); ?>>
  <?php component('button', [
    'label'   => 'Sign Out',
    'icon'    => 'log-out',
    'variant' => 'secondary',
    'size'    => 'lg',
    'class'   => 'navbar-sign-out w-full js-navbar-sign-out',
  ]); ?>
</div>
<?php else: ?>
<div class="navbar-drawer-actions grid w-full auto-cols-fr grid-flow-col gap-related">
  <?php if ($view === 'contact'): ?>
    <?php component('button', ['label' => 'Call Us', 'href' => $phone_href, 'icon' => 'phone', 'variant' => 'secondary', 'size' => 'lg']); ?>
  <?php endif; ?>
  <?php component('button', ['label' => 'Book a Visit', 'href' => '#navbar', 'size' => 'lg']); ?>
</div>
<?php endif; ?>
<?php $drawer_footer = ob_get_clean(); ?>
<?php component('drawer', [
  'id'                => 'navbar-drawer',
  'title'             => $shop['name'],
  'content'           => $drawer_content,
  'footer'            => $drawer_footer,
  'close_on_backdrop' => true,
  'class'             => 'navbar-drawer js-navbar-drawer',
]); ?>
<?php endif; ?>

<?php if ($view === 'shop'): ?>
  <?php
  // Both drawers hold every product and show the ones on their list, so a product can move between them.
  $lists = [
    'cart'     => ['title' => 'Your cart', 'icon' => 'shopping-bag', 'empty' => 'Your cart is empty', 'hint' => 'Products you add show up here.'],
    'wishlist' => ['title' => 'Your wishlist', 'icon' => 'heart', 'empty' => 'Nothing saved yet', 'hint' => 'Press the heart on a product to keep it for later.'],
  ];
  ?>
  <?php foreach ($lists as $list => $text): ?>
    <?php $is_empty = ($list === 'cart' ? $cart : $wishlist) === []; ?>
    <?php ob_start(); ?>
    <ul class="navbar-products divide-y divide-border js-navbar-filled" data-list="<?= e($list); ?>" role="list"<?= attributes(['hidden' => $is_empty]); ?>>
      <?php foreach ($products as $key => $product): ?>
        <li
          class="navbar-product py-row-y-md js-navbar-product"
          data-product="<?= e($key); ?>"
          data-list="<?= e($list); ?>"
          data-price="<?= e($product['price']); ?>"
          <?= attributes(['hidden' => $product['list'] !== $list]); ?>
        >
          <?php component('item-product', [
            'name'   => $product['name'],
            'href'   => '#navbar',
            'image'  => $sample_image($product['image']),
            'detail' => $product['detail'],
            'price'  => ['current' => $money($product['price'])],
            'action' => $list === 'cart'
              ? [
                'label'      => 'Remove ' . $product['name'],
                'icon'       => 'trash',
                'icon_only'  => true,
                'variant'    => 'ghost',
                'class'      => 'js-navbar-move',
                'attributes' => ['data-to' => 'none'],
              ]
              : [
                'label'      => 'Add to Cart',
                'class'      => 'js-navbar-move',
                'attributes' => ['data-to' => 'cart', 'aria-label' => 'Add to Cart: ' . $product['name']],
              ],
          ]); ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="navbar-products-empty js-navbar-empty" data-list="<?= e($list); ?>"<?= attributes(['hidden' => !$is_empty]); ?>>
      <?php component('empty', ['icon' => $text['icon'], 'title' => $text['empty'], 'description' => $text['hint']]); ?>
    </div>
    <?php $list_content = ob_get_clean(); ?>
    <?php ob_start(); ?>
    <?php if ($list === 'cart'): ?>
      <div class="navbar-cart-footer grid w-full gap-item js-navbar-filled" data-list="cart"<?= attributes(['hidden' => $is_empty]); ?>>
        <dl class="navbar-cart-subtotal flex items-baseline justify-between gap-item text-strong">
          <dt class="navbar-cart-subtotal-label font-medium">Subtotal</dt>
          <dd class="navbar-cart-subtotal-value text-section-title tabular-nums js-navbar-subtotal"><?= e($money(array_sum(array_column($cart, 'price')))); ?></dd>
        </dl>
        <?php component('button', ['label' => 'Go to Checkout', 'href' => $checkout_link, 'size' => 'lg', 'class' => 'navbar-checkout w-full']); ?>
      </div>
    <?php endif; ?>
    <?php $list_footer = trim(ob_get_clean()); ?>
    <?php component('drawer', [
      'id'                => 'navbar-' . $list,
      'title'             => $text['title'],
      'content'           => $list_content,
      'footer'            => $list_footer,
      'close_on_backdrop' => true,
      'class'             => 'navbar-' . $list,
    ]); ?>
  <?php endforeach; ?>
<?php endif; ?>

<?php // Stands for your page, so there is something to scroll. Delete this line. ?>
<?php include __DIR__ . '/_navbar-page.php'; ?>
