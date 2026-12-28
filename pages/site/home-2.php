<?php
// Copy of home.php with "The Orbit in zinc" as the hero and a pill menu in the navbar.
$page_title   = 'Hair Transplant & Hair Loss Treatment in Malaysia';
$page_current = 'home';
$navbar_links = [
  ['label' => 'Home', 'href' => url('home-2'), 'current' => true],
  ['label' => 'Products', 'href' => url('shop')],
  ['label' => 'Treatments', 'href' => url('home-2#treatments')],
  ['label' => 'Doctors', 'href' => url('home-2#doctors')],
  ['label' => 'Contact', 'href' => url('home-2#contact')],
];
?>
<div class="home home-2 grid grid-cols-1 gap-10">
  <?php include __DIR__ . '/sections/hero-orbit.php'; ?>
  <?php // include __DIR__ . '/sections/products-compare.php'; ?>
  <?php include __DIR__ . '/sections/products-bento.php'; ?>
  <?php include __DIR__ . '/sections/hair-cycle.php'; ?>
  <?php include __DIR__ . '/sections/treatments.php'; ?>
</div>
