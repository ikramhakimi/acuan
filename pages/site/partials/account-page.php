<?php
/**
 * Component: account page
 * Purpose:   Shared parts of the account pages: the page shell with a menu of the other pages, tiles and product rows.
 * Structure: account_page() prints the page. account_or_login() comes first and sends guests to the log in page.
 * Data:      account_page(): current (a key of ACCOUNT_PAGES), title, text, content (HTML), and optional side, as in page_shell().
 */
require_once __DIR__ . '/../data/account.php';
require_once __DIR__ . '/page-shell.php';

// In the order of the menus. The key is the path of the page.
const ACCOUNT_PAGES = [
  'account'               => ['label' => 'Overview', 'icon' => 'list'],
  'account/orders'        => ['label' => 'Orders', 'icon' => 'package'],
  'account/assessments'   => ['label' => 'Assessments', 'icon' => 'clipboard-list'],
  'account/prescriptions' => ['label' => 'Prescriptions', 'icon' => 'file-text'],
  'account/profile'       => ['label' => 'Profile', 'icon' => 'user'],
];

// Outcome of an assessment => its status. '' is one that the doctor has not answered yet.
const ASSESSMENT_STATUSES = [
  ''         => ['label' => 'With our doctor', 'variant' => 'warning'],
  'question' => ['label' => 'Doctor has a question', 'variant' => 'info'],
  'plan'     => ['label' => 'Reviewed', 'variant' => 'success'],
  'advice'   => ['label' => 'Doctor’s advice', 'variant' => 'info'],
  'closed'   => ['label' => 'Closed', 'variant' => 'neutral'],
];

// A pack with this many days left, or fewer, is due for a refill.
const REFILL_DAYS = 10;

const ACCOUNT_TILE = 'account-tile rounded-container bg-muted px-container py-row-y-xs';
const ACCOUNT_ROWS = 'divide-y divide-dashed divide-border';

function account_or_login(): array
{
  cart_start();
  $account = site_account();

  if ($account === null) {
    redirect_to('login');
  }

  return $account;
}

function account_page(array $page): void
{
  $links = [];
  foreach (ACCOUNT_PAGES as $path => $link) {
    $links[$path] = $link + ['href' => preview_account_url(url($path)), 'current' => $path === $page['current']];
  }
  ?>
  <div class="account wrap-anywhere">
    <?php page_shell([
      'header'  => ['title' => $page['title'], 'text' => $page['text'], 'actions' => $page['actions'] ?? ''],
      'menu'    => ['label' => 'Your account', 'links' => $links, 'class' => 'w-48'],
      'side'    => $page['side'] ?? [],
      'content' => $page['content'],
    ]); ?>
  </div>
  <?php
}

/** Button that puts something in the cart. $fields are those of pages/site/cart.php. */
function account_cart_form(array $fields, array $button): void
{
  ?>
  <form class="js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <?php foreach ($fields as $name => $value): ?>
      <input type="hidden" name="<?= e($name); ?>" value="<?= e($value); ?>">
    <?php endforeach; ?>
    <?php component('button', $button + ['type' => 'submit']); ?>
  </form>
  <?php
}

/**
 * Photo and name of a product, with a line of text under the name. $end is HTML on the right, $below under both.
 * With $is_tile the row is a tile of its own. Without it, the row sits in a tile with other rows.
 */
function account_product_row(
  array $product,
  string $text,
  string $end = '',
  string $below = '',
  bool $is_tile = false
): void
{
  $row_classes = class_names(
    'account-product flex items-start gap-item',
    $is_tile ? 'rounded-container bg-muted p-container' : 'py-row-y-md'
  );
  ?>
  <li class="<?= e($row_classes); ?>">
    <div class="w-16 shrink-0 sm:w-20">
      <?php component('image', ['src' => asset(product_photo($product['id'])), 'ratio' => 'square']); ?>
    </div>
    <div class="grid min-w-0 flex-1 gap-related">
      <div class="flex flex-wrap items-start justify-between gap-x-item gap-y-tight">
        <div class="min-w-0">
          <h3 class="font-semibold text-strong">
            <?php component('link', [
              'label'   => $product['name'],
              'href'    => product_url($product['id']),
              'variant' => 'standalone',
            ]); ?>
          </h3>
          <p><?= e($text); ?></p>
        </div>
        <?= $end; ?>
      </div>
      <?= $below; ?>
    </div>
  </li>
  <?php
}

/** How much of a pack is left. $item is an item of account_products() with days_left. */
function account_supply(array $item): void
{
  component('progress', [
    'label'      => 'Supply',
    'value'      => $item['days_left'],
    'max'        => $item['days_total'],
    'value_text' => $item['days_left'] . ' of ' . $item['days_total'] . ' days left',
    'variant'    => $item['days_left'] <= REFILL_DAYS ? 'warning' : 'primary',
    'size'       => 'sm',
  ]);
}

/** One tile with text. */
function account_text(string $text): void
{
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <p class="max-w-reading py-row-y-md text-pretty"><?= e($text); ?></p>
  </div>
  <?php
}

/** What came out of an assessment: the doctor's message or question, or why there is none. */
function account_assessment_message(array $assessment): void
{
  if ($assessment['outcome'] === '' && ($assessment['round']['reason'] ?? '') === 'concern') {
    account_text('Your doctor reads it today, and we’ll message you when there is an answer. There is nothing you need to do now.');
    return;
  }

  if ($assessment['outcome'] === '') {
    $start = $assessment['reply'] === null ? '' : 'Our doctor has your reply. ';
    account_text($start . 'You will hear from us within 24 hours. There is nothing you need to do now.');
    return;
  }

  if ($assessment['outcome'] === 'question') {
    account_assessment_question($assessment);
    account_text('Please reply by ' . $assessment['reply_by'] . '. If we don’t hear from you by then, we close this assessment. '
      . 'You can start again any time. It’s free.');
    return;
  }

  if ($assessment['outcome'] === 'closed') {
    account_text('Our doctor had a question for you, and we didn’t hear back within 14 days, so we closed this assessment on '
      . $assessment['reviewed'] . '. You can start again any time. It’s free.');
    return;
  }

  $doctors = require __DIR__ . '/../data/doctors.php';
  account_doctor_note($doctors[$assessment['doctor']], 'Reviewed ' . $assessment['reviewed'], $assessment['note']);
}

function account_assessment_question(array $assessment): void
{
  $doctors = require __DIR__ . '/../data/doctors.php';
  account_doctor_note($doctors[$assessment['doctor']], 'Asked ' . $assessment['asked'], $assessment['question']);
}

/** The doctor's question and the client's reply. */
function account_assessment_messages(array $assessment): void
{
  $reply = $assessment['reply'];
  account_assessment_question($assessment);
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="py-row-y-md">
      <h3 class="font-semibold text-strong">You</h3>
      <p>Replied <?= e(clinic_date('j F Y', $reply['at'])); ?></p>
      <p class="mt-related max-w-reading whitespace-pre-line text-pretty text-strong"><?= e($reply['text']); ?></p>
      <?php if ($reply['has_photo']): ?>
        <p class="mt-related">Photo added</p>
      <?php endif; ?>
    </div>
  </div>
  <?php
}

/** The Rx product the doctor chose, as one row. $assessment is a record of account_assessments() with a product in rx. */
function account_rx_row(array $assessment): void
{
  $product = $assessment['rx']['product'];
  $note    = $assessment['rx']['state'] === 'alternative'
    ? 'Our doctor chose this instead of ' . product_base_name($assessment['requested']) . '.'
    : 'The product you asked about.';

  ob_start();
  if (can_order($product)) {
    account_cart_form(['action' => 'add', 'id' => $product['id']], [
      'label'      => 'Add to Cart',
      'variant'    => 'secondary',
      'attributes' => ['aria-label' => 'Add to Cart: ' . $product['name']],
    ]);
  } elseif (rx_ordered($product)) {
    echo '<p>Already ordered</p>';
  } else {
    component('button', [
      'label'      => 'View Product',
      'href'       => product_url($product['id']),
      'variant'    => 'secondary',
      'attributes' => ['aria-label' => 'View Product: ' . $product['name']],
    ]);
  }
  $button = ob_get_clean();

  account_product_row(
    $product,
    (($product['size'] ?? '') ?: 'Set') . ', ' . site_price($product['price']) . ', prescription',
    $button,
    '<p>' . e($note) . '</p>'
  );
}

/** Button that asks about an assessment on WhatsApp. The message names the Rx product the client asked about. */
function account_message_button(array $assessment): array
{
  $shop  = require __DIR__ . '/../data/shop.php';
  $about = $assessment['requested'] === null ? '' : ' and ' . product_base_name($assessment['requested']);
  $text  = 'Hi, I have a question about my assessment ' . $assessment['number'] . $about . '.';

  return [
    'label'      => 'Message Us',
    'href'       => whatsapp_url($shop['whatsapp'], $text),
    'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Message Us on WhatsApp (opens in a new tab)'],
  ];
}

/**
 * Products of a care plan: the picks of $assessment, then the Rx product the doctor chose. $ordered_ids are the ones the
 * client already has. $prescription is a record of account_prescriptions(), or null. Its product comes last. While the
 * prescription is active, it shows the dosage, and can be ordered or says what comes first.
 */
function account_assessment_picks(array $assessment, array $ordered_ids, ?array $prescription = null): void
{
  $cart_button = function (array $product): string {
    ob_start();
    account_cart_form(['action' => 'add', 'id' => $product['id']], [
      'label'      => 'Add to Cart',
      'variant'    => 'secondary',
      'attributes' => ['aria-label' => 'Add to Cart: ' . $product['name']],
    ]);

    return ob_get_clean();
  };
  ?>
  <ul class="<?= e(ACCOUNT_TILE . ' ' . ACCOUNT_ROWS); ?>" role="list" aria-label="Doctor’s picks">
    <?php foreach ($assessment['picks'] as $pick): ?>
      <?php account_product_row(
        $pick,
        $pick['size'] . ', ' . site_price($pick['price']),
        in_array($pick['id'], $ordered_ids, true) ? '<p>Already ordered</p>' : $cart_button($pick)
      ); ?>
    <?php endforeach; ?>
    <?php if ($assessment['rx']['product'] !== null): ?>
      <?php account_rx_row($assessment); ?>
    <?php endif; ?>
    <?php if ($prescription !== null): ?>
      <?php
      $product = $prescription['product'];
      $note    = '<span class="font-medium text-strong">Dosage:</span> ' . e($prescription['directions']);
      $status  = $prescription['is_active'] ? rx_refill_status($product['id']) : '';
      $end     = '';

      if ($status === 'open') {
        $end = $cart_button($product);
      } elseif ($status !== '') {
        $end   = component_html('button', ['variant' => 'secondary'] + rx_refill_button($product, $status));
        $note .= '<br>' . e(REFILL_TEXTS[$status]);
      }

      if (!$prescription['is_active']) {
        $note = e($prescription['is_valid'] ? 'No packs left to order.' : 'Expired on ' . $prescription['until'] . '.');
      }

      $link = component_html('link', [
        'label'      => 'See prescription',
        'href'       => preview_account_url(url('account/prescriptions')) . '#' . strtolower($prescription['number']),
        'attributes' => ['aria-label' => 'See prescription ' . $prescription['number']],
      ]);
      account_product_row(
        $product,
        $product['size'] . ', ' . site_price($product['price']) . ', prescription',
        $end,
        '<p>' . $note . ' ' . $link . '</p>'
      );
      ?>
    <?php endif; ?>
  </ul>
  <?php
}

/** The answers of an assessment, or of its latest round, closed until the client opens them. */
function account_assessment_answers(array $assessment): void
{
  $round = $assessment['round'] ?? null;
  account_answers(
    strtolower($assessment['number']),
    $round === null ? answer_items($assessment['answers']) : round_items($round),
    $assessment['answers_title'] ?? 'Your answers'
  );
}

/** Questions and answers in one tile, closed until the client opens them. $id is unique on the page. */
function account_answers(string $id, array $items, string $title = 'Your answers'): void
{
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <?php component('accordion', [
      'id'    => 'answers-' . $id,
      'items' => [[
        'title'   => $title,
        'content' => component_html('data-list', [
          'items'   => $items,
          'columns' => 'split',
          'divided' => true,
        ]),
      ]],
    ]); ?>
  </div>
  <?php
}

/** Labels and values, one per row. $items: [['label' => 'Total', 'value' => 'RM 90.00']]. */
function account_facts(array $items): void
{
  ?>
  <dl class="<?= e(ACCOUNT_TILE . ' ' . ACCOUNT_ROWS); ?>">
    <?php foreach ($items as $item): ?>
      <div class="grid gap-x-item py-row-y-md sm:grid-cols-4">
        <dt><?= e($item['label']); ?></dt>
        <dd class="min-w-0 font-medium text-strong sm:col-span-3"><?= e($item['value']); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
  <?php
}

/** One tile with a sentence and a button, for a section without records. */
function account_empty(string $text, array $button): void
{
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="grid justify-items-start gap-item py-row-y-md">
      <p class="text-pretty"><?= e($text); ?></p>
      <?php component('button', $button); ?>
    </div>
  </div>
  <?php
}

/** What a doctor said, with their photo or initials. $doctor is a record of data/doctors.php. */
function account_doctor_note(array $doctor, string $line, string $note): void
{
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="flex items-start gap-item py-row-y-md">
      <?php component('avatar', [
        'name'       => str_replace('Dr ', '', $doctor['name']),
        'src'        => $doctor['photo'] === '' ? '' : asset($doctor['photo']),
        'size'       => 'lg',
        'decorative' => true,
      ]); ?>
      <div class="min-w-0">
        <h3 class="font-semibold text-strong"><?= e($doctor['name']); ?></h3>
        <p><?= e($line); ?></p>
        <p class="mt-related max-w-reading whitespace-pre-line text-pretty text-strong"><?= e($note); ?></p>
      </div>
    </div>
  </div>
  <?php
}
