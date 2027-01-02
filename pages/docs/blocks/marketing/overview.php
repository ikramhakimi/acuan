<?php
/**
 * Block:     overview
 * Purpose:   Tells one story about one place, service, product or company in tiles to read or try, with one main action.
 * Structure: place:   Form > title and action, a floor plan to choose a room on, its picture, its sun and the hours.
 *            visit:   Form > a sky with the workshop and four times to choose, what happens then, the price with the
 *                     action, and the way from the station. From lg, the way comes before the price.
 *            process: Section > title, then a drawn lamp beside the four steps that build it, the days, the maker and
 *                     the action. On a phone, only the chosen step shows its text.
 * Data:      $view and $headers, one title and text per view. The data of each view is under a comment with its name.
 *            Every view has four choices, in the order of $choices. To add a fifth, add it to each list of classes too.
 *            person is a key of the sample people: replace sample_person() with your own name. Delete what you do not use.
 * Drawings:  The plan, sky, way and lamp are SVG, hidden from screen readers. Everything they say is also in the text.
 * Behavior:  The choices are native radios, and :has() shows what belongs to them, so the views work without JavaScript.
 *            overview.js, beside this file, tells screen readers what changed and answers the form. Load it in
 *            scripts/app.js. Nothing is sent: give the form an action of your own.
 */

// place, visit or process.
$view = $view ?? 'place';

// Sample content. Replace it with your own, and use only hours, prices and times that are true.
$headers = [
  'place'   => [
    'title'  => 'A showroom you can sit down in',
    'text'   => 'Four rooms, furnished like a home. Choose one on the plan, and come when the sun is in it.',
    'action' => 'Book a Visit',
  ],
  'visit'   => [
    'title'  => 'See a lamp being made',
    'text'   => 'The workshop changes through the day. Choose a time to see what you would walk in on.',
    'action' => 'Book This Visit',
  ],
  'process' => [
    'title'  => 'How one lamp comes together',
    'text'   => 'Four steps, one pair of hands. Choose a step to see what it adds.',
    'action' => 'Choose Your Lamp',
  ],
];
$header  = $headers[$view];

// Place view. area is where the room is on the plan: left, top, width and height in percent. sun is from and to, in
// hours. phrase is its name in a sentence. color is the wall, and blends with a picture on white or light gray.
$open  = [10, 19];
$rooms = [
  'living'  => [
    'name'   => 'Living room',
    'phrase' => 'the living room',
    'size'   => '46 m²',
    'text'   => 'Three sofas, from firm to very soft. Try them with a lamp on each side.',
    'sun'    => [15, 18],
    'note'   => 'Low sun from the west, so you see how each fabric handles glare.',
    'color'  => '#edcfbf',
    'alt'    => 'White sofa beside a side table with a clay dome lamp',
    'area'   => [0, 0, 57.1, 57.5],
  ],
  'dining'  => [
    'name'   => 'Dining',
    'phrase' => 'the dining room',
    'size'   => '26 m²',
    'text'   => 'A round table for six. Sit down, and see if your knees agree with it.',
    'sun'    => [10, 12],
    'note'   => 'Morning light from the east, like a late breakfast.',
    'color'  => '#d8d2e4',
    'alt'    => 'White round table with two stools and a slate bowl',
    'area'   => [57.1, 0, 42.9, 42.5],
  ],
  'bedroom' => [
    'name'   => 'Bedroom',
    'phrase' => 'the bedroom',
    'size'   => '35 m²',
    'text'   => 'Lie down and reach for the lamp. We close the curtains, so you can test it in the dark.',
    'sun'    => [12, 15],
    'note'   => 'Bright at midday, so you see the true color of the sheets.',
    'color'  => '#c9d6c1',
    'alt'    => 'White bed beside a stool with a sage dome lamp',
    'area'   => [57.1, 42.5, 42.9, 57.5],
  ],
  'reading' => [
    'name'   => 'Reading',
    'phrase' => 'the reading room',
    'size'   => '21 m²',
    'text'   => 'One deep chair and a shelf of books. Stay for a chapter. Nobody will hurry you.',
    'sun'    => [13, 18],
    'note'   => 'Two windows, and the longest sun in the building.',
    'color'  => '#ead9b8',
    'alt'    => 'White armchair with a sage cushion beside a tall vase',
    'area'   => [0, 57.5, 35.7, 42.5],
  ],
];
$hours = [
  ['label' => 'Monday to Friday', 'value' => '10:00 to 19:00'],
  ['label' => 'Saturday', 'value' => '10:00 to 17:00'],
  ['label' => 'Sunday', 'value' => 'Closed'],
];
$place = ['name' => 'Northside Home', 'address' => '14 Garden Row, Northside'];

// Visit view. The sky shows the time of day, not the weather.
$times = [
  '10:00' => [
    'name'  => 'Wiring',
    'title' => 'A lamp gets its cable',
    'text'  => 'One cable, two screws and a test. Stand close while we work, and ask anything.',
    'image' => 'samples/homeware/workshop-hands.webp',
    'alt'   => 'Two hands pull a cable into the base of a slate lamp, beside a screwdriver',
  ],
  '13:00' => [
    'name'  => 'Color',
    'title' => 'Colors in daylight',
    'text'  => 'The best hour to compare clay, cork and oak. Hold them at the window, where the colors are true.',
    'image' => 'samples/homeware/material-samples.webp',
    'alt'   => 'Samples of wood, clay, cork and fabric side by side',
  ],
  '15:00' => [
    'name'  => 'Building',
    'title' => 'Your turn to build one',
    'text'  => 'There is a tray of parts at every seat. Put a lamp together, and see if it lights up.',
    'image' => 'samples/homeware/class-table.webp',
    'alt'   => 'Long clay table with six stools, and the parts of a lamp on six trays',
  ],
  '18:00' => [
    'name'  => 'Light',
    'title' => 'Every lamp on',
    'text'  => 'We turn off the ceiling lights and switch on the whole window. Then it is your turn to dim them.',
    'image' => 'samples/homeware/shop-front.webp',
    'alt'   => 'Blue shop front at night, with three lamps lit in the window',
  ],
];
$visit = [
  'day'     => 'Friday',
  'price'   => '$18',
  'unit'    => 'per person',
  'details' => '50 minutes, with up to six people. Children under 12 come free with an adult. Wear something that can get dusty.',
];
$way   = [
  'title' => '4 minutes from the station',
  'text'  => 'Flat all the way, and no steps at the door.',
  'steps' => [
    'Leave Northside Station by exit B',
    'Cross the canal bridge on Garden Row',
    'Look for the green door at number 14',
  ],
];

// Process view. days is how long each step takes. The steps add up to the total by themselves.
$steps = [
  'base'  => [
    'title' => 'Shape the base',
    'text'  => 'We turn a solid ball, flatten one side and add a ring of cork, so it never marks your table.',
    'days'  => 2,
  ],
  'stem'  => [
    'title' => 'Fit the stem',
    'text'  => 'The cable runs inside the stem. We pull it hard, twice, before we close it.',
    'days'  => 1,
  ],
  'shade' => [
    'title' => 'Add the shade',
    'text'  => 'The color goes into the mix, not on top of it. Then the shade needs four days to dry.',
    'days'  => 5,
  ],
  'light' => [
    'title' => 'Switch it on',
    'text'  => 'Every lamp stays on for a full day at the bench. If it does not flicker, we sign the base.',
    'days'  => 1,
  ],
];
$maker = [
  'person' => 'teresa',
  'role'   => 'Lamp maker',
  'quote'  => 'I sign the base because I will see that lamp again. People bring them back after ten years, and I still know which ones are mine.',
  'image'  => 'samples/homeware/maker-portrait.webp',
  'alt'    => 'The lamp maker in a green apron, holding a clay lamp shade',
];
$offer = ['title' => 'Yours starts on Monday', 'text' => 'Four colors and two sizes, from $129.'];

// What belongs to a choice shows while that choice is checked. Tailwind needs each class written out.
$choices = ['a', 'b', 'c', 'd'];
$shown   = [
  'group-has-[[data-choice=a]:checked]/overview:visible group-has-[[data-choice=a]:checked]/overview:opacity-100',
  'group-has-[[data-choice=b]:checked]/overview:visible group-has-[[data-choice=b]:checked]/overview:opacity-100',
  'group-has-[[data-choice=c]:checked]/overview:visible group-has-[[data-choice=c]:checked]/overview:opacity-100',
  'group-has-[[data-choice=d]:checked]/overview:visible group-has-[[data-choice=d]:checked]/overview:opacity-100',
];
$fade    = 'invisible opacity-0 transition-[opacity,visibility] duration-slow ease-move motion-reduce:transition-none ';
$stacked = 'col-start-1 row-start-1 ' . $fade;

$title_classes = 'overview-title text-public-title text-balance sm:text-5xl sm:font-semibold';
$tile_classes  = 'overview-tile relative min-w-0 rounded-container-lg ';

// Answers the form in the place of the action, and tells screen readers what a choice changed.
$answer_html = '<p class="overview-status sr-only js-overview-status" role="status"></p>'
  . '<p class="overview-done min-h-5 text-label text-on-ink js-overview-done" role="status"></p>';
?>
<section
  class="overview group/overview mx-auto grid w-full max-w-wide gap-section px-gutter py-page-y text-base text-body"
  id="overview"
  aria-labelledby="overview-title"
>
  <?php if ($view === 'place'): ?>
    <form class="overview-place grid gap-item sm:grid-cols-2 lg:grid-cols-4 js-overview-form" method="get" action="#overview">
      <div class="<?= e($tile_classes . 'overview-intro flex flex-col items-start justify-between gap-group bg-ink p-container-lg text-on-ink-body sm:col-span-2 sm:p-container-xl'); ?>">
        <div class="overview-heading grid gap-item">
          <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="overview-title"><?= e($header['title']); ?></h2>
          <p class="overview-text max-w-narrow text-lg text-pretty"><?= e($header['text']); ?></p>
        </div>
        <div class="overview-actions flex flex-wrap items-center gap-item">
          <?php component('button', [
            'label'   => $header['action'],
            'type'    => 'submit',
            'variant' => 'secondary',
            'size'    => 'lg',
            'class'   => 'overview-action outline-ink-accent',
          ]); ?>
          <?= $answer_html; ?>
        </div>
      </div>

      <div class="<?= e($tile_classes . 'overview-plan bg-surface p-container sm:col-span-2 sm:p-container-lg lg:col-start-1 lg:row-span-2 lg:row-start-2'); ?>">
        <fieldset class="overview-rooms relative aspect-7/5 w-full">
          <legend class="sr-only">Room</legend>
          <?php // The labels lie under the drawing and take its clicks, so a whole room is the target. ?>
          <?php $index = 0; ?>
          <?php foreach ($rooms as $key => $room): ?>
            <?php [$left, $top, $width, $height] = $room['area']; ?>
            <label
              class="overview-room group/room absolute grid cursor-pointer content-start gap-tight p-inset text-strong outline-ring transition-colors duration-fast hover:bg-hover has-checked:bg-(--room) has-focus-visible:outline-2 has-focus-visible:-outline-offset-12 sm:p-container"
              style="<?= e("left: $left%; top: $top%; width: $width%; height: $height%; --room: " . $room['color']); ?>"
            >
              <span class="overview-room-name flex items-center gap-related text-label">
                <input
                  class="overview-room-input sr-only"
                  type="radio"
                  name="overview_room"
                  value="<?= e($key); ?>"
                  data-choice="<?= e($choices[$index]); ?>"
                  data-status="<?= e($room['name'] . '. ' . $room['text'] . ' Sun from ' . $room['sun'][0] . ':00 to ' . $room['sun'][1] . ':00.'); ?>"
                  data-done="<?= e('Done. Your visit starts in ' . $room['phrase'] . '.'); ?>"
                  <?= attributes(['checked' => $index === 0]); ?>
                >
                <span class="overview-room-dot size-4 shrink-0 rounded-full border border-control bg-surface group-has-checked/room:border-5 group-has-checked/room:border-inverse" aria-hidden="true"></span>
                <?= e($room['name']); ?>
              </span>
              <span class="overview-room-size text-hint text-body"><?= e($room['size']); ?></span>
            </label>
            <?php $index++; ?>
          <?php endforeach; ?>
          <svg class="overview-plan-drawing pointer-events-none absolute inset-0 size-full fill-none" viewBox="0 0 560 400" aria-hidden="true">
            <?php // Sun through the windows of the chosen room. ?>
            <g class="overview-plan-sun fill-chart-2-soft mix-blend-multiply">
              <path class="<?= e($fade . $shown[0]); ?>" d="M8 60v110l190 52V112z"/>
              <path class="<?= e($fade . $shown[1]); ?>" d="M552 40v90l-170 34V74z"/>
              <path class="<?= e($fade . $shown[2]); ?>" d="M380 392h120l-36-150H344z"/>
              <path class="<?= e($fade . $shown[3]); ?>" d="M60 392h90l26-94H86zM8 280v70l110 34v-70z"/>
            </g>
            <g class="overview-plan-furniture fill-surface stroke-control stroke-2">
              <?php // Living room: three sofas around a table. ?>
              <path d="M112 182h136a8 8 0 0 1 8 8v28H104v-28a8 8 0 0 1 8-8zM104 204h152M180 204v14"/>
              <rect x="46" y="130" width="38" height="66" rx="8"/><path d="M58 130v66"/>
              <rect x="268" y="130" width="38" height="66" rx="8"/><path d="M294 130v66"/>
              <circle cx="178" cy="150" r="17"/>
              <?php // Dining: a round table and six stools. ?>
              <circle cx="490" cy="110" r="27"/>
              <circle cx="490" cy="69" r="9"/><circle cx="526" cy="89" r="9"/><circle cx="526" cy="131" r="9"/>
              <circle cx="490" cy="151" r="9"/><circle cx="454" cy="131" r="9"/><circle cx="454" cy="89" r="9"/>
              <?php // Bedroom: a bed between two stools. ?>
              <rect x="432" y="266" width="116" height="92" rx="8"/>
              <rect x="516" y="274" width="24" height="34" rx="6"/><rect x="516" y="316" width="24" height="34" rx="6"/><path d="M500 266v92"/>
              <circle cx="534" cy="248" r="11"/><circle cx="534" cy="376" r="11"/>
              <?php // Reading: a chair, a side table and a shelf. ?>
              <rect x="26" y="328" width="50" height="50" rx="12"/><path d="M38 332v42"/>
              <circle cx="98" cy="354" r="12"/><rect x="180" y="240" width="14" height="72"/>
            </g>
            <g class="overview-plan-walls stroke-inverse stroke-8">
              <path d="M235 396H4V4h552v392H285M320 4v86M320 140v160M320 350v46M320 170h236M4 230h221M285 230h35M200 230v90M200 370v26"/>
            </g>
            <?php // A light line inside the wall makes a window. ?>
            <path class="overview-plan-windows stroke-surface stroke-4" d="M4 60v110M556 40v90M380 396h120M60 396h90M4 280v70"/>
            <path class="overview-plan-door stroke-control stroke-2" d="M235 396v-50a50 50 0 0 1 50 50"/>
          </svg>
          <p class="overview-plan-entrance pointer-events-none absolute top-[64%] left-[36.5%] w-[20%] text-center text-hint text-body">Entrance</p>
        </fieldset>
      </div>

      <div class="<?= e($tile_classes . 'overview-picture isolate grid min-h-112 overflow-hidden bg-media sm:max-lg:min-h-136 sm:col-span-2 lg:col-start-3 lg:row-span-2 lg:row-start-1'); ?>">
        <?php foreach (array_keys($rooms) as $index => $key): ?>
          <?php $room = $rooms[$key]; ?>
          <div
            class="<?= e('overview-picture-room relative ' . $stacked . $shown[$index]); ?>"
            style="<?= e('background-color: ' . $room['color']); ?>"
          >
            <img
              class="overview-picture-image absolute inset-0 size-full object-cover object-[50%_72%] mix-blend-multiply"
              src="<?= e(asset('samples/homeware/room-' . $key . '.webp')); ?>"
              alt="<?= e($room['alt']); ?>"
              width="1024"
              height="1536"
            >
            <div class="overview-picture-text relative grid max-w-narrow gap-tight p-container-lg text-strong sm:p-container-xl">
              <h3 class="overview-picture-title text-page-title"><?= e($room['name']); ?></h3>
              <p class="overview-picture-description text-lg text-pretty"><?= e($room['text']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="<?= e($tile_classes . 'overview-sun grid bg-surface p-container-lg lg:col-start-3 lg:row-start-3'); ?>">
        <?php foreach (array_values($rooms) as $index => $room): ?>
          <?php
          [$from, $to] = $room['sun'];
          $total       = $open[1] - $open[0];
          $bar_style   = sprintf('left: %.1F%%; width: %.1F%%', ($from - $open[0]) / $total * 100, ($to - $from) / $total * 100);
          ?>
          <div class="<?= e('overview-sun-room flex flex-col justify-between gap-group ' . $stacked . $shown[$index]); ?>">
            <div class="overview-sun-text grid gap-tight">
              <h3 class="overview-sun-title text-group-title text-strong"><?= e('Sun in ' . $room['phrase']); ?></h3>
              <p class="overview-sun-time text-page-title text-strong tabular-nums"><?= e($from . ':00 to ' . $to . ':00'); ?></p>
              <p class="overview-sun-note text-pretty"><?= e($room['note']); ?></p>
            </div>
            <div class="overview-sun-day grid gap-related" aria-hidden="true">
              <span class="overview-sun-track relative h-3 rounded-full bg-track">
                <span class="overview-sun-bar absolute inset-y-0 rounded-full bg-chart-2" style="<?= e($bar_style); ?>"></span>
              </span>
              <span class="overview-sun-scale flex justify-between text-hint text-muted tabular-nums">
                <span><?= e($open[0]); ?>:00</span>
                <span>Clear day in March</span>
                <span><?= e($open[1]); ?>:00</span>
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="<?= e($tile_classes . 'overview-hours flex flex-col justify-between gap-group bg-surface p-container-lg lg:col-start-4 lg:row-start-3'); ?>">
        <div class="overview-hours-text grid gap-tight">
          <h3 class="overview-hours-title text-group-title text-strong"><?= e($place['name']); ?></h3>
          <p class="overview-hours-address"><?= e($place['address']); ?></p>
        </div>
        <dl class="overview-hours-list grid divide-y divide-border">
          <?php foreach ($hours as $row): ?>
            <div class="overview-hours-row flex flex-wrap justify-between gap-x-related py-row-y-sm last:pb-0">
              <dt class="overview-hours-day"><?= e($row['label']); ?></dt>
              <dd class="overview-hours-time font-medium text-strong tabular-nums"><?= e($row['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </form>

  <?php elseif ($view === 'visit'): ?>
    <?php
    // From the morning to the evening. The sun keeps one element, so it moves between its four places.
    $skies = [
      'bg-linear-to-b from-info-soft to-warning-soft',
      'bg-linear-to-b from-info-border to-info-subtle',
      'bg-linear-to-b from-info-soft via-info-subtle to-caution-border',
      'bg-linear-to-b from-ink from-40% via-highlight via-62% to-caution-bright to-84%',
    ];
    $sun_classes = class_names(
      'overview-sky-sun absolute bottom-0 left-0 size-14 rounded-full bg-warning-border transition-[translate,background-color] duration-slow ease-move motion-reduce:transition-none lg:size-18',
      'translate-x-[8cqw] -translate-y-28 lg:translate-x-[50cqw] lg:-translate-y-44',
      'group-has-[[data-choice=b]:checked]/overview:translate-x-[42cqw] group-has-[[data-choice=b]:checked]/overview:-translate-y-44',
      'lg:group-has-[[data-choice=b]:checked]/overview:translate-x-[66cqw] lg:group-has-[[data-choice=b]:checked]/overview:-translate-y-84',
      'group-has-[[data-choice=c]:checked]/overview:translate-x-[72cqw] group-has-[[data-choice=c]:checked]/overview:-translate-y-36',
      'lg:group-has-[[data-choice=c]:checked]/overview:translate-x-[84cqw] lg:group-has-[[data-choice=c]:checked]/overview:-translate-y-64',
      'group-has-[[data-choice=d]:checked]/overview:translate-x-[76cqw] group-has-[[data-choice=d]:checked]/overview:-translate-y-18',
      'lg:group-has-[[data-choice=d]:checked]/overview:translate-x-[85cqw] lg:group-has-[[data-choice=d]:checked]/overview:-translate-y-28',
      'group-has-[[data-choice=d]:checked]/overview:bg-caution-border'
    );
    // Color changes of the drawing, with the sky.
    $dusk = 'transition-colors duration-slow ease-move motion-reduce:transition-none ';
    ?>
    <form class="overview-visit grid gap-item sm:grid-cols-2 lg:grid-cols-4 js-overview-form" method="get" action="#overview">
      <div class="<?= e($tile_classes . 'overview-sky @container isolate flex flex-col overflow-hidden sm:col-span-2 lg:col-span-3 lg:min-h-136'); ?>">
        <?php foreach ($skies as $index => $sky_class): ?>
          <?php // The first sky stays under the others, so the change has no flash. ?>
          <div class="<?= e('overview-sky-color absolute inset-0 -z-20 ' . $sky_class . ' ' . ($index > 0 ? $fade . $shown[$index] : '')); ?>" aria-hidden="true"></div>
        <?php endforeach; ?>
        <div class="<?= e('overview-heading grid max-w-md gap-item p-container-lg text-strong group-has-[[data-choice=d]:checked]/overview:text-on-ink sm:p-container-xl ' . $dusk); ?>">
          <h2 class="<?= e($title_classes); ?>" id="overview-title"><?= e($header['title']); ?></h2>
          <p class="overview-text text-lg text-pretty"><?= e($header['text']); ?></p>
        </div>
        <div class="overview-sky-scene relative -z-10 h-60 lg:absolute lg:inset-x-0 lg:top-0 lg:bottom-22 lg:h-auto" aria-hidden="true">
          <span class="<?= e($sun_classes); ?>"></span>
          <svg class="overview-sky-hills absolute inset-x-0 bottom-0 h-20 w-full lg:h-28" viewBox="0 0 900 100" preserveAspectRatio="none">
            <path class="<?= e('fill-chart-4-soft group-has-[[data-choice=d]:checked]/overview:fill-ink ' . $dusk); ?>" d="M0 100V58C120 20 230 24 360 52s230 8 330-14 150-8 210 10v52z"/>
          </svg>
          <svg class="overview-workshop absolute right-0 bottom-0 w-88 max-w-full lg:w-144" viewBox="0 0 640 260">
            <g class="<?= e('overview-workshop-trees fill-chart-4 group-has-[[data-choice=d]:checked]/overview:fill-success-strong ' . $dusk); ?>">
              <path d="M146 190h8v70h-8zM92 214h6v46h-6z"/>
              <circle cx="150" cy="166" r="44"/><circle cx="95" cy="204" r="27"/>
            </g>
            <path class="overview-workshop-roof fill-inverse" d="M548 52h22v80h-22zM204 138V70l130 62V70l130 62V70l132 62v6z"/>
            <path class="<?= e('overview-workshop-wall fill-surface group-has-[[data-choice=d]:checked]/overview:fill-neutral ' . $dusk); ?>" d="M212 138h376v122H212z"/>
            <g class="<?= e('overview-workshop-windows fill-info-border stroke-inverse stroke-4 group-has-[[data-choice=d]:checked]/overview:fill-warning-border ' . $dusk); ?>">
              <path d="M234 160h100v66H234zM356 160h100v66H356z"/>
            </g>
            <?php // A lamp stands in each window. ?>
            <g class="overview-workshop-lamps fill-caution-bright">
              <path d="M262 200a22 22 0 0 1 44 0zM282 200h4v6h-4zM384 200a22 22 0 0 1 44 0zM404 200h4v6h-4z"/>
              <circle cx="284" cy="214" r="10"/><circle cx="406" cy="214" r="10"/>
            </g>
            <path class="overview-workshop-door fill-success-bright" d="M490 164h62v96h-62z"/>
            <path class="overview-workshop-door-line stroke-surface stroke-2" d="M521 164v96"/>
          </svg>
        </div>
        <fieldset class="overview-times relative mt-auto bg-ink p-related">
          <legend class="sr-only"><?= e('Time on ' . $visit['day']); ?></legend>
          <div class="overview-times-list grid grid-cols-4 gap-related">
            <?php foreach (array_keys($times) as $index => $time): ?>
              <label class="overview-time grid min-h-18 cursor-pointer content-center justify-items-center rounded-container text-on-ink-body outline-ink-accent transition-colors duration-fast hover:bg-surface/10 has-checked:bg-surface has-checked:text-body has-focus-visible:outline-2 has-focus-visible:-outline-offset-4 has-checked:has-focus-visible:outline-ring forced-colors:has-checked:outline-2">
                <input
                  class="overview-time-input peer sr-only"
                  type="radio"
                  name="overview_time"
                  value="<?= e($time); ?>"
                  data-choice="<?= e($choices[$index]); ?>"
                  data-status="<?= e($times[$time]['title'] . '. ' . $times[$time]['text']); ?>"
                  data-done="<?= e('Done. See you on ' . $visit['day'] . ' at ' . $time . '.'); ?>"
                  <?= attributes(['checked' => $index === 0]); ?>
                >
                <span class="overview-time-value text-section-title text-on-ink tabular-nums peer-checked:text-strong"><?= e($time); ?></span>
                <span class="overview-time-name text-hint"><?= e($times[$time]['name']); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>
      </div>

      <div class="<?= e($tile_classes . 'overview-moment grid bg-surface sm:col-span-2 lg:col-span-1'); ?>">
        <?php foreach (array_keys($times) as $index => $time): ?>
          <?php $moment = $times[$time]; ?>
          <div class="<?= e('overview-moment-time flex flex-col ' . $stacked . $shown[$index]); ?>">
            <div class="overview-moment-media relative min-h-56 grow p-related pb-0 sm:min-h-72">
              <img
                class="overview-moment-image absolute inset-x-related top-related h-[calc(100%-var(--spacing-related))] w-[calc(100%-2*var(--spacing-related))] rounded-container bg-media object-cover"
                src="<?= e(asset($moment['image'])); ?>"
                alt="<?= e($moment['alt']); ?>"
              >
            </div>
            <div class="overview-moment-text grid gap-tight p-container-lg">
              <p class="overview-moment-hour text-label text-primary tabular-nums"><?= e($time); ?></p>
              <h3 class="overview-moment-title text-content-title text-strong"><?= e($moment['title']); ?></h3>
              <p class="overview-moment-description leading-content text-pretty"><?= e($moment['text']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="<?= e($tile_classes . 'overview-booking flex flex-col justify-between gap-group bg-ink p-container-lg text-on-ink-body sm:p-container-xl lg:col-span-2 lg:col-start-3 lg:row-start-2'); ?>">
        <div class="overview-booking-text grid gap-item">
          <h3 class="overview-booking-title grid text-content-title text-on-ink">
            <?php foreach (array_keys($times) as $index => $time): ?>
              <span class="<?= e('overview-booking-time tabular-nums ' . $stacked . $shown[$index]); ?>"><?= e($visit['day'] . ', ' . $time); ?></span>
            <?php endforeach; ?>
          </h3>
          <p class="overview-booking-price flex flex-wrap items-baseline gap-x-related">
            <span class="overview-booking-amount text-5xl font-semibold tracking-tight text-on-ink"><?= e($visit['price']); ?></span>
            <?= e($visit['unit']); ?>
          </p>
          <p class="overview-booking-details max-w-narrow leading-content text-pretty"><?= e($visit['details']); ?></p>
        </div>
        <div class="overview-actions flex flex-wrap items-center gap-item">
          <?php component('button', [
            'label'   => $header['action'],
            'type'    => 'submit',
            'variant' => 'secondary',
            'size'    => 'lg',
            'class'   => 'overview-action outline-ink-accent',
          ]); ?>
          <?= $answer_html; ?>
        </div>
      </div>

      <div class="<?= e($tile_classes . 'overview-way grid overflow-hidden bg-surface lg:col-span-2 lg:col-start-1 lg:row-start-2 lg:grid-cols-2'); ?>">
        <div class="overview-way-text flex flex-col justify-between gap-group p-container-lg max-lg:order-last">
          <div class="overview-way-heading grid gap-tight">
            <h3 class="overview-way-title text-content-title text-balance text-strong"><?= e($way['title']); ?></h3>
            <p class="overview-way-description leading-content text-pretty"><?= e($way['text']); ?></p>
          </div>
          <ol class="overview-way-steps grid gap-inset" role="list">
            <?php foreach ($way['steps'] as $index => $step): ?>
              <li class="overview-way-step flex gap-related">
                <span class="overview-way-number grid size-5 shrink-0 place-items-center rounded-full bg-primary text-xs font-semibold text-on-primary" aria-hidden="true"><?= e($index + 1); ?></span>
                <?= e($step); ?>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
        <?php // Everything that matters is between 40 and 240, because a phone cuts off the top and bottom. ?>
        <svg class="overview-way-map h-52 w-full bg-muted fill-none lg:h-full" viewBox="0 0 300 280" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
          <path class="overview-way-park fill-success-soft" d="M124 134h44v92l-44 30zM210 176h110v130H190z"/>
          <path class="overview-way-canal stroke-info-border" stroke-width="24" d="M214-10c-30 70 10 150-24 300"/>
          <path class="overview-way-streets stroke-surface" stroke-width="16" d="M-10 200h130M100-10v300M100 110h220M262-10v160M262 110v180M-10 62h110"/>
          <path class="overview-way-bridge stroke-control stroke-2" d="M184 100h36M184 120h36"/>
          <path class="overview-way-route stroke-primary stroke-[5] [stroke-linecap:round] [stroke-linejoin:round]" d="M52 200h48v-90h162V78"/>
          <g class="overview-way-points fill-primary stroke-surface stroke-3">
            <circle cx="52" cy="200" r="13"/><circle cx="202" cy="110" r="13"/><circle cx="262" cy="72" r="13"/>
          </g>
          <g class="overview-way-labels fill-(--text-color-on-primary) text-sm font-semibold" text-anchor="middle">
            <text x="52" y="204">1</text><text x="202" y="114">2</text><text x="262" y="76">3</text>
          </g>
        </svg>
      </div>
    </form>

  <?php elseif ($view === 'process'): ?>
    <?php
    $total_days = array_sum(array_column($steps, 'days'));
    // A part shows from its own step on. Before that, only its outline does.
    $part_motion = 'opacity-0 -translate-y-6 transition-[opacity,translate] duration-slow ease-move motion-reduce:transition-none ';
    $part_shown  = [
      '',
      $part_motion . 'group-has-[:is([data-choice=b],[data-choice=c],[data-choice=d]):checked]/overview:opacity-100 group-has-[:is([data-choice=b],[data-choice=c],[data-choice=d]):checked]/overview:translate-y-0',
      $part_motion . 'group-has-[:is([data-choice=c],[data-choice=d]):checked]/overview:opacity-100 group-has-[:is([data-choice=c],[data-choice=d]):checked]/overview:translate-y-0',
    ];
    $part_paths  = [
      'base'  => 'M143 410a86 86 0 1 1 114 0z',
      'stem'  => 'M187 200h26v64h-26z',
      'shade' => 'M66 196a134 134 0 0 1 268 0c0 10-6 14-14 14H80c-8 0-14-4-14-14z',
    ];
    $segment_shown = [
      'group-has-[[data-choice=a]:checked]/overview:bg-primary',
      'group-has-[[data-choice=b]:checked]/overview:bg-primary',
      'group-has-[[data-choice=c]:checked]/overview:bg-primary',
      'group-has-[[data-choice=d]:checked]/overview:bg-primary',
    ];
    ?>
    <div class="overview-heading grid items-end gap-item text-strong lg:grid-cols-2">
      <h2 class="<?= e($title_classes); ?>" id="overview-title"><?= e($header['title']); ?></h2>
      <p class="overview-text max-w-narrow text-lg text-balance text-body"><?= e($header['text']); ?></p>
    </div>

    <div class="overview-process grid gap-item sm:grid-cols-2 lg:grid-cols-4">
      <div class="<?= e($tile_classes . 'overview-lamp isolate grid place-items-center overflow-hidden bg-surface p-container sm:col-span-2 sm:p-container-lg'); ?>" aria-hidden="true">
        <?php // The last step turns the room dark, and the lamp on. ?>
        <div class="<?= e('overview-lamp-night absolute inset-0 -z-10 bg-ink ' . $fade . $shown[3]); ?>"></div>
        <svg class="overview-lamp-drawing h-64 w-full overflow-visible sm:h-112" viewBox="0 0 400 450">
          <defs>
            <radialGradient id="overview-lamp-ball" cx="36%" cy="30%" r="80%">
              <stop offset="0" stop-color="#efc3a8"/><stop offset="0.45" stop-color="#d4987c"/><stop offset="1" stop-color="#94563b"/>
            </radialGradient>
            <radialGradient id="overview-lamp-dome" cx="34%" cy="34%" r="82%">
              <stop offset="0" stop-color="#f0c8ae"/><stop offset="0.5" stop-color="#d4987c"/><stop offset="1" stop-color="#9c5d41"/>
            </radialGradient>
            <linearGradient id="overview-lamp-tube">
              <stop offset="0" stop-color="#c4866a"/><stop offset="0.35" stop-color="#e3ae93"/><stop offset="1" stop-color="#8a4f36"/>
            </linearGradient>
            <radialGradient id="overview-lamp-glow">
              <stop offset="0" stop-color="#ffd9a0" stop-opacity="0.75"/><stop offset="0.4" stop-color="#ffb763" stop-opacity="0.28"/><stop offset="1" stop-color="#ffb763" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="overview-lamp-warm" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0" stop-color="#2a1712" stop-opacity="0.45"/><stop offset="0.6" stop-color="#ffb763" stop-opacity="0.1"/><stop offset="1" stop-color="#ffe2b0" stop-opacity="0.85"/>
            </linearGradient>
            <linearGradient id="overview-lamp-lit" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0" stop-color="#ffe2b0" stop-opacity="0.75"/><stop offset="0.5" stop-color="#ffb763" stop-opacity="0.1"/><stop offset="1" stop-color="#2a1712" stop-opacity="0.5"/>
            </linearGradient>
          </defs>
          <ellipse class="<?= e('overview-lamp-halo ' . $fade . $shown[3]); ?>" cx="200" cy="240" rx="330" ry="240" fill="url(#overview-lamp-glow)"/>
          <ellipse class="overview-lamp-shadow fill-inverse/15" cx="206" cy="421" rx="112" ry="11"/>
          <ellipse class="<?= e('overview-lamp-pool ' . $fade . $shown[3]); ?>" cx="200" cy="421" rx="210" ry="20" fill="url(#overview-lamp-glow)"/>
          <g class="overview-lamp-outlines fill-none stroke-control stroke-2 [stroke-dasharray:6_6]">
            <path class="group-has-[:is([data-choice=b],[data-choice=c],[data-choice=d]):checked]/overview:hidden" d="<?= e($part_paths['stem']); ?>"/>
            <path class="group-has-[:is([data-choice=c],[data-choice=d]):checked]/overview:hidden" d="<?= e($part_paths['shade']); ?>"/>
          </g>
          <?php // The stem goes into the base, and the shade sits on the stem. ?>
          <g class="<?= e('overview-lamp-stem ' . $part_shown[1]); ?>">
            <path class="overview-lamp-cable fill-none stroke-inverse stroke-4" d="M262 404c40 22 84 2 150 14"/>
            <path d="<?= e($part_paths['stem']); ?>" fill="url(#overview-lamp-tube)"/>
          </g>
          <g class="overview-lamp-base">
            <path d="M146 408h108v8a4 4 0 0 1-4 4H150a4 4 0 0 1-4-4z" fill="#a9825a"/>
            <path d="<?= e($part_paths['base']); ?>" fill="url(#overview-lamp-ball)"/>
          </g>
          <path class="<?= e('overview-lamp-base-lit ' . $fade . $shown[3]); ?>" d="<?= e($part_paths['base']); ?>" fill="url(#overview-lamp-lit)"/>
          <g class="<?= e('overview-lamp-shade ' . $part_shown[2]); ?>">
            <path d="<?= e($part_paths['shade']); ?>" fill="url(#overview-lamp-dome)"/>
          </g>
          <path class="<?= e('overview-lamp-shade-lit ' . $fade . $shown[3]); ?>" d="<?= e($part_paths['shade']); ?>" fill="url(#overview-lamp-warm)"/>
        </svg>
      </div>

      <fieldset class="<?= e($tile_classes . 'overview-steps bg-surface p-related sm:col-span-2'); ?>">
        <legend class="sr-only">Step</legend>
        <div class="overview-steps-list grid h-full gap-related sm:auto-rows-fr">
          <?php foreach (array_keys($steps) as $index => $key): ?>
            <?php $step = $steps[$key]; ?>
            <label class="overview-step group/step flex cursor-pointer gap-item rounded-container p-inset outline-ring transition-colors duration-fast hover:bg-hover has-checked:bg-selected has-focus-visible:outline-2 has-focus-visible:-outline-offset-2 sm:items-center sm:p-container forced-colors:has-checked:outline-2">
              <input
                class="overview-step-input sr-only"
                type="radio"
                name="overview_step"
                value="<?= e($key); ?>"
                data-choice="<?= e($choices[$index]); ?>"
                aria-labelledby="<?= e('overview-step-' . $key . '-title'); ?>"
                aria-describedby="<?= e('overview-step-' . $key . '-text'); ?>"
                <?= attributes(['checked' => $index === 0]); ?>
              >
              <span class="overview-step-number grid size-control-compact shrink-0 place-items-center rounded-full border border-field text-label text-strong transition-colors duration-fast group-has-checked/step:border-inverse group-has-checked/step:bg-inverse group-has-checked/step:text-on-inverse" aria-hidden="true"><?= e($index + 1); ?></span>
              <span class="overview-step-text grid grow gap-tight max-sm:self-center">
                <span class="overview-step-heading flex flex-wrap items-baseline justify-between gap-x-item">
                  <span class="overview-step-title text-content-title text-strong" id="<?= e('overview-step-' . $key . '-title'); ?>"><?= e($step['title']); ?></span>
                  <span class="overview-step-days"><?= e($step['days'] . ($step['days'] === 1 ? ' day' : ' days')); ?></span>
                </span>
                <?php // On a phone only the chosen step is open, so the lamp and the steps fit one screen. ?>
                <span class="overview-step-description max-w-narrow leading-content text-pretty max-sm:hidden max-sm:group-has-checked/step:block" id="<?= e('overview-step-' . $key . '-text'); ?>"><?= e($step['text']); ?></span>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <div class="<?= e($tile_classes . 'overview-days flex flex-col justify-between gap-group bg-surface p-container-lg'); ?>">
        <p class="overview-days-total grid gap-tight">
          <?php // Larger than the type scale, because the number is the picture of this tile. ?>
          <span class="overview-days-number text-[4rem] leading-none font-semibold tracking-tighter text-strong"><?= e($total_days); ?></span>
          <span class="overview-days-label text-lg text-pretty">days for one lamp, from start to finish</span>
        </p>
        <div class="overview-days-plan grid gap-related">
          <div class="overview-days-bar flex gap-0.5" aria-hidden="true">
            <?php foreach (array_values($steps) as $index => $step): ?>
              <span
                class="<?= e('overview-days-part h-3 rounded-item bg-track transition-colors duration-slow motion-reduce:transition-none ' . $segment_shown[$index]); ?>"
                style="<?= e('flex: ' . $step['days'] . ' 1 0'); ?>"
              ></span>
            <?php endforeach; ?>
          </div>
          <div class="overview-days-texts grid">
            <?php $day = 1; ?>
            <?php foreach (array_values($steps) as $index => $step): ?>
              <?php $last_day = $day + $step['days'] - 1; ?>
              <p class="<?= e('overview-days-text ' . $stacked . $shown[$index]); ?>"><?= e($day === $last_day ? 'Day ' . $day : 'Days ' . $day . ' to ' . $last_day); ?></p>
              <?php $day = $last_day + 1; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <figure class="<?= e($tile_classes . 'overview-maker grid bg-surface sm:col-span-2 sm:grid-cols-5 max-lg:sm:order-last'); ?>">
        <div class="overview-maker-media relative min-h-56 p-related max-sm:pb-0 sm:col-span-2 sm:pr-0">
          <img
            class="overview-maker-image size-full rounded-container bg-media object-cover max-sm:h-72"
            src="<?= e(asset($maker['image'])); ?>"
            alt="<?= e($maker['alt']); ?>"
          >
        </div>
        <div class="overview-maker-text flex flex-col justify-between gap-group p-container-lg sm:col-span-3">
          <blockquote class="overview-maker-quote text-xl font-medium text-pretty text-strong"><?= e('“' . $maker['quote'] . '”'); ?></blockquote>
          <figcaption class="overview-maker-person grid">
            <span class="overview-maker-name text-label text-strong"><?= e(sample_person($maker['person'])['name']); ?></span>
            <span class="overview-maker-role"><?= e($maker['role']); ?></span>
          </figcaption>
        </div>
      </figure>

      <div class="<?= e($tile_classes . 'overview-offer flex flex-col items-start justify-between gap-group bg-ink p-container-lg text-on-ink-body'); ?>">
        <div class="overview-offer-text grid gap-related">
          <h3 class="overview-offer-title text-page-title text-balance text-on-ink"><?= e($offer['title']); ?></h3>
          <p class="overview-offer-description text-lg text-pretty"><?= e($offer['text']); ?></p>
        </div>
        <?php component('button', [
          'label'   => $header['action'],
          'variant' => 'secondary',
          'size'    => 'lg',
          'href'    => '#overview',
          'class'   => 'overview-action outline-ink-accent',
        ]); ?>
      </div>
    </div>
  <?php endif; ?>
</section>
