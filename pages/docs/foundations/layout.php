<?php
$width_values = token_values();

// Token => [class, usage].
$widths = [
  'narrow'  => ['max-w-narrow', 'Single-column content, such as a short form.'],
  'medium'  => ['max-w-medium', 'Focused content above the page, such as a dialog.'],
  'reading' => ['max-w-reading', 'Paragraphs and introductions.'],
  'content' => ['max-w-content', 'Main content column, and wide forms.'],
  'page'    => ['max-w-page', 'Full page with centered content.'],
  'wide'    => ['max-w-wide', 'Full page beside a sidebar.'],
];

// Tailwind defaults: name => [width, what changes].
$breakpoints = [
  'Base' => ['0', 'One column. Navigation is behind the Menu button.'],
  'sm'   => ['640px', 'Cards and form fields can sit in two columns. Public titles get larger.'],
  'lg'   => ['1024px', 'Docs and dashboard show the sidebar. Their gutter grows to 48px.'],
  'xl'   => ['1280px', 'Dashboard cards can use three columns.'],
];

$page_rule_columns = [
  ['label' => 'Part'],
  ['label' => 'Public'],
  ['label' => 'Dashboard'],
];

$page_rules = [
  ['Width', 'max-w-page, centered', 'max-w-wide, beside a 256px sidebar'],
  ['Gutter', 'px-gutter', 'px-gutter, then lg:px-gutter-lg'],
  ['Top and bottom', 'py-page-y', 'py-section'],
  ['Page title', 'text-4xl, then sm:text-5xl', 'text-3xl'],
  ['Sections', 'gap-section or more', 'gap-section'],
];

$form_actions = [
  ['label' => 'Save Changes'],
  ['label' => 'Cancel', 'variant' => 'secondary'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Widths</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Choose by content. The bars show relative size.</p>
  <ul class="docs-widths mt-item grid gap-item">
    <?php foreach ($widths as $width => [$width_class, $usage]): ?>
      <li>
        <p class="font-mono text-sm">
          <span class="font-medium text-strong"><?= e($width_class); ?></span>
          <span class="text-body"><?= e($width_values['--container-' . $width] ?? ''); ?></span>
        </p>
        <p class="text-body"><?= e($usage); ?></p>
        <div class="mt-related h-2 rounded-full bg-primary" style="width: <?= e((float) ($width_values['--container-' . $width] ?? 0) / 12.8); ?>%"></div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Breakpoints</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Start with the small screen and add changes upward. These are Tailwind’s own values; skip md.
  </p>
  <dl class="mt-item divide-y divide-border">
    <?php foreach ($breakpoints as $breakpoint => [$min_width, $change]): ?>
      <div class="flex gap-item py-row-y-md">
        <dt class="w-28 shrink-0 font-mono text-sm">
          <span class="font-medium text-strong"><?= e($breakpoint); ?></span>
          <span class="text-body"><?= e($min_width); ?></span>
        </dt>
        <dd><?= e($change); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Public and dashboard pages</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Public pages have more space. Dashboard pages fit more on the screen. See the
    <?php component('link', ['label' => 'dashboard example', 'href' => url('dashboard')]); ?>.
  </p>
  <?php component('table', [
    'label'   => 'Public and dashboard pages',
    'columns' => $page_rule_columns,
    'rows'    => $page_rules,
    'class'   => 'mt-item',
  ]); ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Forms</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Use one column by default. Two columns suit short, related fields, and return to one below sm. Actions wrap instead of shrinking.
  </p>
  <div class="docs-sample mt-item grid gap-group">
    <div class="grid max-w-narrow gap-group rounded-container border border-border bg-surface p-container-lg">
      <h3 class="text-lg font-semibold text-strong">Narrow: max-w-narrow</h3>
      <?php component('input', ['label' => 'Full name', 'name' => 'narrow_name']); ?>
      <?php component('input', ['label' => 'Email', 'name' => 'narrow_email', 'type' => 'email']); ?>
      <div class="flex flex-wrap gap-related">
        <?php foreach ($form_actions as $action): ?>
          <?php component('button', $action); ?>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="grid max-w-content gap-group rounded-container border border-border bg-surface p-container-lg">
      <h3 class="text-lg font-semibold text-strong">Content: max-w-content</h3>
      <div class="grid gap-group sm:grid-cols-2">
        <?php component('input', ['label' => 'First name', 'name' => 'wide_first']); ?>
        <?php component('input', ['label' => 'Last name', 'name' => 'wide_last']); ?>
        <?php component('textarea', ['label' => 'Notes', 'name' => 'wide_notes', 'rows' => 3, 'class' => 'sm:col-span-2']); ?>
      </div>
      <div class="flex flex-wrap gap-related">
        <?php foreach ($form_actions as $action): ?>
          <?php component('button', $action); ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
