<?php
$text_values = token_values();
$typography  = require APP_ROOT . '/pages/docs/partials/typography.php';
$weights     = $typography['weights'];
$text_roles  = $typography['roles'];

// The names come from styles/tokens.css, so they always match the current fonts.
$families = [
  'font-sans' => [font_family_name('--font-sans'), 'All interface and page text. Falls back to Google Sans Flex, then Inter.'],
  'font-mono' => [font_family_name('--font-mono'), 'Code, token names and reference numbers. Falls back to the system mono font.'],
];

// Text colors for each surface: surface => [surface class, strong, base and muted text class].
$text_colors = [
  'background'     => ['bg-background', 'text-strong', 'text-body', 'text-muted'],
  'surface'        => ['bg-surface', 'text-strong', 'text-body', 'text-muted'],
  'muted'          => ['bg-muted', 'text-strong', 'text-body', 'text-muted'],
  'ink'            => ['bg-ink', 'text-on-ink', 'text-on-ink-body', 'text-on-ink-muted'],
  'inverse'        => ['bg-inverse', 'text-on-inverse', 'text-on-inverse-body', 'text-on-inverse-muted'],
  'primary'        => ['bg-primary', 'text-on-primary', 'text-on-primary-body', 'text-on-primary-muted'],
  'info'           => ['bg-info', 'text-on-info', 'text-on-info-body', 'text-on-info-muted'],
  'success'        => ['bg-success', 'text-on-success', 'text-on-success-body', 'text-on-success-muted'],
  'warning'        => ['bg-warning', 'text-on-warning', 'text-on-warning-body', 'text-on-warning-muted'],
  'danger'         => ['bg-danger', 'text-on-danger', 'text-on-danger-body', 'text-on-danger-muted'],
  'info-subtle'    => ['bg-info-subtle', 'text-info-strong', 'text-info', 'text-info-muted'],
  'success-subtle' => ['bg-success-subtle', 'text-success-strong', 'text-success', 'text-success-muted'],
  'warning-subtle' => ['bg-warning-subtle', 'text-warning-strong', 'text-warning', 'text-warning-muted'],
  'danger-subtle'  => ['bg-danger-subtle', 'text-danger-strong', 'text-danger', 'text-danger-muted'],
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
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Families</h2>
  <p class="docs-section-description mt-tight leading-content text-body">The current fonts, read from styles/tokens.css.</p>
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
  <p class="docs-section-description mt-tight leading-content text-body">Use three weights only.</p>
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
  <p class="docs-section-description mt-tight leading-content text-body">Font size / line height. Interface text is text-base at 14px / 20px. Content adds leading-content for 14px / 24px. Every line height is a multiple of 4px.</p>
  <ul class="mt-item grid gap-item">
    <?php foreach ($type_sizes as $name => $size_class): ?>
      <li>
        <p class="font-mono text-sm text-muted"><?= e($size_class); ?> (<?= e($text_values['--text-' . $name] . ' / ' . $text_values['--text-' . $name . '--line-height']); ?>)</p>
        <p class="wrap-anywhere <?= e($size_class); ?>">Plan your next meeting</p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Color</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The surface decides the text color, and every surface has three levels: strong, base and muted. On a color, all three use shades of that color.
    Levels are closer together on primary and danger, because lighter text would be too hard to read there.
    Muted on success-subtle, warning-subtle and danger-subtle is below 4.5:1, so use it only for text people can skip.
  </p>
  <ul class="docs-text-colors mt-item grid gap-item sm:grid-cols-2">
    <?php foreach ($text_colors as $surface => [$surface_class, $strong_class, $base_class, $muted_class]): ?>
      <li class="grid gap-tight rounded-container border border-border p-container <?= e($surface_class); ?>">
        <p class="font-medium <?= e($strong_class); ?>">On <?= e($surface); ?></p>
        <?php foreach (['strong' => $strong_class, 'base' => $base_class, 'muted' => $muted_class] as $level => $level_class): ?>
          <p class="flex flex-wrap justify-between gap-x-item <?= e($level_class); ?>">
            <span>Color <?= e($level); ?></span>
            <span class="font-mono text-sm leading-5"><?= e($level_class); ?></span>
          </p>
        <?php endforeach; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Hierarchy</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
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
  <p class="docs-section-description mt-tight leading-content text-body">
    Titles get smaller as you move into a surface: page, section, card, group.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-background p-container">
    <div class="grid gap-tight">
      <p class="text-3xl font-semibold tracking-tight text-strong">Meetings</p>
      <p class="text-body">Page title and interface text, on background</p>
    </div>
    <div class="grid gap-item">
      <p class="text-xl font-semibold text-strong">Today</p>
      <div class="grid gap-item rounded-container border border-border bg-surface p-container">
        <div class="grid gap-tight">
          <p class="text-lg font-semibold text-strong">Follow-up visit</p>
          <p class="text-body">Card title and interface text, on surface</p>
        </div>
        <div class="grid gap-related">
          <p class="font-semibold text-strong">Details</p>
          <p class="leading-content">Content sits under its group title, with more space between lines.</p>
          <p class="text-sm text-muted">Hint: updated 5 minutes ago</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Numbers</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Add tabular-nums to times, prices and table columns so digits line up.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid grid-cols-2 gap-item bg-surface p-container">
    <div>
      <p class="text-sm text-muted">Default</p>
      <p>11:11</p>
      <p>08:40</p>
    </div>
    <div class="tabular-nums">
      <p class="text-sm text-muted">tabular-nums</p>
      <p>11:11</p>
      <p>08:40</p>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Links</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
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
  <p class="docs-section-description mt-tight leading-content text-body">Two details that keep text easy to read.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Limit paragraphs to max-w-reading (672px).</li>
    <li>Use tracking-tight on page titles only. Everything else keeps the default.</li>
  </ul>
</section>
