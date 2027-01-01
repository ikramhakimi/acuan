<?php
/**
 * Block:     cta
 * Purpose:   Asks for one action near the end of a page, after people know what they get.
 * Structure: portraits: Section > wave of portraits, the title, the quote of the selected one, then the offer.
 *            portraits-below: Section > the portraits view upside down, with the title first and the wave at the bottom.
 *            quote:     Section > dark panel with one large quote, beside a card with the offer.
 *            result:    Section > picture with a quote, beside a panel with one large number and the offer.
 *            product:   Section > panel with the product between the words of the title, the days to try it, the offer.
 *            simple:    Section > colored panel with a title, one sentence and the action.
 *            order:     Section > panel with a product and its colors. The panel, picture and action follow the color.
 *            deal:      Section > panel with what is in a set and its price, beside the products.
 *            collage:   Section > panel with the offer, beside three pictures on colored tiles.
 *            band:      Section > dark band from side to side, with one large number, the offer and two smaller numbers.
 *            glow:      Section > panel with warm light that moves (glow component), a title, one sentence and the action.
 *            interface: Section > part of the real product, beside the offer.
 *            proof:     Section > dark panel with a picture on one side, and the offer with customers and their rating.
 *            landscape: Section > wide picture with the title on top and a card with the offer at the bottom.
 *            gallery:   Section > the offer, then six pictures from side to side with different heights.
 *            service:   Section > title beside the offer, then three services with a picture each.
 * Data:      $view and $offers, one offer per view: title, text, action, note and an optional link. The note answers the
 *            last doubt, such as the price or how to cancel. The data of a single view is under a comment with its name.
 *            person is a key of the sample people: replace sample_person() with your own name and picture. Delete what
 *            you do not use.
 * Behavior:  cta.js, beside this file, moves the parts in once. Load it in scripts/app.js. The portraits are tabs, so they
 *            use tabs.js.
 */

// portraits, portraits-below, quote, result, product, simple, order, deal, collage, band, glow, interface, proof,
// landscape, gallery or service.
$view = $view ?? 'portraits';

// Sample content. Replace it with your own offer, and use only numbers and quotes that are true.
$offers = [
  'portraits'       => [
    'title'  => 'They borrowed first. You can too.',
    'text'   => 'Live with a lamp for 14 days, then decide.',
    'action' => ['label' => 'Borrow a Lamp', 'href' => '#cta'],
    'note'   => 'Free delivery and returns. No card needed.',
  ],
  'portraits-below' => [
    'title'  => 'They borrowed first. You can too.',
    'text'   => 'Live with a lamp for 14 days, then decide.',
    'action' => ['label' => 'Borrow a Lamp', 'href' => '#cta'],
    'note'   => 'Free delivery and returns. No card needed.',
  ],
  'quote'           => [
    'title'  => 'Furnish your next space with us',
    'text'   => 'Send a floor plan. You get a list of pieces and one price within two working days.',
    'action' => ['label' => 'Plan My Space', 'href' => '#cta'],
    'note'   => 'The plan is free, and you do not have to order.',
  ],
  'result'          => [
    'title'  => 'people keep the lamp they borrow',
    'text'   => 'Find out in your own room, for 14 days.',
    'action' => ['label' => 'Borrow a Lamp', 'href' => '#cta'],
    'note'   => 'Not for you? We collect it for free.',
  ],
  'product'         => [
    'title'  => ['14 days', 'at home'],
    'text'   => 'See the lamp in your own light, beside your own sofa. Pay only if it stays.',
    'action' => ['label' => 'Try It at Home', 'href' => '#cta'],
    'note'   => 'No card needed.',
  ],
  'simple'          => [
    'title'  => 'Good light starts with one lamp',
    'text'   => 'Order before 3 pm, and it leaves our workshop today.',
    'action' => ['label' => 'Choose a Lamp', 'href' => '#cta'],
    'note'   => 'Free returns for 30 days.',
    'link'   => ['label' => 'Visit the Showroom', 'href' => '#cta'],
  ],
  // The label ends with the name of the color, such as Order in Clay. Each color has its own href, in $colors.
  'order'           => [
    'title'  => 'Which color is yours?',
    'text'   => 'One lamp, four colors. From $64.',
    'action' => ['label' => 'Order'],
    'note'   => 'Free returns for 30 days.',
  ],
  'deal'            => [
    'title'  => 'The desk set',
    'text'   => 'Three pieces that make a desk a good place to sit.',
    'action' => ['label' => 'Buy the Set', 'href' => '#cta'],
    'note'   => 'Until 31 January. Free delivery.',
  ],
  'collage'         => [
    'title'  => 'Made in small batches',
    'text'   => 'We make what we can finish by hand, and then we start the next one. The January batch is ready.',
    'action' => ['label' => 'Shop the January Batch', 'href' => '#cta'],
    'note'   => 'The next one comes in March.',
  ],
  'band'            => [
    'title'  => 'lamps repaired, not thrown away',
    'text'   => 'Loose switch, worn cable, chipped shade? Send it in, whatever its age.',
    'action' => ['label' => 'Book a Repair', 'href' => '#cta'],
    'note'   => 'You see the price before we start.',
  ],
  'glow'            => [
    'title'  => 'Make tonight a little warmer',
    'text'   => 'Lamps that dim with one touch, for the hours after dinner.',
    'action' => ['label' => 'Shop Table Lamps', 'href' => '#cta'],
    'note'   => 'Free delivery over $75.',
  ],
  'interface'       => [
    'title'  => 'Know where your lamp is',
    'text'   => 'Follow each delivery, book a repair and order the right bulb again, all in one place.',
    'action' => ['label' => 'Create an Account', 'href' => '#cta'],
    'note'   => 'You need only an email address.',
  ],
  'proof'           => [
    'title'  => 'The lamp people leave on',
    'text'   => 'Dims with one touch, and stays cool enough to move.',
    'action' => ['label' => 'Shop the Dome Lamp', 'href' => '#cta'],
    'note'   => 'From $64. Free returns for 30 days.',
  ],
  'landscape'       => [
    'title'  => 'See every lamp after dark',
    'text'   => 'The showroom stays open until 9 pm on Thursdays',
    'action' => ['label' => 'Book an Evening Visit', 'href' => '#cta'],
    'note'   => 'Free, and you can change the time until the same day.',
  ],
  'gallery'         => [
    'title'  => 'Made for every room',
    'text'   => 'Start with the room you use most.',
    'action' => ['label' => 'Shop by Room', 'href' => '#cta'],
    'note'   => 'Free delivery over $75.',
  ],
  'service'         => [
    'title'  => 'We bring it, set it up and keep it working',
    'text'   => 'One visit for everything you order, at a time that suits you.',
    'action' => ['label' => 'Book a Visit', 'href' => '#cta'],
    'note'   => 'Free with orders over $250.',
    'link'   => ['label' => 'See All Services', 'href' => '#cta'],
  ],
];
$offer  = $offers[$view];

// Portraits and portraits below views. Keep the quotes under about 90 characters.
$people = [
  'henry'     => ['role' => 'Kept the slate lamp', 'text' => 'I borrowed one for my desk. It never went back.'],
  'mei_ling'  => ['role' => 'Kept the white lamp', 'text' => 'The large one was too big for my shelf. They swapped it the same week.'],
  'samuel'    => ['role' => 'Kept two lamps', 'text' => 'After three evenings I had asked for a second one.'],
  'salmah'    => ['role' => 'Kept the sage lamp', 'text' => 'On a screen I would have picked clay. In my room it had to be sage.'],
  'marcus'    => ['role' => 'Kept 16 lamps', 'text' => 'We tried one in a meeting room, then ordered for the whole office.'],
  'rania'     => ['role' => 'Kept the clay lamp', 'text' => 'My guests asked about it before I had decided. That decided it.'],
  'callum'    => ['role' => 'Sent it back', 'text' => 'It was not for me. They collected it on Tuesday, and that was that.'],
  'kavitha'   => ['role' => 'Kept the clay lamp', 'text' => 'Two weeks was enough to see it in the morning, at night and in the rain.'],
  'zainuddin' => ['role' => 'Kept the white lamp', 'text' => 'I could test if it was bright enough to read by. It is.'],
  'teresa'    => ['role' => 'Kept the sage lamp', 'text' => 'I moved it to a new room every day. It stayed in the kitchen.'],
  'arjun'     => ['role' => 'Kept the slate lamp', 'text' => 'I had the box ready to send it back. Now the box is in the attic.'],
  'grace'     => ['role' => 'Kept the white lamp', 'text' => 'My desk is tiny, so I had to see it there first. It fits.'],
  'abena'     => ['role' => 'Kept the clay lamp', 'text' => 'I forgot that it was a trial until they wrote to ask.'],
];

// One list of people per column, from left to right. From sm, above lowers a column and below lifts it, so the row makes
// a wave.
$portrait_columns = [
  ['above' => 'sm:mt-10', 'below' => 'sm:mb-10', 'people' => ['henry', 'grace']],
  ['above' => 'sm:mt-2', 'below' => 'sm:mb-2', 'people' => ['mei_ling', 'teresa']],
  ['above' => 'sm:mt-8', 'below' => 'sm:mb-8', 'people' => ['samuel']],
  ['above' => 'sm:mt-3', 'below' => 'sm:mb-3', 'people' => ['salmah']],
  ['above' => 'sm:mt-6', 'below' => 'sm:mb-6', 'people' => ['marcus']],
  ['above' => 'sm:mt-3', 'below' => 'sm:mb-3', 'people' => ['rania']],
  ['above' => 'sm:mt-8', 'below' => 'sm:mb-8', 'people' => ['callum']],
  ['above' => 'sm:mt-2', 'below' => 'sm:mb-2', 'people' => ['kavitha', 'arjun']],
  ['above' => 'sm:mt-10', 'below' => 'sm:mb-10', 'people' => ['zainuddin', 'abena']],
];
$portrait_selected = 'marcus';

// Colors behind the cut-out portraits. They take turns.
$tints = ['#f0d9cd', '#dce3d8', '#d5dae2', '#f1e3c4', '#dddcd8'];

// Quote view.
$quote = [
  'person' => 'thandi',
  'role'   => 'Interior designer',
  'text'   => 'I sent a floor plan on Monday. By Friday the whole cafe was chosen, priced and on its way.',
];

// Result view. filled of the total lamps are colored in, so the number is also a picture.
$result         = ['filled' => 9, 'total' => 10];
$result_picture = [
  'src' => 'samples/homeware/dome-table-lamp-pair-sage.webp',
  'alt' => 'A large and a small dome table lamp in sage green',
];
$result_quote   = [
  'person' => 'aisyah',
  'role'   => 'Kept both sizes',
  'text'   => 'I planned to send one back. I still have not chosen which.',
];

// Product view: what happens on the first and the last day.
$product_picture = ['src' => 'samples/homeware/dome-table-lamp-clay.webp', 'alt' => 'Dome table lamp in clay'];
$trial_days      = 14;
$trial_steps     = [
  ['label' => 'Day 1', 'text' => 'It arrives, with a bulb'],
  ['label' => 'Day 14', 'text' => 'Keep it, or we collect it'],
];

// Order view: the first color is selected. tint is the color of the panel, light enough for dark text.
$colors = [
  ['name' => 'Clay', 'color' => '#d59a7c', 'tint' => '#f0d9cd', 'picture' => 'samples/homeware/dome-table-lamp-clay.webp', 'href' => '#cta'],
  ['name' => 'Sage', 'color' => '#a9b8a0', 'tint' => '#dce3d8', 'picture' => 'samples/homeware/dome-table-lamp-sage.webp', 'href' => '#cta'],
  ['name' => 'Slate', 'color' => '#8492a6', 'tint' => '#d5dae2', 'picture' => 'samples/homeware/dome-table-lamp-slate.webp', 'href' => '#cta'],
  ['name' => 'Chalk', 'color' => '#ffffff', 'tint' => '#dddcd8', 'picture' => 'samples/homeware/dome-table-lamp.webp', 'href' => '#cta'],
];

// Shows what belongs to the checked color: [tint and picture, picture, action]. Written in full so Tailwind finds them.
$shown_by_color = [
  ['group-has-[.cta-order-swatch:nth-child(1)_:checked]/order:opacity-100', 'group-has-[.cta-order-swatch:nth-child(1)_:checked]/order:visible', 'group-has-[.cta-order-swatch:nth-child(1)_:checked]/order:inline-flex'],
  ['group-has-[.cta-order-swatch:nth-child(2)_:checked]/order:opacity-100', 'group-has-[.cta-order-swatch:nth-child(2)_:checked]/order:visible', 'group-has-[.cta-order-swatch:nth-child(2)_:checked]/order:inline-flex'],
  ['group-has-[.cta-order-swatch:nth-child(3)_:checked]/order:opacity-100', 'group-has-[.cta-order-swatch:nth-child(3)_:checked]/order:visible', 'group-has-[.cta-order-swatch:nth-child(3)_:checked]/order:inline-flex'],
  ['group-has-[.cta-order-swatch:nth-child(4)_:checked]/order:opacity-100', 'group-has-[.cta-order-swatch:nth-child(4)_:checked]/order:visible', 'group-has-[.cta-order-swatch:nth-child(4)_:checked]/order:inline-flex'],
];

// Deal view: the prices are finished text. The saving is the price of the mug.
$deal = [
  'badge' => 'The mug is free',
  'items' => ['Dome Table Lamp, 24 cm', 'Storage Canister', 'Everyday Mug'],
  'price' => ['current' => '$96', 'old' => '$114', 'saving' => 'Save $18'],
  'alt'   => 'A white dome table lamp between a storage canister and a mug',
];

// Collage view: the first picture is the tall one. class is how the picture fills its tile.
$collage = [
  ['src' => 'samples/homeware/stool-stack.webp', 'alt' => 'Round stools in a stack', 'color' => '#a9b8a0', 'class' => 'scale-150 object-contain sm:scale-110'],
  ['src' => 'samples/homeware/rounded-vase.webp', 'alt' => 'Rounded vase', 'color' => '#d59a7c', 'class' => 'scale-125 object-contain'],
  ['src' => 'samples/homeware/desk-flat-lay.webp', 'alt' => 'Notebook, pen, mug and bowl on a desk', 'color' => '#8492a6', 'class' => 'scale-120 object-contain sm:scale-100 sm:object-cover'],
];

// Band view.
$band = [
  'number' => '2,140',
  'stats'  => [
    ['value' => '6 days', 'label' => 'from your door and back again'],
    ['value' => '$0', 'label' => 'for any repair in the first five years'],
  ],
];

// Interface view: one order, as the account page shows it.
$order = [
  'title'   => 'Out for delivery',
  'number'  => 'Order HM-2048',
  'badge'   => ['label' => 'Today by 18:00', 'variant' => 'info'],
  'current' => 3,
  'steps'   => [
    ['label' => 'Ordered', 'description' => '28 Dec, 09:24'],
    ['label' => 'Shipped', 'description' => '30 Dec, 14:02'],
    ['label' => 'Out for delivery', 'description' => 'Today, 07:48', 'icon' => 'truck'],
    ['label' => 'Delivered'],
  ],
  'product' => [
    'name'   => 'Dome Table Lamp',
    'detail' => 'Sage, 32 cm',
    'image'  => asset('samples/homeware/dome-table-lamp-sage.webp'),
    'price'  => ['current' => '$84'],
  ],
];

// Proof view.
$proof = [
  'people'  => ['grace', 'arjun', 'salmah', 'callum'],
  'rating'  => 4.8,
  'text'    => '4.8 from 1,284 reviews',
  'picture' => ['src' => 'samples/homeware/evening-lamp.webp', 'alt' => 'A lit dome table lamp in a dark room'],
];

// Landscape view: two or three promises, in a few words each.
$landscape = [
  'promises' => ['Every lamp lit', 'All four colors', 'Tea on the sofa'],
  'picture'  => ['src' => 'samples/homeware/evening-room.webp', 'alt' => 'A sofa beside a lit lamp in a dark room'],
];

// Gallery view: class sets the height from lg. Keep a short one at each end.
$rooms = [
  ['picture' => 'room-living', 'alt' => 'Living room with a sofa and a clay lamp', 'class' => 'lg:aspect-square'],
  ['picture' => 'room-bedroom', 'alt' => 'Bedroom with a sage lamp beside the bed', 'class' => 'lg:aspect-3/4'],
  ['picture' => 'room-entry', 'alt' => 'Entry with a mirror and a slate lamp', 'class' => 'lg:aspect-2/3'],
  ['picture' => 'room-dining', 'alt' => 'Dining table with two stools and a slate bowl', 'class' => 'lg:aspect-5/6'],
  ['picture' => 'room-kitchen', 'alt' => 'Kitchen counter below a shelf with three mugs', 'class' => 'lg:aspect-3/4'],
  ['picture' => 'room-reading', 'alt' => 'Armchair with a sage cushion beside a tall vase', 'class' => 'lg:aspect-square'],
];

// Service view: class sets the size of the picture in its tile.
$services = [
  ['title' => 'Delivery', 'text' => 'Two people carry it to the room you choose, and take the box away.', 'picture' => 'service-delivery', 'alt' => 'Clay lamp in an open box', 'color' => '#a9b8a0', 'class' => 'sm:p-container'],
  ['title' => 'Setup', 'text' => 'We put up the shelves, level them and check every screw.', 'picture' => 'service-setup', 'alt' => 'Shelf, two brackets, four screws and a screwdriver', 'color' => '#8492a6', 'class' => 'sm:p-container'],
  ['title' => 'Repair', 'text' => 'Something broke? We fix it, or bring the part that you need.', 'picture' => 'service-repair', 'alt' => 'Slate lamp in parts, with a bulb', 'color' => '#dcc7a3', 'class' => ''],
];

$is_portraits  = in_array($view, ['portraits', 'portraits-below'], true);
$title_classes = 'cta-title text-public-title text-balance sm:text-5xl sm:font-semibold';
$section_class = class_names(
  'cta w-full text-base text-body js-cta',
  ['band' => 'bg-ink', 'gallery' => 'bg-surface'][$view] ?? 'mx-auto px-gutter py-page-y',
  $is_portraits ? 'max-w-page' : '',
  $is_portraits || in_array($view, ['band', 'gallery'], true) ? '' : 'max-w-wide'
);
?>
<?php // The button, then the note that answers the last doubt. ?>
<?php $render_action = function (string $variant, string $note_class, string $class = '') use ($offer): void { ?>
  <div class="<?= e(class_names('cta-action grid gap-inset', $class)); ?>">
    <?php component('button', $offer['action'] + ['variant' => $variant, 'size' => 'lg', 'class' => 'cta-button']); ?>
    <p class="<?= e('cta-note text-balance ' . $note_class); ?>"><?= e($offer['note']); ?></p>
  </div>
<?php }; ?>

<?php // Picture, name and role of the person behind a quote. The colors come from the surface around it. ?>
<?php $render_person = function (array $item, string $name_class, string $role_class): void { ?>
  <?php $person = sample_person($item['person'], 'sm'); ?>
  <figcaption class="cta-person flex items-center gap-inset">
    <?php component('avatar', $person + ['size' => 'lg', 'decorative' => true, 'class' => 'cta-avatar']); ?>
    <span class="cta-person-text grid min-w-0">
      <span class="<?= e('cta-name text-group-title ' . $name_class); ?>"><?= e($person['name']); ?></span>
      <span class="<?= e('cta-role ' . $role_class); ?>"><?= e($item['role']); ?></span>
    </span>
  </figcaption>
<?php }; ?>

<section class="<?= e($section_class); ?>" id="cta" aria-labelledby="cta-title">
  <?php if ($is_portraits): ?>
    <?php $is_below = $view === 'portraits-below'; ?>
    <?php $portrait_keys = array_merge(...array_column($portrait_columns, 'people')); ?>
    <?php $selected = (int) array_search($portrait_selected, $portrait_keys, true); ?>
    <?php $index = 0; ?>
    <?php ob_start(); ?>
    <?php // On a phone the columns dissolve, and the portraits wrap in rows of five. ?>
    <div
      class="<?= e('cta-portraits flex flex-wrap justify-center gap-related sm:flex-nowrap sm:gap-inset lg:gap-item ' . ($is_below ? 'mt-section sm:mt-group sm:items-end lg:-mt-item' : 'sm:items-start') . ' js-tabs-list'); ?>"
      role="tablist"
      aria-label="People who borrowed a lamp"
    >
      <?php foreach ($portrait_columns as $column): ?>
        <div class="<?= e('cta-portrait-column contents sm:grid sm:min-w-0 sm:flex-1 sm:gap-inset lg:gap-item ' . $column[$is_below ? 'below' : 'above']); ?>" role="presentation">
          <?php foreach ($column['people'] as $key): ?>
            <?php $person = sample_person($key, ''); ?>
            <button
              class="cta-portrait group/portrait relative block aspect-square w-[calc((100%-2rem)/5)] cursor-pointer overflow-hidden rounded-container-lg outline-offset-2 outline-ring focus-visible:outline-2 aria-selected:bg-primary! sm:aspect-4/5 sm:w-full js-tabs-tab js-cta-enter"
              id="<?= e('cta-tab-' . $index); ?>"
              style="<?= e('background-color: ' . $tints[$index % count($tints)]); ?>"
              type="button"
              role="tab"
              aria-label="<?= e($person['name']); ?>"
              aria-selected="<?= $index === $selected ? 'true' : 'false'; ?>"
              aria-controls="<?= e('cta-panel-' . $index); ?>"
              tabindex="<?= $index === $selected ? '0' : '-1'; ?>"
            >
              <?php // The selected one is larger, so color is not the only sign. ?>
              <img
                class="cta-portrait-image absolute inset-x-0 bottom-0 w-full origin-bottom transition-transform duration-normal ease-move group-hover/portrait:scale-110 group-aria-selected/portrait:scale-125 motion-reduce:transition-none"
                src="<?= e($person['src']); ?>"
                alt=""
                width="600"
                height="600"
              >
            </button>
            <?php $index++; ?>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php $portraits_html = ob_get_clean(); ?>

    <?= $is_below ? '' : $portraits_html; ?>
    <?php // The text reaches into the curve of the wave, so it stays on top. ?>
    <div class="<?= e('cta-main relative z-1 mx-auto grid max-w-reading justify-items-center gap-group text-center lg:max-w-medium ' . ($is_below ? '' : 'mt-section sm:mt-group lg:-mt-item')); ?>">
      <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
      <?php // The height fits the longest quote, so the offer below stays in place. ?>
      <div class="cta-quotes grid min-h-28 w-full content-start sm:min-h-24">
        <?php foreach ($portrait_keys as $index => $key): ?>
          <div
            class="cta-quote rounded-control outline-ring transition duration-slow ease-enter focus-visible:outline-2 focus-visible:outline-offset-2 starting:translate-y-6 starting:opacity-0 motion-reduce:transition-none"
            id="<?= e('cta-panel-' . $index); ?>"
            role="tabpanel"
            aria-labelledby="<?= e('cta-tab-' . $index); ?>"
            <?= $index === $selected ? '' : 'hidden'; ?>
          >
            <figure class="cta-quote-figure grid gap-inset">
              <blockquote class="cta-quote-text text-xl text-pretty text-strong"><?= e('“' . $people[$key]['text'] . '”'); ?></blockquote>
              <figcaption class="cta-quote-person text-muted">
                <span class="cta-name font-medium text-strong"><?= e(sample_person($key)['name']); ?></span>
                · <?= e($people[$key]['role']); ?>
              </figcaption>
            </figure>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="cta-offer grid justify-items-center gap-item">
        <p class="cta-text text-lg"><?= e($offer['text']); ?></p>
        <?php $render_action('primary', 'text-muted', 'justify-items-center'); ?>
      </div>
    </div>
    <?= $is_below ? $portraits_html : ''; ?>

  <?php elseif ($view === 'quote'): ?>
    <div class="cta-panel grid gap-section rounded-container-lg bg-ink p-container-lg sm:p-section lg:grid-cols-12 lg:items-end lg:p-page-y js-cta-enter">
      <figure class="cta-quote grid gap-section lg:col-span-7">
        <div class="cta-quote-body grid gap-group">
          <?php component('rating', ['value' => 5, 'value_hidden' => true, 'size' => 'lg', 'class' => 'cta-rating']); ?>
          <?php // Larger than the type scale from lg, because the quote is the picture of this view. ?>
          <blockquote class="cta-quote-text text-page-title text-pretty text-on-ink sm:text-5xl sm:font-semibold lg:text-[3.25rem] lg:leading-[1.1]"><?= e('“' . $quote['text'] . '”'); ?></blockquote>
        </div>
        <?php $render_person($quote, 'text-on-ink', 'text-on-ink-body'); ?>
      </figure>
      <div class="cta-card grid gap-group rounded-container bg-surface p-container-lg sm:p-container-xl lg:col-span-5 lg:col-start-8 xl:col-span-4 xl:col-start-9">
        <div class="cta-card-text grid gap-related">
          <h2 class="cta-title text-page-title text-balance text-strong" id="cta-title"><?= e($offer['title']); ?></h2>
          <p class="cta-text text-lg text-pretty"><?= e($offer['text']); ?></p>
        </div>
        <?php $render_action('primary', 'text-center text-muted'); ?>
      </div>
    </div>

  <?php elseif ($view === 'result'): ?>
    <div class="cta-panels grid gap-item lg:grid-cols-12">
      <?php // The offer comes first in the page, so a phone shows the button before the picture. ?>
      <div class="cta-result flex flex-col justify-between gap-section rounded-container-lg bg-primary p-container-lg sm:p-section lg:order-last lg:col-span-7 js-cta-enter">
        <div class="cta-result-main grid gap-group">
          <h2 class="cta-title grid gap-inset text-on-primary" id="cta-title">
            <?php // Larger than the type scale, because the number is the picture of this panel. ?>
            <span class="cta-result-number text-[clamp(4.5rem,11vw,9rem)] leading-none font-semibold tracking-tighter"><?= e($result['filled'] . ' in ' . $result['total']); ?></span>
            <span class="cta-result-label text-page-title text-balance sm:text-public-title"><?= e($offer['title']); ?></span>
          </h2>
          <div class="cta-result-lamps flex gap-tight sm:gap-related" aria-hidden="true">
            <?php for ($number = 1; $number <= $result['total']; $number++): ?>
              <svg
                class="<?= e(class_names(
                  'cta-result-lamp h-auto w-full max-w-9 text-on-primary',
                  $number <= $result['filled'] ? 'fill-current' : 'fill-none'
                )); ?>"
                viewBox="0 0 24 32"
                stroke="currentColor"
                stroke-width="1.5"
              >
                <path d="M2 13a10 10 0 0 1 20 0Z" />
                <path d="M12 13v5" />
                <circle cx="12" cy="24" r="6" />
              </svg>
            <?php endfor; ?>
          </div>
        </div>
        <div class="cta-result-offer grid gap-group sm:flex sm:items-end sm:justify-between">
          <div class="cta-result-text grid gap-tight text-on-primary-body">
            <p class="cta-text text-lg text-on-primary"><?= e($offer['text']); ?></p>
            <p class="cta-note"><?= e($offer['note']); ?></p>
          </div>
          <?php component('button', $offer['action'] + [
            'variant' => 'secondary',
            'size'    => 'lg',
            'class'   => 'cta-button [--color-ring:var(--text-color-on-primary)]',
          ]); ?>
        </div>
      </div>
      <figure class="cta-story flex flex-col overflow-hidden rounded-container-lg bg-primary-subtle lg:col-span-5 js-cta-enter">
        <div class="cta-story-media relative min-h-64 grow lg:min-h-80">
          <img
            class="cta-story-picture absolute inset-0 size-full scale-125 object-contain"
            src="<?= e(asset($result_picture['src'])); ?>"
            alt="<?= e($result_picture['alt']); ?>"
            loading="lazy"
          >
        </div>
        <div class="cta-story-card m-container grid gap-item rounded-container bg-surface p-container-lg">
          <blockquote class="cta-quote-text text-content-title text-pretty text-strong"><?= e('“' . $result_quote['text'] . '”'); ?></blockquote>
          <?php $render_person($result_quote, 'text-strong', 'text-muted'); ?>
        </div>
      </figure>
    </div>

  <?php elseif ($view === 'product'): ?>
    <div class="cta-panel grid justify-items-center gap-group rounded-container-lg bg-surface px-container-lg py-section sm:px-section lg:py-page-y">
      <?php // The product stands between the two halves of the title. On a phone the title is on top of it. ?>
      <div class="cta-hero grid w-full items-center justify-items-center lg:grid-cols-[1fr_22rem_1fr]">
        <h2 class="cta-title text-center text-[clamp(3rem,15vw,7rem)] leading-none font-semibold tracking-tighter text-strong lg:col-span-3 lg:col-start-1 lg:row-start-1 lg:grid lg:w-full lg:grid-cols-subgrid lg:text-[clamp(5rem,7.5vw,6.5rem)]" id="cta-title">
          <span class="cta-title-start whitespace-nowrap lg:justify-self-end"><?= e($offer['title'][0]); ?></span>
          <span class="cta-title-end whitespace-nowrap lg:col-start-3 lg:justify-self-start"><?= e($offer['title'][1]); ?></span>
        </h2>
        <img
          class="cta-product w-full max-w-72 lg:col-start-2 lg:row-start-1 lg:max-w-none js-cta-enter"
          src="<?= e(asset($product_picture['src'])); ?>"
          alt="<?= e($product_picture['alt']); ?>"
          width="1200"
          height="1200"
          loading="lazy"
        >
      </div>
      <div class="cta-trial grid w-full max-w-reading gap-inset">
        <div class="cta-trial-days flex gap-tight sm:gap-related" aria-hidden="true">
          <?php for ($day = 1; $day <= $trial_days; $day++): ?>
            <span class="<?= e(class_names('cta-trial-day h-2 flex-1 rounded-full', in_array($day, [1, $trial_days], true) ? 'bg-primary' : 'bg-primary-subtle-hover')); ?>"></span>
          <?php endfor; ?>
        </div>
        <ol class="cta-trial-steps flex justify-between gap-item" role="list">
          <?php foreach ($trial_steps as $index => $step): ?>
            <li class="<?= e(class_names('cta-trial-step grid content-start', $index > 0 ? 'text-right' : '')); ?>">
              <span class="cta-trial-label text-group-title text-strong"><?= e($step['label']); ?></span>
              <span class="cta-trial-text text-pretty"><?= e($step['text']); ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
      <p class="cta-text max-w-medium text-center text-lg text-balance"><?= e($offer['text']); ?></p>
      <?php $render_action('primary', 'text-muted', 'justify-items-center'); ?>
    </div>

  <?php elseif ($view === 'order'): ?>
    <?php // The classes in $shown_by_color follow the checked color, so the choice needs no JavaScript. ?>
    <div class="cta-panel group/order relative grid justify-items-center gap-group overflow-hidden rounded-container-lg bg-surface px-container-lg py-section text-center sm:px-section js-cta-enter">
      <?php foreach ($colors as $index => $color): ?>
        <div
          class="<?= e('cta-order-tint absolute inset-0 opacity-0 transition-opacity duration-slow ease-move motion-reduce:transition-none ' . $shown_by_color[$index][0]); ?>"
          style="background-color: <?= e($color['tint']); ?>"
          aria-hidden="true"
        ></div>
      <?php endforeach; ?>
      <div class="cta-order-text relative grid gap-related">
        <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
        <p class="cta-text text-lg text-pretty text-strong"><?= e($offer['text']); ?></p>
      </div>
      <?php // The pictures lie on top of each other. Their empty space is cut off with a negative margin. ?>
      <div class="cta-order-pictures relative -my-8 grid w-full max-w-80 sm:-my-12 sm:max-w-96 lg:max-w-[28rem]">
        <?php foreach ($colors as $index => $color): ?>
          <img
            class="<?= e('cta-order-picture invisible col-start-1 row-start-1 w-full opacity-0 transition-[opacity,visibility] duration-slow ease-move motion-reduce:transition-none ' . $shown_by_color[$index][0] . ' ' . $shown_by_color[$index][1]); ?>"
            src="<?= e(asset($color['picture'])); ?>"
            alt="<?= e('Dome table lamp in ' . strtolower($color['name'])); ?>"
            width="1200"
            height="1200"
          >
        <?php endforeach; ?>
      </div>
      <fieldset class="cta-order-colors relative">
        <legend class="cta-order-legend sr-only">Color</legend>
        <div class="cta-order-swatches flex items-center gap-tight rounded-full bg-surface p-tight shadow-raised">
          <?php foreach ($colors as $index => $color): ?>
            <label class="cta-order-swatch grid size-control-lg cursor-pointer place-items-center rounded-full border-2 border-transparent outline-ring transition-colors duration-fast hover:border-control has-checked:border-inverse has-focus-visible:outline-2 has-focus-visible:outline-offset-2 motion-reduce:transition-none">
              <input
                class="cta-order-control sr-only"
                type="radio"
                name="cta-color"
                value="<?= e($color['name']); ?>"
                aria-label="<?= e($color['name']); ?>"
                <?= $index === 0 ? 'checked' : ''; ?>
              >
              <span class="cta-order-swatch-color size-8 rounded-full overlay-border forced-color-adjust-none" style="background-color: <?= e($color['color']); ?>"></span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <div class="cta-action relative grid justify-items-center gap-inset">
        <?php // One link per color, and only the one of the checked color shows. So the choice goes along to the shop. ?>
        <?php foreach ($colors as $index => $color): ?>
          <?php component('button', [
            'label'   => $offer['action']['label'] . ' in ' . $color['name'],
            'href'    => $color['href'],
            'variant' => 'dark',
            'size'    => 'lg',
            'class'   => 'cta-button hidden ' . $shown_by_color[$index][2],
          ]); ?>
        <?php endforeach; ?>
        <p class="cta-note text-strong"><?= e($offer['note']); ?></p>
      </div>
    </div>

  <?php elseif ($view === 'deal'): ?>
    <div class="cta-panel grid overflow-hidden rounded-container-lg bg-surface lg:grid-cols-2 js-cta-enter">
      <div class="cta-deal-main grid content-center justify-items-start gap-group p-container-lg sm:p-section lg:py-page-y">
        <div class="cta-deal-text grid justify-items-start gap-inset">
          <?php component('badge', ['label' => $deal['badge'], 'variant' => 'success', 'size' => 'md', 'class' => 'cta-deal-badge']); ?>
          <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
          <p class="cta-text text-lg text-pretty"><?= e($offer['text']); ?></p>
        </div>
        <ul class="cta-deal-items grid gap-related text-lg text-strong" role="list">
          <?php foreach ($deal['items'] as $item): ?>
            <li class="cta-deal-item flex items-center gap-related">
              <?php component('icon', ['name' => 'check', 'class' => 'cta-deal-icon text-success']); ?>
              <?= e($item); ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php component('price', $deal['price'] + ['size' => 'xl', 'class' => 'cta-deal-price']); ?>
        <?php $render_action('primary', 'text-muted', 'justify-items-start'); ?>
      </div>
      <?php // Each product is placed so that all three stand on one floor. The numbers allow for the space in each file. ?>
      <div class="cta-deal-media flex items-center bg-[#d59a7c] forced-color-adjust-none" role="img" aria-label="<?= e($deal['alt']); ?>">
        <div class="cta-deal-set relative mx-auto aspect-4/3 w-full max-w-xl">
          <img class="cta-deal-canister absolute bottom-[8%] left-[2%] w-[46%]" src="<?= e(asset('samples/homeware/storage-canister.webp')); ?>" alt="" width="1200" height="1200" loading="lazy">
          <img class="cta-deal-lamp absolute bottom-[2%] left-[12.5%] w-3/4" src="<?= e(asset('samples/homeware/dome-table-lamp.webp')); ?>" alt="" width="1200" height="1200" loading="lazy">
          <img class="cta-deal-mug absolute bottom-[-1%] left-[54%] w-2/5" src="<?= e(asset('samples/homeware/straight-sided-mug.webp')); ?>" alt="" width="1200" height="1200" loading="lazy">
        </div>
      </div>
    </div>

  <?php elseif ($view === 'collage'): ?>
    <div class="cta-collage grid gap-item lg:grid-cols-12">
      <div class="cta-collage-main flex flex-col justify-between gap-section rounded-container-lg bg-surface p-container-lg sm:p-section lg:col-span-5 js-cta-enter">
        <div class="cta-collage-text grid gap-inset">
          <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
          <p class="cta-text text-lg text-pretty"><?= e($offer['text']); ?></p>
        </div>
        <?php $render_action('primary', 'text-muted', 'justify-items-start'); ?>
      </div>
      <div class="cta-collage-pictures grid grid-cols-2 gap-item lg:col-span-7">
        <?php foreach ($collage as $index => $picture): ?>
          <div
            class="<?= e(class_names('cta-collage-tile relative overflow-hidden rounded-container-lg js-cta-enter', $index === 0 ? 'row-span-2 min-h-80 sm:min-h-[32rem]' : 'min-h-36')); ?>"
            style="background-color: <?= e($picture['color']); ?>"
          >
            <img
              class="<?= e('cta-collage-picture absolute inset-0 size-full ' . $picture['class']); ?>"
              src="<?= e(asset($picture['src'])); ?>"
              alt="<?= e($picture['alt']); ?>"
              loading="lazy"
            >
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  <?php elseif ($view === 'band'): ?>
    <div class="cta-band-inner mx-auto grid w-full max-w-page items-center gap-section px-gutter py-page-y lg:grid-cols-12 js-cta-enter">
      <div class="cta-band-main grid gap-group lg:col-span-8">
        <h2 class="cta-title grid items-center gap-item text-on-ink sm:flex sm:gap-group" id="cta-title">
          <?php // Larger than the type scale, because the number is the picture of this view. ?>
          <span class="cta-band-number text-[clamp(4.5rem,10vw,8rem)] leading-none font-semibold tracking-tighter text-(--color-ink-accent)"><?= e($band['number']); ?></span>
          <span class="cta-band-label max-w-72 text-page-title text-balance sm:text-public-title"><?= e($offer['title']); ?></span>
        </h2>
        <div class="cta-band-offer grid justify-items-start gap-group">
          <p class="cta-text max-w-medium text-lg text-pretty text-on-ink-body"><?= e($offer['text']); ?></p>
          <div class="cta-action flex flex-wrap items-center gap-x-item gap-y-inset">
            <?php component('button', $offer['action'] + [
              'variant' => 'secondary',
              'size'    => 'lg',
              'class'   => 'cta-button [--color-ring:var(--text-color-on-ink)]',
            ]); ?>
            <p class="cta-note text-on-ink-body"><?= e($offer['note']); ?></p>
          </div>
        </div>
      </div>
      <dl class="cta-band-stats divide-y divide-ink-accent/30 lg:col-span-4">
        <?php foreach ($band['stats'] as $stat): ?>
          <div class="cta-band-stat flex flex-col-reverse gap-tight py-row-y-lg first:pt-0 last:pb-0">
            <dt class="cta-band-stat-label text-on-ink-body"><?= e($stat['label']); ?></dt>
            <dd class="cta-band-stat-value text-public-title text-on-ink tabular-nums"><?= e($stat['value']); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>

  <?php elseif ($view === 'glow'): ?>
    <?php ob_start(); ?>
    <h2 class="<?= e($title_classes . ' max-w-content lg:text-[4.5rem] lg:leading-[1.05]'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
    <p class="cta-text max-w-medium text-lg text-pretty sm:text-xl"><?= e($offer['text']); ?></p>
    <?php $render_action('dark', '', 'justify-items-center'); ?>
    <?php // Warm light from below, as from a lamp just out of view. The middle stays light, so the text is easy to read. ?>
    <?php component('glow', [
      'preset'  => 'lamp',
      'content' => ob_get_clean(),
      'class'   => 'cta-panel grid justify-items-center gap-group rounded-container-lg overlay-border px-container-lg py-page-y text-center sm:px-section lg:py-24 js-cta-enter',
    ]); ?>

  <?php elseif ($view === 'interface'): ?>
    <div class="cta-panel grid overflow-hidden rounded-container-lg bg-surface lg:grid-cols-12 js-cta-enter">
      <div class="cta-interface-main grid content-center gap-group p-container-lg sm:p-section lg:order-last lg:col-span-6 lg:py-page-y">
        <div class="cta-interface-text grid gap-inset">
          <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
          <p class="cta-text text-lg text-pretty"><?= e($offer['text']); ?></p>
        </div>
        <?php $render_action('primary', 'text-muted', 'justify-items-start'); ?>
      </div>
      <?php // A real part of the account page, so people see what they get. Replace it with one of your own screens. ?>
      <div class="cta-interface-media grid place-items-center bg-primary-subtle p-container sm:p-section lg:col-span-6">
        <div class="cta-order-card grid w-full max-w-narrow gap-group rounded-container-lg bg-surface p-container-md shadow-popover" role="group" aria-label="Example of an order">
          <div class="cta-order-card-header flex items-start justify-between gap-item">
            <div class="cta-order-card-title grid gap-tight">
              <p class="cta-order-card-status text-content-title text-strong"><?= e($order['title']); ?></p>
              <p class="cta-order-card-number text-muted"><?= e($order['number']); ?></p>
            </div>
            <?php component('badge', $order['badge'] + ['class' => 'cta-order-card-badge shrink-0']); ?>
          </div>
          <?php component('stepper', [
            'label'   => 'Delivery',
            'variant' => 'vertical',
            'current' => $order['current'],
            'steps'   => $order['steps'],
            'class'   => 'cta-order-card-steps',
          ]); ?>
          <div class="cta-order-card-product border-t border-border pt-container-md">
            <?php component('item-product', $order['product']); ?>
          </div>
        </div>
      </div>
    </div>

  <?php elseif ($view === 'proof'): ?>
    <?php // The panel has the color of the wall in the picture, so on a small screen the picture fades into it below the text. ?>
    <div class="cta-panel relative isolate flex flex-col overflow-hidden rounded-container-lg bg-[#0a101a] lg:min-h-[34rem] lg:justify-center js-cta-enter">
      <div class="cta-proof-main grid justify-items-start gap-group p-container-lg sm:p-section lg:max-w-reading lg:p-page-y">
        <div class="cta-proof-text grid gap-inset">
          <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
          <p class="cta-text max-w-medium text-lg text-pretty text-on-ink-body"><?= e($offer['text']); ?></p>
        </div>
        <div class="cta-action grid gap-inset">
          <?php component('button', $offer['action'] + [
            'variant' => 'secondary',
            'size'    => 'lg',
            'class'   => 'cta-button justify-self-start [--color-ring:var(--text-color-on-ink)]',
          ]); ?>
          <p class="cta-note text-on-ink-body"><?= e($offer['note']); ?></p>
        </div>
        <div class="cta-proof-people flex flex-wrap items-center gap-x-item gap-y-inset">
          <?php component('avatar-group', [
            'label' => 'Some of our customers',
            'items' => array_map(fn (string $person): array => sample_person($person), $proof['people']),
            'class' => 'cta-proof-avatars',
          ]); ?>
          <div class="cta-proof-score grid gap-tight">
            <?php component('rating', ['value' => $proof['rating'], 'value_hidden' => true, 'class' => 'cta-rating']); ?>
            <p class="cta-proof-count text-on-ink-body"><?= e($proof['text']); ?></p>
          </div>
        </div>
      </div>
      <img
        class="cta-proof-picture aspect-4/3 w-full object-cover object-[85%_100%] max-lg:mask-t-from-75% lg:absolute lg:inset-0 lg:-z-1 lg:aspect-auto lg:size-full lg:object-[100%_70%]"
        src="<?= e(asset($proof['picture']['src'])); ?>"
        alt="<?= e($proof['picture']['alt']); ?>"
        width="1536"
        height="1024"
        loading="lazy"
      >
    </div>

  <?php elseif ($view === 'landscape'): ?>
    <?php // From lg the picture fills the panel: the title is on the wall, and the card stands on the floor. ?>
    <div class="cta-panel relative isolate flex flex-col overflow-hidden rounded-container-lg bg-[#0a101a] lg:min-h-[46rem] lg:justify-between js-cta-enter">
      <div class="cta-landscape-text grid justify-items-center gap-group px-container-lg pt-section text-center sm:px-section lg:pt-page-y">
        <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
        <ul class="cta-landscape-promises flex flex-wrap justify-center gap-x-group gap-y-related text-on-ink" role="list">
          <?php foreach ($landscape['promises'] as $promise): ?>
            <li class="cta-landscape-promise flex items-center gap-related">
              <?php component('icon', ['name' => 'check', 'class' => 'cta-landscape-icon text-ink-accent']); ?>
              <?= e($promise); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <img
        class="cta-landscape-picture aspect-3/2 w-full object-cover object-bottom max-lg:mask-y-from-85% lg:absolute lg:inset-0 lg:-z-1 lg:aspect-auto lg:size-full"
        src="<?= e(asset($landscape['picture']['src'])); ?>"
        alt="<?= e($landscape['picture']['alt']); ?>"
        width="1536"
        height="1024"
        loading="lazy"
      >
      <div class="cta-landscape-card m-container grid gap-item rounded-container bg-surface p-container-md sm:flex sm:items-center sm:justify-between sm:gap-group lg:m-container-lg">
        <div class="cta-landscape-offer grid gap-tight">
          <p class="cta-text text-content-title text-pretty text-strong"><?= e($offer['text']); ?></p>
          <p class="cta-note text-muted"><?= e($offer['note']); ?></p>
        </div>
        <?php component('button', $offer['action'] + ['size' => 'lg', 'class' => 'cta-button']); ?>
      </div>
    </div>

  <?php elseif ($view === 'gallery'): ?>
    <div class="cta-gallery-main mx-auto grid max-w-reading justify-items-center gap-group px-gutter pt-page-y text-center">
      <div class="cta-gallery-text grid gap-inset">
        <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
        <p class="cta-text text-lg text-pretty"><?= e($offer['text']); ?></p>
      </div>
      <?php $render_action('primary', 'text-muted', 'justify-items-center'); ?>
    </div>
    <?php // From lg the rooms stand on the bottom edge of the section, each with its own height. ?>
    <ul class="cta-gallery-rooms mt-section grid grid-cols-3 gap-related px-gutter pb-page-y sm:gap-item lg:grid-cols-6 lg:items-end lg:pb-0" role="list">
      <?php foreach ($rooms as $room): ?>
        <li class="<?= e('cta-gallery-room aspect-3/4 overflow-hidden rounded-container-lg bg-media lg:rounded-b-none js-cta-enter ' . $room['class']); ?>">
          <img
            class="cta-gallery-picture size-full object-cover object-bottom"
            src="<?= e(asset('samples/homeware/' . $room['picture'] . '.webp')); ?>"
            alt="<?= e($room['alt']); ?>"
            width="1024"
            height="1536"
            loading="lazy"
          >
        </li>
      <?php endforeach; ?>
    </ul>

  <?php elseif ($view === 'service'): ?>
    <div class="cta-service-header grid gap-group lg:grid-cols-12 lg:items-end">
      <h2 class="<?= e($title_classes . ' text-strong lg:col-span-7'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
      <div class="cta-service-offer grid gap-group lg:col-span-5">
        <p class="cta-text text-lg text-pretty"><?= e($offer['text']); ?></p>
        <div class="cta-action grid gap-inset">
          <div class="cta-action-row flex flex-wrap items-center gap-x-group gap-y-inset">
            <?php component('button', $offer['action'] + ['size' => 'lg', 'class' => 'cta-button']); ?>
            <?php if (isset($offer['link'])): ?>
              <?php component('link', $offer['link'] + ['class' => 'cta-link inline-block text-label text-strong pointer-coarse:py-row-y-md']); ?>
            <?php endif; ?>
          </div>
          <p class="cta-note text-muted"><?= e($offer['note']); ?></p>
        </div>
      </div>
    </div>
    <ul class="cta-services mt-section grid gap-group sm:grid-cols-3 sm:gap-item" role="list">
      <?php foreach ($services as $service): ?>
        <li class="cta-service grid grid-cols-3 items-center gap-item sm:grid-cols-1 sm:content-start js-cta-enter">
          <div class="cta-service-media aspect-square overflow-hidden rounded-container-lg" style="background-color: <?= e($service['color']); ?>">
            <img
              class="<?= e('cta-service-picture size-full object-contain ' . $service['class']); ?>"
              src="<?= e(asset('samples/homeware/' . $service['picture'] . '.webp')); ?>"
              alt="<?= e($service['alt']); ?>"
              width="1024"
              height="1024"
              loading="lazy"
            >
          </div>
          <div class="cta-service-text col-span-2 grid gap-tight sm:col-span-1">
            <h3 class="cta-service-title text-card-title text-strong"><?= e($service['title']); ?></h3>
            <p class="cta-service-description text-pretty"><?= e($service['text']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

  <?php else: ?>
    <?php // Ink on a light accent, so it does not look like the solid band of the Footer. ?>
    <div class="cta-panel grid justify-items-center gap-group rounded-container-lg bg-ink-accent px-container-lg py-page-y text-center text-ink [--color-ring:var(--color-ink)] sm:px-section lg:py-24 js-cta-enter">
      <?php // Larger than the type scale from lg, because this view has no picture. ?>
      <h2 class="<?= e($title_classes . ' max-w-content lg:text-[4.5rem] lg:leading-[1.05]'); ?>" id="cta-title"><?= e($offer['title']); ?></h2>
      <p class="cta-text max-w-medium text-lg text-pretty sm:text-xl"><?= e($offer['text']); ?></p>
      <div class="cta-action grid justify-items-center gap-inset">
        <div class="cta-action-row flex flex-wrap items-center justify-center gap-x-group gap-y-inset">
          <?php component('button', $offer['action'] + ['variant' => 'dark', 'size' => 'lg', 'class' => 'cta-button']); ?>
          <?php if (isset($offer['link'])): ?>
            <?php component('link', $offer['link'] + ['class' => 'cta-link inline-block text-label text-ink pointer-coarse:py-row-y-md']); ?>
          <?php endif; ?>
        </div>
        <p class="cta-note"><?= e($offer['note']); ?></p>
      </div>
    </div>
  <?php endif; ?>
</section>
