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
 * Data:      $view and $headers, one title and text per view. The data of each view is under a comment with its name.
 *            person is a key of the sample people: replace sample_person() with your own name and picture. Delete what
 *            you do not use.
 * Behavior:  services.js, beside this file, opens the panels in the panels view. Load it in scripts/app.js. The tabs use
 *            tabs.js. The rows need no JavaScript.
 */

// menu, panels, tabs or rows.
$view = $view ?? 'menu';

// Sample content. Replace it with your own, and use only prices and times that are true.
$headers = [
  'menu'   => [
    'title' => 'Every service, with its price',
    'text'  => 'Book what you need. You pay after the work is done, and the price does not change.',
  ],
  'panels' => [
    'title' => 'Help for every room',
    'text'  => 'One person plans it, brings it and puts it up.',
  ],
  'tabs'   => [
    'title' => 'We stay after the sale',
    'text'  => 'Four ways we help, from the day it arrives to the day it needs a new part.',
  ],
  'rows'   => [
    'title' => 'What we can do for your home',
    'text'  => 'Each service starts with a short call, so you know the price before anyone visits.',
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

$title_classes  = 'services-title text-public-title text-balance text-strong sm:text-5xl sm:font-semibold';
$header_classes = [
  'panels' => 'lg:grid-cols-12 lg:items-end',
  'tabs'   => 'mx-auto max-w-reading justify-items-center text-center',
  'rows'   => 'lg:grid-cols-12 lg:items-end',
];
?>
<section
  class="services mx-auto grid w-full max-w-wide gap-section px-gutter py-page-y text-base text-body"
  id="services"
  aria-labelledby="services-title"
>
  <?php if ($view !== 'menu'): ?>
    <div class="<?= e(class_names('services-header grid gap-item', $header_classes[$view])); ?>">
      <h2 class="<?= e(class_names($title_classes, $view === 'tabs' ? '' : 'lg:col-span-7')); ?>" id="services-title"><?= e($header['title']); ?></h2>
      <p class="<?= e(class_names('services-text text-lg text-pretty', $view === 'tabs' ? '' : 'max-w-narrow lg:col-span-4 lg:col-start-9')); ?>"><?= e($header['text']); ?></p>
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
            class="services-panel-picture absolute bottom-[calc(2.5rem-30rem*(1-var(--focus-y)))] left-4/5 -z-10 h-120 w-80 max-w-none translate-x-(--focus-x) object-cover object-bottom brightness-112 mask-l-from-80% mix-blend-multiply transition-[left,bottom,translate] duration-slow ease-move group-data-open/panel:bottom-0 group-data-open/panel:left-full group-data-open/panel:-translate-x-full motion-reduce:transition-none md:bottom-0 md:left-1/2 md:h-full md:w-88 lg:w-100"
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
            <?php // The link covers the row, so all of it can be pressed. ?>
            <a class="services-row-link rounded-item outline-ring after:absolute after:inset-0 after:rounded-item focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-ring" href="#services"><?= e($row['name']); ?></a>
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
  <?php endif; ?>
</section>
