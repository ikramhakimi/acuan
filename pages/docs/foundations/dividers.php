<?php
// Space classes are written in full so Tailwind can find them. The space is the same on each side of the line.
$densities = [
  'compact' => ['Compact', 'Dense dashboard tables and lists.'],
  'default' => ['Default', 'Most dashboard screens, and default cards.'],
  'comfort' => ['Comfort', 'Public pages, and large cards.'],
];

// Sizes: density => [classes and size, space class].
$dividers = [
  [
    'title'     => 'Block',
    'code'      => 'mt-N pt-N border-t border-border',
    'usage'     => 'Splits a card into parts, such as details and actions. N matches the card padding.',
    'direction' => 'horizontal',
    'line'      => 'h-px bg-border',
    'sample'    => ['Details', 'Actions'],
    'sizes'     => [
      'compact' => ['mt-inset pt-inset, 12px', 'h-inset'],
      'default' => ['mt-container pt-container, 16px', 'h-container'],
      'comfort' => ['mt-container-lg pt-container-lg, 24px', 'h-container-lg'],
    ],
  ],
  [
    'title'     => 'Rows',
    'code'      => 'divide-y divide-border on the list, py-N on each row',
    'usage'     => 'Lists of equal rows.',
    'direction' => 'horizontal',
    'line'      => 'h-px bg-border',
    'sample'    => ['First row', 'Second row'],
    'sizes'     => [
      'compact' => ['py-row-y-sm, 8px', 'h-row-y-sm'],
      'default' => ['py-row-y-md, 12px', 'h-row-y-md'],
      'comfort' => ['py-row-y-lg, 16px', 'h-row-y-lg'],
    ],
  ],
  [
    'title'     => 'Items',
    'code'      => 'divide-y divide-dashed divide-border on the list, py-N on each item',
    'usage'     => 'Items inside one group, such as steps. Quieter than rows.',
    'direction' => 'horizontal',
    'line'      => 'border-t border-dashed border-border',
    'sample'    => ['First step', 'Second step'],
    'sizes'     => [
      'compact' => ['py-row-y-sm, 8px', 'h-row-y-sm'],
      'default' => ['py-row-y-md, 12px', 'h-row-y-md'],
      'comfort' => ['py-row-y-lg, 16px', 'h-row-y-lg'],
    ],
  ],
  [
    'title'     => 'Columns',
    'code'      => 'divide-x divide-border on the parent, px-N on each column',
    'usage'     => 'Side-by-side groups that stay on one line.',
    'direction' => 'vertical',
    'line'      => 'w-px self-stretch bg-border',
    'sample'    => ['Left', 'Right'],
    'sizes'     => [
      'compact' => ['px-row-x, 12px', 'w-row-x'],
      'default' => ['px-item, 16px', 'w-item'],
      'comfort' => ['px-group, 24px', 'w-group'],
    ],
  ],
  [
    'title'     => 'Inline',
    'code'      => 'w-px h-4 bg-border as an item in a gap-N row',
    'usage'     => 'Between short details or actions. Use h-4 beside text-sm and h-5 beside text-base.',
    'direction' => 'vertical',
    'line'      => 'h-4 w-px bg-border',
    'sample'    => ['Edit', 'Copy'],
    'sizes'     => [
      'compact' => ['gap-related, 8px', 'w-related'],
      'default' => ['gap-3, 12px', 'w-3'],
      'comfort' => ['gap-item, 16px', 'w-item'],
    ],
  ],
  [
    'title'     => 'Section',
    'code'      => 'py-N on each section, border-t border-border on the second',
    'usage'     => 'Between large parts of a page, only when a title and a gap are not enough.',
    'direction' => 'horizontal',
    'line'      => 'h-px bg-border',
    'sample'    => ['One section', 'Next section'],
    'sizes'     => [
      'compact' => ['py-section, 40px', 'h-section'],
      'default' => ['py-page-y, 64px', 'h-page-y'],
      'comfort' => ['py-20, 80px', 'h-20'],
    ],
  ],
];

$steps = ['Details checked' => 'Done', 'Time chosen' => 'Done', 'Confirmation' => 'Waiting'];
$rules = [
  'Try spacing first. Add a line only when space does not show where one part ends, or when rows repeat.',
  'Keep the space equal on both sides, so the line sits in the middle.',
  'Use one density for every divider on a screen.',
  'Do not combine gap with divide-y. The line ends up off-center.',
  'Do not draw a line under the last row of a card. It doubles the card border.',
  'Keep dividers 1px. A thicker line means selected.',
  'If columns or items can wrap, use a gap instead. A line at the start of a new row looks like a mistake.',
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Density</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Lines are always 1px. Their size is the space around them, in three steps.
  </p>
  <dl class="docs-densities mt-item grid gap-item sm:grid-cols-3">
    <?php foreach ($densities as [$density_title, $usage]): ?>
      <div class="rounded-container border border-border bg-surface p-container">
        <dt class="font-semibold text-strong"><?= e($density_title); ?></dt>
        <dd class="text-body"><?= e($usage); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Types and sizes</h2>
  <p class="docs-section-description mt-tight flex items-center gap-related leading-content text-body">
    <span class="size-4 shrink-0 rounded-item border border-info-border bg-info-subtle"></span>
    Space on each side of the line
  </p>
  <ul class="docs-dividers mt-item divide-y divide-border">
    <?php foreach ($dividers as $divider): ?>
      <li class="grid gap-item py-group">
        <div>
          <h3 class="text-group-title text-strong"><?= e($divider['title']); ?></h3>
          <p class="text-body"><?= e($divider['usage']); ?></p>
          <p class="mt-tight font-mono text-sm wrap-break-word"><?= e($divider['code']); ?></p>
        </div>
        <ul class="grid gap-item sm:grid-cols-3">
          <?php foreach ($divider['sizes'] as $density => [$size, $space_class]): ?>
            <li>
              <?php if ($divider['direction'] === 'horizontal'): ?>
                <div class="docs-divider-sample rounded-control border border-border bg-surface px-container py-row-y-md">
                  <p><?= e($divider['sample'][0]); ?></p>
                  <div class="docs-divider-space bg-info-subtle <?= e($space_class); ?>"></div>
                  <div class="docs-divider-line <?= e($divider['line']); ?>"></div>
                  <div class="docs-divider-space bg-info-subtle <?= e($space_class); ?>"></div>
                  <p><?= e($divider['sample'][1]); ?></p>
                </div>
              <?php else: ?>
                <div class="docs-divider-sample flex h-16 items-center rounded-control border border-border bg-surface px-container">
                  <p><?= e($divider['sample'][0]); ?></p>
                  <div class="docs-divider-space self-stretch bg-info-subtle <?= e($space_class); ?>"></div>
                  <div class="docs-divider-line <?= e($divider['line']); ?>"></div>
                  <div class="docs-divider-space self-stretch bg-info-subtle <?= e($space_class); ?>"></div>
                  <p><?= e($divider['sample'][1]); ?></p>
                </div>
              <?php endif; ?>
              <p class="mt-related text-sm font-medium text-strong"><?= e($densities[$density][0]); ?></p>
              <p class="font-mono text-sm text-muted"><?= e($size); ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Examples</h2>
  <p class="docs-section-description mt-tight leading-content text-body">All of these use the default density.</p>
  <div class="mt-item grid items-start gap-group sm:grid-cols-2">
    <figure>
      <div class="rounded-container border border-border bg-surface p-container">
        <p class="font-semibold text-strong">Follow-up visit</p>
        <p class="text-body">Sample details</p>
        <div class="mt-container flex flex-wrap gap-related border-t border-border pt-container">
          <?php component('button', ['label' => 'Confirm']); ?>
          <?php component('button', ['label' => 'Cancel', 'variant' => 'secondary']); ?>
        </div>
      </div>
      <figcaption class="mt-related text-hint text-muted">Block in a default card: mt-container pt-container</figcaption>
    </figure>
    <figure>
      <ul class="divide-y divide-border rounded-container border border-border bg-surface px-container">
        <li class="py-row-y-md">First item</li>
        <li class="py-row-y-md">Second item</li>
        <li class="py-row-y-md">Third item</li>
      </ul>
      <figcaption class="mt-related text-hint text-muted">Rows: the card border closes the list</figcaption>
    </figure>
    <figure>
      <ol class="divide-y divide-dashed divide-border rounded-container border border-border bg-surface px-container">
        <?php foreach ($steps as $step => $step_status): ?>
          <li class="flex items-center justify-between gap-item py-row-y-md">
            <?= e($step); ?>
            <?php component('badge', ['label' => $step_status, 'variant' => $step_status === 'Done' ? 'success' : 'neutral']); ?>
          </li>
        <?php endforeach; ?>
      </ol>
      <figcaption class="mt-related text-hint text-muted">Items: a dashed line inside one group</figcaption>
    </figure>
    <figure>
      <dl class="grid grid-cols-3 divide-x divide-border rounded-container border border-border bg-surface py-row-y-lg tabular-nums">
        <?php foreach (['Day' => '8', 'Week' => '42', 'Month' => '128'] as $period => $total): ?>
          <div class="px-container">
            <dt class="text-hint text-muted"><?= e($period); ?></dt>
            <dd class="text-section-title text-strong"><?= e($total); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <figcaption class="mt-related text-hint text-muted">Columns: px-container on each one. Sample numbers.</figcaption>
    </figure>
    <figure>
      <div class="flex items-center gap-3 rounded-container border border-border bg-surface p-container text-sm">
        <span>Room 2</span>
        <span class="h-4 w-px bg-border" aria-hidden="true"></span>
        <span>10:30</span>
        <span class="h-4 w-px bg-border" aria-hidden="true"></span>
        <span>30 minutes</span>
      </div>
      <figcaption class="mt-related text-hint text-muted">Inline: gap-3 on both sides</figcaption>
    </figure>
    <figure>
      <div class="flex items-center gap-3 rounded-container border border-border bg-surface p-container">
        <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
        <span class="text-hint text-muted">or</span>
        <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
      </div>
      <figcaption class="mt-related text-hint text-muted">With a label: between two alternatives</figcaption>
    </figure>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Rules</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Every divider uses --color-border.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <?php foreach ($rules as $rule): ?>
      <li><?= e($rule); ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Meaning</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Most dividers are decoration, so CSS is enough.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Use border or divide utilities when a heading or list already shows the structure.</li>
    <li>Use &lt;hr class="border-border"&gt; when the topic changes and no heading says so. Screen readers announce it.</li>
    <li>Add aria-hidden="true" to lines drawn with an empty span.</li>
  </ul>
</section>
