<?php
$radius_values = design_tokens('radius') + ['full' => 'Built into Tailwind, not a token'];

$radii = [
  'item'         => ['rounded-item', 'Small parts and items inside a control or container.'],
  'control'      => ['rounded-control', 'Controls and labels, such as buttons, fields and badges.'],
  'container'    => ['rounded-container', 'Contained surfaces, such as cards, alerts and menus.'],
  'container-lg' => ['rounded-container-lg', 'Large surfaces, such as dialogs, section panels and frames around cards. The largest corner for new work.'],
  'tile'         => ['rounded-tile', 'Large. Do not use it in new work.'],
  'scene'        => ['rounded-scene', 'Very large. Do not use it in new work.'],
  'full'         => ['rounded-full', 'Pills and circles, such as counts, pill buttons and radio buttons.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Scale</h2>
  <p class="docs-section-description mt-tight leading-content text-body">The larger the element, the larger the radius, up to 12px. Only pills and circles are rounder. Every radius is worked out from --radius-control, so a rebrand changes one value.</p>
  <ul class="docs-radii mt-related divide-y divide-border">
    <?php foreach ($radii as $name => [$radius_class, $usage]): ?>
      <li class="flex items-center gap-group py-row-y-lg">
        <div class="size-20 shrink-0 border border-control bg-surface <?= e($radius_class); ?>"></div>
        <div class="min-w-0">
          <p class="font-mono text-sm font-medium text-strong"><?= e($radius_class); ?></p>
          <p class="font-mono text-sm text-muted"><?= e($radius_values[$name] ?? ''); ?></p>
          <p class="mt-tight"><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Nested corners</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Inner radius = outer radius minus the padding between them. Here, 8px minus 4px gives 4px. When the padding is larger than the outer radius, the corners no longer relate, so use the inner element’s own radius. Do not add the padding to the inner radius to get a corner above 12px: a frame around cards is rounded-container-lg, whatever its padding.</p>
  <div class="docs-sample mt-item grid gap-group sm:grid-cols-2">
    <div class="self-start rounded-container border border-border bg-surface p-popover">
      <p class="flex items-center gap-related rounded-item bg-selected px-row-x py-row-y-sm font-medium text-strong">
        <?php component('icon', ['name' => 'check']); ?> Selected item
      </p>
      <p class="rounded-item py-row-y-sm pr-row-x pl-indent-icon">Item</p>
    </div>
    <div class="self-start rounded-container border border-border bg-surface p-container">
      <p class="rounded-control bg-muted px-row-x py-row-y-sm">16px padding: rounded-control</p>
    </div>
  </div>
</section>
