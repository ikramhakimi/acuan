<?php
// Leads to the assessment at the end of a product page. The review time comes from the home page: confirm it before launch.
$assessment_facts = [
  ['value' => '10', 'label' => 'short questions'],
  ['value' => '24 hours', 'label' => 'for a doctor to review'],
  ['value' => 'Free', 'label' => 'with no need to buy'],
];
?>
<section
  class="product-assessment bg-inverse py-page-y text-on-inverse [--color-ring:var(--text-color-on-inverse)] md:mx-inset md:rounded-container-lg"
  aria-labelledby="product-assessment-title"
>
  <div class="mx-auto grid w-full max-w-page items-end gap-section px-gutter lg:grid-cols-2">
    <div class="grid justify-items-start gap-group">
      <div class="grid gap-item">
        <h2 class="max-w-narrow text-3xl font-display font-semibold text-balance lg:text-4xl" id="product-assessment-title">
          Not sure what your hair or scalp needs?
        </h2>
        <p class="max-w-narrow text-base text-pretty">
          Tell us what you have noticed. A doctor looks at your answers and tells you what makes sense, even if that is nothing.
        </p>
      </div>
      <?php component('button', [
        'label'         => 'Start Free Assessment',
        'variant'       => 'secondary',
        'size'          => 'lg',
        'href'          => url('assessment-quiz'),
        'icon'          => 'arrow-up-right',
        'icon_position' => 'end',
      ]); ?>
    </div>
    <dl class="grid grid-cols-3 gap-item border-t border-inverse-pressed pt-group">
      <?php foreach ($assessment_facts as $fact): ?>
        <div class="flex flex-col-reverse justify-end gap-tight">
          <dt class="text-pretty"><?= e($fact['label']); ?></dt>
          <dd class="text-2xl font-semibold tracking-tight lg:text-3xl"><?= e($fact['value']); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>
