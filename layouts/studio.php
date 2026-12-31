<?php
// The studio fills the screen: the controls and the preview scroll on their own from lg.
$head_title   = ($page_title ?? 'Studio') . ' | Acuan design system';
$head_noindex = true;
?>
<!doctype html>
<html class="scrollbar-thin scrollbar-thumb-border" lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="studio-body min-h-screen bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden lg:h-dvh lg:overflow-hidden">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <main class="studio-main outline-hidden lg:h-full" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php component('toast'); ?>
</body>
</html>
