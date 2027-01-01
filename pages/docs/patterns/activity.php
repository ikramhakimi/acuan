<?php
$events = [
  ['person' => 'oliver', 'text' => 'changed the price of Deep Bowl', 'time' => '5 minutes ago'],
  ['person' => 'mei_ling', 'text' => 'published a guide about shelves', 'time' => '2 hours ago'],
  ['person' => 'arjun', 'text' => 'refunded order HM-2031', 'time' => 'Yesterday, 16:20'],
  ['person' => 'aisyah', 'text' => 'invited Mei Ling to the workspace', 'time' => '28 Dec, 09:05'],
];
?>
<?php ob_start(); ?>
<ol class="grid" role="list">
  <?php foreach ($events as $index => $event): ?>
    <?php $person = $people[$event['person']]; ?>
    <li class="group/event relative flex gap-inset pb-item last:pb-0">
      <span class="absolute top-control-sm bottom-0 left-3.5 border-l border-border group-last/event:hidden"></span>
      <?php component('avatar', $person + ['size' => 'sm', 'decorative' => true]); ?>
      <div class="grid min-w-0 gap-tight pt-tight">
        <p><span class="font-medium text-strong"><?= e($person['name']); ?></span> <?= e($event['text']); ?></p>
        <span class="text-hint text-muted"><?= e($event['time']); ?></span>
      </div>
    </li>
  <?php endforeach; ?>
</ol>
<?= $pattern_card(['title' => 'Activity', 'content' => ob_get_clean()]); ?>
