<?php
$page_title   = 'Hair Transplant & Hair Loss Treatment in Malaysia';
$page_current = 'home';
$navbar_links = [
  ['label' => 'Home', 'href' => url(), 'current' => true],
  ['label' => 'Products', 'href' => url('shop')],
  ['label' => 'Treatments', 'href' => url('#treatments')],
  ['label' => 'Doctors', 'href' => url('#doctors')],
  ['label' => 'Contact', 'href' => url('#contact')],
];
?>
<div class="home grid grid-cols-1 gap-10">
  <?php include __DIR__ . '/sections/hero-marquee.php'; ?>
  <?php // include __DIR__ . '/sections/products-compare.php'; ?>
  <?php include __DIR__ . '/sections/products-bento.php'; ?>
  <?php include __DIR__ . '/sections/growth.php'; ?>
</div>
