<?php
$links = [
  ['label' => 'Home', 'icon' => 'house', 'current' => true],
  ['label' => 'Shop', 'icon' => 'shopping-bag'],
  ['label' => 'Showrooms', 'icon' => 'store'],
  ['label' => 'Delivery', 'icon' => 'truck'],
  ['label' => 'Your Account', 'icon' => 'user'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <img class="aspect-square w-full rounded-container bg-media object-cover" src="<?= e(asset('samples/homeware/furnished-room.webp')); ?>" alt="" loading="lazy">
  <p class="text-page-title text-strong">Quiet things for busy rooms</p>
  <p class="leading-content">Lamps, stools and tableware, made in small batches.</p>
</div>
<?php $page = ob_get_clean(); ?>
<?php ob_start(); ?>
<nav aria-label="Sample shop">
  <ul class="grid gap-tight" role="list">
    <?php // The links go to the drawer itself, so a click does not jump to the top of the page. ?>
    <?php foreach ($links as $link): ?>
      <li><?php component('link', $link + ['variant' => 'nav-subtle', 'href' => '#pattern-drawer-menu']); ?></li>
    <?php endforeach; ?>
  </ul>
</nav>
<?= $pattern_drawer($page, [
  'id'      => 'pattern-drawer-menu',
  'title'   => 'Northside Studio',
  'side'    => 'left',
  'content' => ob_get_clean(),
  'actions' => [
    ['label' => 'Sign In'],
    ['label' => 'Create Account', 'variant' => 'secondary'],
  ],
]); ?>
