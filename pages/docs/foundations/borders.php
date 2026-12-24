<?php
$tokens = [
  'border'         => ['bg-border', 'Cards and other containers.'],
  'field'          => ['bg-field', 'Inputs, selects, textareas, checkboxes and radios. Darker than border, lighter than control. Below 3:1 contrast.'],
  'control'        => ['bg-control', 'Secondary buttons and switches. Darker than field, so they are easier to find. Below 3:1 contrast.'],
  'ring'           => ['bg-ring', 'Keyboard focus outline. Indigo, the accent, so it stands out from zinc.'],
  'ring-soft'      => ['bg-ring-soft', 'Focus outline of fields, checkboxes, radios and switches. Always together with a primary border, because it is too light alone.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Usage</h2>
  <p class="docs-section-description mt-tight text-body">Use a border before you reach for a shadow. Borders are 1px. A selected container adds a 1px inset ring in the same color, so its size does not change.</p>
  <div class="docs-sample mt-item rounded-container border border-border grid gap-item bg-surface p-container sm:grid-cols-2">
    <div class="rounded-container border border-border p-container">Container: border</div>
    <div class="rounded-control border border-field p-container">Field: field</div>
    <div class="rounded-control border border-control p-container">Control: control</div>
    <div class="rounded-container border border-primary p-container inset-ring-1 inset-ring-primary">Selected: primary border and inset ring</div>
    <div class="rounded-control border border-control p-container outline-2 outline-offset-2 outline-ring">Focus: 2px ring</div>
    <div class="rounded-control border border-primary p-container outline-2 outline-ring-soft">Field focus: primary border and soft ring</div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Focus with other states</h2>
  <p class="docs-section-description mt-tight text-body">
    The focus outline is 2px wide with a 2px gap. It sits outside the border, so a selected border stays visible.
    Fields, checkboxes, radios and switches get a primary border and a soft 2px outline without a gap. In the card
    variant, the outline is on the card. An invalid field keeps its danger border.
    Press Tab to try it.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container sm:grid-cols-2">
    <label class="docs-choice flex cursor-pointer items-center gap-related self-start rounded-container border border-border p-container text-strong has-checked:border-primary has-checked:inset-ring-1 has-checked:inset-ring-primary has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-ring">
      <input class="size-4 accent-primary outline-hidden" type="checkbox" checked> Selected, then focused
    </label>
    <?php component('input', [
      'label' => 'Invalid, then focused',
      'name'  => 'border_invalid',
      'value' => 'name@',
      'error' => 'Enter a full email address.',
    ]); ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Tokens</h2>
  <p class="docs-section-description mt-tight text-body">Each name works with border-, for example border-control. Use outline-ring for focus, and outline-ring-soft for fields, checkboxes, radios and switches. Status borders are listed in
    <?php component('link', ['label' => 'Colors', 'href' => url('docs/foundations/colors')]); ?>.
  </p>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>
