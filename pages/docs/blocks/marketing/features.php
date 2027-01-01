<?php
/**
 * Block:     features
 * Purpose:   Explains what a product or service does, and gives the main feature more weight than the rest.
 * Structure: bento:    Section > one large tile with the product in each color, then smaller tiles with interface parts.
 *            tabs:     Section > one panel with a tab per feature: text beside the part of the interface it is about.
 *            explorer: Section > accordion beside a picture that follows the open feature. On a phone, each picture is
 *                      inside its feature.
 *            callouts: Section > dark panel with the product in the middle, and a line from each feature to its part.
 * Data:      $view and $headers, one title and text per view. The data of each view is under a comment with its name.
 *            person is a key of the sample people: replace sample_person() with your own name and picture. Delete what
 *            you do not use.
 * Behavior:  features.js, beside this file, changes the picture in the explorer view. Load it in scripts/app.js. The
 *            tabs use tabs.js. The colors and the light switch are native inputs, and need no JavaScript.
 */

// bento, tabs, explorer or callouts.
$view = $view ?? 'bento';

// Sample content. Replace it with your own, and use only claims and numbers that are true.
$headers = [
  'bento'    => [
    'title' => 'Buy a lamp without the guesswork',
    'text'  => 'See the color, know the day it arrives, and ask a person when you are not sure.',
  ],
  'tabs'     => [
    'title' => 'Your whole shop, in one place',
    'text'  => 'Know what sold, what to pack and what to order, before the first customer walks in.',
  ],
  'explorer' => [
    'title' => 'One lamp, made to stay',
    'text'  => 'Small decisions that you notice every evening, for years.',
  ],
  'callouts' => [
    'title' => 'Simple on the outside',
    'text'  => 'Four details that make a quiet lamp a good one.',
  ],
];
$header  = $headers[$view];

// Bento view: the colors of the main tile. Key => [label, picture, swatch class, class that shows the picture].
// The classes are written in full, so Tailwind can find them.
$colors = [
  'clay'  => [
    'Clay',
    'samples/homeware/dome-table-lamp-three-quarter-clay.webp',
    'bg-[#d4987c]',
    'group-has-[[value=clay]:checked]/main:opacity-100',
  ],
  'sage'  => [
    'Sage',
    'samples/homeware/dome-table-lamp-three-quarter-sage.webp',
    'bg-[#a3b29b]',
    'group-has-[[value=sage]:checked]/main:opacity-100',
  ],
  'slate' => [
    'Slate',
    'samples/homeware/dome-table-lamp-three-quarter-slate.webp',
    'bg-[#7f8da6]',
    'group-has-[[value=slate]:checked]/main:opacity-100',
  ],
  'white' => [
    'White',
    'samples/homeware/dome-table-lamp-three-quarter.webp',
    'bg-white',
    'group-has-[[value=white]:checked]/main:opacity-100',
  ],
];

$delivery_steps = [
  ['label' => 'Packed', 'description' => 'Tuesday, 15:20'],
  ['label' => 'Out for delivery', 'description' => 'Today, 07:48', 'icon' => 'truck'],
  ['label' => 'At your door', 'description' => 'Between 14:00 and 15:00'],
];

$advice = [
  'person'   => 'sofea',
  'question' => 'Is the small one bright enough to read by?',
  'answer'   => 'Yes, beside a bed. For a sofa, take the large one.',
];

$set = [
  'name'   => 'Two lamps, one color',
  'image'  => 'samples/homeware/dome-table-lamp-pair-sage.webp',
  'price'  => '$228',
  'before' => '$258',
];

$customers = [
  'total'  => '4,800',
  'people' => ['aisyah', 'callum', 'mei_ling', 'samuel'],
];

// Tabs view: key => [tab, title, text, points]. Each key has its interface part below, in $tab_parts.
$tabs = [
  'sales'    => [
    'Sales',
    'See how the week is going',
    'One total for the week and a bar for each day, from the showroom and the online shop.',
    ['Updates with every sale', 'Compares with the same day last week', 'Sends a summary every Monday'],
  ],
  'orders'   => [
    'Orders',
    'Know what to pack next',
    'Orders line up by the time they must leave, so the urgent ones are always on top.',
    ['Prints labels for the whole list', 'Marks orders that wait for stock', 'Tells customers when it ships'],
  ],
  'stock'    => [
    'Stock',
    'Order before you run out',
    'Each product knows how fast it sells, and warns you while there is still time to order more.',
    ['Counts showroom and storage together', 'Warns you two weeks ahead', 'Drafts the order for your supplier'],
  ],
  'messages' => [
    'Messages',
    'Answer with the order in view',
    'Questions arrive beside the order they are about, so nobody has to ask for a number.',
    ['Email and chat in one list', 'Saved replies for common questions', 'Hand over with one note'],
  ],
];

$week         = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
$week_sales   = [620, 540, 710, 680, 940, 1480, 1120];
$open_orders  = [
  ['Dome table lamp, clay', 'HM-2051 · Leaves at 11:00', 'dome-table-lamp-clay.webp', 'Pack now', 'warning'],
  ['Straight-sided mug, set of 4', 'HM-2052 · Leaves at 11:00', 'straight-sided-mug.webp', 'Packed', 'success'],
  ['Round stool', 'HM-2054 · Leaves at 16:00', 'round-stool.webp', 'To pack', 'neutral'],
  ['Deep bowl', 'HM-2057 · Leaves tomorrow', 'deep-bowl.webp', 'To pack', 'neutral'],
];
$stock_levels = [
  ['Dome table lamp, sage', 6, 60, '6 left, 9 days', 'danger'],
  ['Rounded vase', 18, 50, '18 left, 4 weeks', 'warning'],
  ['Round stool', 31, 40, '31 left, 3 months', 'success'],
  ['Storage canister', 44, 50, '44 left, 5 months', 'success'],
];
$conversation = [
  'person'   => 'rania',
  'question' => 'Can I still change my lamp from clay to sage?',
  'answer'   => 'Yes, it has not been packed yet. I changed it for you.',
];

// Explorer view: the first one is open. fact is a number or a few words, with what it means.
$details = [
  [
    'title'   => 'Dims when you touch it',
    'text'    => 'Tap the shade to go from reading light to night light. It remembers the last level you used.',
    'fact'    => ['4', 'light levels'],
    'picture' => 'samples/homeware/dome-table-lamp-three-quarter.webp',
    'alt'     => 'White dome table lamp, seen from slightly above',
  ],
  [
    'title'   => 'Two sizes that belong together',
    'text'    => 'The small one fits a bedside table. The large one lights a desk or the end of a sofa.',
    'fact'    => ['24 or 38 cm', 'tall'],
    'picture' => 'samples/homeware/dome-table-lamp-pair-slate.webp',
    'alt'     => 'A large and a small dome table lamp in slate blue',
  ],
  [
    'title'   => 'Color that goes all the way through',
    'text'    => 'The pigment is in the material, not on top of it. A scratch does not show a different color.',
    'fact'    => ['4', 'colors'],
    'picture' => 'samples/homeware/dome-table-lamp-pair-clay.webp',
    'alt'     => 'A large and a small dome table lamp in clay',
  ],
  [
    'title'   => 'At home in any room',
    'text'    => 'A plain shape suits an old table as well as a new sofa, and moves with you to the next place.',
    'fact'    => ['1.8 kg', 'easy to carry'],
    'picture' => 'samples/homeware/furnished-room.webp',
    'alt'     => 'Living room with a sofa, a vase and a small lamp on a side table',
  ],
];

// Callouts view. y is the height of the line, and reach is how far it goes into the picture, both in percent of the
// picture. The first half is on the left and the second half on the right, each from top to bottom.
$product  = ['image' => 'samples/homeware/dome-table-lamp.webp', 'alt' => 'White dome table lamp'];
$callouts = [
  ['title' => 'Soft light, no glare', 'text' => 'The deep shade hides the bulb, even when you sit low on a sofa.', 'y' => 26, 'reach' => 37],
  ['title' => 'A bulb you can change', 'text' => 'It takes a standard E27 bulb. One comes in the box.', 'y' => 50, 'reach' => 48],
  ['title' => 'Touch to dim', 'text' => 'Tap the top for four levels. There is no switch to look for in the dark.', 'y' => 20, 'reach' => 50],
  ['title' => 'Stays where you put it', 'text' => 'A weighted base and a ring of cork keep it still, and protect the table.', 'y' => 72, 'reach' => 40],
];

$title_classes = 'features-title text-public-title text-balance text-strong sm:text-5xl sm:font-semibold';
$tile_classes  = 'features-tile flex min-w-0 flex-col justify-between gap-group rounded-container-lg bg-surface p-container-lg';
?>
<?php // Title and one sentence of a tile. ?>
<?php $render_tile_text = function (string $title, string $text): void { ?>
  <div class="features-tile-text grid gap-tight">
    <h3 class="features-tile-title text-content-title text-pretty text-strong"><?= e($title); ?></h3>
    <p class="features-tile-description leading-content text-pretty"><?= e($text); ?></p>
  </div>
<?php }; ?>

<section
  class="<?= e(class_names('features mx-auto grid w-full gap-section px-gutter py-page-y text-base text-body', $view === 'explorer' ? 'max-w-page' : 'max-w-wide')); ?>"
  id="features"
  aria-labelledby="features-title"
>
  <?php if (in_array($view, ['bento', 'tabs'], true)): ?>
    <div class="<?= e(class_names('features-header grid gap-item', $view === 'tabs' ? 'mx-auto max-w-reading justify-items-center text-center' : 'lg:grid-cols-12 lg:items-end')); ?>">
      <h2 class="<?= e(class_names($title_classes, $view === 'bento' ? 'lg:col-span-7' : '')); ?>" id="features-title"><?= e($header['title']); ?></h2>
      <p class="<?= e(class_names('features-text text-lg text-pretty', $view === 'bento' ? 'max-w-narrow lg:col-span-4 lg:col-start-9' : '')); ?>"><?= e($header['text']); ?></p>
    </div>
  <?php endif; ?>

  <?php if ($view === 'bento'): ?>
    <div class="features-tiles grid gap-item sm:grid-cols-2 lg:grid-cols-12">
      <?php // The chosen color shows its picture through :has(), so the tile works without JavaScript. ?>
      <div class="features-main group/main relative isolate flex min-h-120 flex-col justify-between gap-group overflow-hidden rounded-container-lg bg-ink p-container-lg sm:col-span-2 sm:p-container-xl lg:col-span-7 lg:row-span-2">
        <div class="features-tile-text grid max-w-narrow gap-related">
          <h3 class="features-tile-title text-page-title text-balance text-on-ink sm:text-public-title">See it in your color first</h3>
          <p class="features-tile-description text-lg text-pretty text-on-ink-body">Choose a color here, then borrow that lamp for 14 days. Pay only if it stays.</p>
        </div>
        <div class="features-main-pictures relative -mx-container-lg min-h-72 grow sm:min-h-96" aria-hidden="true">
          <span class="features-main-glow absolute top-1/2 left-1/2 size-80 -translate-1/2 rounded-full bg-ink-accent opacity-40 blur-3xl sm:size-96"></span>
          <?php foreach ($colors as [$label, $picture, , $shown_class]): ?>
            <img
              class="<?= e(class_names('features-main-picture absolute inset-0 size-full scale-115 object-contain opacity-0 transition-opacity duration-slow ease-move motion-reduce:transition-none', $shown_class)); ?>"
              src="<?= e(asset($picture)); ?>"
              alt=""
              width="1200"
              height="1200"
              loading="lazy"
            >
          <?php endforeach; ?>
        </div>
        <fieldset class="features-colors">
          <legend class="sr-only">Lamp color</legend>
          <div class="features-colors-row grid grid-cols-2 gap-related sm:flex">
            <?php foreach ($colors as $value => [$label, , $swatch_class]): ?>
              <label class="features-color flex h-control-lg cursor-pointer items-center gap-related rounded-full border border-(--text-color-on-ink-muted)/40 pr-control-x-md pl-inset text-label text-on-ink outline-ink-accent transition-colors duration-fast hover:border-(--text-color-on-ink-muted) has-checked:border-transparent has-checked:bg-surface has-checked:text-strong has-focus-visible:outline-2 has-focus-visible:outline-offset-2">
                <input class="features-color-input sr-only" type="radio" name="features_color" value="<?= e($value); ?>" <?= $value === array_key_first($colors) ? 'checked' : ''; ?>>
                <span class="<?= e(class_names('features-color-swatch size-5 rounded-full border border-border-overlay', $swatch_class)); ?>"></span>
                <?= e($label); ?>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>
      </div>

      <div class="<?= e($tile_classes . ' lg:col-span-5'); ?>">
        <?php $render_tile_text('Know the hour it arrives', 'Follow it from our workshop to your door. Change the day with one tap.'); ?>
        <?php component('stepper', [
          'label'   => 'Example of a delivery',
          'variant' => 'vertical',
          'current' => 2,
          'steps'   => $delivery_steps,
          'class'   => 'features-delivery',
        ]); ?>
      </div>

      <div class="<?= e($tile_classes . ' lg:col-span-5'); ?>">
        <?php $render_tile_text('Ask someone who owns one', 'Our team lives with every lamp we sell. Most replies take under an hour.'); ?>
        <div class="features-chat grid gap-item">
          <?php component('message', [
            'name'      => 'You',
            'hide_name' => true,
            'align'     => 'end',
            'bubbles'   => [['text' => $advice['question']]],
          ]); ?>
          <?php $adviser = sample_person($advice['person'], 'sm'); ?>
          <?php component('message', [
            'name'    => $adviser['name'],
            'avatar'  => $adviser,
            'bubbles' => [['text' => $advice['answer']]],
          ]); ?>
        </div>
      </div>

      <div class="<?= e($tile_classes . ' sm:col-span-2 sm:flex-row sm:items-center lg:col-span-7'); ?>">
        <div class="features-set-text grid gap-item sm:max-w-64">
          <?php $render_tile_text('A pair costs less', 'Pick two sizes in one color, and your cart shows the lower price. No code to remember.'); ?>
          <?php component('price', ['current' => $set['price'], 'old' => $set['before'], 'size' => 'lg', 'class' => 'features-set-price']); ?>
        </div>
        <img
          class="features-set-picture mx-auto -my-group w-full max-w-72 sm:mx-0"
          src="<?= e(asset($set['image'])); ?>"
          alt="<?= e($set['name']); ?>"
          width="1200"
          height="1200"
          loading="lazy"
        >
      </div>

      <div class="features-tile features-proof flex min-w-0 flex-col justify-between gap-group rounded-container-lg bg-ink-accent p-container-lg text-ink sm:col-span-2 lg:col-span-5">
        <?php component('avatar-group', [
          'label' => 'Some of our customers',
          'size'  => 'lg',
          'items' => array_map(fn ($person) => sample_person($person, 'sm'), $customers['people']),
        ]); ?>
        <p class="features-proof-text grid gap-tight">
          <?php // Larger than the type scale, because the number is the picture of this tile. ?>
          <span class="features-proof-number text-[4rem] leading-none font-semibold tracking-tighter"><?= e($customers['total']); ?></span>
          <span class="features-proof-label text-lg text-pretty">rooms have one of our lamps, and one person to ask for help.</span>
        </p>
      </div>
    </div>

  <?php elseif ($view === 'tabs'): ?>
    <?php
    $tab_parts = [];

    ob_start();
    component('stat', ['label' => 'This week', 'value' => '$6,090', 'change' => '+14%', 'change_label' => 'compared with last week', 'variant' => 'success', 'size' => 'lg']);
    component('chart', [
      'type'      => 'bar',
      'label'     => 'Sales this week, by day',
      'labels'    => $week,
      'series'    => [['label' => 'Sales', 'values' => $week_sales]],
      'highlight' => 5,
      'prefix'    => '$',
    ]);
    $tab_parts['sales'] = ob_get_clean();

    ob_start();
    ?>
    <p class="features-part-title text-card-title text-strong">To pack today</p>
    <ul class="features-orders -my-row-y-md divide-y divide-border" role="list">
      <?php foreach ($open_orders as [$name, $detail, $image, $label, $variant]): ?>
        <li class="features-order flex flex-wrap items-center gap-x-inset gap-y-tight py-row-y-md">
          <img class="features-order-image max-sm:hidden size-12 shrink-0 rounded-control bg-media object-cover" src="<?= e(asset('samples/homeware/' . $image)); ?>" alt="" width="48" height="48" loading="lazy">
          <span class="features-order-text grid min-w-0 flex-1">
            <span class="features-order-name text-label text-strong"><?= e($name); ?></span>
            <span class="features-order-detail text-hint text-muted"><?= e($detail); ?></span>
          </span>
          <?php component('badge', ['label' => $label, 'variant' => $variant]); ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php
    $tab_parts['orders'] = ob_get_clean();

    ob_start();
    ?>
    <p class="features-part-title text-card-title text-strong">Stock</p>
    <div class="features-stock grid gap-group">
      <?php foreach ($stock_levels as [$name, $amount, $full, $left, $variant]): ?>
        <?php component('progress', ['label' => $name, 'value' => $amount, 'max' => $full, 'value_text' => $left, 'variant' => $variant]); ?>
      <?php endforeach; ?>
    </div>
    <?php
    $tab_parts['stock'] = ob_get_clean();

    $writer = sample_person($conversation['person'], 'sm');
    ob_start();
    component('item-product', [
      'name'    => 'Dome table lamp, sage',
      'detail'  => 'HM-2058 · Changed today',
      'image'   => asset('samples/homeware/dome-table-lamp-sage.webp'),
      'variant' => 'muted',
    ]);
    component('message', ['name' => $writer['name'], 'avatar' => $writer, 'bubbles' => [['text' => $conversation['question']]]]);
    component('message', [
      'name'      => 'You',
      'hide_name' => true,
      'align'     => 'end',
      'bubbles'   => [['text' => $conversation['answer']]],
      'status'    => ['label' => 'Read 10:42'],
    ]);
    $tab_parts['messages'] = ob_get_clean();

    $tab_items = [];
    foreach ($tabs as $key => [$label, $title, $text, $points]) {
      ob_start();
      ?>
      <div class="features-panel grid gap-group p-container-lg sm:p-container-xl lg:grid-cols-12 lg:gap-gutter-lg">
        <div class="features-panel-text grid content-center gap-group lg:col-span-5">
          <div class="features-panel-heading grid gap-related">
            <h3 class="features-panel-title text-page-title text-balance text-strong sm:text-public-title"><?= e($title); ?></h3>
            <p class="features-panel-description text-lg text-pretty"><?= e($text); ?></p>
          </div>
          <ul class="features-points grid gap-inset" role="list">
            <?php foreach ($points as $point): ?>
              <li class="features-point flex items-start gap-related">
                <?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => 'mt-0.5 shrink-0 text-primary']); ?>
                <?= e($point); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php // The same height for every tab, so the page does not jump. ?>
        <?php ob_start(); ?>
        <div class="features-part mx-auto grid w-full max-w-narrow min-w-0 gap-group rounded-container bg-surface p-container-md text-body shadow-lifted sm:p-container-lg"><?= $tab_parts[$key]; ?></div>
        <?php component('glow', [
          'preset'  => 'iris',
          'content' => ob_get_clean(),
          'class'   => 'features-stage grid min-h-112 items-center rounded-container-lg p-container pb-section sm:p-section lg:col-span-7',
        ]); ?>
      </div>
      <?php
      $tab_items[] = ['label' => $label, 'content' => ob_get_clean()];
    }
    component('tabs', [
      'id'      => 'features-tabs',
      'label'   => 'Features',
      'variant' => 'framed',
      'tabs'    => $tab_items,
      'class'   => 'features-tabs rounded-container-lg',
    ]);
    ?>

  <?php elseif ($view === 'explorer'): ?>
    <?php
    $render_picture = function (array $detail, string $class) { ?>
      <figure class="<?= e(class_names('features-picture flex flex-col overflow-hidden rounded-container-lg bg-media', $class)); ?>">
        <img
          class="features-picture-image min-h-0 w-full flex-1 object-contain"
          src="<?= e(asset($detail['picture'])); ?>"
          alt="<?= e($detail['alt']); ?>"
          loading="lazy"
        >
        <figcaption class="features-fact flex flex-wrap items-baseline gap-x-related p-container-lg pt-0 text-strong lg:p-container-xl lg:pt-0">
          <span class="features-fact-value text-public-title lg:text-5xl lg:font-semibold"><?= e($detail['fact'][0]); ?></span>
          <span class="features-fact-label text-lg"><?= e($detail['fact'][1]); ?></span>
        </figcaption>
      </figure>
    <?php };

    $detail_items = [];
    foreach ($details as $index => $detail) {
      ob_start();
      ?>
      <p class="features-detail-text max-w-narrow text-lg text-pretty"><?= e($detail['text']); ?></p>
      <?php $render_picture($detail, 'mt-item aspect-4/3 lg:hidden'); ?>
      <?php
      $detail_items[] = ['title' => $detail['title'], 'content' => ob_get_clean(), 'open' => $index === 0];
    }
    ?>
    <div class="features-explorer grid gap-section lg:grid-cols-12 lg:items-center lg:gap-x-gutter-lg js-features-explorer">
      <div class="features-explorer-text grid gap-section lg:col-span-5">
        <div class="features-header grid gap-item">
          <h2 class="<?= e($title_classes); ?>" id="features-title"><?= e($header['title']); ?></h2>
          <p class="features-text text-lg text-pretty"><?= e($header['text']); ?></p>
        </div>
        <?php // Larger titles than in an FAQ, because they are the features. The height leaves room for the open text. ?>
        <?php component('accordion', [
          'id'    => 'features-details',
          'items' => $detail_items,
          'class' => 'features-details border-y border-border lg:min-h-88 lg:border-b-0 [&_.accordion-chevron]:mt-1.5 [&_.accordion-title]:text-section-title [&_.accordion-trigger]:py-row-y-lg',
        ]); ?>
      </div>
      <div class="features-pictures relative aspect-square max-lg:hidden lg:col-span-7">
        <?php foreach ($details as $index => $detail): ?>
          <div class="features-picture-layer absolute inset-0 opacity-0 transition-opacity duration-slow ease-move data-active:opacity-100 motion-reduce:transition-none js-features-picture" <?= attributes(['data-active' => $index === 0, 'aria-hidden' => $index === 0 ? '' : 'true']); ?>>
            <?php $render_picture($detail, 'size-full'); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  <?php else: ?>
    <div class="features-scene group/scene relative isolate grid gap-section overflow-hidden rounded-container-lg bg-ink px-container-lg py-section sm:p-section lg:py-page-y">
      <div class="features-header mx-auto grid max-w-reading justify-items-center gap-item text-center">
        <h2 class="features-title text-public-title text-balance text-on-ink sm:text-5xl sm:font-semibold" id="features-title"><?= e($header['title']); ?></h2>
        <p class="features-text text-lg text-pretty text-on-ink-body"><?= e($header['text']); ?></p>
      </div>
      <?php // From lg the picture is 32rem wide. Each line starts beside it, and its length is a part of that width. ?>
      <div class="features-stage relative grid gap-group [--picture:28rem] lg:-mt-section xl:[--picture:32rem]">
        <div class="features-product relative mx-auto aspect-square w-full max-w-96 lg:max-w-(--picture)">
          <?php // Warm light is a color of the scene, not of the brand. It fades with the switch below. ?>
          <span class="features-light absolute -inset-x-1/5 top-[-15%] -z-10 aspect-square bg-radial from-orange-200/60 via-orange-300/15 via-35% to-transparent to-65% opacity-0 transition-opacity duration-slow ease-move group-has-[.features-switch_input:checked]/scene:opacity-100 motion-reduce:transition-none"></span>
          <img
            class="features-product-image size-full object-contain brightness-50 transition-[filter] duration-slow ease-move group-has-[.features-switch_input:checked]/scene:brightness-100 motion-reduce:transition-none"
            src="<?= e(asset($product['image'])); ?>"
            alt="<?= e($product['alt']); ?>"
            width="1200"
            height="1200"
          >
        </div>
        <div class="features-switch mx-auto w-32 lg:-mt-group rounded-container bg-surface px-container py-row-y-sm">
          <?php component('switch', ['label' => 'Light', 'name' => 'features_lamp', 'checked' => true]); ?>
        </div>
        <ul class="features-callouts grid gap-group sm:max-lg:grid-cols-2 lg:contents" role="list">
          <?php foreach ($callouts as $index => $callout): ?>
            <?php $is_left = $index < count($callouts) / 2; ?>
            <li
              class="<?= e(class_names(
                'features-callout max-lg:border-t max-lg:border-(--text-color-on-ink-muted)/30 max-lg:pt-item lg:absolute lg:top-(--y) lg:-translate-y-3 lg:w-[calc(50%-var(--picture)/2)]',
                $is_left ? 'lg:left-0 lg:pr-item lg:text-right' : 'lg:right-0 lg:pl-item'
              )); ?>"
              style="<?= e('--y: ' . $callout['y'] . '%; --reach: ' . $callout['reach'] / 100); ?>"
            >
              <span
                class="<?= e(class_names(
                  'features-callout-line absolute top-3 h-px w-[calc(var(--picture)*var(--reach))] bg-(--text-color-on-ink-muted) max-lg:hidden',
                  'after:absolute after:-top-1 after:size-2.25 after:rounded-full after:border-2 after:border-ink after:bg-ink-accent',
                  $is_left ? 'left-full after:right-0' : 'right-full after:left-0'
                )); ?>"
                aria-hidden="true"
              ></span>
              <h3 class="features-callout-title text-content-title text-pretty text-on-ink"><?= e($callout['title']); ?></h3>
              <p class="features-callout-text mt-tight leading-content text-pretty text-on-ink-body"><?= e($callout['text']); ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>
</section>
