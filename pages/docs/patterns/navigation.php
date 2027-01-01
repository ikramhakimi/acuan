<?php
$links = [
  ['label' => 'Home', 'icon' => 'house'],
  ['label' => 'Inbox', 'icon' => 'inbox', 'count' => 12, 'current' => true],
  ['label' => 'Analytics', 'icon' => 'chart-line'],
  ['label' => 'Team', 'icon' => 'users', 'count' => 4],
  ['label' => 'Settings', 'icon' => 'settings'],
];
?>
<?php ob_start(); ?>
<div class="grid gap-item">
  <h2 class="sr-only">Workspace</h2>
  <?php component('input-group', [
    'label'      => 'Search',
    'name'       => 'pattern_search',
    'class'      => '[&>.field-label]:sr-only',
    'start'      => [['icon' => 'search']],
    'end'        => [['text' => '⌘K', 'class' => 'font-mono text-sm text-muted']],
    'attributes' => ['placeholder' => 'Search', 'autocomplete' => 'off'],
  ]); ?>
  <nav aria-label="Sample workspace">
    <ul class="grid gap-tight" role="list">
      <?php foreach ($links as $link): ?>
        <li>
          <a
            class="flex h-control-md items-center gap-inset rounded-control px-row-x text-body outline-ring hover:bg-hover hover:text-strong focus-visible:outline-2 aria-[current=page]:bg-selected aria-[current=page]:font-medium aria-[current=page]:text-strong pointer-coarse:h-control-lg"
            href="#"
            <?= attributes(['aria-current' => empty($link['current']) ? '' : 'page']); ?>
          >
            <?php component('icon', ['name' => $link['icon'], 'size' => 'sm']); ?>
            <?= e($link['label']); ?>
            <?php if (isset($link['count'])): ?>
              <span class="ml-auto text-sm text-muted tabular-nums"><?= e($link['count']); ?></span>
            <?php endif; ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</div>
<?= $pattern_card(['content' => ob_get_clean()]); ?>
