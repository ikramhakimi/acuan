<?php
$sample_actions = [
  ['label' => 'Send Request', 'type' => 'submit'],
  ['label' => 'Clear', 'type' => 'reset', 'variant' => 'ghost'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Try it</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Send the form empty, then correct a field. Nothing is saved; a valid form reloads this page.
  </p>
  <?php ob_start(); ?>
  <?php component('input', [
    'label'      => 'Full name',
    'name'       => 'sample_name',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter your full name.', 'autocomplete' => 'off'],
  ]); ?>
  <?php component('input', [
    'label'      => 'Email',
    'name'       => 'sample_email',
    'type'       => 'email',
    'hint'       => 'We send the booking confirmation here.',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter an email address, such as name@example.com.', 'autocomplete' => 'off'],
  ]); ?>
  <?php component('select', [
    'label'       => 'Preferred time',
    'name'        => 'sample_time',
    'placeholder' => 'Choose a time',
    'options'     => ['morning' => 'Morning', 'afternoon' => 'Afternoon'],
    'required'    => true,
    'attributes'  => ['data-error' => 'Choose a preferred time.'],
  ]); ?>
  <?php component('radio', [
    'legend'     => 'Contact by',
    'name'       => 'sample_contact',
    'options'    => ['phone' => 'Phone', 'email' => 'Email'],
    'required'   => true,
    'attributes' => ['data-error' => 'Choose how we should contact you.'],
  ]); ?>
  <?php component('checkbox', [
    'label'      => 'I have checked these details',
    'name'       => 'sample_checked',
    'required'   => true,
    'attributes' => ['data-error' => 'Check the details, then tick the box.'],
  ]); ?>
  <?php $sample_fields = ob_get_clean(); ?>
  <div class="docs-sample mt-item rounded-container border border-border bg-surface p-container-lg">
    <?php component('form', [
      'method'  => 'get',
      'class'   => 'max-w-narrow',
      'content' => $sample_fields,
      'actions' => $sample_actions,
    ]); ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Order of a field</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Label, control, hint, error. In a row, the hint moves under the label and the error stays under the control.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Always show a label. A placeholder disappears as soon as people type.</li>
    <li>Mark required fields with “(required)”, not only with a color or an asterisk.</li>
    <li>Keep the hint when an error shows. Screen readers read the hint first, then the error.</li>
    <li>Stack fields by default. Use the responsive orientation for wide settings screens.</li>
    <li>Give every field a unique ID. Set id when a name appears twice on a page.</li>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Groups</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Related choices need a shared question. Radio has one built in; put several checkboxes in a fieldset.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container sm:grid-cols-2">
    <?php component('radio', [
      'legend'  => 'Choose one',
      'name'    => 'group_one',
      'options' => ['a' => 'Option A', 'b' => 'Option B with a longer label that wraps onto a second line'],
      'value'   => 'a',
    ]); ?>
    <?php component('fieldset', [
      'legend'  => 'Choose any',
      'id'      => 'group-any',
      'content' => component_html('checkbox', ['label' => 'Option A', 'name' => 'group_any[]', 'id' => 'group-any-a', 'value' => 'a'])
        . component_html('checkbox', ['label' => 'Option B', 'name' => 'group_any[]', 'id' => 'group-any-b', 'value' => 'b']),
    ]); ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">When to validate</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Do not interrupt people while they are still typing.</p>
  <ol class="mt-item grid list-decimal gap-related pl-indent-list">
    <li>Check everything when the form is sent.</li>
    <li>Show an error on each field, and a summary at the top that links to them. Focus moves to the summary.</li>
    <li>After that, recheck a field with an error on every change, so the error goes away once it is fixed.</li>
    <li>While the form is being sent, its button shows a spinner and ignores clicks.</li>
  </ol>
  <p class="mt-item leading-content">Always check again on the server. Browser checks are a convenience, not protection.</p>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Error messages</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Say how to fix it: “Enter a full phone number”, not “Invalid input”. Set data-error on the control; without it, the browser’s own message shows.
  </p>
</section>
