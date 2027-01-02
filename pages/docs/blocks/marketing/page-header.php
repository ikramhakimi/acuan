<?php
/**
 * Block:     page-header
 * Purpose:   Names a public page and leaves room for its content in the first screen.
 * Structure: Breadcrumb, then one title. The preview has a hidden h1. On a real page, change the title to h1.
 *            simple:   title and one sentence.
 *            split:    very large title with a picture, beside a list of services. The picture follows the list.
 *            cover:    title on the empty wall of a wide picture.
 *            people:   very large title, with the team standing in front of it. Each person links to their place below.
 *            contact:  when the shop is open, the best way to reach it now, and its hours. Light by day, dark when closed.
 *            category: one product per category on a shelf. Color shows the current category.
 *            room:     one room at a time. The wall, text and action follow the chosen room.
 *            search:   large title and search field on ink, with common questions. The field opens Finder.
 * Data:      Replace the sample links, sample_person() calls, shop details and product counts with your own.
 *            In a shop, pass the current category from the page and link to each category’s listing.
 *            A picture in the room view needs a white or light gray background, because it blends with the wall.
 * Behavior:  The shop status is calculated at render time. The rooms are native radios, so they need no JavaScript.
 *            The search view uses dialog.js and finder.js. No block JavaScript is needed.
 */

// simple, split, cover, people, contact, category, room or search.
$view = $view ?? 'simple';

// Sample pages for Northside Home. The people and category links open other examples in this preview.
$preview = url('docs/blocks/marketing/page-header/preview');
$titles  = [
  'simple'   => 'Open positions',
  'split'    => 'Services',
  'cover'    => 'About Northside Home',
  'people'   => 'Our team',
  'contact'  => 'Contact us',
  'category' => 'Our products',
  'room'     => 'Shop by room',
  'search'   => 'How can we help?',
];
$intro   = 'We’re hiring a lighting designer and a part-time assistant for our Garden Row showroom.';
$service = [
  'text'  => 'We can plan the lighting in your room, put up shelves or repair a lamp you’ve had for years.',
  'label' => 'See Services and Prices',
  'href'  => url('docs/blocks/marketing/services/preview?view=menu'),
];
$cover   = asset('samples/homeware/evening-room.webp');
$team    = [
  // role, then the height of the picture: people are not equally tall.
  'zainuddin' => ['Founder', 96],
  'aisyah'    => ['Showroom manager', 92],
  'ryan'      => ['Product designer', 104],
  'abena'     => ['Customer care', 94],
  'callum'    => ['Lamp repairs', 106],
  'mei_ling'  => ['Lighting designer', 90],
  'harpreet'  => ['Deliveries', 102],
];
$team_text  = 'We plan, pack, deliver and repair everything we sell. Ask for any of us by name.';
$team_color = '#b9c8da';
$careers = ['label' => 'See open positions', 'href' => $preview . '?view=simple'];

// Split. The price is the lowest one. Each picture is a cut-out, so it needs no box.
$services = [
  'setup'    => ['label' => 'Shelf fitting', 'price' => 'From $60', 'picture' => 'service-setup'],
  'repair'   => ['label' => 'Lamp repair', 'price' => 'From $28', 'picture' => 'service-repair'],
  'delivery' => ['label' => 'Lamp setup', 'price' => 'From $25', 'picture' => 'service-delivery'],
];
// The first picture shows until someone points at another service. Tailwind needs each class written out.
$service_shown = [
  'setup'    => 'group-has-[[data-service=repair]:is(:hover,:focus-visible)]/split:opacity-0 group-has-[[data-service=delivery]:is(:hover,:focus-visible)]/split:opacity-0',
  'repair'   => 'opacity-0 group-has-[[data-service=repair]:is(:hover,:focus-visible)]/split:opacity-100',
  'delivery' => 'opacity-0 group-has-[[data-service=delivery]:is(:hover,:focus-visible)]/split:opacity-100',
];

// Contact. Each row covers whole days, numbered from Monday. Times are local, in 24-hour HH:MM format.
$shop  = [
  'phone'     => '+1 555 014 2020',
  'email'     => 'hello@example.com',
  'address'   => '14 Garden Row, Northside 20450',
  'time_zone' => 'Asia/Kuala_Lumpur',
  'time_note' => 'All times are local to Kuala Lumpur.',
];
$hours = [
  ['label' => 'Monday to Friday', 'days' => [1, 2, 3, 4, 5], 'open' => '10:00', 'close' => '19:00'],
  ['label' => 'Saturday', 'days' => [6], 'open' => '10:00', 'close' => '17:00'],
  ['label' => 'Sunday', 'days' => [7]],
];

// Category, from the lowest product to the tallest, so they rise beside the title. All pictures are white cut-outs, and
// color paints them. width is the width of the picture, and drop the empty space below the product, which hangs below the
// shelf. Both are percentages of a column.
$categories = [
  'tableware' => ['label' => 'Tableware', 'picture' => 'deep-bowl', 'count' => 2, 'color' => '#8fa3bd', 'width' => 106, 'drop' => 29],
  'stools'    => ['label' => 'Stools', 'picture' => 'round-stool', 'count' => 1, 'color' => '#a8ba9a', 'width' => 130, 'drop' => 27],
  'storage'   => ['label' => 'Storage', 'picture' => 'storage-canister', 'count' => 1, 'color' => '#dfb965', 'width' => 118, 'drop' => 15],
  'vases'     => ['label' => 'Vases', 'picture' => 'rounded-vase', 'count' => 1, 'color' => '#b0a3cb', 'width' => 138, 'drop' => 23],
  'lamps'     => ['label' => 'Lamps', 'picture' => 'dome-table-lamp', 'count' => 2, 'color' => '#d99f80', 'width' => 164, 'drop' => 23],
  'sets'      => ['label' => 'Sets', 'picture' => 'stool-stack', 'count' => 1, 'color' => '#db9a94', 'width' => 152, 'drop' => 11],
];
$wall       = '#ece7df';

// Room. width is the width of the picture in rem, and drop the part of its floor below the edge, in percent. wall is the
// gray of the wall in the picture, from 0 to 1. The lightest corner of the picture gives the right number.
$rooms      = [
  'living'  => ['label' => 'Living room', 'text' => 'Low light beside a deep sofa.', 'count' => 24, 'color' => '#edcfbf', 'width' => 50, 'drop' => 10, 'wall' => 0.941],
  'bedroom' => ['label' => 'Bedroom', 'text' => 'A lamp you can reach from the pillow.', 'count' => 16, 'color' => '#c9d6c1', 'width' => 46, 'drop' => 10, 'wall' => 0.914],
  'kitchen' => ['label' => 'Kitchen', 'text' => 'Mugs out, everything else away.', 'count' => 31, 'color' => '#ead9b8', 'width' => 35, 'drop' => 4, 'wall' => 0.926],
  'dining'  => ['label' => 'Dining room', 'text' => 'A round table, and stools that fit under it.', 'count' => 18, 'color' => '#d8d2e4', 'width' => 46, 'drop' => 10, 'wall' => 0.937],
  'entry'   => ['label' => 'Hall', 'text' => 'A mirror, a light and a place for your keys.', 'count' => 9, 'color' => '#c3ccda', 'width' => 36, 'drop' => 6, 'wall' => 0.929],
  'reading' => ['label' => 'Reading corner', 'text' => 'One good chair, turned to the window.', 'count' => 12, 'color' => '#c3d9d5', 'width' => 50, 'drop' => 10, 'wall' => 0.933],
];
$rooms_href = url('docs/blocks/ecommerce/product-listing/preview');
// Shows the color, picture and text of the checked room. Tailwind needs each class written out.
$room_shown = [
  'living'  => 'group-has-[[value=living]:checked]/rooms:visible group-has-[[value=living]:checked]/rooms:opacity-100',
  'bedroom' => 'group-has-[[value=bedroom]:checked]/rooms:visible group-has-[[value=bedroom]:checked]/rooms:opacity-100',
  'kitchen' => 'group-has-[[value=kitchen]:checked]/rooms:visible group-has-[[value=kitchen]:checked]/rooms:opacity-100',
  'dining'  => 'group-has-[[value=dining]:checked]/rooms:visible group-has-[[value=dining]:checked]/rooms:opacity-100',
  'entry'   => 'group-has-[[value=entry]:checked]/rooms:visible group-has-[[value=entry]:checked]/rooms:opacity-100',
  'reading' => 'group-has-[[value=reading]:checked]/rooms:visible group-has-[[value=reading]:checked]/rooms:opacity-100',
];

// Search. The questions are links, so they work before anyone types. keywords are other words people use.
$help_href = url('docs/blocks/marketing/faq/preview') . '?view=topics';
$questions = [
  ['label' => 'Where is my order?', 'icon' => 'truck', 'href' => $help_href, 'keywords' => 'parcel tracking delivery late'],
  ['label' => 'How do I return something?', 'icon' => 'undo-2', 'href' => $help_href, 'keywords' => 'refund exchange money back'],
  ['label' => 'Can you repair my lamp?', 'icon' => 'refresh-cw', 'href' => $help_href, 'keywords' => 'broken flickering cable switch warranty'],
  ['label' => 'Can I change my order?', 'icon' => 'pencil', 'href' => $help_href, 'keywords' => 'address color size cancel'],
];
$topics    = [
  ['label' => 'Services and prices', 'icon' => 'tag', 'href' => $service['href'], 'keywords' => 'cost fitting plan'],
  ['label' => 'Opening hours', 'icon' => 'clock', 'href' => $preview . '?view=contact', 'keywords' => 'open closed sunday'],
  ['label' => 'Find the showroom', 'icon' => 'map-pin', 'href' => $preview . '?view=contact', 'keywords' => 'address map store'],
  ['label' => 'Call or email us', 'icon' => 'phone', 'href' => $preview . '?view=contact', 'keywords' => 'contact number'],
];

$title = $titles[$view];
$trail = [['label' => 'Home', 'href' => url()]];
if ($view === 'simple') {
  $trail[] = ['label' => $titles['people'], 'href' => $preview . '?view=people'];
}
if ($view === 'people') {
  $trail[] = ['label' => $titles['cover'], 'href' => $preview . '?view=cover'];
}
if ($view === 'category') {
  $current = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';
  $count   = array_sum(array_column($categories, 'count'));
  if (isset($categories[$current])) {
    $trail[] = ['label' => $title, 'href' => $preview . '?view=category'];
    $title   = $categories[$current]['label'];
    $count   = $categories[$current]['count'];
    $wall    = 'color-mix(in oklab, ' . $categories[$current]['color'] . ' 35%, white)';
  }
}
$trail[] = ['label' => ['room' => 'Rooms', 'search' => 'Help'][$view] ?? $title];

if ($view === 'contact') {
  $now = new DateTimeImmutable('now', new DateTimeZone($shop['time_zone']));
  // For this preview only: ?at=2027-01-03T12:00 shows the page at another time. Remove it on a real page.
  if (is_string($_GET['at'] ?? null) && preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d$/', $_GET['at'])) {
    $now = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $_GET['at'], $now->getTimezone()) ?: $now;
  }
  $today   = (int) $now->format('N');
  $time    = $now->format('H:i');
  $is_open = false;
  $status  = 'Closed';
  // Looks from today to the same day next week, and stops at the first time that the shop is or will be open.
  foreach (range(0, 7) as $offset) {
    $date = $now->modify('+' . $offset . ' days');
    $day  = (int) $date->format('N');
    $rows = array_filter($hours, fn ($row) => in_array($day, $row['days'], true) && isset($row['open'], $row['close']));
    $row  = reset($rows);
    if ($row === false || ($offset === 0 && $time >= $row['close'])) {
      continue;
    }
    $is_open = $offset === 0 && $time >= $row['open'];
    $when    = ['today', 'tomorrow'][$offset] ?? $date->format('l');
    $status  = $is_open ? 'Open until ' . $row['close'] : 'Opens ' . $when . ' at ' . $row['open'];
    break;
  }
  // By phone while someone is there to answer, and by email otherwise.
  $contacts = [
    ['text' => 'Call us', 'label' => $shop['phone'], 'href' => 'tel:' . preg_replace('/[^+0-9]/', '', $shop['phone'])],
    ['text' => 'Email us', 'label' => $shop['email'], 'href' => 'mailto:' . $shop['email']],
  ];
  $contacts = $is_open ? $contacts : array_reverse($contacts);
  $map_href = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($shop['address']);
}

$title_classes = 'page-header-title text-public-title text-balance wrap-anywhere text-strong sm:text-5xl';
// Larger than the type scale from sm, because these titles are part of the picture.
$large_classes = 'page-header-title text-5xl font-semibold tracking-tight text-balance wrap-anywhere sm:text-[clamp(3rem,6vw,5rem)] sm:leading-none';

// On a dark color, the usual text roles turn light.
$ink_classes = 'text-on-ink-body [--color-ring:var(--text-color-on-ink)] [--text-color-muted:var(--text-color-on-ink-muted)] [--text-color-strong:var(--text-color-on-ink)]';

// These views have a color from edge to edge. The others stand on the page.
$scene_classes = [
  'category' => 'forced-color-adjust-none',
  'people'   => 'forced-color-adjust-none',
  'room'     => 'group/rooms',
  'search'   => 'bg-ink ' . $ink_classes,
  'contact'  => 'forced-color-adjust-none ' . (($is_open ?? true) ? '' : $ink_classes),
];
// The dark color is the one of the wall in the evening picture.
$scene_colors  = ['category' => $wall, 'people' => $team_color, 'contact' => ($is_open ?? true) ? '#f2dfb6' : '#0c141e'];
?>
<header
  class="<?= e(class_names('page-header-block relative isolate w-full overflow-x-clip text-base text-body', $scene_classes[$view] ?? '')); ?>"
  <?= attributes(['style' => isset($scene_colors[$view]) ? 'background-color: ' . $scene_colors[$view] : '']); ?>
>
  <div class="<?= e(class_names('page-header-inner mx-auto grid w-full max-w-page grid-cols-1 gap-group px-gutter pt-section', $view === 'people' ? '' : 'pb-section')); ?>">
  <?php // Let long parent links wrap while the current page keeps the Breadcrumb truncation. ?>
  <?php component('breadcrumb', [
    'items' => $trail,
    'class' => 'page-header-breadcrumb [&_.breadcrumb-list]:flex-wrap [&_.breadcrumb-list]:gap-y-group
      [&_.breadcrumb-item:last-child]:grow [&_.breadcrumb-item:last-child]:basis-20
      [&_.breadcrumb-item]:max-w-full [&_.link]:wrap-anywhere pointer-coarse:[&_.link]:leading-5',
  ]); ?>

  <?php if ($view === 'simple'): ?>
    <div class="page-header-heading grid max-w-reading gap-related">
      <h2 class="<?= e($title_classes); ?>"><?= e($title); ?></h2>
      <p class="page-header-description text-lg text-pretty"><?= e($intro); ?></p>
    </div>

  <?php elseif ($view === 'split'): ?>
    <div class="page-header-split group/split grid grid-cols-1 gap-group lg:grid-cols-12">
      <div class="page-header-heading grid content-start lg:col-span-7">
        <h2 class="page-header-title text-[clamp(4rem,12vw,9.5rem)] leading-[0.85] font-semibold tracking-tighter wrap-anywhere
          text-strong lg:-ml-1.5">
          <?= e($title); ?>
        </h2>
        <?php // On a phone each service has its picture in the list instead. ?>
        <div class="page-header-pictures relative h-64 max-lg:hidden" aria-hidden="true">
          <?php foreach ($services as $name => $item): ?>
            <img
              class="<?= e('page-header-picture absolute top-1/2 left-1/2 w-96 max-w-none -translate-1/2 transition-opacity duration-slow ease-move motion-reduce:transition-none ' . $service_shown[$name]); ?>"
              src="<?= e(asset('samples/homeware/' . $item['picture'] . '.webp')); ?>"
              alt=""
              width="1024"
              height="1024"
            >
          <?php endforeach; ?>
        </div>
      </div>
      <div class="page-header-content grid content-between justify-items-start gap-group lg:col-span-5">
        <p class="page-header-description max-w-narrow text-lg text-pretty sm:text-xl"><?= e($service['text']); ?></p>
        <ul class="page-header-services w-full divide-y divide-field border-y border-field" role="list">
          <?php foreach ($services as $name => $item): ?>
            <li class="page-header-service">
              <a
                class="page-header-service-link group/service flex items-center gap-item rounded-item py-row-y-md text-strong
                  outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 lg:py-row-y-lg"
                href="<?= e($service['href']); ?>"
                data-service="<?= e($name); ?>"
              >
                <img
                  class="page-header-service-picture size-14 shrink-0 lg:hidden"
                  src="<?= e(asset('samples/homeware/' . $item['picture'] . '.webp')); ?>"
                  alt=""
                  width="1024"
                  height="1024"
                >
                <span class="page-header-service-name min-w-0 flex-1 text-page-title transition-transform duration-normal ease-move
                  group-hover/service:translate-x-related group-focus-visible/service:translate-x-related
                  motion-reduce:transition-none lg:text-public-title"><?= e($item['label']); ?></span>
                <span class="page-header-service-price shrink-0 text-base text-body"><?= e($item['price']); ?></span>
                <?php component('icon', ['name' => 'arrow-right', 'class' => 'page-header-service-icon shrink-0 max-sm:hidden']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php component('button', [
          'label' => $service['label'],
          'href'  => $service['href'],
          'size'  => 'lg',
          'class' => 'page-header-action',
        ]); ?>
      </div>
    </div>

  <?php elseif ($view === 'cover'): ?>
    <?php // The wall above the sofa is empty and dark, so the title needs no shade. Keep that space when you change the picture. ?>
    <div class="page-header-cover relative isolate min-h-64 overflow-hidden rounded-container-lg bg-inverse sm:min-h-104">
      <img
        class="page-header-picture absolute inset-0 -z-10 size-full object-cover object-[50%_88%] sm:object-[50%_70%]"
        src="<?= e($cover); ?>"
        alt=""
        width="1536"
        height="1024"
      >
      <h2 class="<?= e($large_classes . ' p-container-lg text-on-inverse sm:p-section'); ?>"><?= e($title); ?></h2>
    </div>

  <?php elseif ($view === 'people'): ?>
    <div class="page-header-people grid grid-cols-1 gap-group lg:gap-0">
      <div class="page-header-intro grid gap-item lg:grid-cols-12 lg:gap-group">
        <h2 class="page-header-title text-[clamp(4rem,17vw,12.5rem)] leading-[0.85] font-semibold tracking-tighter text-strong
          lg:col-span-9 lg:-ml-2">
          <?= e($title); ?>
        </h2>
        <div class="page-header-content grid max-w-narrow content-start justify-items-start gap-related lg:col-span-3 lg:pt-related">
          <p class="page-header-description text-lg text-pretty text-strong"><?= e($team_text); ?></p>
          <?php component('link', $careers + [
            'class' => 'page-header-careers text-lg font-medium text-strong pointer-coarse:py-2.5',
          ]); ?>
        </div>
      </div>
      <?php // Below lg the row scrolls and each name stands above its person. From lg the heads cover the foot of the title. ?>
      <ul class="page-header-team -mx-gutter flex snap-x scroll-px-gutter items-end gap-item overflow-x-auto px-gutter
        lg:mx-0 lg:-mt-10 lg:grid lg:grid-cols-7 lg:gap-0 lg:overflow-visible lg:px-0" role="list">
        <?php foreach ($team as $key => [$role, $height]): ?>
          <?php $person = sample_person($key, ''); ?>
          <li class="page-header-member relative w-36 shrink-0 snap-start hover:z-1 focus-within:z-1 lg:w-auto">
            <?php // Link to this person in the team list below. ?>
            <a
              class="page-header-person group/person flex flex-col outline-ring after:absolute after:inset-0
                after:rounded-t-container-lg focus-visible:outline-none focus-visible:after:outline-2
                focus-visible:after:-outline-offset-2 focus-visible:after:outline-ring lg:h-60 lg:justify-end"
              href="#page-header-team"
            >
              <span class="page-header-person-text grid text-center lg:absolute lg:bottom-item lg:left-1/2 lg:z-1 lg:w-max
                lg:-translate-x-1/2 lg:rounded-control lg:bg-surface lg:px-inset lg:py-related lg:opacity-0 lg:shadow-popover
                lg:transition-opacity lg:duration-normal lg:group-hover/person:opacity-100
                lg:group-focus-visible/person:opacity-100 lg:motion-reduce:transition-none lg:pointer-coarse:max-w-full
                lg:pointer-coarse:opacity-100">
                <span class="page-header-person-name text-label text-strong"><?= e($person['name']); ?></span>
                <span class="page-header-person-role text-hint text-body"><?= e($role); ?></span>
              </span>
              <?php // Wider than its column, so the shoulders overlap. ?>
              <img
                class="page-header-person-picture pointer-events-none aspect-square w-(--person-height) max-w-none origin-bottom
                  self-center transition-transform duration-normal ease-move group-hover/person:scale-108
                  group-focus-visible/person:scale-108 motion-reduce:transition-none lg:w-[calc(var(--person-height)*1.45)]"
                src="<?= e($person['src']); ?>"
                style="<?= e('--person-height: ' . $height . '%'); ?>"
                alt=""
                width="600"
                height="600"
              >
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

  <?php elseif ($view === 'contact'): ?>
    <div class="page-header-contact grid grid-cols-1">
      <div class="page-header-now relative grid content-between gap-section pb-group lg:min-h-80">
        <?php // The lamp stands on the line above the hours, by day and by night. This part starts at the top of the block,
              // so the edge of the evening picture does not show. Its light is on while the shop is closed. ?>
        <div class="page-header-lamp pointer-events-none absolute -top-21 right-0 bottom-0 -z-10 w-28 overflow-x-visible overflow-y-clip
          sm:w-56 lg:w-80">
          <?php if ($is_open): ?>
            <img
              class="page-header-picture absolute bottom-0 left-1/2 w-44 max-w-none -translate-x-1/2 translate-y-[14%] sm:w-72 lg:w-120"
              src="<?= e(asset('samples/homeware/dome-table-lamp-clay.webp')); ?>"
              alt=""
              width="1200"
              height="1200"
            >
          <?php else: ?>
            <img
              class="page-header-picture absolute bottom-0 left-1/2 w-144 max-w-none -translate-x-[80%] translate-y-[37%]
                mask-x-from-80% sm:w-236 lg:w-396"
              src="<?= e(asset('samples/homeware/evening-lamp.webp')); ?>"
              alt=""
              width="1536"
              height="1024"
            >
          <?php endif; ?>
        </div>
        <div class="page-header-heading grid gap-related lg:max-w-2/3">
          <h2 class="page-header-title text-content-title text-strong"><?= e($title); ?></h2>
          <p class="page-header-status text-5xl font-semibold tracking-tight text-balance text-strong
            sm:text-[clamp(3rem,6vw,5rem)] sm:leading-none"><?= e($status); ?></p>
        </div>
        <ul class="page-header-methods grid justify-items-start gap-item sm:flex sm:items-end sm:gap-section" role="list">
          <?php foreach ($contacts as $index => $contact): ?>
            <li class="page-header-method grid justify-items-start gap-tight">
              <span class="page-header-method-text text-strong"><?= e($contact['text']); ?></span>
              <?php component('link', [
                'label' => $contact['label'],
                'href'  => $contact['href'],
                'class' => 'page-header-link relative text-strong pointer-coarse:after:absolute pointer-coarse:after:-inset-y-3 pointer-coarse:after:inset-x-0 '
                  . ($index === 0 ? 'text-page-title sm:text-public-title' : 'text-lg font-medium'),
              ]); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="page-header-visit grid gap-group border-t border-(--text-color-strong)/25 pt-group lg:grid-cols-12">
        <h3 class="page-header-hours-title sr-only">Opening hours and address</h3>
        <dl class="page-header-schedule grid gap-item tabular-nums sm:grid-cols-3 lg:col-span-8">
          <?php foreach ($hours as $row): ?>
            <?php $is_today = in_array($today, $row['days'], true); ?>
            <div class="page-header-row flex items-baseline justify-between gap-tight sm:grid sm:content-start sm:justify-start">
              <dt class="<?= e('page-header-day ' . ($is_today ? 'font-semibold text-strong' : '')); ?>">
                <?= e($row['label'] . ($is_today ? ' (today)' : '')); ?>
              </dt>
              <dd class="<?= e('page-header-time sm:text-lg ' . ($is_today ? 'font-semibold text-strong' : '')); ?>">
                <?= e(isset($row['open']) ? $row['open'] . ' to ' . $row['close'] : 'Closed'); ?>
              </dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <address class="page-header-address grid content-start justify-items-start gap-tight not-italic lg:col-span-4">
          <?php component('link', [
            'label' => $shop['address'],
            'href'  => $map_href,
            'class' => 'page-header-map relative text-strong pointer-coarse:after:absolute pointer-coarse:after:-inset-y-3 pointer-coarse:after:inset-x-0',
          ]); ?>
          <p class="page-header-zone text-hint"><?= e($shop['time_note']); ?></p>
        </address>
      </div>
    </div>

  <?php elseif ($view === 'category'): ?>
    <div class="page-header-heading grid justify-items-start gap-related lg:max-w-1/2">
      <h2 class="<?= e($large_classes . ' text-strong'); ?>"><?= e($title); ?></h2>
      <p class="page-header-count text-lg"><?= e($count . ($count === 1 ? ' product' : ' products')); ?></p>
    </div>
    <?php // From lg the shelf moves up, so the tall products stand beside the title. ?>
    <nav class="page-header-categories lg:-mt-36" aria-label="Product categories">
      <ul class="page-header-shelf group/shelf grid grid-cols-3 sm:grid-cols-6" role="list">
        <?php foreach (array_keys($categories) as $index => $slug): ?>
          <?php
          $category   = $categories[$slug];
          $picture    = asset('samples/homeware/' . $category['picture'] . '.webp');
          $is_current = $current === $slug;
          // All are painted until one is current. Pointing at one leaves only that one painted.
          $paint      = $current === '' || !isset($categories[$current])
            ? 'group-has-[a:hover]/shelf:opacity-0 group-has-[a:focus-visible]/shelf:opacity-0'
            : ($is_current ? '' : 'opacity-0');
          ?>
          <li class="page-header-item row-span-2 grid grid-rows-subgrid">
            <a
              class="page-header-category group/category relative row-span-2 grid grid-rows-subgrid rounded-container text-center
                outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2"
              href="<?= e($preview . '?view=category&category=' . $slug); ?>"
              <?= attributes(['aria-current' => $is_current ? 'page' : '']); ?>
            >
              <span class="page-header-stage relative flex items-end justify-center pt-item pb-1.5">
                <?php // One board per row, as wide as the page: one row from sm, two on a phone. ?>
                <?php if ($index % 3 === 0): ?>
                  <span class="<?= e(class_names('page-header-board pointer-events-none absolute top-full -left-gutter -z-10 -mt-inset h-12 w-screen sm:left-1/2 sm:-ml-[50vw] sm:w-[200vw]', $index === 0 ? '' : 'sm:hidden')); ?>">
                    <span class="page-header-board-top block h-3 bg-white/55"></span>
                    <span class="page-header-board-front block h-2.5 bg-white"></span>
                    <span class="page-header-board-shadow block h-6 bg-linear-to-b from-black/12 to-transparent"></span>
                  </span>
                <?php endif; ?>
                <span
                  class="page-header-product relative -mt-[20%] mb-[calc(var(--product-drop)*0.8)] sm:-mt-[27%] sm:mb-(--product-drop) block w-[calc(var(--product-width)*0.8)] shrink-0 sm:w-(--product-width) transition-transform duration-slow
                    ease-move group-hover/category:-translate-y-2 group-focus-visible/category:-translate-y-2
                    motion-reduce:transition-none"
                  style="<?= e('--product-width: ' . $category['width'] . '%; --product-drop: -' . $category['drop'] . '%'); ?>"
                >
                  <img class="page-header-picture w-full" src="<?= e($picture); ?>" alt="" width="1200" height="1200">
                  <span
                    class="<?= e('page-header-paint absolute inset-0 mask-size-[100%_100%] mix-blend-multiply transition-opacity duration-slow ease-move group-hover/category:opacity-100! group-focus-visible/category:opacity-100! motion-reduce:transition-none ' . $paint); ?>"
                    style="<?= e('background-color: ' . $category['color'] . '; mask-image: url("' . $picture . '")'); ?>"
                  ></span>
                </span>
              </span>
              <span class="page-header-label relative grid justify-items-center gap-tight px-tight pt-group pb-related text-strong">
                <span class="page-header-name text-card-title wrap-anywhere underline-offset-4 group-hover/category:underline
                  group-aria-[current=page]/category:underline"><?= e($category['label']); ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

  <?php elseif ($view === 'room'): ?>
    <?php foreach ($rooms as $name => $room): ?>
      <div
        class="<?= e('page-header-wall absolute inset-0 -z-20 opacity-0 transition-opacity duration-slow ease-move forced-color-adjust-none motion-reduce:transition-none ' . $room_shown[$name]); ?>"
        style="background-color: <?= e($room['color']); ?>"
        aria-hidden="true"
      ></div>
    <?php endforeach; ?>
    <div class="page-header-room grid grid-cols-1 content-between gap-group text-strong lg:min-h-96">
      <div class="page-header-heading relative z-1 grid gap-item lg:max-w-medium">
        <h2 class="<?= e($large_classes); ?>"><?= e($title); ?></h2>
        <div class="page-header-room-texts grid">
          <?php foreach ($rooms as $name => $room): ?>
            <div class="<?= e('page-header-room-text invisible col-start-1 row-start-1 grid justify-items-start gap-item opacity-0 transition-[opacity,visibility] duration-slow ease-move motion-reduce:transition-none ' . $room_shown[$name]); ?>">
              <p class="page-header-description text-xl text-pretty"><?= e($room['text']); ?></p>
              <?php component('button', [
                'label'         => 'See ' . $room['count'] . ' Products',
                'href'          => $rooms_href,
                'variant'       => 'dark',
                'size'          => 'lg',
                'icon'          => 'arrow-right',
                'icon_position' => 'end',
                'class'         => 'page-header-action',
                'attributes'    => ['aria-label' => 'See ' . $room['count'] . ' Products: ' . $room['label']],
              ]); ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php // The furniture is whiter than its wall, so each picture shows twice. First its wall turns white and is multiplied
            // away, which leaves shadows and colors. Then its wall turns black and is screened away, which leaves white.
            // Do not give these parts a z-index: the pictures could no longer blend with the wall behind them. ?>
      <div class="page-header-room-pictures relative -mx-gutter h-52 overflow-hidden sm:h-72 lg:absolute lg:inset-0 lg:mx-auto lg:h-auto lg:max-w-wide lg:overflow-y-clip lg:overflow-x-visible">
        <?php foreach ($rooms as $name => $room): ?>
          <?php
          $layers = [
            'mix-blend-multiply' => 'brightness(' . round(1 / $room['wall'], 3) . ')',
            'mix-blend-screen'   => 'grayscale(1) brightness(' . round(0.452 / $room['wall'], 3) . ') contrast(12.5)',
          ];
          ?>
          <?php foreach ($layers as $blend_class => $filter): ?>
            <img
              class="<?= e('page-header-room-picture invisible absolute right-1/2 bottom-0 h-auto w-[calc(var(--room-width)*0.45)] max-w-none mask-b-from-88% mask-b-to-95% mask-x-from-84% mask-x-to-99% translate-x-1/2 translate-y-(--room-drop) opacity-0 transition-[opacity,visibility] duration-slow ease-move motion-reduce:transition-none sm:w-[calc(var(--room-width)*0.65)] lg:right-0 lg:w-[calc(var(--room-width)*0.85)] lg:translate-x-0 xl:w-(--room-width) ' . $blend_class . ' ' . $room_shown[$name]); ?>"
              style="<?= e('--room-width: ' . $room['width'] . 'rem; --room-drop: ' . $room['drop'] . '%; filter: ' . $filter); ?>"
              src="<?= e(asset('samples/homeware/room-' . $name . '.webp')); ?>"
              alt=""
              width="1024"
              height="1536"
            >
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>
      <fieldset class="page-header-rooms relative z-1 min-w-0">
        <legend class="page-header-rooms-legend sr-only">Room</legend>
        <div class="page-header-rooms-list flex flex-wrap gap-related">
          <?php foreach ($rooms as $name => $room): ?>
            <label class="page-header-room-choice flex h-control-md cursor-pointer items-center rounded-full bg-surface/70 px-control-x-md
              text-label outline-ring transition-colors duration-fast hover:bg-surface has-checked:bg-inverse
              has-checked:text-on-inverse has-focus-visible:outline-2 has-focus-visible:outline-offset-2
              motion-reduce:transition-none pointer-coarse:h-control-lg">
              <input
                class="page-header-room-control sr-only"
                type="radio"
                name="page-header-room"
                value="<?= e($name); ?>"
                <?= $name === array_key_first($rooms) ? 'checked' : ''; ?>
              >
              <?= e($room['label']); ?>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
    </div>

  <?php elseif ($view === 'search'): ?>
    <?php component('texture', ['pattern' => 'contour', 'color' => 'white', 'fade' => 'top', 'strength' => 12, 'class' => 'page-header-texture']); ?>
    <div class="page-header-search relative grid grid-cols-1 gap-group">
      <h2 class="<?= e($large_classes . ' text-strong max-sm:max-w-1/2 sm:max-w-2/3'); ?>"><?= e($title); ?></h2>
      <?php // The field and its dialog are light, so they take the usual text colors back from the ink. ?>
      <div class="page-header-finder relative [--color-ring:var(--color-primary)] [--text-color-muted:var(--text-color-neutral-muted)]
        [--text-color-strong:var(--text-color-neutral-strong)]">
        <?php // A lamp in parts, standing on the field. The file has empty space around it, which the translate removes. ?>
        <img
          class="page-header-picture pointer-events-none absolute right-0 bottom-full w-44 max-w-none translate-x-[8%]
            translate-y-[36.5%] sm:w-72 lg:w-120"
          src="<?= e(asset('samples/homeware/service-repair.webp')); ?>"
          alt=""
          width="1024"
          height="1024"
        >
        <?php component('finder', [
          'id'          => 'page-header-finder',
          'label'       => 'Search help',
          'placeholder' => 'Search orders, returns, repairs…',
          'variant'     => 'field',
          'shortcut'    => true,
          'popular'     => ['Delivery', 'Refund', 'Repair'],
          'class'       => 'page-header-field relative h-16! outline-(--text-color-on-ink)! gap-inset! rounded-container-lg! px-container-md! text-xl! sm:h-20! sm:px-container-lg! sm:text-2xl!',
          'groups'      => [
            ['title' => 'Questions', 'items' => $questions],
            ['title' => 'Pages', 'items' => $topics],
          ],
        ]); ?>
      </div>
      <div class="page-header-common grid gap-related lg:flex lg:items-baseline lg:gap-group">
        <h3 class="page-header-common-title shrink-0 text-group-title text-strong">Asked most</h3>
        <ul class="page-header-questions flex flex-wrap gap-x-group gap-y-related" role="list">
          <?php foreach ($questions as $question): ?>
            <li class="page-header-question">
              <?php component('link', [
                'label' => $question['label'],
                'href'  => $question['href'],
                'class' => 'page-header-question-link inline-block text-strong pointer-coarse:py-row-y-md',
              ]); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>
  </div>
</header>
