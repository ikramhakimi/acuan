<?php
$columns = [
  'To do' => [
    ['title' => 'Write care guide for linen', 'tag' => 'Content', 'variant' => 'info', 'person' => 'mei_ling', 'due' => '8 Jan'],
    ['title' => 'Count stock in the showroom', 'tag' => 'Shop', 'variant' => 'neutral', 'person' => 'arjun', 'due' => '9 Jan'],
  ],
  'Doing' => [
    ['title' => 'Photograph the spring range', 'tag' => 'Photos', 'variant' => 'highlight', 'person' => 'oliver', 'due' => '6 Jan'],
  ],
  'Done'  => [
    ['title' => 'Update delivery prices', 'tag' => 'Shop', 'variant' => 'neutral', 'person' => 'aisyah', 'due' => '30 Dec'],
    ['title' => 'Reply to trade requests', 'tag' => 'Sales', 'variant' => 'success', 'person' => 'arjun', 'due' => '29 Dec'],
  ],
];
?>
<?php // The tasks are the cards, so the board and its columns have no surface. A line under each name marks the column. ?>
<?php ob_start(); ?>
<div class="flex items-center justify-between gap-item">
  <h2 class="text-content-title text-strong">Spring launch</h2>
  <?php component('button', ['label' => 'Add Task', 'icon' => 'plus', 'variant' => 'secondary']); ?>
</div>
<div class="grid items-start gap-x-item gap-y-group sm:grid-cols-3">
  <?php foreach ($columns as $status => $tasks): ?>
    <section class="grid gap-inset" aria-label="<?= e($status); ?>">
      <h3 class="flex justify-between gap-related border-b border-field pb-related text-group-title text-strong">
        <?= e($status); ?> <span class="font-normal text-muted tabular-nums"><?= e(count($tasks)); ?></span>
      </h3>
      <?php foreach ($tasks as $task): ?>
        <article class="grid justify-items-start gap-related rounded-container border border-border bg-surface p-container">
          <?php component('badge', ['label' => $task['tag'], 'variant' => $task['variant']]); ?>
          <h4 class="font-medium text-strong"><?= e($task['title']); ?></h4>
          <div class="flex w-full items-center justify-between gap-related text-hint text-muted">
            <span><?= e($task['due']); ?></span>
            <?php component('avatar', $people[$task['person']] + ['size' => 'sm']); ?>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endforeach; ?>
</div>
<?= $pattern_open(ob_get_clean(), 'grid gap-container-md py-container-md'); ?>
