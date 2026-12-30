<?php
/** Showcase scene: a public page. Its headings follow the public page sizes. Sample data only. */
$nav_items = [
  [
    'label' => 'Shop',
    'items' => [
      ['label' => 'Lighting', 'href' => '#marketing'],
      ['label' => 'Tableware', 'href' => '#marketing'],
    ],
  ],
  ['label' => 'Stores', 'href' => '#marketing'],
  ['label' => 'Contact', 'href' => '#marketing'],
];

$features = [
  ['icon' => 'shapes', 'title' => 'Simple Shapes', 'text' => 'Quiet forms that sit well beside what you already own.'],
  ['icon' => 'truck', 'title' => 'Careful Delivery', 'text' => 'Packed by hand and brought to your door in 2 to 4 days.'],
  ['icon' => 'shield-check', 'title' => 'Five-Year Promise', 'text' => 'If a part fails, we repair or replace it for free.'],
];

$comparison = [
  'before' => [
    'src'   => url('samples/homeware/empty-room.webp'),
    'alt'   => 'Empty white room with a window',
    'label' => 'Before',
  ],
  'after'  => [
    'src'   => url('samples/homeware/furnished-room.webp'),
    'alt'   => 'The same room with a sofa, a side table and a lamp',
    'label' => 'After',
  ],
  'label'  => 'Divider between the empty and furnished room',
];
?>
<?php component('announcement', [
  'message'     => 'The new lamp collection is here.',
  'link'        => ['label' => 'See the lamps', 'href' => '#marketing'],
  'label'       => 'Sample announcement',
  'dismissible' => true,
]); ?>
<div class="flex flex-wrap items-center justify-between gap-related px-container-lg py-row-y-md">
  <p class="text-lg font-semibold text-strong">Example</p>
  <?php component('nav-menu', ['id' => 'showcase-nav', 'label' => 'Sample site', 'items' => $nav_items]); ?>
  <?php component('button', ['label' => 'Log In', 'variant' => 'dark', 'shape' => 'pill']); ?>
</div>

<div class="grid items-center gap-section bg-background px-container-lg py-page-y lg:grid-cols-2">
  <div class="grid justify-items-start gap-group">
    <h3 class="text-4xl font-semibold tracking-tight text-balance text-strong lg:text-5xl">A Calm Room Starts with Less</h3>
    <p class="max-w-medium text-lg text-body">
      Simple furniture and lighting that make a room feel finished, not full.
    </p>
    <div class="flex flex-wrap gap-related">
      <?php component('button', ['label' => 'Shop Now', 'size' => 'lg', 'shape' => 'pill', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
      <?php component('button', ['label' => 'Find a Store', 'size' => 'lg', 'shape' => 'pill', 'variant' => 'secondary']); ?>
    </div>
  </div>
  <?php component('comparison', $comparison); ?>
</div>

<ul class="grid gap-group px-container-lg py-page-y sm:grid-cols-3">
  <?php foreach ($features as $feature): ?>
    <li class="grid content-start gap-related">
      <?php component('icon', ['name' => $feature['icon'], 'class' => 'text-strong']); ?>
      <h4 class="text-lg font-semibold text-strong"><?= e($feature['title']); ?></h4>
      <p class="leading-content"><?= e($feature['text']); ?></p>
    </li>
  <?php endforeach; ?>
</ul>

<div class="grid items-center gap-section bg-ink px-container-lg py-page-y text-on-ink lg:grid-cols-2">
  <?php component('video', [
    'src'    => url('samples/homeware/lamp-push-in.mp4'),
    'label'  => 'A table lamp turning on in a white room',
    'poster' => url('samples/homeware/furnished-room.webp'),
    'tracks' => [
      ['src' => url('samples/homeware/lamp-push-in.vtt'), 'srclang' => 'en', 'label' => 'English'],
    ],
  ]); ?>
  <div class="grid justify-items-start gap-group">
    <h4 class="text-3xl font-semibold tracking-tight text-balance">One lamp changes the whole room</h4>
    <p class="text-lg text-on-ink-body">Watch the Dome Table Lamp light up a quiet corner.</p>
    <?php component('button', ['label' => 'View the Lamp', 'size' => 'lg', 'shape' => 'pill', 'variant' => 'secondary']); ?>
  </div>
</div>
