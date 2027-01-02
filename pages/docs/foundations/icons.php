<?php
$icon_names = array_map(
  fn ($file) => basename($file, '.svg'),
  glob(APP_ROOT . '/components/icon/svg/*.svg') ?: []
);
$brand_icons = require APP_ROOT . '/components/icon-brand/providers.php';
$payment_icon_names = array_map(
  fn ($file) => basename($file, '.svg'),
  glob(APP_ROOT . '/components/icon-payment/svg/*.svg') ?: []
);
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Set</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Lucide outline icons. To add one, save its SVG in components/icon/svg/.</p>
  <ul class="docs-icons mt-item grid grid-cols-2 gap-item sm:grid-cols-4">
    <?php foreach ($icon_names as $icon_name): ?>
      <li class="grid justify-items-center gap-related rounded-control border border-border bg-surface p-container">
        <?php component('icon', ['name' => $icon_name, 'size' => 'lg']); ?>
        <span class="text-center font-mono text-sm"><?= e($icon_name); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Payment logos</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Card brands and payment methods from Nucleo, in their own colors. Show them with the icon-payment component, not icon.</p>
  <ul class="docs-icons mt-item grid grid-cols-2 gap-item sm:grid-cols-4">
    <?php foreach ($payment_icon_names as $payment_icon_name): ?>
      <li class="grid justify-items-center gap-related rounded-control border border-border bg-surface p-container">
        <?php component('icon-payment', ['name' => $payment_icon_name, 'size' => 'lg']); ?>
        <span class="text-center font-mono text-sm"><?= e($payment_icon_name); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Brand logos</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Use icon-brand for providers and button-social for account actions. Label a logo when it stands alone.
  </p>
  <ul class="docs-icons mt-item grid grid-cols-2 gap-item sm:grid-cols-4">
    <?php foreach (array_keys($brand_icons) as $brand): ?>
      <li class="docs-icons-item grid justify-items-center gap-related rounded-control border border-border bg-surface p-container">
        <?php component('icon-brand', ['name' => $brand, 'size' => 'lg']); ?>
        <span class="docs-icons-name text-center font-mono text-sm"><?= e($brand); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Sizes</h2>
  <p class="docs-section-description mt-tight leading-content text-body">By default, each size matches the line height of the text beside it. In menu and list rows, use sm with text-base too. Buttons set their own icon size.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-surface p-container">
    <p class="flex items-center gap-related text-xs"><?php component('icon', ['name' => 'clock', 'size' => 'sm']); ?> sm, 16px, with text-xs</p>
    <p class="flex items-center gap-related text-sm"><?php component('icon', ['name' => 'clock', 'size' => 'sm']); ?> sm, 16px, with text-sm</p>
    <p class="flex items-center gap-related"><?php component('icon', ['name' => 'clock']); ?> md, 20px, with text-base</p>
    <p class="flex items-center gap-related text-lg"><?php component('icon', ['name' => 'clock', 'size' => 'lg']); ?> lg, 24px, with text-lg</p>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Icon and label</h2>
  <p class="docs-section-description mt-tight leading-content text-body">The label carries the meaning. The icon helps people find it faster, so it should never be the first thing they see.</p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container">
    <div class="flex flex-wrap gap-item">
      <?php component('button', ['label' => 'Add', 'icon' => 'plus']); ?>
      <?php component('button', [
        'label'         => 'Next',
        'variant'       => 'secondary',
        'icon'          => 'arrow-right',
        'icon_position' => 'end',
      ]); ?>
      <?php component('button', ['label' => 'Edit', 'variant' => 'secondary', 'icon' => 'pencil', 'icon_only' => true]); ?>
    </div>
    <p class="flex items-center gap-related"><?php component('icon', ['name' => 'pencil', 'size' => 'sm', 'class' => 'opacity-60']); ?> Edit</p>
    <p class="flex max-w-56 items-start gap-related"><?php component('icon', ['name' => 'map-pin', 'size' => 'sm', 'class' => 'mt-0.5 opacity-60']); ?> Level 2, 18 Orchard Lane, beside the public library</p>
  </div>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Position: put the icon before the label. Arrows that point forward and chevrons that open something go after it. Back arrows stay before it.</li>
    <li>Gap: use gap-related (8px).</li>
    <li>Size: in a menu or list row, use sm (16px) with text-base. A button sets the size itself: 16px beside a label. An icon on its own is larger, except in a small button.</li>
    <li>Alignment: use items-center on one line. When the label can wrap, use items-start, and add mt-0.5 to an sm icon beside text-base so it lines up with the first line.</li>
    <li>Consistency: in one list, give every row an icon or none, so the labels line up.</li>
    <li>Icon only: use it when space is tight and the meaning is obvious. Otherwise show the label.</li>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Quieter icons</h2>
  <p class="docs-section-description mt-tight leading-content text-body">In a list or menu where every row has an icon, add opacity-60 to the icon so the label reads first. The icon keeps the text color, so it follows the label on hover and when current.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-surface p-container">
    <p class="flex items-center gap-related"><?php component('icon', ['name' => 'calendar', 'size' => 'sm', 'class' => 'opacity-60']); ?> Default, opacity-60</p>
    <p class="flex items-center gap-related font-medium text-primary"><?php component('icon', ['name' => 'calendar', 'size' => 'sm']); ?> Current, full opacity</p>
  </div>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Use opacity-60, not text-muted. A muted icon stays gray when the label changes color.</li>
    <li>Return the icon to full opacity on the current item.</li>
    <li>Do not use it beside text-muted, where the icon becomes too faint, or on an icon without text.</li>
    <li>Keep status icons, such as success and danger, at full opacity.</li>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Rules</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Icons support text. They rarely replace it.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Pair an icon with text unless its meaning is obvious, such as close or search.</li>
    <li>For an icon-only action, label the button, not the icon. The button component does this with icon_only.</li>
    <li>Icons beside text are decoration, so screen readers skip them.</li>
    <li>Icons take the text color. Do not give them a separate decorative color. Payment logos are the exception.</li>
  </ul>
</section>
