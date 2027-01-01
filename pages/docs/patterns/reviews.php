<?php $shares = [5 => 71, 4 => 18, 3 => 7, 2 => 2, 1 => 2]; ?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <div class="flex items-center gap-item">
    <span class="text-public-title text-strong">4.5</span>
    <div class="grid gap-tight">
      <?php component('rating', ['value' => 4.5, 'value_hidden' => true]); ?>
      <span class="text-hint text-muted">128 reviews</span>
    </div>
  </div>
  <ul class="grid gap-related" role="list">
    <?php foreach ($shares as $stars => $share): ?>
      <li class="flex items-center gap-inset">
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
  <?php component('button', ['label' => 'Read All Reviews', 'variant' => 'secondary']); ?>
</div>
<?= $pattern_card(['title' => 'Customer reviews', 'content' => ob_get_clean()]); ?>
