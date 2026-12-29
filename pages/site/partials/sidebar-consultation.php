<?php
// Side panel: the hair loss question of the assessment, as a start to a free consultation. A chosen answer is ticked
// when the visitor reaches that question. Behaviour is in assessment.js.
$consultation_changes = ['hairline' => 'Hairline', 'crown' => 'Crown', 'overall' => 'All Over', 'patches' => 'Patches'];
?>
<div class="grid gap-item">
  <h2 class="text-2xl font-display font-semibold text-balance text-strong">Get a Free Consultation</h2>
  <p class="text-pretty">Start with one question. Where have you noticed hair loss?</p>
</div>
<ul class="grid grid-cols-2 gap-related" role="list">
  <?php foreach ($consultation_changes as $value => $label): ?>
    <li>
      <?php component('button', [
        'label'      => $label,
        'href'       => url('assessment-quiz'),
        'variant'    => 'secondary',
        'size'       => 'lg',
        'class'      => 'w-full js-assessment-prefill',
        'attributes' => ['data-name' => 'changes', 'data-value' => $value],
      ]); ?>
    </li>
  <?php endforeach; ?>
</ul>
<p class="text-pretty">10 short questions. A doctor reviews your answers within 24 hours. No obligation.</p>
<?php component('button', [
  'label'         => 'Start Free Assessment',
  'href'          => url('assessment-quiz'),
  'class'         => 'w-full js-assessment-start',
  'icon'          => 'arrow-right',
  'icon_position' => 'end',
]); ?>
