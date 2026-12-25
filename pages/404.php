<?php
$page_title   = 'Page not found';
$page_current = '';
?>
<section class="not-found">
  <div class="not-found-container mx-auto w-full max-w-page px-gutter">
    <div class="not-found-content grid max-w-reading justify-items-start gap-group">
      <h1 class="not-found-title text-4xl font-semibold tracking-tight text-strong sm:text-5xl">Page not found</h1>
      <p class="not-found-description text-lg text-body">Check the address, or go back to the home page.</p>
      <?php component('button', ['label' => 'Go to Home Page', 'href' => url()]); ?>
    </div>
  </div>
</section>
