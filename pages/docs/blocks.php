<?php
$page_title   = 'Blocks';
$page_current = 'docs/blocks';
?>
<h1 class="docs-title text-page-title text-strong">Blocks</h1>
<p class="docs-description mt-related max-w-reading text-lg text-body">
  Complete page sections, built from the components. Try one at each screen size, then copy its code into your page.
</p>

<?php foreach (block_groups() as $slug => $group): ?>
  <section class="docs-block-group mt-section">
    <h2 class="docs-section-title flex items-center gap-related text-section-title text-strong">
      <?php component('icon', ['name' => $group['icon']]); ?>
      <?php component('link', [
        'label'   => $group['title'],
        'href'    => url('docs/blocks/' . $slug),
        'variant' => 'standalone',
        'class'   => 'docs-block-group-link',
      ]); ?>
    </h2>
    <p class="docs-block-group-description mt-tight text-body"><?= e($group['description']); ?></p>
    <ul class="docs-topics mt-item grid gap-item sm:grid-cols-2">
      <?php foreach ($group['blocks'] as $name => $block): ?>
        <li class="docs-topics-item">
          <a
            class="docs-topic block h-full rounded-container border border-border bg-surface p-container transition-colors duration-fast hover:border-control outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
            href="<?= e(url('docs/blocks/' . $slug) . '#' . $name); ?>"
          >
            <span class="docs-topic-title block font-semibold text-strong"><?= e($block['title']); ?></span>
            <span class="docs-topic-description block text-body"><?= e($block['description']); ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endforeach; ?>
