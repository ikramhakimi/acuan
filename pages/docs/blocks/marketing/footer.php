<?php
/**
 * Block:     footer
 * Purpose:   Closes every page with links, contact details and legal text.
 * Structure: sitemap:   Footer > newsletter, then the brand beside four groups of links.
 *            directory: Footer > brand and a button to the top, then eight groups of links.
 *            card:      Footer > card with the brand, newsletter and three groups of links.
 *            action:    Footer > colored band with one action, then the brand beside three groups of links.
 *            contact:   Footer > title, address, opening hours, contact and social links, then a large name that runs off
 *                       the bottom edge.
 *            photo:     Footer > picture beside rows to visit, write and call, then a row of links.
 *            person:    Footer > title beside the person to talk to, in outlined cells, with social links below.
 *            links:     Footer > brand, large links, and social links in rows.
 *            centered:  Footer > brand, links and social links, all centered.
 *            simple:    Footer > logo and links in one row.
 *            shop:      Footer > promises, then a delivery check beside the links, and the ways to pay.
 *            preferences: Footer > links, then language, currency and cookies.
 *            location:  Footer > map beside directions per way to travel, and the opening hours with today marked.
 *            support:   Footer > three ways to get help, then common questions beside the links.
 *            proof:     Footer > quote of a customer beside four numbers, then the links.
 *            updates:   Footer > two articles beside the newsletter, then topics and a row of links.
 *            compliance: Footer > notice, links, then company details beside what people have a right to.
 *            app:       Footer > panel with the app stores and a QR code, then the links.
 *            All views end with the legal bar: copyright, privacy, terms and cookies.
 * Data:      $view, $shop, $link_groups, $links, $hours, $social_links and $legal_links. A link with a badge shows it
 *            after the label. The data of a single view is under a comment with its name. Delete what you do not use.
 * Layout:    Put it after <main>, not inside it, so screen readers announce it as the footer of the page.
 * Behavior:  footer.js, beside this file, runs the newsletter form (sitemap, card and updates), the delivery check (shop),
 *            the currency and cookies (preferences) and the directions (location). Load it in scripts/app.js for these
 *            views. Nothing is sent or saved. In a real project, check what people enter on the server, and load cookies
 *            for statistics and marketing only after people turn them on.
 */

// sitemap, directory, card, action, contact, photo, person, links, centered, simple, shop, preferences, location,
// support, proof, updates, compliance or app.
$view = $view ?? 'sitemap';

// Sample content. Replace it with your own details and links.
$shop         = [
  'name'       => 'Northside Home',
  'short_name' => 'Northside',
  'tagline'    => 'Lamps, vases and tables for everyday rooms, made in small batches.',
  'address'    => ['14 Garden Row', 'Northside 20450'],
  'phone'      => '+1 555 014 2020',
  'email'      => 'hello@example.com',
  'time_zone'  => 'Asia/Kuala_Lumpur',
];
$home_link    = '#footer';
$action_link  = '#footer';
$map_link     = '#footer';
$privacy_link = '#footer';
$link_groups  = [
  'Shop'    => [
    ['label' => 'Lighting', 'href' => '#footer'],
    ['label' => 'Vases', 'href' => '#footer'],
    ['label' => 'Tables', 'href' => '#footer'],
    ['label' => 'New arrivals', 'href' => '#footer'],
    ['label' => 'Gift cards', 'href' => '#footer'],
  ],
  'Help'    => [
    ['label' => 'Track an order', 'href' => '#footer'],
    ['label' => 'Delivery', 'href' => '#footer'],
    ['label' => 'Returns', 'href' => '#footer'],
    ['label' => 'Care guides', 'href' => '#footer'],
    ['label' => 'Contact us', 'href' => '#footer'],
  ],
  'Company' => [
    ['label' => 'Our story', 'href' => '#footer'],
    ['label' => 'Workshop', 'href' => '#footer'],
    ['label' => 'Journal', 'href' => '#footer'],
    ['label' => 'Careers', 'href' => '#footer', 'badge' => 'Hiring'],
  ],
  'Follow'  => [
    ['label' => 'Instagram', 'href' => '#footer'],
    ['label' => 'Pinterest', 'href' => '#footer'],
    ['label' => 'YouTube', 'href' => '#footer'],
  ],
];
// The first three groups, without the social links.
$short_groups = array_slice($link_groups, 0, 3, true);
$links        = [
  ['label' => 'Shop', 'href' => '#footer'],
  ['label' => 'Our story', 'href' => '#footer'],
  ['label' => 'Journal', 'href' => '#footer'],
  ['label' => 'Delivery', 'href' => '#footer'],
  ['label' => 'Contact us', 'href' => '#footer'],
];
// days counts from Monday, which is 1. The location view marks today, in the time zone of the shop.
$hours        = [
  ['label' => 'Monday to Friday', 'value' => '10:00 to 19:00', 'days' => [1, 2, 3, 4, 5]],
  ['label' => 'Saturday', 'value' => '10:00 to 17:00', 'days' => [6]],
  ['label' => 'Sunday', 'value' => 'Closed', 'days' => [7]],
];
$social_links = $link_groups['Follow'];
// For a site with many pages. Labels only, because every link goes to the same place in this sample.
$directory_groups = [
  'Lighting'  => ['Table lamps', 'Floor lamps', 'Wall lights', 'Ceiling lights', 'Bulbs'],
  'Furniture' => ['Side tables', 'Stools', 'Shelves', 'Benches'],
  'Tableware' => ['Bowls', 'Mugs', 'Plates', 'Canisters'],
  'Rooms'     => ['Living room', 'Bedroom', 'Kitchen', 'Home office'],
  'Services'  => ['Repairs', 'Made to order', 'Interior advice', 'Trade accounts'],
  'Help'      => ['Track an order', 'Delivery', 'Returns', 'Care guides', 'Contact us'],
  'Company'   => ['Our story', 'Workshop', 'Journal', 'Careers', 'Press'],
  'Follow'    => ['Instagram', 'Pinterest', 'YouTube'],
];
$directory_groups = array_map(
  fn (array $labels): array => array_map(fn (string $label): array => ['label' => $label, 'href' => '#footer'], $labels),
  $directory_groups
);
$person           = sample_person('thandi') + ['role' => 'Studio lead'];
$legal_links  = [
  ['label' => 'Privacy', 'href' => $privacy_link],
  ['label' => 'Terms', 'href' => '#footer'],
  ['label' => 'Cookies', 'href' => '#footer'],
];

$phone_link = ['label' => $shop['phone'], 'href' => 'tel:' . preg_replace('/[^+\d]/', '', $shop['phone'])];
$email_link = ['label' => $shop['email'], 'href' => 'mailto:' . $shop['email']];

// Shop view.
$promises       = [
  ['icon' => 'truck', 'title' => 'Free delivery from $150', 'text' => 'Packed without plastic.'],
  ['icon' => 'undo-2', 'title' => '30 days to return', 'text' => 'We pay for the parcel.'],
  ['icon' => 'shield-check', 'title' => 'Repairs for 5 years', 'text' => 'Every switch, cable and shade.'],
];
$delivery_zones = [
  '2'     => 'Arrives in 1 to 2 days. Delivery costs $8.',
  '3'     => 'Arrives in 2 to 4 days. Delivery costs $8.',
  'other' => 'Arrives in 4 to 6 days. Delivery costs $12.',
];
$payments       = [
  'visa'             => 'Visa',
  'mastercard'       => 'Mastercard',
  'american-express' => 'American Express',
  'paypal'           => 'PayPal',
  'google-pay'       => 'Google Pay',
];

// Preferences view. The prices are set per currency, not converted.
$languages            = [
  'en' => ['label' => 'English', 'href' => '#footer'],
  'ms' => ['label' => 'Bahasa Melayu', 'href' => '#footer'],
  'fr' => ['label' => 'Français', 'href' => '#footer'],
  'de' => ['label' => 'Deutsch', 'href' => '#footer'],
];
$currencies           = ['USD' => 'US dollar (USD)', 'EUR' => 'Euro (EUR)', 'GBP' => 'British pound (GBP)', 'MYR' => 'Malaysian ringgit (MYR)'];
$free_delivery_prices = ['USD' => 150, 'EUR' => 140, 'GBP' => 120, 'MYR' => 650];

$today = (int) (new DateTime('now', new DateTimeZone($shop['time_zone'])))->format('N');

// Location view. path draws the route on the map, and ends at the shop.
$travel_ways = [
  'train' => [
    'label'      => 'Train',
    'directions' => 'Get off at Northside Station and leave by exit B. Walk along Garden Row for 4 minutes.',
    'path'       => 'M110 90v130h156',
  ],
  'car'   => [
    'label'      => 'Car',
    'directions' => 'Park behind the shop, from Mill Lane. The first hour is free with a receipt.',
    'path'       => 'M440 440V220H294',
  ],
  'bike'  => [
    'label'      => 'Bike',
    'directions' => 'Take the canal path to Garden Row. There are 12 stands at the front door.',
    'path'       => 'M280-10v216',
  ],
];

// Support view.
$channels  = [
  [
    'icon'   => 'message-square',
    'title'  => 'Chat',
    'status' => 'Online now',
    'text'   => 'Most people get an answer in 3 minutes.',
    'link'   => ['label' => 'Start a chat', 'href' => '#footer'],
  ],
  ['icon' => 'mail', 'title' => 'Email', 'text' => 'We answer within one working day.', 'link' => $email_link],
  ['icon' => 'phone', 'title' => 'Phone', 'text' => 'Monday to Saturday, from 10:00 to 17:00.', 'link' => $phone_link],
];
$questions = [
  ['label' => 'Where is my order?', 'href' => '#footer'],
  ['label' => 'How do I return something?', 'href' => '#footer'],
  ['label' => 'Which bulb fits my lamp?', 'href' => '#footer'],
  ['label' => 'Can I change my delivery address?', 'href' => '#footer'],
  ['label' => 'Do you repair older lamps?', 'href' => '#footer'],
];

// Proof view.
$quote = sample_person('marcus') + [
  'text' => 'We furnished four meeting rooms in a week. Every lamp arrived whole.',
  'role' => 'Office manager, Northside Studio',
];
$stats = [
  ['label' => 'Average rating', 'value' => '4.8 of 5'],
  ['label' => 'Homes furnished', 'value' => '12,400'],
  ['label' => 'Lamps repaired', 'value' => '3,150'],
  ['label' => 'Arrive on time', 'value' => '98%'],
];

// Updates view.
$articles = [
  ['title' => 'How to light a room without a ceiling lamp', 'meta' => '18 December 2026, 4 minutes', 'picture' => 'furnished-room.webp', 'href' => '#footer'],
  ['title' => 'A day at the desk where our lamps begin', 'meta' => '2 December 2026, 6 minutes', 'picture' => 'desk-flat-lay.webp', 'href' => '#footer'],
];
$topics   = [
  ['label' => 'Lighting', 'count' => 24, 'href' => '#footer'],
  ['label' => 'Small rooms', 'count' => 12, 'href' => '#footer'],
  ['label' => 'Materials', 'count' => 9, 'href' => '#footer'],
  ['label' => 'Repairs', 'count' => 7, 'href' => '#footer'],
  ['label' => 'Visits', 'count' => 5, 'href' => '#footer'],
];

// Compliance view.
$notice      = [
  'title' => 'Safety notice for the Dome Table Lamp',
  'text'  => 'Lamps sold from January to March 2026 can have a loose plug. Stop using the lamp, and we will replace the cable for free.',
  'link'  => ['label' => 'Check your lamp', 'href' => '#footer'],
];
$records     = [
  ['label' => 'Legal name', 'value' => 'Northside Home Ltd'],
  ['label' => 'Company number', 'value' => 'NH 0420 1184'],
  ['label' => 'Tax number', 'value' => 'TX 7731 204'],
  ['label' => 'Product safety', 'value' => 'Report PS 2026-118, valid until May 2028'],
];
$disclosures = [
  ['title' => 'Warranty and repairs', 'content' => '<p>Every product has a warranty of 2 years. Repairs of lamps are free for 5 years.</p>'],
  ['title' => 'Old lamps and batteries', 'content' => '<p>Bring them to the shop, or send them with our free label. We recycle them for you.</p>'],
  ['title' => 'How to make a complaint', 'content' => '<p>Write to us first. We answer within 5 working days, and tell you who to contact if you disagree.</p>'],
];

// App view.
$stores = [
  ['label' => 'App Store', 'href' => '#footer'],
  ['label' => 'Google Play', 'href' => '#footer'],
];

// On a dark surface, the text, lines and focus outline take light colors. Keep secondary buttons out of it: their
// text would turn white on white.
$dark_classes = [
  'contact' => class_names(
    'bg-ink [--text-color-strong:var(--text-color-on-ink)] [--text-color-body:var(--text-color-on-ink-body)]',
    '[--color-border:color-mix(in_oklab,var(--text-color-on-ink)_20%,transparent)] [--color-ring:var(--text-color-on-ink)]'
  ),
  'links'   => class_names(
    'bg-inverse [--text-color-strong:var(--text-color-on-inverse)] [--text-color-body:var(--text-color-on-inverse-body)]',
    '[--color-border:color-mix(in_oklab,var(--text-color-on-inverse)_20%,transparent)]',
    '[--color-ring:var(--text-color-on-inverse)]'
  ),
];
$is_dark      = isset($dark_classes[$view]);

// Views that set their own background, or start with a full-width band, have no line on top.
$surface_class = $view === 'card' ? 'bg-muted' : class_names('bg-surface', in_array($view, ['action', 'compliance'], true) ? '' : 'border-t border-border');
$footer_class  = $dark_classes[$view] ?? $surface_class;

// 28px high with a mouse, and 44px on touch screens.
$link_html = fn (array $link, string $class = ''): string => component_html('link', [
  'label'   => $link['label'],
  'href'    => $link['href'],
  'variant' => 'standalone',
  'class'   => class_names('footer-link inline-block py-tight pointer-coarse:py-row-y-md', $class),
]);
?>
<?php ob_start(); ?>
<a
  class="footer-brand inline-flex items-center gap-related rounded-item text-card-title text-strong outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 pointer-coarse:min-h-control-lg"
  href="<?= e($home_link); ?>"
>
  <span class="footer-brand-mark grid size-8 shrink-0 place-items-center rounded-control <?= $is_dark ? 'bg-surface text-inverse' : 'bg-inverse text-on-inverse'; ?>">
    <?php component('icon', ['name' => 'store', 'size' => 'sm']); ?>
  </span>
  <?= e($shop['name']); ?>
</a>
<?php $brand_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="footer-about grid content-start justify-items-start gap-item">
  <?= $brand_html; ?>
  <p class="footer-tagline max-w-xs leading-content"><?= e($shop['tagline']); ?></p>
</div>
<?php $about_html = ob_get_clean(); ?>

<?php
// The centered view puts the legal text in the middle too, and its parts already stand apart without a line.
$legal_class = $view === 'centered'
  ? 'items-center'
  : 'border-t border-border pt-container-lg sm:flex-row sm:items-center sm:justify-between';
?>
<?php ob_start(); ?>
<div class="footer-legal flex flex-col gap-x-group gap-y-related <?= e($legal_class); ?>">
  <p class="footer-copyright">© <?= e(date('Y')); ?> <?= e($shop['name']); ?></p>
  <ul class="footer-legal-links flex flex-wrap gap-x-group" role="list">
    <?php foreach ($legal_links as $link): ?>
      <li class="footer-legal-item"><?= $link_html($link); ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php $legal_html = ob_get_clean(); ?>

<?php
// Groups of links with a heading. On a phone they stay open, in two columns.
$groups_html = function (array $groups, string $columns_class) use ($link_html): string {
  ob_start();
  ?>
  <nav class="footer-nav" aria-labelledby="footer-nav-title">
    <h2 class="footer-nav-title sr-only" id="footer-nav-title">Site links</h2>
    <div class="footer-groups grid grid-cols-2 gap-x-group gap-y-section <?= e($columns_class); ?>">
      <?php foreach ($groups as $title => $group_links): ?>
        <div class="footer-group">
          <h3 class="footer-group-title text-group-title text-strong"><?= e($title); ?></h3>
          <ul class="footer-links mt-tight" role="list">
            <?php foreach ($group_links as $link): ?>
              <li class="footer-item flex items-center gap-related">
                <?= $link_html($link); ?>
                <?php if (isset($link['badge'])): ?>
                  <?php // Pulled in, so the row stays as high as the others. ?>
                  <?php component('badge', ['label' => $link['badge'], 'variant' => 'success', 'class' => 'footer-badge -my-1']); ?>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </nav>
  <?php
  return ob_get_clean();
};

// One row of links that wraps. The class sets the columns on a phone.
$row_html = function (
  array $row_links,
  string $label,
  string $class = '',
  string $link_class = 'text-strong',
  string $nav_class = ''
) use ($link_html): string {
  ob_start();
  ?>
  <nav class="<?= e(class_names('footer-nav', $nav_class)); ?>" aria-label="<?= e($label); ?>">
    <ul class="footer-links gap-x-group <?= e($class); ?>" role="list">
      <?php foreach ($row_links as $link): ?>
        <li class="footer-item"><?= $link_html($link, $link_class); ?></li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <?php
  return ob_get_clean();
};
?>

<?php ob_start(); ?>
<div class="footer-newsletter-main js-footer-newsletter">
  <form class="footer-newsletter-form grid gap-related js-footer-newsletter-form" method="post">
    <div class="footer-newsletter-row flex items-start gap-related">
      <?php component('input', [
        'label'      => 'Email address',
        'name'       => 'email',
        'id'         => 'footer-email',
        'type'       => 'email',
        'required'   => true,
        'class'      => 'min-w-0 flex-1',
        'attributes' => [
          'autocomplete' => 'email',
          'data-error'   => 'Enter an email address, such as name@example.com.',
        ],
      ]); ?>
      <?php // Lines up with the field: the label is 20px high, with a related gap below it. ?>
      <?php component('button', [
        'label' => 'Subscribe',
        'type'  => 'submit',
        'class' => 'footer-newsletter-submit mt-7 pointer-coarse:h-control-lg js-footer-newsletter-submit',
      ]); ?>
    </div>
    <p class="footer-newsletter-consent">
      By subscribing, you agree to our
      <?php component('link', ['label' => 'privacy policy', 'href' => $privacy_link]); ?>. Unsubscribe at any time.
    </p>
  </form>
  <div class="footer-newsletter-done rounded-item outline-ring focus-visible:outline-2 focus-visible:outline-offset-4 js-footer-newsletter-done" tabindex="-1" hidden>
    <div class="footer-newsletter-done-row flex items-start gap-related">
      <?php component('icon', ['name' => 'circle-check', 'class' => 'text-success']); ?>
      <div class="footer-newsletter-done-content grid min-w-0 gap-tight">
        <p class="footer-newsletter-done-title text-group-title text-strong">Check your inbox</p>
        <p class="footer-newsletter-done-text wrap-anywhere">
          Open the link we sent to <span class="footer-newsletter-address font-medium text-strong js-footer-newsletter-address"></span> to confirm.
        </p>
      </div>
    </div>
    <?php component('button', [
      'label'   => 'Use Another Address',
      'variant' => 'secondary',
      'class'   => 'footer-newsletter-again mt-item js-footer-newsletter-again',
    ]); ?>
  </div>
</div>
<?php $newsletter_html = ob_get_clean(); ?>

<footer class="footer text-body <?= e($footer_class); ?>" id="footer">
  <?php if ($view === 'simple'): ?>
    <div class="footer-inner mx-auto grid w-full max-w-page gap-group px-gutter py-section">
      <div class="footer-main grid justify-items-start gap-item lg:flex lg:items-center lg:justify-between">
        <?= $brand_html; ?>
        <?= $row_html($links, 'Footer', 'grid grid-cols-2 sm:flex sm:flex-wrap', 'text-strong', 'max-sm:w-full'); ?>
      </div>
      <?= $legal_html; ?>
    </div>

  <?php elseif ($view === 'centered'): ?>
    <div class="footer-inner mx-auto grid w-full max-w-page justify-items-center gap-group px-gutter py-page-y text-center">
      <?= $brand_html; ?>
      <p class="footer-title max-w-reading text-page-title text-balance text-strong"><?= e($shop['tagline']); ?></p>
      <?= $row_html($links, 'Footer', 'flex flex-wrap justify-center'); ?>
      <span class="footer-line h-px w-16 bg-border" aria-hidden="true"></span>
      <?= $row_html($social_links, 'Social media', 'flex flex-wrap justify-center', ''); ?>
      <?= $legal_html; ?>
    </div>

  <?php elseif ($view === 'links'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <div class="footer-main grid gap-section lg:grid-cols-12 lg:gap-group">
        <div class="footer-side lg:col-span-4"><?= $about_html; ?></div>
        <nav class="footer-nav lg:col-span-5" aria-label="Footer">
          <ul class="footer-links grid gap-tight" role="list">
            <?php foreach ($links as $link): ?>
              <li class="footer-item"><?= $link_html($link, 'text-public-title text-strong sm:text-5xl'); ?></li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <nav class="footer-social lg:col-span-3" aria-label="Social media">
          <ul class="footer-social-links divide-y divide-border border-y border-border" role="list">
            <?php foreach ($social_links as $link): ?>
              <li class="footer-social-item">
                <a
                  class="footer-social-link group/social flex items-center justify-between gap-item rounded-item py-row-y-lg font-medium text-strong underline-offset-4 outline-ring hover:underline focus-visible:outline-2"
                  href="<?= e($link['href']); ?>"
                >
                  <?= e($link['label']); ?>
                  <?php component('icon', [
                    'name'  => 'arrow-up-right',
                    'size'  => 'sm',
                    'class' => 'transition-transform duration-fast group-hover/social:translate-x-0.5 group-hover/social:-translate-y-0.5 motion-reduce:transition-none',
                  ]); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>
      </div>
      <div class="footer-bottom mt-page-y"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'photo'): ?>
    <?php
    $contact_rows = [
      ['title' => 'Visit', 'lines' => $shop['address'], 'link' => ['label' => 'Get directions', 'href' => $map_link]],
      ['title' => 'Write', 'lines' => ['We answer within one working day.'], 'link' => $email_link],
      ['title' => 'Call', 'lines' => ['Monday to Saturday, from 10:00.'], 'link' => $phone_link],
    ];
    ?>
    <div class="footer-main grid lg:grid-cols-2">
      <img
        class="footer-picture aspect-3/2 size-full bg-media object-cover lg:aspect-auto"
        src="<?= e(asset('samples/homeware/design-studio.webp')); ?>"
        alt="The Northside Home studio"
        loading="lazy"
      >
      <div class="footer-contact px-gutter py-section lg:px-gutter-lg lg:py-page-y">
        <h2 class="footer-title text-public-title text-balance text-strong">Find us on Garden Row</h2>
        <ul class="footer-contact-rows mt-group max-w-medium divide-y divide-border border-y border-border" role="list">
          <?php foreach ($contact_rows as $row): ?>
            <li class="footer-contact-row grid gap-x-group py-row-y-lg sm:grid-cols-4">
              <h3 class="footer-contact-title text-card-title text-strong"><?= e($row['title']); ?></h3>
              <div class="footer-contact-content max-sm:mt-related sm:col-span-3">
                <?php foreach ($row['lines'] as $line): ?>
                  <p class="footer-contact-line leading-content"><?= e($line); ?></p>
                <?php endforeach; ?>
                <?= $link_html($row['link'], 'font-medium text-strong underline'); ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <div class="footer-inner mx-auto grid w-full max-w-page gap-group px-gutter py-section">
      <div class="footer-bar grid justify-items-start gap-item lg:flex lg:items-center lg:justify-between">
        <?= $brand_html; ?>
        <?= $row_html($links, 'Footer', 'grid grid-cols-2 sm:flex sm:flex-wrap', 'text-strong', 'max-sm:w-full'); ?>
      </div>
      <?= $legal_html; ?>
    </div>

  <?php elseif ($view === 'person'): ?>
    <div class="footer-inner mx-auto w-full max-w-page border-border xl:border-x">
      <div class="footer-main grid lg:grid-cols-2">
        <div class="footer-intro grid content-between gap-section px-gutter py-page-y lg:px-gutter-lg">
          <h2 class="footer-title text-public-title text-balance text-strong sm:text-5xl">Have a room in mind? Tell us about it.</h2>
          <p class="footer-text max-w-narrow text-lg">Send a photo and the size of the room. The first advice is free.</p>
        </div>
        <div class="footer-person grid border-border max-lg:border-t lg:border-l">
          <div class="footer-person-content grid content-start justify-items-start gap-group px-gutter py-section lg:px-gutter-lg lg:py-page-y">
            <div class="footer-person-identity flex items-center gap-inset">
              <?php component('avatar', ['name' => $person['name'], 'src' => $person['src'], 'size' => 'lg', 'decorative' => true]); ?>
              <div class="footer-person-text">
                <p class="footer-person-name text-group-title text-strong"><?= e($person['name']); ?></p>
                <p class="footer-person-role"><?= e($person['role']); ?></p>
              </div>
            </div>
            <?= $link_html($email_link, 'text-section-title text-strong sm:text-page-title'); ?>
            <?php component('button', ['label' => 'Book a Call', 'href' => $action_link, 'size' => 'lg', 'class' => 'footer-action']); ?>
          </div>
          <nav class="footer-social self-end border-t border-border" aria-label="Social media">
            <ul class="footer-social-links grid grid-cols-3 divide-x divide-border" role="list">
              <?php foreach ($social_links as $link): ?>
                <li class="footer-social-item">
                  <a
                    class="footer-social-link flex min-h-control-lg items-center justify-center px-related py-row-y-lg font-medium text-strong -outline-offset-2 outline-ring transition-colors duration-fast hover:bg-hover focus-visible:outline-2 motion-reduce:transition-none"
                    href="<?= e($link['href']); ?>"
                  ><?= e($link['label']); ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
        </div>
      </div>
      <div class="footer-bottom border-t border-border px-gutter pb-container-lg lg:px-gutter-lg [&>.footer-legal]:border-t-0"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'contact'): ?>
    <?php ob_start(); ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y">
      <div class="footer-main grid gap-section lg:grid-cols-12">
        <div class="footer-intro grid content-start gap-item lg:col-span-5">
          <h2 class="footer-title text-public-title text-balance text-strong sm:text-5xl">Come by, call or write</h2>
          <p class="footer-text max-w-narrow text-lg text-pretty">See every lamp switched on, and ask the people who made it.</p>
        </div>
        <div class="footer-details grid gap-x-group gap-y-section sm:grid-cols-2 lg:col-span-7">
          <section class="footer-group" aria-labelledby="footer-visit-title">
            <h3 class="footer-group-title text-group-title text-strong" id="footer-visit-title">Visit</h3>
            <address class="footer-address mt-related not-italic leading-content">
              <?php foreach ($shop['address'] as $line): ?>
                <span class="footer-address-line block"><?= e($line); ?></span>
              <?php endforeach; ?>
            </address>
            <?php component('link', [
              'label' => 'Get directions',
              'href'  => $map_link,
              'class' => 'footer-link inline-block py-tight text-strong pointer-coarse:py-row-y-md',
            ]); ?>
          </section>
          <section class="footer-group" aria-labelledby="footer-hours-title">
            <h3 class="footer-group-title text-group-title text-strong" id="footer-hours-title">Opening hours</h3>
            <?php component('data-list', ['items' => $hours, 'class' => 'footer-hours mt-related tabular-nums']); ?>
          </section>
          <section class="footer-group" aria-labelledby="footer-contact-title">
            <h3 class="footer-group-title text-group-title text-strong" id="footer-contact-title">Call or write</h3>
            <ul class="footer-links mt-tight" role="list">
              <li class="footer-item">
                <?= $link_html($phone_link); ?>
              </li>
              <li class="footer-item"><?= $link_html($email_link); ?></li>
            </ul>
          </section>
          <nav class="footer-group" aria-labelledby="footer-social-title">
            <h3 class="footer-group-title text-group-title text-strong" id="footer-social-title">Follow</h3>
            <ul class="footer-links mt-tight grid grid-cols-2 gap-x-group sm:grid-cols-1" role="list">
              <?php foreach ($social_links as $link): ?>
                <li class="footer-item flex items-center gap-tight">
                  <?= $link_html($link); ?>
                  <?php component('icon', ['name' => 'arrow-up-right', 'size' => 'sm']); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
        </div>
      </div>
      <div class="footer-bottom mt-page-y"><?= $legal_html; ?></div>
      <?php // Decoration: the name is in the legal bar. The size fits nine letters; a longer name needs fewer cqi. ?>
      <div class="footer-wordmark-wrapper @container mt-section" aria-hidden="true">
        <p class="footer-wordmark -mb-[0.06em] text-center text-[length:23.5cqi] leading-[0.8] font-semibold tracking-tighter whitespace-nowrap text-ink-accent select-none"><?= e($shop['short_name']); ?></p>
      </div>
    </div>
    <?php component('glow', [
      'preset'  => 'midnight',
      'content' => ob_get_clean(),
      // The pause button is at the top, because the large name fills the bottom.
      'class'   => 'footer-glow text-body [&_.glow-control]:top-related [&_.glow-control]:bottom-auto',
    ]); ?>

  <?php elseif ($view === 'card'): ?>
    <div class="footer-inner mx-auto grid w-full max-w-page gap-container-lg px-gutter py-section">
      <div class="footer-card grid gap-section rounded-container-lg border border-border bg-surface p-container-lg lg:grid-cols-2 lg:p-container-xl">
        <div class="footer-side grid content-start gap-group">
          <?= $about_html; ?>
          <section class="footer-newsletter" aria-labelledby="footer-newsletter-title">
            <h2 class="footer-newsletter-title mb-item text-card-title text-strong" id="footer-newsletter-title">One letter a month</h2>
            <?= $newsletter_html; ?>
          </section>
        </div>
        <?= $groups_html($short_groups, 'sm:grid-cols-3'); ?>
      </div>
      <div class="footer-bottom [&>.footer-legal]:border-t-0 [&>.footer-legal]:pt-0"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'directory'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter py-section">
      <div class="footer-top flex flex-wrap items-center justify-between gap-item border-b border-border pb-container-lg">
        <?= $brand_html; ?>
        <?php // #top is the top of the page in every browser. ?>
        <?php component('button', [
          'label'   => 'Back to Top',
          'href'    => '#top',
          'variant' => 'secondary',
          'icon'    => 'arrow-up',
          'class'   => 'footer-back',
        ]); ?>
      </div>
      <div class="footer-main mt-section"><?= $groups_html($directory_groups, 'sm:grid-cols-4'); ?></div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'action'): ?>
    <?php ob_start(); ?>
    <div class="footer-band-inner mx-auto grid w-full max-w-page justify-items-start gap-group px-gutter py-page-y lg:flex lg:items-center lg:justify-between">
      <div class="footer-intro grid gap-related">
        <h2 class="footer-title text-public-title text-balance sm:text-5xl">See it in your room first</h2>
        <p class="footer-text max-w-reading text-lg">Borrow any lamp for 14 days. Keep it, or send it back for free.</p>
      </div>
      <?php component('button', [
        'label'   => 'Borrow a Lamp',
        'href'    => $action_link,
        'variant' => 'dark',
        'size'    => 'lg',
        'class'   => 'footer-action shrink-0',
      ]); ?>
    </div>
    <?php component('glow', [
      'preset'  => 'apricot',
      'content' => ob_get_clean(),
      'class'   => 'footer-band',
    ]); ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter py-section">
      <div class="footer-main grid gap-section lg:grid-cols-2">
        <?= $about_html; ?>
        <?= $groups_html($short_groups, 'sm:grid-cols-3'); ?>
      </div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'shop'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter py-section">
      <ul class="footer-promises grid gap-item border-b border-border pb-section sm:grid-cols-3 sm:gap-group" role="list">
        <?php foreach ($promises as $promise): ?>
          <li class="footer-promise flex items-start gap-inset">
            <?php component('icon', ['name' => $promise['icon'], 'class' => 'text-strong']); ?>
            <div class="footer-promise-text grid min-w-0 gap-tight">
              <p class="footer-promise-title text-group-title text-strong"><?= e($promise['title']); ?></p>
              <p class="footer-promise-detail"><?= e($promise['text']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="footer-main mt-section grid gap-section lg:grid-cols-3">
        <div class="footer-side grid content-start gap-group">
          <?= $brand_html; ?>
          <?php // data-zones: first digit of the postcode => answer. Ask your own server in a real shop. ?>
          <form class="footer-delivery grid gap-related js-footer-delivery" method="post" data-zones="<?= e(json_encode($delivery_zones)); ?>">
            <div class="footer-delivery-row flex items-start gap-related">
              <?php component('input', [
                'label'      => 'When will my order arrive?',
                'name'       => 'postcode',
                'id'         => 'footer-postcode',
                'required'   => true,
                'hint'       => 'Your postcode, such as 20450.',
                'class'      => 'min-w-0 flex-1',
                'attributes' => [
                  'autocomplete' => 'postal-code',
                  'inputmode'    => 'numeric',
                  'maxlength'    => 5,
                  'pattern'      => '[0-9]{5}',
                  'data-error'   => 'Enter a postcode of 5 digits.',
                ],
              ]); ?>
              <?php component('button', [
                'label'   => 'Check',
                'type'    => 'submit',
                'variant' => 'secondary',
                'class'   => 'footer-delivery-submit mt-7 pointer-coarse:h-control-lg',
              ]); ?>
            </div>
            <p class="footer-delivery-result font-medium text-strong js-footer-delivery-result" role="status"></p>
          </form>
        </div>
        <div class="footer-sitemap lg:col-span-2"><?= $groups_html($link_groups, 'sm:grid-cols-4'); ?></div>
      </div>
      <ul class="footer-payments mt-section flex flex-wrap items-center gap-related" role="list" aria-label="Ways to pay">
        <?php foreach ($payments as $name => $label): ?>
          <li class="footer-payment"><?php component('icon-payment', ['name' => $name, 'label' => $label]); ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="footer-bottom mt-container-lg"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'preferences'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <div class="footer-main grid gap-section lg:grid-cols-2">
        <?= $about_html; ?>
        <?= $groups_html($short_groups, 'sm:grid-cols-3'); ?>
      </div>
      <section class="footer-preferences mt-section rounded-container-lg bg-muted p-container-lg" aria-labelledby="footer-preferences-title">
        <h2 class="footer-preferences-title sr-only" id="footer-preferences-title">Your preferences</h2>
        <div class="footer-preferences-row grid gap-group lg:grid-cols-3">
          <nav class="footer-languages" aria-labelledby="footer-languages-title">
            <h3 class="footer-group-title text-label text-strong" id="footer-languages-title">Language</h3>
            <?php // Links, because each language is a page of its own. Each name is in its own language. ?>
            <ul class="footer-links mt-related flex flex-wrap gap-x-item" role="list">
              <?php foreach ($languages as $code => $language): ?>
                <li class="footer-item">
                  <?php component('link', [
                    'label'      => $language['label'],
                    'href'       => $language['href'],
                    'variant'    => 'standalone',
                    'current'    => $code === 'en',
                    'class'      => 'footer-link inline-block py-tight pointer-coarse:py-row-y-md aria-[current=page]:font-semibold aria-[current=page]:text-strong aria-[current=page]:underline',
                    'attributes' => ['lang' => $code, 'hreflang' => $code],
                  ]); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
          <div class="footer-currency js-footer-currency" data-prices="<?= e(json_encode($free_delivery_prices)); ?>">
            <?php component('select', [
              'label'   => 'Currency',
              'name'    => 'currency',
              'id'      => 'footer-currency',
              'options' => $currencies,
              'value'   => 'USD',
            ]); ?>
            <p class="footer-currency-example mt-related" role="status">
              Free delivery from <span class="footer-currency-price font-medium text-strong js-footer-currency-price">$<?= e($free_delivery_prices['USD']); ?></span>
            </p>
          </div>
          <div class="footer-cookies js-footer-cookies">
            <h3 class="footer-group-title text-label text-strong">Cookies</h3>
            <?php ob_start(); ?>
            <div class="footer-cookies-fields grid gap-item">
              <?php component('switch', [
                'label'    => 'Necessary',
                'name'     => 'necessary',
                'id'       => 'footer-cookies-necessary',
                'checked'  => true,
                'disabled' => true,
                'hint'     => 'Keeps your cart and your sign-in. Always on.',
              ]); ?>
              <?php component('switch', [
                'label' => 'Statistics',
                'name'  => 'statistics',
                'id'    => 'footer-cookies-statistics',
                'hint'  => 'Shows us which pages people use.',
              ]); ?>
              <?php component('switch', [
                'label' => 'Marketing',
                'name'  => 'marketing',
                'id'    => 'footer-cookies-marketing',
                'hint'  => 'Shows our products on other sites.',
              ]); ?>
            </div>
            <?php $cookie_fields = ob_get_clean(); ?>
            <?php component('dialog', [
              'id'      => 'footer-cookies-dialog',
              'title'   => 'Cookie settings',
              'size'    => 'sm',
              'trigger' => ['label' => 'Change Cookies', 'variant' => 'secondary', 'class' => 'footer-cookies-open mt-related'],
              'content' => component_html('form', [
                // Closes the dialog without loading a page. footer.js reads the choice first.
                'method'  => 'dialog',
                'content' => $cookie_fields,
                'actions' => [
                  ['label' => 'Save Choice', 'type' => 'submit'],
                  ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
                ],
                'class'   => 'footer-cookies-form js-footer-cookies-form',
              ]),
            ]); ?>
            <p class="footer-cookies-status mt-related js-footer-cookies-status" role="status">Only necessary cookies are on.</p>
          </div>
        </div>
      </section>
      <div class="footer-bottom mt-section [&>.footer-legal]:border-t-0 [&>.footer-legal]:pt-0"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'location'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <div class="footer-main grid gap-section lg:grid-cols-2 js-footer-location">
        <?php // The drawing is decoration: the directions beside it say the same. Replace it with your own map. ?>
        <div class="footer-map relative min-h-64 overflow-hidden rounded-container-lg bg-media" aria-hidden="true">
          <svg class="footer-map-drawing absolute inset-0 size-full" viewBox="0 0 560 440" preserveAspectRatio="xMidYMid slice" fill="none">
            <path class="stroke-surface" stroke-width="18" d="M-20 90h600M-20 220h600M-20 350h600M110-20v480M280-20v480M440-20v480" />
            <path class="stroke-surface" stroke-width="28" d="M-20 400 580 20" />
            <?php foreach ($travel_ways as $name => $travel_way): ?>
              <path
                class="footer-map-route stroke-primary js-footer-location-part"
                data-travel="<?= e($name); ?>"
                stroke-width="7"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="<?= e($travel_way['path']); ?>"
                <?= attributes(['hidden' => $name !== 'train']); ?>
              />
            <?php endforeach; ?>
            <circle class="fill-inverse stroke-surface" cx="280" cy="220" r="14" stroke-width="5" />
          </svg>
        </div>
        <div class="footer-place grid content-start gap-group">
          <div class="footer-intro">
            <h2 class="footer-title text-public-title text-balance text-strong">Find us on Garden Row</h2>
            <address class="footer-address mt-related text-lg not-italic"><?= e(implode(', ', $shop['address'])); ?></address>
          </div>
          <div class="footer-travel">
            <?php component('radio', [
              'legend'  => 'How do you get here?',
              'name'    => 'travel',
              'id'      => 'footer-travel',
              'variant' => 'segmented',
              'options' => array_map(fn (array $travel_way): string => $travel_way['label'], $travel_ways),
              'value'   => 'train',
            ]); ?>
            <div class="footer-directions mt-inset min-h-12" role="status">
              <?php foreach ($travel_ways as $name => $travel_way): ?>
                <p class="footer-direction leading-content js-footer-location-part" data-travel="<?= e($name); ?>"<?= attributes(['hidden' => $name !== 'train']); ?>>
                  <?= e($travel_way['directions']); ?>
                </p>
              <?php endforeach; ?>
            </div>
          </div>
          <section class="footer-hours" aria-labelledby="footer-hours-title">
            <h3 class="footer-group-title text-group-title text-strong" id="footer-hours-title">Opening hours</h3>
            <dl class="footer-hours-list mt-related divide-y divide-border border-y border-border tabular-nums">
              <?php foreach ($hours as $row): ?>
                <?php $is_today = in_array($today, $row['days'], true); ?>
                <div class="footer-hours-row flex items-center justify-between gap-item py-row-y-md <?= $is_today ? 'font-medium text-strong' : ''; ?>">
                  <dt class="footer-hours-day flex items-center gap-related">
                    <?= e($row['label']); ?>
                    <?php if ($is_today): ?>
                      <?php component('badge', ['label' => 'Today', 'class' => 'footer-badge -my-1']); ?>
                    <?php endif; ?>
                  </dt>
                  <dd class="footer-hours-time"><?= e($row['value']); ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>
          </section>
          <?php component('button', ['label' => 'Get Directions', 'href' => $map_link, 'icon' => 'map-pin', 'class' => 'footer-action justify-self-start']); ?>
        </div>
      </div>
      <div class="footer-bar mt-section grid justify-items-start gap-item border-t border-border py-container-lg lg:flex lg:items-center lg:justify-between">
        <?= $brand_html; ?>
        <?= $row_html($links, 'Footer', 'grid grid-cols-2 sm:flex sm:flex-wrap', 'text-strong', 'max-sm:w-full'); ?>
      </div>
      <?= $legal_html; ?>
    </div>

  <?php elseif ($view === 'support'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <h2 class="footer-title text-public-title text-balance text-strong">Still looking for an answer?</h2>
      <ul class="footer-channels mt-group grid divide-y divide-border rounded-container-lg border border-border lg:grid-cols-3 lg:divide-x lg:divide-y-0" role="list">
        <?php foreach ($channels as $channel): ?>
          <li class="footer-channel grid content-start justify-items-start gap-related p-container-lg">
            <?php component('icon', ['name' => $channel['icon'], 'class' => 'text-strong']); ?>
            <h3 class="footer-channel-title text-card-title text-strong"><?= e($channel['title']); ?></h3>
            <?php if (isset($channel['status'])): ?>
              <?php component('status', ['label' => $channel['status'], 'variant' => 'success']); ?>
            <?php endif; ?>
            <p class="footer-channel-text"><?= e($channel['text']); ?></p>
            <?= $link_html($channel['link'], 'font-medium text-strong underline'); ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="footer-main mt-section grid gap-section lg:grid-cols-2">
        <nav class="footer-questions" aria-labelledby="footer-questions-title">
          <h2 class="footer-group-title text-section-title text-strong" id="footer-questions-title">Common questions</h2>
          <ul class="footer-question-links mt-item divide-y divide-border border-y border-border" role="list">
            <?php foreach ($questions as $question): ?>
              <li class="footer-question">
                <a
                  class="footer-question-link flex items-center justify-between gap-item rounded-item py-row-y-md text-strong underline-offset-4 outline-ring hover:underline focus-visible:outline-2"
                  href="<?= e($question['href']); ?>"
                >
                  <?= e($question['label']); ?>
                  <?php component('icon', ['name' => 'chevron-right', 'size' => 'sm', 'class' => 'text-muted']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <?= $groups_html($short_groups, 'sm:grid-cols-3'); ?>
      </div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'proof'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <div class="footer-proof grid gap-section lg:grid-cols-12">
        <figure class="footer-quote grid content-start gap-group lg:col-span-8">
          <?php component('rating', ['value' => 5, 'value_hidden' => true]); ?>
          <blockquote class="footer-quote-text text-public-title text-pretty text-strong"><?= e('“' . $quote['text'] . '”'); ?></blockquote>
          <figcaption class="footer-quote-person flex items-center gap-inset">
            <?php component('avatar', ['name' => $quote['name'], 'src' => $quote['src'], 'size' => 'lg', 'decorative' => true]); ?>
            <span class="footer-quote-person-text grid">
              <span class="footer-quote-name text-group-title text-strong"><?= e($quote['name']); ?></span>
              <span class="footer-quote-role"><?= e($quote['role']); ?></span>
            </span>
          </figcaption>
        </figure>
        <ul class="footer-stats grid grid-cols-2 content-start gap-group lg:col-span-4" role="list">
          <?php foreach ($stats as $stat): ?>
            <li class="footer-stat border-t border-border pt-item"><?php component('stat', $stat); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-main mt-section grid gap-section border-t border-border pt-section lg:grid-cols-2">
        <?= $about_html; ?>
        <?= $groups_html($short_groups, 'sm:grid-cols-3'); ?>
      </div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'updates'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <div class="footer-updates grid gap-section lg:grid-cols-12">
        <section class="footer-articles lg:col-span-7" aria-labelledby="footer-articles-title">
          <h2 class="footer-title text-section-title text-strong" id="footer-articles-title">From the journal</h2>
          <ul class="footer-article-list mt-item grid gap-group sm:grid-cols-2" role="list">
            <?php foreach ($articles as $article): ?>
              <li class="footer-article relative grid content-start gap-related">
                <img
                  class="footer-article-picture aspect-3/2 w-full rounded-container bg-media object-cover"
                  src="<?= e(asset('samples/homeware/' . $article['picture'])); ?>"
                  alt=""
                  loading="lazy"
                >
                <h3 class="footer-article-title text-content-title text-pretty text-strong">
                  <?php // The link covers the whole article, picture included. ?>
                  <a
                    class="footer-article-link underline-offset-4 after:absolute after:inset-0 after:rounded-container after:outline-ring hover:underline focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-4"
                    href="<?= e($article['href']); ?>"
                  ><?= e($article['title']); ?></a>
                </h3>
                <p class="footer-article-meta"><?= e($article['meta']); ?></p>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
        <section class="footer-newsletter grid content-start gap-item lg:col-span-5" aria-labelledby="footer-newsletter-title">
          <h2 class="footer-title text-section-title text-strong" id="footer-newsletter-title">Get the next one by email</h2>
          <?= $newsletter_html; ?>
        </section>
      </div>
      <nav class="footer-topics mt-section" aria-labelledby="footer-topics-title">
        <h2 class="footer-group-title text-group-title text-strong" id="footer-topics-title">Topics</h2>
        <ul class="footer-topic-list mt-related flex flex-wrap gap-related" role="list">
          <?php foreach ($topics as $topic): ?>
            <li class="footer-topic">
              <?php component('button', [
                'label'   => $topic['label'],
                'count'   => $topic['count'],
                'href'    => $topic['href'],
                'variant' => 'secondary',
                'shape'   => 'pill',
                'class'   => 'footer-topic-link pointer-coarse:h-control-lg',
              ]); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="footer-bar mt-section grid justify-items-start gap-item border-t border-border py-container-lg lg:flex lg:items-center lg:justify-between">
        <?= $brand_html; ?>
        <?= $row_html($links, 'Footer', 'grid grid-cols-2 sm:flex sm:flex-wrap', 'text-strong', 'max-sm:w-full'); ?>
      </div>
      <?= $legal_html; ?>
    </div>

  <?php elseif ($view === 'compliance'): ?>
    <div class="footer-notice border-b border-warning-border bg-warning-subtle text-warning">
      <div class="footer-notice-inner mx-auto flex w-full max-w-page items-start gap-inset px-gutter py-container-lg">
        <?php component('icon', ['name' => 'triangle-alert']); ?>
        <div class="footer-notice-content min-w-0">
          <h2 class="footer-notice-title text-group-title text-warning-strong"><?= e($notice['title']); ?></h2>
          <p class="footer-notice-text mt-tight max-w-reading leading-content"><?= e($notice['text']); ?></p>
          <?= $link_html($notice['link'], 'font-medium text-warning-strong underline'); ?>
        </div>
      </div>
    </div>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter py-section">
      <div class="footer-main grid gap-section lg:grid-cols-2">
        <?= $about_html; ?>
        <?= $groups_html($short_groups, 'sm:grid-cols-3'); ?>
      </div>
      <div class="footer-records mt-section grid gap-section border-t border-border pt-section lg:grid-cols-2">
        <section class="footer-company" aria-labelledby="footer-company-title">
          <h2 class="footer-group-title text-section-title text-strong" id="footer-company-title">Company details</h2>
          <?php component('data-list', ['items' => $records, 'divided' => true, 'class' => 'footer-company-list mt-item']); ?>
        </section>
        <section class="footer-disclosures" aria-labelledby="footer-disclosures-title">
          <h2 class="footer-group-title text-section-title text-strong" id="footer-disclosures-title">Your rights</h2>
          <?php component('accordion', ['id' => 'footer-disclosures', 'items' => $disclosures, 'class' => 'footer-disclosure-list mt-related']); ?>
        </section>
      </div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>

  <?php elseif ($view === 'app'): ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter py-section">
      <section class="footer-app grid items-center gap-group rounded-container-lg bg-muted p-container-lg sm:flex sm:justify-between lg:p-container-xl" aria-labelledby="footer-app-title">
        <div class="footer-app-content grid justify-items-start gap-item">
          <h2 class="footer-title max-w-medium text-public-title text-balance text-strong" id="footer-app-title">Try a lamp in your room with the app</h2>
          <p class="footer-text max-w-narrow text-lg text-pretty">Point your phone at a table, and see the lamp on it in its real size.</p>
          <?php component('rating', ['value' => 4.8, 'count' => '2,140 ratings']); ?>
          <div class="footer-app-stores flex flex-wrap gap-related">
            <?php foreach ($stores as $store): ?>
              <?php component('button', $store + ['variant' => 'dark', 'size' => 'lg', 'icon' => 'download']); ?>
            <?php endforeach; ?>
          </div>
          <p class="footer-app-note">Free, for iOS 17 and Android 12 or later.</p>
        </div>
        <?php // Only for a screen beside the phone: on the phone itself, the buttons are enough. ?>
        <figure class="footer-app-code grid shrink-0 justify-items-center gap-related max-sm:hidden">
          <img
            class="footer-app-code-picture size-40 rounded-container border border-border bg-surface"
            src="<?= e(asset('samples/homeware/app-qr.svg')); ?>"
            alt="QR code that opens example.com/app"
            loading="lazy"
          >
          <figcaption class="footer-app-code-caption">Scan to install</figcaption>
        </figure>
      </section>
      <div class="footer-main mt-section grid gap-section lg:grid-cols-12 lg:gap-group">
        <div class="footer-side lg:col-span-4"><?= $about_html; ?></div>
        <div class="footer-sitemap lg:col-span-8"><?= $groups_html($link_groups, 'sm:grid-cols-4'); ?></div>
      </div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>

  <?php else: ?>
    <div class="footer-inner mx-auto w-full max-w-page px-gutter pt-page-y pb-section">
      <section class="footer-newsletter grid gap-group lg:grid-cols-2 lg:gap-section" aria-labelledby="footer-newsletter-title">
        <div class="footer-intro grid content-start gap-related">
          <h2 class="footer-title max-w-narrow text-page-title text-balance text-strong" id="footer-newsletter-title">One letter a month from the workshop</h2>
          <p class="footer-text max-w-narrow leading-content">New pieces before they reach the shop, and how they were made.</p>
        </div>
        <?= $newsletter_html; ?>
      </section>
      <div class="footer-main mt-section grid gap-section border-t border-border pt-section lg:grid-cols-12 lg:gap-group">
        <div class="footer-side lg:col-span-4"><?= $about_html; ?></div>
        <div class="footer-sitemap lg:col-span-8"><?= $groups_html($link_groups, 'sm:grid-cols-4'); ?></div>
      </div>
      <div class="footer-bottom mt-section"><?= $legal_html; ?></div>
    </div>
  <?php endif; ?>
</footer>
