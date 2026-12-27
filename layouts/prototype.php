<?php
/**
 * Layout of the home page prototypes. The page starts behind the navbar, so a hero can fill the whole screen.
 * Data: $page_title and $page_current (also the class that scopes the prototype's CSS), and optional $navbar_tone:
 *       'light' for light text on a dark hero, or 'dark' (default) for dark text on a light one.
 */
require_once APP_ROOT . '/pages/site/data/account.php';
cart_start();

$head_title   = $page_title ?? 'Prototype';
$head_noindex = true;
$body_classes = class_names(
  'prototype flex min-h-screen flex-col font-sans text-lg has-[dialog:modal]:overflow-hidden',
  'has-[dialog:modal]:pr-(--scrollbar-width)',
  $page_current
);
?>
<!doctype html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="<?= e($body_classes); ?>">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/site/prototype-navbar.php'; ?>
  <?php include __DIR__ . '/partials/site/cart-drawer.php'; ?>
  <main class="prototype-main w-full flex-1 outline-hidden" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <div class="prototype-footer bg-background pt-page-y text-base text-body">
    <?php include __DIR__ . '/partials/site/footer.php'; ?>
  </div>
</body>
</html>
