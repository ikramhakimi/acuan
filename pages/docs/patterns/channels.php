<?= $pattern_card([
  'title'   => 'Orders by channel',
  'content' => component_html('chart', [
    'type'    => 'donut',
    'size'    => 'lg',
    'label'   => 'Orders by channel',
    'value'   => '1,284',
    'caption' => 'orders',
    'suffix'  => '%',
    'series'  => [
      ['label' => 'Online', 'value' => 52],
      ['label' => 'Showroom', 'value' => 27],
      ['label' => 'Trade', 'value' => 14],
      ['label' => 'Phone', 'value' => 7],
    ],
  ]),
]); ?>
