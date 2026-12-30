<?php
/**
 * Component page: demo, usage, anatomy, accessibility, examples, props and related components.
 * Data: components/<name>/<name>.docs.php. Only title, description, examples and props are required.
 *   demo          => example shown under the title, with the same shape as one of the examples
 *   examples      => [[title, description, items, code, component], ...]. component shows another component's items
 *                    overlay puts the preview on the color behind a dialog
 *   usage         => [code, notes => [text, ...]]
 *   anatomy       => [root => [part, description], parts => [[part, description], ...]]
 *   accessibility => [text, ...]
 *   related       => [component name, ...]
 */
$name = $route_params['slug'];
$doc  = component_docs()[$name] ?? null;

if ($doc === null) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$page_title   = $doc['title'];
$page_current = 'docs/components/' . $name;

$demo          = $doc['demo'] ?? null;
$usage         = $doc['usage'] ?? null;
$anatomy       = $doc['anatomy'] ?? null;
$accessibility = $doc['accessibility'] ?? [];
$related       = $doc['related'] ?? [];
$neighbors     = array_filter(component_neighbors($name));
$all_docs      = component_docs();

$examples = [];
foreach ($doc['examples'] as $example) {
  $examples['example-' . trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($example['title'])), '-')] = $example;
}

$example_links = [];
foreach ($examples as $example_id => $example) {
  $example_links[] = ['label' => $example['title'], 'href' => '#' . $example_id];
}

$page_toc = array_values(array_filter([
  $usage ? ['label' => 'Usage', 'href' => '#usage'] : null,
  $anatomy ? ['label' => 'Anatomy', 'href' => '#anatomy'] : null,
  $accessibility ? ['label' => 'Accessibility', 'href' => '#accessibility'] : null,
  ['label' => 'Examples', 'href' => '#examples', 'children' => $example_links],
  ['label' => 'Props', 'href' => '#props-title'],
  $related ? ['label' => 'Related', 'href' => '#related'] : null,
]));

$neighbor_labels = ['previous' => 'Previous', 'next' => 'Next'];
$neighbor_icons  = ['previous' => 'chevron-left', 'next' => 'chevron-right'];

$title_classes = 'docs-section-title scroll-mt-group text-xl font-semibold text-strong';
?>
<header class="docs-header flex items-start justify-between gap-item">
  <div class="docs-heading min-w-0">
    <h1 class="docs-title text-3xl font-semibold tracking-tight text-strong"><?= e($doc['title']); ?></h1>
    <p class="docs-description mt-related max-w-reading text-lg text-body"><?= e($doc['description']); ?></p>
  </div>
  <div class="docs-header-actions flex shrink-0 gap-related">
    <?php foreach ($neighbors as $direction => $neighbor): ?>
      <?php component('button', [
        'label'     => $neighbor_labels[$direction] . ': ' . $all_docs[$neighbor]['title'],
        'href'      => url('docs/components/' . $neighbor),
        'variant'   => 'secondary',
        'size'      => 'sm',
        'icon'      => $neighbor_icons[$direction],
        'icon_only' => true,
      ]); ?>
    <?php endforeach; ?>
  </div>
</header>

<?php if ($demo): ?>
  <div class="docs-lead-demo mt-group">
    <?php
    $example    = $demo;
    $demo_id    = 'demo';
    $demo_label = $doc['title'] . ' demo';
    include __DIR__ . '/partials/component-demo.php';
    ?>
  </div>
<?php endif; ?>

<?php if ($usage): ?>
  <section class="docs-usage mt-section">
    <h2 class="<?= e($title_classes); ?>" id="usage">Usage</h2>
    <?php component('code-block', ['code' => $usage['code'], 'label' => 'Usage code', 'class' => 'mt-item']); ?>
    <?php if (!empty($usage['notes'])): ?>
      <ul class="docs-usage-notes mt-item grid max-w-reading list-square gap-related pl-indent-list leading-content">
        <?php foreach ($usage['notes'] as $note): ?>
          <li><?= e($note); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
<?php endif; ?>

<?php if ($anatomy): ?>
  <?php [$root_name, $root_description] = $anatomy['root']; ?>
  <section class="docs-anatomy mt-section">
    <h2 class="<?= e($title_classes); ?>" id="anatomy">Anatomy</h2>
    <ul class="docs-anatomy-tree mt-item rounded-container border border-border bg-surface p-container">
      <li>
        <p class="docs-anatomy-part grid gap-x-item sm:grid-cols-[8rem_minmax(0,1fr)]">
          <span class="font-mono text-sm text-strong"><?= e($root_name); ?></span>
          <span><?= e($root_description); ?></span>
        </p>
        <?php // The narrower first column makes up for the indent, so descriptions line up with the root. ?>
        <ul class="docs-anatomy-parts mt-related ml-tight grid gap-related border-l border-border">
          <?php foreach ($anatomy['parts'] as [$part, $part_description]): ?>
            <li class="docs-anatomy-part relative grid gap-x-item pl-group before:absolute before:top-2.5 before:left-0 before:w-4 before:border-t before:border-border sm:grid-cols-[6.1875rem_minmax(0,1fr)]">
              <span class="font-mono text-sm text-strong"><?= e($part); ?></span>
              <span><?= e($part_description); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </li>
    </ul>
  </section>
<?php endif; ?>

<?php if ($accessibility): ?>
  <section class="docs-accessibility mt-section">
    <h2 class="<?= e($title_classes); ?>" id="accessibility">Accessibility</h2>
    <ul class="mt-item grid max-w-reading list-square gap-related pl-indent-list leading-content">
      <?php foreach ($accessibility as $note): ?>
        <li><?= e($note); ?></li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>

<section class="docs-examples mt-section">
  <h2 class="<?= e($title_classes); ?>" id="examples">Examples</h2>
  <?php foreach ($examples as $example_id => $example): ?>
    <section class="docs-example mt-group">
      <h3 class="docs-example-title scroll-mt-group text-lg font-semibold text-strong" id="<?= e($example_id); ?>"><?= e($example['title']); ?></h3>
      <?php if (!empty($example['description'])): ?>
        <p class="docs-example-description mt-tight max-w-reading leading-content text-body"><?= e($example['description']); ?></p>
      <?php endif; ?>
      <?php
      $demo_id    = $example_id . '-demo';
      $demo_label = $example['title'];
      include __DIR__ . '/partials/component-demo.php';
      ?>
    </section>
  <?php endforeach; ?>
</section>

<?php include __DIR__ . '/partials/component-props.php'; ?>

<?php if ($related): ?>
  <section class="docs-related mt-section">
    <h2 class="<?= e($title_classes); ?>" id="related">Related</h2>
    <ul class="docs-related-list mt-item divide-y divide-border">
      <?php foreach ($related as $related_name): ?>
        <li class="grid gap-x-item gap-y-tight py-row-y-md sm:grid-cols-4">
          <span>
            <?php component('link', [
              'label' => $all_docs[$related_name]['title'],
              'href'  => url('docs/components/' . $related_name),
              'class' => 'font-medium text-strong',
            ]); ?>
          </span>
          <span class="sm:col-span-3"><?= e($all_docs[$related_name]['description']); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>

<nav class="docs-pager mt-section grid gap-item sm:grid-cols-2" aria-label="Previous and next component">
  <?php foreach ($neighbors as $direction => $neighbor): ?>
    <a
      class="docs-pager-link grid gap-tight rounded-container border border-border bg-surface p-container outline-ring hover:bg-hover focus-visible:outline-2 focus-visible:outline-offset-2 active:bg-pressed <?= $direction === 'next' ? 'sm:col-start-2 sm:text-right' : ''; ?>"
      href="<?= e(url('docs/components/' . $neighbor)); ?>"
    >
      <span class="docs-pager-label text-sm text-muted"><?= e($neighbor_labels[$direction]); ?></span>
      <span class="docs-pager-title font-medium text-strong"><?= e($all_docs[$neighbor]['title']); ?></span>
    </a>
  <?php endforeach; ?>
</nav>
