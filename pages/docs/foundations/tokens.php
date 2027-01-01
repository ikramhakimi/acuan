<?php
$metadata = token_metadata();
$problems = array_filter(token_problems());
$topics   = foundation_docs();
$tokens   = theme_declarations();

// Prefix => group title. The first match wins.
$group_titles = [
  '--font-'                => 'Font families',
  '--text-color-'          => 'Text colors',
  '--text-'                => 'Type scale',
  '--color-'               => 'Colors',
  '--spacing-control-'     => 'Control heights',
  '--spacing-'             => 'Padding, gaps and margins',
  '--list-style-type-'     => 'List bullets',
  '--container-'           => 'Page widths',
  '--radius-'              => 'Radius',
  '--shadow-'              => 'Shadows',
  '--transition-duration-' => 'Duration',
  '--ease-'                => 'Easing',
  '--z-index-'             => 'Layers',
  '--'                     => 'Other',
];

$groups = [];
foreach ($tokens as $token) {
  foreach ($group_titles as $prefix => $group_title) {
    if (strpos($token['name'], $prefix) === 0) {
      $groups[$group_title][] = $token;
      break;
    }
  }
}

// Used in the project but not declared in tokens.css: utility => [value, usage].
$built_in = [
  'gap-3, p-2, mt-4 and similar'       => ['Steps of 4px', 'For layout inside one component, when no token fits.'],
  'font-normal, -medium, -semibold'    => ['400, 500, 600', 'Weights. See Fonts.'],
  'tracking-tight'                     => ['-0.025em', 'Large titles without a role of their own. Page titles already have it.'],
  'tabular-nums'                       => ['Even digit widths', 'Numbers above each other: times, table columns and order totals. Not a price on its own.'],
  'rounded-full'                       => ['Pill or circle', 'Counts, pill buttons and radio buttons.'],
  'sm, lg, xl'                         => ['640, 1024, 1280px', 'Breakpoints. See Layout.'],
  'leading-*'                          => ['Named ratios removed', 'Use leading-content for content. leading-5 and similar still work.'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Coverage</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    This page reads styles/tokens.css and compares it with pages/docs/partials/token-metadata.php each time it loads.
    It also looks for palette colors in markup, and for text below 4.5:1 contrast. Muted text on bg-muted may be 4.3:1.
  </p>
  <div class="mt-item">
    <?php if ($problems === []): ?>
      <?php component('alert', [
        'title'   => count($tokens) . ' tokens, all documented',
        'message' => 'To check from the command line, run php scripts/check-tokens.php.',
        'variant' => 'success',
      ]); ?>
    <?php else: ?>
      <div class="grid gap-item">
        <?php foreach ($problems as $problem => $names): ?>
          <?php component('alert', ['title' => $problem, 'message' => implode(', ', $names), 'variant' => 'danger']); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php foreach ($groups as $group_title => $group_tokens): ?>
  <section class="docs-section mt-section">
    <h2 class="docs-section-title text-section-title text-strong"><?= e($group_title); ?></h2>
    <ul class="docs-token-index mt-related divide-y divide-border">
      <?php foreach ($group_tokens as $token): ?>
        <?php
        [$utility, $role, $topic] = $metadata[$token['name']] ?? ['No utility listed', 'No description yet', ''];
        $has_size_note            = preg_match('/^[\d.]+px$/D', $token['note']) === 1;
        $display_value            = $has_size_note ? $token['note'] : token_display_value($token['value']);
        ?>
        <li class="docs-token grid gap-x-group gap-y-tight py-row-y-md sm:grid-cols-2" id="<?= e(ltrim($token['name'], '-')); ?>">
          <div class="min-w-0">
            <p class="docs-token-name font-mono text-sm font-medium text-strong wrap-break-word"><?= e($token['name']); ?></p>
            <p class="docs-token-value font-mono text-sm wrap-break-word text-muted">
              <?= e($token['value']); ?>
              <?php if ($display_value !== $token['value']): ?>
                <span class="docs-token-display text-strong"><?= e($display_value); ?></span>
              <?php endif; ?>
            </p>
          </div>
          <div class="min-w-0">
            <p class="docs-token-utility font-mono text-sm"><?= e($utility); ?></p>
            <p class="docs-token-role">
              <?= e($role); ?>
              <?php if (isset($topics[$topic])): ?>
                <?php component('link', ['label' => $topics[$topic]['title'], 'href' => url('docs/foundations/' . $topic)]); ?>
              <?php endif; ?>
            </p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endforeach; ?>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Built into Tailwind</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Not tokens of this project, but part of its conventions.</p>
  <dl class="mt-related divide-y divide-border">
    <?php foreach ($built_in as $utility => [$value, $usage]): ?>
      <div class="grid gap-x-group gap-y-tight py-row-y-md sm:grid-cols-2">
        <dt class="font-mono text-sm font-medium text-strong"><?= e($utility); ?></dt>
        <dd><?= e($value); ?>. <?= e($usage); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>
