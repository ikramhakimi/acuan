<?php
// Class names are written in full so Tailwind can find them. Only this page uses palette classes directly.
$palettes = [
  'zinc' => [
    'usage'  => 'Surfaces, text, borders and the neutral state',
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
  'primary' => [
    'usage'  => 'Accent: primary actions, checked controls and keyboard focus. Points to indigo',
    'shades' => [
      50  => 'bg-primary-50',
      100 => 'bg-primary-100',
      200 => 'bg-primary-200',
      300 => 'bg-primary-300',
      400 => 'bg-primary-400',
      500 => 'bg-primary-500',
      600 => 'bg-primary-600',
      700 => 'bg-primary-700',
      800 => 'bg-primary-800',
      900 => 'bg-primary-900',
      950 => 'bg-primary-950',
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
  'emerald' => [
    'usage'  => 'Success',
    'shades' => [
      50  => 'bg-emerald-50',
      100 => 'bg-emerald-100',
      200 => 'bg-emerald-200',
      300 => 'bg-emerald-300',
      400 => 'bg-emerald-400',
      500 => 'bg-emerald-500',
      600 => 'bg-emerald-600',
      700 => 'bg-emerald-700',
      800 => 'bg-emerald-800',
      900 => 'bg-emerald-900',
      950 => 'bg-emerald-950',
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
  'rose' => [
    'usage'  => 'Danger',
    'shades' => [
      50  => 'bg-rose-50',
      100 => 'bg-rose-100',
      200 => 'bg-rose-200',
      300 => 'bg-rose-300',
      400 => 'bg-rose-400',
      500 => 'bg-rose-500',
      600 => 'bg-rose-600',
      700 => 'bg-rose-700',
      800 => 'bg-rose-800',
      900 => 'bg-rose-900',
      950 => 'bg-rose-950',
    ],
  ],
  'orange' => [
    'usage'  => 'Caution',
    'shades' => [
      50  => 'bg-orange-50',
      100 => 'bg-orange-100',
      200 => 'bg-orange-200',
      300 => 'bg-orange-300',
      400 => 'bg-orange-400',
      500 => 'bg-orange-500',
      600 => 'bg-orange-600',
      700 => 'bg-orange-700',
      800 => 'bg-orange-800',
      900 => 'bg-orange-900',
      950 => 'bg-orange-950',
    ],
  ],
  'purple' => [
    'usage'  => 'Highlight',
    'shades' => [
      50  => 'bg-purple-50',
      100 => 'bg-purple-100',
      200 => 'bg-purple-200',
      300 => 'bg-purple-300',
      400 => 'bg-purple-400',
      500 => 'bg-purple-500',
      600 => 'bg-purple-600',
      700 => 'bg-purple-700',
      800 => 'bg-purple-800',
      900 => 'bg-purple-900',
      950 => 'bg-purple-950',
    ],
  ],
];

$text_tokens = [
  '--text-color-strong' => ['bg-(--text-color-strong)', 'Headings, titles, labels, text in inputs, selects and textareas, and other important text.'],
  '--text-color-body'   => ['bg-(--text-color-body)', 'Body text and descriptions.'],
  '--text-color-muted'  => ['bg-(--text-color-muted)', 'Hints, captions, metadata such as timestamps and counts, and placeholders. 4.8:1 on white and 4.4:1 on bg-muted, so keep body text in text-body.'],
  '--text-color-disabled' => ['bg-(--text-color-disabled)', 'Disabled controls only.'],
];

$action_tokens = [
  'primary'                       => ['bg-primary', 'Main action on a page or section.'],
  'primary-hover'                 => ['bg-primary-hover', 'Primary action on hover.'],
  'primary-pressed'               => ['bg-primary-pressed', 'Primary action while pressed.'],
  'primary-subtle'                => ['bg-primary-subtle', 'A light tint behind text, such as a tinted message.'],
  'primary-subtle-hover'          => ['bg-primary-subtle-hover', 'The same tint on hover.'],
  'primary-subtle-pressed'        => ['bg-primary-subtle-pressed', 'The same tint while pressed.'],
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
  'info-bright'                   => ['bg-info-bright', 'Shapes without text, such as a dot or a chart.'],
  '--text-color-on-info'          => ['bg-(--text-color-on-info)', 'Titles and important text on a solid info fill.'],
  '--text-color-on-info-body'     => ['bg-(--text-color-on-info-body)', 'Body text on a solid info fill.'],
  '--text-color-on-info-muted'    => ['bg-(--text-color-on-info-muted)', 'Hints and metadata on a solid info fill.'],
  '--text-color-info-strong'      => ['bg-(--text-color-info-strong)', 'Titles and important text on info-subtle.'],
  '--text-color-info-muted'       => ['bg-(--text-color-info-muted)', 'Hints and metadata on info-subtle.'],
  'info-subtle'                   => ['bg-info-subtle', 'Background behind info text.'],
  'info-soft'                     => ['bg-info-soft', 'Fill of a small info label, such as a badge.'],
  'info-border'                   => ['bg-info-border', 'Outline around info-subtle.'],
  'success'                       => ['bg-success', 'Completed or confirmed.'],
  'success-bright'                => ['bg-success-bright', 'Shapes without text, such as a dot or a chart.'],
  '--text-color-on-success'       => ['bg-(--text-color-on-success)', 'Titles and important text on a solid success fill.'],
  '--text-color-on-success-body'  => ['bg-(--text-color-on-success-body)', 'Body text on a solid success fill.'],
  '--text-color-on-success-muted' => ['bg-(--text-color-on-success-muted)', 'Hints and metadata on a solid success fill.'],
  '--text-color-success-strong'   => ['bg-(--text-color-success-strong)', 'Titles and important text on success-subtle.'],
  '--text-color-success-muted'    => ['bg-(--text-color-success-muted)', 'Hints and metadata on success-subtle.'],
  'success-subtle'                => ['bg-success-subtle', 'Background behind success text.'],
  'success-soft'                  => ['bg-success-soft', 'Fill of a small success label, such as a badge.'],
  'success-border'                => ['bg-success-border', 'Outline around success-subtle.'],
  'warning'                       => ['bg-warning', 'Needs attention soon.'],
  'warning-bright'                => ['bg-warning-bright', 'Shapes without text, such as the fill of a progress bar.'],
  '--text-color-on-warning'       => ['bg-(--text-color-on-warning)', 'Titles and important text on a solid warning fill.'],
  '--text-color-on-warning-body'  => ['bg-(--text-color-on-warning-body)', 'Body text on a solid warning fill.'],
  '--text-color-on-warning-muted' => ['bg-(--text-color-on-warning-muted)', 'Hints and metadata on a solid warning fill.'],
  '--text-color-warning-strong'   => ['bg-(--text-color-warning-strong)', 'Titles and important text on warning-subtle.'],
  '--text-color-warning-muted'    => ['bg-(--text-color-warning-muted)', 'Hints and metadata on warning-subtle.'],
  'warning-subtle'                => ['bg-warning-subtle', 'Background behind warning text.'],
  'warning-soft'                  => ['bg-warning-soft', 'Fill of a small warning label, such as a badge.'],
  'warning-border'                => ['bg-warning-border', 'Outline around warning-subtle.'],
  'danger'                        => ['bg-danger', 'Errors and destructive actions.'],
  'danger-bright'                 => ['bg-danger-bright', 'Shapes without text, such as a dot or a chart.'],
  'danger-hover'                  => ['bg-danger-hover', 'Destructive button on hover.'],
  'danger-pressed'                => ['bg-danger-pressed', 'Destructive button while pressed.'],
  '--text-color-on-danger'        => ['bg-(--text-color-on-danger)', 'Titles, important text and button labels on danger.'],
  '--text-color-on-danger-body'   => ['bg-(--text-color-on-danger-body)', 'Body text on danger.'],
  '--text-color-on-danger-muted'  => ['bg-(--text-color-on-danger-muted)', 'Hints and metadata on danger.'],
  '--text-color-danger-strong'    => ['bg-(--text-color-danger-strong)', 'Titles and important text on danger-subtle.'],
  '--text-color-danger'          => ['bg-(--text-color-danger)', 'Error text, and body text on danger-subtle.'],
  '--text-color-danger-muted'     => ['bg-(--text-color-danger-muted)', 'Hints and metadata on danger-subtle.'],
  'danger-subtle'                 => ['bg-danger-subtle', 'Background behind danger text.'],
  'danger-soft'                   => ['bg-danger-soft', 'Fill of a small danger label, such as a badge.'],
  'danger-border'                 => ['bg-danger-border', 'Outline around danger-subtle.'],
  'caution'                       => ['bg-caution', 'A risk to read about first. Between warning and danger.'],
  'caution-bright'                => ['bg-caution-bright', 'Shapes without text, such as a dot or a chart.'],
  '--text-color-on-caution'       => ['bg-(--text-color-on-caution)', 'Titles and important text on a solid caution fill.'],
  '--text-color-on-caution-body'  => ['bg-(--text-color-on-caution-body)', 'Body text on a solid caution fill.'],
  '--text-color-on-caution-muted' => ['bg-(--text-color-on-caution-muted)', 'Hints and metadata on a solid caution fill.'],
  '--text-color-caution-strong'   => ['bg-(--text-color-caution-strong)', 'Titles and important text on caution-subtle.'],
  '--text-color-caution-muted'    => ['bg-(--text-color-caution-muted)', 'Hints and metadata on caution-subtle.'],
  'caution-subtle'                => ['bg-caution-subtle', 'Background behind caution text.'],
  'caution-soft'                  => ['bg-caution-soft', 'Fill of a small caution label, such as a badge.'],
  'caution-border'                => ['bg-caution-border', 'Outline around caution-subtle.'],
  'highlight'                     => ['bg-highlight', 'New, featured or recommended.'],
  'highlight-bright'              => ['bg-highlight-bright', 'Shapes without text, such as a dot or a chart.'],
  '--text-color-on-highlight'     => ['bg-(--text-color-on-highlight)', 'Titles and important text on a solid highlight fill.'],
  '--text-color-on-highlight-body' => ['bg-(--text-color-on-highlight-body)', 'Body text on a solid highlight fill.'],
  '--text-color-on-highlight-muted' => ['bg-(--text-color-on-highlight-muted)', 'Hints and metadata on a solid highlight fill.'],
  '--text-color-highlight-strong' => ['bg-(--text-color-highlight-strong)', 'Titles and important text on highlight-subtle.'],
  '--text-color-highlight-muted'  => ['bg-(--text-color-highlight-muted)', 'Hints and metadata on highlight-subtle.'],
  'highlight-subtle'              => ['bg-highlight-subtle', 'Background behind highlight text.'],
  'highlight-soft'                => ['bg-highlight-soft', 'Fill of a small highlight label, such as a badge.'],
  'highlight-border'              => ['bg-highlight-border', 'Outline around highlight-subtle.'],
  'neutral'                       => ['bg-neutral', 'No status yet, such as a draft.'],
  'neutral-bright'                => ['bg-neutral-bright', 'Shapes without text, such as a dot or a chart.'],
  '--text-color-on-neutral'       => ['bg-(--text-color-on-neutral)', 'Titles and important text on a solid neutral fill.'],
  '--text-color-on-neutral-body'  => ['bg-(--text-color-on-neutral-body)', 'Body text on a solid neutral fill.'],
  '--text-color-on-neutral-muted' => ['bg-(--text-color-on-neutral-muted)', 'Hints and metadata on a solid neutral fill.'],
  '--text-color-neutral-strong'   => ['bg-(--text-color-neutral-strong)', 'Titles and important text on neutral-subtle.'],
  '--text-color-neutral-muted'    => ['bg-(--text-color-neutral-muted)', 'Hints and metadata on neutral-subtle.'],
  'neutral-subtle'                => ['bg-neutral-subtle', 'Background behind neutral text.'],
  'neutral-soft'                  => ['bg-neutral-soft', 'Fill of a small neutral label, such as a badge.'],
  'neutral-border'                => ['bg-neutral-border', 'Outline around neutral-subtle.'],
];

$chart_parts = [
  ['label' => 'Online store', 'value' => 38],
  ['label' => 'Showroom', 'value' => 24],
  ['label' => 'Trade', 'value' => 18],
  ['label' => 'Marketplace', 'value' => 12],
  ['label' => 'Phone', 'value' => 8],
];

$chart_steps = [
  ['label' => '1 item', 'value' => 36],
  ['label' => '2 to 3 items', 'value' => 28],
  ['label' => '4 to 6 items', 'value' => 18],
  ['label' => '7 to 10 items', 'value' => 11],
  ['label' => 'More than 10', 'value' => 7],
];

$chart_tokens = [
  'chart-1'       => ['bg-chart-1', 'First series, or the only one. Follows primary.'],
  'chart-1-soft'  => ['bg-chart-1-soft', 'The quiet bars around a highlighted one in chart-1.'],
  'chart-2'       => ['bg-chart-2', 'Second series.'],
  'chart-2-soft'  => ['bg-chart-2-soft', 'The quiet bars around a highlighted one in chart-2.'],
  'chart-3'       => ['bg-chart-3', 'Third series.'],
  'chart-3-soft'  => ['bg-chart-3-soft', 'The quiet bars around a highlighted one in chart-3.'],
  'chart-4'       => ['bg-chart-4', 'Fourth series.'],
  'chart-4-soft'  => ['bg-chart-4-soft', 'The quiet bars around a highlighted one in chart-4.'],
  'chart-5'       => ['bg-chart-5', 'Fifth series. Group anything after it as Other.'],
  'chart-5-soft'  => ['bg-chart-5-soft', 'The quiet bars around a highlighted one in chart-5.'],
  'chart-shade-1' => ['bg-chart-shade-1', 'First part of an ordered whole. The darkest shade.'],
  'chart-shade-2' => ['bg-chart-shade-2', 'Second part of an ordered whole.'],
  'chart-shade-3' => ['bg-chart-shade-3', 'Third part of an ordered whole.'],
  'chart-shade-4' => ['bg-chart-shade-4', 'Fourth part of an ordered whole.'],
  'chart-shade-5' => ['bg-chart-shade-5', 'Fifth part of an ordered whole. Always print its value.'],
];

$states = ['info', 'success', 'warning', 'caution', 'danger', 'highlight', 'neutral'];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">How to use color</h2>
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
    <div class="sm:flex sm:gap-item">
      <dt class="w-28 shrink-0 font-mono text-sm font-medium text-strong">-bright</dt>
      <dd>A lighter, stronger shade for shapes without text. At least 3:1 on surface.</dd>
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
  <h2 class="docs-section-title text-section-title text-strong">Text</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Three levels: important text, body text, and hints or metadata. Most text is body text.</p>
  <div class="docs-sample mt-item grid gap-tight rounded-container border border-border bg-surface p-container">
    <p class="font-semibold text-strong">Follow-up visit</p>
    <p class="text-body">Bring your last report.</p>
    <p class="text-hint text-muted">Updated 5 minutes ago</p>
  </div>
  <?php $tokens = $text_tokens; ?>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Actions</h2>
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
  <h2 class="docs-section-title text-section-title text-strong">Status</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Always pair the color with a clear label. Strips run from dark to light: strong, base, bright, border, soft and subtle.</p>
  <div class="mt-item rounded-container border border-border bg-surface p-container">
    <?php include APP_ROOT . '/pages/docs/partials/state-strips.php'; ?>
  </div>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-surface p-container sm:grid-cols-2">
    <?php component('alert', ['title' => 'Info', 'message' => 'The schedule changes next week.']); ?>
    <?php component('alert', ['title' => 'Success', 'message' => 'Changes saved.', 'variant' => 'success']); ?>
    <?php component('alert', ['title' => 'Warning', 'message' => 'Add a phone number.', 'variant' => 'warning']); ?>
    <?php component('alert', ['title' => 'Danger', 'message' => 'Changes not saved.', 'variant' => 'danger']); ?>
    <?php component('alert', ['title' => 'Caution', 'message' => 'Other people lose access.', 'variant' => 'caution']); ?>
    <?php component('alert', ['title' => 'Highlight', 'message' => 'Shared calendars are here.', 'variant' => 'highlight']); ?>
    <?php component('alert', ['title' => 'Neutral', 'message' => 'Only you can see this draft.', 'variant' => 'neutral']); ?>
  </div>
  <?php $tokens = $status_tokens; ?>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Charts</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Use the colors in order, and keep a series in its color when others are hidden. For parts that have an order, such as small to large, use the shades. Status colors stay for status. After a rebrand, check that primary is not too close to chart-2.</p>
  <div class="docs-sample mt-item grid gap-group rounded-container border border-border bg-surface p-container sm:grid-cols-2">
    <?php component('chart', ['type' => 'donut', 'size' => 'sm', 'label' => 'Orders by channel', 'suffix' => '%', 'series' => $chart_parts]); ?>
    <?php component('chart', ['type' => 'donut', 'size' => 'sm', 'label' => 'Orders by size', 'suffix' => '%', 'shades' => true, 'series' => $chart_steps]); ?>
  </div>
  <p class="mt-item leading-content">See <?php component('link', ['label' => 'Chart', 'href' => url('docs/components/chart')]); ?> for the types.</p>
  <?php $tokens = $chart_tokens; ?>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Palette</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Zinc covers the interface, primary is the accent, and the others show status. A rebrand changes the primary palette in tokens.css, and every role follows.</p>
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
