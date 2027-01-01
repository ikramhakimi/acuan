<?php $shares = [5 => 71, 4 => 18, 3 => 7, 2 => 2, 1 => 2]; ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="flex items-end justify-between gap-item">
    <div class="grid gap-related">
      <h2 class="text-content-title text-strong">Customer reviews</h2>
      <div class="flex flex-wrap items-center gap-related">
        <?php component('rating', ['value' => 4.5, 'value_hidden' => true]); ?>
        <span class="text-hint text-muted">128 reviews</span>
      </div>
    </div>
    <span class="text-5xl font-semibold tracking-tight text-strong tabular-nums">4.5</span>
  </div>
  <?php // The lines between the rows hold the list together, in place of a card. ?>
  <ul class="grid divide-y divide-border border-y border-border" role="list">
    <?php foreach ($shares as $stars => $share): ?>
      <li class="flex items-center gap-inset py-row-y-sm">
        <span class="w-3 shrink-0 text-right tabular-nums"><?= e($stars); ?><span class="sr-only"> stars</span></span>
        <?php component('progress', [
          'label'          => $stars . ' stars',
          'label_hidden'   => true,
          'value'          => $share,
          'value_position' => 'end',
        ]); ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <div><?php component('button', ['label' => 'Read All Reviews', 'variant' => 'secondary']); ?></div>
</div>
<?= $pattern_open(ob_get_clean(), 'px-container-md pt-container-md pb-related'); ?>
