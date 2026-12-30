<?php
$duration_values = design_tokens('transition-duration');
$ease_values     = design_tokens('ease');

$durations = [
  'fast'   => ['duration-fast', 'Color changes on hover and press.'],
  'normal' => ['duration-normal', 'Menus, tooltips, toasts, accordions and collapses.'],
  'slow'   => ['duration-slow', 'Dialogs and drawers.'],
];

$recipes = [
  'Closed'         => 'opacity-0 duration-normal ease-exit',
  'Open'           => 'open:opacity-100 open:ease-enter',
  'First frame'    => 'starting:open:opacity-0',
  'Transition'     => 'transition-[opacity,overlay,display] transition-discrete',
  'Reduced motion' => 'motion-reduce:transition-none',
];

$easings = [
  'enter' => ['ease-enter', 'Elements that appear. Starts fast, ends gently.'],
  'exit'  => ['ease-exit', 'Elements that leave. Starts gently, ends fast.'],
  'move'  => ['ease-move', 'Elements that move or resize on screen.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Duration</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Larger elements take longer. Nothing takes more than 300ms.</p>
  <div class="group docs-sample mt-item rounded-container border border-border bg-surface p-container">
    <label class="inline-flex cursor-pointer items-center gap-related font-medium text-strong" for="motion-duration">
      <input class="size-4 accent-primary" id="motion-duration" type="checkbox"> Move the squares
    </label>
    <ul class="mt-group grid gap-group">
      <?php foreach ($durations as $name => [$duration_class, $usage]): ?>
        <li>
          <p class="font-mono text-sm">
            <span class="font-medium text-strong"><?= e($duration_class); ?></span>
            <span class="text-body"><?= e($duration_values[$name] ?? ''); ?></span>
          </p>
          <p class="text-body"><?= e($usage); ?></p>
          <div class="mt-related rounded-control bg-muted p-1">
            <div class="size-10 rounded-item bg-primary ease-move group-has-checked:translate-x-40 transition-transform motion-reduce:transition-none <?= e($duration_class); ?>"></div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Easing</h2>
  <p class="docs-section-description mt-tight leading-content text-body">These squares all use duration-slow.</p>
  <div class="group docs-sample mt-item rounded-container border border-border bg-surface p-container">
    <label class="inline-flex cursor-pointer items-center gap-related font-medium text-strong" for="motion-easing">
      <input class="size-4 accent-primary" id="motion-easing" type="checkbox"> Move the squares
    </label>
    <ul class="mt-group grid gap-group">
      <?php foreach ($easings as $name => [$ease_class, $usage]): ?>
        <li>
          <p class="font-mono text-sm">
            <span class="font-medium text-strong"><?= e($ease_class); ?></span>
            <span class="text-body"><?= e($ease_values[$name] ?? ''); ?></span>
          </p>
          <p class="text-body"><?= e($usage); ?></p>
          <div class="mt-related rounded-control bg-muted p-1">
            <div class="size-10 rounded-item bg-primary duration-slow group-has-checked:translate-x-40 transition-transform motion-reduce:transition-none <?= e($ease_class); ?>"></div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Appear and leave</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Menus fade. Dialogs fade and move 16px. Drawers slide in from their edge. Toasts move 16px in from their edge, then fade out. The others leave the way they came, and all change at once with reduced motion.
  </p>
  <div class="docs-sample mt-item flex flex-wrap gap-item rounded-container border border-border bg-surface p-container">
    <?php component('menu', [
      'id'      => 'motion-menu',
      'trigger' => ['label' => 'Fade: Menu'],
      'items'   => [['label' => 'First item'], ['label' => 'Second item']],
    ]); ?>
    <?php component('dialog', [
      'id'      => 'motion-dialog',
      'title'   => 'Fade and move',
      'trigger' => ['label' => 'Fade and Move: Dialog', 'variant' => 'secondary'],
      'content' => '<p>Close this to see it leave.</p>',
    ]); ?>
  </div>
  <dl class="mt-item grid gap-item">
    <?php foreach ($recipes as $recipe_title => $recipe): ?>
      <div>
        <dt class="font-medium text-strong"><?= e($recipe_title); ?></dt>
        <dd class="font-mono text-sm wrap-break-word text-muted"><?= e($recipe); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Rules</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Motion explains a change. It is never decoration.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Animate opacity and transform. Avoid width, height, top and left.</li>
    <li>Add motion-reduce:transition-none to movement. People who ask for reduced motion then see the change at once.</li>
    <li>Color changes on hover can stay for everyone. Write transition-colors duration-fast.</li>
    <li>Never animate the focus outline. Set outline-ring without a state, so only its width changes on focus.</li>
  </ul>
</section>
