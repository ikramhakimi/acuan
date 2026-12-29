<?php

// Turns the Markdown used in flows/*.md into HTML: headings, paragraphs, lists, tasks, tables, code and Mermaid diagrams.
// It is not a full Markdown parser. All text is escaped, so HTML in a file shows as text.

/** HTML of a flow file. $flow is its slug, for the links in its diagrams. */
function flow_html(string $markdown, string $flow): string
{
  $lines   = explode("\n", $markdown);
  $count   = count($lines);
  $heading = 'Flow';
  $html    = '';
  $index   = 0;

  while ($index < $count) {
    $line = $lines[$index];

    if (trim($line) === '') {
      $index++;
      continue;
    }

    if (preg_match('/^```(\w*)/', $line, $matches) === 1) {
      $code = [];
      while (++$index < $count && strpos($lines[$index], '```') !== 0) {
        $code[] = $lines[$index];
      }
      $index++;
      $html .= $matches[1] === 'mermaid'
        ? flow_diagram_html(implode("\n", $code), $heading, $flow)
        : component_html('code-block', ['code' => implode("\n", $code)]);
      continue;
    }

    if (preg_match('/^(#{1,4}) (.+)$/', $line, $matches) === 1) {
      $heading = $matches[2];
      $html   .= flow_heading_html(strlen($matches[1]), $heading);
      $index++;
      continue;
    }

    if ($line[0] === '|') {
      $rows = [];
      while ($index < $count && ($lines[$index][0] ?? '') === '|') {
        $rows[] = array_map('trim', explode('|', trim(trim($lines[$index]), '|')));
        $index++;
      }
      $html .= flow_table_html($rows, $heading);
      continue;
    }

    if (preg_match('/^(-|\d+\.) /', $line) === 1) {
      $items = [];
      while ($index < $count) {
        $is_item = preg_match('/^(-|\d+\.) +/', $lines[$index], $matches) === 1;

        if ($is_item) {
          $items[] = [substr($lines[$index], strlen($matches[0]))];
        } elseif ($lines[$index] === '' || $lines[$index][0] === ' ') {
          $items[count($items) - 1][] = $lines[$index];
        } else {
          break;
        }
        $index++;
      }
      $html .= flow_list_html($items, $line[0] !== '-', $flow);
      continue;
    }

    $text = [];
    while ($index < $count && preg_match('/^(?!$|#{1,4} |```|\||- |\d+\. )/', $lines[$index]) === 1) {
      $text[] = trim($lines[$index]);
      $index++;
    }
    // A line that starts like a block but is not one, such as "|x" alone, must still move on.
    if ($text === []) {
      $text[] = $lines[$index++];
    }
    $html .= '<p class="max-w-reading text-base text-pretty">' . flow_inline_html(implode(' ', $text)) . '</p>';
  }

  return $html;
}

/** Code, bold, emphasis and links. Links to another flow file open its page. */
function flow_inline_html(string $text): string
{
  // Code is taken out first, so signs inside it stay as typed, and put back last, so bold text can hold code.
  $codes = [];
  $html  = preg_replace_callback('/`([^`]+)`/', function (array $matches) use (&$codes): string {
    $codes[] = '<code class="rounded-item bg-muted px-1 font-mono text-sm wrap-break-word text-strong">' . e($matches[1]) . '</code>';

    return "\x01" . (count($codes) - 1) . "\x02";
  }, $text);

  $html = preg_replace('/\*\*(.+?)\*\*/', '<strong class="font-semibold text-strong">$1</strong>', e($html));
  $html = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function (array $matches): string {
    return component_html('link', [
      'label' => html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8'),
      'href'  => flow_href(html_entity_decode($matches[2], ENT_QUOTES, 'UTF-8')),
      'class' => 'font-medium text-strong',
    ]);
  }, $html);

  return preg_replace_callback('/\x01(\d+)\x02/', fn (array $matches): string => $codes[(int) $matches[1]], $html);
}

/** "cart-drawer.md#rules" => "/acuan/flows/cart-drawer#rules". Other addresses stay the same. */
function flow_href(string $href): string
{
  if (preg_match('/^([\w-]+)\.md(#.*)?$/D', $href, $matches) !== 1) {
    return preg_match('/^(https?:|#|\/)/', $href) === 1 ? $href : '#';
  }

  return url($matches[1] === 'README' ? 'flows' : 'flows/' . $matches[1]) . ($matches[2] ?? '');
}

/** ID of a heading, made the way GitHub does it, so one link works in both places. */
function flow_heading_id(string $text): string
{
  return str_replace(' ', '-', preg_replace('/[^a-z0-9 _-]/', '', strtolower($text)));
}

function flow_heading_html(int $level, string $text): string
{
  $id      = e(flow_heading_id($text));
  $content = flow_inline_html($text);

  if ($level <= 2) {
    return '<h2 class="mt-group scroll-mt-group text-3xl font-display font-semibold text-strong" id="' . $id . '">' . $content . '</h2>';
  }

  return '<h3 class="mt-related scroll-mt-group text-2xl font-semibold text-strong" id="' . $id . '">' . $content . '</h3>';
}

/** $items is a list of lines per item. Lines after the first are blocks of their own, such as a nested list or table. */
function flow_list_html(array $items, bool $is_ordered, string $flow): string
{
  $html = '';

  foreach ($items as $lines) {
    $text = array_shift($lines);
    while ($lines !== [] && preg_match('/^ +(?!- |\d+\. |\||```| )/', $lines[0]) === 1) {
      $text .= ' ' . trim(array_shift($lines));
    }

    $task = '';
    if (preg_match('/^\[([ x])\] /', $text, $matches) === 1) {
      $text = substr($text, 4);
      $task = '<span class="font-medium text-strong">' . ($matches[1] === 'x' ? 'Done: ' : 'To do: ') . '</span>';
    }

    // Lines keep their own indent below the item's, so lists can nest further.
    $indents = array_map(fn (string $line): int => strspn($line, ' '), array_filter($lines, 'strlen'));
    $indent  = $indents === [] ? 0 : min($indents);
    $nested  = implode("\n", array_map(fn (string $line): string => (string) substr($line, $indent), $lines));
    $nested  = trim($nested) === '' ? '' : '<div class="mt-related grid grid-cols-1 gap-item">' . flow_html($nested, $flow) . '</div>';
    $html   .= '<li class="pl-1 text-pretty">' . $task . flow_inline_html($text) . $nested . '</li>';
  }

  $classes = 'grid max-w-reading grid-cols-1 list-outside gap-related pl-indent-list text-base marker:text-muted ';

  return $is_ordered
    ? '<ol class="' . $classes . 'list-decimal">' . $html . '</ol>'
    : '<ul class="' . $classes . 'list-square">' . $html . '</ul>';
}

/** Same look as the table component, which takes plain text only. These cells hold links, code and bold text. */
function flow_table_html(array $rows, string $label): string
{
  $head = '';
  $body = '';

  foreach ($rows[0] as $cell) {
    $head .= '<th class="px-row-x py-row-y-sm text-left text-sm font-normal text-body" scope="col">' . flow_inline_html($cell) . '</th>';
  }

  foreach (array_slice($rows, 2) as $row) {
    $body .= '<tr class="align-top">';
    foreach ($row as $index => $cell) {
      $body .= $index === 0
        ? '<th class="min-w-40 px-row-x py-row-y-md text-left font-medium text-strong" scope="row">' . flow_inline_html($cell) . '</th>'
        : '<td class="min-w-40 px-row-x py-row-y-md">' . flow_inline_html($cell) . '</td>';
    }
    $body .= '</tr>';
  }

  return '<div class="flow-table w-full min-w-0 overflow-x-auto rounded-container border border-border bg-surface outline-ring focus-visible:outline-2" tabindex="0" role="region" aria-label="' . e($label) . '">'
    . '<table class="w-full text-base text-body"><thead class="border-b border-border bg-muted"><tr>' . $head . '</tr></thead>'
    . '<tbody class="divide-y divide-border">' . $body . '</tbody></table></div>';
}

function flow_diagram_html(string $code, string $diagram_title, string $flow): string
{
  $diagram_source = flow_diagram_source($code, $diagram_title, $flow);

  ob_start();
  include __DIR__ . '/flow-diagram.php';

  return (string) ob_get_clean();
}
