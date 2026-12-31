<?php
/**
 * Component: set steps
 * Purpose:   Complete the Set, on the cart and product pages: what people have, then each set that has it, side by side.
 *            All cards have the same width. On the page of a set it shows what is inside, and on the page of a prescription
 *            product where to start.
 * Structure: <section> > title and text, list > item > card > photo, body (name, price, contents, form).
 *            On the product page the title and text stand at opposite ends of one row, and the list is a frame with a
 *            dashed line between the cards. On the page of a set, the frame ends with what the set saves.
 * Data:      $steps (from set_steps()). set_steps_html() in data/sets.php prints it.
 */
$products  = shop_products();
$kind      = $steps['kind'];
$is_cart   = $steps['viewing'] === '';
$viewing   = $products[$steps['viewing']] ?? null;
$cart_view = $is_cart ? 'page' : '';

// Two cards keep the width they have in a row of three, and stand in the center. The frame and the header shrink to fit them.
$pair_width   = 'lg:mx-auto lg:w-2/3';
$grid_columns = [
  2 => $is_cart ? 'lg:grid-cols-6 lg:*:col-span-2 lg:*:first:col-start-2' : 'lg:grid-cols-2',
  3 => 'lg:grid-cols-3',
];

// The padding of each item is the space on both sides of the line.
$frame_classes = 'rounded-container-lg border border-border bg-muted';
$list_classes  = 'set-steps-list grid grid-cols-1 '
  . ($is_cart ? 'gap-item' : 'divide-y divide-dashed divide-field *:p-container lg:divide-x lg:divide-y-0');
$item_classes  = 'set-steps-item grid min-w-0 grid-cols-1';
$panel_classes = class_names(
  'set-step flex min-w-0 flex-col overflow-hidden rounded-container',
  $is_cart ? 'bg-muted' : 'border border-border-overlay bg-surface bg-clip-padding shadow-raised'
);
$card_count    = [
  'offer'    => count($steps['offers']) + 1,
  'inside'   => count($steps['base']),
  'complete' => count($products[end($steps['held'])]['items'] ?? []),
][$kind] ?? 0;
$header_classes = $is_cart
  ? 'grid gap-inset sm:justify-items-center sm:text-center'
  : class_names(
    'grid gap-inset sm:flex sm:items-baseline-last sm:justify-between sm:gap-group',
    $card_count === 2 ? $pair_width : ''
  );
$frame_classes = $is_cart ? '' : class_names('set-steps-frame', $frame_classes, $card_count === 2 ? $pair_width : '');
$title_classes = 'font-display font-semibold text-balance text-strong ' . ($is_cart ? 'text-3xl lg:text-4xl' : 'text-2xl');
// The side padding is that of the frame, the card and its clear border together, so the text lines up with the cards.
$deal_classes  = class_names(
  'grid content-start gap-related border-x border-transparent py-container-lg',
  'px-[calc(var(--spacing-container)+var(--spacing-container-lg))]'
);
$body_classes  = 'set-step-body flex flex-1 flex-col gap-inset p-container-lg';

// Prints the photos of a step, with an optional badge over them. More than one photo stand side by side.
$render_photos = function (array $ids, string $badge = ''): void {
  $fit = count($ids) === 1 ? 'object-contain' : 'object-cover';
  ?>
  <div class="set-step-photo relative mx-related mt-related flex h-56 overflow-hidden rounded-container bg-photo overlay-border lg:h-80">
    <?php foreach ($ids as $id): ?>
      <img class="<?= e('h-full w-0 min-w-0 flex-1 ' . $fit); ?>" src="<?= e(asset(product_photo($id))); ?>" alt="" loading="lazy" decoding="async">
    <?php endforeach; ?>
    <?php if ($badge !== ''): ?>
      <div class="absolute top-inset right-inset flex">
        <?php component('badge', ['label' => $badge, 'class' => 'border-transparent bg-surface']); ?>
      </div>
    <?php endif; ?>
  </div>
  <?php
};

// Takes the place and size of the button on a card whose products are in the cart already. It is text, not a control.
$render_in_cart = function (): void {
  ?>
  <p class="set-step-status mt-auto flex h-control-lg items-center justify-center gap-related rounded-control border border-border-overlay bg-current/8 text-lg font-medium text-strong">
    <?php component('icon', ['name' => 'check', 'size' => 'sm']); ?>
    In Your Cart
  </p>
  <?php
};

// Lists the products in a set, with a tick beside those in the cart. The card of a set in the cart says so itself.
$render_contents = function (array $set) use ($steps, $is_cart): void {
  $is_held = in_array($set['id'], $steps['held'], true);
  ?>
  <ul class="set-step-contents grid gap-tight" role="list" aria-label="<?= e('In the ' . set_short_name($set['id'])); ?>">
    <?php foreach ($set['items'] as $id): ?>
      <?php
      $is_owned   = in_array($id, $steps['owned'], true);
      $mark_class = $is_owned ? 'text-muted' : 'text-primary';
      ?>
      <li class="flex items-center gap-related text-strong">
        <?php component('icon', [
          'name'  => $is_owned ? 'check' : 'plus',
          'size'  => 'sm',
          'class' => $is_cart ? '' : $mark_class,
        ]); ?>
        <?= e(set_short_name($id) . ($is_owned && !$is_held ? ', in your cart' : '')); ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
};

$render_form = function (array $form) use ($cart_view): void {
  ?>
  <form class="set-step-form mt-auto js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <?php include __DIR__ . '/cart-view.php'; ?>
    <input type="hidden" name="action" value="<?= e($form['action']); ?>">
    <input type="hidden" name="id" value="<?= e($form['id']); ?>">
    <?php component('button', [
      'label'      => $form['label'],
      'type'       => 'submit',
      'size'       => 'lg',
      'variant'    => $form['variant'],
      'class'      => 'w-full',
      'attributes' => [
        'id'               => 'set-' . $form['action'] . '-' . $form['id'],
        'aria-label'       => $form['name'] ?? '',
        'aria-describedby' => $form['note_id'] ?? '',
      ],
    ]); ?>
  </form>
  <?php
};
?>
<section class="<?= e('set-steps mx-auto grid w-full max-w-page px-gutter ' . ($is_cart ? 'gap-section' : 'gap-group')); ?>" aria-labelledby="set-steps-title">
  <div class="<?= e('set-steps-header ' . $header_classes); ?>">
    <h2 class="<?= e($title_classes); ?>" id="set-steps-title"><?= e(set_steps_title($steps)); ?></h2>
    <p class="max-w-reading text-base text-pretty"><?= e(set_steps_text($steps)); ?></p>
  </div>

  <div<?= attributes(['class' => $frame_classes]); ?>>
    <?php if ($kind === 'prescription'): ?>
      <?php $daily_set = $products[RX_ALTERNATIVES[0]]; ?>
      <ul class="<?= e($list_classes . ' lg:grid-cols-2'); ?>" role="list">
        <li class="<?= e($item_classes); ?>">
          <div class="<?= e($panel_classes); ?>">
            <?php $render_photos([$viewing['id']]); ?>
            <div class="<?= e($body_classes); ?>">
              <h3 class="text-xl font-semibold text-strong">With a doctor</h3>
              <p class="text-base text-pretty">
                Answer 10 short questions. A doctor checks if <?= e(product_base_name($viewing)); ?> suits you before you can buy it.
              </p>
              <?php component('button', [
                'label'         => "See If I'm Eligible",
                'href'          => url(assessment_quiz_path($viewing['id'])),
                'variant'       => 'dark',
                'size'          => 'lg',
                'icon'          => 'arrow-right',
                'icon_position' => 'end',
                'class'         => 'mt-auto self-start',
              ]); ?>
            </div>
          </div>
        </li>
        <li class="<?= e($item_classes); ?>">
          <div class="<?= e($panel_classes); ?>">
            <?php $render_photos([$daily_set['id']]); ?>
            <div class="<?= e($body_classes); ?>">
              <h3 class="text-xl font-semibold text-strong">Without a prescription</h3>
              <p class="text-base text-pretty">
                The <?= e($daily_set['name']); ?> is for daily care. It does not replace <?= e(product_base_name($viewing)); ?>.
              </p>
              <?php component('button', [
                'label'   => 'View the ' . set_short_name($daily_set['id']),
                'href'    => product_url($daily_set['id']),
                'variant' => 'secondary',
                'size'    => 'lg',
                'class'   => 'mt-auto self-start',
              ]); ?>
            </div>
          </div>
        </li>
      </ul>

    <?php elseif ($kind === 'inside' || $kind === 'complete'): ?>
      <?php
      $inside_ids = $kind === 'inside' ? $steps['base'] : $products[end($steps['held'])]['items'];
      $deal       = set_deal($steps);
      ?>
      <ol class="<?= e($list_classes . ' ' . ($grid_columns[count($inside_ids)] ?? 'lg:grid-cols-3')); ?>" role="list">
        <?php foreach ($inside_ids as $id): ?>
          <?php $item = $products[$id]; ?>
          <li class="<?= e($item_classes); ?>">
            <div class="<?= e($panel_classes); ?>">
              <?php $render_photos([$id]); ?>
              <div class="<?= e($body_classes); ?>">
                <div class="grid gap-tight">
                  <?php $facts = array_filter([$item['step'] ?? '', $item['size'] ?? '']); ?>
                  <?php if ($kind === 'inside' && $facts !== []): ?>
                    <p class="text-sm"><?= e(implode(' · ', $facts)); ?></p>
                  <?php endif; ?>
                  <h3 class="text-lg font-semibold text-pretty text-strong">
                    <?php if ($id === $steps['viewing']): ?>
                      <?= e($item['name']); ?>
                    <?php else: ?>
                      <?php component('link', ['label' => $item['name'], 'href' => product_url($id), 'variant' => 'standalone']); ?>
                    <?php endif; ?>
                  </h3>
                </div>
                <?php if ($kind === 'complete'): ?>
                  <?php $render_in_cart(); ?>
                <?php else: ?>
                  <p class="text-base text-pretty"><?= e($item['summary']); ?></p>
                  <?php if ($item['prescription']): ?>
                    <div><?php include __DIR__ . '/prescription-label.php'; ?></div>
                  <?php endif; ?>
                  <p class="set-step-price mt-auto flex flex-wrap items-baseline gap-x-related">
                    <span class="text-xl font-bold tracking-tight text-strong tabular-nums"><?= e(set_price($item['price'])); ?></span>
                    <span class="text-sm">on its own</span>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
      <?php if ($deal !== []): ?>
        <?php // The columns follow the cards above: the prices stand under the last card, and the text under the others. ?>
        <?php $deal_columns = $grid_columns[count($inside_ids)] ?? 'lg:grid-cols-3'; ?>
        <div class="<?= e('set-deal grid grid-cols-1 border-t border-dashed border-field ' . $deal_columns); ?>">
          <div class="<?= e($deal_classes . (count($inside_ids) === 3 ? ' lg:col-span-2' : '')); ?>">
            <h3 class="text-lg font-semibold text-balance text-strong">Why the Set Is a Better Deal</h3>
            <p class="max-w-reading text-base text-pretty"><?= e(set_deal_text($steps, $deal)); ?></p>
          </div>
          <dl class="<?= e($deal_classes . ' text-base tabular-nums max-lg:pt-0'); ?>">
            <div class="flex items-baseline justify-between gap-item">
              <dt>Bought separately</dt>
              <dd><?= e(set_price($deal['separate'])); ?></dd>
            </div>
            <div class="flex items-baseline justify-between gap-item font-medium text-success">
              <dt>You save</dt>
              <dd><?= e(set_price($deal['saving'])); ?></dd>
            </div>
            <div class="flex items-baseline justify-between gap-item font-semibold text-strong">
              <dt>Price of the set</dt>
              <dd class="text-xl font-bold tracking-tight"><?= e(set_price($deal['price'])); ?></dd>
            </div>
          </dl>
        </div>
      <?php endif; ?>

    <?php else: ?>
      <?php
      $is_new     = $steps['owned'] === [];
      $offers     = $steps['offers'];
      $last       = count($offers) - 1;
      // A set in the cart has its own photo and name when it is all that people have.
      $base_ids   = count($steps['held']) === 1 && array_diff($steps['base'], $products[$steps['held'][0]]['items']) === []
        ? $steps['held']
        : $steps['base'];
      $base_name  = count($base_ids) === 1 ? $products[$base_ids[0]]['name'] : set_join(array_map('set_short_name', $base_ids));
      $base_count = count($steps['base']);
      ?>
      <ul class="<?= e($list_classes . ' ' . $grid_columns[count($offers) + 1]); ?>" role="list">
        <li class="<?= e($item_classes); ?>">
          <div class="<?= e($panel_classes); ?>">
            <?php $render_photos($base_ids); ?>
            <div class="<?= e($body_classes); ?>">
              <h3 class="text-lg font-semibold text-pretty text-strong"><?= e($base_name); ?></h3>
              <p class="text-2xl font-bold tracking-tight text-strong lg:text-3xl tabular-nums"><?= e(set_price($steps['cost'])); ?></p>
              <p class="text-sm tabular-nums">
                <?= $base_count === 1 ? '1 product' : e(set_price($steps['cost'] / $base_count)) . ' per product'; ?>
              </p>
              <?php if (!$is_cart && $base_ids === $steps['held']): ?>
                <?php $render_contents($products[$base_ids[0]]); ?>
              <?php endif; ?>
              <?php if ($is_new): ?>
                <p class="flex items-center gap-related font-medium text-strong">
                  <?php component('icon', ['name' => 'eye', 'size' => 'sm']); ?>
                  You are viewing this
                </p>
              <?php else: ?>
                <?php $render_in_cart(); ?>
              <?php endif; ?>
              <?php if ($is_new && can_add_to_cart($viewing)): ?>
                <?php $render_form([
                  'action'  => 'add',
                  'id'      => $viewing['id'],
                  'label'   => 'Add to Cart',
                  'name'    => 'Add to Cart: ' . $viewing['name'],
                  'variant' => 'secondary',
                ]); ?>
              <?php endif; ?>
            </div>
          </div>
        </li>
        <?php foreach ($offers as $index => $offer): ?>
          <?php
          $set        = $offer['set'];
          $is_largest = $index === $last;
          $is_swap    = $offer['replaces'] !== [];
          $short_name = set_short_name($set['id']);
          $note_id    = 'set-note-' . $set['id'];
          ?>
          <li class="<?= e($item_classes); ?>">
            <div class="<?= e($panel_classes); ?>">
              <?php $render_photos([$set['id']], $is_largest && $last > 0 ? 'Best Value' : ''); ?>
              <div class="<?= e($body_classes); ?>">
                <h3 class="text-lg font-semibold text-strong">
                  <?php component('link', ['label' => $set['name'], 'href' => product_url($set['id']), 'variant' => 'standalone']); ?>
                </h3>
                <p class="flex flex-wrap items-baseline gap-x-inset tabular-nums">
                  <span class="text-2xl font-bold tracking-tight text-strong lg:text-3xl"><?= e(set_price($set['price'])); ?></span>
                  <?php if ($offer['saving'] > 0): ?>
                    <s class="text-sm tracking-tight"><span class="sr-only">Bought separately </span><?= e(set_price($offer['separate'])); ?></s>
                    <span class="text-sm font-semibold tracking-tight text-success">Save <?= e(set_price($offer['saving'])); ?></span>
                  <?php endif; ?>
                </p>
                <p class="text-sm tabular-nums"><?= e(set_price($set['price'] / count($set['items']))); ?> per product</p>
                <?php $render_contents($set); ?>
                <div class="set-step-action mt-auto grid gap-inset">
                  <p class="text-sm text-pretty" id="<?= e($note_id); ?>"><?= e(set_offer_note($offer)); ?></p>
                  <?php // Secondary in the cart, so the checkout stays the main action. ?>
                  <?php $render_form([
                    'action'  => $is_swap ? 'swap' : 'add',
                    'id'      => $set['id'],
                    'label'   => $is_swap ? 'Swap to the ' . $short_name : 'Add the ' . $short_name . ' to Cart',
                    'variant' => $is_largest && !$is_cart ? 'dark' : 'secondary',
                    'note_id' => $note_id,
                  ]); ?>
                </div>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
