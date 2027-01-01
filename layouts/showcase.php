<?php
// Full-width page without the docs menu, so the sample screens get the room they have in a real project.
// Data: optional $page_surface, the class of the page color.
$page_surface = $page_surface ?? 'bg-background';
$head_title   = ($page_title ?? 'Showcase') . ' | Acuan design system';
$head_noindex = true;
?>
<!doctype html>
<html class="scrollbar-thin scrollbar-thumb-border pointer-fine:not-hover:scrollbar-thumb-transparent" lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="showcase-body min-h-screen <?= e($page_surface); ?> font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <main class="showcase-main mx-auto w-full min-w-0 max-w-wide px-gutter py-section outline-hidden lg:px-gutter-lg" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php component('toast'); ?>
</body>
</html>
