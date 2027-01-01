<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('radio', [
    'legend'        => 'Plan',
    'legend_hidden' => true,
    'name'          => 'pattern_plan',
    'variant'       => 'card',
    'options'       => [
      'yearly'  => ['label' => 'Yearly, $8 a month', 'description' => '$96 a year. 14 days free.'],
      'monthly' => ['label' => 'Monthly, $12 a month', 'description' => 'Billed every month. 7 days free.'],
    ],
    'value'         => 'yearly',
  ]); ?>
  <?php component('button', ['label' => 'Start Free Trial', 'icon' => 'arrow-right', 'icon_position' => 'end']); ?>
  <p class="text-center text-hint text-muted">Cancel any time. You pay when the trial ends.</p>
</div>
<?= $pattern_card(['title' => 'Choose your plan', 'content' => ob_get_clean()]); ?>
