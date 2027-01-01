<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('calendar', [
    'label'         => 'Date',
    'name'          => 'pattern_booking_date',
    'value'         => date('Y-m-d', strtotime('+3 weekdays')),
    'min'           => date('Y-m-d'),
    'disabled_days' => [0],
  ]); ?>
  <?php component('radio', [
    'legend'  => 'Time',
    'name'    => 'pattern_booking_time',
    'variant' => 'segmented',
    'options' => ['10:00' => '10:00', '13:30' => '13:30', '16:00' => '16:00'],
    'value'   => '13:30',
  ]); ?>
  <?php component('button', ['label' => 'Book a Visit']); ?>
</div>
<?= $pattern_card([
  'title'       => 'Visit the showroom',
  'description' => '45 minutes with a stylist. Closed on Sundays.',
  'content'     => ob_get_clean(),
]); ?>
