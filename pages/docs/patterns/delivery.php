<?= $pattern_card([
  'title'       => 'Out for delivery',
  'description' => 'Order HM-2048, one table lamp',
  'content'     => component_html('stepper', [
    'label'   => 'Delivery',
    'variant' => 'vertical',
    'current' => 3,
    'steps'   => [
      ['label' => 'Ordered', 'description' => '28 Dec, 09:24'],
      ['label' => 'Shipped', 'description' => '30 Dec, 14:02'],
      ['label' => 'Out for delivery', 'description' => 'Today, 07:48', 'icon' => 'truck'],
      ['label' => 'Delivered', 'description' => 'Expected by 18:00'],
    ],
  ]),
]); ?>
