<?php
$duration = 214;
$position = 58;
?>
<?php ob_start(); ?>
<div class="group/player grid gap-item js-player" data-duration="<?= e($duration); ?>" style="--played: <?= e($position / $duration * 100); ?>%">
  <div class="aspect-square rounded-container bg-linear-to-b from-primary to-ink-accent overlay-border"></div>
  <div class="grid">
    <h2 class="text-card-title text-strong">Slow Tide</h2>
    <p>Harbour Lights</p>
  </div>
  <div class="grid gap-related">
    <div class="relative h-4 rounded-full outline-ring has-focus-visible:outline-2">
      <span class="absolute top-1/2 h-1 w-full -translate-y-1/2 rounded-full bg-track"></span>
      <span class="absolute top-1/2 h-1 w-(--played) -translate-y-1/2 rounded-full bg-primary"></span>
      <span class="absolute top-0.5 left-(--played) size-3 -translate-x-1/2 rounded-full bg-primary ring-2 ring-surface"></span>
      <input class="absolute inset-x-0 -inset-y-2 w-full cursor-pointer opacity-0 js-player-seek" type="range" min="0" max="<?= e($duration); ?>" value="<?= e($position); ?>" aria-label="Position in the song" autocomplete="off">
    </div>
    <div class="flex justify-between text-hint text-muted tabular-nums" aria-hidden="true"><span class="js-player-time">0:58</span><span>3:34</span></div>
  </div>
  <div class="flex items-center justify-between">
    <?php component('button', ['label' => 'Shuffle', 'icon' => 'shuffle', 'icon_only' => true, 'variant' => 'ghost']); ?>
    <?php component('button', ['label' => 'Back to the start', 'icon' => 'skip-back', 'icon_only' => true, 'variant' => 'ghost', 'class' => 'js-player-start']); ?>
    <?php include __DIR__ . '/player-toggle.php'; ?>
    <?php component('button', ['label' => 'Next song', 'icon' => 'skip-forward', 'icon_only' => true, 'variant' => 'ghost']); ?>
    <?php component('button', ['label' => 'Repeat', 'icon' => 'repeat', 'icon_only' => true, 'variant' => 'ghost']); ?>
  </div>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
