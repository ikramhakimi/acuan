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
<?php ob_start(); ?>
<div class="grid items-start gap-item sm:grid-cols-3">
  <?php foreach ($columns as $status => $tasks): ?>
    <section class="grid gap-related rounded-control bg-muted p-related" aria-label="<?= e($status); ?>">
      <h3 class="flex justify-between gap-related px-tight pt-tight text-group-title text-strong">
        <?= e($status); ?> <span class="font-normal text-muted tabular-nums"><?= e(count($tasks)); ?></span>
      </h3>
      <?php foreach ($tasks as $task): ?>
        <article class="grid justify-items-start gap-related rounded-control bg-surface p-inset shadow-raised">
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
<?= $pattern_card([
  'title'         => 'Spring launch',
  'header_action' => component_html('button', ['label' => 'Add Task', 'icon' => 'plus', 'variant' => 'secondary']),
  'content'       => ob_get_clean(),
]); ?>
