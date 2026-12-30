<?php
$shadow_values = token_values();

$shadows = [
  'raised'  => ['shadow-raised', 'Sticky headers and dragged items, on surface. Layer: z-sticky. Also buttons, except ghost, without a layer.'],
  'popover' => ['shadow-popover', 'Menus and date pickers, on surface. Layer: native popover, or z-dropdown.'],
  'modal'   => ['shadow-modal', 'Dialogs and drawers, on surface over overlay. Layer: native dialog, or z-dialog. Also toasts, on inverse or a status color.'],
  'lifted'  => ['shadow-lifted', 'Public pages only: a card that overlaps an object or a panel. Without a layer.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Scale</h2>
  <p class="docs-section-description mt-tight leading-content text-body">A stronger shadow means the element is closer to the user.</p>
  <ul class="docs-shadows mt-related divide-y divide-border">
    <?php foreach ($shadows as $name => [$shadow_class, $usage]): ?>
      <li class="flex items-center gap-group py-group">
        <div class="size-20 shrink-0 rounded-container border border-border bg-surface <?= e($shadow_class); ?>"></div>
        <div class="min-w-0">
          <p class="font-mono text-sm font-medium text-strong"><?= e($shadow_class); ?></p>
          <p class="font-mono text-sm wrap-break-word text-muted"><?= e($shadow_values['--shadow-' . $name] ?? ''); ?></p>
          <p class="mt-tight"><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">When to use one</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Use a shadow only when the element covers other content. Cards on the page use a border and no shadow.
    Buttons are the exception: all but ghost use shadow-raised, so they look like one family. It also keeps a white
    button visible on colors and pictures. On public pages, a card that overlaps an object or a panel uses
    shadow-lifted and no border.</p>
</section>
