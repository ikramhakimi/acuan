<?php
/**
 * Dialog of the prescription products: why a doctor comes first, the steps, and products that need no prescription.
 * One dialog for every Rx product on the page. rx-dialog.js opens it and fills in the product that was clicked.
 * The flow is in flows/rx-product.md. The clinic must approve the reasons and the 24-hour reply before launch.
 */
$rx_reasons = [
  [
    'title' => 'The cause matters',
    'text'  => 'Hair loss has many causes, and this medicine only helps with some of them.',
  ],
  [
    'title' => 'Your safety',
    'text'  => 'It can cause side effects, and is not safe with some health conditions, other medicines or pregnancy.',
  ],
  [
    'title' => 'The rules',
    'text'  => 'In Malaysia, prescription medicine can only be supplied after a doctor has assessed you.',
  ],
];

$rx_steps = [
  ['title' => 'Answer 10 short questions', 'text' => 'About your hair, scalp and health.'],
  ['title' => 'Create a free account', 'text' => 'So our doctor can send you an answer.'],
  ['title' => 'Hear from a doctor within 24 hours', 'text' => 'If it suits you, they will recommend it and help you get started.'],
];

// All are in the page. The ones the cart already covers are hidden, here and by rx-dialog.js after a change.
$rx_others = array_filter(array_map(fn (string $id): array => shop_products()[$id] ?? [], RX_ALTERNATIVES));
$rx_open   = rx_alternatives();

ob_start();
?>
<div class="rx-dialog-body grid gap-group">
  <div class="rx-product flex items-center gap-item rounded-container bg-muted p-inset">
    <div class="w-20 shrink-0">
      <img class="js-rx-photo aspect-square w-full rounded-container object-cover" alt="" width="80" height="80">
    </div>
    <div class="grid min-w-0 flex-1 gap-tight">
      <p class="text-lg font-semibold text-strong js-rx-name"></p>
      <p class="tabular-nums js-rx-price"></p>
    </div>
    <?php include APP_ROOT . '/pages/site/partials/prescription-label.php'; ?>
  </div>
  <section class="rx-reasons grid gap-inset" aria-labelledby="rx-reasons-title">
    <h3 class="text-lg font-semibold text-strong" id="rx-reasons-title">Why we ask for this</h3>
    <ul class="grid gap-item sm:grid-cols-3" role="list">
      <?php foreach ($rx_reasons as $rx_reason): ?>
        <li class="grid content-start gap-tight">
          <h4 class="font-semibold text-strong"><?= e($rx_reason['title']); ?></h4>
          <p class="text-pretty"><?= e($rx_reason['text']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section class="rx-steps grid gap-inset rounded-container bg-mist p-container-lg" aria-labelledby="rx-steps-title">
    <h3 class="text-lg font-semibold text-strong" id="rx-steps-title">How it works</h3>
    <ol class="grid gap-inset" role="list">
      <?php foreach ($rx_steps as $index => $rx_step): ?>
        <li class="flex gap-inset">
          <span class="w-4 shrink-0 font-semibold text-primary tabular-nums" aria-hidden="true"><?= $index + 1; ?></span>
          <div class="grid min-w-0">
            <h4 class="font-semibold text-strong"><?= e($rx_step['title']); ?></h4>
            <p class="text-pretty"><?= e($rx_step['text']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
  <section
    class="rx-others grid gap-inset js-rx-others"
    aria-labelledby="rx-others-title"
    <?= attributes(['hidden' => $rx_open === []]); ?>
  >
    <div class="grid gap-tight">
      <h3 class="text-lg font-semibold text-strong" id="rx-others-title">Want something you can use today?</h3>
      <p class="text-pretty">Everyday care for your scalp and fuller-looking hair. No prescription needed.</p>
    </div>
    <ul class="grid gap-item" role="list">
      <?php foreach ($rx_others as $rx_other): ?>
        <li
          class="rx-other js-rx-other"
          <?= attributes(['data-id' => $rx_other['id'], 'hidden' => !in_array($rx_other['id'], $rx_open, true)]); ?>
        >
          <form class="grid gap-tight js-cart-form" method="post" action="<?= e(url('cart')); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= e($rx_other['id']); ?>">
            <div class="flex items-center gap-item">
              <div class="w-16 shrink-0">
                <?php component('image', ['src' => asset(product_photo($rx_other['id'])), 'ratio' => 'square']); ?>
              </div>
              <div class="grid min-w-0 flex-1">
                <?php component('link', [
                  'label'   => $rx_other['name'],
                  'href'    => product_url($rx_other['id']),
                  'variant' => 'standalone',
                  'class'   => 'font-medium text-strong',
                ]); ?>
                <p class="tabular-nums"><?= e(site_price($rx_other['price'])); ?></p>
              </div>
              <?php component('button', [
                'label'      => 'Add',
                'type'       => 'submit',
                'variant'    => 'secondary',
                'size'       => 'sm',
                'attributes' => ['aria-label' => 'Add to cart: ' . $rx_other['name']],
              ]); ?>
            </div>
            <p class="text-sm text-danger js-cart-form-error" role="alert" hidden></p>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
<?php
// The trigger stays hidden: rx-dialog.js clicks it, so dialog.js does the opening.
component('dialog', [
  'id'                => 'rx-dialog',
  'title'             => 'A doctor needs to recommend this first',
  'description'       => 'The assessment is free, and you do not have to buy anything.',
  'size'              => 'lg',
  'close_on_backdrop' => true,
  'trigger'           => ['label' => 'About prescription products', 'attributes' => ['hidden' => true]],
  'content'           => ob_get_clean(),
  'actions'           => [
    [
      'label' => 'Start Free Assessment',
      'href'  => url('assessment-quiz'),
      'size'  => 'lg',
      'class' => 'grow js-assessment-start',
    ],
    [
      'label'   => 'View Full Details',
      'href'    => url('shop'),
      'variant' => 'secondary',
      'size'    => 'lg',
      'class'   => 'grow js-rx-details',
    ],
  ],
]);
