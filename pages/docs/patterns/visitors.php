<?php ob_start(); ?>
<div class="grid gap-group">
  <div class="flex gap-item">
    <?php component('stat', ['label' => 'Visitors', 'value' => '68.4k', 'size' => 'sm']); ?>
    <?php component('stat', ['label' => 'Bounce rate', 'value' => '32%', 'size' => 'sm']); ?>
    <?php component('stat', ['label' => 'Avg. visit', 'value' => '4m 12s', 'size' => 'sm']); ?>
  </div>
  <?php component('chart', [
    'label'  => 'Visitors in December, compared with November',
    'labels' => ['1 Dec', '5 Dec', '9 Dec', '13 Dec', '17 Dec', '21 Dec', '25 Dec', '29 Dec'],
    'series' => [
      ['label' => 'This month', 'values' => [6200, 7100, 6800, 8400, 9200, 10900, 7900, 11900]],
      ['label' => 'Last month', 'values' => [5600, 6100, 6400, 6200, 7300, 7000, 7800, 8200], 'color' => 'muted', 'dashed' => true],
    ],
  ]); ?>
</div>
<?= $pattern_card(['title' => 'Traffic', 'content' => ob_get_clean()]); ?>
