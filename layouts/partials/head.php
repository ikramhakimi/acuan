<?php
/**
 * Shared <head> of every layout.
 * Data: $head_title, and optional $page_description and $head_noindex.
 */
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if (!empty($head_noindex)): ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>
  <title><?= e($head_title); ?></title>
  <?php if (!empty($page_description)): ?>
    <meta name="description" content="<?= e($page_description); ?>">
  <?php endif; ?>
  <link rel="icon" href="<?= e(asset('favicon.svg')); ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@1..144,1..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Strichpunkt+Sans:wght@400..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('build/app.css')); ?>">
  <?php if (is_local_request()): ?>
    <?php include __DIR__ . '/font-preview.php'; ?>
  <?php endif; ?>
  <script src="<?= e(asset('build/app.js')); ?>" defer></script>
</head>
