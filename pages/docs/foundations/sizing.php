<?php
$size_values = token_values();

// Size => [height class, padding, icon beside a label, icon on its own, text, usage].
$sizes = [
  'sm'      => ['h-control-sm', 'px-control-x-sm', '16px', '16px', 'text-sm', 'Tight places such as table rows.'],
  'compact' => ['h-control-compact', 'px-control-x-sm', '16px', '20px', 'text-base', 'Buttons only, in bars such as a navbar.'],
  'md'      => ['h-control-md', 'px-control-x-md', '16px', '20px', 'text-base', 'Default. Fields use this height too.'],
  'lg'      => ['h-control-lg', 'px-control-x-lg', '16px', '24px', 'text-base', 'Main action on a public page.'],
];

// Padding inside controls: token name => [class, usage].
$paddings = [
  'control-x-sm' => ['px-control-x-sm', 'Left and right in a small or compact control.'],
  'control-x-md' => ['px-control-x-md', 'Left and right in a medium control.'],
  'control-x-lg' => ['px-control-x-lg', 'Left and right in a large control.'],
  'field-x'      => ['px-field-x', 'Input, select and textarea, left and right.'],
  'field-y'      => ['py-field-y', 'Textarea, top and bottom.'],
  'row-x'        => ['px-row-x', 'Rows, left and right.'],
  'row-y-xs'     => ['py-row-y-xs', 'Tight rows, top and bottom.'],
  'row-y-sm'     => ['py-row-y-sm', 'Compact rows, top and bottom.'],
  'row-y-md'     => ['py-row-y-md', 'Default rows. Also rows on touch screens.'],
  'row-y-lg'     => ['py-row-y-lg', 'Comfortable rows, top and bottom.'],
  'pill-x'       => ['px-pill-x', 'Pills, left and right.'],
  'pill-y'       => ['py-pill-y', 'Pills, top and bottom.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Heights</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Four sizes for buttons. Other controls use small, medium and large. The gap between icon and label is always
    gap-related (8px). Beside a label, the icon sits 2px closer to the edge, so both sides look equally padded.
  </p>
  <ul class="docs-sizes mt-item divide-y divide-border">
    <?php foreach ($sizes as $size => [$height_class, $padding, $icon_size, $only_icon_size, $text_class, $usage]): ?>
      <li class="grid items-center gap-x-item gap-y-related py-row-y-lg sm:grid-cols-4">
        <div><?php component('button', ['label' => 'Button', 'icon' => 'calendar', 'size' => $size]); ?></div>
        <div class="sm:col-span-3">
          <p class="font-mono text-sm font-medium text-strong">
            <?= e($height_class); ?>
            <span class="font-normal text-body"><?= e($size_values['--spacing-control-' . $size] ?? ''); ?></span>
          </p>
          <p class="font-mono text-sm"><?= e($padding); ?>, <?= e($icon_size); ?> icon, <?= e($only_icon_size); ?> with icon_only, <?= e($text_class); ?></p>
          <p class="text-body"><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Padding</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Change these in styles/tokens.css and every control follows. Buttons and fields have a fixed height, so most only need left and right.
  </p>
  <ul class="docs-control-paddings mt-item divide-y divide-border">
    <?php foreach ($paddings as $name => [$padding_class, $usage]): ?>
      <li class="py-row-y-md">
        <p class="font-mono text-sm">
          <span class="font-medium text-strong"><?= e($padding_class); ?></span>
          <span class="text-body"><?= e($size_values['--spacing-' . $name] ?? ''); ?></span>
        </p>
        <p><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Fields and buttons in a row</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Use the same size, and line them up at the bottom.</p>
  <div class="docs-sample mt-item flex flex-wrap items-end gap-related rounded-container border border-border bg-surface p-container">
    <?php component('input', ['label' => 'Search', 'name' => 'sizing_search', 'type' => 'search', 'class' => 'max-w-xs']); ?>
    <?php component('button', ['label' => 'Search', 'icon' => 'search', 'variant' => 'secondary']); ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Hit area</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The hit area is the part that reacts to a tap. It can be larger than what people see.
  </p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Aim for 44 × 44px on touch screens. This is our comfort target; WCAG 2.2 AA asks for 24 × 24px.</li>
    <li>Large controls are 44px already. Smaller buttons extend past their edge on touch screens, without looking larger.</li>
    <li>Fields grow to control-lg on touch screens.</li>
    <li>The label of a checkbox or radio is part of its hit area.</li>
    <li>Use gap-item between small buttons that can wrap, so their hit areas do not overlap.</li>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Flexible heights</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Textarea, checkbox and radio grow with their text. Do not give them a fixed height.
  </p>
</section>
