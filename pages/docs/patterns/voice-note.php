<?php
$duration = 96;
$position = 42;
$bars     = [];
for ($index = 0; $index < 44; $index++) {
  $bars[] = round(18 + 82 * abs(sin($index * 0.9) * cos($index * 0.31)));
}
// The same bars twice: gray, then primary on top, cut at the position.
$layers = ['text-field' => '', 'text-primary' => '[clip-path:inset(0_calc(100%-var(--played))_0_0)]'];
?>
<?php ob_start(); ?>
<div class="group/player grid gap-item js-player" data-duration="<?= e($duration); ?>" style="--played: <?= e($position / $duration * 100); ?>%">
  <div class="flex justify-between gap-item">
    <h2 class="text-card-title text-strong">Standup notes</h2>
    <span class="font-mono tabular-nums js-player-time" aria-hidden="true">0:42</span>
  </div>
  <div class="relative h-16 rounded-item outline-ring has-focus-visible:outline-2 has-focus-visible:outline-offset-4">
    <?php foreach ($layers as $color => $clip): ?>
      <div class="<?= e(class_names('absolute inset-0 flex items-center justify-between', $color, $clip)); ?>" aria-hidden="true">
        <?php foreach ($bars as $bar): ?>
          <span class="w-0.75 rounded-full bg-current" style="height: <?= e($bar); ?>%"></span>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <span class="absolute inset-y-0 left-(--played) w-0.5 -translate-x-1/2 rounded-full bg-inverse" aria-hidden="true"></span>
    <input class="absolute inset-0 size-full cursor-pointer opacity-0 js-player-seek" type="range" min="0" max="<?= e($duration); ?>" value="<?= e($position); ?>" aria-label="Position in the recording" autocomplete="off">
  </div>
  <div class="flex items-center gap-related">
    <?php include __DIR__ . '/player-toggle.php'; ?>
    <?php component('button', ['label' => 'Stop', 'icon' => 'square', 'icon_only' => true, 'size' => 'lg', 'shape' => 'pill', 'variant' => 'secondary', 'class' => 'js-player-start']); ?>
    <?php component('button', ['label' => 'Record', 'icon' => 'circle-dot', 'variant' => 'secondary', 'size' => 'lg', 'class' => 'ml-auto text-danger']); ?>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
