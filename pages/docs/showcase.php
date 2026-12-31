<?php
$page_title   = 'Showcase';
$page_current = 'docs/showcase';

// The studio shows this page in a frame, with only the sample screens.
$is_embedded = isset($_GET['embed']);

// Scene ID => heading. Each scene is a sample screen in pages/docs/showcase/<id>.php. 'nav' is the short label on top.
$scenes = [
  'dashboard' => [
    'nav'         => 'Dashboard',
    'title'       => 'App dashboard',
    'description' => 'Sidebar, breadcrumb, cards, tabs, table, pagination, avatars, badges and statuses.',
  ],
  'settings'  => [
    'nav'         => 'Settings',
    'title'       => 'Settings form',
    'description' => 'Most kinds of field in one form. Clear a required field and save to see its error.',
  ],
  'product'   => [
    'nav'         => 'Product',
    'title'       => 'Product page',
    'description' => 'Gallery, choices, quantity, accordion and carousel.',
  ],
  'marketing' => [
    'nav'         => 'Marketing',
    'title'       => 'Marketing page',
    'description' => 'Announcement, nav menu, scene colors, comparison and video.',
  ],
  'overlays'  => [
    'nav'         => 'Overlays and States',
    'title'       => 'Overlays and states',
    'description' => 'Press the buttons to open each overlay. Below them: messages, alerts, loading and empty states.',
  ],
];
?>
<?php if (!$is_embedded): ?>
  <header class="showcase-header">
    <?php component('link', ['label' => 'Back to design system', 'href' => url('docs/overview')]); ?>
    <h1 class="showcase-title mt-item text-3xl font-semibold tracking-tight text-strong">Showcase</h1>
    <p class="showcase-description mt-related max-w-reading text-lg text-body">
      The components at work in full sample screens. They use the live tokens, so a token change shows here. Nothing is saved.
    </p>
    <nav class="showcase-links mt-item flex flex-wrap items-center gap-related" aria-label="On this page">
      <?php foreach ($scenes as $id => $scene): ?>
        <?php component('button', ['label' => $scene['nav'], 'href' => '#' . $id, 'variant' => 'secondary', 'size' => 'sm']); ?>
      <?php endforeach; ?>
      <?php component('button', [
        'label' => 'Open Studio',
        'href'  => url('docs/studio'),
        'icon'  => 'sliders-horizontal',
        'size'  => 'sm',
      ]); ?>
    </nav>
  </header>
<?php endif; ?>

<?php if (is_local_request() && !$is_embedded): ?>
  <section class="showcase-font mt-group" id="font-preview">
    <?php include APP_ROOT . '/layouts/partials/font-picker.php'; ?>
  </section>
<?php endif; ?>

<?php foreach ($scenes as $id => $section): ?>
  <section class="showcase-section mt-section" id="<?= e($id); ?>">
    <?php include __DIR__ . '/partials/overview-heading.php'; ?>
    <div class="showcase-scene mt-item overflow-hidden rounded-container-lg border border-border bg-surface">
      <?php include __DIR__ . '/showcase/' . $id . '.php'; ?>
    </div>
  </section>
<?php endforeach; ?>
