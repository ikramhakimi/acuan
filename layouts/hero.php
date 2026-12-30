<?php
/**
 * Layout of the hero explorations. It has no navbar or footer: every hero brings its own menu.
 * Data: $page_title. The serif is loaded here only, because no other page uses it.
 */
$head_title   = $page_title ?? 'Hero';
$head_noindex = true;
?>
<!doctype html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="hero-page min-h-screen bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <main class="hero-main outline-hidden" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php if (is_local_request()): ?>
    <?php include __DIR__ . '/partials/site/font-switcher.php'; ?>
  <?php endif; ?>
</body>
</html>
