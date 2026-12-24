<?php $head_title = $page_title ?? 'Acuan'; ?>
<!doctype html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="site-body flex min-h-screen flex-col bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <header class="site-header border-b border-border bg-surface">
    <div class="site-header-inner mx-auto flex h-16 w-full max-w-page items-center justify-between px-gutter">
      <?php component('link', [
        'label'   => 'Acuan',
        'href'    => url(),
        'variant' => 'standalone',
        'class'   => 'font-semibold text-strong',
      ]); ?>
      <?php component('link', ['label' => 'Design system', 'href' => url('docs'), 'variant' => 'standalone']); ?>
    </div>
  </header>
  <main class="site-main mx-auto w-full max-w-page flex-1 px-gutter py-page-y outline-hidden" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
</body>
</html>
