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
  'active'  => ['In progress', 'info'],
  'planned' => ['Planned', 'neutral'],
  'blocked' => ['Blocked', 'danger'],
  'done'    => ['Done', 'success'],
];
$filter       = $_GET['status'] ?? 'all';
$filter       = is_string($filter) && isset($states[$filter]) ? $filter : 'all';
$visible      = array_filter($tasks, fn ($task) => $filter === 'all' || $task['status'] === $filter);
$filters      = ['all' => ['All']] + $states;
$priorities   = ['P1' => 'warning', 'P2' => 'info', 'P3' => 'neutral'];
$gallery      = $plan['gallery'];
$candidates   = $plan['components'];
$completed    = count(array_filter($candidates, fn ($item) => $item[1] === 'done'));
$block_tasks  = array_merge([], ...array_values($plan['blocks']));
$count_done   = fn (array $items): int => count(array_keys(array_column($items, 'status'), 'done', true));

// A dot marks a status, so it stands apart from a priority.
$status_badge = fn ($status) => ['label' => $states[$status][0], 'variant' => $states[$status][1], 'dot' => true];
$count_text   = fn ($count, $of) => '<span class="text-sm leading-6 text-muted tabular-nums">'
  . e($count) . ' of ' . e($of) . ' done</span>';

// Each task opens and closes like an accordion item.
$details_classes = class_names(
  'group/section [interpolate-size:allow-keywords]',
  'details-content:h-0 details-content:overflow-y-clip open:details-content:h-auto',
  'details-content:transition-[height,content-visibility] details-content:transition-discrete',
  'details-content:duration-normal details-content:ease-move motion-reduce:details-content:transition-none'
);
$summary_classes = class_names(
  'flex cursor-pointer list-none items-start gap-related rounded-control py-row-y-lg',
  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 [&::-webkit-details-marker]:hidden'
);

// Looks like a small secondary icon button. A real button inside a summary would not open the task.
$toggle_classes  = class_names(
  'inline-flex size-control-sm shrink-0 items-center justify-center rounded-control border border-border-overlay',
  'bg-surface bg-clip-padding text-strong shadow-raised transition-colors duration-fast hover:bg-hover active:bg-pressed'
);
$chevron_classes = class_names(
  'transition-transform duration-normal ease-move group-open/section:rotate-90 motion-reduce:transition-none'
);

// Name and count of a group of blocks. Muted text is one shade darker here, for 4.5:1 on the gray band.
$group_classes   = class_names(
  'flex items-center justify-between gap-related bg-muted px-(--card-spacing) py-row-y-sm',
  '[--text-color-muted:var(--text-color-neutral-muted)]'
);

// One row of a task list. Set $in_group when the list has its own heading, so the title goes one level down.
$render_task = function (array $task, bool $open, bool $in_group = false) use (
  $details_classes,
  $summary_classes,
  $toggle_classes,
  $chevron_classes,
  $status_badge
): void {
?>
  <?php ob_start(); ?>
  <p><?= e($task['detail']); ?></p>
  <?php if (!empty($task['work'])): ?>
    <ul class="mt-related grid list-disc gap-tight pl-5">
      <?php foreach ($task['work'] as $item): ?>
        <li><?= e($item); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php if (!empty($task['link'])): ?>
    <p class="development-task-link mt-related">
      <?php component('link', [
        'label'      => 'View in the docs',
        'href'       => url($task['link']),
        'class'      => 'text-strong',
        'attributes' => ['aria-label' => 'View in the docs: ' . $task['title']],
      ]); ?>
    </p>
  <?php endif; ?>
  <p class="mt-related font-mono text-sm text-muted"><?= e($task['code']); ?></p>
  <?php $task_body = ob_get_clean(); ?>

  <?php // The summary holds the row padding, so the whole row opens the task. ?>
  <li class="px-(--card-spacing)">
    <details class="<?= e($details_classes); ?>"<?= attributes(['open' => $open]); ?>>
      <summary class="<?= e($summary_classes); ?>">
        <span class="<?= e($toggle_classes); ?>" aria-hidden="true">
          <?php component('icon', ['name' => 'chevron-right', 'size' => 'sm', 'class' => $chevron_classes]); ?>
        </span>
        <?php if ($in_group): ?>
          <h4 class="min-w-0 py-1 text-label text-strong"><?= e($task['title']); ?></h4>
        <?php else: ?>
          <h3 class="min-w-0 py-1 text-label text-strong"><?= e($task['title']); ?></h3>
        <?php endif; ?>
        <?php component('badge', $status_badge($task['status']) + ['class' => 'mt-0.5 ml-auto shrink-0']); ?>
      </summary>
      <div class="-mt-inset pb-row-y-lg pl-9"><?= $task_body; ?></div>
    </details>
  </li>
<?php
};
?>
<header class="flex flex-wrap items-center justify-between gap-item">
  <div>
    <p class="flex items-center gap-related text-muted">
      Acuan <?php component('badge', ['label' => 'main']); ?>
    </p>
    <h1 class="mt-tight text-page-title text-strong">Development dashboard</h1>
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

<section class="mt-group" id="font-preview">
  <?php include APP_ROOT . '/layouts/partials/font-picker.php'; ?>
</section>

<?php ob_start(); ?>
<div class="flex items-end justify-between gap-item">
  <strong class="text-3xl font-semibold text-strong tabular-nums"><?= e($percent); ?>%</strong>
  <span class="tabular-nums"><?= e($done); ?> of <?= e($total); ?> tasks done</span>
</div>
<div class="mt-related flex gap-tight" aria-hidden="true">
  <?php for ($index = 0; $index < $total; $index++): ?>
    <span class="h-2 flex-1 rounded-full <?= $index < $done ? 'bg-inverse' : 'bg-hover'; ?>"></span>
  <?php endfor; ?>
</div>
<p class="mt-item text-hint text-muted">
  Last reviewed <time datetime="<?= e($plan['reviewed']); ?>"><?= e(date('j M Y', strtotime($plan['reviewed']))); ?></time>
</p>
<?php $sprint_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<ul class="grid gap-item">
  <?php foreach ($candidates as $name => [$priority, $status, $purpose]): ?>
    <li>
      <div class="flex flex-wrap items-center gap-related">
        <?php component('badge', ['label' => $priority, 'variant' => $priorities[$priority]]); ?>
        <h3 class="flex-1 text-label text-strong"><?= e($name); ?></h3>
        <?php component('badge', $status_badge($status)); ?>
      </div>
      <p class="mt-tight"><?= e($purpose); ?></p>
    </li>
  <?php endforeach; ?>
</ul>
<?php $candidates_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<ul class="grid gap-item">
  <?php foreach ($plan['consider'] as $name => $purpose): ?>
    <li>
      <h3 class="text-label text-strong"><?= e($name); ?></h3>
      <p><?= e($purpose); ?></p>
    </li>
  <?php endforeach; ?>
</ul>
<?php $consider_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<ul class="grid gap-item">
  <?php foreach ($plan['later'] as $priority => $items): ?>
    <?php foreach ($items as $item): ?>
      <li class="flex items-start gap-related">
        <?php component('badge', ['label' => $priority, 'variant' => $priorities[$priority]]); ?>
        <span class="py-0.5"><?= e($item); ?></span>
      </li>
    <?php endforeach; ?>
  <?php endforeach; ?>
</ul>
<?php $later_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<nav class="flex flex-wrap gap-related" aria-label="Filter tasks by status">
  <?php foreach ($filters as $key => [$label]): ?>
    <?php component('button', [
      'label'      => $label,
      'count'      => $key === 'all' ? $total : ($counts[$key] ?? 0),
      'href'       => url('development') . ($key === 'all' ? '' : '?status=' . $key) . '#tasks',
      'variant'    => $filter === $key ? 'dark' : 'secondary',
      'size'       => 'sm',
      'attributes' => $filter === $key ? ['aria-current' => 'page'] : [],
    ]); ?>
  <?php endforeach; ?>
</nav>
<?php // Negative margins take the dividers to the card edges. ?>
<div class="-mx-(--card-spacing) mt-item border-t border-border">
  <?php if (!$visible): ?>
    <?php component('empty', ['title' => 'No tasks match this filter', 'icon' => 'list-checks']); ?>
  <?php else: ?>
    <ul class="divide-y divide-border">
      <?php foreach ($visible as $task): ?>
        <?php $render_task($task, $task['status'] !== 'done'); ?>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php $tasks_content = ob_get_clean(); ?>

<?php // In the content, not the card description, so the count beside the title does not narrow it on phones. ?>
<?php ob_start(); ?>
<p class="-mt-inset">
  One task for each block. Start with the library and the Product listing, finish Ecommerce, then build Marketing as one
  landing page.
</p>
<?php // Negative margins take the dividers to the card edges. Only a task in progress or blocked starts open. ?>
<div class="-mx-(--card-spacing) mt-item divide-y divide-border border-t border-border">
  <?php foreach ($plan['blocks'] as $group => $group_tasks): ?>
    <section>
      <div class="<?= e($group_classes); ?>">
        <h3 class="text-group-title text-strong"><?= e($group); ?></h3>
        <?= $count_text($count_done($group_tasks), count($group_tasks)); ?>
      </div>
      <ul class="divide-y divide-border border-t border-border">
        <?php foreach ($group_tasks as $task): ?>
          <?php $render_task($task, in_array($task['status'], ['active', 'blocked'], true), true); ?>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
</div>
<?php $blocks_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<p class="-mt-inset">
  Browse and try component variants on one page. Reuse live demos and link back to the existing docs.
</p>
<dl class="mt-item grid gap-item lg:grid-cols-3">
  <?php foreach ($gallery['layouts'] as $columns => $examples): ?>
    <div>
      <dt class="font-medium text-strong"><?= e($columns); ?></dt>
      <dd class="mt-tight"><?= e($examples); ?></dd>
    </div>
  <?php endforeach; ?>
</dl>
<p class="mt-item text-hint text-muted">Stack demos in a single column on mobile.</p>
<?php $gallery_content = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="flex gap-related">
  <?php component('badge', ['label' => $gallery['priority'], 'variant' => $priorities[$gallery['priority']]]); ?>
  <?php component('badge', $status_badge($gallery['status'])); ?>
</div>
<?php $gallery_badges = ob_get_clean(); ?>

<div class="mt-group grid gap-group lg:grid-cols-3">
  <div class="grid min-w-0 content-start gap-group">
    <section>
      <?php component('card', [
        'title'         => $plan['goal'],
        'heading_level' => 2,
        'description'   => $plan['sprint'],
        'content'       => $sprint_content,
      ]); ?>
    </section>
    <section id="new-components">
      <?php component('card', [
        'title'         => 'New components',
        'heading_level' => 2,
        'header_action' => $count_text($completed, count($candidates)),
        'content'       => $candidates_content,
      ]); ?>
    </section>
    <section>
      <?php component('card', [
        'title'         => 'Components to review',
        'heading_level' => 2,
        'description'   => 'These proposals are outside the current sprint.',
        'content'       => $consider_content,
      ]); ?>
    </section>
    <section>
      <?php component('card', ['title' => 'Up next', 'heading_level' => 2, 'content' => $later_content]); ?>
    </section>
  </div>

  <div class="grid min-w-0 content-start gap-group lg:col-span-2">
    <section id="tasks">
      <?php component('card', [
        'title'         => 'Phase 1 · UI sprint tasks',
        'heading_level' => 2,
        'content'       => $tasks_content,
      ]); ?>
    </section>
    <section id="blocks">
      <?php component('card', [
        'title'         => 'Phase 2 · Blocks library',
        'heading_level' => 2,
        'header_action' => $count_text($count_done($block_tasks), count($block_tasks)),
        'content'       => $blocks_content,
      ]); ?>
    </section>
    <section id="ui-gallery">
      <?php component('card', [
        'title'         => 'UI Gallery',
        'heading_level' => 2,
        'header_action' => $gallery_badges,
        'content'       => $gallery_content,
      ]); ?>
    </section>
  </div>
</div>
