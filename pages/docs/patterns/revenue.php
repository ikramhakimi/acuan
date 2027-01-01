<?php
// One chart per period. The classes are written in full so Tailwind can find them.
$periods = [
  '7d'  => [
    'label'  => '7D',
    'class'  => 'group-has-[[value="7d"]:checked]/revenue:grid',
    'stat'   => ['value' => '$11,480', 'change' => '+4.2%', 'variant' => 'success'],
    'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    'values' => [1240, 1380, 1190, 1560, 1820, 2310, 1980],
  ],
  '30d' => [
    'label'  => '30D',
    'class'  => 'group-has-[[value="30d"]:checked]/revenue:grid',
    'stat'   => ['value' => '$48,290', 'change' => '+12.4%', 'variant' => 'success'],
    'labels' => ['1 Dec', '4 Dec', '7 Dec', '10 Dec', '13 Dec', '16 Dec', '19 Dec', '22 Dec', '25 Dec', '28 Dec'],
    'values' => [3900, 4210, 4480, 4120, 4890, 5240, 6120, 6480, 4020, 4830],
  ],
  '12m' => [
    'label'  => '12M',
    'class'  => 'group-has-[[value="12m"]:checked]/revenue:grid',
    'stat'   => ['value' => '$512,600', 'change' => '−1.8%', 'variant' => 'danger'],
    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    'values' => [30100, 34400, 39200, 36600, 42300, 45800, 41100, 47750, 53900, 50200, 42960, 48290],
  ],
];
?>
<?php ob_start(); ?>
<div class="group/revenue relative grid gap-item">
  <h2 class="sr-only">Sales over time</h2>
  <div class="sm:absolute sm:top-0 sm:right-0 sm:z-sticky">
    <?php component('radio', [
      'legend'        => 'Period',
      'legend_hidden' => true,
      'name'          => 'pattern_period',
      'variant'       => 'segmented',
      'options'       => array_map(fn ($period) => $period['label'], $periods),
      'value'         => '12m',
      'attributes'    => ['autocomplete' => 'off'],
    ]); ?>
  </div>
  <?php foreach ($periods as $period): ?>
    <div class="<?= e('hidden gap-group ' . $period['class']); ?>">
      <?php component('stat', $period['stat'] + [
        'label'        => 'Sales',
        'size'         => 'lg',
        'change_label' => 'compared with the period before',
      ]); ?>
      <?php component('chart', [
        'type'      => 'bar',
        'label'     => 'Sales, ' . $period['label'],
        'labels'    => $period['labels'],
        'series'    => [['label' => 'Sales', 'values' => $period['values']]],
        'highlight' => count($period['values']) - 1,
        'prefix'    => '$',
        'size'      => 'lg',
      ]); ?>
    </div>
  <?php endforeach; ?>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
