<?php
/**
 * Section title, description and optional link on /docs/overview.
 * Data: $section (title, description, and optional link => [label, path]).
 */
?>
<div class="docs-section-header flex flex-wrap items-end justify-between gap-x-group gap-y-related">
  <div class="grid gap-tight">
    <h2 class="docs-section-title text-xl font-semibold text-strong"><?= e($section['title']); ?></h2>
    <p class="docs-section-description max-w-reading leading-content text-body"><?= e($section['description']); ?></p>
  </div>
  <?php if (isset($section['link'])): ?>
    <?php component('link', ['label' => $section['link'][0], 'href' => url($section['link'][1])]); ?>
  <?php endif; ?>
</div>
