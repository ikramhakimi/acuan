<?php
/**
 * The lights of a glow, without content. Used by glow.php and by the thumbnails of the glow editor.
 * Data: $glow, all settings of a preset. Spans, so it can also sit inside a button.
 * fill_glow() in pages/docs/studio/glow-state.js writes the same markup. Change both together.
 */

$glow_motions = [
  'still'   => '',
  'drift'   => 'glow-drift',
  'sway'    => 'glow-sway',
  'rise'    => 'glow-rise',
  'breathe' => 'glow-breathe',
  'orbit'   => 'glow-orbit',
  'candle'  => 'glow-candle',
];

// Black dots with noise as their alpha. Hardness sharpens their edges, and the offset keeps the same average.
$grain_slope  = round(1 + $glow['hardness'] * 0.08, 2);
$grain_offset = round(0.4 - $grain_slope / 2, 2);
$grain_svg    = "<svg xmlns='http://www.w3.org/2000/svg' width='240' height='240'>"
  . "<filter id='n' color-interpolation-filters='sRGB'>"
  . "<feTurbulence type='fractalNoise' baseFrequency='" . round(1.3 - $glow['size'] * 0.1, 2) . "' numOctaves='2' stitchTiles='stitch'/>"
  . "<feColorMatrix values='0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 " . $grain_slope . ' 0 0 0 ' . $grain_offset . "'/></filter>"
  . "<rect width='100%' height='100%' filter='url(#n)'/></svg>";
$grain_url    = 'url("data:image/svg+xml,' . strtr($grain_svg, ['%' => '%25', '#' => '%23', '<' => '%3C', '>' => '%3E']) . '")';

$backdrop_style = '--glow-base: ' . $glow['base'] . '; --glow-seconds: ' . $glow['seconds'] . '; --glow-distance: ' . $glow['distance'];
?>
<span class="<?= e(class_names('glow-backdrop', variant($glow_motions, $glow['motion']))); ?>" style="<?= e($backdrop_style); ?>" aria-hidden="true">
  <?php foreach ($glow['lights'] as $light): ?>
    <?php
    $light = array_merge(['x' => 50, 'y' => 50, 'width' => 50, 'height' => 80, 'angle' => 0, 'color' => '', 'opacity' => 100, 'fade' => 95], $light);
    $light_style = '--glow-left: ' . $light['x'] . '; --glow-top: ' . $light['y']
      . '; --glow-width: ' . $light['width'] . '; --glow-height: ' . $light['height'] . '; --glow-angle: ' . $light['angle']
      . '; --glow-color: ' . $light['color'] . '; --glow-opacity: ' . $light['opacity'] . '; --glow-fade: ' . $light['fade'];
    ?>
    <span class="glow-light" style="<?= e($light_style); ?>"></span>
  <?php endforeach; ?>
  <?php if ($glow['grain']): ?>
    <span class="glow-grain" style="<?= e('--glow-strength: ' . $glow['strength'] . '; background-image: ' . $grain_url); ?>"></span>
  <?php endif; ?>
</span>
