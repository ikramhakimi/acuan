<?php
/**
 * Block:     product-reviews
 * Purpose:   Shows all reviews of one product, and lets people find the ones that matter to them.
 * Structure: Section > heading with a button to write a review, the average with the filters, then the results.
 *            Results > count, filters button and sort, active filters, reviews, and a button for more.
 *            list has the filters in a side column, and the two most helpful reviews on top. scores has a panel with
 *            the average of each score, and the scores beside each review. wall has full reviews in cards.
 * Data:      $view picks one of $products. Write the reviews with the newest first. The average, the count and the
 *            shares come from them. A review can have choice, verified, photos, reply, and scores by the keys of
 *            $products['scores']. votes is how many people found it helpful. Without reviews, a message asks for the
 *            first one. Photos are the file names of $photos.
 * Behavior:  product-reviews.js, beside this file, filters, sorts, shortens and votes. Load it in scripts/app.js.
 *            Below lg it moves the one form into the drawer. Without JavaScript all reviews show in full.
 *            Clear buttons reset the form, so its first state must be without filters. The wall also needs masonry.js.
 * Layout:    Use it once on a page. The page needs the toast component once, to confirm that a review was sent.
 */

// list, scores or wall.
$view = $view ?? 'list';

// Sample content. Replace it with your own product, reviews and links.
$product_link = '#product-reviews';
$shop_name    = 'the shop';
$shows_within = 'within 2 working days';
$photos       = [
  'dome-table-lamp-sage'               => 'A green table lamp, from the side',
  'dome-table-lamp-pair-clay'          => 'Two orange table lamps in different sizes',
  'dome-table-lamp-three-quarter-clay' => 'The orange lamp, from slightly above',
  'design-studio'                      => 'A worktable with a lamp, a stool and a shelf with a mug',
  'round-stool'                        => 'The stool from the front',
  'stool-stack'                        => 'The stool with a canister, a bowl and a mug on top',
  'straight-sided-mug'                 => 'The mug with its handle to the right',
  'desk-flat-lay'                      => 'The mug on a desk with a notebook and a bowl, from above',
  'wall-shelves'                       => 'The mug on a shelf between a vase and a bowl',
];
$products     = [
  'list'   => [
    'name'    => 'Dome Table Lamp',
    'step'    => 5,
    'reviews' => [
      ['person' => 'grace', 'rating' => 5, 'date' => '2026-12-18', 'choice' => 'Sage, 32 cm', 'verified' => true, 'votes' => 21, 'photos' => ['dome-table-lamp-sage'], 'text' => 'The lowest step is dim enough to read beside someone who is asleep. The green is softer than on my screen, and I like it more.'],
      ['person' => 'marcus', 'rating' => 2, 'date' => '2026-12-15', 'choice' => 'Slate, 24 cm', 'verified' => true, 'votes' => 17, 'text' => 'The light itself is lovely, but the touch control is too sensitive for a bedside table. My cat turns it on at night by walking past, and dusting the base changes the brightness. I moved it to the hallway, where nobody touches it, and there it works well. It would be a better lamp with a small switch on the cable. I kept it because the shade looks good and the finish has no flaws, but I would not buy a second one for the bedroom.', 'reply' => ['date' => '2026-12-16', 'text' => 'Thank you for telling us, Marcus. Hold the base for ten seconds to lock it. It then only reacts to a long press, so your cat can walk past.']],
      ['person' => 'henry', 'rating' => 4, 'date' => '2026-12-09', 'choice' => 'Chalk, 24 cm', 'verified' => true, 'votes' => 9, 'text' => 'Heavy base, so it stays where you put it. I would have liked a longer cable.'],
      ['person' => 'rania', 'rating' => 5, 'date' => '2026-12-04', 'choice' => 'Clay, 24 cm and 32 cm', 'verified' => true, 'votes' => 34, 'photos' => ['dome-table-lamp-pair-clay', 'dome-table-lamp-three-quarter-clay'], 'text' => 'I bought both sizes for the two ends of a long sideboard, and they look like one set. The small one is bright enough for a side table, but not to work by. The large one lights half the room on its highest step. What I like most is that you never see the bulb, even when you sit on the floor with the children. The color is the same on both, a warm orange that turns almost pink in the evening. They came in one box with no plastic, and it took me two minutes to put in the bulbs and plug them in.'],
      ['person' => 'abena', 'rating' => 5, 'date' => '2026-11-27', 'choice' => 'Clay, 32 cm', 'verified' => true, 'votes' => 12, 'text' => 'We bought one for each side of the bed. Two months on there is not a mark on them.'],
      ['person' => 'danial', 'rating' => 5, 'date' => '2026-11-21', 'votes' => 3, 'text' => 'A gift from my sister. It is the only lamp we still use in the living room.'],
      ['person' => 'kavitha', 'rating' => 1, 'date' => '2026-11-16', 'choice' => 'Chalk, 32 cm', 'verified' => true, 'votes' => 14, 'text' => 'The shade arrived with a dent on one side.', 'reply' => ['date' => '2026-11-17', 'text' => 'We are sorry, Kavitha. A new shade is on its way, and you can keep the old one for parts.']],
      ['person' => 'oliver', 'rating' => 4, 'date' => '2026-11-08', 'choice' => 'Slate, 32 cm', 'verified' => true, 'votes' => 6, 'photos' => ['design-studio'], 'text' => 'It stands on my worktable all day. The middle step is right for writing, and the shade keeps the light off my screen.'],
      ['person' => 'salmah', 'rating' => 5, 'date' => '2026-10-30', 'choice' => 'Sage, 24 cm', 'verified' => true, 'votes' => 8, 'text' => 'Small enough for a narrow shelf. My mother finds the touch base easier than a switch.'],
      ['person' => 'callum', 'rating' => 3, 'date' => '2026-10-22', 'choice' => 'Chalk, 32 cm', 'verified' => true, 'votes' => 5, 'text' => 'Good lamp, but white shows every fingerprint. Choose a darker color if you dim it often.'],
      ['person' => 'mei_ling', 'rating' => 5, 'date' => '2026-10-11', 'choice' => 'Sage, 32 cm', 'verified' => true, 'votes' => 4, 'text' => 'The box was smaller than I expected, and everything in it was paper.'],
      ['person' => 'zainuddin', 'rating' => 5, 'date' => '2026-09-28', 'choice' => 'Chalk, 24 cm', 'verified' => true, 'votes' => 7, 'text' => 'Easy to turn on in the dark, because you can touch the base anywhere.'],
      ['person' => 'emma', 'rating' => 4, 'date' => '2026-09-14', 'votes' => 2, 'text' => 'I use it in a room I rent out, and guests ask where it is from. One star less, because the bulb that came with it is a little yellow.'],
      ['person' => 'samuel', 'rating' => 5, 'date' => '2026-08-31', 'choice' => 'Slate, 24 cm', 'verified' => true, 'votes' => 1, 'text' => 'The blue is exactly as in the pictures.'],
    ],
  ],
  'scores' => [
    'name'    => 'Round Stool',
    'step'    => 5,
    'scores'  => ['comfort' => 'Comfort', 'quality' => 'Quality', 'value' => 'Value'],
    'reviews' => [
      ['person' => 'callum', 'rating' => 5, 'date' => '2026-12-19', 'choice' => '45 cm', 'verified' => true, 'votes' => 16, 'scores' => ['comfort' => 4, 'quality' => 5, 'value' => 5], 'text' => 'It is a bedside table most of the year, and a chair when my family visits. Solid in both jobs.'],
      ['person' => 'teresa', 'rating' => 5, 'date' => '2026-12-11', 'choice' => '65 cm', 'verified' => true, 'votes' => 22, 'scores' => ['comfort' => 5, 'quality' => 5, 'value' => 4], 'photos' => ['round-stool'], 'text' => 'The right height for our kitchen counter, and light enough for me to carry with one hand.'],
      ['person' => 'farid', 'rating' => 2, 'date' => '2026-12-05', 'choice' => '75 cm', 'verified' => true, 'votes' => 13, 'scores' => ['comfort' => 1, 'quality' => 4, 'value' => 2], 'text' => 'Well made, but the tall one has no bar for your feet. After ten minutes my legs hurt. I work at a high table most of the morning, so I need to shift my weight, and on this stool there is nowhere to put it. The seat is also wider than it looks, which pushes your knees apart when you sit close to the table. For a quick coffee at a counter it is fine. For anything longer I would take the 45 cm one and a lower table.', 'reply' => ['date' => '2026-12-07', 'text' => 'You are right about the tall stool, Farid. We are testing one with a foot bar, and will write to you when it is ready. Until then you can send yours back for free.']],
      ['person' => 'irfan', 'rating' => 4, 'date' => '2026-11-30', 'choice' => '45 cm', 'verified' => true, 'votes' => 19, 'scores' => ['comfort' => 4, 'quality' => 5, 'value' => 4], 'text' => 'Beautiful wood. Put felt under the legs if you have a wooden floor, because none came in the box.'],
      ['person' => 'sofea', 'rating' => 5, 'date' => '2026-11-24', 'choice' => '45 cm', 'verified' => true, 'votes' => 8, 'scores' => ['comfort' => 4, 'quality' => 5, 'value' => 5], 'photos' => ['stool-stack'], 'text' => 'My daughter stacks everything we own on it. It has not moved yet.'],
      ['person' => 'ismail', 'rating' => 4, 'date' => '2026-11-15', 'choice' => '65 cm', 'verified' => true, 'votes' => 5, 'scores' => ['comfort' => 3, 'quality' => 5, 'value' => 3], 'text' => 'A lot of money for a stool, but the joints are better than on chairs that cost twice as much.'],
      ['person' => 'nadia', 'rating' => 5, 'date' => '2026-11-02', 'votes' => 4, 'scores' => ['comfort' => 5, 'quality' => 4, 'value' => 4], 'text' => 'The dip in the seat is small, but you feel it. I sat through a long dinner without a cushion.'],
      ['person' => 'harpreet', 'rating' => 5, 'date' => '2026-10-25', 'choice' => '45 cm', 'verified' => true, 'votes' => 11, 'scores' => ['comfort' => 4, 'quality' => 5, 'value' => 4], 'photos' => ['design-studio'], 'text' => 'I pull it out from under my worktable ten times a day. The edge is round, so it never catches my trousers.'],
      ['person' => 'thandi', 'rating' => 3, 'date' => '2026-10-13', 'choice' => '65 cm', 'verified' => true, 'votes' => 7, 'scores' => ['comfort' => 3, 'quality' => 3, 'value' => 3], 'text' => 'One leg was darker than the others. You get used to it, but I had hoped for a closer match.'],
      ['person' => 'laila', 'rating' => 5, 'date' => '2026-09-29', 'choice' => '45 cm', 'verified' => true, 'votes' => 9, 'scores' => ['comfort' => 5, 'quality' => 5, 'value' => 5], 'text' => 'I sit on it to put on my shoes. It is steady when I push myself up.'],
      ['person' => 'adam', 'rating' => 4, 'date' => '2026-09-16', 'choice' => '45 cm', 'verified' => true, 'votes' => 2, 'scores' => ['comfort' => 3, 'quality' => 4, 'value' => 4], 'text' => 'It smelled of oil for the first week. Since then I have no complaints.'],
      ['person' => 'aisyah', 'rating' => 5, 'date' => '2026-08-20', 'choice' => '65 cm', 'verified' => true, 'votes' => 3, 'scores' => ['comfort' => 4, 'quality' => 5, 'value' => 4], 'text' => 'We ordered three, and the grain is different on each one.'],
    ],
  ],
  'wall'   => [
    'name'    => 'Everyday Mug',
    'step'    => 9,
    'reviews' => [
      ['person' => 'arjun', 'rating' => 5, 'date' => '2026-12-21', 'choice' => 'Set of 6', 'verified' => true, 'votes' => 14, 'photos' => ['wall-shelves'], 'text' => 'These replaced six mugs that did not match. They fit under our machine with a finger to spare.'],
      ['person' => 'ryan', 'rating' => 5, 'date' => '2026-12-17', 'choice' => 'One mug', 'verified' => true, 'votes' => 6, 'text' => 'My coffee is still warm when the meeting ends.'],
      ['person' => 'emma', 'rating' => 4, 'date' => '2026-12-14', 'choice' => 'One mug', 'verified' => true, 'votes' => 18, 'text' => 'Good size and a good handle. The matte glaze shows tea stains, but they come off.', 'reply' => ['date' => '2026-12-15', 'text' => 'Baking soda and a soft sponge work best, Emma.']],
      ['person' => 'laila', 'rating' => 5, 'date' => '2026-12-08', 'choice' => 'Set of 4', 'verified' => true, 'votes' => 9, 'text' => 'My hands are not what they were, and I can hold this one.'],
      ['person' => 'salmah', 'rating' => 5, 'date' => '2026-12-02', 'choice' => 'Set of 4', 'verified' => true, 'votes' => 23, 'text' => 'One arrived with a chip. I sent a photo and had a new one three days later.'],
      ['person' => 'samuel', 'rating' => 3, 'date' => '2026-11-28', 'choice' => 'One mug', 'verified' => true, 'votes' => 11, 'text' => 'Heavier than I expected. Lovely at home, but too much for a tray with six of them.'],
      ['person' => 'grace', 'rating' => 5, 'date' => '2026-11-22', 'choice' => 'One mug', 'verified' => true, 'votes' => 7, 'photos' => ['desk-flat-lay'], 'text' => 'It lives on my desk.'],
      ['person' => 'irfan', 'rating' => 4, 'date' => '2026-11-17', 'votes' => 3, 'text' => 'Two stack well. Three do not, and the product page says so.'],
      ['person' => 'mei_ling', 'rating' => 5, 'date' => '2026-11-10', 'choice' => 'Set of 6', 'verified' => true, 'votes' => 5, 'text' => 'Every morning starts with this mug.'],
      ['person' => 'henry', 'rating' => 2, 'date' => '2026-11-03', 'choice' => 'Set of 4', 'verified' => true, 'votes' => 12, 'text' => 'The unglazed ring at the bottom scratched our table. Use a coaster.', 'reply' => ['date' => '2026-11-04', 'text' => 'We are sorry, Henry. We now polish the ring on every mug, and have sent you four new ones.']],
      ['person' => 'thandi', 'rating' => 5, 'date' => '2026-10-27', 'choice' => 'Set of 4', 'verified' => true, 'votes' => 4, 'photos' => ['straight-sided-mug'], 'text' => 'Simple, in a good way. It went through the dishwasher a hundred times and looks new.'],
      ['person' => 'adam', 'rating' => 5, 'date' => '2026-10-19', 'choice' => 'One mug', 'verified' => true, 'votes' => 2, 'text' => 'Bought one. Then five more.'],
      ['person' => 'rania', 'rating' => 4, 'date' => '2026-10-08', 'choice' => 'Set of 6', 'verified' => true, 'votes' => 3, 'text' => 'A little too tall for the top rack of our dishwasher, but fine in the bottom one.'],
      ['person' => 'zainuddin', 'rating' => 5, 'date' => '2026-09-25', 'votes' => 6, 'text' => 'A mug should hold enough tea for one newspaper. This one does.'],
      ['person' => 'abena', 'rating' => 5, 'date' => '2026-09-12', 'choice' => 'Set of 4', 'verified' => true, 'votes' => 1, 'text' => 'We took them to a new flat in one box, without paper around them. All four made it.'],
    ],
  ],
];

// The first options are in every view. A view with scores also sorts by them.
$sort_options = [
  'newest'  => 'Newest',
  'votes'   => 'Most helpful',
  'highest' => 'Highest rating',
  'lowest'  => 'Lowest rating',
];

// Up to this length a review on the wall is set in larger type.
$short_length = 60;

$product   = $products[$view] ?? $products['list'];
$reviews   = array_map(fn ($review) => $review + [
  'choice'   => '',
  'verified' => false,
  'photos'   => [],
  'reply'    => [],
  'scores'   => [],
], $product['reviews']);
$scores    = $product['scores'] ?? [];
$is_scores = $view === 'scores';
$is_wall   = $view === 'wall';
$total     = count($reviews);
$average   = fn (array $values): float => round(array_sum($values) / max(1, count($values)), 1);
$picture   = fn (string $name): string => asset('samples/homeware/' . $name . '.webp');
$date      = fn (string $day): string => date('j F Y', strtotime($day));
$stars     = fn (int $count): string => $count === 1 ? '1 star' : $count . ' stars';

$total_label = $total . ($total === 1 ? ' review' : ' reviews');
$ratings     = array_column($reviews, 'rating');
$rating      = $average($ratings);
$star_counts = array_count_values($ratings);

foreach ($scores as $key => $label) {
  $sort_options[$key] = 'Highest ' . strtolower($label);
}

// The best of each side by votes. Both show, or none.
$most_helpful = function (bool $is_good) use ($reviews): ?int {
  $matches = array_filter($reviews, fn ($review) => ($review['rating'] >= 4) === $is_good);
  $votes   = array_map(fn ($review) => $review['votes'], $matches);
  return $votes === [] ? null : array_search(max($votes), $votes, true);
};
$highlights   = [
  ['title' => 'Most helpful good review', 'icon' => 'thumbs-up', 'index' => $most_helpful(true)],
  ['title' => 'Most helpful critical review', 'icon' => 'thumbs-down', 'index' => $most_helpful(false)],
];
$has_pair     = $view === 'list' && !in_array(null, array_column($highlights, 'index'), true);

// One lightbox for the photos of all reviews. Each review knows the place of its first photo.
$lightbox_items = [];
$photo_starts   = [];
foreach ($reviews as $index => $review) {
  $photo_starts[$index] = count($lightbox_items);
  foreach ($review['photos'] as $photo) {
    $lightbox_items[] = [
      'src'     => $picture($photo),
      'alt'     => $photos[$photo],
      'caption' => implode(', ', array_filter(['Photo by ' . sample_person($review['person'])['name'], $review['choice']])),
    ];
  }
}

$form_id      = 'product-reviews-filters';
$clear        = ['type' => 'reset', 'attributes' => ['form' => $form_id]];
$write_button = [
  'label'      => 'Write a Review',
  'class'      => 'product-reviews-write js-dialog-open',
  'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'product-reviews-dialog'],
];

// Field ID => label, for the buttons that remove a filter.
$filter_labels = [];
foreach ([5, 4, 3, 2, 1] as $count) {
  $filter_labels['product-reviews-stars-' . $count] = $stars($count);
}
$filter_labels += [
  'product-reviews-verified' => 'Verified purchase',
  'product-reviews-photos'   => 'With photos',
];

$card_classes = 'rounded-container-lg border border-border bg-surface';
// Each row has its own line on top, because divide-y would leave a line under the last one that shows. On the card of
// scores the first line moves onto the edge of the card, and is cut off there.
$list_classes = [
  'list'   => 'border-b border-border',
  'scores' => 'overflow-hidden px-container-md lg:px-container-lg ' . $card_classes,
  'wall'   => 'grid items-start gap-item sm:grid-cols-2 lg:grid-cols-3 js-masonry',
];
$item_classes = [
  'list'   => 'grid gap-item border-t border-border py-group',
  'scores' => '-mt-px grid gap-item border-t border-border py-container-md lg:grid-cols-12 lg:gap-group lg:py-container-lg',
  'wall'   => 'grid gap-item p-container-md ' . $card_classes,
];
?>

<?php
$render_person = function (array $review, string $name_id) {
  $person = sample_person($review['person']);
  ?>
  <div class="product-reviews-person flex items-center gap-inset">
    <?php component('avatar', $person + ['size' => 'lg', 'decorative' => true, 'class' => 'product-reviews-avatar']); ?>
    <div class="product-reviews-person-text min-w-0">
      <p class="product-reviews-name font-medium text-strong" id="<?= e($name_id); ?>"><?= e($person['name']); ?></p>
      <?php if ($review['choice'] !== ''): ?>
        <p class="product-reviews-choice text-hint text-muted"><?= e('Bought ' . $review['choice']); ?></p>
      <?php endif; ?>
      <?php if ($review['verified']): ?>
        <p class="product-reviews-verified flex items-center gap-tight text-hint text-success">
          <?php component('icon', ['name' => 'shield-check', 'size' => 'sm']); ?>
          Verified purchase
        </p>
      <?php endif; ?>
    </div>
  </div>
  <?php
};

$render_score = function (array $review) use ($date) {
  ?>
  <div class="product-reviews-score flex flex-wrap items-center gap-related">
    <?php component('rating', ['value' => $review['rating'], 'value_hidden' => true, 'size' => 'sm', 'class' => 'product-reviews-rating']); ?>
    <time class="product-reviews-date text-hint text-muted" datetime="<?= e($review['date']); ?>"><?= e($date($review['date'])); ?></time>
  </div>
  <?php
};

// JavaScript shortens the text and shows the button, only when the text is longer than four lines.
$render_text = function (array $review, string $name_id) {
  ?>
  <div class="product-reviews-words grid justify-items-start gap-tight js-product-reviews-words">
    <p class="product-reviews-text max-w-reading leading-content text-pretty data-short:line-clamp-4 js-product-reviews-text"><?= e($review['text']); ?></p>
    <?php component('button', [
      'label'      => 'Read More',
      'variant'    => 'ghost',
      'size'       => 'sm',
      'class'      => 'product-reviews-more -ml-control-x-sm js-product-reviews-more',
      'attributes' => ['hidden' => true, 'aria-expanded' => 'false', 'aria-describedby' => $name_id],
    ]); ?>
  </div>
  <?php
};

$render_photos = function (array $review, int $first) use ($photos, $picture, $is_wall) {
  if ($review['photos'] === []) {
    return;
  }
  ?>
  <ul class="product-reviews-photos flex gap-related" role="list">
    <?php foreach ($review['photos'] as $offset => $photo): ?>
      <li class="<?= e(class_names('product-reviews-photo', $is_wall ? 'min-w-0 flex-1' : 'w-24')); ?>">
        <button
          class="product-reviews-photo-button block w-full cursor-zoom-in rounded-container outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-dialog-open"
          type="button"
          aria-haspopup="dialog"
          aria-label="<?= e('View larger: ' . $photos[$photo]); ?>"
          data-dialog="product-reviews-lightbox"
          data-lightbox-index="<?= $first + $offset; ?>"
        >
          <?php component('image', [
            'src'   => $picture($photo),
            'ratio' => $is_wall ? 'photo' : 'square',
            'class' => 'product-reviews-image',
          ]); ?>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
};

// A line on the left ties the answer to the review. It shows on the page and on a card.
$render_reply = function (array $review) use ($date, $shop_name) {
  if ($review['reply'] === []) {
    return;
  }
  ?>
  <div class="product-reviews-reply grid max-w-reading gap-tight border-l-2 border-field pl-item">
    <p class="product-reviews-reply-title flex flex-wrap items-baseline gap-x-related">
      <span class="product-reviews-reply-name font-medium text-strong"><?= e('Reply from ' . $shop_name); ?></span>
      <time class="product-reviews-reply-date text-hint text-muted" datetime="<?= e($review['reply']['date']); ?>"><?= e($date($review['reply']['date'])); ?></time>
    </p>
    <p class="product-reviews-reply-text leading-content text-pretty"><?= e($review['reply']['text']); ?></p>
  </div>
  <?php
};

$render_vote = function (array $review, int $index, string $name_id) {
  ?>
  <div class="product-reviews-vote">
    <?php component('button', [
      'label'      => 'Helpful',
      'count'      => $review['votes'],
      'icon'       => 'thumbs-up',
      'variant'    => 'secondary',
      'size'       => 'sm',
      'class'      => 'product-reviews-helpful aria-pressed:border-inverse aria-pressed:[&_.icon]:fill-current js-product-reviews-helpful',
      'attributes' => ['aria-pressed' => 'false', 'aria-describedby' => $name_id, 'data-review' => $index],
    ]); ?>
  </div>
  <?php
};
?>

<?php // The one form. On large screens it is beside the average, and below lg in the drawer. ?>
<?php ob_start(); ?>
<form
  class="<?= e(class_names('product-reviews-filters grid content-start gap-item', $is_wall ? 'lg:grid-cols-2 lg:items-start lg:gap-section' : '', 'js-product-reviews-form')); ?>"
  id="<?= e($form_id); ?>"
  aria-label="Filter reviews"
  autocomplete="off"
>
  <?php ob_start(); ?>
  <ul class="product-reviews-shares grid divide-y divide-border border-y border-border" role="list">
    <?php foreach ([5, 4, 3, 2, 1] as $count): ?>
      <?php // The label of the checkbox covers the whole row, so the bar can be pressed too. ?>
      <li class="product-reviews-share relative flex items-center gap-inset py-row-y-sm pointer-coarse:py-0 hover:[&_.checkbox-control]:border-primary [&_.checkbox-label]:after:absolute [&_.checkbox-label]:after:inset-0">
        <div class="product-reviews-share-stars w-20 shrink-0">
          <?php component('checkbox', [
            'label' => $stars($count),
            'name'  => 'stars',
            'id'    => 'product-reviews-stars-' . $count,
            'value' => $count,
          ]); ?>
        </div>
        <?php component('progress', [
          'label'          => 'Reviews with ' . $stars($count),
          'label_hidden'   => true,
          'value'          => $star_counts[$count] ?? 0,
          'max'            => max(1, $total),
          'value_text'     => round(($star_counts[$count] ?? 0) / max(1, $total) * 100) . '%',
          'value_position' => 'end',
          'class'          => 'product-reviews-share-bar',
        ]); ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php component('fieldset', [
    'legend'  => 'Stars',
    'id'      => 'product-reviews-stars',
    'content' => ob_get_clean(),
    'class'   => 'product-reviews-stars',
  ]); ?>
  <?php ob_start(); ?>
  <div class="product-reviews-switches grid gap-item pointer-coarse:gap-0">
    <?php component('switch', ['label' => 'Verified purchase', 'name' => 'verified', 'id' => 'product-reviews-verified']); ?>
    <?php component('switch', ['label' => 'With photos', 'name' => 'photos', 'id' => 'product-reviews-photos']); ?>
  </div>
  <?php component('fieldset', [
    'legend'  => 'Show only',
    'id'      => 'product-reviews-only',
    'content' => ob_get_clean(),
    'class'   => 'product-reviews-only',
  ]); ?>
  <?php // Speaks in the drawer, where the page behind is silent. ?>
  <p class="product-reviews-form-status sr-only js-product-reviews-form-status" role="status"></p>
</form>
<?php $filters_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="product-reviews-average flex items-center gap-item">
  <span class="product-reviews-average-value text-5xl font-semibold tracking-tight text-strong tabular-nums" aria-hidden="true"><?= e(number_format($rating, 1)); ?></span>
  <div class="product-reviews-average-text grid gap-tight">
    <?php component('rating', ['value' => $rating, 'value_hidden' => true, 'class' => 'product-reviews-average-rating']); ?>
    <p class="product-reviews-average-count text-hint text-muted"><?= e($total_label); ?></p>
  </div>
</div>
<?php $average_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="product-reviews-heading grid max-w-reading gap-related">
  <h2 class="product-reviews-title text-public-title text-balance text-strong" id="product-reviews-title">Customer reviews</h2>
  <p class="product-reviews-description text-lg text-body">
    What people say about the <?php component('link', ['label' => $product['name'], 'href' => $product_link, 'class' => 'product-reviews-link']); ?>
  </p>
</div>
<?php $heading_html = ob_get_clean(); ?>

<section class="product-reviews mx-auto grid w-full max-w-page gap-group px-gutter py-section sm:gap-section sm:py-page-y js-product-reviews" id="product-reviews" aria-labelledby="product-reviews-title" data-step="<?= e($product['step']); ?>">
  <?php if ($total === 0): ?>
    <?= $heading_html; ?>
    <?php component('empty', [
      'title'       => 'No reviews yet',
      'description' => 'Do you have one at home? Be the first to say what it is like.',
      'icon'        => 'message-square',
      'variant'     => 'outline',
      'actions'     => [$write_button],
      'class'       => 'product-reviews-none',
    ]); ?>
  <?php else: ?>
    <?php if ($is_wall): ?>
      <?php // Three columns, the same as the cards below. ?>
      <div class="product-reviews-header grid items-start gap-group lg:grid-cols-3 lg:gap-item">
        <div class="product-reviews-intro grid justify-items-start gap-group">
          <?= $heading_html; ?>
          <?= $average_html; ?>
          <?php component('button', $write_button); ?>
        </div>
        <div class="<?= e(class_names('product-reviews-sidebar hidden p-container-lg lg:col-span-2 lg:block js-product-reviews-sidebar', $card_classes)); ?>"><?= $filters_html; ?></div>
      </div>
    <?php else: ?>
      <div class="product-reviews-header flex flex-wrap items-end justify-between gap-item">
        <?= $heading_html; ?>
        <?php component('button', $write_button); ?>
      </div>
    <?php endif; ?>

    <?php if ($is_scores): ?>
      <div class="<?= e(class_names('product-reviews-panel grid gap-container-lg p-container-md lg:grid-cols-12 lg:gap-section lg:p-container-lg', $card_classes)); ?>">
        <div class="product-reviews-panel-scores grid content-start gap-group lg:col-span-6">
          <?= $average_html; ?>
          <div class="product-reviews-averages grid gap-item border-t border-border pt-container-lg">
            <h3 class="product-reviews-averages-title text-group-title text-strong">Average scores</h3>
            <?php foreach ($scores as $key => $label): ?>
              <?php component('progress', [
                'label' => $label,
                'value' => $average(array_map(fn ($review) => $review['scores'][$key], $reviews)),
                'max'   => 5,
                'steps' => true,
                'class' => 'product-reviews-average-score',
              ]); ?>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="product-reviews-sidebar hidden lg:col-span-6 lg:block lg:border-l lg:border-border lg:pl-section js-product-reviews-sidebar"><?= $filters_html; ?></div>
      </div>
    <?php endif; ?>

    <div class="<?= e(class_names('product-reviews-body grid gap-group', $view === 'list' ? 'lg:grid-cols-12 lg:gap-section' : '')); ?>">
      <?php if ($view === 'list'): ?>
        <div class="product-reviews-summary grid content-start gap-group lg:sticky lg:top-group lg:col-span-4 lg:self-start">
          <?= $average_html; ?>
          <div class="product-reviews-sidebar hidden lg:block js-product-reviews-sidebar"><?= $filters_html; ?></div>
        </div>
      <?php endif; ?>

      <div class="<?= e(class_names('product-reviews-results grid min-w-0 content-start gap-group', $view === 'list' ? 'lg:col-span-8' : '')); ?>">
        <?php if ($has_pair): ?>
          <div class="product-reviews-pair grid gap-item sm:grid-cols-2 js-product-reviews-pair">
            <?php foreach ($highlights as $position => $highlight): ?>
              <?php
              $review  = $reviews[$highlight['index']];
              $name_id = 'product-reviews-pair-name-' . $position;
              ?>
              <article class="<?= e(class_names('product-reviews-highlight grid content-start gap-item p-container-md', $card_classes)); ?>" aria-labelledby="product-reviews-pair-title-<?= $position; ?>">
                <h3 class="product-reviews-highlight-title flex items-center gap-related text-group-title text-strong" id="product-reviews-pair-title-<?= $position; ?>">
                  <?php component('icon', ['name' => $highlight['icon'], 'size' => 'sm']); ?>
                  <?= e($highlight['title']); ?>
                </h3>
                <?php $render_score($review); ?>
                <?php $render_text($review, $name_id); ?>
                <p class="product-reviews-highlight-person text-hint text-muted">
                  <span class="product-reviews-highlight-name font-medium text-strong" id="<?= e($name_id); ?>"><?= e(sample_person($review['person'])['name']); ?></span>
                  <span class="product-reviews-dot" aria-hidden="true">·</span>
                  <span class="product-reviews-highlight-votes js-product-reviews-votes" data-review="<?= $highlight['index']; ?>"><?= e($review['votes']); ?></span> people found this helpful
                </p>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="product-reviews-main grid gap-item">
          <div class="product-reviews-toolbar flex flex-wrap items-center justify-between gap-x-item gap-y-inset">
            <p
              class="product-reviews-count rounded-item font-medium text-strong outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-product-reviews-count"
              tabindex="-1"
            ><?= e($total_label); ?></p>
            <div class="product-reviews-controls flex items-center justify-between gap-item max-sm:w-full">
              <?php component('drawer', [
                'id'      => 'product-reviews-drawer',
                'title'   => 'Filters',
                'side'    => 'bottom',
                'content' => '<div class="product-reviews-drawer-content js-product-reviews-drawer"></div>',
                'trigger' => [
                  'label'   => 'Filters',
                  'count'   => '0',
                  'icon'    => 'sliders-horizontal',
                  'variant' => 'secondary',
                  'class'   => 'product-reviews-open not-data-filtered:[&_.button-count]:hidden lg:hidden js-product-reviews-open',
                ],
                'actions' => [
                  ['label' => 'Show ' . $total . ($total === 1 ? ' Review' : ' Reviews'), 'class' => 'product-reviews-show js-dialog-close js-product-reviews-show'],
                  $clear + ['label' => 'Clear All', 'variant' => 'secondary', 'class' => 'product-reviews-clear'],
                ],
              ]); ?>
              <?php // In one row, with a label that is only as wide as its text. ?>
              <?php component('select', [
                'label'      => 'Sort by',
                'name'       => 'product_reviews_sort',
                'id'         => 'product-reviews-sort',
                'options'    => $sort_options,
                'value'      => 'newest',
                'class'      => 'product-reviews-sort [&.field]:flex [&.field]:w-auto [&.field]:items-center [&_.field-label]:shrink-0',
                'attributes' => ['autocomplete' => 'off'],
              ]); ?>
            </div>
          </div>

          <ul class="product-reviews-active flex flex-wrap items-center gap-related js-product-reviews-active" role="list" aria-label="Active filters" hidden>
            <?php foreach ($filter_labels as $field => $label): ?>
              <li class="product-reviews-active-item js-product-reviews-active-item" data-field="<?= e($field); ?>" hidden>
                <?php component('button', [
                  'label'         => $label,
                  'icon'          => 'x',
                  'icon_position' => 'end',
                  'variant'       => 'secondary',
                  'size'          => 'sm',
                  'shape'         => 'pill',
                  'class'         => 'product-reviews-remove js-product-reviews-remove',
                  'attributes'    => ['aria-label' => 'Remove filter: ' . $label],
                ]); ?>
              </li>
            <?php endforeach; ?>
            <li class="product-reviews-active-clear">
              <?php component('button', $clear + ['label' => 'Clear All', 'variant' => 'ghost', 'size' => 'sm', 'class' => 'product-reviews-clear']); ?>
            </li>
          </ul>

          <ul class="<?= e(class_names('product-reviews-list', variant($list_classes, $view), 'js-product-reviews-list')); ?>" role="list">
            <?php foreach ($reviews as $index => $review): ?>
              <?php $name_id = 'product-reviews-name-' . $index; ?>
              <li
                class="<?= e(class_names(
                  'product-reviews-item min-w-0 outline-ring focus-visible:outline-2 focus-visible:outline-offset-2',
                  variant($item_classes, $view),
                  'js-product-reviews-item'
                )); ?>"
                aria-labelledby="<?= e($name_id); ?>"
                <?= attributes([
                  'data-date'     => str_replace('-', '', $review['date']),
                  'data-rating'   => $review['rating'],
                  'data-votes'    => $review['votes'],
                  'data-verified' => $review['verified'],
                  'data-photos'   => $review['photos'] !== [],
                ]); ?>
                <?php foreach ($review['scores'] as $key => $value): ?>
                  data-<?= e($key); ?>="<?= e($value); ?>"
                <?php endforeach; ?>
              >
                <?php if ($is_scores): ?>
                  <div class="product-reviews-side grid content-start gap-inset lg:col-span-3">
                    <?php $render_person($review, $name_id); ?>
                    <?php $render_score($review); ?>
                  </div>
                  <div class="product-reviews-content grid min-w-0 content-start gap-item lg:col-span-6">
                    <?php $render_text($review, $name_id); ?>
                    <?php $render_photos($review, $photo_starts[$index]); ?>
                    <?php $render_reply($review); ?>
                    <?php $render_vote($review, $index, $name_id); ?>
                  </div>
                  <div class="product-reviews-scores grid content-start gap-inset max-lg:order-1 sm:max-lg:grid-cols-3 sm:max-lg:gap-group lg:col-span-3">
                    <?php foreach ($scores as $key => $label): ?>
                      <?php component('progress', [
                        'label' => $label,
                        'value' => $review['scores'][$key],
                        'max'   => 5,
                        'steps' => true,
                        'size'  => 'sm',
                        'class' => 'product-reviews-item-score',
                      ]); ?>
                    <?php endforeach; ?>
                  </div>
                <?php elseif ($is_wall): ?>
                  <?php $render_photos($review, $photo_starts[$index]); ?>
                  <?php $render_score($review); ?>
                  <p class="<?= e(class_names('product-reviews-text text-pretty', strlen($review['text']) <= $short_length ? 'text-2xl text-strong' : 'leading-content')); ?>"><?= e($review['text']); ?></p>
                  <?php $render_person($review, $name_id); ?>
                  <?php $render_reply($review); ?>
                  <?php $render_vote($review, $index, $name_id); ?>
                <?php else: ?>
                  <?php $render_person($review, $name_id); ?>
                  <div class="product-reviews-content grid gap-related">
                    <?php $render_text($review, $name_id); ?>
                    <?php $render_score($review); ?>
                  </div>
                  <?php $render_photos($review, $photo_starts[$index]); ?>
                  <?php $render_reply($review); ?>
                  <?php $render_vote($review, $index, $name_id); ?>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <?php component('empty', [
            'title'       => 'No reviews match',
            'description' => 'Choose more stars, or turn off a filter.',
            'icon'        => 'search',
            'variant'     => 'outline',
            'actions'     => [$clear + ['label' => 'Clear Filters', 'variant' => 'secondary', 'class' => 'product-reviews-clear']],
            'class'       => 'product-reviews-empty js-product-reviews-empty',
            'attributes'  => ['hidden' => true],
          ]); ?>

          <div class="product-reviews-next grid justify-items-center gap-inset pt-item js-product-reviews-next" hidden>
            <p class="product-reviews-shown text-hint text-muted js-product-reviews-shown"></p>
            <?php component('button', ['label' => 'Show More Reviews', 'variant' => 'secondary', 'class' => 'product-reviews-load js-product-reviews-load']); ?>
          </div>
        </div>
      </div>
    </div>

    <?php if ($lightbox_items !== []): ?>
      <?php component('lightbox', [
        'id'         => 'product-reviews-lightbox',
        'label'      => 'Photos from reviews of the ' . $product['name'],
        'items'      => $lightbox_items,
        'thumbnails' => false,
      ]); ?>
    <?php endif; ?>
    <p class="product-reviews-status sr-only js-product-reviews-status" role="status"></p>
  <?php endif; ?>

  <?php ob_start(); ?>
  <div class="product-reviews-fields grid gap-item">
    <?php component('rating', [
      'legend'     => 'Your rating',
      'name'       => 'product_reviews_rating',
      'id'         => 'product-reviews-rating',
      'required'   => true,
      'attributes' => ['data-error' => 'Choose 1 to 5 stars'],
    ]); ?>
    <?php if ($scores !== []): ?>
      <div class="product-reviews-score-fields grid gap-item sm:grid-cols-3">
        <?php foreach ($scores as $key => $label): ?>
          <?php component('rating', [
            'legend' => $label,
            'name'   => 'product_reviews_' . $key,
            'id'     => 'product-reviews-field-' . $key,
          ]); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php component('textarea', [
      'label'      => 'Your review',
      'name'       => 'product_reviews_text',
      'id'         => 'product-reviews-text',
      'rows'       => 4,
      'hint'       => 'What should other people know before they buy?',
      'required'   => true,
      'attributes' => ['data-error' => 'Write a few words about the product'],
    ]); ?>
  </div>
  <?php $review_fields = ob_get_clean(); ?>
  <?php component('dialog', [
    'id'          => 'product-reviews-dialog',
    'title'       => 'Review the ' . $product['name'],
    'description' => 'We read every review first. Yours will show on this page ' . $shows_within . '.',
    'content'     => component_html('form', [
      // Closes the dialog without loading a page. Send it to your server with method post and an action.
      'method'     => 'dialog',
      'content'    => $review_fields,
      'actions'    => [
        ['label' => 'Send Review', 'type' => 'submit'],
        ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
      ],
      'class'      => 'product-reviews-form js-product-reviews-write-form',
      'attributes' => ['data-sent' => 'Thank you. Your review will show ' . $shows_within],
    ]),
    'class'       => 'product-reviews-dialog',
  ]); ?>
</section>
