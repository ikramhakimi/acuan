<?php
require_once APP_ROOT . '/pages/site/data/account.php';
cart_start();

$head_title      = $page_title ?? 'RR HairClinic';
// Pages built with the page shell have a header band, which sits against the navbar.
$has_band        = $page_has_band ?? false;
$body_background = $has_band ? 'bg-mist' : 'bg-background';
$main_spacing    = $has_band ? 'pb-page-y' : 'py-page-y';
?>
<!doctype html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="site-body flex min-h-screen flex-col <?= e($body_background); ?> font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/site/promo.php'; ?>
  <?php include __DIR__ . '/partials/site/navbar.php'; ?>
  <?php if (!in_array($page_current, ['cart', 'checkout'], true)): ?>
    <?php include __DIR__ . '/partials/site/cart-drawer.php'; ?>
  <?php endif; ?>
  <?php if (in_array($page_current, ['shop', 'product'], true)): ?>
    <?php include __DIR__ . '/partials/site/rx-dialog.php'; ?>
  <?php endif; ?>
  <main class="site-main w-full flex-1 <?= e($main_spacing); ?> outline-hidden" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php if (in_array($page_current, ['product', 'treatment', 'treatments', 'doctors', 'contact'], true)): ?>
    <?php include __DIR__ . '/partials/site/footer.php'; ?>
  <?php endif; ?>
</body>
</html>
