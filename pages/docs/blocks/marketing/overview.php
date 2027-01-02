<?php
/**
 * Block:     overview
 * Purpose:   Tells one story about one place, service, product or company in tiles to read or try, with one main action.
 * Structure: place:   Form > title and action, a floor plan to choose a room on, its picture, its sun and the hours.
 *            visit:   Form > a sky with the workshop and four times to choose, what happens then, the price with the
 *                     action, and the way from the station. From lg, the way comes before the price.
 *            process: Section > title, then a drawn lamp beside the four steps that build it, the days, the maker and
 *                     the action. On a phone, only the chosen step shows its text.
 *            story:   Section > title, then a tall video beside three moments in it, a number, a quote and a person to
 *                     ask, who is the main action.
 *            launch:  Form > title, lamp and brightness slider, then what that light is good for, how long it lasts and
 *                     how far it reaches, the name with its date, and the price with the action.
 * Data:      $view and $headers, one title and text per view. The data of each view is under a comment with its name.
 *            Place, visit and process have four choices, in the order of $choices. To add a fifth, add it to each list
 *            of classes too. person is a key of the sample people: replace sample_person() with your own name and
 *            picture. Delete what you do not use.
 * Drawings:  The plan, sky, way, lamp and reach are SVG, hidden from screen readers. Everything they say is also in the
 *            text.
 * Behavior:  In place, visit and process the choices are native radios, and :has() shows what belongs to them, so they
 *            work without JavaScript. Story and launch need overview.js. Without it, the video keeps its own controls
 *            and the moments are text, and launch lists three levels in the place of the slider.
 *            overview.js, beside this file, also tells screen readers what changed and answers the forms. Load it in
 *            scripts/app.js. Nothing is sent: give the form an action of your own.
 */

// place, visit, process, story or launch.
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
  'story'   => [
    'title'  => 'From box to light in eight seconds',
    'text'   => 'Watch it from the start, or choose the moment you want to see.',
    'action' => 'Ask Irfan',
  ],
  'launch'  => [
    'title'  => 'How much light do you need?',
    'text'   => 'Move the slider to see what the lamp is good for, and how long it lasts.',
    'action' => 'Reserve Yours',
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

// Story view. start is the second in the video where a moment begins. It lasts until the next one. caption is what people
// see there, for screen readers. image is a picture from the video.
$clip    = [
  'src'    => 'samples/homeware/lamp-unboxing-portrait.mp4',
  'poster' => 'samples/homeware/lamp-unboxing-portrait-poster.webp',
  'track'  => 'samples/homeware/lamp-unboxing-portrait.vtt',
  'label'  => 'Unboxing a table lamp',
];
$moments = [
  [
    'start'   => 0,
    'title'   => 'Paper box',
    'text'    => 'The box is paper, and so is the filling. The lamp inside is clay, with a ring of cork under the base.',
    'caption' => 'Two hands lift the lamp out of its box.',
    'image'   => 'samples/homeware/lamp-unboxing-box.webp',
  ],
  [
    'start'   => 3,
    'title'   => 'No tools',
    'text'    => 'It comes in one piece. Put it down, and you are done.',
    'caption' => 'One hand slides the box away.',
    'image'   => 'samples/homeware/lamp-unboxing-table.webp',
  ],
  [
    'start'   => 5,
    'title'   => 'Touch to light',
    'text'    => 'There is no switch to look for. Touch the base for light, and hold it to dim.',
    'caption' => 'A finger touches the base, and the lamp turns on.',
    'image'   => 'samples/homeware/lamp-unboxing-light.webp',
  ],
];
$review  = [
  'person' => 'rania',
  'role'   => 'Bought one for the hall, then two more',
  'quote'  => 'I was still looking for the instructions when my daughter switched it on.',
];
$repairs = [
  'value' => '1,148',
  'label' => 'lamps repaired last year, not thrown away',
  'color' => '#edcfbf',
];
$contact = [
  'person' => 'irfan',
  'title'  => 'Not sure it fits?',
  'text'   => 'Send Irfan a photo of your table. You get an answer within an hour.',
];

// Launch view. hours and reach are at full brightness. Half the light lasts twice as long, and reaches about 70% as far.
// from is the brightness where a use starts, in percent, and distance is how far away an object is, in meters.
$lamp     = [
  'image' => 'samples/homeware/dome-table-lamp-clay.webp',
  'alt'   => 'Clay table lamp with a dome shade and a round base',
  'level' => 60,
  'min'   => 10,
  'step'  => 5,
  'hours' => 9,
  'reach' => 3.2,
];
$uses     = [
  ['from' => 10, 'title' => 'Finding your slippers', 'text' => 'Enough to cross the room, and nobody else wakes up.'],
  ['from' => 25, 'title' => 'A long dinner', 'text' => 'You see the food and the faces, and not the dishes in the sink.'],
  ['from' => 50, 'title' => 'Reading in bed', 'text' => 'Clear on the page, and soft enough for the person beside you.'],
  ['from' => 85, 'title' => 'Threading a needle', 'text' => 'For small work and tired eyes. Turn it down when you are done.'],
];
$objects  = [
  ['distance' => 0, 'text' => 'Just the table it stands on.'],
  ['distance' => 1.2, 'text' => 'As far as the armchair.'],
  ['distance' => 2.2, 'text' => 'Past the armchair, to the plant.'],
  ['distance' => 3, 'text' => 'All the way to the door.'],
];
$evenings = ['hours' => 3, 'text' => 'evenings of three hours'];
$launch   = [
  'name'     => 'Dome Cordless',
  'text'     => 'The table lamp you know, without the cable. Charge it on the desk and carry it to the garden.',
  'date'     => 'March 4',
  'datetime' => '2027-03-04',
  'price'    => '$149',
  'unit'     => 'with the charger',
  'details'  => 'You pay when it ships. Cancel any time before that.',
  'done'     => 'Done. We keep one for you until March 4.',
];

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

  <?php elseif ($view === 'story'): ?>
    <?php
    // From lg the wide and narrow tiles change sides in each row.
    $moment_places = [
      'lg:col-span-5',
      'lg:col-span-3 lg:col-start-5 lg:row-start-2',
      'lg:col-span-5 lg:col-start-8 lg:row-start-2',
    ];
    $media_sizes   = ['lg:w-44', 'lg:w-24 lg:max-xl:hidden', 'lg:w-44'];
    $media_crops   = ['', 'object-[30%_50%]', 'object-[38%_50%]'];
    ?>
    <div class="overview-heading grid items-end gap-item text-strong lg:grid-cols-2">
      <h2 class="<?= e($title_classes); ?>" id="overview-title"><?= e($header['title']); ?></h2>
      <p class="overview-text max-w-narrow text-lg text-balance text-body"><?= e($header['text']); ?></p>
    </div>

    <div class="overview-story grid gap-item sm:grid-cols-2 lg:grid-cols-12 js-overview-story">
      <?php // A portrait video is taller than a phone, so its height has a limit there and the top and bottom are cut off. ?>
      <div class="<?= e($tile_classes . 'overview-video h-[clamp(18rem,56svh,28rem)] scroll-mt-gutter overflow-hidden bg-media sm:row-span-3 sm:h-auto sm:min-h-136 lg:col-span-4'); ?>">
        <?php component('video', [
          'src'     => url($clip['src']),
          'label'   => $clip['label'],
          'poster'  => asset($clip['poster']),
          'tracks'  => [['src' => url($clip['track']), 'srclang' => 'en', 'label' => 'English']],
          'ratio'   => 'portrait',
          'fit'     => 'cover',
          'variant' => 'flush',
          'class'   => 'overview-video-file absolute inset-0 h-full grid-rows-1 [&_.video-media]:h-full [&_.video-media]:rounded-container-lg [&_.video-media]:bg-media [&_.video-media]:object-[50%_30%] [&_.video-media]:focus-visible:-outline-offset-2',
        ]); ?>
      </div>

      <?php foreach ($moments as $index => $moment): ?>
        <?php $time = sprintf('%d:%02d', intdiv($moment['start'], 60), $moment['start'] % 60); ?>
        <div
          class="<?= e($tile_classes . 'overview-chapter group/chapter flex overflow-hidden bg-surface transition-colors duration-fast data-current:bg-checked ' . $moment_places[$index] . ' js-overview-chapter'); ?>"
          data-start="<?= e($moment['start']); ?>"
          data-status="<?= e('Playing from ' . $time . '. ' . $moment['caption']); ?>"
        >
          <div class="overview-chapter-text flex min-w-0 grow flex-col justify-between gap-item p-container sm:p-container-lg">
            <div class="overview-chapter-heading grid gap-tight">
              <p class="overview-chapter-time text-label text-primary tabular-nums"><?= e($time); ?></p>
              <h3 class="overview-chapter-title text-content-title text-strong"><?= e($moment['title']); ?></h3>
              <p class="overview-chapter-description leading-content text-pretty"><?= e($moment['text']); ?></p>
            </div>
            <?php // Hidden without JavaScript, because it could not move the video. The button covers the whole tile. ?>
            <div class="overview-chapter-control grid gap-related js-overview-chapter-control" hidden>
              <button
                class="overview-chapter-play flex cursor-pointer items-center gap-related text-left text-label text-strong outline-none after:absolute after:inset-0 after:rounded-container-lg after:outline-ring focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 js-overview-chapter-play"
                type="button"
              >
                <?php component('icon', ['name' => 'play', 'size' => 'sm', 'class' => 'overview-chapter-icon fill-current text-primary']); ?>
                <span class="overview-chapter-label js-overview-chapter-label">Play</span>
                <span class="sr-only"><?= e('from ' . $time . ': ' . $moment['title']); ?></span>
              </button>
              <span class="overview-chapter-track h-1 overflow-hidden rounded-full bg-track" aria-hidden="true">
                <span class="overview-chapter-bar block h-full origin-left scale-x-(--overview-progress) rounded-full bg-primary [--overview-progress:0] js-overview-chapter-bar"></span>
              </span>
            </div>
          </div>
          <div class="<?= e('overview-chapter-media relative w-28 shrink-0 overflow-hidden bg-media ' . $media_sizes[$index]); ?>">
            <img
              class="<?= e('overview-chapter-image absolute inset-0 size-full object-cover transition-transform duration-slow ease-move group-hover/chapter:scale-105 motion-reduce:transition-none ' . $media_crops[$index]); ?>"
              src="<?= e(asset($moment['image'])); ?>"
              alt=""
              width="720"
              height="920"
            >
          </div>
        </div>
      <?php endforeach; ?>

      <figure class="<?= e($tile_classes . 'overview-review flex flex-col justify-between gap-group bg-surface p-container-lg sm:col-span-2 lg:col-span-5 lg:col-start-5 lg:row-start-3'); ?>">
        <?php $reviewer = sample_person($review['person']); ?>
        <blockquote class="overview-review-quote text-3xl font-medium tracking-tight text-pretty text-strong"><?= e('“' . $review['quote'] . '”'); ?></blockquote>
        <figcaption class="overview-review-person flex items-center gap-inset">
          <?php component('avatar', $reviewer + ['size' => 'lg', 'decorative' => true]); ?>
          <span class="overview-review-text grid">
            <span class="overview-review-name text-label text-strong"><?= e($reviewer['name']); ?></span>
            <span class="overview-review-role"><?= e($review['role']); ?></span>
          </span>
        </figcaption>
      </figure>

      <p
        class="<?= e($tile_classes . 'overview-repairs flex flex-col justify-between gap-group p-container-lg text-strong lg:col-span-3 lg:col-start-10 lg:row-start-1'); ?>"
        style="<?= e('background-color: ' . $repairs['color']); ?>"
      >
        <?php // Larger than the type scale, because the number is the picture of this tile. ?>
        <span class="overview-repairs-number text-[4rem] leading-none font-semibold tracking-tighter tabular-nums"><?= e($repairs['value']); ?></span>
        <span class="overview-repairs-label text-lg text-pretty"><?= e($repairs['label']); ?></span>
      </p>

      <div class="<?= e($tile_classes . 'overview-contact flex flex-col items-start justify-between gap-group bg-ink p-container-lg text-on-ink-body lg:col-span-3 lg:col-start-10 lg:row-start-3'); ?>">
        <?php component('avatar', sample_person($contact['person']) + ['size' => 'lg', 'decorative' => true]); ?>
        <div class="overview-contact-text grid gap-related">
          <h3 class="overview-contact-title text-page-title text-balance text-on-ink"><?= e($contact['title']); ?></h3>
          <p class="overview-contact-description leading-content text-pretty"><?= e($contact['text']); ?></p>
        </div>
        <?php component('button', [
          'label'   => $header['action'],
          'variant' => 'secondary',
          'size'    => 'lg',
          'href'    => '#overview',
          'class'   => 'overview-action outline-ink-accent',
        ]); ?>
      </div>
      <p class="overview-status sr-only js-overview-status" role="status"></p>
    </div>

  <?php elseif ($view === 'launch'): ?>
    <?php
    // Every position of the slider, worked out here, so overview.js only shows them: brightness => what it means.
    $last_from = fn (array $items, string $key, float $value): int => count(
      array_filter($items, fn ($item) => $item[$key] <= $value)
    ) - 1;
    $levels    = [];
    foreach (range($lamp['min'], 100, $lamp['step']) as $level) {
      $hours          = (int) floor($lamp['hours'] * 100 / $level);
      $reach          = round($lamp['reach'] * sqrt($level / 100), 1);
      $use            = $last_from($uses, 'from', $level);
      $object         = $last_from($objects, 'distance', $reach);
      $reach_text     = number_format($reach, 1);
      $levels[$level] = [
        'hours'    => $hours,
        'evenings' => intdiv($hours, $evenings['hours']),
        'reach'    => $reach_text,
        'use'      => $use,
        'object'   => $object,
        'status'   => $level . '%. Good for: ' . $uses[$use]['title'] . '. ' . $hours . ' hours on one charge. Reaches '
          . $reach_text . ' meters. ' . $objects[$object]['text'],
      ];
    }
    $now          = $levels[$lamp['level']];
    $level_names  = ['Low' => $lamp['min'], 'Medium' => 50, 'Full' => 100];
    $answer_shown = 'col-start-1 row-start-1 invisible opacity-0 transition-[opacity,visibility] duration-fast motion-reduce:transition-none data-current:visible data-current:opacity-100 ';
    // The drawing: 150 units are one meter, from the lamp at 60. An object lights up when the light gets to it.
    $meter        = 150;
    $lamp_left    = 60;
    $lit          = fn (int $index): string => 'opacity: clamp(0.3, calc((var(--overview-reach) - '
      . ($objects[$index]['distance'] - 0.1) . ') * 10), 1)';
    ?>
    <?php // --overview-light is the brightness from 0 to 1, and --overview-reach is in meters. overview.js sets both. ?>
    <form
      class="overview-launch grid gap-item text-on-ink-body [--overview-warm:#f6cf86] sm:grid-cols-2 lg:grid-cols-4 js-overview-form js-overview-launch"
      method="get"
      action="#overview"
      style="<?= e('--overview-light: ' . $lamp['level'] / 100 . '; --overview-reach: ' . $now['reach']); ?>"
      data-levels="<?= e(json_encode($levels)); ?>"
    >
      <div class="<?= e($tile_classes . 'overview-dimmer isolate flex flex-col justify-between overflow-hidden bg-ink p-container-lg sm:col-span-2 sm:p-container-xl lg:row-span-2'); ?>">
        <div class="overview-heading relative z-10 grid gap-item lg:max-w-sm">
          <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="overview-title"><?= e($header['title']); ?></h2>
          <p class="overview-text max-w-narrow text-lg text-pretty"><?= e($header['text']); ?></p>
        </div>
        <?php // The picture is small on purpose: the answers beside it are the story. ?>
        <div class="overview-dimmer-lamp relative -z-10 mx-auto -my-related size-56 lg:mr-0 lg:size-64">
          <span class="overview-dimmer-glow absolute top-[46%] left-1/2 size-[230%] -translate-1/2 rounded-full bg-[radial-gradient(closest-side,rgb(255_190_110/0.55),rgb(255_170_90/0.16)_45%,transparent)] opacity-(--overview-light)" aria-hidden="true"></span>
          <img
            class="overview-dimmer-image relative size-full object-contain brightness-[calc(0.5+0.6*var(--overview-light))]"
            src="<?= e(asset($lamp['image'])); ?>"
            alt="<?= e($lamp['alt']); ?>"
          >
          <span class="overview-dimmer-light absolute top-[46%] left-1/2 h-[16%] w-[46%] -translate-x-1/2 bg-[radial-gradient(50%_100%_at_50%_0,rgb(255_238_200/0.95),rgb(255_205_130/0.5)_45%,transparent)] opacity-(--overview-light)" aria-hidden="true"></span>
        </div>
        <div
          class="overview-dimmer-control [--color-primary:var(--overview-warm)] [--color-ring:var(--text-color-on-ink)] [--text-color-strong:var(--text-color-on-ink)] js-overview-dimmer"
          hidden
        >
          <?php component('slider', [
            'label'      => 'Brightness',
            'name'       => 'overview_brightness',
            'value'      => $lamp['level'],
            'min'        => $lamp['min'],
            'step'       => $lamp['step'],
            'unit'       => '%',
            'class'      => 'overview-dimmer-slider',
            'attributes' => ['data-done' => $launch['done']],
          ]); ?>
        </div>
        <?php // Without JavaScript, three levels answer the same questions. ?>
        <div class="overview-levels grid gap-related js-overview-levels">
          <dl class="overview-levels-list grid divide-y divide-surface/20">
            <?php foreach ($level_names as $name => $level): ?>
              <div class="overview-levels-row grid grid-cols-4 gap-related py-row-y-sm">
                <dt class="overview-levels-name font-medium text-on-ink"><?= e($name); ?></dt>
                <dd class="overview-levels-answer col-span-3"><?= e($uses[$levels[$level]['use']]['title'] . ', ' . $levels[$level]['hours'] . ' hours, ' . $levels[$level]['reach'] . ' m'); ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
          <p class="overview-levels-note text-hint text-on-ink-muted"><?= e('The other tiles show ' . $lamp['level'] . '% brightness.'); ?></p>
        </div>
      </div>

      <div class="<?= e($tile_classes . 'overview-use flex flex-col gap-item bg-ink p-container-lg'); ?>">
        <h3 class="overview-use-label text-group-title text-on-ink">Good for</h3>
        <div class="overview-use-answers grid grow">
          <?php foreach ($uses as $index => $use): ?>
            <div
              class="<?= e('overview-use-answer flex flex-col justify-between gap-item ' . $answer_shown . 'js-overview-use'); ?>"
              <?= attributes(['data-current' => $index === $now['use']]); ?>
            >
              <p class="overview-use-title text-public-title text-balance text-(--overview-warm)"><?= e($use['title']); ?></p>
              <p class="overview-use-text leading-content text-pretty"><?= e($use['text']); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="<?= e($tile_classes . 'overview-charge flex flex-col justify-between gap-item bg-ink p-container-lg'); ?>">
        <h3 class="overview-charge-label text-group-title text-on-ink">On one charge</h3>
        <p class="overview-charge-hours flex items-baseline gap-related text-lg">
          <?php // Larger than the type scale, because the number is the picture of this tile. ?>
          <span class="overview-charge-number text-[4rem] leading-none font-semibold tracking-tighter text-(--overview-warm) tabular-nums js-overview-hours"><?= e($now['hours']); ?></span>
          hours
        </p>
        <div class="overview-charge-evenings grid gap-inset">
          <div class="overview-charge-dots grid grid-cols-10 gap-1.5" aria-hidden="true">
            <?php for ($evening = 1; $evening <= $levels[$lamp['min']]['evenings']; $evening++): ?>
              <span
                class="overview-charge-dot aspect-square rounded-full bg-surface/20 transition-colors duration-fast data-current:bg-(--overview-warm) motion-reduce:transition-none js-overview-evening"
                <?= attributes(['data-current' => $evening <= $now['evenings']]); ?>
              ></span>
            <?php endfor; ?>
          </div>
          <p class="overview-charge-text"><span class="tabular-nums js-overview-evenings"><?= e($now['evenings']); ?></span> <?= e($evenings['text']); ?></p>
        </div>
      </div>

      <div class="<?= e($tile_classes . 'overview-reach flex flex-col justify-between overflow-hidden bg-ink sm:col-span-2'); ?>">
        <div class="overview-reach-text relative flex flex-wrap items-baseline justify-between gap-x-group gap-y-tight p-container-lg pb-0">
          <h3 class="overview-reach-title text-group-title text-on-ink">
            Lights up
            <span class="overview-reach-distance text-page-title text-(--overview-warm) tabular-nums"><span class="js-overview-reach"><?= e($now['reach']); ?></span> m</span>
          </h3>
          <div class="overview-reach-objects grid sm:text-right">
            <?php foreach ($objects as $index => $object): ?>
              <p
                class="<?= e('overview-reach-object ' . $answer_shown . 'js-overview-object'); ?>"
                <?= attributes(['data-current' => $index === $now['object']]); ?>
              ><?= e($object['text']); ?></p>
            <?php endforeach; ?>
          </div>
        </div>
        <svg class="overview-reach-drawing w-full overflow-visible fill-none text-on-ink-body" viewBox="0 0 600 200" aria-hidden="true">
          <defs>
            <radialGradient id="overview-reach-light">
              <stop offset="0" stop-color="#ffd9a0" stop-opacity="0.45"/><stop offset="0.5" stop-color="#ffb763" stop-opacity="0.2"/><stop offset="1" stop-color="#ffb763" stop-opacity="0.05"/>
            </radialGradient>
            <clipPath id="overview-reach-room"><path d="M0-200h600v370H0z"/></clipPath>
          </defs>
          <g clip-path="url(#overview-reach-room)">
            <?php // One meter wide, and scaled to the reach. ?>
            <circle
              class="overview-reach-circle"
              cx="0"
              cy="0"
              r="<?= e($meter); ?>"
              fill="url(#overview-reach-light)"
              style="<?= e('transform: translate(' . $lamp_left . 'px, 92px) scale(var(--overview-reach))'); ?>"
            />
          </g>
          <g class="overview-reach-furniture fill-ink stroke-current stroke-2 [stroke-linejoin:round]">
            <g class="overview-reach-lamp">
              <path d="M30 124h60v6H30zM38 130v40M82 130v40"/>
              <path class="fill-(--overview-warm) stroke-(--overview-warm)" d="M40 92a20 20 0 0 1 40 0zM58 92h4v10h-4z"/>
              <circle class="fill-(--overview-warm) stroke-(--overview-warm)" cx="60" cy="112" r="11"/>
            </g>
            <g class="overview-reach-chair" style="<?= e($lit(1)); ?>">
              <path d="M252 158v12M318 158v12M244 124a9 9 0 0 1 18 0v14h46v-46a12 12 0 0 1 24 0v58a8 8 0 0 1-8 8h-72a8 8 0 0 1-8-8z"/>
            </g>
            <g class="overview-reach-plant" style="<?= e($lit(2)); ?>">
              <path d="M412 132c-26-6-32-28-28-46 20 4 30 22 28 46zM412 132c-6-28 0-48 12-62 14 18 10 42-12 62zM412 132c4-22 18-34 38-34 0 20-14 34-38 34zM392 132h40l-6 38h-28z"/>
            </g>
            <g class="overview-reach-door" style="<?= e($lit(3)); ?>">
              <path d="M510 24h68v146h-68z"/><path d="M518 32h52v138h-52z"/><path d="M526 102v10"/>
            </g>
          </g>
          <path class="overview-reach-floor stroke-current stroke-2 opacity-40" d="M0 171h600"/>
          <path
            class="overview-reach-line stroke-(--overview-warm) stroke-4"
            d="<?= e('M0 0h' . $meter); ?>"
            style="<?= e('transform: translate(' . $lamp_left . 'px, 171px) scaleX(var(--overview-reach))'); ?>"
          />
          <?php // The drawing shrinks on a phone, so its text starts larger there and ends up at about 12px. ?>
          <g class="overview-reach-scale fill-current stroke-none text-sm max-sm:text-[1.3125rem]" text-anchor="middle">
            <?php foreach ([1, 2, 3] as $distance): ?>
              <text x="<?= e($lamp_left + $distance * $meter); ?>" y="191"><?= e($distance); ?> m</text>
            <?php endforeach; ?>
          </g>
        </svg>
      </div>

      <div class="<?= e($tile_classes . 'overview-product flex flex-col justify-between gap-group bg-ink p-container-lg sm:p-container-xl lg:col-span-2'); ?>">
        <div class="overview-product-text grid gap-related">
          <h3 class="overview-product-name text-page-title text-on-ink"><?= e($launch['name']); ?></h3>
          <p class="overview-product-description max-w-narrow leading-content text-pretty"><?= e($launch['text']); ?></p>
        </div>
        <p class="overview-product-date grid">
          On sale
          <time class="text-5xl font-semibold tracking-tight text-on-ink" datetime="<?= e($launch['datetime']); ?>"><?= e($launch['date']); ?></time>
        </p>
      </div>

      <div class="<?= e($tile_classes . 'overview-order flex flex-col justify-between gap-group bg-ink p-container-lg sm:p-container-xl lg:col-span-2'); ?>">
        <div class="overview-order-text grid gap-item">
          <p class="overview-order-price flex flex-wrap items-baseline gap-x-related">
            <span class="overview-order-amount text-5xl font-semibold tracking-tight text-on-ink"><?= e($launch['price']); ?></span>
            <?= e($launch['unit']); ?>
          </p>
          <p class="overview-order-details max-w-narrow leading-content text-pretty"><?= e($launch['details']); ?></p>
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
    </form>
  <?php endif; ?>
</section>
