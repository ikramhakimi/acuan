<?php
// Static copies of each state, because hover and press cannot be shown side by side otherwise.
$state_samples = [
  'Default'     => 'border-border-overlay bg-surface bg-clip-padding text-strong shadow-raised',
  'Hover'       => 'border-border-overlay bg-hover bg-clip-padding text-strong shadow-raised',
  'Pressed'     => 'border-border-overlay bg-pressed bg-clip-padding text-strong shadow-raised',
  'Focus'       => 'border-border-overlay bg-surface bg-clip-padding text-strong shadow-raised outline-2 outline-offset-2 outline-ring',
  'Field focus' => 'border-primary bg-surface text-strong outline-2 outline-ring-soft',
  'Disabled'    => 'border-border bg-muted text-disabled',
];

$tokens = [
  'hover'                 => ['bg-hover', 'Pointer is over a neutral control or item.'],
  'pressed'               => ['bg-pressed', 'Only while the control is being pressed.'],
  'selected'              => ['bg-selected', 'Stays until the choice changes. Neutral, so it does not compete with the main action. Always needs a second cue.'],
  'checked'               => ['bg-checked', 'A checked card, or the area a file is dropped on. A light accent tint, with a primary border.'],
  'track'                 => ['bg-track', 'The empty part of a progress bar, step line or quiz bar.'],
  '--text-color-disabled' => ['bg-(--text-color-disabled)', 'Label, value and icon of a disabled control. Nothing else, because it is below 4.5:1 on muted.'],
];

// State => [look, behavior].
$rules = [
  'Hover'     => ['Neutral: bg-hover. Primary, dark and danger: their own -hover color. Tabs: text-strong, no fill. Radio and checkbox cards: border-primary, no fill.', 'Never the only way to find something.'],
  'Pressed'   => ['Neutral: bg-pressed. Primary, dark and danger: their own -pressed color. Tabs: text-strong.', 'Ends when the press ends.'],
  'Focus'     => ['2px ring outline with a 2px gap. Fields, checkboxes, radios and switches: primary border and a soft 2px outline without a gap.', 'Shows for keyboard use, and in text fields on click too. On top of any other state.'],
  'Selected'  => ['bg-selected with a second cue.', 'Stays during hover and focus.'],
  'Checked'   => ['Primary fill with a check or dot. Cards add bg-checked and a primary border.', 'Checkbox and radio.'],
  'Read-only' => ['bg-muted, normal text and border.', 'Can be focused, copied and sent.'],
  'Disabled'  => ['bg-muted, text-disabled, light border.', 'Cannot be focused or sent. Say why nearby.'],
  'Invalid'   => ['border-danger with a message.', 'Stays during focus. Clears when the value is corrected.'],
  'Loading'   => ['A spinner beside the label.', 'Keeps focus and ignores clicks, so nothing is sent twice.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Neutral controls</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Each state is visible on both light surfaces.</p>
  <div class="docs-sample mt-item grid overflow-hidden rounded-container border border-border sm:grid-cols-2">
    <?php foreach (['background' => 'bg-background', 'surface' => 'bg-surface'] as $level => $level_class): ?>
      <div class="grid justify-items-start gap-item p-container <?= e($level_class); ?>">
        <p class="font-mono text-sm">On <?= e($level); ?></p>
        <?php foreach ($state_samples as $state => $state_class): ?>
          <span class="inline-flex h-control-md items-center rounded-control border px-control-x-md font-medium <?= e($state_class); ?>"><?= e($state); ?></span>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <?php include APP_ROOT . '/pages/docs/partials/token-list.php'; ?>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Selected</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Fill alone looks like hover. Each control adds its own cue.</p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container sm:grid-cols-2">
    <div class="grid content-start justify-items-start gap-related">
      <p class="font-medium text-strong">Menu option: check and weight</p>
      <?php component('menu', [
        'id'      => 'states-menu',
        'trigger' => ['label' => 'View', 'icon' => 'chevron-down', 'icon_position' => 'end'],
        'items'   => [['label' => 'Day', 'checked' => true], ['label' => 'Week', 'checked' => false]],
      ]); ?>
    </div>
    <div class="grid content-start gap-related">
      <p class="font-medium text-strong">Checkbox: fill and check</p>
      <?php component('checkbox', ['label' => 'Selected', 'name' => 'states_checked', 'checked' => true]); ?>
      <?php component('checkbox', ['label' => 'Not selected', 'name' => 'states_unchecked']); ?>
    </div>
    <div class="grid content-start gap-related">
      <p class="font-medium text-strong">Card: darker, thicker edge</p>
      <p class="rounded-container border border-primary p-container inset-ring-1 inset-ring-primary">Selected card</p>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Fields and buttons</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Try each one with a pointer and with Tab.</p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container">
    <div class="grid items-start gap-group sm:grid-cols-3">
      <?php component('input', ['label' => 'Read-only', 'name' => 'states_readonly', 'value' => 'SAMPLE-001', 'readonly' => true]); ?>
      <?php component('input', ['label' => 'Disabled', 'name' => 'states_disabled', 'value' => 'SAMPLE-001', 'disabled' => true]); ?>
      <?php component('input', ['label' => 'Invalid', 'name' => 'states_invalid', 'value' => '012', 'error' => 'Enter a full number.']); ?>
    </div>
    <div class="flex flex-wrap gap-item">
      <?php component('button', ['label' => 'Default']); ?>
      <?php component('button', ['label' => 'Loading', 'loading' => true]); ?>
      <?php component('button', ['label' => 'Disabled', 'disabled' => true]); ?>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Rules</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    States add up: a selected item can also be hovered and focused, and every cue stays visible.
  </p>
  <dl class="mt-item divide-y divide-border">
    <?php foreach ($rules as $state => [$look, $behavior]): ?>
      <div class="grid gap-x-item gap-y-tight py-row-y-md sm:grid-cols-5">
        <dt class="font-medium text-strong"><?= e($state); ?></dt>
        <dd class="sm:col-span-2"><?= e($look); ?></dd>
        <dd class="text-body sm:col-span-2"><?= e($behavior); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">When something closes</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Focus must never fall back to the top of the page.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Menu and dialog: back to the button that opened them.</li>
    <li>Alert: to return_focus if set, otherwise to the next control, otherwise to the page title.</li>
    <li>Collapse: to its button, if focus was inside the panel.</li>
    <li>Toast: only if focus was in it. Back to where focus was before, otherwise to the dialog or the main content.</li>
  </ul>
</section>
