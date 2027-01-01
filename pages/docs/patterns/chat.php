<?php
$messages = [
  ['person' => 'oliver', 'align' => 'start', 'text' => 'The new lamp photos are ready. Want them on the product page today?'],
  ['person' => 'aisyah', 'align' => 'end', 'text' => 'Yes please. Use the warm one first.'],
  ['person' => 'oliver', 'align' => 'start', 'text' => 'Done. It goes live at 3 pm.'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php foreach ($messages as $message): ?>
    <?php $is_start = $message['align'] === 'start'; ?>
    <?php component('message', [
      'name'      => $people[$message['person']]['name'],
      'hide_name' => true,
      'avatar'    => $is_start ? $people[$message['person']] + ['size' => 'sm'] : [],
      'align'     => $message['align'],
      'variant'   => $is_start ? 'muted' : 'primary',
      'bubbles'   => [['text' => $message['text']]],
    ]); ?>
  <?php endforeach; ?>
  <div class="-mx-(--card-spacing) flex items-end gap-related border-t border-border px-(--card-spacing) pt-(--card-spacing)">
    <?php component('input', [
      'label'      => 'Message to Oliver',
      'name'       => 'pattern_message',
      'class'      => 'min-w-0 flex-1 [&>.field-label]:sr-only',
      'attributes' => ['placeholder' => 'Write a message', 'autocomplete' => 'off'],
    ]); ?>
    <?php component('button', ['label' => 'Send', 'icon' => 'arrow-up', 'icon_only' => true]); ?>
  </div>
</div>
<?= $pattern_card([
  'title'         => 'Oliver Hughes',
  'header_action' => component_html('status', ['label' => 'Online', 'variant' => 'success']),
  'content'       => ob_get_clean(),
]); ?>
