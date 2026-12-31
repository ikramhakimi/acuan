<?php
/**
 * Dialog of the prescription products: the product, the steps, what people get, why a doctor comes first, and products
 * that need no prescription. From md, the product fills the left side. On small screens it is a row on top.
 * One dialog for every Rx product on the page. rx-dialog.js opens it and fills in the product that was clicked.
 * After an assessment is sent, the same dialog has a second version with its own main button, and rx-dialog.js
 * hides the parts marked with js-rx-start. While the doctor waits for a reply, js-rx-question shows what they asked.
 * The flow is in flows/rx-product.md. The clinic must approve the reasons and the 24-hour reply before launch.
 */
$rx_steps = [
  ['title' => 'You answer', 'text' => '10 short questions, then create a free account.'],
  ['title' => 'A doctor reviews', 'text' => 'You hear back within 24 hours.'],
  ['title' => 'You get a plan', 'text' => 'With the products that suit you best.'],
];

$rx_gains = [
  'The best products for your hair and scalp, even if it is not this one',
  'A check against your health and other medicines',
  'A free answer, with no need to buy',
];

$rx_reasons = [
  'Hair loss has many causes, and this medicine only helps with some of them.',
  'It can cause side effects, and is not safe with some health conditions, other medicines or pregnancy.',
  'In Malaysia, prescription medicine can only be supplied after a doctor has assessed you.',
];

$rx_reasons_html = '<ul class="grid list-square gap-related pl-indent-list marker:text-muted">'
  . implode('', array_map(fn (string $reason): string => '<li>' . e($reason) . '</li>', $rx_reasons))
  . '</ul>';

// All are in the page. The ones the cart already covers are hidden, here and by rx-dialog.js after a change.
$rx_others = array_filter(array_map(fn (string $id): array => shop_products()[$id] ?? [], RX_ALTERNATIVES));
$rx_open   = rx_alternatives();

$rx_actions = [
  [
    'label' => "See If I'm Eligible",
    'href'  => url('assessment-quiz'),
    'size'  => 'lg',
    'class' => 'grow js-assessment-start js-rx-assessment',
  ],
];

// One assessment means all products with a decision dialog share the same action.
$rx_candidates = isset($_SESSION['assessment']) ? shop_products() : [];
foreach ($rx_candidates as $rx_item) {
  if (!$rx_item['prescription']) {
    continue;
  }

  $dialog_state = rx_state($rx_item);
  if ($dialog_state === 'review') {
    $rx_action = ['label' => 'View Account', 'href' => preview_account_url(url('account'))];
  } elseif ($dialog_state === 'question') {
    $rx_action = [
      'label' => 'Answer the Question',
      'href'  => preview_account_url(assessment_url(own_assessment_number())),
    ];
  } elseif ($dialog_state === 'alternative') {
    $chosen    = rx_decision()['product'];
    $rx_action = ['label' => 'View ' . product_base_name($chosen), 'href' => product_url($chosen['id'])];
  } elseif ($dialog_state === 'talk') {
    require_once APP_ROOT . '/pages/site/partials/account-page.php';
    $rx_action = account_message_button(['number' => own_assessment_number(), 'requested' => $rx_item]);
  } else {
    continue;
  }

  $rx_action['attributes']['hidden'] = true;
  $rx_actions[] = $rx_action + [
    'size'  => 'lg',
    'class' => 'grow h-fit min-h-control-lg max-w-full text-center whitespace-normal! js-rx-decision',
  ];
  break;
}

$rx_actions[] = [
  'label'   => 'View Full Details',
  'href'    => url('shop'),
  'variant' => 'secondary',
  'size'    => 'lg',
  'class'   => 'grow js-rx-details',
];

ob_start();
?>
<div class="rx-dialog-body grid gap-group">
  <?php // From md it is placed against the dialog itself, in the space that the dialog's left padding keeps free. ?>
  <div class="rx-product flex items-center gap-item overflow-hidden rounded-container bg-photo p-inset overlay-border md:absolute md:inset-y-related md:left-related md:w-80 md:flex-col md:items-stretch md:gap-0 md:p-0">
    <div class="w-20 shrink-0 md:flex md:min-h-0 md:w-full md:flex-1 md:items-center">
      <img class="aspect-square w-full object-cover js-rx-photo" alt="" width="320" height="320">
    </div>
    <div class="flex min-w-0 flex-1 items-center justify-between gap-item md:flex-none md:items-end md:p-container-lg">
      <div class="grid min-w-0 gap-tight">
        <p class="text-lg font-semibold text-strong js-rx-name"></p>
        <p class="text-strong tabular-nums js-rx-price"></p>
      </div>
      <?php include APP_ROOT . '/pages/site/partials/prescription-label.php'; ?>
    </div>
  </div>

  <?php if (assessment_status() === 'question'): ?>
    <section class="rx-question grid gap-item js-rx-question" aria-labelledby="rx-question-title" hidden>
      <div class="grid gap-related rounded-container bg-muted p-container">
        <h3 id="rx-question-title">Our doctor asked:</h3>
        <p class="text-lg font-medium text-pretty text-strong"><?= e(SAMPLE_NOTES['question']); ?></p>
      </div>
      <p>Once you reply, you will hear back within 24 hours.</p>
    </section>
  <?php endif; ?>

  <section class="rx-steps js-rx-start" aria-labelledby="rx-steps-title">
    <h3 class="sr-only" id="rx-steps-title">How it works</h3>
    <ol class="grid gap-item sm:grid-cols-3" role="list">
      <?php foreach ($rx_steps as $index => $rx_step): ?>
        <li class="flex gap-inset sm:grid sm:content-start">
          <span
            class="flex size-control-sm shrink-0 items-center justify-center rounded-full bg-muted text-sm font-semibold text-strong tabular-nums"
            aria-hidden="true"
          ><?= $index + 1; ?></span>
          <div class="grid min-w-0 content-start gap-tight">
            <h4 class="font-semibold text-strong"><?= e($rx_step['title']); ?></h4>
            <p class="text-sm text-pretty"><?= e($rx_step['text']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="rx-gains grid gap-inset rounded-container bg-muted p-container js-rx-start" aria-labelledby="rx-gains-title">
    <h3 class="font-semibold text-strong" id="rx-gains-title">What you get from the doctor</h3>
    <ul class="grid gap-related" role="list">
      <?php foreach ($rx_gains as $rx_gain): ?>
        <li class="flex gap-related text-pretty">
          <?php component('icon', ['name' => 'check', 'size' => 'sm', 'class' => 'mt-0.5 text-success']); ?>
          <?= e($rx_gain); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php component('accordion', [
    'id'    => 'rx-reasons',
    'items' => [['title' => 'Why do I need a doctor first?', 'content' => $rx_reasons_html]],
    'class' => 'rounded-container bg-muted [&_.accordion-panel]:px-container [&_.accordion-trigger]:px-container js-rx-start',
  ]); ?>

  <section
    class="rx-others grid gap-inset js-rx-others"
    aria-labelledby="rx-others-title"
    <?= attributes(['hidden' => $rx_open === []]); ?>
  >
    <div class="grid gap-tight">
      <h3 class="font-semibold text-strong" id="rx-others-title">Want something you can use today?</h3>
      <p class="text-sm text-pretty">Everyday care for your scalp and fuller-looking hair. No prescription needed.</p>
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
  'title'             => 'Is this product right for you?',
  'description'       => 'It needs a prescription, so a doctor checks first.',
  'size'              => 'xl',
  'close_on_backdrop' => true,
  'class'             => 'md:min-h-140 md:pl-82',
  'trigger'           => ['label' => 'About prescription products', 'attributes' => ['hidden' => true]],
  'content'           => ob_get_clean(),
  'actions'           => $rx_actions,
]);
