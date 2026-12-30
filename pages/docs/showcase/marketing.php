<?php
/** Showcase scene: a public page. Its headings follow the public page sizes. Sample data only. */
$nav_items = [
  [
    'label' => 'Product',
    'items' => [
      ['label' => 'Planning', 'href' => '#marketing'],
      ['label' => 'Reports', 'href' => '#marketing'],
    ],
  ],
  ['label' => 'Pricing', 'href' => '#marketing'],
  ['label' => 'Contact', 'href' => '#marketing'],
];

$features = [
  ['icon' => 'list-checks', 'title' => 'Plan Together', 'text' => 'Put every task, date and owner in one shared list.'],
  ['icon' => 'message-square', 'title' => 'Talk in Context', 'text' => 'Keep each question beside the work it is about.'],
  ['icon' => 'shield-check', 'title' => 'Stay in Control', 'text' => 'Choose who can see, edit and share each project.'],
];

$comparison = [
  'before' => [
    'src'   => url('samples/landscape-1.svg'),
    'alt'   => 'Sample landscape in gray',
    'label' => 'Before',
    'class' => 'grayscale',
  ],
  'after'  => [
    'src'   => url('samples/landscape-1.svg'),
    'alt'   => 'The same landscape in indigo',
    'label' => 'After',
  ],
  'label'  => 'Divider between gray and indigo',
];
?>
<?php component('announcement', [
  'message'     => 'Version 2 is here, with faster reports.',
  'link'        => ['label' => 'See what is new', 'href' => '#marketing'],
  'label'       => 'Sample announcement',
  'dismissible' => true,
]); ?>
<div class="flex flex-wrap items-center justify-between gap-related px-container-lg py-row-y-md">
  <p class="text-lg font-semibold text-strong">Example</p>
  <?php component('nav-menu', ['id' => 'showcase-nav', 'label' => 'Sample site', 'items' => $nav_items]); ?>
  <?php component('button', ['label' => 'Log In', 'variant' => 'dark', 'shape' => 'pill']); ?>
</div>

<div class="grid items-center gap-section bg-mist px-container-lg py-page-y lg:grid-cols-2">
  <div class="grid justify-items-start gap-group">
    <h3 class="text-4xl font-semibold tracking-tight text-balance text-strong lg:text-5xl">Good Work Starts with a Clear Plan</h3>
    <p class="max-w-medium text-lg text-body">
      One place for your team to plan, talk and finish projects on time.
    </p>
    <div class="flex flex-wrap gap-related">
      <?php component('button', ['label' => 'Get Started', 'size' => 'lg', 'shape' => 'pill', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
      <?php component('button', ['label' => 'Book a Demo', 'size' => 'lg', 'shape' => 'pill', 'variant' => 'secondary']); ?>
    </div>
  </div>
  <?php component('comparison', $comparison); ?>
</div>

<ul class="grid gap-group px-container-lg py-page-y sm:grid-cols-3">
  <?php foreach ($features as $feature): ?>
    <li class="grid content-start gap-related">
      <?php component('icon', ['name' => $feature['icon'], 'class' => 'text-primary']); ?>
      <h4 class="text-lg font-semibold text-strong"><?= e($feature['title']); ?></h4>
      <p><?= e($feature['text']); ?></p>
    </li>
  <?php endforeach; ?>
</ul>

<div class="grid items-center gap-section bg-ink px-container-lg py-page-y text-on-ink lg:grid-cols-2">
  <?php component('video', [
    'src'    => url('samples/video.mp4'),
    'label'  => 'Sample video of a sun over hills',
    'poster' => url('samples/video-poster.svg'),
    'tracks' => [
      ['src' => url('samples/video-captions.vtt'), 'srclang' => 'en', 'label' => 'English'],
    ],
  ]); ?>
  <div class="grid justify-items-start gap-group">
    <h4 class="text-3xl font-semibold tracking-tight text-balance">See a project go from idea to done</h4>
    <p class="text-lg text-on-ink-body">A two-minute tour of planning, reports and sharing.</p>
    <?php component('button', ['label' => 'Start Free Trial', 'size' => 'lg', 'shape' => 'pill', 'variant' => 'secondary']); ?>
  </div>
</div>
