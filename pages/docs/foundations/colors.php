<?php
// Class names are written in full so Tailwind can find them. Only this page uses palette classes directly.
$palettes = [
  'zinc' => [
    'usage'  => 'Surfaces, text and borders',
    'shades' => [
      50  => 'bg-zinc-50',
      100 => 'bg-zinc-100',
      200 => 'bg-zinc-200',
      300 => 'bg-zinc-300',
      400 => 'bg-zinc-400',
      500 => 'bg-zinc-500',
      600 => 'bg-zinc-600',
      700 => 'bg-zinc-700',
      800 => 'bg-zinc-800',
      900 => 'bg-zinc-900',
      950 => 'bg-zinc-950',
    ],
  ],
  'indigo' => [
    'usage'  => 'Accent: primary actions, checked controls and keyboard focus',
    'shades' => [
      50  => 'bg-indigo-50',
      100 => 'bg-indigo-100',
      200 => 'bg-indigo-200',
      300 => 'bg-indigo-300',
      400 => 'bg-indigo-400',
      500 => 'bg-indigo-500',
      600 => 'bg-indigo-600',
      700 => 'bg-indigo-700',
      800 => 'bg-indigo-800',
      900 => 'bg-indigo-900',
      950 => 'bg-indigo-950',
    ],
  ],
  'blue' => [
    'usage'  => 'Info',
    'shades' => [
      50  => 'bg-blue-50',
      100 => 'bg-blue-100',
      200 => 'bg-blue-200',
      300 => 'bg-blue-300',
      400 => 'bg-blue-400',
      500 => 'bg-blue-500',
      600 => 'bg-blue-600',
      700 => 'bg-blue-700',
      800 => 'bg-blue-800',
      900 => 'bg-blue-900',
      950 => 'bg-blue-950',
    ],
  ],
  'green' => [
    'usage'  => 'Success',
    'shades' => [
      50  => 'bg-green-50',
      100 => 'bg-green-100',
      200 => 'bg-green-200',
      300 => 'bg-green-300',
      400 => 'bg-green-400',
      500 => 'bg-green-500',
      600 => 'bg-green-600',
      700 => 'bg-green-700',
      800 => 'bg-green-800',
      900 => 'bg-green-900',
      950 => 'bg-green-950',
    ],
  ],
  'amber' => [
    'usage'  => 'Warning',
    'shades' => [
      50  => 'bg-amber-50',
      100 => 'bg-amber-100',
      200 => 'bg-amber-200',
      300 => 'bg-amber-300',
      400 => 'bg-amber-400',
      500 => 'bg-amber-500',
      600 => 'bg-amber-600',
      700 => 'bg-amber-700',
      800 => 'bg-amber-800',
      900 => 'bg-amber-900',
      950 => 'bg-amber-950',
    ],
  ],
  'red' => [
    'usage'  => 'Danger',
    'shades' => [
      50  => 'bg-red-50',
      100 => 'bg-red-100',
      200 => 'bg-red-200',
      300 => 'bg-red-300',
      400 => 'bg-red-400',
      500 => 'bg-red-500',
      600 => 'bg-red-600',
      700 => 'bg-red-700',
      800 => 'bg-red-800',
      900 => 'bg-red-900',
      950 => 'bg-red-950',
    ],
  ],
];

$text_tokens = [
  '--text-color-strong' => ['bg-(--text-color-strong)', 'Headings, titles, labels, text in inputs, selects and textareas, and other important text.'],
  '--text-color-body'   => ['bg-(--text-color-body)', 'Body text and descriptions.'],
  '--text-color-muted'  => ['bg-(--text-color-muted)', 'Hints, captions, metadata such as timestamps and counts, and placeholders.'],
];

$action_tokens = [
  'primary'                       => ['bg-primary', 'Main action on a page or section.'],
  'primary-hover'                 => ['bg-primary-hover', 'Primary action on hover.'],
  'primary-pressed'               => ['bg-primary-pressed', 'Primary action while pressed.'],
  '--text-color-on-primary'       => ['bg-(--text-color-on-primary)', 'Text on primary.'],
  '--text-color-on-primary-body'  => ['bg-(--text-color-on-primary-body)', 'Body text on primary.'],
  '--text-color-on-primary-muted' => ['bg-(--text-color-on-primary-muted)', 'Hints and metadata on primary.'],
];

// variant => recipe. Secondary, dark and ghost have no color of their own; they use shared roles.
$action_recipes = [
  'primary'   => 'bg-primary text-on-primary shadow-raised hover:bg-primary-hover active:bg-primary-pressed',
  'secondary' => 'border-border-overlay bg-surface bg-clip-padding text-strong shadow-raised hover:bg-hover active:bg-pressed',
  'dark'      => 'bg-inverse text-on-inverse shadow-raised hover:bg-inverse-hover active:bg-inverse-pressed',
  'ghost'     => 'bg-transparent text-strong hover:bg-hover active:bg-pressed',
  'danger'    => 'bg-danger text-on-danger shadow-raised hover:bg-danger-hover active:bg-danger-pressed',
];

$status_tokens = [
  'info'                          => ['bg-info', 'Updates that need no action.'],
  '--text-color-on-info'          => ['bg-(--text-color-on-info)', 'Titles and important text on a solid info fill.'],
  '--text-color-on-info-body'     => ['bg-(--text-color-on-info-body)', 'Body text on a solid info fill.'],
  '--text-color-on-info-muted'    => ['bg-(--text-color-on-info-muted)', 'Hints and metadata on a solid info fill.'],
  '--text-color-info-strong'      => ['bg-(--text-color-info-strong)', 'Titles and important text on info-subtle.'],
  '--text-color-info-muted'       => ['bg-(--text-color-info-muted)', 'Hints and metadata on info-subtle.'],
  'info-subtle'                   => ['bg-info-subtle', 'Background behind info text.'],
  'info-soft'                     => ['bg-info-soft', 'Fill of a small info label, such as a badge.'],
  'info-border'                   => ['bg-info-border', 'Outline around info-subtle.'],
  'success'                       => ['bg-success', 'Completed or confirmed.'],
  '--text-color-on-success'       => ['bg-(--text-color-on-success)', 'Titles and important text on a solid success fill.'],
  '--text-color-on-success-body'  => ['bg-(--text-color-on-success-body)', 'Body text on a solid success fill.'],
  '--text-color-on-success-muted' => ['bg-(--text-color-on-success-muted)', 'Hints and metadata on a solid success fill.'],
  '--text-color-success-strong'   => ['bg-(--text-color-success-strong)', 'Titles and important text on success-subtle.'],
  '--text-color-success-muted'    => ['bg-(--text-color-success-muted)', 'Extra details on success-subtle. Below 4.5:1, so only for text people can skip.'],
  'success-subtle'                => ['bg-success-subtle', 'Background behind success text.'],
  'success-soft'                  => ['bg-success-soft', 'Fill of a small success label, such as a badge.'],
  'success-border'                => ['bg-success-border', 'Outline around success-subtle.'],
  'warning'                       => ['bg-warning', 'Needs attention soon.'],
  '--text-color-on-warning'       => ['bg-(--text-color-on-warning)', 'Titles and important text on a solid warning fill.'],
  '--text-color-on-warning-body'  => ['bg-(--text-color-on-warning-body)', 'Body text on a solid warning fill.'],
  '--text-color-on-warning-muted' => ['bg-(--text-color-on-warning-muted)', 'Hints and metadata on a solid warning fill.'],
  '--text-color-warning-strong'   => ['bg-(--text-color-warning-strong)', 'Titles and important text on warning-subtle.'],
  '--text-color-warning-muted'    => ['bg-(--text-color-warning-muted)', 'Extra details on warning-subtle. Below 4.5:1, so only for text people can skip.'],
  'warning-subtle'                => ['bg-warning-subtle', 'Background behind warning text.'],
  'warning-soft'                  => ['bg-warning-soft', 'Fill of a small warning label, such as a badge.'],
  'warning-border'                => ['bg-warning-border', 'Outline around warning-subtle.'],
  'danger'                        => ['bg-danger', 'Errors and destructive actions.'],
  'danger-hover'                  => ['bg-danger-hover', 'Destructive button on hover.'],
  'danger-pressed'                => ['bg-danger-pressed', 'Destructive button while pressed.'],
  '--text-color-on-danger'        => ['bg-(--text-color-on-danger)', 'Titles, important text and button labels on danger.'],
  '--text-color-on-danger-body'   => ['bg-(--text-color-on-danger-body)', 'Body text on danger.'],
  '--text-color-on-danger-muted'  => ['bg-(--text-color-on-danger-muted)', 'Hints and metadata on danger.'],
  '--text-color-danger-strong'    => ['bg-(--text-color-danger-strong)', 'Titles and important text on danger-subtle.'],
  '--text-color-danger'          => ['bg-(--text-color-danger)', 'Error text, and body text on danger-subtle.'],
  '--text-color-danger-muted'     => ['bg-(--text-color-danger-muted)', 'Extra details on danger-subtle. Below 4.5:1, so only for text people can skip.'],
  'danger-subtle'                 => ['bg-danger-subtle', 'Background behind danger text.'],
  'danger-soft'                   => ['bg-danger-soft', 'Fill of a small danger label, such as a badge.'],
  'danger-border'                 => ['bg-danger-border', 'Outline around danger-subtle.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">How to use color</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Pick a token by its job. Each token points to one palette shade, so a rebrand happens in one file.</p>
  <dl class="docs-suffixes mt-item grid gap-related">
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">text-on-</dt>
      <dd>Text on a filled color, such as text-on-primary on bg-primary. Add -body or -muted for the lower levels.</dd>
    </div>
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">-hover</dt>
      <dd>The same color on hover.</dd>
    </div>
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">-pressed</dt>
      <dd>The same color while pressed.</dd>
    </div>
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">-subtle</dt>
      <dd>A light background for a status color.</dd>
    </div>
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">-soft</dt>
      <dd>One shade darker than subtle, so a small label without a border still shows its shape.</dd>
    </div>
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">-border</dt>
      <dd>The outline around a subtle background.</dd>
    </div>
  </dl>
  <p class="mt-item leading-content">
    Background, line and interaction colors have their own pages:
    <?php component('link', ['label' => 'Surfaces', 'href' => url('docs/foundations/surfaces')]); ?>,
    <?php component('link', ['label' => 'Borders', 'href' => url('docs/foundations/borders')]); ?> and
    <?php component('link', ['label' => 'States', 'href' => url('docs/foundations/states')]); ?>.
  </p>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Text</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Three levels: important text, body text, and hints or metadata. Most text is body text.</p>
  <div class="docs-sample mt-item grid gap-tight rounded-container border border-border bg-surface p-container">
    <p class="font-semibold text-strong">Follow-up visit</p>
    <p class="text-body">Bring your last report.</p>
    <p class="text-sm text-muted">Updated 5 minutes ago</p>
  </div>
  <?php $tokens = $text_tokens; ?>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Actions</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Primary uses the indigo accent, so the main action stands out from the zinc interface. Navigation, tabs and filters show the current item in neutral colors.</p>
  <ul class="docs-sample mt-item divide-y divide-border rounded-container border border-border bg-surface px-container">
    <?php foreach ($action_recipes as $action_variant => $recipe): ?>
      <li class="grid items-center gap-related py-row-y-lg sm:grid-cols-4">
        <div><?php component('button', ['label' => ucfirst($action_variant), 'variant' => $action_variant]); ?></div>
        <p class="min-w-0 font-mono text-sm wrap-break-word sm:col-span-3"><?= e($recipe); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php $tokens = $action_tokens; ?>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Status</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Always pair the color with a clear label.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-surface p-container sm:grid-cols-2">
    <?php component('alert', ['title' => 'Info', 'message' => 'The schedule changes next week.']); ?>
    <?php component('alert', ['title' => 'Success', 'message' => 'Changes saved.', 'variant' => 'success']); ?>
    <?php component('alert', ['title' => 'Warning', 'message' => 'Add a phone number.', 'variant' => 'warning']); ?>
    <?php component('alert', ['title' => 'Danger', 'message' => 'Changes not saved.', 'variant' => 'danger']); ?>
  </div>
  <?php $tokens = $status_tokens; ?>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Palette</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Six hues are in use. Zinc covers the interface, indigo is the accent, and the others show status.</p>
  <ul class="docs-palettes mt-item grid gap-group">
    <?php foreach ($palettes as $hue => $palette): ?>
      <li>
        <p><span class="font-mono text-sm font-medium text-strong"><?= e($hue); ?></span> <?= e($palette['usage']); ?></p>
        <ul class="docs-palette mt-related grid grid-cols-6 gap-related sm:grid-cols-11">
          <?php foreach ($palette['shades'] as $shade => $shade_class): ?>
            <li>
              <span class="block h-10 rounded-item border border-border <?= e($shade_class); ?>"></span>
              <span class="mt-tight block font-mono text-xs text-body"><?= e($shade); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
