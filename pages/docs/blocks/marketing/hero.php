<?php
/**
 * Block:     hero
 * Purpose:   Opens a home or campaign page with one idea and one main action. Other pages start with a shorter header.
 * Structure: split:     Section > title, offer and customers, beside a picture that reaches the edge of the screen. Below
 *                       them are the services to choose from. The picture, price and action follow the choice.
 *            cover:     Section > dark room with the title in its empty half, and a slider that dims the lamp. On a phone
 *                       the lamp and the slider are below the text.
 *            product:   Section > name in very large letters, the product in front of it, then a bar with its text, the
 *                       products to choose from and the action. The product stands on the bar. Color, name, facts
 *                       and action all follow the choice.
 *            before-after: Section > one room before and after the work, with a divider to drag (comparison component), the
 *                       title over its calm half, and a card with the time and price. On a phone the room is below the text.
 *            shop-room: Section > furnished room with a button on each product, which opens its price (popover component),
 *                       then a bar to choose products and add them. On a phone the bar is a list below the room.
 *            interface: Section > title beside the offer, then a part of the product that works: the orders of today, a box
 *                       to pack, and the stock. It stands on the lower edge. On a phone the box comes first.
 *            booking:   Section > showroom with the title in its empty half, then a bar with seven days, the times of the
 *                       chosen day, and the action. The bar stands on the floor of the picture.
 *            stages:    Section > one room in four stages of the work, with the title on its empty wall, then a strip with
 *                       the days to choose from and what happens on that day. The strip never covers the room.
 *            lead-form: Section > title on the wall of a workshop, beside a price that follows the answers of a short form
 *                       (stepper component). A tape measure shows the width. The answer takes the place of the form.
 *            finder:    Section > title as a question, a large search field with suggestions, then a shelf with the three
 *                       best matches. The wall takes the color of the first one. The shelf is never empty.
 * Data:      $view and $heroes, one title, text and action per view. The data of a single view is under a comment with its
 *            name. person is a key of the sample people: replace sample_person() with your own name and picture. Delete
 *            what you do not use.
 * Layout:    The title is an h2, because the library adds its own h1. Make it the h1 on a real page.
 * Behavior:  hero.js, beside this file, moves the products, dims the lamp, shows that the divider moves,
 *            adds up the chosen products, works out the price, answers the two forms, searches
 *            the shelf and packs the orders. Load it in
 *            scripts/app.js. Nothing is sent: give each form an action of your own. The products are native inputs, so choosing one works without it.
 */

// split, cover, product, before-after, shop-room, interface, booking, stages, lead-form or finder.
$view = $view ?? 'split';

// Sample content. Replace it with your own, and use only numbers that are true.
$heroes = [
  'split'     => [
    // The middle part has the accent color.
    'title' => ['Furniture that comes ', 'with people', ''],
    'text'  => 'Our own team brings it in, puts it up and repairs it.',
  ],
  'cover'     => [
    // The middle part has the color of the lamp.
    'title'  => ['One touch, and the ', 'evening', ' starts'],
    'text'   => 'The Dome lamp goes from reading light to candlelight, and stays cool enough to move.',
    'action' => ['label' => 'Shop the Dome, $84', 'href' => '#hero'],
    'proof'  => '4.8 from 1,284 reviews',
    'note'   => 'Free returns for 30 days',
  ],
  'product'   => ['proof' => '4.8 from 1,284 reviews'],
  'before-after' => [
    // The middle part is marked.
    'title'  => ['Your living room, finished in ', '9 days', ''],
    'text'   => 'One team paints, lays the floor and brings the furniture. You keep the key, and get the room back.',
    'action' => ['label' => 'Get a Fixed Price', 'href' => '#hero'],
    'proof'  => '4.9 from 312 finished rooms',
    'note'   => 'You pay when it is done',
  ],
  'shop-room'    => [
    // The middle part is underlined.
    'title' => ['Everything in this room is ', 'for sale', ''],
    'text'  => 'Take the whole room, or only the lamp.',
    'note'  => 'Free delivery. Free returns for 30 days.',
  ],
  'interface' => [
    // The middle part is marked.
    'title'  => ['Every order packed ', 'before lunch', ''],
    'text'   => 'See what to pack next, and never sell what you do not have. Try it: the box below is real.',
    'action' => ['label' => 'Start Free Trial', 'href' => '#hero'],
    'note'   => 'Free for 30 days. No card needed.',
  ],
  'booking'   => [
    // The middle part has a color from the picture.
    'title' => ['Try the sofa ', 'before', ' you buy it'],
    'text'  => 'Sit as long as you like, with someone who knows every piece in the room.',
    'proof' => '4.9 from 640 visits',
    'note'  => '45 minutes, free',
  ],
  'stages'    => [
    // The middle part has the accent color.
    'title'  => ['Watch your room ', 'come together', ''],
    'text'   => 'Our team sends a photo every evening, so you always know what was done and what comes next.',
    'action' => ['label' => 'Plan My Room', 'href' => '#hero'],
    'proof'  => '4.9 from 312 finished rooms',
  ],
  'lead-form' => [
    // The middle part lies on a tape measure.
    'title' => ['Know ', 'the price', ' before we visit'],
    'text'  => 'Three short steps. We come to measure only when you like the number.',
    'proof' => '4.9 from 312 finished homes',
  ],
  'finder'    => [
    // The middle part has a lighter color.
    'title' => ['What does ', 'the room', ' need?'],
    'text'  => 'Say it in your own words. Everything here is in stock.',
  ],
];
$hero   = $heroes[$view];

// Split view.
$proof   = ['people' => ['aisyah', 'callum', 'kavitha', 'marcus'], 'rating' => 4.8, 'text' => '4.8 from 1,284 reviews'];

// start is the service that shows first, from 1. focus is the part of the picture to keep when its sides are cut off, in
// percent from the left. Keep people out of the lower right corner, where the price is. accent needs 4.5:1 on white.
$services = [
  'start'  => 2,
  'accent' => '#55684a',
  'items'  => [
    [
      'label'   => 'Delivery',
      'title'   => 'Carried to the right room',
      'text'    => 'Two people, any floor. We take the boxes with us.',
      'time'    => '30 minutes',
      'price'   => '$40',
      'action'  => ['label' => 'Book a Delivery', 'href' => '#hero'],
      'picture' => 'samples/hero/service-delivery.webp',
      'alt'     => 'Two people from the team carry a sofa into a bright living room.',
      'focus'   => 82,
    ],
    [
      'label'   => 'Fitting',
      'title'   => 'Level, tight and on the wall',
      'text'    => 'Shelves, rails and lamps, with the right plugs for your wall.',
      'time'    => '1 hour',
      'price'   => '$60',
      'action'  => ['label' => 'Book a Fitting', 'href' => '#hero'],
      'picture' => 'samples/hero/service-fitting.webp',
      'alt'     => 'A fitter screws an oak shelf to a wall.',
      'focus'   => 96,
    ],
    [
      'label'   => 'Repair',
      'title'   => 'Fixed at your own table',
      'text'    => 'We bring the parts. If we cannot repair it, you pay nothing.',
      'time'    => '45 minutes',
      'price'   => '$35',
      'action'  => ['label' => 'Book a Repair', 'href' => '#hero'],
      'picture' => 'samples/hero/service-repair.webp',
      'alt'     => 'A man from the team repairs a clay lamp at a kitchen table.',
      'focus'   => 82,
    ],
  ],
];

// Cover view: two pictures of one scene, the same in every detail except for the light. The left half is empty for the
// text. color is the edge of the picture. level is how bright the lamp is when the page has opened, in percent.
$cover = [
  'on'    => 'samples/hero/cover-lamp-on.webp',
  'off'   => 'samples/hero/cover-lamp-off.webp',
  'alt'   => 'A dome table lamp on a round oak table beside an armchair, in a dark living room',
  'color' => '#1a0d08',
  'level' => 60,
];

// Product view: the first one shows first. name is the very large word, so keep it to about five letters. ink is a dark
// shade of color, at least 3:1 on it. center and floor place the product: the middle of it from the left, and the bottom
// of it from the top, both in percent of a square cut-out picture. scale makes a small product larger.
// prop is a small cut-out picture that floats beside the product.
$products = [
  [
    'name'    => 'Dome',
    'title'   => 'Dome table lamp',
    'text'    => 'One touch to dim, one screw to open. Every part can be replaced.',
    'facts'   => ['2,700 K' => 'Warm as a candle', '38 cm' => 'Fits under a shelf'],
    'price'   => '$84',
    'href'    => '#hero',
    'picture' => 'samples/homeware/dome-table-lamp-three-quarter.webp',
    'prop'    => 'samples/hero/prop-bulb.webp',
    'center'  => 49.75,
    'floor'   => 84.75,
    'scale'   => 1,
    'color'   => '#d59a7c',
    'ink'     => '#7a3518',
  ],
  [
    'name'    => 'Perch',
    'title'   => 'Perch round stool',
    'text'    => 'A seat, a side table, a place for the book you are reading.',
    'facts'   => ['120 kg' => 'Holds anyone', '45 cm' => 'Same height as a chair'],
    'price'   => '$120',
    'href'    => '#hero',
    'picture' => 'samples/homeware/round-stool.webp',
    'prop'    => 'samples/hero/prop-oak.webp',
    'center'  => 50,
    'floor'   => 79,
    'scale'   => 1.05,
    'color'   => '#a9b8a0',
    'ink'     => '#35502c',
  ],
  [
    'name'    => 'Bloom',
    'title'   => 'Bloom rounded vase',
    'text'    => 'A narrow neck, so three stems from the garden are enough.',
    'facts'   => ['1.2 liters' => 'Water for a week', '24 cm' => 'Steady with tall stems'],
    'price'   => '$38',
    'href'    => '#hero',
    'picture' => 'samples/homeware/rounded-vase.webp',
    'prop'    => 'samples/hero/prop-eucalyptus.webp',
    'center'  => 49.75,
    'floor'   => 83,
    'scale'   => 1,
    'color'   => '#8492a6',
    'ink'     => '#1f2c42',
  ],
  [
    'name'    => 'Brew',
    'title'   => 'Brew straight mug',
    'text'    => 'Thick enough to keep coffee warm, light enough for one hand.',
    'facts'   => ['350 ml' => 'A proper morning cup', '100%' => 'Safe in the dishwasher'],
    'price'   => '$18',
    'href'    => '#hero',
    'picture' => 'samples/homeware/straight-sided-mug.webp',
    'prop'    => 'samples/hero/prop-coffee.webp',
    'center'  => 55.75,
    'floor'   => 75,
    'scale'   => 1.2,
    'color'   => '#dcc08c',
    'ink'     => '#6e4a12',
  ],
];

// Where the props float. The blurred one is the closest, so it is also the largest.
$prop_places = [
  'top-[15%] left-[3%] w-[24vw] max-w-44 -rotate-12 lg:top-[34%] lg:left-[9%]',
  'top-[50%] -right-[3%] w-[22vw] max-w-36 rotate-45 lg:top-[38%] lg:right-[13%]',
  'top-[56%] -right-28 w-64 rotate-[200deg] blur-xs max-lg:hidden',
];

// Shows what belongs to the chosen product. Written in full so Tailwind finds them.
$shown_by_product = [
  'invisible group-has-[.hero-pick:nth-child(1)_:checked]/hero:visible',
  'invisible group-has-[.hero-pick:nth-child(2)_:checked]/hero:visible',
  'invisible group-has-[.hero-pick:nth-child(3)_:checked]/hero:visible',
  'invisible group-has-[.hero-pick:nth-child(4)_:checked]/hero:visible',
];

// Before and after view: two pictures from the same place, with a calm left half for the text. value is where the divider
// starts, in percent. The facts are about this room, not an average.
$room_change = [
  'before' => ['src' => 'samples/hero/room-stage-1.webp', 'alt' => 'An empty room with a worn floor and marked walls'],
  'after'  => ['src' => 'samples/hero/room-stage-4.webp', 'alt' => 'The same room with an oak floor, a linen sofa, a shelf and a clay lamp'],
  'value'  => 60,
  'place'  => 'Living room, 24 m²',
  'facts'  => ['Done in' => '9 days', 'Work' => '$3,800', 'Furniture' => '$1,126'],
];

// Shop the room view: a wide picture with a plain wall at the top for the title. left and top place each button on its
// product, in percent of the whole picture, so they stay there when the picture is cropped. price is in dollars.
$room = [
  'src'    => 'samples/hero/shop-room.webp',
  'alt'    => 'A living room with a linen sofa, a clay lamp on a side table, a round oak stool and a large vase',
  'pieces' => [
    ['name' => 'Linen sofa', 'text' => 'Two seats. The cover comes off and goes in the wash.', 'price' => 884, 'left' => 46, 'top' => 64],
    ['name' => 'Dome lamp', 'text' => 'Clay. One touch to dim, one screw to open.', 'price' => 84, 'left' => 25.5, 'top' => 50],
    ['name' => 'Perch stool', 'text' => 'Solid oak. A seat or a side table, and it holds 120 kg.', 'price' => 120, 'left' => 75, 'top' => 69],
    ['name' => 'Bloom vase', 'text' => 'A narrow neck, so three stems are enough.', 'price' => 38, 'left' => 71, 'top' => 53],
  ],
];

// What the bar chooses also shows on the product: [line on hover, label when chosen]. Written in full for Tailwind.
$shown_by_piece = [
  ['group-has-[.hero-piece:nth-child(1):hover]/hero:scale-125', 'group-has-[.hero-piece:nth-child(1)_:checked]/hero:block'],
  ['group-has-[.hero-piece:nth-child(2):hover]/hero:scale-125', 'group-has-[.hero-piece:nth-child(2)_:checked]/hero:block'],
  ['group-has-[.hero-piece:nth-child(3):hover]/hero:scale-125', 'group-has-[.hero-piece:nth-child(3)_:checked]/hero:block'],
  ['group-has-[.hero-piece:nth-child(4):hover]/hero:scale-125', 'group-has-[.hero-piece:nth-child(4)_:checked]/hero:block'],
];

// Interface view: replace it with a part of your own product that people can use in one click. top is the top of the product in
// its square picture, in percent, and size is the width of the picture in rem. low is the stock that needs a new order.
$shop = [
  'color'  => '#f5b83d',
  'low'    => 2,
  'stock'  => [
    'lamp'  => ['name' => 'Dome lamp', 'image' => 'dome-table-lamp-clay', 'count' => 6, 'top' => 20, 'size' => 13],
    'stool' => ['name' => 'Round stool', 'image' => 'round-stool', 'count' => 3, 'top' => 26, 'size' => 13],
    'vase'  => ['name' => 'Rounded vase', 'image' => 'rounded-vase', 'count' => 5, 'top' => 22, 'size' => 12],
    'mug'   => ['name' => 'Straight mug', 'image' => 'straight-sided-mug', 'count' => 12, 'top' => 28, 'size' => 10],
  ],
  'orders' => [
    ['number' => 1042, 'name' => 'Grace', 'items' => ['lamp', 'vase'], 'text' => 'Dome lamp and vase', 'packed' => '11:16'],
    ['number' => 1043, 'name' => 'Arjun', 'items' => ['stool'], 'text' => 'Round stool', 'packed' => '11:23'],
    ['number' => 1044, 'name' => 'Salmah', 'items' => ['mug', 'lamp', 'mug'], 'text' => 'Dome lamp and two mugs', 'packed' => '11:31'],
    ['number' => 1045, 'name' => 'Callum', 'items' => ['vase', 'mug'], 'text' => 'Vase and mug', 'packed' => '11:40'],
  ],
];

// Booking view: color is the edge of the picture, and accent is the color of the choice and the action. It needs white
// text at 4.5:1. times are on a 24-hour clock. closed and full use the numbers of the week, 1 for Monday to 7 for
// Sunday. Here every week is the same: on a real page, get the free times from your server. Each time holds its own date,
// so check on the server that hero_time is on hero_day: without JavaScript, people can change the day and not the time.
$booking = [
  'picture' => 'samples/hero/booking-showroom.webp',
  'alt'     => 'A customer sits on a linen sofa in the showroom and talks with the host',
  'color'   => '#3a2419',
  'accent'  => '#8f4220',
  'days'    => 7,
  'times'   => ['10:00', '11:30', '14:00', '16:30'],
  'closed'  => [7],
  'full'    => [1 => ['10:00'], 2 => ['14:00'], 4 => ['10:00', '11:30'], 5 => ['16:30'], 6 => ['10:00', '11:30', '14:00']],
  'place'   => '12 Harbour Street, with free parking behind the shop.',
];

// The next days, from tomorrow, each with its times. An empty list is a closed day.
$booking_days = [];
for ($offset = 1; $offset <= $booking['days']; $offset++) {
  $date    = new DateTimeImmutable('today +' . $offset . ' days');
  $weekday = (int) $date->format('N');
  $times   = in_array($weekday, $booking['closed'], true) ? [] : $booking['times'];
  $slots   = [];
  foreach ($times as $time) {
    $slots[] = [
      'at'      => $date->modify($time),
      'is_full' => in_array($time, $booking['full'][$weekday] ?? [], true),
    ];
  }
  $booking_days[] = ['date' => $date, 'slots' => $slots];
}

// Stages view: four pictures from the same place, the same in every detail except for the work. The left half is empty for
// the text. start is the stage that shows first, from 1. wall is the edge of the pictures, and accent needs 3:1 on it.
$stages = [
  'start'  => 3,
  'wall'   => '#dcc0a4',
  'accent' => '#7c3518',
  'items'  => [
    [
      'day'     => 'Day 1',
      'name'    => 'Cleared',
      'title'   => 'We empty the room',
      'text'    => 'Your furniture goes into our store, and the old floor comes out.',
      'pay'     => '$0',
      'picture' => 'samples/hero/room-stage-1.webp',
      'alt'     => 'An empty room with marked walls.',
    ],
    [
      'day'     => 'Day 3',
      'name'    => 'Painted',
      'title'   => 'Walls first, then the floor',
      'text'    => 'Two coats of clay paint are dry, and the first oak boards go down.',
      'pay'     => '$0',
      'picture' => 'samples/hero/room-stage-2.webp',
      'alt'     => 'The room with warm walls, and a stack of oak boards on a half finished floor.',
    ],
    [
      'day'     => 'Day 6',
      'name'    => 'Furnished',
      'title'   => 'The sofa arrives',
      'text'    => 'The shelf is level, and the sofa stays covered until the dust is gone.',
      'pay'     => '$0',
      'picture' => 'samples/hero/room-stage-3.webp',
      'alt'     => 'The room with an oak floor, a covered sofa, a ladder and a new shelf.',
    ],
    [
      'day'     => 'Day 9',
      'name'    => 'Yours',
      'title'   => 'You get the room back',
      'text'    => 'We walk through it together. You pay when you are happy with every corner.',
      'pay'     => '$4,926',
      'picture' => 'samples/hero/room-stage-4.webp',
      'alt'     => 'The finished room with a linen sofa, a clay lamp, a rug and a plant.',
    ],
  ],
];

// Lead form view: the price is (base + metre x width) x wood, rounded to $10. hero.js reads the same numbers. Work out the
// final price on your server. width is in centimeters. wall is the edge of the picture, and accent is the color of the
// form. It needs white text at 4.5:1.
$lead = [
  'picture' => 'samples/hero/lead-form-workshop.webp',
  'alt'     => 'A carpenter measures an oak board at his workbench',
  'wall'    => '#dfd1c1',
  'accent'  => '#2f4560',
  'promise' => 'Never more than 10% higher after we measure.',
  'pieces'  => [
    'shelves'  => ['label' => 'Wall shelves', 'base' => 180, 'metre' => 320],
    'wardrobe' => ['label' => 'Wardrobe', 'base' => 450, 'metre' => 640],
    'table'    => ['label' => 'Dining table', 'base' => 300, 'metre' => 520],
    'bench'    => ['label' => 'Hall bench', 'base' => 150, 'metre' => 260],
  ],
  'woods'   => [
    'ash'    => ['label' => 'Ash', 'rate' => 1],
    'oak'    => ['label' => 'Oak', 'rate' => 1.2],
    'walnut' => ['label' => 'Walnut', 'rate' => 1.6],
  ],
  'width'   => ['min' => 80, 'max' => 300, 'step' => 5],
  'start'   => ['piece' => 'shelves', 'wood' => 'oak', 'width' => 180],
];

// Finder view: the first three products show first, and when nothing matches. keywords are other words that people use,
// with every word of the suggestions. hero.js searches only this list. For a large shop, search on your server.
// wall needs white text at 4.5:1. floor is the bottom of the product in its picture, in percent from the top, scale makes
// all products about the same size, and lift raises one that hangs on the wall, in percent of the shelf height.
$finder = [
  'action'      => '',
  'suggestions' => ['Softer light', 'Less clutter', 'Breakfast for two', 'An empty corner'],
  'loved'       => 'Most loved this month',
  'products'    => [
    ['name' => 'Dome lamp in clay', 'detail' => 'Dims to candlelight', 'price' => '$84', 'image' => 'dome-table-lamp-clay', 'keywords' => 'softer soft light evening reading bedside warm orange', 'wall' => '#34506b', 'floor' => 85, 'scale' => 1.25],
    ['name' => 'Round stool', 'detail' => 'A seat or a side table', 'price' => '$120', 'image' => 'round-stool', 'keywords' => 'sit seat chair table small empty corner bedside white', 'wall' => '#8a4a2f', 'floor' => 79, 'scale' => 1.2],
    ['name' => 'Deep bowl', 'detail' => 'Salad, fruit or keys', 'price' => '$32', 'image' => 'deep-bowl', 'keywords' => 'breakfast two kitchen dinner fruit keys less clutter tidy white', 'wall' => '#3f5f4e', 'floor' => 72, 'scale' => 1],
    ['name' => 'Dome lamp in sage', 'detail' => 'Dims to candlelight', 'price' => '$84', 'image' => 'dome-table-lamp-sage', 'keywords' => 'softer soft light evening reading bedside green', 'wall' => '#6a3d4f', 'floor' => 85, 'scale' => 1.25],
    ['name' => 'Dome lamp in white', 'detail' => 'Dims to candlelight', 'price' => '$79', 'image' => 'dome-table-lamp', 'keywords' => 'softer soft light evening reading bedside empty corner', 'wall' => '#34506b', 'floor' => 85, 'scale' => 1.25],
    ['name' => 'Dome lamp in slate', 'detail' => 'Dims to candlelight', 'price' => '$84', 'image' => 'dome-table-lamp-slate', 'keywords' => 'softer soft light evening reading bedside blue', 'wall' => '#8a4a2f', 'floor' => 85, 'scale' => 1.25],
    ['name' => 'Wall shelves', 'detail' => 'A pair, 90 cm wide', 'price' => '$140', 'image' => 'wall-shelves', 'keywords' => 'less clutter tidy storage shelf books white', 'wall' => '#6a3d4f', 'floor' => 84, 'scale' => 0.6, 'lift' => 28],
    ['name' => 'Storage canister', 'detail' => 'Keeps coffee fresh', 'price' => '$28', 'image' => 'storage-canister', 'keywords' => 'less clutter tidy jar coffee tea breakfast two kitchen white', 'wall' => '#8a4a2f', 'floor' => 87, 'scale' => 1.1],
    ['name' => 'Straight mug', 'detail' => 'Holds 350 ml', 'price' => '$18', 'image' => 'straight-sided-mug', 'keywords' => 'breakfast two cup coffee tea kitchen white', 'wall' => '#3f5f4e', 'floor' => 75, 'scale' => 1],
    ['name' => 'Rounded vase', 'detail' => 'For one tall branch', 'price' => '$38', 'image' => 'rounded-vase', 'keywords' => 'empty corner flowers plant decoration gift white', 'wall' => '#34506b', 'floor' => 83, 'scale' => 1.15],
  ],
];

// Parts move in once as the page opens, with CSS only. The title is never held back by a script.
$enter = 'transition duration-slow ease-enter starting:translate-y-4 starting:opacity-0 motion-reduce:transition-none';

// Larger than the type scale from sm, because the title carries the first screen.
$title_classes = 'hero-title text-5xl font-semibold tracking-tight text-balance sm:text-[clamp(3rem,5.5vw,5rem)] sm:leading-[1.04]';
$section_class = 'hero relative w-full overflow-x-clip text-base text-body';
?>
<?php if ($view === 'split'): ?>
  <?php
  // The chosen input runs the whole view with CSS, so it needs no JavaScript. Tailwind needs each class in full.
  // A picture stays visible under the later ones, so they fade over it without a flash.
  $picture_shows = [
    '',
    'opacity-0 scale-105 group-has-[.hero-service:nth-child(n+2)_:checked]/services:opacity-100 group-has-[.hero-service:nth-child(n+2)_:checked]/services:scale-100',
    'opacity-0 scale-105 group-has-[.hero-service:nth-child(n+3)_:checked]/services:opacity-100 group-has-[.hero-service:nth-child(n+3)_:checked]/services:scale-100',
  ];
  $offer_shows   = [
    'group-has-[.hero-service:nth-child(1)_:checked]/services:visible group-has-[.hero-service:nth-child(1)_:checked]/services:opacity-100',
    'group-has-[.hero-service:nth-child(2)_:checked]/services:visible group-has-[.hero-service:nth-child(2)_:checked]/services:opacity-100',
    'group-has-[.hero-service:nth-child(3)_:checked]/services:visible group-has-[.hero-service:nth-child(3)_:checked]/services:opacity-100',
  ];
  ?>
  <section
    class="<?= e($section_class . ' group/services isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip bg-surface'); ?>"
    id="hero"
    style="--hero-accent: <?= e($services['accent']); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <?php // From lg, the picture takes the right 55% of the screen, and the text stops 3rem before it. ?>
    <div class="<?= e('hero-main mx-auto flex w-full max-w-wide flex-col justify-center px-gutter pt-24 pb-item lg:grow lg:pb-60 ' . $enter); ?>">
      <div class="hero-content grid gap-item lg:max-w-[calc(45vw-max(0px,(100vw-80rem)/2)-4.5rem)] lg:gap-group">
        <div class="hero-text grid gap-inset lg:gap-item">
          <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="hero-title">
            <?= e($hero['title'][0]); ?><span class="hero-title-accent whitespace-nowrap text-(--hero-accent)"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
          </h2>
          <p class="hero-lead max-w-narrow text-xl text-pretty"><?= e($hero['text']); ?></p>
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
    </div>
    <div class="hero-media relative -z-10 min-h-44 grow overflow-hidden bg-media lg:absolute lg:inset-y-0 lg:right-0 lg:left-[45%]">
      <?php // The prices below describe the pictures, because only the chosen one should be read. ?>
      <?php foreach ($services['items'] as $index => $service): ?>
        <img
          class="<?= e(class_names(
            'hero-picture absolute inset-0 size-full object-cover transition-[opacity,scale] duration-slow ease-enter motion-reduce:transition-none',
            $picture_shows[$index]
          )); ?>"
          style="object-position: <?= e((string) $service['focus']); ?>% 50%"
          src="<?= e(asset($service['picture'])); ?>"
          alt=""
          width="2400"
          height="1350"
          <?= attributes(['fetchpriority' => $index === $services['start'] - 1 ? 'high' : '']); ?>
        >
      <?php endforeach; ?>
    </div>
    <?php // From lg, the white corner of this part reaches over the picture. ?>
    <div class="hero-services-wrapper mx-auto w-full max-w-wide px-gutter pt-item lg:pointer-events-none lg:absolute lg:inset-x-0 lg:bottom-0 lg:pt-0">
      <fieldset class="hero-services min-w-0 lg:pointer-events-auto lg:w-fit lg:rounded-tr-container-lg lg:bg-surface lg:pt-group lg:pr-group lg:pb-gutter">
        <legend class="hero-services-title sr-only">Choose a service</legend>
        <div class="hero-services-list grid grid-cols-3 gap-inset">
          <?php foreach ($services['items'] as $index => $service): ?>
            <label class="hero-service group/service relative grid cursor-pointer gap-related rounded-container outline-ring has-focus-visible:outline-2 has-focus-visible:outline-offset-4 lg:w-[min(14vw,12rem)]">
              <input
                class="hero-service-input absolute inset-0 z-1 size-full cursor-pointer appearance-none outline-none"
                type="radio"
                name="hero_service"
                value="<?= e(strtolower($service['label'])); ?>"
                aria-describedby="hero-offer-<?= e((string) ($index + 1)); ?>"
                <?= attributes(['checked' => $index === $services['start'] - 1]); ?>
              >
              <span class="hero-service-media relative block overflow-hidden rounded-container ring-(--hero-accent) ring-offset-2 ring-offset-surface group-has-checked/service:ring-2 forced-colors:group-has-checked/service:outline-2">
                <img
                  class="hero-service-picture aspect-3/2 w-full object-cover transition-transform duration-normal group-hover/service:scale-105 motion-reduce:transition-none"
                  style="object-position: <?= e((string) $service['focus']); ?>% 50%"
                  src="<?= e(asset($service['picture'])); ?>"
                  alt=""
                  width="2400"
                  height="1350"
                >
              </span>
              <span class="hero-service-label text-center text-label group-has-checked/service:font-semibold group-has-checked/service:text-strong"><?= e($service['label']); ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
    </div>
    <?php // All offers share one cell, so the card keeps its height. ?>
    <div class="hero-offers grid px-gutter pt-item pb-item lg:absolute lg:right-gutter lg:bottom-gutter lg:w-80 lg:rounded-container-lg lg:bg-surface lg:p-container lg:shadow-popover">
      <?php foreach ($services['items'] as $index => $service): ?>
        <div
          class="<?= e('hero-offer invisible col-start-1 row-start-1 grid content-between gap-item opacity-0 transition-opacity duration-slow motion-reduce:transition-none ' . $offer_shows[$index]); ?>"
          id="hero-offer-<?= e((string) ($index + 1)); ?>"
        >
          <div class="hero-offer-main grid gap-tight">
            <p class="hero-offer-title text-card-title text-strong"><?= e($service['title']); ?></p>
            <p class="hero-offer-text text-pretty"><?= e($service['text']); ?></p>
            <p class="hero-offer-picture sr-only"><?= e($service['alt']); ?></p>
          </div>
          <div class="hero-offer-actions flex items-center justify-between gap-item">
            <p class="hero-offer-price grid">
              <span class="hero-offer-amount text-content-title text-strong tabular-nums">From <?= e($service['price']); ?></span>
              <span class="hero-offer-time text-hint text-muted">About <?= e($service['time']); ?></span>
            </p>
            <?php component('button', $service['action'] + ['size' => 'lg', 'variant' => 'dark', 'class' => 'hero-button']); ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

<?php elseif ($view === 'cover'): ?>
  <?php // --hero-light is how much of the lit picture shows. hero.js sets it from the slider. ?>
  <section
    class="<?= e($section_class . ' isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip text-on-ink-body [--color-ring:var(--text-color-on-ink)] js-hero-dimmer'); ?>"
    id="hero"
    style="<?= e('background-color: ' . $cover['color'] . '; --hero-light: ' . $cover['level'] / 100); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete these two lines and put your own before the section. ?>
    <?php $bar_tone = 'dark'; ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="<?= e('hero-main mx-auto flex w-full max-w-wide flex-col justify-center px-gutter pt-28 lg:grow lg:pb-page-y ' . $enter); ?>">
      <div class="hero-content grid justify-items-start gap-group lg:max-w-medium">
        <div class="hero-text grid gap-item">
          <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="hero-title">
            <?= e($hero['title'][0]); ?><span class="hero-title-accent text-[#f6cf86]"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
          </h2>
          <p class="hero-lead max-w-narrow text-xl text-pretty"><?= e($hero['text']); ?></p>
        </div>
        <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => 'secondary', 'class' => 'hero-button']); ?>
        <ul class="hero-promises flex flex-wrap gap-x-group gap-y-related font-medium text-on-ink" role="list">
          <li class="hero-promise flex items-center gap-related">
            <?php component('icon', ['name' => 'star', 'class' => 'hero-promise-icon fill-current text-[#f6cf86]']); ?>
            <?= e($hero['proof']); ?>
          </li>
          <li class="hero-promise flex items-center gap-related">
            <?php component('icon', ['name' => 'refresh-cw', 'class' => 'hero-promise-icon text-[#f6cf86]']); ?>
            <?= e($hero['note']); ?>
          </li>
        </ul>
      </div>
    </div>
    <?php // On a phone the picture comes after the text, and its top fades into the color of the section. ?>
    <div class="hero-media relative -z-10 min-h-80 grow max-lg:mask-t-from-75% lg:absolute lg:inset-0">
      <img
        class="hero-picture absolute inset-0 size-full object-cover object-[78%_50%]"
        src="<?= e(asset($cover['off'])); ?>"
        alt="<?= e($cover['alt']); ?>"
        width="2400"
        height="1350"
      >
      <img
        class="hero-picture-lit absolute inset-0 size-full object-cover object-[78%_50%] opacity-(--hero-light)"
        src="<?= e(asset($cover['on'])); ?>"
        alt=""
        width="2400"
        height="1350"
        fetchpriority="high"
      >
    </div>
    <?php // Under the lamp from lg. Hidden without JavaScript, because it could not change the light. ?>
    <div
      class="hero-dimmer absolute inset-x-gutter bottom-gutter rounded-container bg-black/60 px-container py-related backdrop-blur-md [--color-primary:#f6cf86] [--text-color-strong:var(--text-color-on-ink)] lg:right-auto lg:bottom-section lg:left-[72%] lg:w-80 lg:-translate-x-1/2 js-hero-dimmer-control"
      hidden
    >
      <?php component('slider', [
        'label' => 'Brightness',
        'name'  => 'hero_brightness',
        'value' => $cover['level'],
        'step'  => 5,
        'unit'  => '%',
        'class' => 'hero-dimmer-slider',
      ]); ?>
    </div>
  </section>

<?php elseif ($view === 'product'): ?>
  <?php // --hero-size is the width of a picture, and the name follows it, so the two always overlap by the same amount. ?>
  <section
    class="<?= e($section_class . ' group/hero isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip text-strong [--hero-size:min(142vw,70svh)] lg:[--hero-size:min(62vw,88svh,56rem)] js-hero-show'); ?>"
    id="hero"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <?php foreach ($products as $index => $product): ?>
      <div
        class="<?= e('hero-color absolute inset-0 -z-10 forced-color-adjust-none js-hero-show-color ' . $shown_by_product[$index]); ?>"
        style="background-color: <?= e($product['color']); ?>"
      ></div>
    <?php endforeach; ?>

    <?php // The same small thing three times, at different sizes and distances. A phone shows two. ?>
    <?php foreach ($products as $index => $product): ?>
      <div class="<?= e('hero-props pointer-events-none absolute inset-0 js-hero-show-props ' . $shown_by_product[$index]); ?>" aria-hidden="true">
        <?php foreach ($prop_places as $place): ?>
          <img class="<?= e('hero-prop absolute ' . $place); ?>" src="<?= e(asset($product['prop'])); ?>" alt="" width="800" height="800" draggable="false">
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div class="hero-stage relative mx-auto grid w-full max-w-wide grow touch-pan-y px-gutter select-none js-hero-show-stage">
      <?php // Decoration: the heading in the bar below says the same in full. ?>
      <div class="<?= e('hero-words absolute inset-x-0 bottom-[calc(var(--hero-size)*0.58)] lg:bottom-[calc(var(--hero-size)*0.43)] grid justify-items-center text-[clamp(7rem,min(30vw,54svh),29rem)] leading-[0.8] font-semibold tracking-tighter whitespace-nowrap ' . $enter); ?>" aria-hidden="true">
        <?php foreach ($products as $index => $product): ?>
          <p class="<?= e('hero-word col-start-1 row-start-1 flex js-hero-show-word ' . $shown_by_product[$index]); ?>" style="color: <?= e($product['ink']); ?>">
            <?php foreach (str_split($product['name']) as $letter): ?><span class="hero-letter"><?= e($letter); ?></span><?php endforeach; ?>
          </p>
        <?php endforeach; ?>
      </div>
      <?php // The products stand 28px below the edge of the bar, so they break out of the color. ?>
      <div class="<?= e('hero-pictures pointer-events-none relative z-1 mt-auto -mb-7 ml-[calc(50%-var(--hero-size)/2)] grid w-(--hero-size) delay-100 ' . $enter); ?>">
        <?php foreach ($products as $index => $product): ?>
          <div class="<?= e('hero-picture-motion relative col-start-1 row-start-1 h-[calc(var(--hero-size)*0.67)] js-hero-show-picture ' . $shown_by_product[$index]); ?>">
            <img
              class="hero-picture absolute bottom-0 left-1/2 max-w-none"
              style="<?= e(sprintf('width: %s%%; translate: -%s%% %s%%', $product['scale'] * 100, $product['center'], 100 - $product['floor'])); ?>"
              src="<?= e(asset($product['picture'])); ?>"
              alt="<?= e($product['title']); ?>"
              width="1200"
              height="1200"
              draggable="false"
              <?= $index === 0 ? 'fetchpriority="high"' : ''; ?>
            >
          </div>
        <?php endforeach; ?>
      </div>
      <p class="hero-proof absolute inset-x-0 top-20 flex items-center justify-center gap-related font-medium lg:top-auto lg:right-auto lg:bottom-group lg:left-gutter lg:text-lg">
        <?php component('icon', ['name' => 'star', 'class' => 'hero-proof-icon fill-current']); ?>
        <?= e($hero['proof']); ?>
      </p>
      <div class="hero-facts absolute right-gutter bottom-group grid max-lg:hidden">
        <?php foreach ($products as $index => $product): ?>
          <dl class="<?= e('hero-fact-list col-start-1 row-start-1 flex gap-group js-hero-show-text ' . $shown_by_product[$index]); ?>">
            <?php foreach ($product['facts'] as $value => $label): ?>
              <div class="hero-fact flex flex-col-reverse gap-tight border-l border-current/30 pl-inset">
                <dt class="hero-fact-label"><?= e($label); ?></dt>
                <dd class="hero-fact-value text-page-title tabular-nums"><?= e($value); ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="hero-rail bg-surface">
      <div class="hero-rail-inner mx-auto grid max-w-wide items-center gap-item px-gutter pt-section pb-group lg:grid-cols-3">
        <h2 class="hero-title grid max-lg:order-2 max-lg:text-center" id="hero-title">
          <?php foreach ($products as $index => $product): ?>
            <span class="<?= e('hero-title-option col-start-1 row-start-1 grid content-start gap-tight js-hero-show-text ' . $shown_by_product[$index]); ?>">
              <span class="hero-title-name text-content-title"><?= e($product['title']); ?></span>
              <span class="hero-title-text text-base font-normal text-pretty text-body"><?= e($product['text']); ?></span>
            </span>
          <?php endforeach; ?>
        </h2>
        <fieldset class="hero-picker justify-self-center max-lg:order-1">
          <legend class="hero-picker-legend sr-only">Product</legend>
          <div class="hero-picks flex gap-related">
            <?php foreach ($products as $index => $product): ?>
              <label class="hero-pick flex h-14 cursor-pointer items-center rounded-container border-2 border-transparent bg-muted outline-ring transition-colors duration-fast hover:border-control has-checked:border-inverse has-focus-visible:outline-2 has-focus-visible:outline-offset-2 motion-reduce:transition-none">
                <input
                  class="hero-pick-control peer sr-only js-hero-show-pick"
                  type="radio"
                  name="hero-product"
                  value="<?= e($product['name']); ?>"
                  aria-label="<?= e($product['title']); ?>"
                  <?= $index === 0 ? 'checked' : ''; ?>
                >
                <span class="hero-pick-media block size-13 rounded-control forced-color-adjust-none" style="background-color: <?= e($product['color']); ?>">
                  <img class="hero-pick-picture size-full object-contain" src="<?= e(asset($product['picture'])); ?>" alt="" width="1200" height="1200">
                </span>
                <span class="hero-pick-name hidden px-inset font-medium text-strong peer-checked:block"><?= e($product['name']); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="hero-actions grid max-lg:order-3 lg:justify-self-end">
          <?php foreach ($products as $index => $product): ?>
            <?php component('button', [
              'label'   => 'Shop ' . $product['name'] . ', ' . $product['price'],
              'href'    => $product['href'],
              'variant' => 'dark',
              'size'    => 'lg',
              'class'   => 'hero-button col-start-1 row-start-1 ' . $shown_by_product[$index],
            ]); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($view === 'before-after'): ?>
  <?php // The light from the left is part of each picture, so the divider stays clear above it. ?>
  <?php $render_side = function (array $side): string { ?>
    <?php ob_start(); ?>
    <img class="hero-room-picture size-full object-cover object-[72%_50%]" src="<?= e(asset($side['src'])); ?>" alt="<?= e($side['alt']); ?>" width="2400" height="1350">
    <span class="hero-room-veil absolute inset-y-0 left-0 w-1/2 bg-linear-to-r from-surface/95 via-surface/70 via-60% to-transparent max-lg:hidden"></span>
    <?php return ob_get_clean(); ?>
  <?php }; ?>
  <section
    class="<?= e($section_class . ' isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip bg-surface js-hero-change'); ?>"
    id="hero"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <?php // Only the links take the pointer, so people can drag the divider through the text. ?>
    <div class="<?= e('hero-main pointer-events-none relative z-1 mx-auto flex w-full max-w-wide flex-col justify-center px-gutter pt-24 pb-group lg:grow lg:pb-24 ' . $enter); ?>">
      <div class="hero-content grid justify-items-start gap-group lg:max-w-medium">
        <div class="hero-text grid gap-item">
          <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="hero-title">
            <?= e($hero['title'][0]); ?><mark class="hero-title-mark inline-block bg-[#f6cf86] px-[0.12em] pb-[0.08em] leading-none whitespace-nowrap text-strong"><?= e($hero['title'][1]); ?></mark><?= e($hero['title'][2]); ?>
          </h2>
          <p class="hero-lead max-w-narrow text-xl text-pretty"><?= e($hero['text']); ?></p>
        </div>
        <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => 'dark', 'class' => 'hero-button pointer-events-auto']); ?>
        <ul class="hero-promises flex flex-wrap gap-x-group gap-y-related font-medium text-strong" role="list">
          <li class="hero-promise flex items-center gap-related">
            <?php component('icon', ['name' => 'star', 'class' => 'hero-promise-icon fill-current']); ?>
            <?= e($hero['proof']); ?>
          </li>
          <li class="hero-promise flex items-center gap-related">
            <?php component('icon', ['name' => 'shield-check', 'class' => 'hero-promise-icon']); ?>
            <?= e($hero['note']); ?>
          </li>
        </ul>
      </div>
    </div>
    <div class="hero-media relative min-h-96 grow lg:absolute lg:inset-0">
      <?php // Comparison keeps a ratio of its own. Here it fills the section, and its labels go below the navigation. ?>
      <?php component('comparison', [
        'id'      => 'hero-room',
        'before'  => ['content' => $render_side($room_change['before']), 'label' => 'Before'],
        'after'   => ['content' => $render_side($room_change['after']), 'label' => 'After'],
        'value'   => $room_change['value'],
        'label'   => 'How much of the room before the work shows',
        'variant' => 'flush',
        'class'   => 'hero-room absolute inset-0 [&_.comparison-frame]:aspect-auto [&_.comparison-frame]:h-full '
          . '[&_.comparison-handle]:w-0.5 [&_.comparison-handle]:bg-surface lg:[&_.comparison-label]:top-20 '
          . '[&_.comparison-stage]:h-full',
      ]); ?>
    </div>
    <div class="hero-room-card pointer-events-none absolute right-container bottom-container left-container z-1 grid gap-related rounded-container bg-surface p-container shadow-popover sm:left-auto sm:w-80 lg:right-gutter lg:bottom-gutter">
      <p class="hero-room-place text-group-title text-strong"><?= e($room_change['place']); ?></p>
      <dl class="hero-room-facts grid grid-cols-3 gap-item">
        <?php foreach ($room_change['facts'] as $label => $value): ?>
          <div class="hero-room-fact grid">
            <dt class="hero-room-fact-label text-hint text-muted"><?= e($label); ?></dt>
            <dd class="hero-room-fact-value text-card-title text-strong tabular-nums"><?= e($value); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>
  </section>

<?php elseif ($view === 'shop-room'): ?>
  <?php $room_total = array_sum(array_column($room['pieces'], 'price')); ?>
  <section
    class="<?= e($section_class . ' group/hero isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip bg-[#efe9e1] js-hero-room'); ?>"
    id="hero"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="<?= e('hero-main pointer-events-none relative z-1 mx-auto grid w-full max-w-wide justify-items-center gap-inset px-gutter pt-20 pb-group text-center lg:pt-24 ' . $enter); ?>">
      <h2 class="<?= e($title_classes . ' max-w-reading text-strong'); ?>" id="hero-title">
        <?= e($hero['title'][0]); ?><span class="hero-title-line whitespace-nowrap underline decoration-[#c9805c] decoration-[0.1em] underline-offset-[0.14em]"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
      </h2>
      <p class="hero-lead text-xl text-strong"><?= e($hero['text']); ?></p>
    </div>
    <?php // The picture keeps its ratio and covers this box, so the buttons on it are always on the same spot. ?>
    <div class="hero-media relative h-[84vw] w-full shrink-0 overflow-clip [container-type:size] sm:h-[56vw] lg:absolute lg:inset-0 lg:h-auto">
      <div class="hero-room absolute top-1/2 left-1/2 aspect-video w-[max(100cqw,177.8cqh)] -translate-1/2">
        <img class="hero-room-picture size-full object-cover" src="<?= e(asset($room['src'])); ?>" alt="<?= e($room['alt']); ?>" width="2400" height="1350" fetchpriority="high">
        <?php foreach ($room['pieces'] as $index => $piece): ?>
          <div class="hero-spot absolute -translate-1/2" style="<?= e('left: ' . $piece['left'] . '%; top: ' . $piece['top'] . '%'); ?>">
            <?php ob_start(); ?>
            <div class="hero-spot-card grid gap-item">
              <p class="hero-spot-text"><?= e($piece['text']); ?></p>
              <div class="hero-spot-footer flex items-center justify-between gap-item">
                <?php component('price', ['current' => '$' . $piece['price'], 'size' => 'lg', 'class' => 'hero-spot-price']); ?>
                <?php component('button', [
                  'label'      => 'Choose',
                  'variant'    => 'dark',
                  'class'      => 'hero-spot-choose noscript:hidden js-hero-room-choose',
                  'attributes' => ['aria-label' => 'Choose ' . $piece['name']],
                ]); ?>
              </div>
            </div>
            <?php component('popover', [
              'id'      => 'hero-spot-' . $index,
              'title'   => $piece['name'],
              'content' => ob_get_clean(),
              'side'    => 'top',
              'align'   => 'center',
              'class'   => 'hero-spot-popover',
              'trigger' => [
                'label'     => $piece['name'] . ', $' . $piece['price'],
                'icon'      => 'plus',
                'icon_only' => true,
                'size'      => 'lg',
                'shape'     => 'pill',
                'class'     => 'hero-spot-button ring-6 ring-surface/40 transition-transform duration-normal ease-move hover:scale-110 motion-reduce:transition-none ' . $shown_by_piece[$index][0],
              ],
            ]); ?>
            <span class="<?= e('hero-spot-chosen pointer-events-none absolute top-full left-1/2 mt-related hidden -translate-x-1/2 rounded-full bg-inverse px-pill-x py-tight text-sm font-medium whitespace-nowrap text-on-inverse ' . $shown_by_piece[$index][1]); ?>" aria-hidden="true">Chosen</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <form class="hero-order relative z-1 mx-auto mt-auto w-full max-w-wide lg:px-gutter lg:pb-gutter js-hero-room-form" method="get" action="#hero">
      <div class="hero-order-bar grid items-center gap-item bg-surface px-gutter py-container lg:flex lg:justify-between lg:rounded-container-lg lg:px-container-lg lg:shadow-popover">
        <fieldset class="hero-pieces min-w-0">
          <legend class="hero-pieces-legend sr-only">Choose products</legend>
          <div class="hero-pieces-list grid grid-cols-2 gap-x-group gap-y-tight sm:grid-cols-4 xl:gap-x-section">
            <?php foreach ($room['pieces'] as $piece): ?>
              <?php component('checkbox', [
                'label'      => $piece['name'],
                'hint'       => '$' . $piece['price'],
                'name'       => 'hero_pieces[]',
                'id'         => 'hero-piece-' . strtolower(str_replace(' ', '-', $piece['name'])),
                'value'      => $piece['name'],
                'class'      => 'hero-piece',
                'attributes' => ['data-price' => $piece['price']],
              ]); ?>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="hero-order-action flex flex-wrap items-center gap-x-item gap-y-related max-lg:justify-center lg:flex-nowrap">
          <p class="hero-note text-muted max-lg:order-last lg:max-w-36 lg:text-right"><?= e($hero['note']); ?></p>
          <?php // Without a choice, the button takes the whole room. hero.js changes its text with the choice. ?>
          <?php component('button', [
            'label'      => 'Add All ' . count($room['pieces']) . ', $' . number_format($room_total),
            'type'       => 'submit',
            'size'       => 'lg',
            'class'      => 'hero-button tabular-nums max-lg:w-full lg:min-w-44 js-hero-room-submit',
          ]); ?>
        </div>
      </div>
      <p class="hero-order-status sr-only js-hero-room-status" role="status"></p>
    </form>
  </section>

<?php elseif ($view === 'interface'): ?>
  <?php
  // Where the products stand in the box, in percent from the left, by how many there are.
  $box_places  = [1 => [50], 2 => [32, 68], 3 => [22, 50, 78]];
  $order_count = count($shop['orders']);
  ?>
  <section
    class="<?= e($section_class . ' isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip js-hero-packing'); ?>"
    id="hero"
    data-low="<?= e((string) $shop['low']); ?>"
    style="background-color: <?= e($shop['color']); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="<?= e('hero-main mx-auto grid w-full max-w-wide gap-item px-gutter pt-24 pb-group text-strong lg:grid-cols-12 lg:items-end lg:gap-group ' . $enter); ?>">
      <h2 class="<?= e($title_classes . ' lg:col-span-8'); ?>" id="hero-title">
        <?= e($hero['title'][0]); ?><mark class="hero-title-mark inline-block bg-zinc-900 px-[0.14em] pt-[0.02em] pb-[0.1em] leading-none whitespace-nowrap" style="color: <?= e($shop['color']); ?>"><?= e($hero['title'][1]); ?></mark><?= e($hero['title'][2]); ?>
      </h2>
      <div class="hero-offer grid justify-items-start gap-inset lg:col-span-4 lg:gap-item">
        <p class="hero-lead text-lg text-pretty lg:text-xl"><?= e($hero['text']); ?></p>
        <div class="hero-action flex flex-wrap items-center gap-x-item gap-y-related">
          <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => 'dark', 'class' => 'hero-button']); ?>
          <p class="hero-note"><?= e($hero['note']); ?></p>
        </div>
      </div>
    </div>
    <div class="<?= e('hero-app-wrapper mx-auto flex w-full max-w-wide grow px-gutter delay-100 max-sm:px-related ' . $enter); ?>">
      <div class="hero-app flex min-w-0 grow flex-col overflow-hidden rounded-t-container-lg bg-surface shadow-lifted" role="group" aria-label="Try it: pack the orders of today">
        <div class="hero-app-header flex items-center justify-between gap-group border-b border-border px-container py-inset lg:px-container-lg">
          <p class="hero-app-title text-card-title whitespace-nowrap text-strong">Orders today</p>
          <?php component('progress', [
            'label'          => 'Orders packed',
            'label_hidden'   => true,
            'value'          => 0,
            'max'            => $order_count,
            'steps'          => true,
            'value_text'     => '0 of ' . $order_count . ' packed',
            'value_position' => 'end',
            'variant'        => 'success',
            'class'          => 'hero-app-progress max-w-80',
          ]); ?>
        </div>
        <div class="hero-app-body grid grow lg:grid-cols-12">
          <ol class="hero-orders content-start border-border p-container max-lg:order-2 max-lg:border-t lg:col-span-4 lg:border-r lg:p-container-lg" role="list" aria-label="Orders">
            <?php foreach ($shop['orders'] as $index => $order): ?>
              <li
                class="hero-order group/order flex items-center justify-between gap-item rounded-container px-inset py-inset data-[state=current]:bg-muted js-hero-packing-order"
                data-state="<?= $index === 0 ? 'current' : 'waiting'; ?>"
                data-name="<?= e($order['name']); ?>"
                data-items="<?= e(implode(' ', $order['items'])); ?>"
                data-packed="<?= e($order['packed']); ?>"
              >
                <div class="hero-order-text grid min-w-0">
                  <p class="hero-order-name text-group-title text-strong"><?= e($order['name']); ?></p>
                  <p class="hero-order-items truncate"><?= e($order['text']); ?></p>
                </div>
                <p class="hero-order-state shrink-0">
                  <span class="hero-order-waiting text-muted group-not-data-[state=waiting]/order:hidden">Waiting</span>
                  <span class="hero-order-current font-medium text-strong group-not-data-[state=current]/order:hidden">Packing</span>
                  <span class="hero-order-done flex items-center gap-tight font-medium text-success group-not-data-[state=done]/order:hidden">
                    <?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => 'hero-order-icon']); ?>
                    <?= e($order['packed']); ?>
                  </span>
                </p>
              </li>
            <?php endforeach; ?>
          </ol>
          <div class="hero-bench flex flex-col gap-item overflow-hidden p-container lg:col-span-5 lg:p-container-lg">
            <div class="hero-bench-orders grid grow items-center">
              <?php foreach ($shop['orders'] as $index => $order): ?>
                <div class="hero-parcel col-start-1 row-start-1 grid content-start gap-item js-hero-packing-parcel"<?= attributes(['hidden' => $index > 0]); ?>>
                  <?php // --rim is the height of the front. The products stand behind it, and sink when the order is packed. The box is
                  // larger where a tall screen has room for it. ?>
                  <div class="hero-box relative mx-auto h-50 w-64 [--rim:6.5rem] forced-color-adjust-none xl:[@media(min-height:50rem)]:[zoom:1.4] js-hero-packing-box" aria-hidden="true">
                    <span class="hero-box-back absolute inset-x-2 bottom-[calc(var(--rim)-0.25rem)] h-3 bg-[#8a6236]"></span>
                    <span class="hero-box-items absolute inset-x-0 -top-10 bottom-0 overflow-hidden">
                      <?php foreach ($order['items'] as $position => $key): ?>
                        <?php $item = $shop['stock'][$key]; ?>
                        <img
                          class="hero-box-item absolute max-w-none -translate-x-1/2 js-hero-packing-item"
                          style="<?= e('left: ' . $box_places[count($order['items'])][$position] . '%; width: ' . $item['size'] . 'rem; top: calc(100% - var(--rim) - 4.25rem - ' . $item['size'] * $item['top'] / 100 . 'rem)'); ?>"
                          src="<?= e(asset('samples/homeware/' . $item['image'] . '.webp')); ?>"
                          alt=""
                          width="1200"
                          height="1200"
                        >
                      <?php endforeach; ?>
                    </span>
                    <?php // Two open flaps, then the lid that takes their place. ?>
                    <span class="hero-box-flap absolute bottom-[calc(var(--rim)-0.125rem)] -left-8 h-5 w-10 bg-[#b98a52] [clip-path:polygon(0_0,82%_0,100%_100%,80%_100%)] js-hero-packing-flap"></span>
                    <span class="hero-box-flap absolute -right-8 bottom-[calc(var(--rim)-0.125rem)] h-5 w-10 bg-[#b98a52] [clip-path:polygon(18%_0,100%_0,20%_100%,0_100%)] js-hero-packing-flap"></span>
                    <span class="hero-box-lid absolute inset-x-0 bottom-(--rim) h-4 origin-bottom scale-y-0 bg-[#dcb27c] [clip-path:polygon(4%_0,96%_0,100%_100%,0_100%)] js-hero-packing-lid"></span>
                    <span class="hero-box-front absolute inset-x-0 bottom-0 h-(--rim) rounded-b-item bg-[#c99a63]">
                      <span class="hero-box-tape absolute top-0 left-1/2 h-8 w-9 -translate-x-1/2 bg-[#e9cfa6]"></span>
                      <span class="hero-box-label absolute right-3 bottom-3 grid rounded-item bg-white px-related py-tight text-left text-sm text-zinc-900">
                        <span class="hero-box-name font-semibold"><?= e($order['name']); ?></span>
                        <span class="hero-box-number tabular-nums"><?= e((string) $order['number']); ?></span>
                      </span>
                    </span>
                  </div>
                  <div class="hero-parcel-text grid gap-tight text-center">
                    <p class="hero-parcel-title text-card-title text-strong">Order <?= e((string) $order['number']); ?> for <?= e($order['name']); ?></p>
                    <p class="hero-parcel-items"><?= e($order['text']); ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
              <?php // After the last order: one closed box per order. ?>
              <div class="hero-packed col-start-1 row-start-1 grid content-end gap-item text-center js-hero-packing-end" hidden>
                <div class="hero-packed-boxes mx-auto grid w-full max-w-80 grid-cols-4 gap-related forced-color-adjust-none" aria-hidden="true">
                  <?php foreach ($shop['orders'] as $order): ?>
                    <span class="hero-packed-box relative grid h-20 content-end rounded-b-item border-t-4 border-[#dcb27c] bg-[#c99a63] p-1.5 js-hero-packing-small">
                      <span class="hero-packed-tape absolute top-0 left-1/2 h-4 w-3.5 -translate-x-1/2 bg-[#e9cfa6]"></span>
                      <span class="hero-packed-name rounded-item bg-white text-sm font-medium text-zinc-900"><?= e($order['name']); ?></span>
                    </span>
                  <?php endforeach; ?>
                </div>
                <div class="hero-packed-text grid gap-tight js-hero-packing-end-text">
                  <p class="hero-packed-title text-content-title text-strong">All packed by <?= e($shop['orders'][$order_count - 1]['packed']); ?></p>
                  <p class="hero-packed-detail">The driver comes at 12:00. Go and have lunch.</p>
                </div>
              </div>
            </div>
            <div class="hero-bench-actions grid noscript:hidden">
              <?php component('button', ['label' => 'Pack Order', 'size' => 'lg', 'variant' => 'dark', 'class' => 'hero-pack-button w-full js-hero-packing-pack']); ?>
              <?php component('button', ['label' => 'Pack Them Again', 'size' => 'lg', 'variant' => 'secondary', 'class' => 'hero-reset-button w-full js-hero-packing-reset', 'attributes' => ['hidden' => true]]); ?>
            </div>
            <p class="hero-bench-status sr-only js-hero-packing-status" role="status"></p>
          </div>
          <div class="hero-stock grid content-start border-border p-container max-lg:order-3 max-lg:border-t lg:col-span-3 lg:border-l lg:p-container-lg">
            <p class="hero-stock-title pb-related text-group-title text-strong">In stock</p>
            <ul class="hero-stock-list divide-y divide-border" role="list">
              <?php foreach ($shop['stock'] as $key => $item): ?>
                <li class="hero-stock-item group/stock flex items-center justify-between gap-item py-inset js-hero-packing-stock" data-key="<?= e($key); ?>" data-count="<?= e((string) $item['count']); ?>">
                  <span class="hero-stock-name grid">
                    <?= e($item['name']); ?>
                    <span class="hero-stock-low text-hint font-medium text-warning group-not-data-low/stock:hidden">Running low</span>
                  </span>
                  <span class="hero-stock-count min-w-8 rounded-item px-tight text-right text-card-title text-strong tabular-nums js-hero-packing-count"><?= e((string) $item['count']); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($view === 'booking'): ?>
  <?php
  // One set of times per day. CSS shows the set of the chosen day, so the classes are written in full for Tailwind.
  $slot_shows = [
    'group-has-[.hero-day:nth-child(1)_:checked]/booking:grid',
    'group-has-[.hero-day:nth-child(2)_:checked]/booking:grid',
    'group-has-[.hero-day:nth-child(3)_:checked]/booking:grid',
    'group-has-[.hero-day:nth-child(4)_:checked]/booking:grid',
    'group-has-[.hero-day:nth-child(5)_:checked]/booking:grid',
    'group-has-[.hero-day:nth-child(6)_:checked]/booking:grid',
    'group-has-[.hero-day:nth-child(7)_:checked]/booking:grid',
  ];

  // The first free time is chosen already, so one click is enough.
  $first_free = null;
  foreach ($booking_days as $day) {
    foreach ($day['slots'] as $slot) {
      $first_free = $first_free ?? ($slot['is_full'] ? null : $slot['at']);
    }
  }

  // Days and times share one look: a large target with two short lines. The input covers it and stays invisible.
  $choice_classes = class_names(
    'relative grid h-16 content-center justify-items-center gap-0.5 rounded-control border border-field text-center',
    'outline-ring transition-colors duration-fast motion-reduce:transition-none has-focus-visible:outline-2',
    'has-focus-visible:outline-offset-2 has-enabled:hover:border-primary has-checked:border-primary has-checked:bg-primary',
    'has-checked:text-on-primary has-disabled:border-transparent has-disabled:bg-muted has-disabled:text-disabled',
    'forced-colors:has-checked:outline-2'
  );
  $input_classes  = 'absolute inset-0 size-full cursor-pointer appearance-none rounded-control outline-none disabled:cursor-not-allowed';
  ?>
  <section
    class="<?= e($section_class . ' isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip text-white/85 [--color-ring:var(--text-color-on-ink)] js-hero-booking'); ?>"
    id="hero"
    style="background-color: <?= e($booking['color']); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete these two lines and put your own before the section. ?>
    <?php $bar_tone = 'dark'; ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="<?= e('hero-main mx-auto flex w-full max-w-wide flex-col justify-center px-gutter pt-24 lg:grow lg:pt-28 lg:pb-section ' . $enter); ?>">
      <div class="hero-content grid gap-item lg:max-w-[46%] lg:gap-group">
        <div class="hero-text grid gap-item">
          <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="hero-title">
            <?= e($hero['title'][0]); ?><span class="hero-title-accent text-[#f4b78d]"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
          </h2>
          <p class="hero-lead max-w-narrow text-xl text-pretty"><?= e($hero['text']); ?></p>
        </div>
        <ul class="hero-promises flex flex-wrap gap-x-group gap-y-related font-medium text-on-ink" role="list">
          <li class="hero-promise flex items-center gap-related">
            <?php component('icon', ['name' => 'clock', 'class' => 'hero-promise-icon text-[#f4b78d]']); ?>
            <?= e($hero['note']); ?>
          </li>
          <li class="hero-promise flex items-center gap-related">
            <?php component('icon', ['name' => 'star', 'class' => 'hero-promise-icon fill-current text-[#f4b78d]']); ?>
            <?= e($hero['proof']); ?>
          </li>
        </ul>
      </div>
    </div>
    <?php // Behind everything from lg. On a phone it fills the space between the text and the bar, and goes under the bar. ?>
    <div class="hero-media relative -z-10 -mb-24 min-h-72 grow max-lg:mask-y-from-75% lg:absolute lg:inset-0 lg:mb-0">
      <img
        class="hero-picture absolute inset-0 size-full object-cover object-[92%_50%] lg:object-[30%_50%] xl:object-[0%_50%]"
        src="<?= e(asset($booking['picture'])); ?>"
        alt="<?= e($booking['alt']); ?>"
        width="2400"
        height="1350"
        fetchpriority="high"
      >
      <div class="hero-shade absolute inset-0 bg-linear-to-r from-black/45 to-transparent to-55% max-lg:hidden"></div>
    </div>
    <div
      class="<?= e('hero-booking mx-auto w-full max-w-wide px-gutter pb-gutter delay-100 lg:pb-section ' . $enter); ?>"
      style="<?= e('--color-primary: ' . $booking['accent'] . '; --color-primary-hover: color-mix(in oklab, ' . $booking['accent'] . ' 88%, black); --color-primary-pressed: color-mix(in oklab, ' . $booking['accent'] . ' 76%, black); --color-ring: ' . $booking['accent']); ?>"
    >
      <?php // The form and the answer share one cell, so the bar keeps its height. ?>
      <div class="hero-booking-bar grid rounded-container-lg bg-surface p-container text-body shadow-popover lg:p-container-lg">
        <?php ob_start(); ?>
        <div class="hero-fields grid gap-item lg:grid-cols-12 lg:items-end lg:gap-group">
          <fieldset class="hero-days grid min-w-0 gap-related lg:col-span-5">
            <legend class="hero-days-title mb-related text-label text-strong">Day</legend>
            <?php // On a very narrow screen the days scroll sideways. The padding keeps the focus outline inside. ?>
            <div class="hero-days-list -m-1 grid auto-cols-[minmax(2.625rem,1fr)] grid-flow-col gap-0.5 overflow-x-auto p-1 sm:gap-1.5">
              <?php foreach ($booking_days as $day): ?>
                <?php $is_open = array_filter($day['slots'], fn (array $slot): bool => !$slot['is_full']) !== []; ?>
                <label class="<?= e('hero-day ' . $choice_classes); ?>">
                  <input
                    class="<?= e('hero-day-input ' . $input_classes . ' js-hero-booking-day'); ?>"
                    type="radio"
                    name="hero_day"
                    value="<?= e($day['date']->format('Y-m-d')); ?>"
                    <?= attributes([
                      'checked'  => $first_free !== null && $first_free->format('Y-m-d') === $day['date']->format('Y-m-d'),
                      'disabled' => !$is_open,
                    ]); ?>
                  >
                  <span class="hero-day-name text-hint" aria-hidden="true"><?= e($day['date']->format('D')); ?></span>
                  <span class="<?= e('hero-day-date ' . ($is_open ? 'text-card-title' : 'text-hint')); ?>" aria-hidden="true"><?= e($is_open ? $day['date']->format('j') : ($day['slots'] === [] ? 'Closed' : 'Full')); ?></span>
                  <span class="hero-day-full sr-only"><?= e($day['date']->format('l, F j') . ($is_open ? '' : ($day['slots'] === [] ? ', closed' : ', full'))); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="hero-times lg:col-span-4">
            <?php foreach ($booking_days as $index => $day): ?>
              <fieldset class="<?= e('hero-slots hidden min-w-0 ' . $slot_shows[$index] . ' js-hero-booking-slots'); ?>">
                <legend class="hero-slots-title mb-related text-label text-strong">Time on <?= e($day['date']->format('l')); ?></legend>
                <div class="hero-slots-list grid grid-cols-2 gap-1.5 min-[22.5rem]:grid-cols-4">
                  <?php foreach ($day['slots'] as $slot): ?>
                    <label class="<?= e('hero-slot ' . $choice_classes); ?>">
                      <input
                        class="<?= e('hero-slot-input ' . $input_classes . ' js-hero-booking-slot'); ?>"
                        type="radio"
                        name="hero_time"
                        value="<?= e($slot['at']->format('Y-m-d\TH:i')); ?>"
                        <?= attributes([
                          'checked'    => $slot['at'] == $first_free,
                          'disabled'   => $slot['is_full'],
                          'data-time'  => $slot['at']->format('H:i'),
                          'data-short' => $slot['at']->format('D, g:i a'),
                          'data-long'  => $slot['at']->format('l, F j \a\t g:i a'),
                        ]); ?>
                      >
                      <span class="<?= e('hero-slot-time font-semibold whitespace-nowrap ' . ($slot['is_full'] ? 'line-through' : '')); ?>"><?= e($slot['at']->format('g:i a')); ?></span>
                      <span class="hero-slot-state text-hint"><?= $slot['is_full'] ? 'Full' : 'Free'; ?></span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </fieldset>
            <?php endforeach; ?>
          </div>
          <?php component('button', [
            'label' => $first_free !== null ? 'Book ' . $first_free->format('D, g:i a') : 'Book a Visit',
            'type'  => 'submit',
            'size'  => 'lg',
            'class' => 'hero-button w-full lg:col-span-3 lg:h-16 js-hero-booking-submit',
          ]); ?>
        </div>
        <?php // Choosing a day can change the time, so screen readers hear the result. ?>
        <p class="hero-booking-status sr-only js-hero-booking-status" role="status"></p>
        <?php component('form', ['content' => ob_get_clean(), 'class' => 'hero-form group/booking col-start-1 row-start-1 min-w-0 js-hero-booking-form']); ?>
        <div class="hero-done z-1 col-start-1 row-start-1 flex flex-wrap items-center justify-between gap-item rounded-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-4 max-sm:content-center js-hero-booking-done" tabindex="-1" hidden>
          <div class="hero-done-main flex items-start gap-inset">
            <?php component('icon', ['name' => 'circle-check', 'class' => 'hero-done-icon mt-1 shrink-0 text-success']); ?>
            <div class="hero-done-text grid gap-tight">
              <p class="hero-done-title text-content-title text-strong">See you <span class="hero-done-when js-hero-booking-when"></span></p>
              <p class="hero-done-detail"><?= e($booking['place']); ?></p>
            </div>
          </div>
          <?php component('button', ['label' => 'Change Visit', 'variant' => 'secondary', 'size' => 'lg', 'class' => 'hero-button max-sm:w-full js-hero-booking-change']); ?>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($view === 'stages'): ?>
  <?php
  // The chosen input runs the whole view with CSS, so it needs no JavaScript. Tailwind needs each class in full.
  // A picture stays visible under the later ones, so they fade over it without a flash.
  $picture_shows = [
    '',
    'opacity-0 group-has-[.hero-stage:nth-child(n+2)_:checked]/stages:opacity-100',
    'opacity-0 group-has-[.hero-stage:nth-child(n+3)_:checked]/stages:opacity-100',
    'opacity-0 group-has-[.hero-stage:nth-child(n+4)_:checked]/stages:opacity-100',
  ];
  $detail_shows  = [
    'group-has-[.hero-stage:nth-child(1)_:checked]/stages:visible group-has-[.hero-stage:nth-child(1)_:checked]/stages:opacity-100',
    'group-has-[.hero-stage:nth-child(2)_:checked]/stages:visible group-has-[.hero-stage:nth-child(2)_:checked]/stages:opacity-100',
    'group-has-[.hero-stage:nth-child(3)_:checked]/stages:visible group-has-[.hero-stage:nth-child(3)_:checked]/stages:opacity-100',
    'group-has-[.hero-stage:nth-child(4)_:checked]/stages:visible group-has-[.hero-stage:nth-child(4)_:checked]/stages:opacity-100',
  ];
  $line_grows    = [
    'group-has-[.hero-stage:nth-child(2)_:checked]/stages:scale-x-[0.3333]',
    'group-has-[.hero-stage:nth-child(3)_:checked]/stages:scale-x-[0.6667]',
    'group-has-[.hero-stage:nth-child(4)_:checked]/stages:scale-x-100',
  ];
  ?>
  <section
    class="<?= e($section_class . ' group/stages isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip'); ?>"
    id="hero"
    style="<?= e('background-color: ' . $stages['wall'] . '; --hero-accent: ' . $stages['accent']); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="hero-scene relative flex grow flex-col">
      <div class="<?= e('hero-main mx-auto flex w-full max-w-wide flex-col justify-center px-gutter pt-24 lg:grow lg:pb-44 ' . $enter); ?>">
        <div class="hero-content grid justify-items-start gap-item lg:max-w-[44%] lg:gap-group">
          <div class="hero-text grid gap-item">
            <h2 class="<?= e($title_classes . ' text-strong'); ?>" id="hero-title">
              <?= e($hero['title'][0]); ?><span class="hero-title-accent text-(--hero-accent)"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
            </h2>
            <p class="hero-lead max-w-narrow text-xl text-pretty text-strong"><?= e($hero['text']); ?></p>
          </div>
          <div class="hero-actions flex flex-wrap items-center gap-x-group gap-y-item">
            <?php component('button', $hero['action'] + ['size' => 'lg', 'variant' => 'dark', 'class' => 'hero-button']); ?>
            <p class="hero-promise flex items-center gap-related font-medium text-strong">
              <?php component('icon', ['name' => 'star', 'class' => 'hero-promise-icon fill-current']); ?>
              <?= e($hero['proof']); ?>
            </p>
          </div>
        </div>
      </div>
      <?php // Behind the text from lg. On a phone the room comes after the text, and its top fades into the wall color. There
            // the pictures are taller than their box, so the furniture is larger. ?>
      <div class="hero-media relative -z-10 min-h-52 grow overflow-hidden max-lg:mask-t-from-75% lg:absolute lg:inset-0">
        <?php // The details below describe the pictures, because only the chosen one should be read. ?>
        <?php foreach ($stages['items'] as $index => $stage): ?>
          <img
            class="<?= e(class_names(
              'hero-picture absolute inset-x-0 bottom-0 h-[130%] w-full object-cover object-[92%_85%] transition-opacity duration-slow ease-enter',
              'motion-reduce:transition-none lg:h-full lg:object-[50%_80%]',
              $picture_shows[$index]
            )); ?>"
            src="<?= e(asset($stage['picture'])); ?>"
            alt=""
            width="2400"
            height="1350"
            <?= attributes(['fetchpriority' => $index === $stages['start'] - 1 ? 'high' : '']); ?>
          >
        <?php endforeach; ?>
      </div>
    </div>
    <div class="hero-strip bg-surface">
      <div class="hero-strip-inner mx-auto grid max-w-wide gap-item px-gutter py-container lg:grid-cols-12 lg:items-center lg:gap-section lg:py-group">
        <fieldset class="hero-stages min-w-0 lg:col-span-7">
          <legend class="hero-stages-title sr-only">Choose a day of the work</legend>
          <div class="hero-stages-list relative grid grid-cols-4">
            <?php // The line runs from the first dot to the last, and fills up to the chosen day. ?>
            <div class="hero-stages-line absolute inset-x-[12.5%] top-[1.375rem] h-0.5 bg-track forced-colors:bg-[CanvasText]"></div>
            <div class="<?= e(class_names(
              'hero-stages-progress absolute inset-x-[12.5%] top-[1.375rem] h-0.5 origin-left scale-x-0 bg-(--hero-accent)',
              'transition-transform duration-slow ease-enter motion-reduce:transition-none',
              ...$line_grows
            )); ?>"></div>
            <div class="hero-stages-items contents">
              <?php foreach ($stages['items'] as $index => $stage): ?>
                <label class="hero-stage group/stage relative grid cursor-pointer justify-items-center rounded-control pb-related text-center outline-ring has-focus-visible:outline-2">
                  <input
                    class="hero-stage-input peer absolute inset-0 size-full cursor-pointer appearance-none outline-none"
                    type="radio"
                    name="hero_stage"
                    value="<?= e((string) ($index + 1)); ?>"
                    aria-describedby="hero-stage-<?= e((string) ($index + 1)); ?>"
                    <?= attributes(['checked' => $index === $stages['start'] - 1]); ?>
                  >
                  <span class="hero-stage-mark grid size-11 place-items-center">
                    <span class="hero-stage-dot size-4 rounded-full border-2 border-control bg-surface transition-[scale,background-color,border-color] duration-fast group-hover/stage:border-(--hero-accent) group-has-[~_.hero-stage_:checked]/stage:border-(--hero-accent) group-has-[~_.hero-stage_:checked]/stage:bg-(--hero-accent) group-has-checked/stage:scale-150 group-has-checked/stage:border-(--hero-accent) group-has-checked/stage:bg-(--hero-accent) motion-reduce:transition-none forced-colors:group-has-checked/stage:bg-[Highlight]"></span>
                  </span>
                  <span class="hero-stage-day text-card-title text-strong"><?= e($stage['day']); ?></span>
                  <span class="hero-stage-name group-has-checked/stage:font-medium group-has-checked/stage:text-strong"><?= e($stage['name']); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </fieldset>
        <?php // All details share one cell, so the strip keeps its height. ?>
        <div class="hero-details grid border-t border-border pt-item lg:col-span-5 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-section">
          <?php foreach ($stages['items'] as $index => $stage): ?>
            <div
              class="<?= e('hero-detail invisible col-start-1 row-start-1 flex items-start justify-between gap-group opacity-0 transition-opacity duration-slow motion-reduce:transition-none ' . $detail_shows[$index]); ?>"
              id="hero-stage-<?= e((string) ($index + 1)); ?>"
            >
              <div class="hero-detail-text grid gap-tight">
                <p class="hero-detail-title text-content-title text-strong"><?= e($stage['title']); ?></p>
                <p class="hero-detail-body text-pretty"><?= e($stage['text']); ?></p>
                <p class="hero-detail-picture sr-only"><?= e($stage['alt']); ?></p>
              </div>
              <p class="hero-detail-pay grid shrink-0 text-right">
                <span class="hero-detail-pay-label text-hint text-muted">To pay</span>
                <span class="hero-detail-pay-value text-content-title text-strong tabular-nums"><?= e($stage['pay']); ?></span>
              </p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

<?php elseif ($view === 'lead-form'): ?>
  <?php
  $get_price = function (string $piece, string $wood, int $width) use ($lead): string {
    $price = ($lead['pieces'][$piece]['base'] + $lead['pieces'][$piece]['metre'] * $width / 100) * $lead['woods'][$wood]['rate'];

    return '$' . number_format(round($price / 10) * 10);
  };
  $start     = $lead['start'];
  $pieces    = [];
  foreach ($lead['pieces'] as $key => $piece) {
    $pieces[$key] = [
      'label'       => $piece['label'],
      'description' => 'From ' . $get_price($key, array_key_first($lead['woods']), $lead['width']['min']),
    ];
  }

  // A tape measure: marks along the lower edge, on yellow.
  $tape_yellow = '#f4c542';
  $title_tape  = 'background: repeating-linear-gradient(to right, #27272a 0 2px, transparent 2px 0.2em) 0 100% / 100% 0.11em no-repeat, '
    . 'linear-gradient(' . $tape_yellow . ', ' . $tape_yellow . ') 0 100% / 100% 0.24em no-repeat';
  $blade_marks = 'background: repeating-linear-gradient(to right, #27272a 0 1px, transparent 1px calc(100% / 30)) 0 100% / 100% 0.5rem no-repeat, '
    . 'repeating-linear-gradient(to right, #27272a 0 1px, transparent 1px calc(100% / 6)) 0 100% / 100% 100% no-repeat';
  ?>
  <section
    class="<?= e($section_class . ' isolate flex min-h-[min(60rem,100svh)] flex-col bg-surface lg:grid lg:grid-cols-2 js-hero-lead'); ?>"
    id="hero"
    data-prices="<?= e(json_encode(['pieces' => $lead['pieces'], 'woods' => $lead['woods']])); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete this line and put your own before the section. ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="hero-scene relative isolate flex grow flex-col overflow-hidden" style="background-color: <?= e($lead['wall']); ?>">
      <div class="<?= e('hero-main mx-auto grid w-full gap-inset px-gutter pt-20 lg:mr-0 lg:max-w-[40rem] lg:gap-item lg:pt-24 ' . $enter); ?>">
        <h2 class="<?= e($title_classes . ' text-strong lg:text-[clamp(3rem,5vw,4.5rem)]'); ?>" id="hero-title">
          <?= e($hero['title'][0]); ?><span class="hero-title-tape inline-block pb-[0.2em] leading-none whitespace-nowrap" style="<?= e($title_tape); ?>"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
        </h2>
        <p class="hero-lead max-w-narrow text-xl text-pretty text-strong"><?= e($hero['text']); ?></p>
      </div>
      <?php // On a phone only the hands and the tape measure show. From lg the whole picture stands behind the text. ?>
      <div class="hero-media relative -z-10 min-h-32 grow max-lg:mask-t-from-75% lg:absolute lg:inset-0">
        <img
          class="hero-picture absolute inset-0 size-full object-cover object-[50%_92%] lg:object-[50%_65%]"
          src="<?= e(asset($lead['picture'])); ?>"
          alt="<?= e($lead['alt']); ?>"
          width="1600"
          height="2000"
          fetchpriority="high"
        >
      </div>
    </div>
    <div
      class="<?= e('hero-panel mx-auto grid w-full content-start gap-group px-gutter py-container delay-100 sm:max-w-[40rem] lg:mx-0 lg:pt-[max(6rem,17svh)] lg:pb-section lg:pl-section ' . $enter); ?>"
      style="<?= e('--color-primary: ' . $lead['accent'] . '; --color-primary-hover: color-mix(in oklab, ' . $lead['accent'] . ' 88%, black); --color-primary-pressed: color-mix(in oklab, ' . $lead['accent'] . ' 76%, black); --color-checked: color-mix(in oklab, ' . $lead['accent'] . ' 8%, white); --color-ring: ' . $lead['accent'] . '; --color-ring-soft: color-mix(in oklab, ' . $lead['accent'] . ' 35%, white)'); ?>"
    >
      <?php // The price follows every answer. Without JavaScript it could not, so it is hidden. ?>
      <div class="hero-price grid gap-tight noscript:hidden">
        <div class="hero-price-main flex flex-wrap items-baseline justify-between gap-x-item">
          <p class="hero-price-piece text-group-title text-strong js-hero-lead-piece"><?= e($lead['pieces'][$start['piece']]['label'] . ', ' . strtolower($lead['woods'][$start['wood']]['label']) . ', ' . $start['width'] . ' cm'); ?></p>
          <p class="hero-price-value text-4xl font-semibold tracking-tight text-strong tabular-nums lg:text-5xl"><span class="hero-price-about text-xl font-normal tracking-normal text-body">about</span> <span class="hero-price-number js-hero-lead-price"><?= e($get_price($start['piece'], $start['wood'], $start['width'])); ?></span></p>
        </div>
        <p class="hero-price-promise text-muted"><?= e($lead['promise']); ?></p>
        <p class="hero-price-status sr-only js-hero-lead-status" role="status"></p>
      </div>
      <?php // The form and the answer share one cell, so the panel keeps its height. ?>
      <div class="hero-lead-form grid border-t border-border pt-item lg:pt-group">
        <?php ob_start(); ?>
        <?php component('radio', [
          'legend'  => 'What should we build?',
          'name'    => 'hero_piece',
          'options' => $pieces,
          'value'   => $start['piece'],
          'variant' => 'card',
          'class'   => 'hero-pieces [&_.radio-options]:grid-cols-2 [&_.radio-label]:p-inset lg:[&_.radio-label]:p-container',
        ]); ?>
        <?php $step_piece = ob_get_clean(); ?>
        <?php ob_start(); ?>
        <div class="hero-size grid gap-group">
          <div class="hero-width grid gap-related">
            <?php component('slider', [
              'label' => 'Width',
              'name'  => 'hero_width',
              'value' => $start['width'],
              'unit'  => ' cm',
              'class' => 'hero-width-slider',
            ] + $lead['width']); ?>
            <?php // The blade shows 3 meters when it is all the way out. hero.js sets --hero-width. ?>
            <div class="hero-tape @container h-10 overflow-hidden rounded-item bg-muted noscript:hidden" style="--hero-width: <?= e((string) $start['width']); ?>" aria-hidden="true">
              <div class="hero-tape-blade relative h-full w-[calc(var(--hero-width)/300*100%)] overflow-hidden border-r-4 border-zinc-500 forced-color-adjust-none js-hero-lead-blade" style="background-color: <?= e($tape_yellow); ?>">
                <div class="hero-tape-marks relative h-full w-[100cqw]" style="<?= e($blade_marks); ?>">
                  <?php foreach ([50, 100, 150, 200, 250, 300] as $mark): ?>
                    <span class="hero-tape-mark absolute top-1 -translate-x-full pr-1 text-sm font-semibold text-zinc-900 tabular-nums" style="left: <?= e(round($mark / 3, 2) . '%'); ?>"><?= e((string) $mark); ?></span>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
          <?php component('radio', [
            'legend'  => 'Wood',
            'name'    => 'hero_wood',
            'options' => array_map(fn (array $wood): string => $wood['label'], $lead['woods']),
            'value'   => $start['wood'],
            'variant' => 'segmented',
            'class'   => 'hero-woods',
          ]); ?>
        </div>
        <?php $step_size = ob_get_clean(); ?>
        <?php ob_start(); ?>
        <div class="hero-contact grid gap-item">
          <?php component('input', [
            'label'      => 'Your name',
            'name'       => 'hero_name',
            'required'   => true,
            'class'      => 'hero-field',
            'attributes' => ['autocomplete' => 'name', 'data-error' => 'Enter your name.'],
          ]); ?>
          <?php component('input', [
            'label'      => 'Email',
            'name'       => 'hero_email',
            'type'       => 'email',
            'hint'       => 'For this price only. No newsletter.',
            'required'   => true,
            'class'      => 'hero-field',
            'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address, such as name@example.com.'],
          ]); ?>
        </div>
        <?php $step_contact = ob_get_clean(); ?>
        <?php ob_start(); ?>
        <?php component('stepper', [
          'label'        => 'Steps to your price',
          'variant'      => 'segmented',
          'submit_label' => 'Send Me This Price',
          'steps'        => [
            ['label' => 'Piece', 'content' => $step_piece],
            ['label' => 'Size and wood', 'content' => $step_size],
            ['label' => 'Contact', 'content' => $step_contact],
          ],
          'class'        => 'hero-stepper [&_.stepper-panels]:mt-item [&_.stepper-actions>button]:h-control-lg [&_.stepper-actions>button]:grow',
        ]); ?>
        <?php component('form', ['content' => ob_get_clean(), 'class' => 'hero-form col-start-1 row-start-1 min-w-0 content-start gap-item js-hero-lead-form']); ?>
        <div class="hero-done col-start-1 row-start-1 grid justify-items-start gap-item self-start rounded-container bg-muted p-container outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-hero-lead-done" tabindex="-1" hidden>
          <?php component('icon', ['name' => 'circle-check', 'size' => 'lg', 'class' => 'hero-done-icon text-success']); ?>
          <div class="hero-done-text grid gap-tight">
            <p class="hero-done-title text-content-title text-strong">Thank you, <span class="hero-done-name js-hero-lead-name"></span></p>
            <p class="hero-done-detail wrap-anywhere">We hold this price for 30 days. It is on its way to <span class="hero-done-email font-medium text-strong js-hero-lead-email"></span>, with three days to choose from for the visit.</p>
          </div>
          <?php component('button', ['label' => 'Change My Answers', 'variant' => 'secondary', 'size' => 'lg', 'class' => 'hero-button js-hero-lead-change']); ?>
        </div>
      </div>
      <p class="hero-promise flex items-center gap-related font-medium text-strong">
        <?php component('icon', ['name' => 'star', 'class' => 'hero-promise-icon fill-current']); ?>
        <?= e($hero['proof']); ?>
      </p>
    </div>
  </section>

<?php elseif ($view === 'finder'): ?>
  <section
    class="<?= e($section_class . ' isolate flex min-h-[min(60rem,100svh)] flex-col overflow-clip bg-(--hero-wall) text-white/85 transition-colors duration-slow [--color-ring:var(--text-color-on-ink)] motion-reduce:transition-none js-hero-finder'); ?>"
    id="hero"
    style="--hero-wall: <?= e($finder['products'][0]['wall']); ?>"
    data-loved="<?= e($finder['loved']); ?>"
    aria-labelledby="hero-title"
  >
    <?php // Sample navigation for this preview. Delete these two lines and put your own before the section. ?>
    <?php $bar_tone = 'dark'; ?>
    <?php include __DIR__ . '/_hero-bar.php'; ?>
    <div class="<?= e('hero-main mx-auto grid w-full max-w-wide grid-cols-1 justify-items-center gap-item px-gutter pt-24 text-center lg:gap-group ' . $enter); ?>">
      <div class="hero-text grid justify-items-center gap-inset">
        <h2 class="<?= e($title_classes . ' text-on-ink'); ?>" id="hero-title">
          <?= e($hero['title'][0]); ?><span class="hero-title-accent whitespace-nowrap text-[#f6d3a8]"><?= e($hero['title'][1]); ?></span><?= e($hero['title'][2]); ?>
        </h2>
        <p class="hero-lead max-w-medium text-lg text-pretty lg:text-xl"><?= e($hero['text']); ?></p>
      </div>
      <div class="hero-search grid w-full max-w-[36rem] grid-cols-1 gap-item">
        <?php // Larger than an input group, because it is the main action of the page. ?>
        <form
          class="hero-search-form flex h-16 items-center gap-related rounded-container-lg bg-surface pr-related pl-container text-strong shadow-popover outline-ring has-[input:focus-visible]:outline-2 has-[input:focus-visible]:outline-offset-4 js-hero-finder-form"
          role="search"
          <?= attributes(['action' => $finder['action']]); ?>
        >
          <?php component('icon', ['name' => 'search', 'class' => 'hero-search-icon shrink-0 text-body']); ?>
          <label class="hero-search-label sr-only" for="hero-search">Search the shop</label>
          <input
            class="hero-search-input h-full min-w-0 flex-1 bg-transparent text-xl outline-none placeholder:text-muted js-hero-finder-input"
            id="hero-search"
            type="search"
            name="q"
            placeholder="Lamp, stool"
            autocomplete="off"
            enterkeyhint="search"
          >
          <?php component('button', ['label' => 'Search', 'type' => 'submit', 'variant' => 'dark', 'size' => 'lg', 'class' => 'hero-button']); ?>
        </form>
        <ul class="hero-suggestions flex flex-wrap justify-center gap-related noscript:hidden" role="list" aria-label="Suggestions">
          <?php foreach ($finder['suggestions'] as $suggestion): ?>
            <li class="hero-suggestion">
              <button
                class="hero-suggestion-button h-control-md cursor-pointer rounded-control border border-white/40 px-control-x-md font-medium text-on-ink outline-ring transition-colors duration-fast hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-2 aria-pressed:border-white aria-pressed:bg-white aria-pressed:text-strong motion-reduce:transition-none pointer-coarse:h-control-lg js-hero-finder-suggestion"
                type="button"
                aria-pressed="false"
              ><?= e($suggestion); ?></button>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <p class="hero-shelf-title font-medium text-on-ink js-hero-finder-count" aria-hidden="true"><?= e($finder['loved']); ?></p>
      <p class="hero-shelf-status sr-only js-hero-finder-status" role="status"></p>
    </div>
    <?php // --shelf is the height above the board. The names and prices are on the board. ?>
    <div class="<?= e('hero-shelf relative mt-auto w-full delay-100 [--shelf:9.5rem] sm:[--shelf:13rem] lg:[--shelf:min(32svh,19rem)] ' . $enter); ?>">
      <div class="hero-shelf-board absolute inset-x-0 top-(--shelf) bottom-0 -z-10 border-t border-white/25 bg-black/25"></div>
      <ul class="hero-products mx-auto flex max-w-page justify-center px-related pb-group lg:pb-section js-hero-finder-products" role="list" aria-label="Products">
        <?php foreach ($finder['products'] as $index => $product): ?>
          <li
            class="hero-product w-1/3 max-w-72 shrink-0 js-hero-finder-product"
            data-search="<?= e($product['name']); ?>"
            data-keywords="<?= e($product['keywords']); ?>"
            data-wall="<?= e($product['wall']); ?>"
            <?= attributes(['hidden' => $index > 2]); ?>
          >
            <a class="hero-product-link group/product grid rounded-container text-center outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2" href="#hero">
              <span class="hero-product-media pointer-events-none relative block h-(--shelf)">
                <img
                  class="hero-product-picture absolute left-1/2 w-auto max-w-none -translate-x-1/2 transition-[translate] duration-normal group-hover/product:-translate-y-2 motion-reduce:transition-none"
                  style="<?= e('height: ' . $product['scale'] * 100 . '%; bottom: ' . round(($product['lift'] ?? -2) - $product['scale'] * (100 - $product['floor']), 1) . '%'); ?>"
                  src="<?= e(asset('samples/homeware/' . $product['image'] . '.webp')); ?>"
                  alt=""
                  width="<?= $product['image'] === 'wall-shelves' ? '1536' : '1200'; ?>"
                  height="<?= $product['image'] === 'wall-shelves' ? '1024' : '1200'; ?>"
                  <?= attributes(['loading' => $index > 2 ? 'lazy' : '']); ?>
                >
              </span>
              <span class="hero-product-text grid gap-tight px-tight pt-item">
                <span class="hero-product-name text-card-title text-balance text-on-ink group-hover/product:underline group-hover/product:underline-offset-4"><?= e($product['name']); ?></span>
                <span class="hero-product-detail max-sm:hidden"><?= e($product['detail']); ?></span>
                <span class="hero-product-price font-semibold text-on-ink tabular-nums"><?= e($product['price']); ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php endif; ?>
