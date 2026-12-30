<?php
/**
 * Account overview: what happens next and every product the client uses, beside a panel with the refill, the doctor
 * and help from the clinic.
 * A reply to the doctor's question posts here.
 * In Live every client sees the demo records. One without orders also sees the empty message below them.
 */
require_once __DIR__ . '/partials/account-page.php';
require_once __DIR__ . '/partials/reply-composer.php';

$account       = account_or_login();
$head_noindex  = true;
$page_title    = 'Your Account | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

$records       = demo_records();
$items         = account_products(true);
$events        = account_events(true);
$review        = assessment_status();
$outcome       = assessment_outcome();
$assessments   = account_assessments();
$questions     = array_filter($assessments, fn (array $item): bool => $item['outcome'] === 'question');
$question      = reset($questions) ?: null;
$reply_text    = '';
$reply_errors  = [];
// Found by number, because a renewal can come before the session's own assessment. A question about it has its own card.
$own           = array_column($assessments, null, 'number')[own_assessment_number()] ?? null;
$rx_assessment = in_array($outcome, ['plan', 'advice'], true) && ($own['rx']['state'] ?? '') !== '' ? $own : null;
$consultation  = consultation();
$consult_state = consultation_state($consultation);
$shop          = require __DIR__ . '/data/shop.php';
$doctor        = (require __DIR__ . '/data/doctors.php')['rujhan'];
$whatsapp_href = whatsapp_url($shop['whatsapp'], 'Hi, I have a question about my account.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();

  // One reply per question. A second post, or one for another assessment, only shows the page again.
  if ($question === null || ($_POST['assessment'] ?? $question['number']) !== $question['number']) {
    redirect_to('account');
  }

  [$reply_text, $reply_errors] = read_assessment_reply($question['number']);

  if ($reply_errors === []) {
    redirect_to('account');
  }
}

$is_reply_sent = take_reply_sent() !== '';

// The product to refill: the one with the fewest days left, when that is REFILL_DAYS or less and no new pack is on its way.
// Not one the client stopped, or has a problem with that the doctor is reviewing.
$due_items = array_filter($items, fn (array $item): bool => $item['state'] === 'delivered'
  && !in_array($item['follow_up']['key'], ['doctor', 'answered', 'stopped'], true)
  && ($item['days_left'] ?? 99) <= REFILL_DAYS
  && can_order($item['product']));
usort($due_items, fn (array $a, array $b): int => $a['days_left'] <=> $b['days_left']);
$due_item = $due_items[0] ?? null;

// The general note says to keep going, which must not stand beside a doctor's answer that says to stop. It also waits
// while the doctor has an open question, so there is one message from the doctor at a time.
$has_check_in = array_filter($items, fn (array $item): bool => $item['follow_up']['action'] === 'result') !== [];

$review_texts = [
  'none'     => ['text' => 'Answer 10 short questions and a doctor will review them for free.', 'label' => 'Start Free Assessment'],
  'pending'  => ['text' => 'Our doctor is reading your answers. You will hear from us within 24 hours.', 'label' => 'See Assessment'],
  'reviewed' => ['text' => 'Our doctor reviewed your answers and picked products for you.', 'label' => 'See Assessment'],
  'advice'   => ['text' => 'Our doctor read your answers and has some advice for you.', 'label' => 'See Assessment'],
  'closed'   => ['text' => 'We closed your assessment. You can start again any time.', 'label' => 'See Assessment'],
];

$render_events = function () use ($events): void {
  ?>
  <ol class="<?= e(ACCOUNT_TILE . ' ' . ACCOUNT_ROWS); ?>" role="list">
    <?php foreach ($events as $event): ?>
      <li class="grid gap-x-item py-row-y-md sm:grid-cols-4">
        <p><?= e($event['label']); ?></p>
        <div class="min-w-0 sm:col-span-3">
          <h3 class="font-semibold text-strong"><?= e($event['title']); ?></h3>
          <p class="text-pretty"><?= e($event['text']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ol>
  <?php
};

// The sentence and the next step of a follow-up. Next to any other step, a client can still report a problem.
$render_follow_up = function (array $item) use ($shop): void {
  $name       = $item['product']['name'];
  $text       = $item['follow_up']['text'];
  $action     = $item['follow_up']['action'];
  $can_refill = $action === 'refill' && can_order($item['product']);
  $ended      = in_array($action, ['renew', 'advice'], true) ? ended_prescription($item['product']['id']) : null;
  $links      = [
    'check_in' => ['Check In', check_in_url($item['product']['id'], 'choose')],
    'result'   => ['See Check-in', check_in_url($item['product']['id'])],
    'whatsapp' => ['Message Us', whatsapp_url($shop['whatsapp'], 'Hi, I’d like to start ' . $name . ' again.')],
    'renew'    => ['Renew Prescription', $ended === null ? url('account/prescriptions') : renewal_url($ended['number'])],
    'advice'   => [
      'See Doctor’s Advice',
      preview_account_url($ended === null ? url('account/assessments') : assessment_url($ended['assessment'])),
    ],
  ];

  if ($action === 'refill' && $item['product']['stock'] < 1) {
    $text = 'This product is sold out right now.';
  }
  ?>
  <div class="account-follow-up grid justify-items-start gap-item">
    <p class="text-pretty"><?= e($text); ?></p>
    <?php if ($can_refill): ?>
      <?php account_cart_form(['action' => 'add', 'id' => $item['product']['id']], [
        'label'      => 'Order Refill',
        'variant'    => 'secondary',
        'attributes' => ['aria-label' => 'Order Refill: ' . $name],
      ]); ?>
    <?php elseif (isset($links[$action])): ?>
      <?php
      [$label, $href] = $links[$action];
      $attributes     = ['aria-label' => $label . ': ' . $name];
      if ($action === 'whatsapp') {
        $attributes = [
          'target'     => '_blank',
          'rel'        => 'noopener',
          'aria-label' => $label . ': ' . $name . ' (opens WhatsApp in a new tab)',
        ];
      }
      component('button', ['label' => $label, 'href' => $href, 'variant' => 'secondary', 'attributes' => $attributes]);
      ?>
    <?php endif; ?>
    <?php if ($action !== 'check_in'): ?>
      <?php component('link', [
        'label'      => 'Report a Problem',
        'href'       => check_in_url($item['product']['id'], 'concern'),
        'attributes' => ['aria-label' => 'Report a Problem: ' . $name],
      ]); ?>
    <?php endif; ?>
  </div>
  <?php
};

$render_products = function () use ($items, $render_follow_up): void {
  ?>
  <ul class="grid grid-cols-1 gap-related" role="list">
    <?php foreach ($items as $item): ?>
      <?php
      ob_start();
      if ($item['days_left'] !== null) {
        account_supply($item);
      }
      if ($item['delivered']) {
        $render_follow_up($item);
      }
      $below = ob_get_clean();

      $status = component_html('status', [
        'label'   => $item['follow_up']['label'],
        'variant' => $item['follow_up']['variant'],
      ]);
      account_product_row($item['product'], ($item['product']['size'] ?? '') ?: 'Set', $status, $below, true);
      ?>
    <?php endforeach; ?>
  </ul>
  <?php
};

// What the doctor decided about the Rx product the client asked about, with the next step.
$render_rx = function () use ($rx_assessment): void {
  $has_product = $rx_assessment['rx']['product'] !== null;
  $result_href = preview_account_url(assessment_url($rx_assessment['number']));

  if ($has_product) {
    ?>
    <ul class="<?= e(ACCOUNT_TILE); ?>" role="list">
      <?php account_rx_row($rx_assessment); ?>
    </ul>
    <?php
  }
  ?>
  <div class="<?= e(ACCOUNT_TILE); ?>">
    <div class="flex flex-wrap gap-related py-row-y-md">
      <?php if ($has_product): ?>
        <?php component('button', ['label' => 'See Care Plan', 'href' => $result_href]); ?>
      <?php else: ?>
        <?php component('button', account_message_button($rx_assessment)); ?>
        <?php component('button', ['label' => 'See Advice', 'href' => $result_href, 'variant' => 'secondary']); ?>
      <?php endif; ?>
    </div>
  </div>
  <?php
};

// The doctor's open question: a dark card in a lighter dark frame, so it stands out from every other card. The frame has
// the assessment as its title and the reply below the card. It leaves 8px around the card, the same as around the tiles
// in the cards below.
$render_question = function (array $question) use ($reply_text, $reply_errors): void {
  $asked_by = (require __DIR__ . '/data/doctors.php')[$question['doctor']];
  ?>
  <section
    class="account-question scroll-mt-group rounded-container bg-zinc-700 p-related text-on-inverse"
    id="question"
    aria-labelledby="question-title"
  >
    <p class="px-container pt-related pb-inset font-semibold">Hair Assessment <?= e($question['number']); ?></p>
    <div class="account-question-card grid gap-group rounded-container bg-inverse p-container shadow-raised">
      <div class="flex items-center gap-inset">
        <?php component('avatar', [
          'name'       => str_replace('Dr ', '', $asked_by['name']),
          'src'        => $asked_by['photo'] === '' ? '' : asset($asked_by['photo']),
          'size'       => 'lg',
          'decorative' => true,
        ]); ?>
        <div class="min-w-0">
          <p class="font-semibold"><?= e($asked_by['name']); ?></p>
          <p class="text-on-inverse-muted text-sm mt-0.5">Asked <?= e($question['asked']); ?></p>
        </div>
      </div>
      <div class="grid gap-related">
        <h2 class="text-on-inverse-muted" id="question-title">Your Doctor Has a Question</h2>
        <p class="max-w-reading text-lg text-pretty"><?= e($question['question']); ?></p>
      </div>
    </div>
    <?php reply_composer($question, $reply_text, $reply_errors); ?>
  </section>
  <?php
};

ob_start();
if ($rx_assessment !== null) {
  $rx_asked = product_base_name($rx_assessment['requested']);
  $rx_name  = $rx_assessment['rx']['product'] === null ? '' : product_base_name($rx_assessment['rx']['product']);
  $rx_cards = [
    'recommended' => ['Your Doctor Recommends ' . $rx_name, 'You asked about it, and it suits what you told us.'],
    'alternative' => [
      'Your Doctor Chose ' . $rx_name,
      'You asked about ' . $rx_asked . '. Our doctor thinks this fits you better.',
    ],
    'talk'        => [
      'Your Doctor Wants to Talk First',
      'You asked about ' . $rx_asked . '. Our doctor would like to ask you more.',
    ],
  ];
  [$rx_title, $rx_text] = $rx_cards[$rx_assessment['rx']['state']];

  page_section_card('assessment', $rx_title, $rx_text, $render_rx, '', component_html('status', ASSESSMENT_STATUSES[$outcome]));
}
if ($question !== null) {
  $render_question($question);
}
if ($consultation !== null) {
  $consult_doctor = (require __DIR__ . '/data/doctors.php')[$consultation['doctor']]['short_name'];
  $consult_time   = $consultation['at'] === null ? '' : consultation_label($consultation) . '.';
  $consult_cards  = [
    'offered'  => [
      'Your Doctor Offers a Free Consultation',
      'Talk to ' . $consult_doctor . ' for ' . CONSULTATION_MINUTES . ' minutes, at the clinic or by video call.',
      'Pick a Time',
    ],
    'booked'   => ['Your Consultation Is Booked', $consult_time, 'See Booking'],
    'changing' => [
      'Your Consultation Is Booked',
      $consult_time . ' The change you asked for is waiting for our clinic team.',
      'See Booking',
    ],
    'done'     => ['Your Consultation Is Done', 'Read what ' . $consult_doctor . ' said.', 'See Result'],
    'missed'   => ['You Missed Your Consultation', 'It was on ' . $consult_time . ' You can book again for free.', 'Book Again'],
  ];
  [$consult_title, $consult_text, $consult_label] = $consult_cards[$consult_state];

  page_section_card('consultation', $consult_title, $consult_text, function () use ($consult_label, $consult_state): void {
    ?>
    <div class="<?= e(ACCOUNT_TILE); ?>">
      <div class="py-row-y-md">
        <?php component('button', [
          'label'   => $consult_label,
          'href'    => preview_account_url(url('account/consultation')),
          'variant' => in_array($consult_state, ['offered', 'missed'], true) ? 'primary' : 'secondary',
        ]); ?>
      </div>
    </div>
    <?php
  }, '', component_html('status', CONSULTATION_STATUSES[$consult_state]));
}
if ($events !== []) {
  page_section_card('next', 'What’s Next', 'Dates to remember, soonest first.', $render_events);
}
if ($items !== []) {
  page_section_card(
    'products',
    'Your Products',
    'What you use now, and how much is left.',
    $render_products,
    '',
    component_html('link', [
      'label' => 'See orders',
      'href'  => preview_account_url(url('account/orders')),
      'class' => 'font-medium text-strong',
    ])
  );
}

if (account_orders() === []) {
  page_section_card('products-empty', 'No Products Yet', 'What you use now, and how much is left.', function (): void {
    account_empty('You have no orders yet.', ['label' => 'Browse Products', 'href' => url('shop')]);
  });
}

// The sample client already has a reviewed assessment on its own page. An open question or an Rx decision has its own
// card, at the top.
if ($rx_assessment === null && $review !== 'question' && (account_sample() === null || $review !== 'none')) {
  $review_text = $review_texts[$outcome] ?? $review_texts[$review];
  page_section_card('assessment', 'Your Assessment', $review_text['text'], function () use ($review, $review_text): void {
    ?>
    <div class="<?= e(ACCOUNT_TILE); ?>">
      <div class="py-row-y-md">
        <?php component('button', [
          'label'   => $review_text['label'],
          'href'    => $review === 'none' ? url('assessment-quiz') : preview_account_url(url('account/assessments')),
          'variant' => 'secondary',
          'class'   => $review === 'none' ? 'js-assessment-start' : '',
        ]); ?>
      </div>
    </div>
    <?php
  });
}
if ($is_reply_sent) {
  component('toast', [
    'position' => 'top-center',
    'toasts'   => [['message' => 'Your reply is sent.', 'variant' => 'success']],
  ]);
}
$content = ob_get_clean();

ob_start();
?>
<?php if ($due_item !== null): ?>
  <?php
  $due_product = $due_item['product'];
  $due_label   = 'Order Refill, ' . site_price($due_product['price']);
  $order_by    = order_by_date($due_item['days_left']);
  // The negative margins leave 8px around the card, the same as the tiles in the cards beside it.
  $due_classes = class_names(
    'account-refill -mx-container -mt-container grid gap-item rounded-container p-container',
    'border border-border-overlay bg-surface bg-clip-padding shadow-raised',
    $records['note'] === '' ? '-mb-container' : ''
  );
  ?>
  <div class="<?= e($due_classes); ?>">
    <div class="flex items-start gap-item">
      <div class="w-20 shrink-0">
        <?php component('image', ['src' => asset(product_photo($due_product['id'])), 'ratio' => 'square']); ?>
      </div>
      <div class="min-w-0 flex-1">
        <h2 class="font-semibold text-strong">
          <?php component('link', [
            'label'   => $due_product['name'],
            'href'    => product_url($due_product['id']),
            'variant' => 'standalone',
          ]); ?>
        </h2>
        <p><?= e(($due_product['size'] ?? '') ?: 'Set'); ?></p>
      </div>
    </div>
    <?php account_supply($due_item); ?>
    <p class="text-pretty">
      <?php if ($order_by !== ''): ?>
        Order by <?= e($order_by); ?> so the next pack arrives in time.
      <?php else: ?>
        Order today. Delivery takes 1–2 working days.
      <?php endif; ?>
    </p>
    <?php account_cart_form(['action' => 'add', 'id' => $due_product['id']], [
      'label'      => $due_label,
      'size'       => 'lg',
      'class'      => 'w-full',
      'attributes' => ['aria-label' => $due_label . ': ' . $due_product['name']],
    ]); ?>
  </div>
<?php endif; ?>
<?php // An open question already shows the doctor, in its own card. ?>
<?php if ($records['note'] !== '' && $question === null): ?>
  <div class="account-doctor grid gap-inset">
    <div class="flex items-center gap-inset">
      <?php component('avatar', [
        'name'       => str_replace('Dr ', '', $doctor['name']),
        'src'        => asset($doctor['photo']),
        'size'       => 'lg',
        'decorative' => true,
      ]); ?>
      <div class="min-w-0">
        <h2 class="font-semibold text-strong"><?= e($doctor['name']); ?></h2>
        <p>Your doctor</p>
      </div>
    </div>
    <?php if (!$has_check_in): ?>
      <p class="rounded-container rounded-tl-none bg-surface px-container py-row-y-md text-pretty text-strong"><?= e($records['note']); ?></p>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?php if ($records['note'] !== ''): ?>
  <?php // Messages go to the clinic, not to the doctor, so this stands apart from the doctor above. ?>
  <div class="account-help grid gap-item">
    <div class="grid gap-tight">
      <h2 class="font-semibold text-strong">Need Help?</h2>
      <p class="text-pretty">Message our clinic team on WhatsApp about your orders or treatment.</p>
    </div>
    <?php component('button', [
      'label'      => 'Message Us',
      'href'       => $whatsapp_href,
      'variant'    => 'secondary',
      'class'      => 'w-full',
      'attributes' => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Message Us on WhatsApp (opens in a new tab)'],
    ]); ?>
  </div>
<?php endif; ?>
<?php
$side_content = trim(ob_get_clean());

account_page([
  'current' => 'account',
  'title'   => 'Hello, ' . $account['name'],
  'text'    => $records['month'] === null
    ? 'Your orders, assessments and prescriptions in one place.'
    : 'You’re in month ' . $records['month'] . ' of your treatment.',
  // On small screens the panel comes first, but an open question goes above it.
  'side'    => $side_content === '' ? [] : [
    'label'   => 'Refill and help',
    'content' => $side_content,
    'is_last' => $question !== null,
  ],
  'content' => $content,
]);
