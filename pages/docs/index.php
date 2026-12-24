<?php
$page_title   = 'Getting started';
$page_current = 'docs';

$commands = [
  'npm install'                  => 'Install the build tools. Run once after cloning.',
  'npm run dev'                  => 'Rebuild CSS and JS when files change.',
  'npm run build'                => 'Create minified files for production.',
  'php scripts/check-tokens.php' => 'Check that every design token is documented.',
];

$steps = [
  'Create components/<name>/<name>.php and read data from $props.',
  'Add <name>.docs.php beside it. The page appears in this menu automatically, under Other.',
  'Give it a group and an icon in component_groups() in src/docs.php.',
  'If utilities are not enough, add <name>.css and import it in styles/app.css.',
  'If it needs behaviour, add <name>.js and import it in scripts/app.js.',
];
?>
<h1 class="docs-title text-3xl font-semibold tracking-tight text-strong">Getting started</h1>
<p class="docs-description mt-related text-lg text-body">
  Components, tokens and usage rules for building pages.
</p>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Commands</h2>
  <dl class="docs-commands mt-item grid gap-item">
    <?php foreach ($commands as $command => $description): ?>
      <div class="docs-command">
        <dt class="font-mono text-sm font-medium text-strong"><?= e($command); ?></dt>
        <dd class="text-body"><?= e($description); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Add a component</h2>
  <ol class="docs-steps mt-item grid list-decimal gap-related pl-indent-list">
    <?php foreach ($steps as $step): ?>
      <li><?= e($step); ?></li>
    <?php endforeach; ?>
  </ol>
</section>
