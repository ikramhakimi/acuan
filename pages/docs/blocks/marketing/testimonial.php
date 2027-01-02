<?php
/**
 * Block:     testimonial
 * Purpose:   Lets customers say why the product is worth buying, in their own words.
 * Structure: quote:     Section > heading with the count and buttons, one large quote at a time beside the person, then
 *                       the customers' logos.
 *            row:       Section > carousel of quote cards, a bar for the place in the row, the rating and a link.
 *            results:   Section > heading, one large result and two smaller ones with their quotes, then the rating.
 *            wall:      Section > heading and rating, cards of different heights, and a button to show more.
 *            reveal:    Section > heading, then a row of narrow portraits. The open one is wide and shows its quote.
 *            floating:  Section > panel with the heading and rating, beside a portrait with loose pieces around it.
 *            portraits: Section > wave of portraits, the quote of the selected one, then a link to all reviews.
 *            portraits-below: Section > the portraits view upside down, with the title first and the wave at the bottom.
 *            voices:    Section > panel with the heading and avatars, a large portrait and a quote card over it.
 *            companies: Section > heading, one tab per company, then the person beside the quote and what they ordered.
 *            video:     Section > carousel that mixes video cards and quote cards.
 *            centered:  Section > one quote at a time in the middle, under the logo of the company.
 *            numbers:   Section > heading, pictures with a quote card over them, beside one large number.
 *            platforms: Section > heading, then columns of short posts that move slowly, and a button to pause them.
 *            stories:   Section > heading, then one large quote at a time beside two results.
 *            bento:     Section > heading, then tiles with a story, a number, a picture, a quote and the rating.
 * Data:      $view, $testimonials, $companies, $summary and $headings. Each testimonial has a slug. The data of a single
 *            view is under a comment with its name, and lists the slugs to show, in order. person is a key of the sample
 *            people: replace sample_person() with your own name and picture, cut out so the color behind it shows.
 *            Without a picture, the avatar shows initials. company is a key of $companies. story is a link to the full
 *            story, and source says how you know the person is a customer. Delete what you do not use.
 * Behavior:  testimonial.js, beside this file, counts the quotes, shows more of the wall, opens the portraits, plays the
 *            videos and moves the posts. Load it in scripts/app.js. Views with one quote at a time use carousel.js or
 *            tabs.js, and the wall uses masonry.js from pages/docs/patterns. Without JavaScript the rows scroll and the
 *            posts stand still. The reveal, floating, portraits, voices and companies views then show only one quote,
 *            and the videos do not play.
 */

// quote, row, results, wall, reveal, floating, portraits, portraits-below, voices, companies, video, centered, numbers,
// platforms, stories or bento.
$view = $view ?? 'quote';

// Sample content. Replace it with real quotes, and ask each person before you show their name and picture.
$testimonials = [
  'studio'     => [
    'person'  => 'marcus',
    'role'    => 'Office manager, Northside Studio',
    'company' => 'northside',
    'text'    => 'We furnished four meeting rooms in a week. Every lamp arrived whole, and the invoice was right the '
      . 'first time.',
    'source'  => 'Ordered 16 lamps',
    'story'   => '#testimonial',
  ],
  'cafe'       => [
    'person'  => 'rania',
    'role'    => 'Owner, Corner Table Cafe',
    'company' => 'corner_table',
    'text'    => 'Our mugs go through the dishwasher six times a day. After a year, we have replaced two.',
    'source'  => 'Ordered 120 mugs',
    'story'   => '#testimonial',
  ],
  'guesthouse' => [
    'person'  => 'arjun',
    'role'    => 'Manager, Garden Row Guesthouse',
    'company' => 'garden_row',
    'text'    => 'Guests ask where the lamps are from before they ask for the wifi password.',
    'source'  => 'Ordered 24 lamps',
    'story'   => '#testimonial',
  ],
  'designer'   => [
    'person'  => 'thandi',
    'role'    => 'Interior designer',
    'company' => 'mokoena',
    'text'    => 'I can put these pieces in any room I design. They hold their own, and they never shout.',
    'source'  => 'Customer since 2022',
    'story'   => '#testimonial',
  ],
  'repair'     => [
    'person' => 'henry',
    'role'   => 'Bought a Dome Table Lamp',
    'text'   => 'The switch stopped working after three years. They sent a new one for free, with a drawing that showed '
      . 'me how to fit it. Ten minutes later the lamp was back on my desk.',
    'source' => 'Verified purchase',
  ],
  'gift'       => [
    'person' => 'mei_ling',
    'role'   => 'Bought a Rounded Vase',
    'text'   => 'I bought one as a gift, then went back for my own.',
    'source' => 'Verified purchase',
  ],
  'reading'    => [
    'person' => 'zainuddin',
    'role'   => 'Bought a Dome Table Lamp',
    'text'   => 'Bright enough to read by, soft enough to fall asleep to.',
    'source' => 'Verified purchase',
  ],
  // This person did not share a picture, so the avatar shows initials.
  'move'       => [
    'name'   => 'Julia Novak',
    'role'   => 'Bought a Round Stool',
    'text'   => 'Two flats, one toddler and a cat later, the stool still looks new.',
    'source' => 'Verified purchase',
  ],
  'delivery'   => [
    'person'  => 'aisyah',
    'role'    => 'Bought a Storage Canister',
    'text'    => 'It came a day early, packed in paper instead of plastic.',
    'source'  => 'Verified purchase',
  ],
  'shelf'      => [
    'person'  => 'callum',
    'role'    => 'Bought Wall Shelves',
    'text'    => 'The template in the box meant I drilled four holes, not forty. Both shelves were up before lunch.',
    'source'  => 'Verified purchase',
    'picture' => ['src' => 'samples/homeware/wall-shelves.webp', 'alt' => 'Two wall shelves with bowls, a mug and a lamp'],
  ],
  'return'     => [
    'person' => 'kavitha',
    'role'   => 'Bought a Deep Bowl',
    'text'   => 'The first bowl was too big for my shelf. I sent it back, and had the smaller one four days later. Nobody '
      . 'asked me to explain.',
    'source' => 'Verified purchase',
  ],
  'simple'     => [
    'person' => 'samuel',
    'role'   => 'Bought an Everyday Mug',
    'text'   => 'My favorite mug. My whole office knows not to touch it.',
    'source' => 'Verified purchase',
  ],
  'pair'       => [
    'person'  => 'salmah',
    'role'    => 'Bought two Dome Table Lamps',
    'text'    => 'I wanted one for each side of the bed. The color matches exactly, although I bought them a year apart.',
    'source'  => 'Verified purchase',
    'picture' => ['src' => 'samples/homeware/dome-table-lamp-pair.webp', 'alt' => 'A large and a small dome table lamp'],
  ],
  'advice'     => [
    'person' => 'teresa',
    'role'   => 'Bought a Dome Table Lamp',
    'text'   => 'I sent a photo of my hallway and asked which size to buy. Maya replied the same day, and told me to buy '
      . 'the cheaper one.',
    'source' => 'Verified purchase',
  ],
  'student'    => [
    'person' => 'grace',
    'role'   => 'Bought a Dome Table Lamp',
    'text'   => 'The first thing I unpacked in my new room.',
    'source' => 'Verified purchase',
  ],
];
$summary      = ['value' => 4.8, 'count' => 'from 1,284 reviews'];
$reviews_link = '#testimonial';
$headings     = [
  'quote'           => 'In their words',
  'row'             => 'What customers tell us',
  'results'         => 'What changed for them',
  'wall'            => 'Loved in all kinds of homes',
  'reveal'          => 'Meet the people behind the orders',
  'floating'        => 'What they noticed first',
  'portraits'       => 'Thirteen homes, thirteen reasons',
  'portraits-below' => 'Thirteen homes, thirteen reasons',
  'voices'          => 'From people who live with it',
  'companies'       => 'At work in places that open every day',
  'video'           => 'Hear it from them',
  'centered'        => 'A word from our customers',
  'numbers'         => 'Good light, shared often',
  'platforms'       => 'What they tell everyone else',
  'stories'         => 'What happened after the delivery',
  'bento'           => 'Why they come back',
];

// Made-up companies. mark is the path of a 24px logo: replace it with the real one, if the company agrees.
$companies = [
  'northside'    => ['name' => 'Northside Studio', 'mark' => 'M4 20V4l16 16V4'],
  'corner_table' => ['name' => 'Corner Table Cafe', 'mark' => 'M12 3a9 9 0 1 0 9 9h-9zM16 3v5h5'],
  'garden_row'   => ['name' => 'Garden Row Guesthouse', 'mark' => 'M3 20v-9a4.5 4.5 0 0 1 9 0v9M12 20v-9a4.5 4.5 0 0 1 9 0v9M3 20h18'],
  'mokoena'      => ['name' => 'Mokoena Interiors', 'mark' => 'M3 3h11v11H3zM10 10h11v11H10z'],
];

// Colors behind the cut-out portraits, light enough for dark text. They take turns.
$tints = ['#f0d9cd', '#dce3d8', '#d5dae2', '#f1e3c4', '#dddcd8'];

// Quote view.
$quote_slugs = ['studio', 'guesthouse', 'cafe', 'designer'];

// Row view.
$row_slugs = ['guesthouse', 'repair', 'move', 'cafe', 'reading', 'designer'];

// Results view: the first one is the large one. Use numbers that the customer agreed to.
$results = [
  ['slug' => 'studio', 'value' => '4 rooms', 'label' => 'furnished in one week'],
  ['slug' => 'cafe', 'value' => '118 of 120', 'label' => 'mugs still in use after a year'],
  ['slug' => 'guesthouse', 'value' => '24 lamps', 'label' => 'in 12 guest rooms, and none broken'],
];
$people  = ['henry', 'mei_ling', 'aisyah', 'callum'];

// Wall view: slug => look. Large is for a quote of one short sentence.
$wall = [
  'shelf'      => 'plain',
  'gift'       => 'primary',
  'repair'     => 'plain',
  'reading'    => 'large',
  'return'     => 'plain',
  'pair'       => 'plain',
  'delivery'   => 'plain',
  'simple'     => 'ink',
  'advice'     => 'plain',
  'student'    => 'large',
  'guesthouse' => 'plain',
  'move'       => 'plain',
  'cafe'       => 'plain',
  'designer'   => 'plain',
];

// Reveal view: $open is the one that starts open, counted from 0.
$reveal_slugs = ['guesthouse', 'pair', 'cafe', 'studio', 'return'];
$open         = 2;

// Floating view: highlight is the short result on its own piece.
$floating      = [
  ['slug' => 'guesthouse', 'highlight' => '24 lamps, none broken'],
  ['slug' => 'pair', 'highlight' => 'Same color, a year apart'],
  ['slug' => 'simple', 'highlight' => 'Used every morning'],
  ['slug' => 'delivery', 'highlight' => 'One day early'],
];
$floating_text = 'A lamp, a mug, a shelf. Small things that people still talk about months later.';

// Portraits and portraits below views: one list per column, from left to right. From sm, above lowers a column and below
// lifts it, so the row makes a wave.
$portrait_columns = [
  ['above' => 'sm:mt-10', 'below' => 'sm:mb-10', 'slugs' => ['simple', 'gift']],
  ['above' => 'sm:mt-2', 'below' => 'sm:mb-2', 'slugs' => ['reading', 'pair']],
  ['above' => 'sm:mt-8', 'below' => 'sm:mb-8', 'slugs' => ['delivery']],
  ['above' => 'sm:mt-3', 'below' => 'sm:mb-3', 'slugs' => ['studio']],
  ['above' => 'sm:mt-6', 'below' => 'sm:mb-6', 'slugs' => ['cafe']],
  ['above' => 'sm:mt-3', 'below' => 'sm:mb-3', 'slugs' => ['shelf']],
  ['above' => 'sm:mt-8', 'below' => 'sm:mb-8', 'slugs' => ['return']],
  ['above' => 'sm:mt-2', 'below' => 'sm:mb-2', 'slugs' => ['repair', 'designer']],
  ['above' => 'sm:mt-10', 'below' => 'sm:mb-10', 'slugs' => ['student', 'guesthouse']],
];
$portrait_selected = 'cafe';

// Voices view.
$voice_slugs = ['designer', 'studio', 'return', 'repair', 'cafe'];
$voices_text = 'They bought it, moved it twice and washed it a hundred times. This is what they say now.';

// Companies view: products are the pictures on the bottom edge of the quote, and stand for what the company ordered.
$company_tabs = [
  ['slug' => 'studio', 'products' => ['dome-table-lamp-slate', 'dome-table-lamp', 'dome-table-lamp-slate', 'dome-table-lamp', 'dome-table-lamp-slate']],
  ['slug' => 'cafe', 'products' => ['straight-sided-mug', 'deep-bowl', 'straight-sided-mug', 'straight-sided-mug', 'deep-bowl']],
  ['slug' => 'guesthouse', 'products' => ['dome-table-lamp-clay', 'dome-table-lamp', 'dome-table-lamp-clay', 'dome-table-lamp-clay', 'dome-table-lamp']],
  ['slug' => 'designer', 'products' => ['rounded-vase', 'dome-table-lamp-sage', 'round-stool', 'storage-canister', 'dome-table-lamp-clay']],
];

// Video view: an item with a line is a video, and the line says what it is about. The others are quote cards.
// The same sample clip plays on every card. Give each video its own file and captions.
$clip        = [
  'src'      => url('samples/homeware/lamp-unboxing-portrait.mp4'),
  'poster'   => asset('samples/homeware/lamp-unboxing-portrait-poster.webp'),
  'tracks'   => [['src' => url('samples/homeware/lamp-unboxing-portrait.vtt'), 'srclang' => 'en', 'label' => 'English']],
  'duration' => '0:08',
];
$video_items = [
  ['slug' => 'guesthouse', 'line' => 'The question every guest asks'],
  ['slug' => 'reading', 'look' => 'primary-large'],
  ['slug' => 'designer', 'line' => 'Pieces that fit any room'],
  ['slug' => 'repair', 'look' => 'plain'],
  ['slug' => 'cafe', 'line' => 'A year of six washes a day'],
  ['slug' => 'gift', 'look' => 'ink-large'],
];

// Centered view.
$centered_slugs = ['guesthouse', 'designer', 'studio', 'cafe'];

// Numbers view.
$number_slides = [
  ['slug' => 'cafe', 'picture' => 'samples/homeware/room-kitchen.webp', 'alt' => 'Three mugs on a shelf above a counter'],
  ['slug' => 'guesthouse', 'picture' => 'samples/homeware/room-bedroom.webp', 'alt' => 'Bed with a sage green lamp on a stool'],
  ['slug' => 'studio', 'picture' => 'samples/homeware/room-entry.webp', 'alt' => 'Side table with a slate blue lamp and a round mirror'],
];
$number        = [
  'value'   => '38,000',
  'label'   => 'lamps switched on since 2016',
  'text'    => 'One in three went to someone who already had one.',
  'picture' => 'samples/homeware/evening-lamp.webp',
];

// Platforms view: one list per column. A phone shows the first column and a tablet the first two.
$platforms = [
  'map'   => ['label' => 'Map review', 'icon' => 'map-pin'],
  'photo' => ['label' => 'Photo post', 'icon' => 'image'],
  'email' => ['label' => 'Email', 'icon' => 'mail'],
  'chat'  => ['label' => 'Chat', 'icon' => 'message-square'],
];
$posts     = [
  [
    ['person' => 'emma', 'handle' => '@emma.at.home', 'platform' => 'photo', 'text' => 'Day 12 with the clay lamp. I have started going to bed early to sit next to it.'],
    ['person' => 'irfan', 'handle' => 'Local guide', 'platform' => 'map', 'text' => 'Went in for a bulb. They tested my old lamp, changed the plug and charged me for the bulb.'],
    ['person' => 'laila', 'handle' => 'Customer since 2019', 'platform' => 'email', 'text' => 'My granddaughter dropped the lid of the canister. You sent a new lid, not a new canister. Thank you.'],
    ['person' => 'ryan', 'handle' => '@ryandraws', 'platform' => 'photo', 'text' => 'The stool is now a side table, a plant stand and, on Sundays, a stool.'],
  ],
  [
    ['person' => 'sofea', 'handle' => 'Customer since 2023', 'platform' => 'chat', 'text' => 'The driver carried it up three floors and took the box away with him.'],
    ['person' => 'harpreet', 'handle' => 'Local guide', 'platform' => 'map', 'text' => 'You can switch on every lamp in the showroom. Nobody follows you around while you do it.'],
    ['person' => 'abena', 'handle' => '@abenacooks', 'platform' => 'photo', 'text' => 'Everyone asks about the recipe. Nobody has noticed that I bought the bowl first.'],
    ['person' => 'farid', 'handle' => 'Customer since 2024', 'platform' => 'email', 'text' => 'I measured wrong, twice. You were kind about it, twice.'],
  ],
  [
    ['person' => 'nadia', 'handle' => '@nadiamoves', 'platform' => 'photo', 'text' => 'First night in the new flat. No curtains, no sofa, one very good lamp.'],
    ['person' => 'oliver', 'handle' => 'Customer since 2022', 'platform' => 'chat', 'text' => 'Ordered at lunch, drilled the holes at dinner the next day. The shelf is straight, and I never am.'],
    ['person' => 'adam', 'handle' => 'Local guide', 'platform' => 'map', 'text' => 'Small shop, good coffee next door, and they wrap a vase as if it were the last one.'],
    ['person' => 'danial', 'handle' => '@danialfixes', 'platform' => 'photo', 'text' => 'Opened the lamp to see how it is made. Three screws, no glue. More of this, please.'],
  ],
];

// Stories view: two results per quote. Use numbers that the customer agreed to.
$stories = [
  ['slug' => 'studio', 'results' => [['4 rooms', 'furnished in one week'], ['16 lamps', 'delivered, and all of them whole']]],
  ['slug' => 'cafe', 'results' => [['118 of 120', 'mugs still in use after a year'], ['6 washes', 'a day, seven days a week']]],
  ['slug' => 'designer', 'results' => [['31 homes', 'designed with our pieces since 2022'], ['0 returns', 'in the last twelve months']]],
];

// Bento view.
$bento = [
  'story'   => 'cafe',
  'quote'   => 'designer',
  'fact'    => ['value' => '91%', 'label' => 'would buy from us again', 'source' => 'Asked 612 customers in 2026'],
  'picture' => [
    'slug' => 'repair',
    'src'  => 'samples/homeware/service-repair.webp',
    'alt'  => 'Lamp taken apart into its shade, stem, base and bulb',
  ],
];

// Look of a card => [surface, quote, name, other text].
$card_looks = [
  'plain'         => ['border border-border bg-surface', 'text-lg text-strong', 'text-strong', 'text-muted'],
  'large'         => ['border border-border bg-surface', 'text-page-title text-strong', 'text-strong', 'text-muted'],
  'primary'       => ['bg-primary', 'text-page-title text-on-primary', 'text-on-primary', 'text-on-primary-body'],
  'tint'          => ['bg-primary-subtle', 'text-page-title text-strong', 'text-strong', 'text-body'],
  'primary-large' => ['bg-primary', 'text-public-title text-on-primary', 'text-on-primary', 'text-on-primary-body'],
  'ink-large'     => ['bg-ink', 'text-public-title text-on-ink', 'text-on-ink', 'text-on-ink-body'],
  'ink'           => ['bg-ink', 'text-page-title text-on-ink', 'text-on-ink', 'text-on-ink-body'],
];

$title         = $headings[$view];
$title_classes = 'testimonial-title text-public-title text-balance text-strong sm:text-5xl sm:font-semibold';
$person_props  = fn (array $testimonial, string $size = 'sm'): array => isset($testimonial['person'])
  ? sample_person($testimonial['person'], $size)
  : ['name' => $testimonial['name'], 'src' => ''];

// Pieces of a quote move in when it shows. With reduced motion they are simply there.
$enter_classes = 'transition duration-slow ease-enter starting:translate-y-6 starting:opacity-0 motion-reduce:transition-none';
$list_classes  = 'testimonial-list relative flex snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth outline-ring [scrollbar-width:none] focus-visible:outline-2 focus-visible:outline-offset-2 motion-reduce:scroll-auto js-carousel-list';
$tint          = fn (int $index): string => 'background-color: ' . $tints[$index % count($tints)];
?>
<?php // Logo and name of a company, in the color of the text around it. ?>
<?php $render_company = function (string $key, string $class = '') use ($companies): void { ?>
  <span class="<?= e(class_names('testimonial-company inline-flex items-center gap-related', $class)); ?>">
    <svg class="testimonial-company-mark size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($companies[$key]['mark']); ?>"/></svg>
    <span class="testimonial-company-name text-card-title"><?= e($companies[$key]['name']); ?></span>
  </span>
<?php }; ?>

<?php // Previous and next. The hook is carousel for a list that scrolls, and testimonial for tabs. ?>
<?php $render_buttons = function (string $hook, string $class = ''): void { ?>
  <div class="<?= e(class_names('testimonial-buttons flex gap-related', $class, 'js-' . $hook . '-buttons')); ?>" hidden>
    <?php foreach (['previous' => 'chevron-left', 'next' => 'chevron-right'] as $direction => $icon): ?>
      <?php component('button', [
        'label'     => ucfirst($direction) . ' quote',
        'icon'      => $icon,
        'icon_only' => true,
        'variant'   => 'secondary',
        'class'     => 'testimonial-' . $direction . ' pointer-coarse:size-control-lg js-' . $hook . '-' . $direction,
      ]); ?>
    <?php endforeach; ?>
  </div>
<?php }; ?>

<?php // Attributes that connect a tab to its panel. ?>
<?php
$tab_attributes   = fn (int $index, int $selected): string => attributes([
  'id'            => 'testimonial-tab-' . $index,
  'type'          => 'button',
  'role'          => 'tab',
  'aria-selected' => $index === $selected ? 'true' : 'false',
  'aria-controls' => 'testimonial-panel-' . $index,
  'tabindex'      => $index === $selected ? '0' : '-1',
]);
$panel_attributes = fn (int $index, int $selected): string => attributes([
  'id'              => 'testimonial-panel-' . $index,
  'role'            => 'tabpanel',
  'aria-labelledby' => 'testimonial-tab-' . $index,
  'hidden'          => $index !== $selected,
]);
?>

<?php // Name, role and source of one quote. The colors come from the surface around it. ?>
<?php $render_person = function (array $testimonial, string $name_class, string $text_class, bool $has_avatar = true) use ($person_props): void { ?>
  <figcaption class="testimonial-person flex items-center gap-inset">
    <?php if ($has_avatar): ?>
      <?php component('avatar', $person_props($testimonial) + [
        'size'       => 'lg',
        'decorative' => true,
        'class'      => 'testimonial-avatar shrink-0',
      ]); ?>
    <?php endif; ?>
    <span class="testimonial-person-text grid min-w-0">
      <span class="<?= e('testimonial-name text-group-title ' . $name_class); ?>"><?= e($person_props($testimonial)['name']); ?></span>
      <span class="<?= e('testimonial-role ' . $text_class); ?>"><?= e($testimonial['role']); ?></span>
      <span class="<?= e('testimonial-source text-hint ' . $text_class); ?>"><?= e($testimonial['source']); ?></span>
    </span>
  </figcaption>
<?php }; ?>

<?php // A figure keeps the quote and the person together, so this is not the card component. ?>
<?php $render_card = function (array $testimonial, string $look = 'plain') use ($card_looks, $render_person): void { ?>
  <?php [$surface, $quote_class, $name_class, $text_class] = $card_looks[$look]; ?>
  <figure class="<?= e('testimonial-card flex h-full flex-col gap-group rounded-container-lg p-container-lg ' . $surface); ?>">
    <?php if (isset($testimonial['picture'])): ?>
      <img
        class="testimonial-card-picture aspect-4/3 w-full rounded-container bg-media object-cover"
        src="<?= e(asset($testimonial['picture']['src'])); ?>"
        alt="<?= e($testimonial['picture']['alt']); ?>"
        loading="lazy"
      >
    <?php endif; ?>
    <blockquote class="<?= e('testimonial-card-quote grow text-pretty ' . $quote_class); ?>"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
    <?php $render_person($testimonial, $name_class, $text_class); ?>
  </figure>
<?php }; ?>

<?php // The count is empty until testimonial.js fills it. ?>
<?php ob_start(); ?>
<p class="testimonial-count text-muted tabular-nums js-testimonial-count" aria-live="polite" hidden></p>
<?php $count_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<?php component('rating', $summary + ['class' => 'testimonial-rating']); ?>
<?php $rating_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<?php component('button', [
  'label'   => 'Read All Reviews',
  'href'    => $reviews_link,
  'variant' => 'secondary',
  'class'   => 'testimonial-reviews',
]); ?>
<?php $reviews_html = ob_get_clean(); ?>

<section
  class="testimonial mx-auto w-full max-w-page px-gutter py-page-y text-base text-body js-testimonial"
  id="testimonial"
  <?= attributes($view === 'row' ? ['aria-label' => $title] : ['aria-labelledby' => 'testimonial-title']); ?>
>
  <?php if ($view === 'quote'): ?>
    <?php // The hooks of the carousel move the quotes. The component itself has no layout for one item at a time. ?>
    <div class="testimonial-quotes grid gap-group js-carousel">
      <div class="testimonial-header flex flex-wrap items-end justify-between gap-item">
        <h2 class="<?= e($title_classes); ?>" id="testimonial-title"><?= e($title); ?></h2>
        <div class="testimonial-controls flex items-center gap-item">
          <?= $count_html; ?>
          <?php $render_buttons('carousel'); ?>
        </div>
      </div>
      <ul
        class="<?= e('rounded-container-lg bg-primary-subtle ' . $list_classes); ?>"
        role="list"
        aria-label="<?= e($title); ?>"
        tabindex="0"
      >
        <?php foreach ($quote_slugs as $slug): ?>
          <?php $testimonial = $testimonials[$slug]; ?>
          <?php $person = $person_props($testimonial, ''); ?>
          <li class="testimonial-item w-full shrink-0 snap-start">
            <figure class="testimonial-quote grid h-full gap-group px-container-lg pt-container-xl lg:grid-cols-12 lg:px-section lg:pt-section">
              <div class="testimonial-quote-main grid content-center gap-group lg:order-last lg:col-span-7 lg:pb-section">
                <?php // Lucide draws the closing mark. Turned around, it opens the quote. ?>
                <?php component('icon', ['name' => 'quote', 'size' => 'lg', 'class' => 'testimonial-quote-icon rotate-180 fill-current text-primary']); ?>
                <blockquote class="testimonial-quote-text text-page-title text-pretty text-strong sm:text-5xl sm:font-semibold"><?= e($testimonial['text']); ?></blockquote>
                <figcaption class="testimonial-quote-person flex flex-wrap items-end justify-between gap-item">
                  <span class="testimonial-quote-person-text grid">
                    <span class="testimonial-name text-card-title text-strong"><?= e($person['name']); ?></span>
                    <span class="testimonial-role"><?= e($testimonial['role']); ?></span>
                  </span>
                  <?php component('link', [
                    'label'      => 'Read Full Story',
                    'href'       => $testimonial['story'],
                    'class'      => 'testimonial-story inline-block text-label text-strong pointer-coarse:py-row-y-md',
                    'attributes' => ['aria-label' => 'Read Full Story of ' . $person['name']],
                  ]); ?>
                </figcaption>
              </div>
              <?php // The cut-out stands on the bottom edge of the panel. ?>
              <img
                class="testimonial-portrait mx-auto w-full max-w-64 self-end lg:col-span-5 lg:max-w-none"
                src="<?= e($person['src']); ?>"
                alt=""
                width="600"
                height="600"
                loading="lazy"
              >
            </figure>
          </li>
        <?php endforeach; ?>
      </ul>
      <ul class="testimonial-logos flex flex-wrap items-center justify-center gap-x-section gap-y-item text-muted lg:justify-between" role="list" aria-label="Companies we furnish">
        <?php foreach (array_keys($companies) as $key): ?>
          <li class="testimonial-logo"><?php $render_company($key); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

  <?php elseif ($view === 'row'): ?>
    <?php $cards = []; ?>
    <?php foreach ($row_slugs as $slug): ?>
      <?php ob_start(); ?>
      <?php $render_card($testimonials[$slug]); ?>
      <?php $cards[] = ob_get_clean(); ?>
    <?php endforeach; ?>
    <?php // The heading is as large as in the other views. ?>
    <?php component('carousel', [
      'title'   => $title,
      'items'   => $cards,
      'columns' => 3,
      'class'   => 'testimonial-carousel [&_.carousel-title]:text-public-title sm:[&_.carousel-title]:text-5xl sm:[&_.carousel-title]:font-semibold',
    ]); ?>
    <?php // Shows how far the row is. Screen readers get the count instead. ?>
    <div class="testimonial-progress mt-group h-1 overflow-hidden rounded-full bg-track js-testimonial-progress" aria-hidden="true" hidden>
      <div class="testimonial-progress-bar h-full rounded-full bg-inverse js-testimonial-progress-bar"></div>
    </div>
    <div class="testimonial-footer mt-group flex flex-wrap items-center justify-between gap-item">
      <?= $rating_html; ?>
      <div class="testimonial-footer-end flex items-center justify-between gap-item max-sm:w-full">
        <?= $count_html; ?>
        <?= $reviews_html; ?>
      </div>
    </div>

  <?php elseif ($view === 'results'): ?>
    <h2 class="<?= e($title_classes); ?>" id="testimonial-title"><?= e($title); ?></h2>
    <ul class="testimonial-results mt-section grid gap-item lg:grid-cols-12" role="list">
      <?php foreach ($results as $index => $result): ?>
        <?php
        $testimonial = $testimonials[$result['slug']];
        $is_main     = $index === 0;
        [$surface, , $name_class, $text_class] = $card_looks[['tint', 'plain', 'primary'][$index] ?? 'plain'];
        ?>
        <li class="<?= e(class_names('testimonial-result', $is_main ? 'lg:col-span-7 lg:row-span-2' : 'lg:col-span-5')); ?>">
          <figure class="<?= e(class_names('testimonial-result-card flex h-full flex-col overflow-hidden rounded-container-lg', $surface)); ?>">
            <div class="<?= e(class_names('testimonial-result-main flex grow flex-col gap-group p-container-lg', $is_main ? 'lg:p-section' : '')); ?>">
              <p class="testimonial-result-number grid gap-tight">
                <?php // Larger than the type scale, because the number is the picture of this view. ?>
                <span class="<?= e(class_names(
                  'testimonial-result-value font-semibold tracking-tight',
                  $is_main ? 'text-5xl sm:text-[5rem] sm:leading-none' : 'text-5xl',
                  $name_class
                )); ?>"><?= e($result['value']); ?></span>
                <span class="<?= e('testimonial-result-label text-lg ' . $text_class); ?>"><?= e($result['label']); ?></span>
              </p>
              <blockquote class="<?= e(class_names(
                'testimonial-result-quote grow text-pretty',
                $is_main ? 'text-content-title sm:text-page-title' : 'text-lg',
                $name_class
              )); ?>"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
              <?php $render_person($testimonial, $name_class, $text_class, !$is_main); ?>
            </div>
            <?php if ($is_main): ?>
              <?php // The cut-out stands on the bottom edge of the card. ?>
              <img
                class="testimonial-result-picture mx-auto -mt-group w-full max-w-sm lg:-mt-section lg:mr-section lg:max-w-xs"
                src="<?= e($person_props($testimonial, '')['src']); ?>"
                alt=""
                width="600"
                height="600"
                loading="lazy"
              >
            <?php endif; ?>
          </figure>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="testimonial-footer mt-group flex flex-wrap items-center justify-between gap-item">
      <div class="testimonial-footer-start flex flex-wrap items-center gap-item">
        <?php component('avatar-group', [
          'label' => 'Some of our customers',
          'items' => array_map(fn (string $person): array => sample_person($person), $people),
          'class' => 'testimonial-people',
        ]); ?>
        <?= $rating_html; ?>
      </div>
      <?= $reviews_html; ?>
    </div>

  <?php elseif ($view === 'reveal'): ?>
    <h2 class="<?= e($title_classes . ' mx-auto max-w-reading text-center'); ?>" id="testimonial-title"><?= e($title); ?></h2>
    <?php // From md the cards get lower the further they are from the open one. data-distance holds that, up to 3. ?>
    <ul class="testimonial-reveal mt-section flex flex-col gap-related md:h-112 md:flex-row md:items-center lg:gap-inset js-testimonial-reveal" role="list">
      <?php foreach ($reveal_slugs as $index => $slug): ?>
        <?php $testimonial = $testimonials[$slug]; ?>
        <?php $person = $person_props($testimonial, ''); ?>
        <li
          class="testimonial-reveal-item group/reveal relative h-20 overflow-hidden rounded-container-lg transition-[flex-grow,height] duration-slow ease-move data-open:h-112 motion-reduce:transition-none md:h-9/10 md:min-w-0 md:flex-1 md:data-open:h-full md:data-open:flex-[5] md:data-[distance=2]:h-4/5 md:data-[distance=3]:h-7/10 js-testimonial-reveal-item"
          style="<?= e($tint($index)); ?>"
          data-distance="<?= e(min(3, abs($index - $open))); ?>"
          <?= $index === $open ? 'data-open' : ''; ?>
        >
          <?php // Closed, the portrait fills the card. Open, it moves to a quarter circle in the corner. ?>
          <span class="testimonial-reveal-picture absolute right-0 bottom-0 h-full w-28 overflow-hidden transition-[width,height,bottom,background-color,border-radius] duration-slow ease-move group-data-open/reveal:bottom-[calc(100%-15rem)] group-data-open/reveal:h-60 group-data-open/reveal:w-60 group-data-open/reveal:rounded-bl-[100%] group-data-open/reveal:bg-surface/60 motion-reduce:transition-none md:w-full">
            <img
              class="testimonial-reveal-image absolute inset-x-0 bottom-0 mx-auto size-full origin-bottom object-contain object-bottom transition-transform duration-slow ease-move group-data-open/reveal:scale-100 motion-reduce:transition-none md:scale-150"
              src="<?= e($person['src']); ?>"
              alt=""
              width="600"
              height="600"
            >
          </span>
          <figure class="testimonial-reveal-quote invisible absolute inset-x-0 bottom-0 grid gap-group p-container-lg opacity-0 group-data-open/reveal:visible group-data-open/reveal:opacity-100 group-data-open/reveal:transition-opacity group-data-open/reveal:delay-200 group-data-open/reveal:duration-normal motion-reduce:transition-none motion-reduce:group-data-open/reveal:transition-none lg:p-container-xl">
            <blockquote class="testimonial-reveal-text text-content-title text-pretty text-strong lg:text-page-title"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
            <figcaption class="testimonial-reveal-person grid">
              <span class="testimonial-name text-group-title text-strong"><?= e($person['name']); ?></span>
              <span class="testimonial-role"><?= e($testimonial['role']); ?></span>
            </figcaption>
          </figure>
          <?php // It covers the card, so all of it can be pressed. The name goes away once the quote names the person. ?>
          <button
            class="testimonial-reveal-button absolute inset-0 flex cursor-pointer items-center rounded-container-lg p-container text-left text-group-title text-strong outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 aria-expanded:pointer-events-none md:items-start js-testimonial-reveal-button"
            type="button"
            aria-label="<?= e($person['name'] . ', show the quote'); ?>"
            aria-expanded="<?= $index === $open ? 'true' : 'false'; ?>"
          >
            <span class="testimonial-reveal-label group-data-open/reveal:invisible"><?= e(explode(' ', $person['name'])[0]); ?></span>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>

  <?php elseif ($view === 'floating'): ?>
    <div class="testimonial-floating grid gap-section overflow-hidden rounded-container-lg border border-border bg-surface p-container-lg sm:p-section lg:grid-cols-12 lg:items-center lg:gap-x-gutter-lg">
      <div class="testimonial-floating-main grid justify-items-start gap-group lg:col-span-5">
        <div class="testimonial-floating-intro grid gap-item">
          <h2 class="<?= e($title_classes); ?>" id="testimonial-title"><?= e($title); ?></h2>
          <p class="testimonial-text text-lg text-pretty"><?= e($floating_text); ?></p>
        </div>
        <?= $rating_html; ?>
        <div class="testimonial-controls flex flex-wrap items-center gap-item">
          <?php $render_buttons('testimonial'); ?>
          <div class="testimonial-dots flex js-tabs-list js-testimonial-tabs" role="tablist" aria-label="Customers">
            <?php foreach ($floating as $index => $item): ?>
              <button
                class="testimonial-dot group/dot grid size-control-sm cursor-pointer place-items-center rounded-item outline-ring focus-visible:outline-2 pointer-coarse:size-control-lg js-tabs-tab"
                aria-label="<?= e($person_props($testimonials[$item['slug']])['name']); ?>"
                <?= $tab_attributes($index, 0); ?>
              >
                <span class="testimonial-dot-mark h-2 w-2 rounded-full bg-control transition-[width,background-color] duration-normal group-hover/dot:bg-inverse group-aria-selected/dot:w-5 group-aria-selected/dot:bg-inverse motion-reduce:transition-none"></span>
              </button>
            <?php endforeach; ?>
          </div>
          <?= $count_html; ?>
        </div>
      </div>
      <div class="testimonial-floating-panels lg:col-span-7">
        <?php foreach ($floating as $index => $item): ?>
          <?php $testimonial = $testimonials[$item['slug']]; ?>
          <?php $person = $person_props($testimonial, ''); ?>
          <div class="testimonial-floating-panel rounded-container-lg outline-ring focus-visible:outline-2 focus-visible:outline-offset-2" <?= $panel_attributes($index, 0); ?>>
            <?php // The pieces arrive one after another: portrait, name, result, quote. ?>
            <figure class="testimonial-floating-stage relative mx-auto h-112 w-full max-w-reading">
              <div class="testimonial-floating-tile absolute inset-x-0 top-0 bottom-16 overflow-hidden rounded-container-lg sm:inset-x-1/6" style="<?= e($tint($index)); ?>">
                <img
                  class="<?= e('testimonial-floating-portrait absolute inset-x-0 bottom-0 mx-auto w-full max-w-80 ' . $enter_classes); ?>"
                  src="<?= e($person['src']); ?>"
                  alt=""
                  width="600"
                  height="600"
                >
              </div>
              <figcaption class="<?= e('testimonial-floating-person absolute top-container left-container grid rounded-container border border-border-overlay bg-surface px-container py-inset shadow-lifted delay-75 sm:top-section sm:left-0 ' . $enter_classes); ?>">
                <span class="testimonial-name text-group-title text-strong"><?= e($person['name']); ?></span>
                <span class="testimonial-role text-hint text-muted"><?= e($testimonial['role']); ?></span>
              </figcaption>
              <p class="<?= e('testimonial-floating-highlight absolute right-0 bottom-44 hidden items-center gap-related rounded-container border border-border-overlay bg-surface px-container py-inset text-label text-strong shadow-lifted delay-150 sm:flex ' . $enter_classes); ?>">
                <?php component('icon', ['name' => 'circle-check', 'size' => 'md', 'class' => 'testimonial-floating-icon text-success-bright']); ?>
                <?= e($item['highlight']); ?>
              </p>
              <blockquote class="<?= e('testimonial-floating-quote absolute inset-x-container bottom-0 rounded-container border border-border-overlay bg-surface p-container text-lg text-pretty text-strong shadow-lifted delay-200 sm:right-1/5 sm:left-section sm:p-container-lg ' . $enter_classes); ?>"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
            </figure>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  <?php elseif (in_array($view, ['portraits', 'portraits-below'], true)): ?>
    <?php $is_below = $view === 'portraits-below'; ?>
    <?php $portrait_slugs = array_merge(...array_column($portrait_columns, 'slugs')); ?>
    <?php $selected = (int) array_search($portrait_selected, $portrait_slugs, true); ?>
    <?php $index = 0; ?>
    <?php ob_start(); ?>
    <?php // On a phone the columns dissolve, and the portraits wrap in rows of five. ?>
    <div class="<?= e('testimonial-portraits flex flex-wrap justify-center gap-related sm:flex-nowrap sm:gap-inset lg:gap-item ' . ($is_below ? 'mt-section sm:mt-group sm:items-end lg:-mt-item' : 'sm:items-start') . ' js-tabs-list'); ?>" role="tablist" aria-label="Customers">
      <?php foreach ($portrait_columns as $column): ?>
        <div class="<?= e('testimonial-portrait-column contents sm:grid sm:min-w-0 sm:flex-1 sm:gap-inset lg:gap-item ' . $column[$is_below ? 'below' : 'above']); ?>" role="presentation">
          <?php foreach ($column['slugs'] as $slug): ?>
            <?php $person = $person_props($testimonials[$slug], ''); ?>
            <button
              class="testimonial-portrait-tab group/portrait relative block aspect-square w-[calc((100%-2rem)/5)] cursor-pointer overflow-hidden rounded-container-lg outline-offset-2 outline-ring focus-visible:outline-2 aria-selected:bg-primary! sm:aspect-4/5 sm:w-full js-tabs-tab"
              style="<?= e($tint($index)); ?>"
              aria-label="<?= e($person['name']); ?>"
              <?= $tab_attributes($index, $selected); ?>
            >
              <?php // The selected one is larger, so color is not the only sign. ?>
              <img
                class="testimonial-portrait-image absolute inset-x-0 bottom-0 w-full origin-bottom transition-transform duration-normal ease-move group-hover/portrait:scale-110 group-aria-selected/portrait:scale-125 motion-reduce:transition-none"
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
    <div class="<?= e('testimonial-portraits-main relative z-1 mx-auto grid max-w-reading justify-items-center gap-group text-center lg:max-w-medium ' . ($is_below ? '' : 'mt-section sm:mt-group lg:-mt-item')); ?>">
      <h2 class="<?= e($title_classes); ?>" id="testimonial-title"><?= e($title); ?></h2>
      <?php // The height fits the longest quote, so the button stays in place. ?>
      <div class="testimonial-portraits-quotes grid min-h-48 w-full content-start sm:min-h-36">
        <?php foreach ($portrait_slugs as $index => $slug): ?>
          <div class="<?= e('testimonial-portraits-panel rounded-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 ' . $enter_classes); ?>" <?= $panel_attributes($index, $selected); ?>>
            <figure class="testimonial-portraits-quote grid gap-inset">
              <blockquote class="testimonial-portraits-text text-xl text-pretty text-strong"><?= e('“' . $testimonials[$slug]['text'] . '”'); ?></blockquote>
              <figcaption class="testimonial-portraits-person text-muted">
                <span class="testimonial-name font-medium text-strong"><?= e($person_props($testimonials[$slug])['name']); ?></span>
                · <?= e($testimonials[$slug]['role']); ?>
              </figcaption>
            </figure>
          </div>
        <?php endforeach; ?>
      </div>
      <?= $reviews_html; ?>
    </div>
    <?= $is_below ? $portraits_html : ''; ?>

  <?php elseif ($view === 'voices'): ?>
    <?php ob_start(); ?>
    <div class="testimonial-voices-main relative z-1 grid content-between gap-section p-container-lg sm:p-section lg:col-span-5 lg:pr-0">
      <div class="testimonial-voices-intro grid gap-item">
        <?php // Larger than the type scale from lg, because the title is half of the picture. ?>
        <h2 class="<?= e($title_classes . ' lg:text-[3.5rem] lg:leading-[1.05]'); ?>" id="testimonial-title"><?= e($title); ?></h2>
        <p class="testimonial-text max-w-narrow text-lg text-pretty"><?= e($voices_text); ?></p>
      </div>
      <div class="testimonial-voices-controls grid justify-items-start gap-group">
        <div class="testimonial-controls flex items-center gap-item">
          <?php $render_buttons('testimonial'); ?>
          <?= str_replace('text-muted', 'text-body', $count_html); ?>
        </div>
        <div class="testimonial-voices-people flex gap-inset js-tabs-list js-testimonial-tabs" role="tablist" aria-label="Customers">
          <?php foreach ($voice_slugs as $index => $slug): ?>
            <?php $person = $person_props($testimonials[$slug], 'md'); ?>
            <button
              class="testimonial-voices-tab cursor-pointer rounded-full opacity-70 outline-offset-4 outline-ring transition-opacity duration-fast hover:opacity-100 focus-visible:outline-2 aria-selected:opacity-100 aria-selected:ring-2 aria-selected:ring-inverse aria-selected:ring-offset-2 motion-reduce:transition-none js-tabs-tab"
              aria-label="<?= e($person['name']); ?>"
              <?= $tab_attributes($index, 0); ?>
            >
              <?php component('avatar', $person + ['size' => 'lg', 'decorative' => true, 'class' => 'testimonial-avatar']); ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="testimonial-voices-panels lg:col-span-7">
      <?php foreach ($voice_slugs as $index => $slug): ?>
        <?php $testimonial = $testimonials[$slug]; ?>
        <?php $person = $person_props($testimonial, ''); ?>
        <div class="testimonial-voices-panel h-full rounded-container-lg outline-ring focus-visible:outline-2 focus-visible:-outline-offset-4" <?= $panel_attributes($index, 0); ?>>
          <figure class="testimonial-voices-stage relative flex h-full flex-col justify-end">
            <?php // The cut-out stands on the bottom edge, and the card covers a shoulder, never the face. ?>
            <img
              class="<?= e('testimonial-voices-portrait mx-auto w-full max-w-md lg:absolute lg:bottom-0 lg:-left-section lg:mx-0 lg:max-w-[32rem] ' . $enter_classes); ?>"
              src="<?= e($person['src']); ?>"
              alt=""
              width="600"
              height="600"
            >
            <div class="<?= e('testimonial-voices-card relative mx-container mb-section -mt-section grid gap-group rounded-container-lg bg-surface p-container-lg shadow-lifted delay-100 lg:mr-section lg:mb-section lg:ml-auto lg:w-72 ' . $enter_classes); ?>">
              <blockquote class="testimonial-voices-text text-xl font-medium text-pretty text-strong"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
              <figcaption class="testimonial-voices-person grid">
                <span class="testimonial-name text-group-title text-strong"><?= e($person['name']); ?></span>
                <span class="testimonial-role"><?= e($testimonial['role']); ?></span>
              </figcaption>
            </div>
          </figure>
        </div>
      <?php endforeach; ?>
    </div>
    <?php component('glow', [
      'preset'  => 'rose',
      'content' => ob_get_clean(),
      'class'   => 'testimonial-voices grid rounded-container-lg text-body lg:min-h-[38rem] lg:grid-cols-12',
    ]); ?>

  <?php elseif ($view === 'companies'): ?>
    <h2 class="<?= e($title_classes . ' mx-auto max-w-reading text-center'); ?>" id="testimonial-title"><?= e($title); ?></h2>
    <div class="testimonial-companies mt-section grid gap-item">
      <div class="testimonial-companies-tabs grid grid-cols-2 gap-related lg:grid-cols-4 lg:gap-item js-tabs-list" role="tablist" aria-label="Companies">
        <?php foreach ($company_tabs as $index => $item): ?>
          <button
            class="testimonial-companies-tab flex cursor-pointer items-center rounded-container border border-border bg-surface p-inset text-left text-body outline-ring transition-colors duration-fast hover:border-control hover:text-strong focus-visible:outline-2 focus-visible:outline-offset-2 aria-selected:border-inverse aria-selected:text-strong aria-selected:inset-ring aria-selected:inset-ring-inverse motion-reduce:transition-none sm:p-container js-tabs-tab"
            <?= $tab_attributes($index, 0); ?>
          ><?php $render_company($testimonials[$item['slug']]['company']); ?></button>
        <?php endforeach; ?>
      </div>
      <?php foreach ($company_tabs as $index => $item): ?>
        <?php $testimonial = $testimonials[$item['slug']]; ?>
        <?php $person = $person_props($testimonial, ''); ?>
        <div class="testimonial-companies-panel rounded-container-lg outline-ring focus-visible:outline-2 focus-visible:outline-offset-2" <?= $panel_attributes($index, 0); ?>>
          <figure class="testimonial-companies-story grid gap-item lg:grid-cols-12">
            <figcaption class="testimonial-companies-person relative flex min-h-80 items-end overflow-hidden rounded-container-lg p-container lg:col-span-5 lg:min-h-[30rem]" style="<?= e($tint($index)); ?>">
              <img
                class="<?= e('testimonial-companies-portrait absolute inset-x-0 bottom-0 mx-auto w-full max-w-80 lg:max-w-[28rem] ' . $enter_classes); ?>"
                src="<?= e($person['src']); ?>"
                alt=""
                width="600"
                height="600"
              >
              <span class="testimonial-companies-name relative grid rounded-container bg-surface px-container py-inset shadow-lifted">
                <span class="testimonial-name text-group-title text-strong"><?= e($person['name']); ?></span>
                <span class="testimonial-role text-hint text-muted"><?= e($testimonial['role']); ?></span>
              </span>
            </figcaption>
            <div class="testimonial-companies-main relative grid content-between gap-section overflow-hidden rounded-container-lg bg-ink p-container-lg pb-0 sm:p-section sm:pb-0 lg:col-span-7">
              <div class="testimonial-companies-body grid justify-items-start gap-group">
                <blockquote class="testimonial-companies-text text-page-title text-pretty text-on-ink sm:text-public-title"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
                <?php component('button', [
                  'label'      => 'Read Full Story',
                  'href'       => $testimonial['story'],
                  'variant'    => 'secondary',
                  'class'      => 'testimonial-story',
                  'attributes' => ['aria-label' => 'Read Full Story of ' . $person['name']],
                ]); ?>
              </div>
              <?php // What the company ordered drops onto the bottom edge, one after another. ?>
              <div class="testimonial-companies-order grid gap-section">
                <p class="testimonial-source text-on-ink-body"><?= e($testimonial['source']); ?></p>
                <div class="testimonial-companies-products -mx-item flex items-end justify-between" aria-hidden="true">
                  <?php $delays = ['delay-0', 'delay-150', 'delay-75', 'delay-200', 'delay-100']; ?>
                  <?php foreach ($item['products'] as $position => $product): ?>
                    <img
                      class="<?= e(class_names('testimonial-companies-product aspect-square w-1/4 min-w-0 origin-bottom scale-150 object-contain transition duration-slow ease-enter starting:-translate-y-16 starting:opacity-0 motion-reduce:transition-none', $position > 0 ? '-ml-related' : '', $delays[$position % 5])); ?>"
                      src="<?= e(asset('samples/homeware/' . $product . '.webp')); ?>"
                      alt=""
                      loading="lazy"
                    >
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </figure>
        </div>
      <?php endforeach; ?>
    </div>

  <?php elseif ($view === 'video'): ?>
    <?php $cards = []; ?>
    <?php foreach ($video_items as $index => $item): ?>
      <?php $testimonial = $testimonials[$item['slug']]; ?>
      <?php $person = $person_props($testimonial, ''); ?>
      <?php ob_start(); ?>
      <?php if (isset($item['line'])): ?>
        <div class="testimonial-video relative h-full min-h-[30rem] overflow-hidden rounded-container-lg js-testimonial-video" style="<?= e($tint(intdiv($index, 2))); ?>">
          <div class="testimonial-video-cover absolute inset-0 flex flex-col justify-end js-testimonial-video-cover">
            <img
              class="testimonial-video-portrait mx-auto -mb-section min-h-0 w-[calc(100%-2*var(--spacing-inset))] max-w-96 object-contain object-bottom"
              src="<?= e($person['src']); ?>"
              alt=""
              width="600"
              height="600"
              loading="lazy"
            >
            <p class="testimonial-video-time absolute top-container left-container flex items-center gap-related rounded-control bg-surface px-related py-tight text-sm font-medium text-strong tabular-nums">
              <?php component('icon', ['name' => 'play', 'size' => 'sm', 'class' => 'testimonial-video-time-icon fill-current']); ?>
              <span class="sr-only">Video, </span><?= e($clip['duration']); ?>
            </p>
            <?php // The portrait is as wide as the glass and ends behind it, so only the shoulders are covered. ?>
            <div class="testimonial-video-caption relative mx-inset mb-inset flex shrink-0 items-end justify-between gap-item rounded-container border border-surface/60 bg-surface/70 p-container backdrop-blur-xl">
              <div class="testimonial-video-text grid min-w-0 gap-inset">
                <p class="testimonial-video-line text-content-title text-balance text-strong"><?= e($item['line']); ?></p>
                <p class="testimonial-video-person grid">
                  <span class="testimonial-name text-group-title text-strong"><?= e($person['name']); ?></span>
                  <span class="testimonial-role text-body"><?= e($testimonial['role']); ?></span>
                </p>
              </div>
              <?php component('button', [
                'label'     => 'Play the video of ' . $person['name'],
                'icon'      => 'play',
                'icon_only' => true,
                'variant'   => 'secondary',
                'size'      => 'lg',
                'class'     => 'testimonial-video-play js-testimonial-video-play',
              ]); ?>
            </div>
          </div>
          <div class="testimonial-video-player absolute inset-0 bg-inverse js-testimonial-video-player" hidden>
            <?php // A portrait clip fills the card. The top and bottom are cut a little, so keep them free of detail. ?>
            <?php component('video', [
              'src'        => $clip['src'],
              'label'      => $person['name'] . ': ' . $item['line'],
              'tracks'     => $clip['tracks'],
              'poster'     => $clip['poster'],
              'ratio'      => 'portrait',
              'fit'        => 'cover',
              'variant'    => 'flush',
              'class'      => 'testimonial-video-file h-full grid-rows-1 [&_.video-media]:h-full [&_.video-media]:object-[50%_35%] [&_.video-media]:focus-visible:-outline-offset-2',
            ]); ?>
          </div>
        </div>
      <?php else: ?>
        <?php $render_card($testimonial, $item['look']); ?>
      <?php endif; ?>
      <?php $cards[] = ob_get_clean(); ?>
    <?php endforeach; ?>
    <?php component('carousel', [
      'title'   => $title,
      'items'   => $cards,
      'columns' => 3,
      'class'   => 'testimonial-carousel [&_.carousel-title]:text-public-title sm:[&_.carousel-title]:text-5xl sm:[&_.carousel-title]:font-semibold',
    ]); ?>
    <div class="testimonial-footer mt-group flex flex-wrap items-center justify-between gap-item">
      <?= $rating_html; ?>
      <div class="testimonial-footer-end flex items-center justify-between gap-item max-sm:w-full">
        <?= $count_html; ?>
        <?= $reviews_html; ?>
      </div>
    </div>

  <?php elseif ($view === 'centered'): ?>
    <?php // The logos and quotes say enough here, so the title is only for screen readers and the outline of the page. ?>
    <h2 class="sr-only" id="testimonial-title"><?= e($title); ?></h2>
    <div class="testimonial-centered grid justify-items-center gap-group js-carousel">
      <ul class="<?= e('w-full rounded-container ' . $list_classes); ?>" role="list" aria-label="<?= e($title); ?>" tabindex="0">
        <?php foreach ($centered_slugs as $slug): ?>
          <?php $testimonial = $testimonials[$slug]; ?>
          <li class="testimonial-item grid w-full shrink-0 snap-start content-center">
            <figure class="testimonial-centered-quote mx-auto grid max-w-content justify-items-center gap-section text-center">
              <?php $render_company($testimonial['company'], 'text-strong'); ?>
              <blockquote class="testimonial-centered-text text-page-title text-balance text-strong sm:text-5xl sm:font-semibold"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
              <figcaption class="testimonial-centered-person grid justify-items-center gap-inset">
                <?php component('avatar', $person_props($testimonial) + ['size' => 'lg', 'decorative' => true, 'class' => 'testimonial-avatar']); ?>
                <span class="testimonial-person-text grid">
                  <span class="testimonial-name text-group-title text-strong"><?= e($person_props($testimonial)['name']); ?></span>
                  <span class="testimonial-role text-muted"><?= e($testimonial['role']); ?></span>
                </span>
              </figcaption>
            </figure>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="testimonial-controls flex items-center gap-item">
        <?= $count_html; ?>
        <?php $render_buttons('carousel'); ?>
      </div>
    </div>

  <?php elseif ($view === 'numbers'): ?>
    <h2 class="<?= e($title_classes); ?>" id="testimonial-title"><?= e($title); ?></h2>
    <div class="testimonial-numbers mt-section grid gap-item lg:grid-cols-2">
      <div class="testimonial-numbers-quotes relative min-w-0 js-carousel">
        <ul class="<?= e('h-full rounded-container-lg bg-media ' . $list_classes); ?>" role="list" aria-label="Customers and their rooms" tabindex="0">
          <?php foreach ($number_slides as $slide): ?>
            <?php $testimonial = $testimonials[$slide['slug']]; ?>
            <li class="testimonial-item w-full shrink-0 snap-start">
              <figure class="testimonial-numbers-slide relative flex h-full min-h-[34rem] items-end p-container sm:p-container-lg">
                <?php // Taller than the slide and moved up, so the room shows above the card. ?>
                <img
                  class="testimonial-numbers-picture absolute inset-0 h-[80%] w-full object-cover object-[50%_70%]"
                  src="<?= e(asset($slide['picture'])); ?>"
                  alt="<?= e($slide['alt']); ?>"
                  loading="lazy"
                >
                <div class="testimonial-numbers-card relative grid min-h-60 w-full content-between gap-group rounded-container bg-primary p-container-lg">
                  <blockquote class="testimonial-numbers-text text-content-title text-pretty text-on-primary sm:text-page-title"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
                  <div class="testimonial-numbers-person pr-24"><?php $render_person($testimonial, 'text-on-primary', 'text-on-primary-body'); ?></div>
                </div>
              </figure>
            </li>
          <?php endforeach; ?>
        </ul>
        <?php // Once over the whole list, in the corner that every card leaves free. ?>
        <?php $render_buttons('carousel', 'absolute right-section bottom-section sm:right-gutter-lg sm:bottom-gutter-lg'); ?>
      </div>
      <div class="testimonial-numbers-fact relative flex min-h-[38rem] flex-col justify-between gap-section overflow-hidden rounded-container-lg bg-ink sm:min-h-[30rem] p-container-lg sm:p-section">
        <img
          class="testimonial-numbers-light absolute inset-x-0 bottom-0 h-[calc(100%-5rem)] w-full mask-t-from-70% object-cover object-right sm:h-full sm:mask-none"
          src="<?= e(asset($number['picture'])); ?>"
          alt=""
          loading="lazy"
        >
        <div class="testimonial-numbers-main relative grid gap-related">
          <?php // Larger than the type scale, because the number is the picture of this panel. ?>
          <p class="testimonial-numbers-number grid gap-related">
            <span class="testimonial-numbers-value text-[4.5rem] leading-none font-semibold tracking-tight text-on-ink sm:text-[6rem]"><?= e($number['value']); ?></span>
            <span class="testimonial-numbers-label text-page-title text-balance text-on-ink"><?= e($number['label']); ?></span>
          </p>
          <p class="testimonial-text max-w-64 text-lg text-pretty text-on-ink-body"><?= e($number['text']); ?></p>
        </div>
        <div class="testimonial-numbers-action relative"><?= $reviews_html; ?></div>
      </div>
    </div>

  <?php elseif ($view === 'platforms'): ?>
    <div class="testimonial-header flex flex-wrap items-end justify-between gap-item">
      <h2 class="<?= e($title_classes . ' max-w-medium'); ?>" id="testimonial-title"><?= e($title); ?></h2>
      <?= $rating_html; ?>
    </div>
    <?php // testimonial.js sets data-moving, which gives the columns a fixed height and fades their ends. ?>
    <div class="testimonial-posts mt-section grid items-start gap-item data-moving:h-[38rem] data-moving:overflow-hidden data-moving:mask-y-from-85% data-moving:mask-y-to-100% sm:grid-cols-2 lg:grid-cols-3 js-testimonial-posts">
      <?php foreach ($posts as $index => $column): ?>
        <div class="<?= e(class_names('testimonial-posts-column', ['', 'hidden sm:block', 'hidden lg:block'][$index] ?? 'hidden', 'js-testimonial-posts-column')); ?>">
          <ul class="testimonial-posts-list grid gap-item pb-item" role="list">
            <?php foreach ($column as $post): ?>
              <?php $platform = $platforms[$post['platform']]; ?>
              <li class="testimonial-post">
                <figure class="testimonial-post-card grid gap-item rounded-container-lg border border-border bg-surface p-container-lg">
                  <figcaption class="testimonial-post-person flex items-center gap-inset">
                    <?php component('avatar', sample_person($post['person']) + ['size' => 'lg', 'decorative' => true, 'class' => 'testimonial-avatar']); ?>
                    <span class="testimonial-person-text grid min-w-0 grow">
                      <span class="testimonial-name text-group-title text-strong"><?= e(sample_person($post['person'])['name']); ?></span>
                      <span class="testimonial-post-handle truncate text-muted"><?= e($post['handle']); ?></span>
                    </span>
                    <?php component('icon', ['name' => $platform['icon'], 'size' => 'md', 'label' => $platform['label'], 'class' => 'testimonial-post-platform self-start text-muted']); ?>
                  </figcaption>
                  <blockquote class="testimonial-post-text text-lg text-pretty text-strong"><?= e($post['text']); ?></blockquote>
                </figure>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="testimonial-footer mt-group flex flex-wrap items-center justify-center gap-related">
      <?php component('button', [
        'label'      => 'Pause',
        'icon'       => 'pause',
        'variant'    => 'secondary',
        'class'      => 'testimonial-pause js-testimonial-pause',
        'attributes' => ['hidden' => true, 'aria-pressed' => 'false', 'aria-label' => 'Pause the moving posts'],
      ]); ?>
      <?= $reviews_html; ?>
    </div>

  <?php elseif ($view === 'stories'): ?>
    <div class="testimonial-stories grid gap-group js-carousel">
      <div class="testimonial-header flex flex-wrap items-end justify-between gap-item">
        <h2 class="<?= e($title_classes . ' max-w-reading'); ?>" id="testimonial-title"><?= e($title); ?></h2>
        <div class="testimonial-controls flex items-center gap-item">
          <?= $count_html; ?>
          <?php $render_buttons('carousel'); ?>
        </div>
      </div>
      <ul class="<?= e('rounded-container-lg border border-border bg-surface ' . $list_classes); ?>" role="list" aria-label="<?= e($title); ?>" tabindex="0">
        <?php foreach ($stories as $story): ?>
          <?php $testimonial = $testimonials[$story['slug']]; ?>
          <li class="testimonial-item w-full shrink-0 snap-start">
            <div class="testimonial-story-card grid h-full gap-section p-container-lg sm:p-section lg:grid-cols-12 lg:gap-x-gutter-lg">
              <figure class="testimonial-story-main flex flex-col items-start justify-between gap-section lg:col-span-7">
                <?php $render_company($testimonial['company'], 'text-strong'); ?>
                <blockquote class="testimonial-story-text text-page-title text-pretty text-strong sm:text-5xl sm:font-semibold"><?= e('“' . $testimonial['text'] . '”'); ?></blockquote>
                <?php $render_person($testimonial, 'text-strong', 'text-muted'); ?>
              </figure>
              <div class="testimonial-story-side grid content-end gap-item lg:col-span-5 xl:col-span-4 xl:col-start-9">
                <ul class="testimonial-story-results grid overflow-hidden rounded-container" role="list">
                  <?php foreach ($story['results'] as $index => [$value, $label]): ?>
                    <?php $colors = $index === 0 ? ['bg-ink', 'text-on-ink', 'text-on-ink-body'] : ['bg-muted', 'text-strong', 'text-body']; ?>
                    <li class="<?= e('testimonial-story-result grid content-end gap-tight p-container-lg lg:min-h-44 ' . $colors[0]); ?>">
                      <span class="<?= e('testimonial-story-value text-5xl font-semibold tracking-tight ' . $colors[1]); ?>"><?= e($value); ?></span>
                      <span class="<?= e('testimonial-story-label text-lg ' . $colors[2]); ?>"><?= e($label); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
                <?php component('link', [
                  'label'      => 'Read Full Story',
                  'href'       => $testimonial['story'],
                  'class'      => 'testimonial-story justify-self-start text-label text-strong pointer-coarse:py-row-y-md',
                  'attributes' => ['aria-label' => 'Read Full Story of ' . $person_props($testimonial)['name']],
                ]); ?>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

  <?php elseif ($view === 'bento'): ?>
    <?php $story = $testimonials[$bento['story']]; ?>
    <?php $picture = $bento['picture']; ?>
    <h2 class="<?= e($title_classes . ' mx-auto max-w-reading text-center'); ?>" id="testimonial-title"><?= e($title); ?></h2>
    <ul class="testimonial-bento mt-section grid gap-item md:grid-cols-2 lg:grid-cols-12" role="list">
      <li class="testimonial-bento-item md:col-span-2 lg:col-span-8">
        <figure class="testimonial-bento-story relative grid h-full overflow-hidden rounded-container-lg sm:grid-cols-12" style="<?= e($tint(0)); ?>">
          <div class="testimonial-bento-story-main relative z-1 flex flex-col items-start justify-between gap-section p-container-lg sm:col-span-7 sm:p-container-xl sm:pr-0">
            <?php $render_company($story['company'], 'text-strong'); ?>
            <div class="testimonial-bento-story-body grid gap-group">
              <blockquote class="testimonial-bento-story-text text-page-title text-pretty text-strong lg:text-public-title"><?= e('“' . $story['text'] . '”'); ?></blockquote>
              <figcaption class="testimonial-bento-story-person grid">
                <span class="testimonial-name text-group-title text-strong"><?= e($person_props($story)['name']); ?></span>
                <span class="testimonial-role"><?= e($story['role']); ?></span>
              </figcaption>
            </div>
          </div>
          <img
            class="testimonial-bento-portrait mx-auto -mt-group w-full max-w-80 self-end sm:col-span-5 sm:mt-section sm:max-w-none sm:origin-bottom-right sm:scale-115"
            src="<?= e($person_props($story, '')['src']); ?>"
            alt=""
            width="600"
            height="600"
            loading="lazy"
          >
        </figure>
      </li>
      <li class="testimonial-bento-item lg:col-span-4">
        <?php ob_start(); ?>
        <p class="testimonial-bento-source"><?= e($bento['fact']['source']); ?></p>
        <p class="testimonial-bento-number grid gap-related">
          <?php // Larger than the type scale, because the number is the picture of this tile. ?>
          <span class="testimonial-bento-value text-[6rem] leading-none font-semibold tracking-tighter"><?= e($bento['fact']['value']); ?></span>
          <span class="testimonial-bento-label text-page-title text-balance"><?= e($bento['fact']['label']); ?></span>
        </p>
        <?php component('glow', [
          'preset'  => 'nebula',
          'content' => ob_get_clean(),
          'class'   => 'testimonial-bento-fact flex h-full min-h-72 flex-col justify-between gap-section rounded-container-lg p-container-lg sm:p-container-xl',
        ]); ?>
      </li>
      <li class="testimonial-bento-item lg:col-span-4">
        <?php $render_card($testimonials[$bento['quote']], 'ink-large'); ?>
      </li>
      <li class="testimonial-bento-item lg:col-span-4">
        <?php $render_card(['picture' => ['src' => $picture['src'], 'alt' => $picture['alt']]] + $testimonials[$picture['slug']]); ?>
      </li>
      <li class="testimonial-bento-item lg:col-span-4">
        <div class="testimonial-bento-rating flex h-full flex-col items-start justify-between gap-section rounded-container-lg border border-border bg-surface p-container-lg">
          <?php component('avatar-group', [
            'label' => 'Some of our customers',
            'items' => array_map(fn (string $person): array => sample_person($person), $people),
            'class' => 'testimonial-people',
          ]); ?>
          <div class="testimonial-bento-rating-main grid justify-items-start gap-group">
            <div class="testimonial-bento-score grid gap-related">
              <p class="testimonial-bento-value text-[4.5rem] leading-none font-semibold tracking-tighter text-strong"><?= e(number_format($summary['value'], 1)); ?></p>
              <?php component('rating', $summary + ['value_hidden' => true, 'size' => 'lg', 'class' => 'testimonial-rating']); ?>
            </div>
            <?= $reviews_html; ?>
          </div>
        </div>
      </li>
    </ul>

  <?php else: ?>
    <div class="testimonial-header flex flex-wrap items-end justify-between gap-item">
      <h2 class="<?= e($title_classes . ' max-w-medium'); ?>" id="testimonial-title"><?= e($title); ?></h2>
      <?= $rating_html; ?>
    </div>
    <ul
      class="testimonial-wall mt-section grid items-start gap-item sm:grid-cols-2 lg:grid-cols-3 js-masonry js-testimonial-wall"
      role="list"
    >
      <?php foreach ($wall as $slug => $look): ?>
        <li class="testimonial-wall-item rounded-container-lg outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"><?php $render_card($testimonials[$slug], $look); ?></li>
      <?php endforeach; ?>
    </ul>
    <div class="testimonial-more mt-group grid justify-items-center gap-inset js-testimonial-more" hidden>
      <?php component('button', ['label' => 'Show More', 'variant' => 'secondary', 'class' => 'testimonial-more-button js-testimonial-more-button']); ?>
      <p class="testimonial-more-status text-muted tabular-nums js-testimonial-more-status" role="status"></p>
    </div>
  <?php endif; ?>
</section>
