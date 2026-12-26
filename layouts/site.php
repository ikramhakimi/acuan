<?php $head_title = $page_title ?? 'Acuan'; ?>
<!doctype html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="site-body flex min-h-screen flex-col bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/site/promo.php'; ?>
  <?php include __DIR__ . '/partials/site/navbar.php'; ?>
  <main class="site-main w-full flex-1 py-page-y outline-hidden" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
</body>
</html>
