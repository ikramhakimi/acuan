<?php
// Focus layout of the assessment: no promotion or site navigation. Pages set $assessment_header.
$head_title      = $page_title ?? 'Hair Assessment';
$head_noindex    = !empty($head_noindex) || preview_state() !== 'live';
$preview_group   = preview_group();
$preview_spacing = $preview_group === [] ? ''
  : '[--preview-bottom:calc(1rem+env(safe-area-inset-bottom))] scroll-pb-[calc(var(--preview-bottom)+4rem)]';
?>
<!doctype html>
<html lang="en"<?= attributes(['class' => $preview_spacing]); ?>>
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="assessment-body flex min-h-dvh flex-col bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/site/assessment-header.php'; ?>
  <main class="assessment-main w-full flex-1 px-item pt-group pb-page-y outline-hidden sm:pt-section" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
  <?php if ($preview_group !== []): ?>
    <?php include __DIR__ . '/partials/site/preview-switcher.php'; ?>
  <?php endif; ?>
  <?php if (is_local_request()): ?>
    <?php include __DIR__ . '/partials/site/font-switcher.php'; ?>
  <?php endif; ?>
</body>
</html>
