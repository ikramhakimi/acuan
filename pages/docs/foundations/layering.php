<?php
$layer_values = design_tokens('z-index');

// Listed from bottom to top.
$layers = [
  'sticky'   => ['z-sticky', 'Sticky headers and table headings.'],
  'dropdown' => ['z-dropdown ml-4 sm:ml-12', 'Menus and pickers that are not native popovers.'],
  'overlay'  => ['z-overlay ml-8 sm:ml-24', 'A dimmed layer that is not a native dialog backdrop.'],
  'dialog'   => ['z-dialog ml-12 sm:ml-36', 'Dialogs and drawers that are not native.'],
  'toast'    => ['z-toast ml-16 sm:ml-48', 'Short confirmations.'],
  'tooltip'  => ['z-tooltip ml-20 sm:ml-60', 'Hints for the focused or hovered element.'],
];

// Placeholder content for the examples.
$visit_details = ['Date' => '12 January', 'Time' => '10:30', 'Room' => 'Room 2'];
$visits        = ['First visit' => '09:00', 'Follow-up visit' => '10:30', 'Review' => '14:00'];

// Need => [on background, inside a card].
$surface_rules = [
  'Group items'         => ['gap-item in a group, gap-section between sections', 'gap-related in a group, gap-item between groups'],
  'Separate rows'       => ['divide-y divide-border', 'divide-y divide-border'],
  'Separate parts'      => ['gap-section and a section title', 'border-t border-border, edge to edge'],
  'Add a layer'         => ['A card: border-border bg-surface', 'An inset: bg-muted, no border'],
  'Put a card in it'    => ['Yes', 'Avoid. Use an inset, a divider or a gap'],
  'Least visible text'  => ['text-muted', 'text-muted'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">From background to card to inset</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Three levels are enough: the page, a card on it, and an inset inside the card. Each level needs a reason.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-background p-container">
    <p class="font-mono text-sm">1. bg-background</p>
    <div class="grid gap-item rounded-container border border-border bg-surface p-container">
      <p class="font-mono text-sm">2. rounded-container border border-border bg-surface p-container</p>
      <div class="rounded-control bg-muted p-inset">
        <p class="font-mono text-sm">3. rounded-control bg-muted p-inset</p>
      </div>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Inside a card</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Start with gaps. Add an inset for a detail that stands apart, and a divider between content and actions.
  </p>
  <div class="docs-sample mt-item rounded-container border border-border bg-background p-container">
    <div class="rounded-container border border-border bg-surface">
      <div class="grid gap-item p-container">
        <div class="grid gap-tight">
          <h3 class="text-lg font-semibold text-strong">Follow-up visit</h3>
          <p class="text-body">Title and description: gap-tight</p>
        </div>
        <div class="grid gap-related">
          <h4 class="font-semibold text-strong">Details</h4>
          <dl class="divide-y divide-border">
            <?php foreach ($visit_details as $detail => $value): ?>
              <div class="flex justify-between gap-item py-row-y-md">
                <dt class="text-body"><?= e($detail); ?></dt>
                <dd class="tabular-nums"><?= e($value); ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        </div>
        <div class="grid gap-tight rounded-control bg-muted p-inset">
          <h4 class="font-semibold text-strong">Note</h4>
          <p>Inset: bg-muted, no border.</p>
          <p class="text-sm text-muted">Hints here use text-muted too.</p>
        </div>
      </div>
      <div class="flex flex-wrap gap-related border-t border-border p-container">
        <?php component('button', ['label' => 'Confirm']); ?>
        <?php component('button', ['label' => 'Reschedule', 'variant' => 'secondary']); ?>
      </div>
    </div>
  </div>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>The default card is gap-item between groups and p-container around them, both 16px. A large card uses gap-group and p-container-lg, both 24px.</li>
    <li>Row dividers stop at the padding. The divider above the actions runs edge to edge, so it reads as stronger.</li>
    <li>Do not put a card in a card. Two borders this close compete with each other. For several panels under one heading, use Frame.</li>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Directly on background</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Content does not always need a card. Titles, gaps and dividers can do the work on their own.
  </p>
  <div class="docs-sample mt-item grid gap-section rounded-container border border-border bg-background p-container">
    <div class="grid gap-item">
      <div class="grid gap-tight">
        <h3 class="text-xl font-semibold text-strong">Grouping only</h3>
        <p class="text-body">gap-item inside the group, gap-section before the next one</p>
      </div>
      <dl class="grid grid-cols-2 gap-item sm:grid-cols-3">
        <?php foreach ($visit_details as $detail => $value): ?>
          <div>
            <dt class="text-sm text-muted"><?= e($detail); ?></dt>
            <dd class="tabular-nums"><?= e($value); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>
    <div class="grid gap-item">
      <div class="grid gap-tight">
        <h3 class="text-xl font-semibold text-strong">With dividers</h3>
        <p class="text-body">border-y closes the list, because no card edge does it</p>
      </div>
      <ul class="divide-y divide-border border-y border-border">
        <?php foreach ($visits as $visit => $time): ?>
          <li class="flex justify-between gap-item py-row-y-md">
            <span><?= e($visit); ?></span>
            <span class="text-sm text-muted tabular-nums"><?= e($time); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="grid gap-item">
      <div class="grid gap-tight">
        <h3 class="text-xl font-semibold text-strong">With a layer</h3>
        <p class="text-body">Add a card when a group needs its own edge or actions</p>
      </div>
      <div class="grid gap-item sm:grid-cols-2">
        <p class="rounded-container border border-border bg-surface p-container">Use a card: border and bg-surface</p>
        <p class="rounded-container bg-muted p-container">Avoid bg-muted here: it almost disappears</p>
      </div>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong" id="surface-rules">Which to use where</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Try them in this order: gap, title, divider, layer. More on
    <?php component('link', ['label' => 'Grouping', 'href' => url('docs/foundations/grouping')]); ?> and
    <?php component('link', ['label' => 'Dividers', 'href' => url('docs/foundations/dividers')]); ?>.
  </p>
  <div class="mt-item overflow-x-auto outline-ring focus-visible:outline-2" tabindex="0" role="region" aria-labelledby="surface-rules">
    <table class="w-full min-w-xl text-left">
      <thead>
        <tr class="border-b border-border">
          <th class="py-row-y-sm pr-item font-medium text-strong" scope="col">To</th>
          <th class="py-row-y-sm pr-item font-medium text-strong" scope="col">On background</th>
          <th class="py-row-y-sm font-medium text-strong" scope="col">Inside a card</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($surface_rules as $need => [$on_background, $in_card]): ?>
          <tr class="border-b border-border align-top">
            <th class="py-row-y-sm pr-item font-medium text-strong" scope="row"><?= e($need); ?></th>
            <td class="py-row-y-sm pr-item"><?= e($on_background); ?></td>
            <td class="py-row-y-sm"><?= e($in_card); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Order of floating elements</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    These cover the page instead of sitting in it. Each layer covers the one before it. Page content has no z-index.
  </p>
  <ol class="docs-layers isolate mt-item pt-3">
    <?php foreach ($layers as $name => [$layer_class, $usage]): ?>
      <li class="relative -mt-3 max-w-md rounded-container border border-border-overlay bg-surface bg-clip-padding p-container shadow-popover <?= e($layer_class); ?>">
        <p class="font-mono text-sm font-medium text-strong">
          z-<?= e($name); ?> <span class="font-normal text-body"><?= e($layer_values[$name] ?? ''); ?></span>
        </p>
        <p class="text-body"><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Native dialog and popover</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The browser puts these above every z-index, in the order they open. The dialog, menu, popover, toast and tooltip components use them.
  </p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>showModal() opens above everything and blocks the page. show() does neither, so it still needs z-dialog.</li>
    <li>A menu opened inside a dialog is not cut off by it. The first Escape closes the menu, the second the dialog.</li>
    <li>Focus returns to the button that opened each one.</li>
    <li>A modal blocks everything outside it, even in the top layer. A toast moves into the open modal, so it still works there.</li>
  </ul>
  <div class="docs-sample mt-item rounded-container border border-border bg-surface p-container">
    <?php component('dialog', [
      'id'      => 'layering-dialog',
      'title'   => 'Dialog with a menu',
      'trigger' => ['label' => 'Open Dialog', 'variant' => 'secondary'],
      'content' => component_html('menu', [
        'id'      => 'layering-menu',
        'trigger' => ['label' => 'Open Menu', 'icon' => 'chevron-down', 'icon_position' => 'end'],
        'items'   => [
          ['label' => 'First item'],
          ['label' => 'Second item'],
          ['label' => 'Third item'],
          ['label' => 'Fourth item'],
          ['label' => 'Fifth item'],
        ],
      ]),
    ]); ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Rules</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Keep every layer in this list.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Do not use numbers such as z-50 or z-[999]. If something is hidden, check its parent first.</li>
    <li>Add isolate to a component that uses z-index inside, so it cannot cover the rest of the page.</li>
  </ul>
</section>
