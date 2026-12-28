<?php
/**
 * Flows: how the site and the clinic work, for the project owner, developers, designers and AI agents.
 * Everything on this page comes from flows/README.md. Add ?format=md for the Markdown itself.
 */
require_once __DIR__ . '/data/flows.php';
require_once __DIR__ . '/partials/flow-markdown.php';

$markdown = flow_markdown('README');

if (($_GET['format'] ?? '') === 'md') {
  send_flow_markdown($markdown);
}

$head_noindex = true;
$page_title   = 'Flows | RR HairClinic';
$page_current = 'flows';
?>
<div class="flows mx-auto grid w-full max-w-page grid-cols-1 gap-page-y px-gutter">
  <header class="flows-header flex flex-wrap items-end justify-between gap-item">
    <div class="grid gap-item">
      <h1 class="text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl">Flows</h1>
      <p class="max-w-reading text-lg text-pretty">
        How clients, the clinic team and doctors move through RR HairClinic, from the first visit to the next refill.
      </p>
    </div>
    <?php component('button', ['label' => 'View Markdown', 'variant' => 'secondary', 'icon' => 'file-text', 'href' => url('flows?format=md')]); ?>
  </header>

  <section class="flows-map grid grid-cols-1 gap-group" aria-labelledby="flows-map-title">
    <h2 class="text-3xl font-semibold tracking-tight text-strong" id="flows-map-title">How the flows connect</h2>
    <?= flow_html(flow_section($markdown, 'How the flows connect'), 'index'); ?>
  </section>

  <section class="flows-list grid grid-cols-1 gap-group" aria-labelledby="flows-list-title">
    <h2 class="text-3xl font-semibold tracking-tight text-strong" id="flows-list-title">All flows</h2>
    <ul class="grid grid-cols-1 gap-x-section gap-y-section sm:grid-cols-2 lg:grid-cols-3" role="list">
      <?php foreach (flow_list() as $slug => $flow): ?>
        <li class="flows-item grid content-start justify-items-start gap-related">
          <h3 class="text-2xl font-semibold">
            <?php component('link', [
              'label'   => $flow['title'],
              'href'    => url('flows/' . $slug),
              'variant' => 'standalone',
              'class'   => 'text-primary',
            ]); ?>
          </h3>
          <p class="text-lg text-pretty"><?= e($flow['summary']); ?></p>
          <?php component('status', ['label' => $flow['status'], 'variant' => flow_status_variant($flow['status'])]); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="flows-guide grid grid-cols-1 gap-group" aria-labelledby="flows-guide-title">
    <h2 class="text-3xl font-semibold tracking-tight text-strong" id="flows-guide-title">Where to start</h2>
    <?= flow_html(flow_section($markdown, 'Where to start'), 'index'); ?>
  </section>
</div>
