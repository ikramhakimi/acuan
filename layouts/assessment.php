<?php
// Focus layout of the assessment: no promotion or site navigation. Pages set $assessment_header.
$head_title = $page_title ?? 'Hair Assessment';
?>
<!doctype html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="assessment-body flex min-h-dvh flex-col bg-background font-sans text-base text-body has-[dialog:modal]:overflow-hidden has-[dialog:modal]:pr-(--scrollbar-width)">
  <?php include __DIR__ . '/partials/skip-link.php'; ?>
  <?php include __DIR__ . '/partials/site/assessment-header.php'; ?>
  <main class="assessment-main w-full flex-1 px-item pt-group pb-page-y outline-hidden sm:pt-section" id="main" tabindex="-1">
    <?= $content; ?>
  </main>
</body>
</html>
