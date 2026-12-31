<?php
/**
 * Component: pagination
 * Purpose:   Links to the pages of a long list, such as a table, search results or products.
 * Structure: <nav> > <ul> > previous, page numbers with gaps, next. The current page is text, not a link.
 *            The nav is a size container: with 576px or more it shows more numbers and the words Prev and Next.
 *            Nothing is rendered for one page, because there is nowhere to go.
 * Data:      See pagination.docs.php. Links are `href` plus `query` and the page number. Page 1 has no page number,
 *            so the first page keeps one address.
 */
$props = array_merge([
  'page'       => 1,
  'page_count' => 1,
  'href'       => '',
  'query'      => [],
  'param'      => 'page',
  'label'      => 'Pagination',
  'align'      => 'center',
  'class'      => '',
], $props);

$page_count = (int) $props['page_count'];
if ($page_count <= 1) {
  return;
}

$page = max(1, min((int) $props['page'], $page_count));

$alignments = [
  'center' => 'justify-center',
  'start'  => 'justify-start',
  'end'    => 'justify-end',
];

// Address of one page. The query goes before the #fragment, and joins a query that href already has.
$page_url = function (int $number) use ($props): string {
  [$address, $fragment] = array_pad(explode('#', $props['href'], 2), 2, '');

  $query = $props['query'];
  unset($query[$props['param']]);
  if ($number > 1) {
    $query[$props['param']] = $number;
  }

  $query_string = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
  if ($query_string !== '') {
    $address .= (strpos($address, '?') === false ? '?' : '&') . $query_string;
  } elseif ($address === '') {
    $address = '?'; // An empty address would keep the page number of the current one.
  }

  return $address . ($fragment !== '' ? '#' . $fragment : '');
};

// Page numbers that fill a fixed number of places, gaps included, so links stay put from page to page.
// A gap here always hides two pages or more. Use an odd number of places, 5 or more.
$visible_pages = function (int $places) use ($page, $page_count): array {
  if ($page_count <= $places) {
    return range(1, $page_count);
  }

  $middle = intdiv($places + 1, 2);
  if ($page <= $middle) {
    return array_merge(range(1, $places - 2), [$page_count]);
  }

  if ($page > $page_count - $middle) {
    return array_merge([1], range($page_count - $places + 3, $page_count));
  }

  $siblings = intdiv($places - 5, 2);

  return array_merge([1], range($page - $siblings, $page + $siblings), [$page_count]);
};

$wide_pages   = $visible_pages(7);
$narrow_pages = $visible_pages(5);

// Three numbers of four digits or more do not fit a phone, so near the end only the current and last page stay.
if ($page_count >= 1000 && $page > $page_count - 3) {
  $narrow_pages = array_unique([1, $page, $page_count]);
}

// One list for both widths: [page number, or 0 for a gap, and its display classes].
$entries     = [];
$last_wide   = 0;
$last_narrow = 0;
$has_gap     = false;
foreach ($wide_pages as $number) {
  $is_narrow = in_array($number, $narrow_pages, true);

  if ($number - $last_wide > 1) {
    $entries[] = [0, 'flex'];
    $has_gap   = true;
  } elseif ($is_narrow && !$has_gap && $number - $last_narrow > 1) {
    $entries[] = [0, 'flex @xl:hidden'];
  }

  $entries[] = [$number, $is_narrow ? 'flex' : 'hidden @xl:flex'];
  $last_wide = $number;

  if ($is_narrow) {
    $last_narrow = $number;
    $has_gap     = false;
  }
}

$control_classes = 'relative inline-flex h-control-md items-center justify-center rounded-control border text-base';

// The after: layer extends the hit area to 44px on touch screens. The list gap is 8px there, so areas do not overlap.
$link_classes = class_names(
  'cursor-pointer font-medium text-strong transition-colors duration-fast hover:bg-hover active:bg-pressed',
  'outline-ring focus-visible:outline-2 focus-visible:outline-offset-2',
  'pointer-coarse:after:absolute pointer-coarse:after:-inset-1.25'
);

$number_classes = 'min-w-control-md px-tight tabular-nums @xl:px-related';

$step_classes = 'w-control-md gap-related @xl:w-auto @xl:px-control-x-sm';

$steps = [
  'previous' => ['label' => 'Prev', 'name' => 'Previous page', 'icon' => 'chevron-left', 'rel' => 'prev', 'page' => $page - 1],
  'next'     => ['label' => 'Next', 'name' => 'Next page', 'icon' => 'chevron-right', 'rel' => 'next', 'page' => $page + 1],
];

$step_html = [];
foreach ($steps as $name => $step) {
  $is_available = $step['page'] >= 1 && $step['page'] <= $page_count;

  // Without href the link cannot be focused or followed. The role keeps it announced as an unavailable link.
  $step_attributes = $is_available
    ? ['href' => $page_url($step['page']), 'rel' => $step['rel']]
    : ['role' => 'link', 'aria-disabled' => 'true'];

  $step_state_classes = $is_available
    ? class_names('border-border-overlay bg-surface bg-clip-padding shadow-raised', $link_classes)
    : 'cursor-not-allowed border-border bg-muted font-medium text-disabled';

  ob_start();
  ?>
  <li class="pagination-item flex">
    <a
      class="<?= e(class_names('pagination-' . $name, $control_classes, $step_classes, $step_state_classes)); ?>"
      <?= attributes(['aria-label' => $step['name']] + $step_attributes); ?>
    >
      <?php if ($name === 'previous'): ?>
        <?php component('icon', ['name' => $step['icon'], 'class' => '@xl:-ml-0.5 @xl:size-4']); ?>
      <?php endif; ?>
      <span class="hidden @xl:inline"><?= e($step['label']); ?></span>
      <?php if ($name === 'next'): ?>
        <?php component('icon', ['name' => $step['icon'], 'class' => '@xl:-mr-0.5 @xl:size-4']); ?>
      <?php endif; ?>
    </a>
  </li>
  <?php
  $step_html[$name] = ob_get_clean();
}

$list_classes = class_names(
  'pagination-list flex flex-wrap items-center gap-tight pointer-coarse:gap-related',
  variant($alignments, $props['align'])
);
?>
<nav class="<?= e(class_names('pagination @container w-full min-w-0', $props['class'])); ?>" aria-label="<?= e($props['label']); ?>">
  <ul class="<?= e($list_classes); ?>">
    <?= $step_html['previous']; ?>
    <?php foreach ($entries as [$number, $display_classes]): ?>
      <?php if ($number === 0): ?>
        <?php // Nothing to tap here, so a gap may take back the space that touch screens add around links. ?>
        <li class="<?= e(class_names('pagination-gap text-muted pointer-coarse:-mx-tight', $display_classes)); ?>" aria-hidden="true">
          <?php component('icon', ['name' => 'ellipsis', 'size' => 'sm']); ?>
        </li>
      <?php else: ?>
        <li class="<?= e(class_names('pagination-item', $display_classes)); ?>">
          <?php if ($number === $page): ?>
            <span
              class="<?= e(class_names('pagination-current', $control_classes, $number_classes, 'border-inverse bg-selected font-semibold text-strong')); ?>"
              aria-current="page"
            ><span class="sr-only">Page </span><?= e($number); ?></span>
          <?php else: ?>
            <a
              class="<?= e(class_names('pagination-link', $control_classes, $number_classes, 'border-transparent', $link_classes)); ?>"
              href="<?= e($page_url($number)); ?>"
            ><span class="sr-only">Page </span><?= e($number); ?></a>
          <?php endif; ?>
        </li>
      <?php endif; ?>
    <?php endforeach; ?>
    <?= $step_html['next']; ?>
  </ul>
</nav>
