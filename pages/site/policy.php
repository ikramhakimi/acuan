<?php
/**
 * Policy page: /policies/privacy, shipping, refund and terms. One template for every policy.
 * Order: title, then the text between a menu of all policies (large screens) and a panel with ways to ask.
 * The content comes from data/policies.php.
 */
require_once __DIR__ . '/data/data.php';
require_once __DIR__ . '/partials/page-shell.php';

$policies = require __DIR__ . '/data/policies.php';
$slug     = $route_params['slug'];
$policy   = $policies[$slug] ?? null;

if ($policy === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title       = $policy['title'] . ' | RR HairClinic';
$page_description = $policy['text'];
$page_current     = 'policy';
$page_has_band    = true;

$clinic     = require __DIR__ . '/data/clinic.php';
$shop       = require __DIR__ . '/data/shop.php';
$updated_on = '30 December 2026';
$question   = 'Hi, I have a question about your ' . lcfirst($policy['label']) . '.';

$menu_links = [];
foreach ($policies as $policy_slug => $item) {
  $menu_links[$policy_slug] = [
    'label'   => $item['label'],
    'icon'    => $item['icon'],
    'href'    => url('policies/' . $policy_slug),
    'current' => $policy_slug === $slug,
  ];
}

ob_start();
?>
<div class="grid gap-related">
  <h2 class="text-2xl font-display font-semibold text-balance text-strong">Still Have a Question?</h2>
  <p class="text-pretty">Our clinic team can explain anything on this page.</p>
</div>
<?php component('button', [
  'label'      => 'Ask on WhatsApp',
  'href'       => whatsapp_url($shop['whatsapp'], $question),
  'size'       => 'lg',
  'class'      => 'w-full',
  'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Ask on WhatsApp (opens in a new tab)'],
]); ?>
<p>
  Or email
  <?php component('link', [
    'label' => $clinic['email'],
    'href'  => 'mailto:' . $clinic['email'],
    'class' => 'font-medium text-strong',
  ]); ?>
</p>
<?php
$side_content = ob_get_clean();

ob_start();
?>
<article class="policy grid max-w-reading gap-section" aria-label="<?= e($policy['title']); ?>">
  <?php foreach ($policy['sections'] as $section): ?>
    <section class="policy-section grid gap-inset">
      <h2 class="text-2xl font-display font-semibold text-strong"><?= e($section['title']); ?></h2>
      <?php foreach ($section['text'] ?? [] as $paragraph): ?>
        <p class="text-pretty"><?= e($paragraph); ?></p>
      <?php endforeach; ?>
      <?php if (isset($section['items'])): ?>
        <ul class="grid list-disc gap-related pl-indent-list text-pretty">
          <?php foreach ($section['items'] as $item): ?>
            <li><?= e($item); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
  <p class="policy-updated text-sm">Last updated <?= e($updated_on); ?></p>
</article>
<?php
page_shell([
  'header'  => ['title' => $policy['title'], 'text' => $policy['text']],
  'menu'    => ['label' => 'Policies', 'links' => $menu_links, 'class' => 'w-48'],
  'side'    => ['label' => 'Ask a question', 'content' => $side_content, 'is_last' => true],
  'content' => ob_get_clean(),
]);
