<?php
$grouping_url  = url('docs/foundations/grouping');
$dividers_url  = url('docs/foundations/dividers');
$table_url     = url('docs/components/table');
$data_list_url = url('docs/components/data-list');

$rules = [
  'Use a square for every bullet, at every level. Do not use list-disc.',
  'Use numbers only when the order matters, or when the text refers to a step by its number.',
  'Start every item the same way, such as with a verb, and keep items about the same length.',
  'Add max-w-reading when the items are full sentences and the page is wide.',
  'Nest one level at most. If you need more, split the list and give each part a heading.',
  'Write a single item as a sentence, not as a list.',
];

$details = [
  ['label' => 'Reference', 'value' => 'Sample 001'],
  ['label' => 'Status', 'value' => 'Waiting'],
  ['label' => 'Updated', 'value' => 'Today'],
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Types</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Choose by what the items are, not by how the list looks.</p>
  <ul class="docs-lists mt-item divide-y divide-border">
    <li class="grid gap-item py-group sm:grid-cols-2">
      <div class="min-w-0">
        <h3 class="font-semibold text-strong">Bullets</h3>
        <p class="text-body">Short points in any order. The default list.</p>
        <p class="mt-tight font-mono text-sm wrap-break-word">&lt;ul class="grid list-square gap-related pl-indent-list"&gt;</p>
      </div>
      <div class="rounded-container border border-border bg-surface p-container">
        <ul class="grid list-square gap-related pl-indent-list">
          <li>First point</li>
          <li>Second point, with enough text to reach a second line and show how it lines up</li>
          <li>Third point</li>
        </ul>
      </div>
    </li>
    <li class="grid gap-item py-group sm:grid-cols-2">
      <div class="min-w-0">
        <h3 class="font-semibold text-strong">Numbers</h3>
        <p class="text-body">Steps to follow in order, or a ranking.</p>
        <p class="mt-tight font-mono text-sm wrap-break-word">&lt;ol class="grid list-decimal gap-related pl-indent-list"&gt;</p>
      </div>
      <div class="rounded-container border border-border bg-surface p-container">
        <ol class="grid list-decimal gap-related pl-indent-list">
          <li>Enter the details</li>
          <li>Check them</li>
          <li>Send the form</li>
        </ol>
      </div>
    </li>
    <li class="grid gap-item py-group sm:grid-cols-2">
      <div class="min-w-0">
        <h3 class="font-semibold text-strong">Rows</h3>
        <p class="text-body">
          Records of the same kind, such as files or people. Row sizes are on
          <?php component('link', ['label' => 'Dividers', 'href' => $dividers_url]); ?>.
        </p>
        <p class="mt-tight font-mono text-sm wrap-break-word">&lt;ul class="divide-y divide-border" role="list"&gt;, py-row-y-md on each row</p>
      </div>
      <ul class="self-start divide-y divide-border rounded-container border border-border bg-surface px-container" role="list">
        <li class="py-row-y-md">First record</li>
        <li class="py-row-y-md">Second record</li>
        <li class="py-row-y-md">Third record</li>
      </ul>
    </li>
    <li class="grid gap-item py-group sm:grid-cols-2">
      <div class="min-w-0">
        <h3 class="font-semibold text-strong">Labels and values</h3>
        <p class="text-body">
          The details of one record. Use
          <?php component('link', ['label' => 'Data list', 'href' => $data_list_url]); ?>.
        </p>
        <p class="mt-tight font-mono text-sm wrap-break-word">component('data-list', ['items' => $details])</p>
      </div>
      <div class="self-start rounded-container border border-border bg-surface p-container">
        <?php component('data-list', ['items' => $details]); ?>
      </div>
    </li>
  </ul>
  <p class="text-body">
    To compare records across several columns, use a
    <?php component('link', ['label' => 'Table', 'href' => $table_url]); ?>.
  </p>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Nested list</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Put the second list inside the item it belongs to, with mt-related above it. The bullet stays square.
    Gaps and indents are on
    <?php component('link', ['label' => 'Grouping', 'href' => $grouping_url]); ?>.
  </p>
  <div class="mt-item rounded-container border border-border bg-surface p-container">
    <ul class="grid list-square gap-related pl-indent-list">
      <li>
        First point
        <ul class="mt-related grid list-square gap-related pl-indent-list">
          <li>A detail of the first point</li>
          <li>Another detail</li>
        </ul>
      </li>
      <li>Second point</li>
    </ul>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Rules</h2>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <?php foreach ($rules as $rule): ?>
      <li><?= e($rule); ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-xl font-semibold text-strong">Accessibility</h2>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Use real ul, ol and dl elements. Screen readers can then announce the type of list and the number of items.</li>
    <li>Do not type bullets or numbers as text. Let the list draw them.</li>
    <li>Add role="list" to a list without bullets or numbers when the item count matters. Safari may not announce it as a list otherwise.</li>
  </ul>
</section>
