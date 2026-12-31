<?php
$page_title   = 'Overview';
$page_current = 'docs/overview';

// Everything counted or listed here comes from styles/tokens.css, components/*/*.docs.php and the docs partials.
$components     = component_docs();
$values         = token_values();
$typography     = require APP_ROOT . '/pages/docs/partials/typography.php';
$color_groups   = token_groups('--color-', '--text-color-');
$spacing_groups = token_groups('--spacing-');
$radius_groups  = token_groups('--radius-');
$shadow_groups  = token_groups('--shadow-');

// Status colors show as strips, and the primary palette beside the neutral one. Every other group shows as swatches.
$states         = ['info', 'success', 'warning', 'caution', 'danger', 'highlight', 'neutral'];
$palette_strips = ['Neutral, zinc' => 'zinc', 'Primary' => 'primary'];
$swatch_groups  = array_diff_key($color_groups, ['Status' => [], 'Primary palette' => []]);
$swatch_hints   = [
  'Surfaces'    => 'The page and what sits on it, with the text for dark fills.',
  'Scenes'      => 'Dark sections on public pages.',
  'Interaction' => 'Hover, pressed, selected and empty tracks.',
  'Text'        => 'Three levels, and disabled.',
  'Borders'     => 'Edges, dividers and focus.',
  'Actions'     => 'The main action and its tints.',
];

// Spacing by size: px => names of the tokens with that value. Control heights have their own samples.
$control_heights = $spacing_groups['Control heights'] ?? [];
$gap_tokens      = $spacing_groups['Gaps and margins'] ?? [];
$spacing_scale   = [];
foreach (array_merge([], ...array_values(array_diff_key($spacing_groups, ['Control heights' => []]))) as $token) {
  $spacing_scale[(int) $token['value']][] = substr($token['name'], strlen('--spacing-'));
}
ksort($spacing_scale);

// The class of a text role, without its color.
$text_role_class = fn ($classes) => trim((string) preg_replace('/(?:^| )(?:text-(?:strong|body|muted)|sm:\S+)(?= |$)/', '', $classes));

$panel       = 'docs-panel rounded-container-lg border border-border bg-surface';
$panel_title = 'docs-panel-title text-card-title text-strong';

$color_count     = array_sum(array_map('count', $color_groups));
$spacing_count   = array_sum(array_map('count', $spacing_groups));
$role_count      = count($typography['roles']);
$component_count = count($components);

$sans_family = font_family_name('--font-sans');
$mono_family = font_family_name('--font-mono');

// Main colors in the strip: token name => classes. Full class names, so Tailwind can find them.
$strip_colors = array_filter([
  'primary'    => 'bg-primary text-on-primary',
  'selected'   => 'bg-selected text-strong',
  'strong'     => 'bg-(--text-color-strong) text-on-inverse',
  'control'    => 'bg-control text-strong',
  'muted'      => 'bg-muted text-strong',
  'surface'    => 'bg-surface text-strong',
  'info'       => 'bg-info text-on-inverse',
  'success'    => 'bg-success text-on-inverse',
  'warning'    => 'bg-warning text-on-inverse',
  'danger'     => 'bg-danger text-on-danger',
], fn ($name) => isset($values['--color-' . $name]) || isset($values['--text-color-' . $name]), ARRAY_FILTER_USE_KEY);

$stats = [
  'Colors'         => $color_count,
  'Type roles'     => $role_count,
  'Components'     => $component_count,
  'Spacing tokens' => $spacing_count,
  'Primary color'  => $values['--color-primary'],
  'Typeface'       => $sans_family,
  'Body text'      => $values['--text-base'] . ' / ' . $values['--text-base--line-height'],
  'Control radius' => $values['--radius-control'],
];

// Section ID => heading. 'nav' is the short label in the hero.
$sections = [
  'colors'     => [
    'nav'         => 'Colors',
    'title'       => $color_count . ' colors',
    'description' => 'Named by role. Each one points to a shade in the Tailwind palette. Select a color to copy its class.',
    'link'        => ['Color rules', 'docs/foundations/colors'],
  ],
  'typography' => [
    'nav'         => 'Typography',
    'title'       => $role_count . ' text roles',
    'description' => $sans_family . ' for text, ' . $mono_family . ' for code. Values are font size / line height, then weight.',
    'link'        => ['Font rules', 'docs/foundations/fonts'],
  ],
  'shape'      => [
    'nav'         => 'Radius, Spacing, Shadows',
    'title'       => 'Radius, spacing and shadows',
    'description' => 'Corners grow with the element. Shadows are for elements that float or overlap.',
    'link'        => ['Grouping rules', 'docs/foundations/grouping'],
  ],
  'components' => [
    'nav'         => 'Components',
    'title'       => $component_count . ' components',
    'description' => 'Live previews with sample content. Open a component for its variants, code and props.',
    'link'        => ['All components', 'docs/components'],
  ],
  'in-use'     => [
    'nav'         => 'In Use',
    'title'       => 'In use',
    'description' => 'A sample request screen made only of the components above. Nothing is saved.',
  ],
  'more'       => [
    'nav'         => 'More Docs',
    'title'       => 'More docs',
    'description' => 'Rules, variants and code for everything on this page.',
    'link'        => ['All foundations', 'docs/foundations'],
  ],
];

// Most cards show the whole first example. These would be too tall, so they show fewer items.
$preview_limits = ['alert' => 1];

$previews = [];
foreach ($components as $name => $doc) {
  $items           = component_preview_items($name);
  $previews[$name] = array_slice($items, 0, $preview_limits[$name] ?? null);
}

// Links for the last section: list title => [path => label].
$doc_links = ['Foundations' => [], 'Components' => []];
foreach (foundation_docs() as $slug => $topic) {
  $doc_links['Foundations']['docs/foundations/' . $slug] = $topic['title'];
}
foreach ($components as $name => $doc) {
  $doc_links['Components']['docs/components/' . $name] = $doc['title'];
}

$example_fields = [
  [
    'label'      => 'Full name',
    'name'       => 'overview_name',
    'required'   => true,
    'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter the full name.'],
  ],
  [
    'label'      => 'Phone number',
    'name'       => 'overview_phone',
    'type'       => 'tel',
    'required'   => true,
    'attributes' => ['autocomplete' => 'off', 'data-error' => 'Enter a phone number.'],
  ],
];
?>
<header class="docs-hero">
  <h1 class="docs-title text-page-title text-strong">Acuan design system</h1>
  <p class="docs-description mt-related max-w-reading text-lg text-body">
    The colors, type, spacing and components behind every page, on one page.
  </p>
  <div class="docs-showcase-link mt-item">
    <?php component('button', [
      'label'         => 'View Showcase',
      'href'          => url('docs/showcase'),
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
    ]); ?>
  </div>

  <ul class="docs-color-strip mt-group grid grid-cols-5 overflow-hidden rounded-container border border-border sm:grid-cols-10" aria-label="Main colors">
    <?php foreach ($strip_colors as $name => $color_classes): ?>
      <li class="flex h-16 items-end px-tight py-related text-sm sm:h-24 lg:px-related <?= e($color_classes); ?>">
        <span class="max-sm:sr-only"><?= e($name); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>

  <dl class="docs-stats mt-item grid grid-cols-2 gap-px overflow-hidden rounded-container border border-border bg-border sm:grid-cols-4">
    <?php foreach ($stats as $label => $value): ?>
      <div class="docs-stat flex flex-col-reverse justify-end bg-surface p-container">
        <dt class="docs-stat-label text-body"><?= e($label); ?></dt>
        <dd class="docs-stat-value text-card-title text-strong"><?= e($value); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>

  <nav class="docs-jump-links mt-item flex flex-wrap items-center gap-related" aria-label="On this page">
    <?php foreach ($sections as $id => $section): ?>
      <?php component('button', ['label' => $section['nav'], 'href' => '#' . $id, 'variant' => 'secondary', 'size' => 'sm']); ?>
    <?php endforeach; ?>
  </nav>
</header>

<section class="docs-section mt-section" id="colors">
  <?php $section = $sections['colors']; ?>
  <?php include __DIR__ . '/partials/overview-heading.php'; ?>
  <div class="<?= e($panel); ?> mt-item px-container-lg pt-container-lg">
    <h3 class="<?= e($panel_title); ?>">Roles</h3>
    <div class="divide-y divide-border">
      <?php foreach ($swatch_groups as $group_title => $group_tokens): ?>
        <?php $group_hint = $swatch_hints[$group_title] ?? ''; ?>
        <?php include __DIR__ . '/partials/token-swatches.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="<?= e($panel); ?> mt-item grid gap-group p-container-lg">
    <div class="flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
      <h3 class="<?= e($panel_title); ?>">State colors</h3>
      <p class="text-hint text-muted">strong, base, bright, border, soft, subtle</p>
    </div>
    <?php include __DIR__ . '/partials/state-strips.php'; ?>
  </div>
  <div class="<?= e($panel); ?> mt-item grid gap-group p-container-lg">
    <div class="flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
      <h3 class="<?= e($panel_title); ?>">Palettes</h3>
      <p class="text-hint text-muted">For tokens.css only. Use a role in markup.</p>
    </div>
    <?php include __DIR__ . '/partials/palette-strips.php'; ?>
  </div>
</section>

<section class="docs-section mt-section" id="typography">
  <?php $section = $sections['typography']; ?>
  <?php include __DIR__ . '/partials/overview-heading.php'; ?>
  <ul class="<?= e($panel); ?> docs-text-roles mt-item divide-y divide-border px-container-lg">
    <?php foreach ($typography['roles'] as $role => [$role_class, $usage]): ?>
      <li class="docs-text-role grid items-center gap-x-group gap-y-related py-row-y-lg sm:grid-cols-4">
        <div class="min-w-0">
          <p class="docs-text-role-name text-label text-strong"><?= e($role); ?></p>
          <p class="docs-text-role-class font-mono text-xs wrap-anywhere text-body"><?= e($text_role_class($role_class)); ?></p>
          <p class="docs-text-role-spec font-mono text-xs text-muted"><?= e(text_role_spec($role_class, $typography['weights'])); ?></p>
        </div>
        <div class="min-w-0 sm:col-span-2">
          <span class="docs-text-role-sample <?= e($role_class); ?>">Plan your next visit</span>
        </div>
        <p class="docs-text-role-usage text-sm text-body sm:text-right"><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section" id="shape">
  <?php $section = $sections['shape']; ?>
  <?php include __DIR__ . '/partials/overview-heading.php'; ?>
  <div class="mt-item grid gap-item lg:grid-cols-5">
    <div class="<?= e($panel); ?> p-container-lg lg:col-span-3">
      <h3 class="<?= e($panel_title); ?>">Spacing scale</h3>
      <ul class="docs-spacing-scale mt-item grid gap-inset">
        <?php foreach ($spacing_scale as $size => $names): ?>
          <li class="grid grid-cols-6 items-center gap-item">
            <span class="font-mono text-sm text-strong"><?= $size; ?>px</span>
            <span class="col-span-2" aria-hidden="true">
              <span class="block h-4 rounded-xs border border-primary bg-primary-subtle" style="width: <?= $size; ?>px"></span>
            </span>
            <span class="col-span-3 text-hint wrap-anywhere text-muted"><?= e(implode(', ', $names)); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="<?= e($panel); ?> p-container-lg lg:col-span-2">
      <h3 class="<?= e($panel_title); ?>">Which gap to use</h3>
      <ul class="docs-spacing-guide mt-related divide-y divide-border">
        <?php foreach ($gap_tokens as $token): ?>
          <li class="grid gap-tight py-row-y-md">
            <p class="flex items-baseline justify-between gap-related">
              <span class="text-label text-strong"><?= e($token['utility']); ?></span>
              <span class="font-mono text-sm text-muted"><?= e($token['value']); ?></span>
            </p>
            <p class="text-sm text-body"><?= e($token['role']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="<?= e($panel); ?> mt-item p-container-lg">
    <h3 class="<?= e($panel_title); ?>">Control heights</h3>
    <ul class="docs-control-heights mt-item grid grid-cols-2 gap-item sm:grid-cols-4">
      <?php foreach ($control_heights as $token): ?>
        <li class="grid grid-rows-subgrid row-span-2 gap-related">
          <span
            class="grid place-items-center self-end rounded-control border border-primary bg-primary-subtle font-mono text-sm text-strong"
            style="height: var(<?= e($token['name']); ?>)"
          ><?= e($token['value']); ?></span>
          <span>
            <span class="block text-sm font-medium text-strong"><?= e($token['utility']); ?></span>
            <span class="block text-hint text-muted"><?= e($token['role']); ?></span>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="<?= e($panel); ?> mt-item p-container-lg">
    <div class="flex flex-wrap items-baseline justify-between gap-x-item gap-y-tight">
      <h3 class="<?= e($panel_title); ?>">Radius</h3>
      <p class="text-hint text-muted">All worked out from rounded-control</p>
    </div>
    <ul class="docs-radii mt-item grid grid-cols-2 gap-item min-[30rem]:grid-cols-3 lg:grid-cols-6">
      <?php foreach (array_merge([], ...array_values($radius_groups)) as $token): ?>
        <li class="grid content-start gap-related">
          <span class="aspect-square border border-primary bg-primary-subtle" style="border-radius: var(<?= e($token['name']); ?>)" aria-hidden="true"></span>
          <span>
            <span class="block text-sm font-medium wrap-anywhere text-strong"><?= e($token['utility']); ?></span>
            <span class="block font-mono text-sm text-muted"><?= e($token['value']); ?></span>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="docs-panel mt-item rounded-container-lg border border-border bg-background p-container-lg">
    <h3 class="<?= e($panel_title); ?>">Shadows</h3>
    <ul class="docs-shadows mt-item grid gap-group sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach (array_merge([], ...array_values($shadow_groups)) as $token): ?>
        <li class="grid content-start gap-tight rounded-container bg-surface p-container" style="box-shadow: var(<?= e($token['name']); ?>)">
          <p class="text-label text-strong"><?= e($token['utility']); ?></p>
          <p class="text-sm text-body"><?= e($token['role']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="docs-section mt-section" id="components">
  <?php $section = $sections['components']; ?>
  <?php include __DIR__ . '/partials/overview-heading.php'; ?>
  <ul class="docs-component-cards mt-item grid gap-item sm:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($components as $name => $doc): ?>
      <?php // Two shared rows per card, so the captions in a row line up. ?>
      <li class="row-span-2 grid min-w-0 grid-rows-subgrid gap-0">
        <figure class="docs-component-card row-span-2 grid min-w-0 grid-rows-subgrid rounded-container border border-border bg-surface">
          <div class="docs-component-preview flex min-h-32 min-w-0 flex-wrap content-center items-center justify-center gap-related p-container">
            <?php foreach ($previews[$name] as $props): ?>
              <?php component($name, $props); ?>
            <?php endforeach; ?>
            <?php if ($previews[$name] === []): ?>
              <p class="text-hint text-muted">No example yet</p>
            <?php endif; ?>
          </div>
          <figcaption class="docs-component-caption border-t border-border p-container">
            <?php component('link', [
              'label'   => $doc['title'],
              'href'    => url('docs/components/' . $name),
              'variant' => 'standalone',
              'class'   => 'font-medium text-strong',
            ]); ?>
            <p class="docs-component-description text-body"><?= e($doc['description']); ?></p>
          </figcaption>
        </figure>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section" id="in-use">
  <?php $section = $sections['in-use']; ?>
  <?php include __DIR__ . '/partials/overview-heading.php'; ?>

  <?php ob_start(); ?>
  <div class="grid gap-item">
    <?php foreach ($example_fields as $field): ?>
      <?php component('input', $field); ?>
    <?php endforeach; ?>
    <?php component('select', [
      'label'       => 'Preferred time',
      'name'        => 'overview_time',
      'placeholder' => 'Choose a time',
      'options'     => ['morning' => 'Morning', 'afternoon' => 'Afternoon'],
      'required'    => true,
      'attributes'  => ['data-error' => 'Choose a preferred time.'],
    ]); ?>
    <?php component('textarea', ['label' => 'Notes', 'name' => 'overview_notes', 'rows' => 3, 'hint' => 'Optional.']); ?>
  </div>
  <?php $request_fields = ob_get_clean(); ?>

  <?php ob_start(); ?>
  <div class="grid justify-items-start gap-item">
    <div class="flex flex-wrap items-center gap-related">
      <?php component('badge', ['label' => 'Pending', 'variant' => 'warning']); ?>
      <p class="text-hint text-muted">Updated 5 minutes ago</p>
    </div>
    <?php component('menu', [
      'id'      => 'overview-actions',
      'trigger' => ['label' => 'Actions', 'icon' => 'chevron-down', 'icon_position' => 'end'],
      'items'   => [
        ['label' => 'Edit', 'icon' => 'pencil'],
        ['label' => 'Download', 'icon' => 'download'],
      ],
    ]); ?>
  </div>
  <?php $status_content = ob_get_clean(); ?>

  <?php ob_start(); ?>
  <div class="grid gap-item">
    <?php component('radio', [
      'legend'  => 'Contact by',
      'name'    => 'overview_contact',
      'options' => ['phone' => 'Phone', 'email' => 'Email'],
      'value'   => 'phone',
    ]); ?>
    <?php component('checkbox', [
      'label'   => 'Send me a reminder',
      'name'    => 'overview_reminder',
      'hint'    => 'One day before the visit.',
      'checked' => true,
    ]); ?>
  </div>
  <?php $contact_content = ob_get_clean(); ?>

  <div class="docs-sample mt-item grid items-start gap-item rounded-container border border-border bg-background p-container md:grid-cols-5">
    <?php component('card', [
      'title'       => 'Meeting request',
      'description' => 'Fill in the details, then send the request.',
      'padding'     => 'lg',
      'class'       => 'md:col-span-3',
      'content'     => component_html('form', [
        'method'  => 'get',
        'action'  => url('docs/overview') . '#in-use',
        'content' => $request_fields,
        'actions' => [
          ['label' => 'Send Request', 'type' => 'submit'],
          [
            'label'      => 'Discard',
            'variant'    => 'secondary',
            'class'      => 'js-dialog-open',
            'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'overview-discard'],
          ],
        ],
      ]),
    ]); ?>
    <div class="grid gap-item md:col-span-2">
      <?php component('alert', [
        'title'   => 'Details missing',
        'message' => 'Add a phone number to continue.',
        'variant' => 'warning',
      ]); ?>
      <?php component('card', ['title' => 'Request status', 'content' => $status_content]); ?>
      <?php component('card', ['title' => 'Contact preferences', 'content' => $contact_content]); ?>
    </div>
    <?php component('dialog', [
      'id'          => 'overview-discard',
      'title'       => 'Discard this request?',
      'description' => 'You cannot undo this.',
      'actions'     => [
        ['label' => 'Discard Request', 'variant' => 'danger', 'class' => 'js-dialog-close'],
        [
          'label'      => 'Keep Editing',
          'variant'    => 'secondary',
          'class'      => 'js-dialog-close',
          'attributes' => ['autofocus' => true],
        ],
      ],
    ]); ?>
  </div>
</section>

<section class="docs-section mt-section" id="more">
  <?php $section = $sections['more']; ?>
  <?php include __DIR__ . '/partials/overview-heading.php'; ?>
  <div class="docs-more mt-item grid gap-item sm:grid-cols-2">
    <?php foreach ($doc_links as $list_title => $links): ?>
      <?php ob_start(); ?>
      <ul class="grid grid-cols-2 gap-related">
        <?php foreach ($links as $path => $label): ?>
          <li><?php component('link', ['label' => $label, 'href' => url($path)]); ?></li>
        <?php endforeach; ?>
      </ul>
      <?php component('card', ['title' => $list_title, 'content' => ob_get_clean(), 'class' => 'content-start']); ?>
    <?php endforeach; ?>
  </div>
</section>
