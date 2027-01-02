<?php
/** Sample navigation over the Hero block, so the preview looks like a real first screen. Not part of the block. */
$bar_tone  = $bar_tone ?? 'light';
$bar_color = $bar_tone === 'dark' ? 'text-on-ink' : 'text-strong';
?>
<header class="<?= e('hero-bar absolute inset-x-0 top-0 z-10 ' . $bar_color); ?>">
  <div class="hero-bar-inner mx-auto flex max-w-wide items-center justify-between gap-item px-gutter py-container">
    <a class="hero-bar-brand rounded-item text-lg font-semibold outline-ring focus-visible:outline-2 focus-visible:outline-offset-4" href="#hero">Northside Home</a>
    <nav class="hero-bar-nav max-md:hidden" aria-label="Main">
      <ul class="hero-bar-links flex gap-group" role="list">
        <?php foreach (['Shop', 'Rooms', 'Services', 'Journal'] as $label): ?>
          <li class="hero-bar-item">
            <a class="hero-bar-link rounded-item font-medium underline-offset-4 outline-ring hover:underline focus-visible:outline-2 focus-visible:outline-offset-4" href="#hero"><?= e($label); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <?php component('button', ['label' => 'Cart', 'href' => '#hero', 'variant' => 'secondary', 'icon' => 'shopping-bag', 'class' => 'hero-bar-cart']); ?>
  </div>
</header>
