<?php
/**
 * Component: form
 * Purpose:   Fields and actions with one error summary. Validation behaviour is in form.js.
 * Structure: Form > error summary, content, actions. Without JavaScript the browser validates instead.
 * Data:      See form.docs.php. `content` is raw HTML. `errors` is field ID => message, for errors from the server.
 */
$props = array_merge([
  'action'     => '',
  'method'     => 'post',
  'content'    => '',
  'errors'     => [],
  'actions'    => [],
  'class'      => '',
  'attributes' => [],
], $props);

$error_count  = count($props['errors']);
$link_classes = 'form-summary-link rounded-item underline underline-offset-4 outline-ring hover:decoration-2 focus-visible:outline-2 focus-visible:outline-offset-2';

$summary_classes = class_names(
  'form-summary grid gap-tight rounded-container border border-danger-border bg-danger-subtle p-container text-base text-danger',
  'outline-ring focus:outline-2 focus:outline-offset-2 js-form-summary'
);
?>
<form
  class="<?= e(class_names('form grid w-full gap-group', $props['class'], 'js-form')); ?>"
  method="<?= e($props['method']); ?>"
  <?= attributes(['action' => $props['action']] + $props['attributes']); ?>
>
  <div class="<?= e($summary_classes); ?>" role="group" aria-label="Errors in this form" tabindex="-1"<?= attributes(['hidden' => $error_count === 0]); ?>>
    <p class="form-summary-title font-semibold js-form-summary-title">
      <?= $error_count === 1 ? 'Fix 1 field to continue' : 'Fix ' . $error_count . ' fields to continue'; ?>
    </p>
    <ul class="form-summary-list grid list-square gap-tight pl-indent-list js-form-summary-list">
      <?php foreach ($props['errors'] as $field_id => $message): ?>
        <li><a class="<?= e($link_classes); ?>" href="#<?= e($field_id); ?>"><?= e($message); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <template class="js-form-summary-template"><li><a class="<?= e($link_classes); ?>"></a></li></template>
  </div>
  <?= $props['content']; ?>
  <?php if ($props['actions'] !== []): ?>
    <div class="form-actions flex flex-wrap gap-related">
      <?php foreach ($props['actions'] as $action): ?>
        <?php component('button', $action); ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</form>
