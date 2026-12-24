<?php
$page_title   = 'Dashboard';
$page_current = 'dashboard';

// Placeholder cards. Replace them when the dashboard content is decided.
$cards = [
  ['title' => 'Placeholder card', 'description' => 'Sample content for the layout.'],
  ['title' => 'Placeholder card', 'description' => 'Sample content for the layout.'],
  ['title' => 'Placeholder card', 'description' => 'Sample content for the layout.'],
];
?>
<header class="dashboard-header flex flex-wrap items-start justify-between gap-item">
  <div class="grid gap-tight">
    <h1 class="dashboard-title text-3xl font-semibold tracking-tight text-strong">Dashboard</h1>
    <p class="dashboard-description max-w-reading text-body">Placeholder page that shows the dashboard layout.</p>
  </div>
  <?php component('button', ['label' => 'View example form', 'href' => url('dashboard/example-form')]); ?>
</header>

<section class="dashboard-section mt-section grid gap-item">
  <h2 class="dashboard-section-title text-xl font-semibold text-strong">Section title</h2>
  <div class="dashboard-cards grid gap-group sm:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($cards as $card): ?>
      <?php component('card', $card); ?>
    <?php endforeach; ?>
  </div>
</section>
