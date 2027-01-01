<?php
/**
 * Block:     testimonial
 * Purpose:   Lets customers say why the product is worth buying, in their own words.
 * Structure: quote:   Section > heading with the count and buttons, then one large quote at a time beside the person.
 *            row:     Section > carousel of quote cards, then the average rating, the count and a link to all reviews.
 *            results: Section > heading, one large result and two smaller ones with their quotes, then the rating.
 *            wall:    Section > heading and rating, then cards of different heights, and a button to show more.
 * Data:      $view, $testimonials, $summary and $headings. Each testimonial has a slug. The lists under "quote", "row",
 *            "results" and "wall" name the ones to show, in order. person is a key of the sample people: replace
 *            sample_person() with your own name and picture. Without a picture, the avatar shows initials. story is a
 *            link to the full story, and source says how you know the person is a customer. Delete what you do not use.
 * Behavior:  testimonial.js, beside this file, counts the quotes in view and shows more of the wall. Load it in
 *            scripts/app.js. The quote view also uses carousel.js, and the wall uses masonry.js from
 *            pages/docs/patterns. Without JavaScript every quote is still there, and the rows scroll.
 */

// quote, row, results or wall.
$view = $view ?? 'quote';

// Sample content. Replace it with real quotes, and ask each person before you show their name and picture.
$testimonials = [
  'studio'     => [
    'person' => 'marcus',
    'role'   => 'Office manager, Northside Studio',
    'text'   => 'We furnished four meeting rooms in a week. Every lamp arrived whole, and the invoice was right the '
      . 'first time.',
    'source' => 'Ordered 16 lamps',
    'story'  => '#testimonial',
  ],
  'cafe'       => [
    'person' => 'rania',
    'role'   => 'Owner, Corner Table Cafe',
    'text'   => 'Our mugs go through the dishwasher six times a day. After a year, we have replaced two.',
    'source' => 'Ordered 120 mugs',
    'story'  => '#testimonial',
  ],
  'guesthouse' => [
    'person' => 'arjun',
    'role'   => 'Manager, Garden Row Guesthouse',
    'text'   => 'Guests ask where the lamps are from before they ask for the wifi password.',
    'source' => 'Ordered 24 lamps',
    'story'  => '#testimonial',
  ],
  'designer'   => [
    'person' => 'thandi',
    'role'   => 'Interior designer',
    'text'   => 'I can put these pieces in any room I design. They hold their own, and they never shout.',
    'source' => 'Customer since 2022',
    'story'  => '#testimonial',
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
  'quote'   => 'In their words',
  'row'     => 'What customers tell us',
  'results' => 'What changed for them',
  'wall'    => 'Loved in all kinds of homes',
];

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
$result_picture = ['src' => 'samples/homeware/dome-table-lamp-pair.webp', 'alt' => 'A large and a small dome table lamp'];
$people         = ['henry', 'mei_ling', 'aisyah', 'callum'];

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

// Look of a card => [surface, quote, name, other text].
$card_looks = [
  'plain'   => ['border border-border bg-surface', 'text-lg text-strong', 'text-strong', 'text-muted'],
  'large'   => ['border border-border bg-surface', 'text-page-title text-strong', 'text-strong', 'text-muted'],
  'primary' => ['bg-primary', 'text-page-title text-on-primary', 'text-on-primary', 'text-on-primary-body'],
  'ink'     => ['bg-ink', 'text-page-title text-on-ink', 'text-on-ink', 'text-on-ink-body'],
];

$title         = $headings[$view];
$title_classes = 'testimonial-title text-public-title text-balance text-strong sm:text-5xl sm:font-semibold';
$person_props  = fn (array $testimonial, string $size = 'sm'): array => isset($testimonial['person'])
  ? sample_person($testimonial['person'], $size)
  : ['name' => $testimonial['name'], 'src' => ''];
?>
<?php // Name, role and source of one quote. The colors come from the surface around it. ?>
<?php $render_person = function (array $testimonial, string $name_class, string $text_class) use ($person_props): void { ?>
  <figcaption class="testimonial-person flex items-center gap-inset">
    <?php component('avatar', $person_props($testimonial) + [
      'size'       => 'lg',
      'decorative' => true,
      'class'      => 'testimonial-avatar shrink-0',
    ]); ?>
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
          <div class="testimonial-buttons flex gap-related js-carousel-buttons" hidden>
            <?php component('button', [
              'label'     => 'Previous quote',
              'icon'      => 'chevron-left',
              'icon_only' => true,
              'variant'   => 'secondary',
              'class'     => 'testimonial-previous js-carousel-previous',
            ]); ?>
            <?php component('button', [
              'label'     => 'Next quote',
              'icon'      => 'chevron-right',
              'icon_only' => true,
              'variant'   => 'secondary',
              'class'     => 'testimonial-next js-carousel-next',
            ]); ?>
          </div>
        </div>
      </div>
      <ul
        class="testimonial-list relative flex snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth rounded-container-lg bg-primary-subtle outline-ring [scrollbar-width:none] focus-visible:outline-2 focus-visible:outline-offset-2 motion-reduce:scroll-auto js-carousel-list"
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
                <figcaption class="testimonial-quote-person grid justify-items-start gap-item">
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
        [$surface, , $name_class, $text_class] = $card_looks[['ink', 'plain', 'primary'][$index] ?? 'plain'];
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
              <?php $render_person($testimonial, $name_class, $text_class); ?>
            </div>
            <?php if ($is_main): ?>
              <img
                class="testimonial-result-picture aspect-video w-full object-contain object-bottom"
                src="<?= e(asset($result_picture['src'])); ?>"
                alt="<?= e($result_picture['alt']); ?>"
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
