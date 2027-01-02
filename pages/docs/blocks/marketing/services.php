<?php
/**
 * Block:     services
 * Purpose:   Shows the work you do for people, with what each service costs or includes, and a way to book it.
 * Structure: menu:   Section > title and adviser, beside a panel with a tab per group and a row per service. On a
 *                    phone, the adviser comes last.
 *            panels: Section > title, then a row of colored panels. The open one is wide and shows its service. On a
 *                    phone, the panels are stacked.
 *            tabs:   Section > title, then one panel with a tab per service: picture beside price and what is included.
 *            rows:   Section > title, then a ruled row per service. The whole row is one link.
 *            slider: Section > carousel of service cards, and a bar for the place in the row.
 *            grid:   Section > title, then small cards with a picture, and a last tile for everything else.
 *            before-after: Section > title, then a tab per project: two pictures with a divider, beside the facts.
 *            index:  Section > dark panel with the services in large type. From lg, a picture follows the chosen one.
 *            sectors: Section > title, then a tall picture per type of customer, with a number that is true.
 *            fan:    Section > title, three overlapping pictures that are links, and one action.
 * Data:      $view and $headers, one title and text per view. The data of each view is under a comment with its name.
 *            person is a key of the sample people: replace sample_person() with your own name and picture. Delete what
 *            you do not use.
 * Behavior:  services.js, beside this file, opens the panels, moves the bar of the slider and changes the picture of the
 *            index. Load it in scripts/app.js. The tabs use tabs.js, the slider carousel.js and the divider
 *            comparison.js. The other views need no JavaScript.
 */

// menu, panels, tabs, rows, slider, grid, before-after, index, sectors or fan.
$view = $view ?? 'menu';

// Sample content. Replace it with your own, and use only prices and times that are true.
$headers = [
  'menu'         => [
    'title' => 'Every service, with its price',
    'text'  => 'Book what you need. You pay after the work is done, and the price does not change.',
  ],
  'panels'       => [
    'title' => 'Help for every room',
    'text'  => 'One person plans it, brings it and puts it up.',
  ],
  'tabs'         => [
    'title' => 'We stay after the sale',
    'text'  => 'Four ways we help, from the day it arrives to the day it needs a new part.',
  ],
  'rows'         => [
    'title' => 'What we can do for your home',
    'text'  => 'Each service starts with a short call, so you know the price before anyone visits.',
  ],
  'slider'       => [
    'title' => 'More than a shop',
    'text'  => '',
  ],
  'grid'         => [
    'title' => 'Small jobs, done well',
    'text'  => 'Eight things we do every week. Most take less than an hour.',
  ],
  'before-after' => [
    'title' => 'See what changes',
    'text'  => 'Two projects from last year. Drag the handle to compare them.',
  ],
  'index'        => [
    'title' => 'What we do',
    'text'  => 'Five services, one team.',
  ],
  'sectors'      => [
    'title' => 'Rooms we have finished',
    'text'  => 'The same people plan, deliver and fit, for one lamp or forty.',
  ],
  'fan'          => [
    'title' => 'Start with one room',
    'text'  => 'Choose the room that bothers you most. We visit, measure and send a plan within a week.',
  ],
];
$header  = $headers[$view];

// Menu view: group => services. Each is [name, text, time, price]. Groups of the same length keep the panel still.
$menu    = [
  'Repair'  => [
    ['New cable and plug', 'Any lamp, from us or another shop. Choose from six cable colors.', '45 min', '$35'],
    ['New socket or switch', 'We replace the part and test the lamp before you take it home.', '30 min', '$28'],
    ['Paint touch-up', 'Chips and scratches filled, in the color your lamp was made in.', '2 days', '$40'],
    ['Full lamp service', 'Cleaned, rewired and tested, with new cork under the base.', '5 days', '$75'],
  ],
  'At home' => [
    ['Shelf fitting', 'Up to three shelves, level and fixed for your type of wall.', '1 h 30 min', '$60'],
    ['Lamp setup', 'Unpacked, put together and placed. We take the box with us.', '30 min', '$25'],
    ['Mirror hanging', 'One mirror of up to 20 kg, at the height that suits you.', '45 min', '$40'],
    ['Old lamp pickup', 'We collect up to four lamps and recycle the parts.', '15 min', 'Free'],
  ],
  'Advice'  => [
    ['Showroom visit', 'Try lamps in a dark room, with someone who knows each one.', '45 min', 'Free'],
    ['Video call', 'Show us your room, and get three ideas that fit your budget.', '30 min', '$20'],
    ['Lighting plan', 'A drawing with each lamp, its height and how bright it should be.', '1 h 30 min', '$90'],
    ['Full room plan', 'Two visits, a plan to scale and a list of everything to buy.', '2 weeks', '$240'],
  ],
];
$adviser = ['person' => 'maya', 'title' => 'Not sure what you need?', 'text' => 'Send a photo. We reply within an hour.'];

// Panels view: the picture is blended with the color, so use one on a white or light gray background.
// focus is the part of the picture to show while the panel is closed: percent from the left, and from the top.
$open_panel = 0;
$panels     = [
  [
    'name'    => 'Room plan',
    'text'    => 'Two visits, a plan to scale and a list of what to buy.',
    'action'  => 'Plan My Room',
    'picture' => 'samples/homeware/room-living.webp',
    'color'   => '#edcfbf',
    'focus'   => [85, 66],
  ],
  [
    'name'    => 'Lighting plan',
    'text'    => 'Where each lamp goes, how high and how bright.',
    'action'  => 'Plan My Lighting',
    'picture' => 'samples/homeware/room-bedroom.webp',
    'color'   => '#c9d6c1',
    'focus'   => [83, 56],
  ],
  [
    'name'    => 'Shelf fitting',
    'text'    => 'Level, and fixed for your type of wall. Bring your own or buy ours.',
    'action'  => 'Book a Fitting',
    'picture' => 'samples/homeware/room-kitchen.webp',
    'color'   => '#ead9b8',
    'focus'   => [52, 46],
  ],
  [
    'name'    => 'Mirror hanging',
    'text'    => 'At the height that suits you, and safe up to 20 kg.',
    'action'  => 'Book a Visit',
    'picture' => 'samples/homeware/room-entry.webp',
    'color'   => '#c3ccda',
    'focus'   => [77, 63],
  ],
  [
    'name'    => 'Tableware hire',
    'text'    => 'Plates, bowls and mugs for up to 24 guests. Return them unwashed.',
    'action'  => 'Check a Date',
    'picture' => 'samples/homeware/room-dining.webp',
    'color'   => '#d8d2e4',
    'focus'   => [50, 52],
  ],
];

// Tabs view: fit is contain for a cut-out picture on the color, and cover for a picture that fills the area.
$tabs = [
  [
    'name'     => 'Delivery',
    'title'    => 'To the room, not the door',
    'text'     => 'Two people carry it in, unpack it and leave the room as they found it.',
    'price'    => 'Free',
    'note'     => 'For orders over $150. Otherwise $18.',
    'included' => ['A two-hour window', 'A call before we arrive', 'Carried up any stairs', 'The box taken away'],
    'action'   => 'Choose a Day',
    'picture'  => 'samples/homeware/service-delivery.webp',
    'alt'      => 'Clay lamp in an open box',
    'color'    => '#a9b8a0',
    'fit'      => 'contain',
  ],
  [
    'name'     => 'Setup',
    'title'    => 'Level the first time',
    'text'     => 'We bring the tools, find the right place on the wall and check every screw.',
    'price'    => '$60',
    'note'     => 'For up to three shelves. About 90 minutes.',
    'included' => ['Screws for your wall', 'All tools', 'Holes filled if you move one', 'Dust cleaned up'],
    'action'   => 'Book a Setup',
    'picture'  => 'samples/homeware/service-setup.webp',
    'alt'      => 'Shelf, two brackets, four screws and a screwdriver',
    'color'    => '#8492a6',
    'fit'      => 'contain',
  ],
  [
    'name'     => 'Repair',
    'title'    => 'One part, not a new lamp',
    'text'     => 'Every part of our lamps comes apart, so we replace only what is broken.',
    'price'    => 'From $28',
    'note'     => 'Free in the first ten years.',
    'included' => ['A price before we start', 'Original parts', 'A lamp to borrow', 'Two more years of cover'],
    'action'   => 'Start a Repair',
    'picture'  => 'samples/homeware/service-repair.webp',
    'alt'      => 'Slate lamp in parts, with a bulb',
    'color'    => '#dcc7a3',
    'fit'      => 'contain',
  ],
  [
    'name'     => 'Advice',
    'title'    => 'See it in the dark first',
    'text'     => 'We visit in the evening, with six lamps, and try them where you sit and read.',
    'price'    => '$90',
    'note'     => 'We take it off your order if you buy a lamp.',
    'included' => ['A visit after sunset', 'Six lamps to try', 'A drawing of your room', 'A list with prices'],
    'action'   => 'Book an Evening',
    'picture'  => 'samples/homeware/evening-lamp.webp',
    'alt'      => 'Lamp on a round table, lighting a dark room',
    'color'    => '#0b1220',
    'fit'      => 'cover',
  ],
];

// Rows view: the number comes from the order. position says which part of the picture stays in a narrow crop.
$rows = [
  [
    'name'     => 'Room plan',
    'text'     => 'We measure the room, draw it to scale and place everything before you buy it.',
    'detail'   => 'From $240, in two weeks',
    'picture'  => 'samples/homeware/design-studio.webp',
    'color'    => '#edcfbf',
    'position' => 'object-center',
  ],
  [
    'name'     => 'Shelf fitting',
    'text'     => 'Shelves that stay level, with the right screws for brick, wood or plaster.',
    'detail'   => 'From $60, in one visit',
    'picture'  => 'samples/homeware/wall-shelves.webp',
    'color'    => '#c9d6c1',
    'position' => 'object-center',
  ],
  [
    'name'     => 'Lighting plan',
    'text'     => 'An evening visit with six lamps, to find what each corner needs.',
    'detail'   => 'From $90, in one evening',
    'picture'  => 'samples/homeware/evening-lamp.webp',
    'color'    => '#0b1220',
    'position' => 'object-right',
  ],
  [
    'name'     => 'Lamp repair',
    'text'     => 'A new cable, switch or shade. Bring it in, or send it with a prepaid label.',
    'detail'   => 'From $28, in two to five days',
    'picture'  => 'samples/homeware/service-repair.webp',
    'color'    => '#dcc7a3',
    'position' => 'object-center',
  ],
];

// Slider view: fit is contain for a cut-out picture on the color, and cover for a picture that fills the area.
$slides = [
  [
    'name'    => 'Delivery',
    'text'    => 'Two people carry it to the room you choose, and take the box away.',
    'price'   => 'Free over $150',
    'picture' => 'samples/homeware/service-delivery.webp',
    'color'   => '#a9b8a0',
    'fit'     => 'contain',
  ],
  [
    'name'    => 'Lighting plan',
    'text'    => 'An evening visit with six lamps, to find what each corner needs.',
    'price'   => 'From $90',
    'picture' => 'samples/homeware/evening-lamp.webp',
    'color'   => '#0b1220',
    'fit'     => 'cover',
  ],
  [
    'name'    => 'Setup',
    'text'    => 'Shelves, hooks and mirrors, level and fixed for your type of wall.',
    'price'   => 'From $40',
    'picture' => 'samples/homeware/service-setup.webp',
    'color'   => '#8492a6',
    'fit'     => 'contain',
  ],
  [
    'name'    => 'Repair',
    'text'    => 'We replace the part that broke, and keep the rest of the lamp.',
    'price'   => 'From $28',
    'picture' => 'samples/homeware/service-repair.webp',
    'color'   => '#dcc7a3',
    'fit'     => 'contain',
  ],
  [
    'name'    => 'Stool painting',
    'text'    => 'A new coat for stools and small tables, in one of 12 colors.',
    'price'   => 'From $35',
    'picture' => 'samples/homeware/stool-stack.webp',
    'color'   => '#edcfbf',
    'fit'     => 'contain',
  ],
  [
    'name'    => 'Garden beds',
    'text'    => 'Built, filled and planted in one day, with a plan for the first season.',
    'price'   => 'From $180',
    'picture' => 'samples/garden/planted-bed.webp',
    'color'   => '#c9d6c1',
    'fit'     => 'contain',
  ],
];

// Grid view: each is [name, text, picture, color, fit]. Eight and the last tile fill three columns.
$jobs = [
  ['Lamp repair', 'New cables, sockets and switches.', 'samples/homeware/service-repair.webp', '#dcc7a3', 'contain'],
  ['Wall fitting', 'Brackets and screws for your wall.', 'samples/homeware/service-setup.webp', '#8492a6', 'contain'],
  ['Home delivery', 'Carried in, unpacked and placed.', 'samples/homeware/service-delivery.webp', '#a9b8a0', 'contain'],
  ['Shelf styling', 'Your own things, arranged again.', 'samples/homeware/wall-shelves.webp', '#edcfbf', 'cover'],
  ['Stool painting', 'A new coat, in one of 12 colors.', 'samples/homeware/stool-stack.webp', '#c3ccda', 'contain'],
  ['Evening visit', 'Six lamps to try after sunset.', 'samples/homeware/evening-lamp.webp', '#0b1220', 'cover'],
  ['Desk setup', 'Light and storage for your work.', 'samples/homeware/desk-flat-lay.webp', '#d8d2e4', 'cover'],
  ['Garden beds', 'Built, filled and planted in a day.', 'samples/garden/planted-bed.webp', '#c9d6c1', 'contain'],
];
$ask  = ['title' => 'Something else?', 'text' => 'Tell us what it is. We say yes more often than no.', 'action' => 'Ask Us'];

// Before and after view: both pictures of a project have the same size and angle. start is where the divider begins, in
// percent. The classes set the color behind a cut-out picture, and are written in full, so Tailwind can find them.
$projects = [
  [
    'name'     => 'Garden bed',
    'title'    => 'From bare soil to dinner',
    'text'     => 'Built and planted in one day in April. The owners did the watering.',
    'before'   => ['samples/garden/bare-bed.webp', 'Wooden garden bed with bare soil, next to a watering can', 'bg-[#dcdcde]'],
    'after'    => [
      'samples/garden/planted-bed.webp',
      'The same bed full of cabbages, lettuces, carrots, tomatoes and marigolds',
      'bg-[#c9d6c1]',
    ],
    'facts'    => ['Time' => '12 weeks', 'Visits' => '1', 'Cost of the bed' => '$180'],
    'start'    => 50,
    'action'   => 'Plan My Garden',
  ],
  [
    'name'     => 'Living room',
    'title'    => 'From one frame to a whole room',
    'text'     => 'The owners had a picture and no furniture. We planned the room around it.',
    'before'   => ['samples/homeware/empty-room.webp', 'Empty room with a picture frame on the wall', 'bg-[#dcdcde]'],
    'after'    => [
      'samples/homeware/furnished-room.webp',
      'The same room with a sofa, a rug, a tall vase and a lamp on a side table',
      'bg-[#e6bfab]',
    ],
    'facts'    => ['Time' => '3 weeks', 'Visits' => '2', 'Cost of the plan' => '$240'],
    'start'    => 35,
    'action'   => 'Plan My Room',
  ],
];

// Index view: position says which part of the picture stays in view.
$services = [
  [
    'name'     => 'Lighting',
    'text'     => 'Where each lamp goes, how high and how bright.',
    'picture'  => 'samples/homeware/evening-room.webp',
    'color'    => '#0b1220',
    'position' => 'object-right',
  ],
  [
    'name'     => 'Room plans',
    'text'     => 'Two visits, a plan to scale and a list of what to buy.',
    'picture'  => 'samples/homeware/design-studio.webp',
    'color'    => '#edcfbf',
    'position' => 'object-center',
  ],
  [
    'name'     => 'Shelves',
    'text'     => 'Level, and fixed for brick, wood or plaster.',
    'picture'  => 'samples/homeware/wall-shelves.webp',
    'color'    => '#a9b8a0',
    'position' => 'object-center',
  ],
  [
    'name'     => 'Repairs',
    'text'     => 'One new part, and the rest of the lamp stays.',
    'picture'  => 'samples/homeware/service-repair.webp',
    'color'    => '#dcc7a3',
    'position' => 'object-center',
  ],
  [
    'name'     => 'Gardens',
    'text'     => 'Raised beds, built and planted in one day.',
    'picture'  => 'samples/garden/planted-bed.webp',
    'color'    => '#c9d6c1',
    'position' => 'object-center',
  ],
];

// Sectors view: put the largest number first. From lg each picture is lower than the one before it. The picture is
// blended with the color, so use one on a white or light gray background. height is written in full for Tailwind.
$sectors = [
  ['Homes', '148', 'rooms', 'samples/homeware/room-living.webp', '#e6bfab', 'lg:h-144'],
  ['Cafes', '62', 'rooms', 'samples/homeware/room-dining.webp', '#c3ccda', 'lg:h-128'],
  ['Guesthouses', '31', 'rooms', 'samples/homeware/room-bedroom.webp', '#c9d6c1', 'lg:h-112'],
  ['Offices', '24', 'rooms', 'samples/homeware/room-entry.webp', '#d8d2e4', 'lg:h-96'],
];

// Fan view: three pictures, in order from left to right. The middle one is on top.
$fan        = [
  ['Bedroom', 'samples/homeware/room-bedroom.webp', '#c9d6c1'],
  ['Living room', 'samples/homeware/room-living.webp', '#e6bfab'],
  ['Hallway', 'samples/homeware/room-entry.webp', '#c3ccda'],
];
$fan_action = ['label' => 'Book a First Visit', 'note' => 'The first visit is free, and takes 45 minutes.'];

// Classes for each place in the fan: the card, then its name.
$fan_places = [
  ['-mr-8 -rotate-8 sm:-mr-14', 'text-left'],
  ['z-1 -translate-y-6', 'text-center'],
  ['-ml-8 rotate-8 sm:-ml-14', 'text-right'],
];

$title_classes  = 'services-title text-public-title text-balance text-strong sm:text-5xl sm:font-semibold';
$is_centered    = in_array($view, ['tabs', 'fan'], true);
$has_own_header = in_array($view, ['menu', 'slider', 'index'], true);
$header_classes = $is_centered ? 'mx-auto max-w-reading justify-items-center text-center' : 'lg:grid-cols-12 lg:items-end';

// The link covers the nearest relative parent, so all of a row or card can be pressed.
$link_classes = 'services-link outline-ring after:absolute after:inset-0 after:rounded-[inherit] focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-ring';

// Blends a picture on a white or gray background with the color behind it. Brighter, its gray wall turns white.
$blend_classes = 'brightness-112 mix-blend-multiply';
?>
<section
  class="services mx-auto grid w-full max-w-wide gap-section px-gutter py-page-y text-base text-body"
  id="services"
  <?= $view === 'slider' ? 'aria-label="' . e($header['title']) . '"' : 'aria-labelledby="services-title"'; ?>
>
  <?php if (!$has_own_header): ?>
    <div class="<?= e('services-header grid gap-item ' . $header_classes); ?>">
      <h2 class="<?= e(class_names($title_classes, $is_centered ? '' : 'lg:col-span-7')); ?>" id="services-title"><?= e($header['title']); ?></h2>
      <p class="<?= e(class_names('services-text text-lg text-pretty', $is_centered ? '' : 'max-w-narrow lg:col-span-4 lg:col-start-9')); ?>"><?= e($header['text']); ?></p>
    </div>
  <?php endif; ?>

  <?php if ($view === 'menu'): ?>
    <?php
    $menu_tabs = [];
    foreach ($menu as $group => $items) {
      ob_start();
      ?>
      <ul class="services-menu-list divide-y divide-border px-container-lg py-related sm:px-container-xl" role="list">
        <?php foreach ($items as [$name, $text, $time, $price]): ?>
          <li class="services-menu-item grid gap-x-group gap-y-inset py-container-lg sm:grid-cols-[1fr_auto] sm:items-center">
            <div class="services-menu-details grid min-w-0 gap-tight">
              <?php // The dots lead the eye from the name to the price, as on a printed menu. ?>
              <div class="services-menu-line flex items-baseline gap-related">
                <h3 class="services-menu-name text-content-title text-strong"><?= e($name); ?></h3>
                <span class="services-menu-dots min-w-item flex-1 border-b-2 border-dotted border-field" aria-hidden="true"></span>
                <?php component('price', ['current' => $price, 'size' => 'lg', 'class' => 'services-menu-price shrink-0']); ?>
              </div>
              <p class="services-menu-text max-w-medium leading-content text-pretty"><?= e($text); ?></p>
            </div>
            <div class="services-menu-action flex items-center justify-between gap-item sm:w-44">
              <span class="services-menu-time flex items-center gap-related text-strong">
                <?php component('icon', ['name' => 'clock', 'size' => 'sm', 'class' => 'opacity-60']); ?>
                <span class="sr-only">Takes</span>
                <?= e($time); ?>
              </span>
              <?php component('button', [
                'label'      => 'Book',
                'variant'    => 'secondary',
                'href'       => '#services',
                'class'      => 'services-menu-button pointer-coarse:h-control-lg',
                'attributes' => ['aria-label' => 'Book ' . $name],
              ]); ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php
      $menu_tabs[] = ['label' => $group, 'content' => ob_get_clean()];
    }
    ?>
    <div class="services-menu grid gap-section lg:grid-cols-12 lg:grid-rows-[1fr_auto] lg:gap-x-gutter-lg">
      <div class="services-header grid content-start gap-item lg:col-span-4">
        <h2 class="<?= e($title_classes); ?>" id="services-title"><?= e($header['title']); ?></h2>
        <p class="services-text max-w-narrow text-lg text-pretty"><?= e($header['text']); ?></p>
      </div>
      <?php component('tabs', [
        'id'      => 'services-menu',
        'label'   => 'Types of service',
        'variant' => 'framed',
        'tabs'    => $menu_tabs,
        'class'   => 'services-menu-tabs rounded-container-lg lg:col-span-8 lg:row-span-2',
      ]); ?>
      <div class="services-adviser grid justify-items-start gap-item self-end lg:col-span-4">
        <?php component('avatar', sample_person($adviser['person'], 'sm') + ['size' => 'lg']); ?>
        <div class="services-adviser-text grid gap-tight">
          <p class="services-adviser-title text-content-title text-strong"><?= e($adviser['title']); ?></p>
          <p class="services-adviser-description leading-content"><?= e($adviser['text']); ?></p>
        </div>
        <?php component('button', ['label' => 'Send a Photo', 'variant' => 'dark', 'size' => 'lg', 'href' => '#services', 'class' => 'services-adviser-button']); ?>
      </div>
    </div>

  <?php elseif ($view === 'panels'): ?>
    <ul class="services-panels flex flex-col gap-related md:h-128 md:flex-row lg:gap-inset js-services-panels" role="list">
      <?php foreach ($panels as $index => $panel): ?>
        <li
          class="services-panel group/panel relative isolate h-20 overflow-hidden rounded-container-lg transition-[flex-grow,height] duration-slow ease-move data-open:h-120 motion-reduce:transition-none md:h-full md:min-w-0 md:flex-1 md:data-open:h-full md:data-open:flex-[6] js-services-panel"
          style="<?= e('background-color: ' . $panel['color'] . '; --focus-x: -' . $panel['focus'][0] . '%; --focus-y: ' . $panel['focus'][1] / 100); ?>"
          <?= $index === $open_panel ? 'data-open' : ''; ?>
        >
          <?php // Closed, the picture is centered on its focus. Open, it stands at the end. Brighter, its gray wall turns white, so only the color is left. ?>
          <img
            class="<?= e('services-panel-picture absolute bottom-[calc(2.5rem-30rem*(1-var(--focus-y)))] left-4/5 -z-10 h-120 w-80 max-w-none translate-x-(--focus-x) object-cover object-bottom mask-l-from-80% transition-[left,bottom,translate] duration-slow ease-move group-data-open/panel:bottom-0 group-data-open/panel:left-full group-data-open/panel:-translate-x-full motion-reduce:transition-none md:bottom-0 md:left-1/2 md:h-full md:w-88 lg:w-100 ' . $blend_classes); ?>"
            src="<?= e(asset($panel['picture'])); ?>"
            alt=""
            width="1024"
            height="1536"
          >
          <?php // It covers the closed panel, so all of it can be pressed. ?>
          <button
            class="services-panel-button absolute inset-0 flex cursor-pointer items-center rounded-container-lg p-container-md text-left text-content-title text-strong outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 aria-expanded:pointer-events-none md:items-start md:justify-center js-services-panel-button"
            id="<?= e('services-panel-button-' . $index); ?>"
            type="button"
            aria-controls="<?= e('services-panel-' . $index); ?>"
            aria-expanded="<?= $index === $open_panel ? 'true' : 'false'; ?>"
            aria-label="<?= e($panel['name']); ?>"
          >
            <span class="services-panel-label whitespace-nowrap group-data-open/panel:invisible md:[writing-mode:vertical-rl]"><?= e($panel['name']); ?></span>
          </button>
          <div
            class="services-panel-content invisible absolute top-0 left-0 grid w-full max-w-96 justify-items-start gap-group p-container-lg opacity-0 group-data-open/panel:visible group-data-open/panel:opacity-100 group-data-open/panel:transition-opacity group-data-open/panel:delay-200 group-data-open/panel:duration-normal motion-reduce:group-data-open/panel:transition-none lg:p-container-xl"
            id="<?= e('services-panel-' . $index); ?>"
          >
            <div class="services-panel-text grid gap-related">
              <h3 class="services-panel-title text-public-title text-balance text-strong"><?= e($panel['name']); ?></h3>
              <p class="services-panel-description text-lg text-pretty text-strong"><?= e($panel['text']); ?></p>
            </div>
            <?php component('button', ['label' => $panel['action'], 'variant' => 'dark', 'size' => 'lg', 'href' => '#services', 'class' => 'services-panel-action']); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

  <?php elseif ($view === 'tabs'): ?>
    <?php
    $tab_items = [];
    foreach ($tabs as $tab) {
      ob_start();
      ?>
      <div class="services-tab grid lg:min-h-136 lg:grid-cols-2">
        <div class="services-tab-media relative h-72 overflow-hidden sm:h-96 lg:h-auto" style="<?= e('background-color: ' . $tab['color']); ?>">
          <img
            class="<?= e(class_names('services-tab-picture absolute inset-0 size-full', $tab['fit'] === 'cover' ? 'object-cover object-right' : 'object-contain p-container-lg lg:p-section')); ?>"
            src="<?= e(asset($tab['picture'])); ?>"
            alt="<?= e($tab['alt']); ?>"
            loading="lazy"
          >
        </div>
        <div class="services-tab-details grid content-center justify-items-start gap-group p-container-lg sm:p-section lg:p-gutter-lg">
          <div class="services-tab-text grid gap-related">
            <h3 class="services-tab-title text-page-title text-balance text-strong sm:text-public-title"><?= e($tab['title']); ?></h3>
            <p class="services-tab-description text-lg text-pretty"><?= e($tab['text']); ?></p>
          </div>
          <div class="services-included grid w-full gap-inset border-y border-border py-container-lg">
            <h4 class="services-included-title text-group-title text-strong">What is included</h4>
            <ul class="services-included-list grid gap-inset sm:grid-cols-2" role="list">
              <?php foreach ($tab['included'] as $item): ?>
                <li class="services-included-item flex items-start gap-related">
                  <?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => 'mt-0.5 shrink-0 text-primary']); ?>
                  <?= e($item); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="services-tab-offer flex w-full flex-wrap items-center justify-between gap-item">
            <?php component('price', ['current' => $tab['price'], 'note' => $tab['note'], 'size' => 'xl', 'class' => 'services-tab-price']); ?>
            <?php component('button', ['label' => $tab['action'], 'size' => 'lg', 'href' => '#services', 'class' => 'services-tab-button']); ?>
          </div>
        </div>
      </div>
      <?php
      $tab_items[] = ['label' => $tab['name'], 'content' => ob_get_clean()];
    }
    component('tabs', [
      'id'      => 'services-tabs',
      'label'   => 'Services',
      'variant' => 'framed',
      'tabs'    => $tab_items,
      'class'   => 'services-tabs overflow-hidden rounded-container-lg',
    ]);
    ?>

  <?php elseif ($view === 'rows'): ?>
    <ol class="services-rows divide-y divide-field border-y border-field" role="list">
      <?php foreach ($rows as $index => $row): ?>
        <li class="services-row group/row relative grid grid-cols-[1fr_auto] items-start gap-x-item gap-y-related py-container-lg lg:grid-cols-12 lg:items-center lg:gap-x-group">
          <span class="services-row-number text-lg text-muted tabular-nums max-lg:col-span-2 lg:self-start lg:pt-tight" aria-hidden="true"><?= e(sprintf('%02d', $index + 1)); ?></span>
          <h3 class="services-row-name text-page-title text-strong sm:text-public-title lg:col-span-4 lg:self-start">
            <a class="<?= e($link_classes); ?>" href="#services"><?= e($row['name']); ?></a>
          </h3>
          <div class="services-row-details grid max-w-narrow gap-inset max-lg:col-start-1 lg:col-span-3 lg:self-start lg:pt-tight">
            <p class="services-row-text leading-content text-pretty"><?= e($row['text']); ?></p>
            <p class="services-row-detail text-label text-strong"><?= e($row['detail']); ?></p>
          </div>
          <div
            class="services-row-media aspect-square w-28 overflow-hidden rounded-container-lg max-lg:col-start-2 max-lg:row-span-2 max-lg:row-start-2 sm:aspect-3/2 sm:w-60 lg:col-span-3 lg:w-full"
            style="<?= e('background-color: ' . $row['color']); ?>"
          >
            <img
              class="<?= e('services-row-picture size-full object-cover transition-transform duration-slow ease-move group-hover/row:scale-105 motion-reduce:transition-none ' . $row['position']); ?>"
              src="<?= e(asset($row['picture'])); ?>"
              alt=""
              loading="lazy"
            >
          </div>
          <span class="services-row-arrow grid size-control-lg place-items-center justify-self-end rounded-full border border-field text-strong transition-colors duration-fast group-hover/row:border-inverse group-hover/row:bg-inverse group-hover/row:text-on-inverse max-lg:hidden">
            <?php component('icon', ['name' => 'arrow-right']); ?>
          </span>
        </li>
      <?php endforeach; ?>
    </ol>

  <?php elseif ($view === 'slider'): ?>
    <?php
    $cards = [];
    foreach ($slides as $slide) {
      ob_start();
      ?>
      <article class="services-slide group/slide relative flex h-full flex-col overflow-hidden rounded-container-lg bg-surface">
        <div class="services-slide-media aspect-square overflow-hidden" style="<?= e('background-color: ' . $slide['color']); ?>">
          <img
            class="<?= e(class_names('services-slide-picture size-full transition-transform duration-slow ease-move group-hover/slide:scale-105 motion-reduce:transition-none', $slide['fit'] === 'cover' ? 'object-cover object-right' : 'object-contain p-container-lg')); ?>"
            src="<?= e(asset($slide['picture'])); ?>"
            alt=""
            loading="lazy"
          >
        </div>
        <div class="services-slide-details flex flex-1 flex-col gap-inset p-container-md sm:p-container-lg">
          <h3 class="services-slide-name text-content-title text-strong"><a class="<?= e($link_classes); ?>" href="#services"><?= e($slide['name']); ?></a></h3>
          <p class="services-slide-text leading-content text-pretty"><?= e($slide['text']); ?></p>
          <p class="services-slide-price mt-auto flex items-center justify-between gap-item pt-related text-label text-strong">
            <?= e($slide['price']); ?>
            <?php component('icon', ['name' => 'arrow-right', 'class' => 'transition-transform duration-normal ease-move group-hover/slide:translate-x-1 motion-reduce:transition-none']); ?>
          </p>
        </div>
      </article>
      <?php
      $cards[] = ob_get_clean();
    }
    ?>
    <div class="services-slider grid gap-group js-services-slider">
      <?php // The heading is as large as in the other views. ?>
      <?php component('carousel', [
        'title'   => $header['title'],
        'items'   => $cards,
        'columns' => 4,
        'class'   => 'services-carousel gap-section pointer-coarse:[&_.button]:size-control-lg [&_.carousel-title]:text-public-title sm:[&_.carousel-title]:text-5xl sm:[&_.carousel-title]:font-semibold',
      ]); ?>
      <?php // Shows how far the row is. Screen readers get the number of items from the list. ?>
      <div class="services-progress h-1 overflow-hidden rounded-full bg-track js-services-progress" aria-hidden="true" hidden>
        <div class="services-progress-bar h-full rounded-full bg-inverse js-services-progress-bar"></div>
      </div>
    </div>

  <?php elseif ($view === 'grid'): ?>
    <ul class="services-grid grid gap-related sm:grid-cols-2 sm:gap-item lg:grid-cols-3" role="list">
      <?php foreach ($jobs as [$name, $text, $picture, $color, $fit]): ?>
        <li class="services-job group/job relative flex items-center gap-item rounded-container-lg bg-surface p-inset">
          <div class="services-job-media size-24 shrink-0 overflow-hidden rounded-control sm:size-28" style="<?= e('background-color: ' . $color); ?>">
            <img
              class="<?= e(class_names('services-job-picture size-full transition-transform duration-slow ease-move group-hover/job:scale-105 motion-reduce:transition-none', $fit === 'cover' ? 'object-cover' : 'object-contain p-related', $color === '#0b1220' ? 'object-right' : '')); ?>"
              src="<?= e(asset($picture)); ?>"
              alt=""
              loading="lazy"
            >
          </div>
          <div class="services-job-details grid min-w-0 flex-1 gap-tight">
            <h3 class="services-job-name text-content-title text-strong"><a class="<?= e($link_classes); ?>" href="#services"><?= e($name); ?></a></h3>
            <p class="services-job-text leading-content text-pretty"><?= e($text); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
      <li class="services-ask flex items-center justify-between gap-item rounded-container-lg bg-ink p-container-md max-lg:sm:col-span-2">
        <div class="services-ask-text grid gap-tight">
          <h3 class="services-ask-title text-content-title text-on-ink"><?= e($ask['title']); ?></h3>
          <p class="services-ask-description leading-content text-pretty text-on-ink-body"><?= e($ask['text']); ?></p>
        </div>
        <?php component('button', ['label' => $ask['action'], 'variant' => 'secondary', 'size' => 'lg', 'href' => '#services', 'class' => 'services-ask-button outline-ink-accent']); ?>
      </li>
    </ul>

  <?php elseif ($view === 'before-after'): ?>
    <?php
    $project_tabs = [];
    foreach ($projects as $project) {
      [$before_picture, $before_alt, $before_class] = $project['before'];
      [$after_picture, $after_alt, $after_class]    = $project['after'];
      ob_start();
      ?>
      <div class="services-project grid gap-group pt-group lg:grid-cols-12 lg:items-stretch lg:gap-gutter-lg">
        <?php component('comparison', [
          'before' => ['src' => asset($before_picture), 'alt' => $before_alt, 'label' => 'Before', 'class' => $before_class],
          'after'  => ['src' => asset($after_picture), 'alt' => $after_alt, 'label' => 'After', 'class' => $after_class],
          'label'  => 'Divider between before and after: ' . $project['name'],
          'value'  => $project['start'],
          'class'  => 'services-project-pictures lg:col-span-8',
        ]); ?>
        <div class="services-project-details flex flex-col justify-between gap-group lg:col-span-4">
          <div class="services-project-text grid gap-related">
            <h3 class="services-project-title text-page-title text-balance text-strong sm:text-public-title"><?= e($project['title']); ?></h3>
            <p class="services-project-description text-lg text-pretty"><?= e($project['text']); ?></p>
          </div>
          <div class="services-project-end grid justify-items-start gap-group">
            <dl class="services-facts w-full divide-y divide-field border-y border-field">
              <?php foreach ($project['facts'] as $label => $value): ?>
                <div class="services-fact flex items-baseline justify-between gap-item py-row-y-lg">
                  <dt class="services-fact-label"><?= e($label); ?></dt>
                  <dd class="services-fact-value text-content-title text-strong"><?= e($value); ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>
            <?php component('button', ['label' => $project['action'], 'variant' => 'dark', 'size' => 'lg', 'href' => '#services', 'class' => 'services-project-button']); ?>
          </div>
        </div>
      </div>
      <?php
      $project_tabs[] = ['label' => $project['name'], 'content' => ob_get_clean()];
    }
    component('tabs', [
      'id'    => 'services-projects',
      'label' => 'Projects',
      'tabs'  => $project_tabs,
      'class' => 'services-projects',
    ]);
    ?>

  <?php elseif ($view === 'index'): ?>
    <div class="services-index grid gap-section rounded-container-lg bg-ink p-container-lg text-on-ink-body [--color-ring:var(--color-ink-accent)] sm:p-section lg:grid-cols-12 lg:gap-x-gutter-lg lg:p-gutter-lg js-services-index">
      <div class="services-index-main flex flex-col justify-between gap-section lg:col-span-6">
        <div class="services-header flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
          <h2 class="services-title text-section-title text-on-ink" id="services-title"><?= e($header['title']); ?></h2>
          <p class="services-text"><?= e($header['text']); ?></p>
        </div>
        <ul class="services-index-list divide-y divide-(--text-color-on-ink-muted)/25" role="list">
          <?php foreach ($services as $index => $service): ?>
            <li
              class="services-index-item group/item relative py-container-md text-on-ink lg:py-container lg:text-on-ink-muted lg:data-active:text-on-ink js-services-index-item"
              <?= $index === 0 ? 'data-active' : ''; ?>
            >
              <h3 class="services-index-name flex items-center justify-between gap-item text-public-title sm:text-5xl sm:font-semibold">
                <?php // The name and the arrow move together, so the chosen one does not depend on color. ?>
                <a class="<?= e($link_classes . ' after:rounded-item'); ?>" href="#services">
                  <span class="services-index-label block lg:transition-[translate] lg:duration-normal lg:ease-move lg:group-data-active/item:translate-x-item lg:motion-reduce:transition-none"><?= e($service['name']); ?></span>
                </a>
                <?php component('icon', ['name' => 'arrow-right', 'size' => 'lg', 'class' => 'shrink-0 lg:opacity-0 lg:transition-opacity lg:duration-normal lg:group-data-active/item:opacity-100 lg:motion-reduce:transition-none']); ?>
              </h3>
              <p class="services-index-text mt-related max-w-narrow text-lg text-pretty text-on-ink-body lg:sr-only"><?= e($service['text']); ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php // The texts are in the list too, so screen readers skip this part. ?>
      <div class="services-index-stage relative min-h-136 max-lg:hidden lg:col-span-6" aria-hidden="true">
        <?php foreach ($services as $index => $service): ?>
          <div
            class="services-index-picture absolute inset-0 flex flex-col gap-container opacity-0 transition-opacity duration-slow ease-move data-active:opacity-100 motion-reduce:transition-none js-services-index-picture"
            <?= $index === 0 ? 'data-active' : ''; ?>
          >
            <div class="services-index-media min-h-0 flex-1 overflow-hidden rounded-container" style="<?= e('background-color: ' . $service['color']); ?>">
              <img class="<?= e('services-index-image size-full object-cover ' . $service['position']); ?>" src="<?= e(asset($service['picture'])); ?>" alt="">
            </div>
            <p class="services-index-caption text-lg text-on-ink-body"><?= e($service['text']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  <?php elseif ($view === 'sectors'): ?>
    <ul class="services-sectors grid grid-cols-2 gap-related sm:gap-item lg:grid-cols-4 lg:items-end" role="list">
      <?php foreach ($sectors as [$name, $number, $unit, $picture, $color, $height_class]): ?>
        <li
          class="<?= e('services-sector group/sector relative isolate h-80 overflow-hidden rounded-container-lg p-container sm:h-112 sm:p-container-lg ' . $height_class); ?>"
          style="<?= e('background-color: ' . $color); ?>"
        >
          <img
            class="<?= e('services-sector-picture absolute inset-x-0 bottom-0 -z-10 aspect-2/3 w-full origin-bottom object-cover transition-transform duration-slow ease-move group-hover/sector:scale-105 motion-reduce:transition-none ' . $blend_classes); ?>"
            src="<?= e(asset($picture)); ?>"
            alt=""
            loading="lazy"
          >
          <div class="services-sector-details flex flex-col-reverse gap-tight text-strong">
            <p class="services-sector-number flex flex-wrap items-baseline gap-x-related">
              <?php // Larger than the type scale, because the number is the title of the picture. ?>
              <span class="services-sector-value text-5xl font-semibold tracking-tighter sm:text-[4rem] sm:leading-none"><?= e($number); ?></span>
              <span class="services-sector-unit text-lg"><?= e($unit); ?></span>
            </p>
            <h3 class="services-sector-name text-card-title sm:text-content-title"><a class="<?= e($link_classes); ?>" href="#services"><?= e($name); ?></a></h3>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

  <?php elseif ($view === 'fan'): ?>
    <?php // overflow-x-clip keeps the turned corners from making a phone scroll sideways. ?>
    <ul class="services-fan -mx-gutter flex min-w-0 justify-center overflow-x-clip px-gutter pt-section pb-group" role="list">
      <?php foreach ($fan as $index => [$name, $picture, $color]): ?>
        <?php [$place_class, $name_class] = $fan_places[$index]; ?>
        <li
          class="<?= e('services-fan-card group/card relative isolate aspect-3/4 w-32 shrink-0 origin-bottom overflow-hidden rounded-container-lg p-inset shadow-lifted transition-[translate,rotate] duration-slow ease-move hover:-translate-y-8 hover:rotate-0 has-focus-visible:-translate-y-8 has-focus-visible:rotate-0 motion-reduce:transition-none sm:w-56 sm:p-container md:w-64 lg:w-80 lg:p-container-lg xl:w-88 ' . $place_class); ?>"
          style="<?= e('background-color: ' . $color); ?>"
        >
          <img
            class="<?= e('services-fan-picture absolute inset-0 -z-10 size-full object-cover object-bottom ' . $blend_classes); ?>"
            src="<?= e(asset($picture)); ?>"
            alt=""
            loading="lazy"
          >
          <h3 class="<?= e('services-fan-name text-card-title text-strong sm:text-page-title ' . $name_class); ?>"><a class="<?= e($link_classes); ?>" href="#services"><?= e($name); ?></a></h3>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="services-action grid justify-items-center gap-inset text-center">
      <?php component('button', ['label' => $fan_action['label'], 'size' => 'lg', 'href' => '#services', 'class' => 'services-button']); ?>
      <p class="services-note"><?= e($fan_action['note']); ?></p>
    </div>
  <?php endif; ?>
</section>
