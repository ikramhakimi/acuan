<?php
$page_title   = 'Acuan';
$page_current = 'home';
?>
<section class="home-intro grid max-w-reading justify-items-start gap-group">
  <h1 class="home-title text-4xl font-semibold tracking-tight text-strong sm:text-5xl">Acuan</h1>
  <p class="home-description text-lg text-body">
    This is a placeholder home page. Edit pages/home.php to replace it.
  </p>
  <?php component('button', ['label' => 'View design system', 'href' => url('docs'), 'size' => 'lg']); ?>
</section>
