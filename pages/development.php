<?php
$page_title   = 'Development';
$page_current = 'development';
$plan         = require APP_ROOT . '/documentation/roadmap.php';
$tasks        = $plan['tasks'];
$total        = count($tasks);
$counts       = array_count_values(array_column($tasks, 'status'));
$done         = $counts['done'] ?? 0;
$percent      = $total ? round(100 * $done / $total) : 0;
$states       = [
  'active'  => ['In progress', 'info', 'circle-dot', 'text-info'],
  'planned' => ['Planned', 'neutral', 'clock', 'text-muted'],
  'blocked' => ['Blocked', 'danger', 'circle-alert', 'text-danger'],
  'done'    => ['Done', 'success', 'circle-check', 'text-success'],
];
$filter       = $_GET['status'] ?? 'all';
$filter       = is_string($filter) && isset($states[$filter]) ? $filter : 'all';
$visible      = array_filter($tasks, fn ($task) => $filter === 'all' || $task['status'] === $filter);
$filters      = ['all' => ['All']] + $states;
$priorities   = ['P1' => 'warning', 'P2' => 'info', 'P3' => 'neutral'];
$gallery      = $plan['gallery'];
$candidates   = $plan['components'];
$completed    = count(array_filter($candidates, fn ($item) => $item[1] === 'done'));
$block_states = array_merge([], ...array_map('array_values', array_values($plan['blocks'])));
$blocks_done  = count(array_keys($block_states, 'done', true));
?>
<header class="flex flex-wrap items-center justify-between gap-item">
  <div>
    <p class="flex items-center gap-related text-muted">
      Acuan <?php component('badge', ['label' => 'main']); ?>
    </p>
    <h1 class="mt-tight text-3xl font-semibold tracking-tight text-strong">Development dashboard</h1>
  </div>
  <div class="flex flex-wrap gap-related">
    <?php component('button', [
      'label'   => 'View Blocks Plan',
      'href'    => '#blocks',
      'variant' => 'secondary',
    ]); ?>
    <?php component('button', [
      'label'   => 'View UI Gallery Plan',
      'href'    => '#ui-gallery',
      'variant' => 'secondary',
    ]); ?>
    <?php component('button', [
      'label'         => 'View Design System',
      'href'          => url('docs/overview'),
      'variant'       => 'secondary',
      'icon'          => 'arrow-right',
      'icon_position' => 'end',
    ]); ?>
  </div>
</header>

<div class="mt-group grid gap-group lg:grid-cols-3">
  <div>
    <section class="rounded-container-lg bg-ink p-container-lg text-on-ink">
      <p class="text-on-ink-body"><?= e($plan['sprint']); ?></p>
      <h2 class="mt-tight text-xl font-semibold"><?= e($plan['goal']); ?></h2>
      <div class="mt-group flex items-center justify-between gap-item">
        <strong class="text-4xl font-semibold"><?= e($percent); ?>%</strong>
        <span><?= e($done); ?> of <?= e($total); ?> tasks done</span>
      </div>
      <div class="mt-related flex gap-tight" aria-hidden="true">
        <?php for ($index = 0; $index < $total; $index++): ?>
          <span class="h-2 flex-1 rounded-full <?= $index < $done ? 'bg-surface' : 'bg-inverse-hover'; ?>"></span>
        <?php endfor; ?>
      </div>
      <p class="mt-group text-sm text-on-ink-body">
        Last reviewed <time datetime="<?= e($plan['reviewed']); ?>"><?= e(date('j M Y', strtotime($plan['reviewed']))); ?></time>
      </p>
    </section>
    <section class="mt-group rounded-container-lg border border-border bg-surface p-container" id="new-components">
      <div class="flex flex-wrap items-center justify-between gap-related">
        <h2 class="text-xl font-semibold text-strong">New components</h2>
        <span class="text-sm text-muted"><?= e($completed); ?> of <?= e(count($candidates)); ?> done</span>
      </div>
      <ul class="mt-item grid gap-item">
        <?php foreach ($candidates as $name => [$priority, $status, $purpose]): ?>
          <?php [$label, $variant] = $states[$status]; ?>
          <li>
            <div class="flex flex-wrap items-center gap-related">
              <?php component('badge', ['label' => $priority, 'variant' => $priorities[$priority]]); ?>
              <h3 class="flex-1 text-base font-medium text-strong"><?= e($name); ?></h3>
              <?php component('badge', ['label' => $label, 'variant' => $variant]); ?>
            </div>
            <p class="mt-tight text-body"><?= e($purpose); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <section class="mt-group rounded-container-lg border border-border bg-surface p-container">
      <h2 class="text-xl font-semibold text-strong">Components to review</h2>
      <p class="mt-tight text-body">These proposals are outside the current sprint.</p>
      <ul class="mt-item grid gap-related">
        <?php foreach ($plan['consider'] as $name => $purpose): ?>
          <li>
            <h3 class="text-base font-medium text-strong"><?= e($name); ?></h3>
            <p class="text-body"><?= e($purpose); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <section class="mt-group rounded-container-lg border border-border bg-surface p-container">
      <h2 class="text-xl font-semibold text-strong">Up next</h2>
      <ul class="mt-item grid gap-item">
        <?php foreach ($plan['later'] as $priority => $items): ?>
          <?php foreach ($items as $item): ?>
            <li class="flex items-start gap-related">
              <?php component('badge', ['label' => $priority, 'variant' => $priorities[$priority]]); ?>
              <span class="py-0.5"><?= e($item); ?></span>
            </li>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>

  <div class="lg:col-span-2">
    <section class="rounded-container-lg border border-border bg-surface" id="tasks">
      <div class="border-b border-border p-container">
        <h2 class="text-xl font-semibold text-strong">Phase 1 · UI sprint tasks</h2>
        <nav class="mt-item flex flex-wrap gap-related" aria-label="Filter tasks by status">
          <?php foreach ($filters as $key => [$label]): ?>
            <?php component('button', [
              'label'      => $label . ' (' . ($key === 'all' ? $total : ($counts[$key] ?? 0)) . ')',
              'href'       => url('development') . ($key === 'all' ? '' : '?status=' . $key) . '#tasks',
              'variant'    => $filter === $key ? 'dark' : 'secondary',
              'size'       => 'sm',
              'attributes' => $filter === $key ? ['aria-current' => 'page'] : [],
            ]); ?>
          <?php endforeach; ?>
        </nav>
      </div>
      <?php if (!$visible): ?>
        <p class="p-container-lg">No tasks match this filter.</p>
      <?php else: ?>
        <ul class="divide-y divide-border">
          <?php foreach ($visible as $task): ?>
            <?php [$label, $variant, $icon, $color] = $states[$task['status']]; ?>
            <li class="flex items-start gap-related p-container">
              <?php component('icon', ['name' => $icon, 'class' => 'mt-0.5 shrink-0 ' . $color]); ?>
              <div class="flex-1">
                <div class="flex flex-wrap items-center justify-between gap-related">
                  <h3 class="py-0.5 text-base font-medium text-strong"><?= e($task['title']); ?></h3>
                  <?php component('badge', ['label' => $label, 'variant' => $variant]); ?>
                </div>
                <p class="mt-tight text-body"><?= e($task['detail']); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="mt-group rounded-container-lg border border-border bg-surface p-container" id="blocks">
      <div class="flex flex-wrap items-center justify-between gap-related">
        <h2 class="text-xl font-semibold text-strong">Phase 2 · Blocks library</h2>
        <span class="text-sm text-muted"><?= e($blocks_done); ?> of <?= e(count($block_states)); ?> done</span>
      </div>
      <p class="mt-tight text-body">
        Start after the UI review, fixes and component checks are complete.
        Build a landing page first, with a live preview and copyable PHP for each section.
      </p>
      <ul class="mt-item grid gap-item">
        <?php foreach ($plan['blocks'] as $category => $blocks): ?>
          <?php $category_done = count(array_keys($blocks, 'done', true)); ?>
          <li>
            <div class="flex items-center justify-between gap-related">
              <h3 class="text-base font-semibold text-strong"><?= e($category); ?></h3>
              <span class="text-sm text-muted"><?= e($category_done); ?> / <?= e(count($blocks)); ?></span>
            </div>
            <ul class="mt-tight flex flex-wrap gap-related">
              <?php foreach ($blocks as $name => $status): ?>
                <li>
                  <?php component('badge', [
                    'label'   => $name . ($status === 'planned' ? '' : ' · ' . $states[$status][0]),
                    'variant' => $states[$status][1],
                  ]); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="mt-group rounded-container-lg border border-border bg-surface p-container" id="ui-gallery">
      <div class="flex flex-wrap items-center gap-related">
        <h2 class="flex-1 text-xl font-semibold text-strong">UI Gallery</h2>
        <?php component('badge', [
          'label'   => $gallery['priority'],
          'variant' => $priorities[$gallery['priority']],
        ]); ?>
        <?php component('badge', [
          'label'   => $states[$gallery['status']][0],
          'variant' => $states[$gallery['status']][1],
        ]); ?>
      </div>
      <p class="mt-tight text-body">
        Browse and try component variants on one page. Reuse live demos and link back to the existing docs.
      </p>
      <dl class="mt-item grid gap-item lg:grid-cols-3">
        <?php foreach ($gallery['layouts'] as $columns => $examples): ?>
          <div>
            <dt class="font-medium text-strong"><?= e($columns); ?></dt>
            <dd class="mt-tight text-body"><?= e($examples); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <p class="mt-item text-body">Stack demos in a single column on mobile.</p>
    </section>
  </div>
</div>
