<?php
require_once APP_ROOT . '/pages/site/data/account.php';
cart_start();

$preview_group = preview_group();
$head_noindex  = !empty($head_noindex) || preview_state() !== 'live';

// Reserve the height of the product bar (including its safe area) or the mobile cart total while visible.
$preview_spacing = $preview_group === [] ? '' : class_names(
  '[--preview-bottom:calc(1rem+env(safe-area-inset-bottom))] scroll-pb-[calc(var(--preview-bottom)+4rem)]',
  'has-[.product-bar[data-visible]]:[--preview-bottom:calc(7rem+env(safe-area-inset-bottom))]',
  'max-lg:has-[.cart-bar]:[--preview-bottom:5.5rem]'
);

$head_title      = $page_title ?? 'RR HairClinic';
// Pages built with the page shell have a header band, which sits against the navbar.
$has_band        = $page_has_band ?? false;
$body_background = $has_band ? 'bg-mist' : 'bg-background';
$main_spacing    = $has_band ? 'pb-page-y' : 'py-page-y';
?>
<!doctype html>
<html lang="en"<?= attributes(['class' => $preview_spacing]); ?>>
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
  <?php if (in_array($page_current, ['product', 'treatment', 'treatments', 'doctors', 'contact', 'policy'], true)): ?>
    <?php include __DIR__ . '/partials/site/footer.php'; ?>
  <?php endif; ?>
  <?php if ($preview_group !== []): ?>
    <?php include __DIR__ . '/partials/site/preview-switcher.php'; ?>
  <?php endif; ?>
  <?php if (is_local_request()): ?>
    <?php include __DIR__ . '/partials/site/font-switcher.php'; ?>
  <?php endif; ?>
</body>
</html>
