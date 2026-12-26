<?php
$text_values = token_values();
$typography  = require APP_ROOT . '/pages/docs/partials/typography.php';
$weights     = $typography['weights'];
$text_roles  = $typography['roles'];

$families = [
  'font-sans' => ['Hanken Grotesk', 'All interface and page text. Falls back to the system font.'],
  'font-mono' => ['Menlo', 'Code, token names and reference numbers. Falls back to the system mono font.'],
];

// Text colors for each surface: surface => [surface classes, main text class, supporting text class, metadata class].
$text_colors = [
  'background' => ['bg-background', 'text-strong', 'text-body', 'text-muted'],
  'surface'    => ['bg-surface', 'text-strong', 'text-body', 'text-muted'],
  'muted'      => ['bg-muted', 'text-strong', 'text-body', ''],
  'mist'       => ['bg-mist', 'text-strong', 'text-body', ''],
  'ink'        => ['bg-ink', 'text-on-ink', 'text-on-ink-body', ''],
  'primary'    => ['bg-primary', 'text-on-primary', '', ''],
  'inverse'    => ['bg-inverse', 'text-on-inverse', '', ''],
  'danger'     => ['bg-danger', 'text-on-danger', '', ''],
];

$status_text_colors = [
  'info-subtle'    => 'bg-info-subtle text-info',
  'success-subtle' => 'bg-success-subtle text-success',
  'warning-subtle' => 'bg-warning-subtle text-warning',
  'danger-subtle'  => 'bg-danger-subtle text-danger',
];

// Full class names, so Tailwind can find them.
$type_sizes = [
  'xs'   => 'text-xs',
  'sm'   => 'text-sm',
  'base' => 'text-base',
  'lg'   => 'text-lg',
  'xl'   => 'text-xl',
  '2xl'  => 'text-2xl',
  '3xl'  => 'text-3xl',
  '4xl'  => 'text-4xl',
  '5xl'  => 'text-5xl',
  '6xl'  => 'text-6xl',
  '7xl'  => 'text-7xl',
  '8xl'  => 'text-8xl',
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Families</h2>
  <p class="docs-section-description mt-tight text-body">The sans font loads from Google Fonts. The mono font is hosted with the site, and scaled to 90% so both look the same size.</p>
  <ul class="mt-item divide-y divide-border">
    <?php foreach ($families as $family_class => [$family, $usage]): ?>
      <li class="py-row-y-lg">
        <p class="text-2xl <?= e($family_class); ?>"><?= e($family); ?></p>
        <p class="font-mono text-sm font-medium text-strong"><?= e($family_class); ?></p>
        <p class="text-body"><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Weights</h2>
  <p class="docs-section-description mt-tight text-body">Use three weights only.</p>
  <ul class="mt-item divide-y divide-border">
    <?php foreach ($weights as $weight_class => [$weight, $usage]): ?>
      <li class="py-row-y-lg">
        <p class="text-lg <?= e($weight_class); ?>">Plan your next meeting</p>
        <p class="font-mono text-sm"><?= e($weight_class); ?> <span class="text-body"><?= e($weight); ?></span></p>
        <p class="text-body"><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Scale</h2>
  <p class="docs-section-description mt-tight text-body">Font size / line height. Body text is text-base. Every line height is a multiple of 4px.</p>
  <ul class="mt-item grid gap-item">
    <?php foreach ($type_sizes as $name => $size_class): ?>
      <li>
        <p class="font-mono text-sm text-body"><?= e($size_class); ?> (<?= e($text_values['--text-' . $name] . ' / ' . $text_values['--text-' . $name . '--line-height']); ?>)</p>
        <p class="wrap-anywhere <?= e($size_class); ?>">Plan your next meeting</p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Color</h2>
  <p class="docs-section-description mt-tight text-body">
    The surface decides the text color. Background and surface have three levels, muted, mist and ink have two, and the others have one.
  </p>
  <ul class="docs-text-colors mt-item grid gap-item sm:grid-cols-2">
    <?php foreach ($text_colors as $surface => [$surface_class, $main_class, $supporting_class, $subtle_class]): ?>
      <li class="rounded-container border border-border p-container <?= e($surface_class . ' ' . $main_class); ?>">
        <p class="font-medium">On <?= e($surface); ?></p>
        <p class="font-mono text-sm"><?= e($main_class); ?></p>
        <?php if ($supporting_class !== ''): ?>
          <p class="font-mono text-sm <?= e($supporting_class); ?>"><?= e($supporting_class); ?></p>
        <?php endif; ?>
        <?php if ($subtle_class !== ''): ?>
          <p class="font-mono text-sm <?= e($subtle_class); ?>"><?= e($subtle_class); ?></p>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
    <?php foreach ($status_text_colors as $surface => $status_class): ?>
      <li class="rounded-container border border-border p-container <?= e($status_class); ?>">
        <p class="font-medium">On <?= e($surface); ?></p>
        <p class="font-mono text-sm">text-<?= e(str_replace('-subtle', '', $surface)); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Hierarchy</h2>
  <p class="docs-section-description mt-tight text-body">
    Choose a role, not a size. Between levels, change size first, then weight, then color.
    The role sets the look; the heading level (h1 to h6) follows the page outline.
  </p>
  <ul class="docs-text-roles mt-item divide-y divide-border">
    <?php foreach ($text_roles as $role => [$role_class, $usage]): ?>
      <li class="grid gap-x-item gap-y-tight py-row-y-lg sm:grid-cols-2">
        <p class="<?= e($role_class); ?>"><?= e($role); ?></p>
        <div class="min-w-0">
          <p class="font-mono text-sm wrap-break-word"><?= e($role_class); ?></p>
          <p class="text-body"><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Hierarchy in a layout</h2>
  <p class="docs-section-description mt-tight text-body">
    Titles get smaller as you move into a surface: page, section, card, group.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-background p-container">
    <div class="grid gap-tight">
      <p class="text-3xl font-semibold tracking-tight text-strong">Meetings</p>
      <p class="text-body">Page title and supporting text, on background</p>
    </div>
    <div class="grid gap-item">
      <p class="text-xl font-semibold text-strong">Today</p>
      <div class="grid gap-item rounded-container border border-border bg-surface p-container">
        <div class="grid gap-tight">
          <p class="text-lg font-semibold text-strong">Follow-up visit</p>
          <p class="text-body">Card title and supporting text, on surface</p>
        </div>
        <div class="grid gap-related">
          <p class="font-semibold text-strong">Details</p>
          <p>Body text sits under its group title.</p>
          <p class="text-sm text-body">Hint: bring your last report</p>
          <p class="text-sm text-muted">Metadata: updated 5 minutes ago</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Numbers</h2>
  <p class="docs-section-description mt-tight text-body">Add tabular-nums to times, prices and table columns so digits line up.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid grid-cols-2 gap-item bg-surface p-container">
    <div>
      <p class="text-sm text-body">Default</p>
      <p>11:11</p>
      <p>08:40</p>
    </div>
    <div class="tabular-nums">
      <p class="text-sm text-body">tabular-nums</p>
      <p>11:11</p>
      <p>08:40</p>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Links</h2>
  <p class="docs-section-description mt-tight text-body">
    Links use the text color and an underline. The underline gets thicker on hover, and focus uses the same outline as controls.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container">
    <p class="max-w-reading">
      Inside a sentence, a link is always underlined. Read more about the
      <?php component('link', ['label' => 'link component', 'href' => url('docs/components/link')]); ?>.
    </p>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Line length and tracking</h2>
  <p class="docs-section-description mt-tight text-body">Two details that keep text easy to read.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list">
    <li>Limit paragraphs to max-w-reading (672px).</li>
    <li>Use tracking-tight on page titles only. Everything else keeps the default.</li>
  </ul>
</section>
