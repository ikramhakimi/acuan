<?php
// Title block of a dashboard page. Set $page_header before the include:
// title, description and, optionally, action (button props).
?>
<header class="dashboard-header flex flex-wrap items-start justify-between gap-item">
  <div class="grid gap-tight">
    <h1 class="dashboard-title text-3xl font-semibold tracking-tight text-strong"><?= e($page_header['title']); ?></h1>
    <p class="dashboard-description max-w-reading text-body"><?= e($page_header['description']); ?></p>
  </div>
  <?php if (!empty($page_header['action'])): ?>
    <?php component('button', $page_header['action']); ?>
  <?php endif; ?>
</header>
