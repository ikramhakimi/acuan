<?php
/**
 * The two palettes that carry the interface, as strips with the shade numbers.
 * Data: $palette_strips (title => name in the CSS variable, such as zinc).
 */
$shades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
?>
<dl class="docs-palette-strips grid gap-item">
  <?php foreach ($palette_strips as $palette_title => $palette_name): ?>
    <div class="grid items-center gap-related sm:grid-cols-5">
      <dt class="text-label text-strong"><?= e($palette_title); ?></dt>
      <dd class="overlay-border flex h-12 overflow-hidden rounded-control sm:col-span-4">
        <?php foreach ($shades as $shade): ?>
          <span
            class="flex flex-1 items-end justify-center pb-tight font-mono text-xs <?= $shade < 500 ? 'text-strong' : 'text-on-inverse'; ?>"
            style="background-color: var(--color-<?= e($palette_name . '-' . $shade); ?>)"
          ><?= $shade; ?></span>
        <?php endforeach; ?>
      </dd>
    </div>
  <?php endforeach; ?>
</dl>
