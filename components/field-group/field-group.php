<?php
/**
 * Component: field-group
 * Purpose:   Even space between fields. Fields with the responsive orientation follow its width, not the screen's.
 * Structure: Wrapper > fields, fieldsets and separators.
 * Data:      See field-group.docs.php. `content` is raw HTML.
 */
$props = array_merge([
  'content' => '',
  'class'   => '',
], $props);
?>
<div class="<?= e(class_names('field-group @container/field-group grid w-full gap-group', $props['class'])); ?>">
  <?= $props['content']; ?>
</div>
