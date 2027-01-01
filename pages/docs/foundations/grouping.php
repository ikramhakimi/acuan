<?php
$spacing_values = token_values();

// Padding: token name => [class, usage]. Padding inside controls is on the Sizing page.
$paddings = [
  'container'    => ['p-container', 'Inside a tight card, a panel or another small container.'],
  'container-md' => ['p-container-md', 'Inside a card, dialog or drawer. The default.'],
  'container-lg' => ['p-container-lg', 'Inside a large card, dialog or drawer, or one holding a long form.'],
  'container-xl' => ['p-container-xl', 'Inside a feature panel on a public page.'],
  'inset'        => ['p-inset', 'A muted area inside a container.'],
  'popover'      => ['p-popover', 'Around the items of a floating list.'],
  'page-y'       => ['py-page-y', 'Top and bottom of a public page.'],
  'gutter'       => ['px-gutter', 'Beside the page content.'],
  'gutter-lg'    => ['lg:px-gutter-lg', 'The same in docs and dashboard, from lg.'],
];

// Gaps: token name => [bar class, usage].
$gaps = [
  'tight'   => ['w-tight', 'A title and its description.'],
  'related' => ['w-related', 'A label and its field, an icon and its label, or buttons in a row.'],
  'item'    => ['w-item', 'Items in the same group, and groups in a default container.'],
  'group'   => ['w-group', 'Separate groups in a large container or on the page.'],
  'section' => ['w-section', 'Sections of a page.'],
];

// Indents: token name => [class, usage].
$indents = [
  'indent-list'   => ['pl-indent-list', 'Lists with bullets or numbers.'],
  'indent-choice' => ['pl-indent-choice', 'Hint and error under a checkbox, in line with its label.'],
  'indent-icon'   => ['pr-indent-icon', 'Room for the icon inside a field, such as select.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Gaps</h2>
  <p class="docs-section-description mt-tight leading-content text-body">The closer the relationship, the smaller the gap. The same names work as margins, such as mt-section.</p>
  <ul class="docs-gaps mt-item divide-y divide-border">
    <?php foreach ($gaps as $name => [$bar_class, $usage]): ?>
      <li class="flex items-center gap-item py-row-y-md">
        <span class="flex w-10 shrink-0"><span class="h-4 bg-primary <?= e($bar_class); ?>"></span></span>
        <div class="min-w-0">
          <p class="font-mono text-sm">
            <span class="font-medium text-strong">gap-<?= e($name); ?></span>
            <span class="text-body"><?= e($spacing_values['--spacing-' . $name] ?? ''); ?></span>
          </p>
          <p><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Padding</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    A gap separates neighbors. Padding separates content from the edge around it. Padding should be at least as large as the gaps inside.
    Button and field padding is on
    <?php component('link', ['label' => 'Sizing', 'href' => url('docs/foundations/sizing')]); ?>.
  </p>
  <ul class="docs-paddings mt-item divide-y divide-border">
    <?php foreach ($paddings as $name => [$padding_class, $usage]): ?>
      <li class="flex gap-item py-row-y-md">
        <div class="min-w-0">
          <p class="font-mono text-sm">
            <span class="font-medium text-strong"><?= e($padding_class); ?></span>
            <span class="text-body"><?= e($spacing_values['--spacing-' . $name] ?? ''); ?></span>
          </p>
          <p><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
  <h3 class="mt-group text-group-title text-strong">Indents</h3>
  <p class="mt-tight text-body">These line text up with the text above it.</p>
  <ul class="docs-indents mt-related divide-y divide-border">
    <?php foreach ($indents as $name => [$padding_class, $usage]): ?>
      <li class="flex gap-item py-row-y-md">
        <div class="min-w-0">
          <p class="font-mono text-sm">
            <span class="font-medium text-strong"><?= e($padding_class); ?></span>
            <span class="text-body"><?= e($spacing_values['--spacing-' . $name] ?? ''); ?></span>
          </p>
          <p><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Example</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Two groups in a large card: gap-item inside a group, gap-group between groups.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-group bg-surface p-container-lg">
    <div class="grid gap-item" role="group" aria-labelledby="group-contact">
      <h3 class="text-group-title text-strong" id="group-contact">Contact</h3>
      <?php component('input', ['label' => 'Full name', 'name' => 'example_name']); ?>
      <?php component('input', ['label' => 'Email', 'name' => 'example_email', 'type' => 'email']); ?>
    </div>
    <div class="grid gap-item" role="group" aria-labelledby="group-visit">
      <h3 class="text-group-title text-strong" id="group-visit">Visit</h3>
      <?php component('input', ['label' => 'Preferred date', 'name' => 'example_date', 'type' => 'date']); ?>
    </div>
    <div class="flex gap-related">
      <?php component('button', ['label' => 'Send Request']); ?>
      <?php component('button', ['label' => 'Cancel', 'variant' => 'secondary']); ?>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Which tool to use</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Start at the top and stop when the groups are clear.</p>
  <ol class="mt-item grid list-decimal gap-related pl-indent-list">
    <li>Spacing</li>
    <li>A heading</li>
    <li>A divider</li>
    <li>A card</li>
  </ol>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Text in a group</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Give each group one title, and make it smaller than the title of the surface around it. See
    <?php component('link', ['label' => 'Fonts', 'href' => url('docs/foundations/fonts')]); ?>
    for the full hierarchy.
  </p>
</section>
