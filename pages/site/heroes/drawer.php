<?php
// The menu of every hero on small screens. Hero 5 opens it on large screens too.
ob_start();
?>
<nav class="grid gap-tight" aria-label="Menu">
  <?php foreach ($hero_links as $link): ?>
    <?php component('link', $link + ['variant' => 'nav', 'class' => 'js-dialog-close']); ?>
  <?php endforeach; ?>
</nav>
<?php
component('drawer', [
  'id'                => 'hero-drawer',
  'title'             => 'Menu',
  'content'           => ob_get_clean(),
  'actions'           => [['label' => 'Start Free Assessment', 'href' => $assessment_url, 'class' => 'w-full']],
  'close_on_backdrop' => true,
]);
