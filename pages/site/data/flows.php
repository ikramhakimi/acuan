<?php

// Reads the project flows from flows/*.md. The table under "All flows" in flows/README.md is the list of flows, so a new
// flow shows on /flows once it has a row there. Only the pages that a diagram step opens are kept here.

const FLOW_DIR = APP_ROOT . '/flows/';

/** Diagram step => page of this site, for each flow. 'index' is flows/README.md. Steps without a page stay plain. */
const FLOW_LINKS = [
  'index'                => [
    'shop'            => 'shop',
    'cart_drawer'     => 'flows/cart-drawer',
    'rx_product'      => 'flows/rx-product',
    'assessment'      => 'flows/assessment',
    'follow_ups'      => 'flows/follow-ups',
    'refill_cart'     => 'flows/cart-drawer',
    'next_assessment' => 'flows/assessment',
  ],
  'client-journey'       => [
    'visit'      => '',
    'assessment' => 'assessment-quiz',
    'review'     => 'account',
    'purchase'   => 'cart',
    'new'        => 'account',
    'pending'    => 'account',
    'plan_ready' => 'account',
    'ordered'    => 'account',
    'reply'      => 'account',
    'concern'    => 'account',
  ],
  'assessment'           => [
    'quiz'      => 'assessment-quiz',
    'register'  => 'assessment-quiz-register',
    'new'       => 'account',
    'reviewed'  => 'account',
    'picks'     => 'account',
    'order'     => 'cart',
    'first'     => 'assessment-quiz',
    'open'      => 'account',
    'plan'      => 'account',
    'released'  => 'account',
    'restart'   => 'account',
    'same_plan' => 'account',
  ],
  'follow-ups'           => [
    'start' => 'account',
  ],
  'dashboard-operations' => [
    'basic'          => 'shop',
    'rx_product'     => 'shop',
    'new_assessment' => 'assessment-quiz',
    'order'          => 'cart',
  ],
  'cart-drawer'          => [
    'quiz'     => 'assessment-quiz',
    'register' => 'assessment-quiz-register',
    'complete' => 'assessment-quiz-complete',
    'shop'     => 'shop',
    'lines'    => 'cart',
    'updated'  => 'cart',
    'checkout' => 'checkout',
    'payment'  => 'checkout/payment',
    'done'     => 'checkout/complete',
    'account'  => 'account',
  ],
  'rx-product'           => [
    'product'     => 'shop',
    'quiz'        => 'assessment-quiz',
    'register'    => 'assessment-quiz-register',
    'sent'        => 'assessment-quiz-complete',
    'alternative' => 'account',
    'account'     => 'account',
    'cart'        => 'cart',
    'checkout'    => 'checkout',
  ],
];

/** Every flow in the README table, by slug: title, summary and status. */
function flow_list(): array
{
  preg_match_all(
    '/^\| \[([^\]]+)\]\(([a-z0-9-]+)\.md\) \| (.+?) \| (.+?) \|$/m',
    flow_section(flow_markdown('README'), 'All flows'),
    $rows,
    PREG_SET_ORDER
  );

  $flows = [];
  foreach ($rows as [, $title, $slug, $summary, $status]) {
    if (is_file(FLOW_DIR . $slug . '.md')) {
      $flows[$slug] = ['title' => $title, 'summary' => $summary, 'status' => $status];
    }
  }

  return $flows;
}

/** Text of flows/<name>.md, or '' when there is no such file. */
function flow_markdown(string $name): string
{
  $file = FLOW_DIR . basename($name) . '.md';

  return is_file($file) ? str_replace("\r\n", "\n", (string) file_get_contents($file)) : '';
}

/** The part of a file under one level 2 heading, without the heading. */
function flow_section(string $markdown, string $heading): string
{
  $pattern = '/^## ' . preg_quote($heading, '/') . '\n(.*?)(?=^## |\z)/ms';

  return preg_match($pattern, $markdown, $matches) === 1 ? trim($matches[1]) : '';
}

/** Sends the Markdown itself, for ?format=md. For AI agents and anyone who wants to copy the source. */
function send_flow_markdown(string $markdown): void
{
  header('Content-Type: text/markdown; charset=utf-8');
  header('X-Robots-Tag: noindex');
  exit($markdown);
}

/** Color of the status dot, from the words used in the README table. */
function flow_status_variant(string $status): string
{
  if (preg_match('/^(complete|done)/i', $status) === 1) {
    return 'success';
  }

  return preg_match('/works|built|done/i', $status) === 1 ? 'info' : 'neutral';
}

/** Adds an accessible title and page links to a Mermaid diagram. Links only the steps that the diagram has. */
function flow_diagram_source(string $source, string $title, string $flow): string
{
  // Without label text, so a word in a label is not taken for a step.
  $steps  = preg_replace(['/"[^"]*"/', '/\[[^\]]*\]|\{[^}]*\}|\|[^|]*\|/', '/-- .*? -->/'], ' ', $source);
  $linked = [];
  $lines  = [];

  foreach (FLOW_LINKS[$flow] ?? [] as $step => $path) {
    if (preg_match('/(?<![\w-])' . preg_quote($step, '/') . '(?![\w-])/', $steps) === 1) {
      $lines[]  = '  click ' . $step . ' "' . url($path) . '"';
      $linked[] = $step;
    }
  }

  if ($linked !== []) {
    $lines[] = '  class ' . implode(',', $linked) . ' linked';
  }

  return preg_replace('/\n/', "\n  accTitle: " . $title . "\n", $source, 1) . "\n" . implode("\n", $lines);
}
