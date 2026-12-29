<?php

// Reads the project records from docs/. The page shows those files and keeps no data of its own.
// The field names are described at the top of docs/management/TASKS.md.

const PROJECT_DIR = APP_ROOT . '/docs/';

// Same points as .agents/skills/flow-pm/progress.php.
const TASK_POINTS = ['S' => 1, 'M' => 2, 'L' => 4];

function project_markdown(string $path): string
{
  $file = PROJECT_DIR . $path . '.md';

  return is_file($file) ? str_replace("\r\n", "\n", (string) file_get_contents($file)) : '';
}

/** Splits Markdown at its headings of one level: heading => text below it. */
function project_sections(string $markdown, int $level = 2): array
{
  $sections = [];

  foreach (array_slice(preg_split('/^#{' . $level . '} /m', $markdown), 1) as $part) {
    [$heading, $text]         = explode("\n", $part, 2) + [1 => ''];
    $sections[trim($heading)] = trim($text);
  }

  return $sections;
}

/** Items of the Markdown lists in a text, without the marker. Lines that continue an item are joined to it. */
function project_list(string $text): array
{
  preg_match_all('/^(?:-|\d+\.) (.+(?:\n {2,}\S.*)*)/m', $text, $matches);

  return array_map(fn (string $item): string => preg_replace('/\s*\n\s*/', ' ', $item), $matches[1]);
}

/** Every task, keyed by ID: id, title, milestone, status, size, assignee, depends_on, description and criteria. */
function project_tasks(): array
{
  $tasks = [];

  foreach (project_sections(project_markdown('management/TASKS')) as $milestone => $text) {
    foreach (project_sections($text, 3) as $heading => $body) {
      [$id, $title] = explode(' · ', $heading, 2) + [1 => ''];
      preg_match_all('/^- ([A-Z][a-z ]+): (.+)$/m', $body, $matches);
      $fields = array_combine($matches[1], $matches[2]);
      preg_match_all('/TASK-\d+/', $fields['Depends on'] ?? '', $depends_on);
      preg_match_all('/^  - (.+)$/m', $body, $criteria);

      $tasks[$id] = [
        'id'          => $id,
        'title'       => $title,
        'milestone'   => $milestone,
        'status'      => $fields['Status'] ?? 'Backlog',
        'size'        => $fields['Size'] ?? '-',
        'assignee'    => $fields['Assignee'] ?? '-',
        'depends_on'  => $depends_on[0],
        'description' => $fields['Description'] ?? '',
        'criteria'    => $criteria[1],
      ];
    }
  }

  return $tasks;
}

/** Milestones in working order, from the table in ROADMAP.md: number, title, done_when, why and tasks. */
function project_milestones(array $tasks): array
{
  preg_match_all(
    '/^\| \d+ \| M(\d+)\. (.+?)(?: \(.+?\))? \| (.+?) \| (.+?) \|$/m',
    project_markdown('project/ROADMAP'),
    $rows,
    PREG_SET_ORDER
  );

  return array_map(fn (array $row): array => [
    'number'    => (int) $row[1],
    'title'     => $row[2],
    'done_when' => $row[3],
    'why'       => $row[4],
    // M4 has the parts M4a to M4d in the task list.
    'tasks'     => array_filter(
      $tasks,
      fn (array $task): bool => preg_match('/^M' . $row[1] . '[a-z]?\./', $task['milestone']) === 1
    ),
  ], $rows);
}

/** Points done and in total. Completed tasks count, and tasks without a size do not. */
function project_points(array $tasks): array
{
  $points = ['done' => 0, 'total' => 0];

  foreach ($tasks as $task) {
    $size             = TASK_POINTS[$task['size']] ?? 0;
    $points['total'] += $size;
    $points['done']  += $task['status'] === 'Completed' ? $size : 0;
  }

  return $points;
}

function count_completed(array $tasks): int
{
  return count(array_filter($tasks, fn (array $task): bool => $task['status'] === 'Completed'));
}

/**
 * The tasks to start next, in the order of TASKS.md. Tasks that are already under way count as finished, and so does each
 * task of the result for those after it.
 */
function project_upcoming(array $tasks, int $limit): array
{
  $finished = array_keys(array_filter(
    $tasks,
    fn (array $task): bool => !in_array($task['status'], ['Backlog', 'Blocked'], true)
  ));
  $waiting  = array_filter(
    $tasks,
    fn (array $task): bool => $task['status'] === 'Backlog' && $task['assignee'] !== 'Owner'
  );
  $upcoming = [];

  while (count($upcoming) < $limit) {
    $ready = array_filter($waiting, fn (array $task): bool => array_diff($task['depends_on'], $finished) === []);
    if ($ready === []) {
      break;
    }

    $next       = reset($ready);
    $upcoming[] = $next;
    $finished[] = $next['id'];
    unset($waiting[$next['id']]);
  }

  return $upcoming;
}

/** The spec in NEXT-TASK.md: id and sections, or null when no task is planned. */
function project_spec(): ?array
{
  $markdown = project_markdown('management/NEXT-TASK');

  if (preg_match('/^- Task: (TASK-\d+)$/m', $markdown, $matches) !== 1) {
    return null;
  }

  return ['id' => $matches[1], 'sections' => project_sections($markdown)];
}

/** When a record last changed, as a Unix time. */
function project_updated_at(): int
{
  return max(array_map('filemtime', glob(PROJECT_DIR . 'management/*.md') ?: [__FILE__]));
}
