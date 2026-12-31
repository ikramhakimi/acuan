<?php
/**
 * Every state color as one strip from dark to light, with its use. Shown on /docs/overview and the Colors page.
 * Data: $states (state names, such as info).
 */
$strip_parts = ['--text-color-%s-strong', '--color-%s', '--color-%s-bright', '--color-%s-border', '--color-%s-soft', '--color-%s-subtle'];
$state_notes = token_metadata();
?>
<ul class="docs-states grid gap-group sm:grid-cols-2">
  <?php foreach ($states as $state): ?>
    <li class="grid grid-cols-5 items-center gap-item">
      <span class="overlay-border col-span-2 flex h-control-md overflow-hidden rounded-control" aria-hidden="true">
        <?php foreach ($strip_parts as $part): ?>
          <span class="flex-1" style="background-color: var(<?= e(sprintf($part, $state)); ?>)"></span>
        <?php endforeach; ?>
      </span>
      <div class="col-span-3 min-w-0">
        <p class="text-label text-strong"><?= e(ucfirst($state)); ?></p>
        <p class="text-hint text-muted"><?= e($state_notes['--color-' . $state][1]); ?></p>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
