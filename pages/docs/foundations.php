<?php
$page_title   = 'Foundations';
$page_current = 'docs/foundations';
?>
<h1 class="docs-title text-3xl font-semibold tracking-tight text-strong">Foundations</h1>
<p class="docs-description mt-related text-lg text-body">
  Shared rules behind every component. Values are set in styles/tokens.css.
  Looking for a name? Open the
  <?php component('link', ['label' => 'token index', 'href' => url('docs/foundations/tokens')]); ?>.
</p>

<ul class="docs-topics mt-section grid gap-item sm:grid-cols-2">
  <?php foreach (foundation_docs() as $slug => $topic): ?>
    <li>
      <a
        class="docs-topic block h-full rounded-container border border-border bg-surface p-container transition-colors duration-fast hover:border-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
        href="<?= e(url('docs/foundations/' . $slug)); ?>"
      >
        <span class="docs-topic-title block font-semibold text-strong"><?= e($topic['title']); ?></span>
        <span class="docs-topic-description block text-body"><?= e($topic['description']); ?></span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
