<?php
/**
 * Block:     hero
 * Purpose:   Opens a home or campaign page with one idea and one main action. Other pages start with a shorter header.
 * Structure: split:     Section > title, offer and customers, beside a picture that reaches the edge of the screen.
 *            cover:     Section > wide, dark picture with the title in its empty half. On a phone the picture is below.
 *            video:     Section > the cover view in light colors, with a video that plays once and a button to pause it.
 *            product:   Section > the product in front of its name, then its text, colors and action. The section and the
 *                       action follow the color.
 *            interface: Section > title on a dark band, then a real part of the product that reaches over its edge.
 *            booking:   Section > title over a colored room, with a form that reaches over its edge.
 *            glow:      Section > dark room with moving light (glow component), a very large title, and three facts.
 * Data:      $view and $heroes, one title, text and action per view. The data of a single view is under a comment with its
 *            name. person is a key of the sample people: replace sample_person() with your own name and picture. Delete
 *            what you do not use.
 * Layout:    The title is an h2, because the library adds its own h1. Make it the h1 on a real page.
 * Behavior:  hero.js, beside this file, plays the video and answers the booking form. Load it in scripts/app.js. Nothing is
 *            sent: give the form an action of your own. The colors are native inputs, and the parts move in with CSS.
 */

// split, cover, video, product, interface, booking or glow.
$view = $view ?? 'split';

// Sample content. Replace it with your own, and use only numbers that are true.
$heroes = [
  'split'     => [
    'title'  => 'Good light, for as long as you live there',
    'text'   => 'Table lamps made in small batches, and built so that every part can be replaced.',
    'action' => ['label' => 'Shop Table Lamps', 'href' => '#hero'],
    'second' => ['label' => 'Visit the Showroom', 'href' => '#hero'],
  ],
  'cover'     => [
    'title'  => 'Leave one light on',
    'text'   => 'The Dome lamp dims with one touch, and stays cool enough to move.',
    'action' => ['label' => 'Shop the Dome Lamp', 'href' => '#hero'],
    'note'   => 'From $64. Free returns for 30 days.',
  ],
  'video'     => [
    'title'  => 'The last thing the room needed',
    'text'   => 'One small lamp, and the whole room feels finished.',
    'action' => ['label' => 'Shop the Dome Lamp', 'href' => '#hero'],
    'note'   => 'From $64. Free returns for 30 days.',
  ],
  'product'   => [
    'title'  => 'Dome',
    'lead'   => 'A quiet lamp in four colors',
    'text'   => 'One touch to dim. One screw to open. No plastic.',
    'note'   => '$84, with free delivery',
  ],
  'interface' => [
    'title'  => 'Know your shop before you open it',
    'text'   => 'Sales, orders and stock on one calm screen, ready before the first customer walks in.',
    'action' => ['label' => 'Start Free Trial', 'href' => '#hero'],
    'note'   => 'Free for 30 days. No card needed.',
  ],
  'booking'   => [
    'title' => 'Sit on it before you buy it',
    'text'  => 'Book 45 quiet minutes in the showroom, with someone who knows every piece.',
  ],
  'glow'      => [
    'title'  => 'Evenings deserve better light',
    'text'   => 'Warm lamps for the hours after dinner.',
    'action' => ['label' => 'Shop Table Lamps', 'href' => '#hero'],
  ],
];
$hero   = $heroes[$view];

// Split view.
$proof   = ['people' => ['aisyah', 'callum', 'kavitha', 'marcus'], 'rating' => 4.8, 'text' => '4.8 from 1,284 reviews'];
$picture = [
  'src'   => 'samples/homeware/dome-table-lamp-pair-clay.webp',
  'alt'   => 'Two dome table lamps in clay, one larger than the other',
  'color' => '#f0d9cd',
  'name'  => 'Dome lamp in clay',
  'price' => 'From $64',
  'href'  => '#hero',
];

// Cover view: a wide picture with an empty half for the text. color is the edge of the picture, so the two run together.
$cover = [
  'src'   => 'samples/homeware/evening-lamp.webp',
  'alt'   => 'A lit dome table lamp on a round table in a dark room',
  'color' => '#0a1020',
];

// Video view: without JavaScript, or with reduced motion, only the poster shows. The video has no sound.
$video = [
  'src'    => 'samples/homeware/lamp-push-in.mp4',
  'poster' => 'samples/homeware/lamp-push-in-poster.webp',
  'label'  => 'A white living room. The camera moves to a small lamp, which turns on.',
  'color'  => '#e6e6e8',
];

// Product view: color fills the section.
$colors = [
  ['name' => 'Clay', 'color' => '#d59a7c', 'picture' => 'samples/homeware/dome-table-lamp-three-quarter-clay.webp', 'href' => '#hero'],
  ['name' => 'Sage', 'color' => '#a9b8a0', 'picture' => 'samples/homeware/dome-table-lamp-three-quarter-sage.webp', 'href' => '#hero'],
  ['name' => 'Slate', 'color' => '#8492a6', 'picture' => 'samples/homeware/dome-table-lamp-three-quarter-slate.webp', 'href' => '#hero'],
  ['name' => 'Chalk', 'color' => '#d8d6d0', 'picture' => 'samples/homeware/dome-table-lamp-three-quarter.webp', 'href' => '#hero'],
];

// Shows what belongs to the checked color: [color and picture, picture, action]. Written in full so Tailwind finds them.
$shown_by_color = [
  ['group-has-[.hero-swatch:nth-child(1)_:checked]/hero:opacity-100', 'group-has-[.hero-swatch:nth-child(1)_:checked]/hero:visible', 'group-has-[.hero-swatch:nth-child(1)_:checked]/hero:inline-flex'],
  ['group-has-[.hero-swatch:nth-child(2)_:checked]/hero:opacity-100', 'group-has-[.hero-swatch:nth-child(2)_:checked]/hero:visible', 'group-has-[.hero-swatch:nth-child(2)_:checked]/hero:inline-flex'],
  ['group-has-[.hero-swatch:nth-child(3)_:checked]/hero:opacity-100', 'group-has-[.hero-swatch:nth-child(3)_:checked]/hero:visible', 'group-has-[.hero-swatch:nth-child(3)_:checked]/hero:inline-flex'],
  ['group-has-[.hero-swatch:nth-child(4)_:checked]/hero:opacity-100', 'group-has-[.hero-swatch:nth-child(4)_:checked]/hero:visible', 'group-has-[.hero-swatch:nth-child(4)_:checked]/hero:inline-flex'],
];

// Interface view: replace it with a part of your own product.
$stats  = [
  ['label' => 'Sales this week', 'value' => '$8,420', 'change' => '+12%', 'change_label' => 'more than last week', 'variant' => 'success'],
  ['label' => 'Orders to pack', 'value' => '14'],
  ['label' => 'Running low', 'value' => '3 products'],
];
$sales  = [
  'type'   => 'area',
  'label'  => 'Sales by day',
  'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
  'series' => [['label' => 'Sales', 'values' => [920, 1180, 1040, 1390, 1710, 2180]]],
  'prefix' => '$',
];
$orders = [
  ['name' => 'Dome lamp', 'detail' => 'Clay, for Grace', 'image' => 'samples/homeware/dome-table-lamp-clay.webp', 'price' => ['current' => '$84']],
  ['name' => 'Round stool', 'detail' => 'For Arjun', 'image' => 'samples/homeware/round-stool.webp', 'price' => ['current' => '$120']],
  ['name' => 'Rounded vase', 'detail' => 'For Salmah', 'image' => 'samples/homeware/rounded-vase.webp', 'price' => ['current' => '$38']],
];

// Booking view: disabled_days is 0 for Sunday. Check the free times on your server.
$booking = [
  'subjects'      => ['Sofas and chairs', 'Lamps after dark', 'Shelves and storage'],
  'times'         => ['10:00 am', '11:30 am', '2:00 pm', '4:30 pm'],
  'disabled_days' => [0],
  'note'          => 'Free. Closed on Sundays.',
  'picture'       => 'samples/homeware/furnished-room.webp',
  'color'         => '#a9b8a0',
];

// Glow view: three short facts.
$facts = [
  ['label' => 'Warm by default', 'text' => '2,700 K, the color of a candle'],
  ['label' => 'Made to be repaired', 'text' => 'Every part is for sale'],
  ['label' => 'Yours to try', 'text' => 'Free returns for 30 days'],
];

// Parts move in once as the page opens, with CSS only. The title is never held back by a script.
$enter = 'transition duration-slow ease-enter starting:translate-y-4 starting:opacity-0 motion-reduce:transition-none';

// Larger than the type scale from sm, because the title carries the first screen.
$title_classes = 'hero-title text-5xl font-semibold tracking-tight text-balance sm:text-[clamp(3rem,5.5vw,5rem)] sm:leading-[1.04]';
$section_class = 'hero relative w-full overflow-x-clip text-base text-body';
?>
<?php if ($view === 'split'): ?>
  <section class="<?= e($section_class . ' bg-surface lg:grid lg:min-h-[min(48rem,88svh)] lg:grid-cols-2'); ?>" id="hero" aria-labelledby="hero-title">
    <?php // From lg, the text starts where a page of max-w-wide starts, and the picture fills the rest of the screen. ?>
    <div class="<?= e('hero-main mx-auto grid w-full content-center gap-section px-gutter py-section sm:py-page-y lg:mr-0 lg:max-w-[40rem] lg:pr-section ' . $enter); ?>">
      <div class="hero-text grid gap-item">
        <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="hero-title"><?= e($hero['title']); ?></h2>
        <p class="hero-lead max-w-narrow text-xl text-pretty"><?= e($hero['text']); ?></p>
      </div>
      <div class="hero-actions flex flex-wrap gap-related">
        <?php component('button', $hero['action'] + ['size' => 'lg', 'class' => 'hero-button']); ?>
        <?php component('button', $hero['second'] + ['size' => 'lg', 'variant' => 'secondary', 'class' => 'hero-button']); ?>
      </div>
      <div class="hero-proof flex flex-wrap items-center gap-item">
        <?php component('avatar-group', [
          'label' => 'Customers',
          'items' => array_map(fn ($key) => sample_person($key), $proof['people']),
          'class' => 'hero-people',
        ]); ?>
        <div class="hero-rating grid gap-tight">
          <?php component('rating', ['value' => $proof['rating'], 'value_hidden' => true, 'class' => 'hero-stars']); ?>
          <p class="hero-rating-text text-strong"><?= e($proof['text']); ?></p>
        </div>
      </div>
    </div>
    <div class="hero-media relative min-h-[28rem] overflow-hidden forced-color-adjust-none" style="background-color: <?= e($picture['color']); ?>">
      <img
        class="hero-picture absolute inset-0 size-full scale-110 object-contain max-lg:-translate-y-8"
        src="<?= e(asset($picture['src'])); ?>"
        alt="<?= e($picture['alt']); ?>"
        width="1200"
        height="1200"
        fetchpriority="high"
      >
      <a
        class="hero-product absolute bottom-container left-container flex items-center gap-item rounded-container bg-surface py-inset pr-inset pl-container shadow-popover outline-ring transition-colors duration-fast hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 motion-reduce:transition-none sm:bottom-gutter sm:left-gutter"
        href="<?= e($picture['href']); ?>"
      >
        <span class="hero-product-text grid">
          <span class="hero-product-name text-group-title text-strong"><?= e($picture['name']); ?></span>
          <span class="hero-product-price"><?= e($picture['price']); ?></span>
        </span>
        <?php component('icon', ['name' => 'arrow-right', 'class' => 'hero-product-icon text-strong']); ?>
      </a>
    </div>
  </section>

<?php elseif ($view === 'cover' || $view === 'video'): ?>
  <?php $is_video = $view === 'video'; ?>
  <section
    class="<?= e(class_names(
      $section_class,
      'isolate flex min-h-[min(44rem,88svh)] flex-col sm:min-h-[min(50rem,88svh)] lg:flex-row lg:items-center',
      $is_video ? 'js-hero-video' : 'text-on-ink-body [--color-ring:var(--text-color-on-ink)]'
    )); ?>"
    id="hero"
    style="background-color: <?= e($is_video ? $video['color'] : $cover['color']); ?>"
    aria-labelledby="hero-title"
  >
    <div class="<?= e('hero-main mx-auto w-full max-w-wide px-gutter pt-section sm:pt-page-y lg:py-page-y ' . $enter); ?>">
      <div class="hero-content grid justify-items-start gap-group lg:max-w-medium">
        <div class="hero-text grid gap-item">
          <h2 class="<?= e($title_classes . ($is_video ? ' text-strong' : ' text-on-ink')); ?>" id="hero-title"><?= e($hero['title']); ?></h2>
          <p class="hero-lead max-w-narrow text-xl text-pretty"><?= e($hero['text']); ?></p>
        </div>
        <div class="hero-action grid justify-items-start gap-inset">
          <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => $is_video ? 'dark' : 'secondary', 'class' => 'hero-button']); ?>
          <p class="hero-note"><?= e($hero['note']); ?></p>
        </div>
      </div>
    </div>
    <?php // On a phone the picture comes after the text, and its top fades into the color of the section. ?>
    <?php // The video moves, so from lg it keeps to its own side and fades out before it reaches the text. ?>
    <div class="<?= e('hero-media relative -z-10 min-h-80 grow max-lg:mask-t-from-75% lg:absolute lg:inset-y-0 lg:right-0 ' . ($is_video ? 'lg:left-2/5 lg:mask-l-from-70%' : 'lg:left-0')); ?>">
      <?php if ($is_video): ?>
        <video
          class="hero-video absolute inset-0 size-full object-cover object-[72%_50%] js-hero-video-media"
          src="<?= e(asset($video['src'])); ?>"
          poster="<?= e(asset($video['poster'])); ?>"
          aria-label="<?= e($video['label']); ?>"
          preload="none"
          muted
          playsinline
        ></video>
      <?php else: ?>
        <img
          class="hero-picture absolute inset-0 size-full object-cover object-[86%_50%]"
          src="<?= e(asset($cover['src'])); ?>"
          alt="<?= e($cover['alt']); ?>"
          width="1536"
          height="1024"
          fetchpriority="high"
        >
      <?php endif; ?>
    </div>
    <?php if ($is_video): ?>
      <div class="hero-control absolute right-gutter bottom-gutter js-hero-video-control" hidden>
        <?php component('button', [
          'label'     => 'Play video',
          'variant'   => 'secondary',
          'icon'      => 'play',
          'icon_only' => true,
          'class'     => 'hero-control-button js-hero-video-toggle',
        ]); ?>
        <template class="js-hero-video-icon"><?php component('icon', ['name' => 'pause']); ?></template>
      </div>
    <?php endif; ?>
  </section>

<?php elseif ($view === 'product'): ?>
  <?php // The classes in $shown_by_color follow the checked color, so the choice needs no JavaScript. ?>
  <section class="<?= e($section_class . ' group/hero isolate text-strong'); ?>" id="hero" aria-labelledby="hero-title">
    <?php foreach ($colors as $index => $color): ?>
      <div
        class="<?= e('hero-color absolute inset-0 -z-10 opacity-0 transition-opacity duration-slow ease-move forced-color-adjust-none motion-reduce:transition-none ' . $shown_by_color[$index][0]); ?>"
        style="background-color: <?= e($color['color']); ?>"
        aria-hidden="true"
      ></div>
    <?php endforeach; ?>
    <div class="hero-main mx-auto grid w-full max-w-wide gap-group px-gutter pt-group pb-section lg:min-h-[min(54rem,94svh)] lg:grid-rows-[1fr_auto]">
      <?php // The product covers the lower half of the letters, so the name stays easy to read. ?>
      <div class="hero-stage grid justify-items-center">
        <h2 class="<?= e('hero-title col-start-1 row-start-1 text-[clamp(6rem,33vw,29rem)] leading-[0.8] font-semibold tracking-tighter ' . $enter); ?>" id="hero-title"><?= e($hero['title']); ?></h2>
        <div class="<?= e('hero-pictures relative col-start-1 row-start-1 mt-[7vw] -mb-8 sm:mt-[14vw] grid w-full max-w-96 delay-100 sm:max-w-[34rem] lg:mt-24 lg:-mb-20 lg:max-w-[42rem] ' . $enter); ?>">
          <?php foreach ($colors as $index => $color): ?>
            <img
              class="<?= e('hero-picture invisible col-start-1 row-start-1 w-full opacity-0 transition-[opacity,visibility] duration-slow ease-move motion-reduce:transition-none ' . $shown_by_color[$index][0] . ' ' . $shown_by_color[$index][1]); ?>"
              src="<?= e(asset($color['picture'])); ?>"
              alt="<?= e('Dome table lamp in ' . strtolower($color['name'])); ?>"
              width="1200"
              height="1200"
            >
          <?php endforeach; ?>
        </div>
      </div>
      <div class="hero-details relative grid items-end gap-group text-center lg:grid-cols-3 lg:text-left">
        <div class="hero-text grid gap-tight max-lg:order-last">
          <p class="hero-lead text-content-title"><?= e($hero['lead']); ?></p>
          <p class="hero-description text-lg text-pretty"><?= e($hero['text']); ?></p>
        </div>
        <fieldset class="hero-colors justify-self-center">
          <legend class="hero-colors-legend sr-only">Color</legend>
          <div class="hero-swatches flex items-center gap-tight rounded-full bg-surface p-tight shadow-raised">
            <?php foreach ($colors as $index => $color): ?>
              <label class="hero-swatch grid size-control-lg cursor-pointer place-items-center rounded-full border-2 border-transparent outline-ring transition-colors duration-fast hover:border-control has-checked:border-inverse has-focus-visible:outline-2 has-focus-visible:outline-offset-2 motion-reduce:transition-none">
                <input
                  class="hero-swatch-control sr-only"
                  type="radio"
                  name="hero-color"
                  value="<?= e($color['name']); ?>"
                  aria-label="<?= e($color['name']); ?>"
                  <?= $index === 0 ? 'checked' : ''; ?>
                >
                <span class="hero-swatch-color size-8 rounded-full overlay-border forced-color-adjust-none" style="background-color: <?= e($color['color']); ?>"></span>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="hero-action grid justify-items-center gap-related lg:justify-items-end">
          <?php // One link per color, and only the one of the checked color shows. So the choice goes along to the shop. ?>
          <?php foreach ($colors as $index => $color): ?>
            <?php component('button', [
              'label'   => 'Shop Dome in ' . $color['name'],
              'href'    => $color['href'],
              'variant' => 'dark',
              'size'    => 'lg',
              'class'   => 'hero-button hidden ' . $shown_by_color[$index][2],
            ]); ?>
          <?php endforeach; ?>
          <p class="hero-note"><?= e($hero['note']); ?></p>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($view === 'interface'): ?>
  <section class="<?= e($section_class . ' isolate px-gutter pt-section sm:pt-page-y'); ?>" id="hero" aria-labelledby="hero-title">
    <?php // The dark band ends before the screen does, so the screen stands on the page below. ?>
    <div class="hero-band absolute inset-x-0 top-0 bottom-40 -z-10 bg-ink"></div>
    <div class="<?= e('hero-main mx-auto grid max-w-content justify-items-center gap-group text-center ' . $enter); ?>">
      <div class="hero-text grid justify-items-center gap-item">
        <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="hero-title"><?= e($hero['title']); ?></h2>
        <p class="hero-lead max-w-medium text-xl text-pretty text-on-ink-body"><?= e($hero['text']); ?></p>
      </div>
      <div class="hero-action grid justify-items-center gap-inset [--color-ring:var(--text-color-on-ink)]">
        <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => 'secondary', 'class' => 'hero-button']); ?>
        <p class="hero-note text-on-ink-body"><?= e($hero['note']); ?></p>
      </div>
    </div>
    <?php // A real part of the product, so people see what they get. The chart answers to the pointer and the keyboard. ?>
    <div
      class="<?= e('hero-screen mx-auto mt-section max-w-page overflow-hidden rounded-container-lg bg-surface shadow-lifted overlay-border delay-100 sm:mt-page-y ' . $enter); ?>"
      role="group"
      aria-label="Example of the shop overview"
    >
      <div class="hero-screen-header flex items-center justify-between gap-item border-b border-border px-container-lg py-container">
        <p class="hero-screen-title text-card-title text-strong">Good morning, Thandi</p>
        <?php component('status', ['label' => 'Opens at 10 am', 'variant' => 'success', 'class' => 'hero-screen-status shrink-0 whitespace-nowrap']); ?>
      </div>
      <div class="hero-screen-stats grid divide-border border-b border-border max-sm:divide-y sm:grid-cols-3 sm:divide-x">
        <?php foreach ($stats as $stat): ?>
          <?php component('stat', $stat + ['class' => 'hero-screen-stat px-container-lg py-container']); ?>
        <?php endforeach; ?>
      </div>
      <div class="hero-screen-body grid md:grid-cols-3">
        <div class="hero-screen-sales grid content-start gap-item p-container-lg md:col-span-2">
          <p class="hero-screen-heading text-group-title text-strong">Sales by day</p>
          <?php component('chart', $sales + ['legend_hidden' => true, 'class' => 'hero-screen-chart']); ?>
        </div>
        <div class="hero-screen-orders grid content-start gap-item border-border p-container-lg max-md:border-t md:border-l">
          <p class="hero-screen-heading text-group-title text-strong">Pack first</p>
          <?php foreach ($orders as $order): ?>
            <?php component('item-product', ['image' => asset($order['image']), 'size' => 'sm', 'class' => 'hero-screen-order'] + $order); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($view === 'booking'): ?>
  <?php $values = fn (array $labels): array => array_combine($labels, $labels); ?>
  <section class="<?= e($section_class . ' isolate js-hero-booking'); ?>" id="hero" aria-labelledby="hero-title">
    <?php // The color stops in the middle of the form from lg. On a phone the room comes last, and stands on the page. ?>
    <div class="hero-wall absolute inset-x-0 top-0 bottom-0 -z-10 forced-color-adjust-none lg:bottom-16" style="background-color: <?= e($booking['color']); ?>"></div>
    <div class="hero-main mx-auto grid max-w-wide gap-group px-gutter pt-section sm:pt-page-y">
      <div class="<?= e('hero-text mx-auto grid max-w-content justify-items-center gap-item text-center text-strong ' . $enter); ?>">
        <h2 class="<?= e($title_classes); ?>" id="hero-title"><?= e($hero['title']); ?></h2>
        <p class="hero-lead max-w-medium text-xl text-pretty"><?= e($hero['text']); ?></p>
      </div>
      <div class="hero-booking relative z-1 w-full rounded-container-lg bg-surface p-container-lg shadow-popover lg:order-last">
        <?php ob_start(); ?>
        <div class="hero-fields grid items-start gap-item md:grid-cols-2 lg:grid-cols-4">
          <?php component('select', [
            'label'      => 'I want to see',
            'name'       => 'hero_subject',
            'options'    => $values($booking['subjects']),
            'required'   => true,
            'class'      => 'hero-field',
          ]); ?>
          <?php component('calendar', [
            'label'         => 'Day',
            'name'          => 'hero_day',
            'variant'       => 'picker',
            'min'           => date('Y-m-d', strtotime('+1 day')),
            'disabled_days' => $booking['disabled_days'],
            'required'      => true,
            'class'         => 'hero-field',
            'attributes'    => ['data-error' => 'Choose a day.'],
          ]); ?>
          <?php component('select', [
            'label'       => 'Time',
            'name'        => 'hero_time',
            'placeholder' => 'Choose a time',
            'options'     => $values($booking['times']),
            'required'    => true,
            'class'       => 'hero-field',
            'attributes'  => ['data-error' => 'Choose a time.'],
          ]); ?>
          <?php component('button', ['label' => 'Book a Visit', 'type' => 'submit', 'class' => 'hero-button w-full lg:mt-7']); ?>
        </div>
        <p class="hero-note text-muted"><?= e($booking['note']); ?></p>
        <?php component('form', ['content' => ob_get_clean(), 'class' => 'hero-form gap-item js-hero-booking-form']); ?>
        <div class="hero-done flex flex-wrap items-center justify-between gap-item rounded-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-4 js-hero-booking-done" tabindex="-1" hidden>
          <div class="hero-done-main flex items-start gap-inset">
            <?php component('icon', ['name' => 'circle-check', 'class' => 'hero-done-icon mt-0.5 shrink-0 text-success']); ?>
            <div class="hero-done-text grid gap-tight">
              <p class="hero-done-title text-card-title text-strong js-hero-booking-when"></p>
              <p class="hero-done-detail">We kept this time for you. Give your name when you arrive.</p>
            </div>
          </div>
          <?php component('button', ['label' => 'Change Visit', 'variant' => 'secondary', 'class' => 'hero-button js-hero-booking-change']); ?>
        </div>
      </div>
      <img
        class="<?= e('hero-room mx-auto w-full max-w-page delay-100 max-lg:mb-group lg:-mt-20 lg:-mb-16 lg:max-w-[60rem] ' . $enter); ?>"
        src="<?= e(asset($booking['picture'])); ?>"
        alt="A sofa between a tall vase and a small table with a lamp"
        width="1600"
        height="900"
        fetchpriority="high"
      >
    </div>
  </section>

<?php else: ?>
  <section class="<?= e($section_class); ?>" id="hero" aria-labelledby="hero-title">
    <?php ob_start(); ?>
    <div class="hero-main mx-auto flex w-full max-w-wide flex-col justify-between gap-page-y px-gutter pt-page-y pb-section lg:min-h-[min(54rem,92svh)]">
      <?php // Much larger than the type scale: here the words are the picture. ?>
      <h2 class="<?= e('hero-title text-[clamp(3.5rem,11.5vw,10.5rem)] leading-[0.94] font-semibold tracking-tighter text-balance ' . $enter); ?>" id="hero-title"><?= e($hero['title']); ?></h2>
      <div class="<?= e('hero-details grid gap-section delay-100 ' . $enter); ?>">
        <div class="hero-offer flex flex-wrap items-center gap-group">
          <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => 'secondary', 'class' => 'hero-button']); ?>
          <p class="hero-lead text-xl"><?= e($hero['text']); ?></p>
        </div>
        <?php // The pause button of the glow is in the corner, so the last fact keeps clear of it. ?>
        <dl class="hero-facts grid gap-item border-t border-current/25 pt-group pr-section sm:grid-cols-3 sm:gap-group">
          <?php foreach ($facts as $fact): ?>
            <div class="hero-fact grid content-start gap-tight">
              <dt class="hero-fact-label text-card-title"><?= e($fact['label']); ?></dt>
              <dd class="hero-fact-text text-on-ink-body"><?= e($fact['text']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
    <?php component('glow', ['preset' => 'ember', 'content' => ob_get_clean(), 'class' => 'hero-glow']); ?>
  </section>
<?php endif; ?>
