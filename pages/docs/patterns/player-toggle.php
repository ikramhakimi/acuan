<?php
/** Play button of the player patterns. Shows the icon for what it does next. player.js changes its name. */
?>
<button class="grid size-control-lg shrink-0 cursor-pointer place-items-center rounded-full bg-primary text-on-primary shadow-raised transition-colors duration-fast outline-ring hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 active:bg-primary-pressed motion-reduce:transition-none js-player-toggle" type="button" aria-label="Play">
  <?php component('icon', ['name' => 'play', 'class' => 'fill-current group-data-playing/player:hidden']); ?>
  <?php component('icon', ['name' => 'pause', 'class' => 'hidden fill-current group-data-playing/player:block']); ?>
</button>
