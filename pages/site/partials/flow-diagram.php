<?php
/**
 * One flow diagram on a mist panel, with a key. Drawn by flow-diagram.js. Without JavaScript the Mermaid text shows.
 * Data: $diagram_source (Mermaid text) and $diagram_title.
 */
// Match each key to a shape in the rendered diagram.
$step     = 'h-4 w-6 rounded-item';
$decision = 'mx-1 size-3 rotate-45';

$diagram_keys = [
  '.node:not(.linked):not(.planned) > rect' => [$step, 'border-control bg-surface', 'Step'],
  '.node.linked:not(.planned)'              => [$step, 'border-primary bg-checked', 'Opens a page'],
  '.node.planned:not(.linked) > rect'       => [$step, 'border-dashed border-control bg-surface', 'Planned'],
  '.node.linked.planned'                    => [
    $step, 'border-dashed border-primary bg-checked', 'Planned · Opens a page',
  ],
  '.node:not(.planned) > polygon'           => [$decision, 'border-control bg-surface', 'Decision'],
  '.node.planned > polygon'                 => [$decision, 'border-dashed border-control bg-surface', 'Planned decision'],
];
?>
<?php // flow-diagram.js sets data-wide when the diagram needs more room than the page column. ?>
<figure
  class="<?= e(class_names(
    'flow-diagram grid min-w-0 grid-cols-1 gap-item rounded-container-lg bg-mist py-container-lg',
    'xl:data-wide:relative xl:data-wide:left-1/2 xl:data-wide:w-[calc(100vw-4rem)] xl:data-wide:max-w-[110rem] xl:data-wide:-translate-x-1/2'
  )); ?> js-flow-figure"
>
  <div
    class="flow-diagram-scroll min-w-0 overflow-x-auto px-container-lg outline-ring focus-visible:outline-2"
    tabindex="0"
    role="region"
    aria-label="<?= e('Diagram: ' . $diagram_title); ?>"
  >
    <pre
      class="flow-diagram-source mx-auto w-max font-sans text-base text-body js-flow-diagram"
      data-mermaid="<?= e(asset('vendor/mermaid/mermaid.min.js')); ?>"
      data-elk="<?= e(asset('vendor/mermaid-layout-elk/mermaid-layout-elk.esm.min.mjs')); ?>"
    ><?= e($diagram_source); ?></pre>
  </div>
  <figcaption class="flow-diagram-key flex flex-wrap gap-x-group gap-y-related px-container-lg">
    <?php foreach ($diagram_keys as $selector => [$shape, $classes, $label]): ?>
      <span data-node-selector="<?= e($selector); ?>" hidden>
        <span class="inline-flex items-center gap-related">
          <span class="<?= e(class_names($shape, 'border', $classes)); ?>" aria-hidden="true"></span>
          <?= e($label); ?>
        </span>
      </span>
    <?php endforeach; ?>
  </figcaption>
</figure>
