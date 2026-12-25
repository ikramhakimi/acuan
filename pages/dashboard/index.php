<?php
$page_title   = 'Dashboard';
$page_current = 'dashboard';

// Placeholder cards. Replace them when the dashboard content is decided.
$cards = [
  ['title' => 'Placeholder card', 'description' => 'Sample content for the layout.'],
  ['title' => 'Placeholder card', 'description' => 'Sample content for the layout.'],
  ['title' => 'Placeholder card', 'description' => 'Sample content for the layout.'],
];

$page_header = [
  'title'       => 'Dashboard',
  'description' => 'Placeholder page that shows the dashboard layout.',
  'action'      => ['label' => 'View Example Form', 'href' => url('dashboard/example-form')],
];
?>
<?php include APP_ROOT . '/layouts/partials/dashboard/page-header.php'; ?>

<section class="dashboard-section mt-section grid gap-item">
  <h2 class="dashboard-section-title text-xl font-semibold text-strong">Section title</h2>
  <div class="dashboard-cards grid gap-group sm:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($cards as $card): ?>
      <?php component('card', $card); ?>
    <?php endforeach; ?>
  </div>
</section>
