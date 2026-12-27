<?php
/**
 * Tool of the exploration, not part of a hero: moves between the heroes and stops all movement.
 * Data: $heroes, $number and $is_showcase from pages/site/hero.php.
 */
?>
<nav class="switcher js-switcher" aria-label="Hero explorations">
  <?php foreach ($heroes as $item => $name): ?>
    <a
      href="<?= e($is_showcase ? '#hero-' . $item : url('hero-' . $item)); ?>"
      aria-label="<?= e('Hero ' . $item . ': ' . $name); ?>"
      title="<?= e($name); ?>"
      <?= attributes(['aria-current' => (string) $item === $number ? 'page' : '']); ?>
    ><?= e($item); ?></a>
  <?php endforeach; ?>
  <?php if (!$is_showcase): ?>
    <a href="<?= e(url('hero')); ?>">All</a>
  <?php endif; ?>
  <button class="js-motion" type="button" aria-pressed="false" aria-label="Pause motion" title="Pause motion">
    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
      <path class="pause-shape" d="M6 4h4v16H6zM14 4h4v16h-4z" />
      <path class="play-shape" d="M7 4l13 8-13 8z" />
    </svg>
  </button>
</nav>
