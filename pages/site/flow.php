<?php
/**
 * One flow, from flows/<slug>.md, with its diagrams. Add ?format=md for the Markdown itself.
 */
require_once __DIR__ . '/data/flows.php';
require_once __DIR__ . '/partials/flow-markdown.php';

$flows = flow_list();
$slug  = $route_params['slug'];
$flow  = $flows[$slug] ?? null;

if ($flow === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$markdown = flow_markdown($slug);

if (($_GET['format'] ?? '') === 'md') {
  send_flow_markdown($markdown);
}

$head_noindex = true;
$page_title   = $flow['title'] . ' | Flows | RR HairClinic';
$page_current = 'flows';

// The page shows the title itself.
$body = preg_replace('/\A# .+\n/', '', $markdown);
?>
<div class="flow mx-auto grid w-full max-w-page grid-cols-1 gap-section px-gutter">
  <nav class="flow-menu" aria-label="Flows">
    <ul class="flex flex-wrap gap-related" role="list">
      <li><?php component('button', ['label' => 'All Flows', 'variant' => 'secondary', 'shape' => 'pill', 'icon' => 'arrow-left', 'href' => url('flows')]); ?></li>
      <?php foreach ($flows as $item_slug => $item): ?>
        <li>
          <?php component('button', [
            'label'      => ucwords($item['title']),
            'variant'    => $item_slug === $slug ? 'dark' : 'secondary',
            'shape'      => 'pill',
            'href'       => url('flows/' . $item_slug),
            'attributes' => ['aria-current' => $item_slug === $slug ? 'page' : ''],
          ]); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <header class="flow-header flex flex-wrap items-end justify-between gap-item">
    <div class="grid justify-items-start gap-item">
      <h1 class="text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl"><?= e($flow['title']); ?></h1>
      <?php component('status', ['label' => $flow['status'], 'variant' => flow_status_variant($flow['status'])]); ?>
    </div>
    <?php component('button', [
      'label'   => 'View Markdown',
      'variant' => 'secondary',
      'icon'    => 'file-text',
      'href'    => url('flows/' . $slug . '?format=md'),
    ]); ?>
  </header>
  <article class="flow-content grid grid-cols-1 gap-item">
    <?= flow_html($body, $slug); ?>
  </article>
</div>
