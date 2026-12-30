<?php
/**
 * Project monitor for the owner: the next task, what waits for a decision, and the way to the end.
 * Everything comes from docs/, which is updated with every task. See data/project.php.
 */
require_once __DIR__ . '/data/data.php';
require_once __DIR__ . '/data/project.php';
require_once __DIR__ . '/data/flows.php';
require_once __DIR__ . '/partials/flow-markdown.php';
require_once __DIR__ . '/partials/page-shell.php';

$head_noindex  = true;
$page_title    = 'Project | RR HairClinic';
$page_current  = 'project';
$page_has_band = true;

// Status in TASKS.md => [what it means for the owner, dot color, step of the task]. The steps are in $steps.
$status_texts = [
  'Backlog'          => ['Not started', 'neutral', 0],
  'Ready'            => ['Waiting for your approval', 'warning', 1],
  'Assigned'         => ['Approved, about to start', 'info', 2],
  'In Progress'      => ['Being built', 'info', 2],
  'Changes Required' => ['Being corrected', 'info', 2],
  'In Review'        => ['In review', 'info', 3],
  'Blocked'          => ['Stopped, needs your decision', 'danger', null],
  'Completed'        => ['Done', 'success', 4],
];
$steps        = ['Plan', 'Approval', 'Build', 'Review', 'Done'];

$tasks      = project_tasks();
$milestones = project_milestones($tasks);
$points     = project_points($tasks);
$percent    = $points['total'] > 0 ? (int) round($points['done'] / $points['total'] * 100) : 0;
$spec       = project_spec();
$task       = $spec === null ? null : ($tasks[$spec['id']] ?? null);
$has_task   = $task !== null && $task['status'] !== 'Completed';
$sections   = $spec['sections'] ?? [];
$upcoming   = project_upcoming($tasks, 3);
$questions  = project_list(project_sections(project_markdown('project/REQUIREMENTS'))['Not decided'] ?? '');
$activity   = array_slice(project_list(project_sections(project_markdown('management/PROGRESS'))['Updates'] ?? ''), 0, 5);
// 29 December 2026 => 29 Dec 2026.
$activity   = preg_replace('/^(\d{1,2} [A-Z][a-z]{2})[a-z]*( \d{4}):/', '$1$2:', $activity);

$owner_tasks = array_filter(
  $tasks,
  fn (array $item): bool => $item['assignee'] === 'Owner' && $item['status'] !== 'Completed'
);
$blocked     = array_filter($tasks, fn (array $item): bool => $item['status'] === 'Blocked');
$in_review   = array_filter($tasks, fn (array $item): bool => $item['status'] === 'In Review');

// What stops the work until the owner answers.
$waiting = array_map(fn (array $item): array => [
  'title' => 'Unblock ' . $item['id'],
  'text'  => $item['title'],
], array_values($blocked));
if ($has_task && $task['status'] === 'Ready') {
  array_unshift($waiting, ['title' => 'Approve or change ' . $task['id'], 'text' => $task['title']]);
}
foreach ($in_review as $item) {
  $waiting[] = ['title' => 'Review ' . $item['id'], 'text' => $item['title']];
}
if ($in_review !== []) {
  $waiting[] = ['title' => 'Commit what you accept', 'text' => 'The next task cannot start while its files have uncommitted changes.'];
}

// The milestone being worked on: the first one with work left. It starts open.
$current_number = null;
foreach ($milestones as $milestone) {
  if (count_completed($milestone['tasks']) < count($milestone['tasks'])) {
    $current_number = $milestone['number'];
    break;
  }
}

$list_html = function (array $items): string {
  $html = array_map(fn (string $item): string => '<li class="pl-1">' . flow_inline_html($item) . '</li>', $items);

  return '<ul class="grid max-w-reading list-outside list-disc gap-related pl-indent-list marker:text-muted">'
    . implode('', $html) . '</ul>';
};

// The spec describes the plan. Once the task is built, the criteria in TASKS.md say what to check, as the result may differ.
$detail_lists = $has_task && $task['status'] === 'In Review'
  ? ['What to check' => $task['criteria']]
  : [
    'What will change'      => project_list($sections['Required change'] ?? ''),
    'Files that may change' => project_list($sections['Allowed files'] ?? ''),
    'How we know it works'  => project_list($sections['Acceptance criteria'] ?? ''),
  ];

$details = [];
foreach ($detail_lists as $title => $items) {
  if ($items !== []) {
    $details[] = ['title' => $title, 'content' => $list_html($items)];
  }
}

// Each accordion item is a tile, and stays open when another one opens. Put it in a wrapper with -mx-container and
// -mb-container: that leaves 8px around the tiles, like the tiles of page_section_card().
$tile_accordion = [
  'multiple' => true,
  'variant'  => 'bordered',
  'class'    => 'grid gap-tight divide-y-0! rounded-none! border-0! bg-transparent! [&>.accordion-item]:rounded-container [&>.accordion-item]:bg-muted [&_.accordion-panel]:text-sm [&_code]:bg-surface',
];

$milestone_items = [];
foreach ($milestones as $milestone) {
  $is_current       = $milestone['number'] === $current_number;
  $is_done          = count_completed($milestone['tasks']) === count($milestone['tasks']);
  $milestone_points = project_points($milestone['tasks']);
  // A tick takes the place of the number once every task is done.
  $milestone_start  = $is_done
    ? component_html('status', ['label' => 'Done', 'label_hidden' => true, 'variant' => 'success', 'icon' => 'check'])
    : '<span class="w-4 text-center tabular-nums">' . e($milestone['number']) . '</span>';
  ob_start();
  ?>
  <p class="max-w-reading"><span class="font-medium text-strong">Finished when:</span> <?= flow_inline_html($milestone['done_when']); ?>.</p>
  <ul class="project-tasks mt-item" role="list">
    <?php foreach ($milestone['tasks'] as $item): ?>
      <?php [$label, $variant] = $status_texts[$item['status']] ?? [$item['status'], 'neutral']; ?>
      <li
        class="project-task grid gap-related border-t border-border py-row-y-md sm:grid-cols-4 sm:gap-item js-project-task"
        data-part="<?= e($milestone['number'] . '. ' . $milestone['title']); ?>"
      >
        <div class="grid content-start gap-tight sm:col-span-3">
          <p class="font-medium text-strong"><?= e($item['title']); ?></p>
          <p class="max-w-reading"><?= flow_inline_html($item['description']); ?></p>
          <p class="font-mono text-sm text-muted"><?= e($item['id']); ?></p>
        </div>
        <?php component('status', ['label' => $label, 'variant' => $variant, 'class' => 'self-start sm:justify-self-end']); ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
  $milestone_items[] = [
    'title'   => $milestone['title'],
    'start'   => $milestone_start,
    'meta'    => $milestone_points['done'] . ' of ' . $milestone_points['total'] . ' points',
    'content' => ob_get_clean(),
    'open'    => $is_current,
  ];
}

$updated_at = (new DateTime('@' . project_updated_at()))->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'));

$menu_links = [
  'next'      => ['label' => 'Next Task', 'icon' => 'play'],
  'roadmap'   => ['label' => 'Roadmap', 'icon' => 'list-checks'],
  'questions' => ['label' => 'Questions', 'icon' => 'message-square'],
  'activity'  => ['label' => 'Activity', 'icon' => 'clock'],
];

// Header: overall progress.
ob_start();
?>
<div class="project-progress grid gap-item self-end">
  <p class="flex items-baseline gap-related">
    <span class="text-5xl font-display text-strong tabular-nums"><?= $percent; ?>%</span>
    <span class="text-base">of the client site is done</span>
  </p>
  <div class="h-2 overflow-hidden rounded-full bg-border" aria-hidden="true">
    <div class="h-full rounded-full bg-primary" style="width: <?= $percent; ?>%"></div>
  </div>
  <p class="text-base">
    <?= $points['done']; ?> of <?= $points['total']; ?> points. Bigger tasks count for more.
    Updated <?= e($updated_at->format('j M Y, g:i a')); ?>.
  </p>
</div>
<?php
$header_media = ob_get_clean();

// Side panel: what the owner must answer, then what follows.
ob_start();
?>
<section class="project-waiting grid gap-item" aria-labelledby="project-waiting-title">
  <h2 class="text-2xl font-display font-semibold text-strong" id="project-waiting-title">Waiting for You</h2>
  <?php if ($waiting === []): ?>
    <p>Nothing right now. Work can continue.</p>
  <?php else: ?>
    <ul class="grid gap-item" role="list">
      <?php foreach ($waiting as $item): ?>
        <li class="grid gap-tight">
          <p class="font-medium text-strong"><?= e($item['title']); ?></p>
          <p><?= e($item['text']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
<?php if ($upcoming !== []): ?>
  <section class="project-upcoming grid gap-item border-t border-border pt-group" aria-labelledby="project-upcoming-title">
    <h2 class="text-lg font-semibold text-strong" id="project-upcoming-title">After That</h2>
    <ol class="grid list-outside list-decimal gap-related pl-indent-list marker:text-body">
      <?php foreach ($upcoming as $item): ?>
        <li class="pl-1"><?= e($item['title']); ?></li>
      <?php endforeach; ?>
    </ol>
  </section>
<?php endif; ?>
<?php
$side_content = ob_get_clean();

// The next task.
$next_title = 'No Task Is Planned';
$next_text  = 'Send “What’s next?” in the chat to get a proposal.';
$next_html  = '';

if ($has_task) {
  [$status_label, $status_variant, $current_step] = $status_texts[$task['status']] ?? [$task['status'], 'neutral', null];

  $next_title = $task['title'];
  $next_text  = '';
  $goal       = preg_replace('/\s*\n\s*/', ' ', $sections['Goal'] ?? $task['description']);
  ob_start();
  ?>
  <div class="grid gap-group">
    <div class="grid gap-related">
      <div class="flex flex-wrap items-center gap-x-item gap-y-tight">
        <?php component('status', ['label' => $status_label, 'variant' => $status_variant, 'class' => 'font-medium text-strong']); ?>
        <span class="font-mono text-sm text-body"><?= e($task['id']); ?></span>
      </div>
      <p class="max-w-reading"><?= flow_inline_html($goal); ?></p>
    </div>
    <ol class="project-steps grid grid-cols-5 gap-related" role="list" aria-label="Steps of this task">
      <?php foreach ($steps as $index => $step): ?>
        <?php $is_reached = $current_step !== null && $index <= $current_step; ?>
        <li class="grid gap-related"<?= attributes(['aria-current' => $index === $current_step ? 'step' : '']); ?>>
          <span class="h-1 rounded-full <?= $is_reached ? 'bg-primary' : 'bg-border'; ?>" aria-hidden="true"></span>
          <span class="text-sm <?= $index === $current_step ? 'font-medium text-strong' : 'text-body'; ?>"><?= e($step); ?></span>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php if ($task['status'] === 'Ready'): ?>
      <div class="project-answer grid gap-related">
        <h3 class="text-base font-semibold text-strong">To start this task, send this message in the chat</h3>
        <?php component('code-block', ['code' => 'Approve ' . $task['id'], 'label' => 'Message that approves the task', 'language' => 'text']); ?>
        <p>Nothing is built until you approve it. To change the plan, describe what you want instead.</p>
      </div>
    <?php endif; ?>
    <?php if ($details !== []): ?>
      <div class="project-details -mx-container -mb-container">
        <?php component('accordion', ['id' => 'project-details', 'items' => $details] + $tile_accordion); ?>
      </div>
    <?php endif; ?>
  </div>
  <?php
  $next_html = ob_get_clean();
}

// The roadmap, with a finder for its tasks. See project-finder.js.
ob_start();
?>
<div class="project-roadmap grid gap-item js-project-roadmap">
  <div class="grid gap-related noscript:hidden">
    <?php component('input-group', [
      'id'         => 'project-finder',
      'label'      => 'Find a task',
      'type'       => 'search',
      'start'      => [['icon' => 'search']],
      'class'      => 'project-finder js-project-finder',
      'attributes' => ['placeholder' => 'Title, ID or status', 'autocomplete' => 'off'],
    ]); ?>
    <p class="project-finder-status text-sm empty:sr-only js-project-status" role="status"></p>
  </div>
  <div class="project-milestones -mx-container -mb-container">
    <?php component('accordion', ['id' => 'project-milestones', 'items' => $milestone_items] + $tile_accordion); ?>
  </div>
</div>
<?php
$roadmap_html = ob_get_clean();

$question_items = array_merge($questions, array_values(array_map(
  fn (array $item): string => 'Before launch: ' . lcfirst($item['description']) . '.',
  $owner_tasks
)));

$cards = [
  'next'      => [
    'title'       => $next_title,
    'description' => $next_text,
    'content'     => $next_html,
  ],
  'roadmap'   => [
    'title'       => 'Roadmap',
    'description' => count($milestones) . ' parts, in this order. Open one to see its tasks.',
    'content'     => $roadmap_html,
  ],
  'questions' => [
    'title'       => 'Questions That Can Wait',
    'description' => 'None of these holds up the work. Answer them in the chat when you are ready.',
    'content'     => $question_items === [] ? '<p>No open questions.</p>' : $list_html($question_items),
  ],
  'activity'  => [
    'title'   => 'Latest Activity',
    'content' => $activity === [] ? '<p>No activity yet.</p>' : $list_html($activity),
  ],
];

ob_start();
foreach ($cards as $id => $card) {
  ?>
  <section class="project-section scroll-mt-group" id="<?= e($id); ?>" aria-label="<?= e($menu_links[$id]['label']); ?>">
    <?php component('card', $card + ['heading_level' => 2, 'padding' => 'lg', 'class' => ORDER_CARD_TITLE]); ?>
  </section>
  <?php
}

page_shell([
  'header'  => [
    'eyebrow' => 'Project',
    'title'   => 'What Happens Next',
    'text'    => 'The next task, the decisions that wait for you, and how far the work has come.',
    'media'   => $header_media,
  ],
  'menu'    => ['label' => 'On this page', 'links' => $menu_links],
  'side'    => ['label' => 'Waiting for you', 'content' => $side_content],
  'content' => ob_get_clean(),
]);
