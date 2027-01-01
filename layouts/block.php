<?php
// A block on a page of its own: full width and no menu, as in a real project. The library shows this page in a frame.
$head_title   = ($page_title ?? 'Block') . ' | Acuan design system';
$head_noindex = true;
?>
<!doctype html>
<html class="scrollbar-thin scrollbar-thumb-border" lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="block-body min-h-screen bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <main class="block-main outline-hidden" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php component('toast'); ?>
</body>
</html>
