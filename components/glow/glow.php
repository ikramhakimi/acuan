<?php
/**
 * Component: glow
 * Purpose:   A panel with soft lights that move slowly behind its content.
 * Structure: Wrapper > lights (backdrop.php), content, pause button. The text color follows the tone of the preset.
 *            The look and the movement are in glow.css. glow.js runs the pause button, which is hidden without it.
 * Data:      See glow.docs.php. The presets are in presets.json, shared with the editor at /docs/studio/glow.
 *            A setting that is null keeps the value of the preset. `content` is raw HTML.
 */
$props = array_merge([
  'preset'     => 'lamp',
  'content'    => '',
  'tone'       => null,
  'base'       => null,
  'motion'     => null,
  'seconds'    => null,
  'distance'   => null,
  'grain'      => null,
  'hardness'   => null,
  'strength'   => null,
  'size'       => null,
  'lights'     => null,
  'control'    => true,
  'class'      => '',
  'attributes' => [],
], $props);

$presets = json_decode((string) file_get_contents(__DIR__ . '/presets.json'), true);

if (!isset($presets[$props['preset']])) {
  trigger_error('Unknown preset "' . $props['preset'] . '". Use: ' . implode(', ', array_keys($presets)), E_USER_WARNING);
  $props['preset'] = 'lamp';
}

$preset = $presets[$props['preset']];
$glow   = array_merge($preset, array_filter(array_intersect_key($props, $preset), fn ($value) => $value !== null));

$has_control = $props['control'] && $glow['motion'] !== 'still';
$attributes  = ['data-tone' => $glow['tone']] + $props['attributes'];
?>
<div class="<?= e(class_names('glow', $props['class'], 'js-glow')); ?>"<?= attributes($attributes); ?>>
  <?php include __DIR__ . '/backdrop.php'; ?>
  <?= $props['content']; ?>
  <?php if ($has_control): ?>
    <div class="glow-control absolute right-related bottom-related motion-reduce:hidden js-glow-control" hidden>
      <?php component('button', [
        'label'     => 'Pause background',
        'variant'   => 'secondary',
        'size'      => 'sm',
        'icon'      => 'pause',
        'icon_only' => true,
        'class'     => 'glow-button js-glow-toggle',
      ]); ?>
      <template class="js-glow-icon"><?php component('icon', ['name' => 'play', 'size' => 'sm']); ?></template>
    </div>
  <?php endif; ?>
</div>
