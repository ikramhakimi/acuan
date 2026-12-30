<?php
/**
 * Account overview: what happens next and every product the client uses, beside a panel with the refill and the doctor.
 * In Live every client sees the demo records. One without orders also sees the empty message below them.
 */
require_once __DIR__ . '/partials/account-page.php';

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
$questions     = array_filter(account_assessments(), fn (array $item): bool => $item['outcome'] === 'question');
$question      = reset($questions) ?: null;
$consultation  = consultation();
$consult_state = consultation_state($consultation);
$shop          = require __DIR__ . '/data/shop.php';
$doctor        = (require __DIR__ . '/data/doctors.php')['rujhan'];
$whatsapp_href = whatsapp_url($shop['whatsapp'], 'Hi, I have a question about my order.');

// The product to refill: the one with the fewest days left, when that is 10 or less and no new pack is on its way.
// Not one the client stopped, or has a problem with that the doctor is reviewing.
$due_items = array_filter($items, fn (array $item): bool => $item['state'] === 'delivered'
  && !in_array($item['follow_up']['key'], ['doctor', 'stopped'], true)
  && ($item['days_left'] ?? 99) <= 10
  && can_order($item['product']));
usort($due_items, fn (array $a, array $b): int => $a['days_left'] <=> $b['days_left']);
$due_item = $due_items[0] ?? null;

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

// The sentence and the next step of a follow-up. Check-ins go to WhatsApp until there is a check-in page.
$render_follow_up = function (array $item) use ($shop): void {
  $name       = $item['product']['name'];
  $text       = $item['follow_up']['text'];
  $action     = $item['follow_up']['action'];
  $can_refill = $action === 'refill' && can_order($item['product']);
  $ended      = in_array($action, ['renew', 'advice'], true) ? ended_prescription($item['product']['id']) : null;
  $links      = [
    'check_in' => ['Check In on WhatsApp', whatsapp_url($shop['whatsapp'], 'Hi, I’d like to check in about ' . $name . '.')],
    'whatsapp' => ['Message Us', whatsapp_url($shop['whatsapp'], 'Hi, I’d like to start ' . $name . ' again.')],
    'renew'    => ['Renew Prescription', $ended === null ? url('account/prescriptions') : renewal_url($ended['number'])],
    'advice'   => [
      'See Doctor’s Advice',
      preview_account_url($ended === null ? url('account/assessments') : assessment_url($ended['assessment'])),
    ],
  ];

  if ($action === 'refill' && !$can_refill) {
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
      if (in_array($action, ['check_in', 'whatsapp'], true)) {
        $attributes = [
          'target'     => '_blank',
          'rel'        => 'noopener',
          'aria-label' => $label . ': ' . $name . ' (opens WhatsApp in a new tab)',
        ];
      }
      component('button', ['label' => $label, 'href' => $href, 'variant' => 'secondary', 'attributes' => $attributes]);
      ?>
    <?php endif; ?>
  </div>
  <?php
};

$render_products = function () use ($items, $render_follow_up): void {
  ?>
  <ul class="<?= e(ACCOUNT_TILE . ' ' . ACCOUNT_ROWS); ?>" role="list">
    <?php foreach ($items as $item): ?>
      <?php
      ob_start();
      if ($item['days_left'] !== null) {
        ?>
        <div class="flex items-center gap-item">
          <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-border" aria-hidden="true">
            <div class="h-full rounded-full bg-primary" style="width: <?= e(round($item['days_left'] / $item['days_total'] * 100)); ?>%"></div>
          </div>
          <p class="w-24 shrink-0 text-right tabular-nums"><?= e($item['days_left']); ?> days left</p>
        </div>
        <?php
      }
      if ($item['state'] === 'delivered') {
        $render_follow_up($item);
      }
      $below = ob_get_clean();

      $status = component_html('status', [
        'label'   => $item['follow_up']['label'],
        'variant' => $item['follow_up']['variant'],
      ]);
      account_product_row($item['product'], ($item['product']['size'] ?? '') ?: 'Set', $status, $below);
      ?>
    <?php endforeach; ?>
  </ul>
  <?php
};

ob_start();
if ($question !== null) {
  page_section_card(
    'question',
    'Your Doctor Has a Question',
    'Hair Assessment ' . $question['number'] . '. Please reply by ' . $question['reply_by'] . '.',
    function () use ($question): void {
      ?>
      <div class="<?= e(ACCOUNT_TILE); ?>">
        <div class="py-row-y-md">
          <?php component('button', [
            'label' => 'Reply to Doctor',
            'href'  => preview_account_url(assessment_url($question['number'])),
          ]); ?>
        </div>
      </div>
      <?php
    }
  );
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

// The sample client already has a reviewed assessment on its own page. An open question has its own card, at the top.
if ($review !== 'question' && (account_sample() === null || $review !== 'none')) {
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
$content = ob_get_clean();

ob_start();
?>
<?php if ($due_item !== null): ?>
  <?php $due_label = 'Order Refill, ' . site_price($due_item['product']['price']); ?>
  <div class="account-refill grid gap-group">
    <h2 class="grid">
      <span class="text-4xl font-semibold tracking-tight text-strong"><?= e($due_item['days_left']); ?> days left</span>
      <span class="text-base font-normal"><?= e($due_item['product']['name']); ?></span>
    </h2>
    <?php component('image', ['src' => asset(product_photo($due_item['product']['id'])), 'ratio' => 'square', 'class' => 'max-lg:hidden']); ?>
    <?php account_cart_form(['action' => 'add', 'id' => $due_item['product']['id']], [
      'label'      => $due_label,
      'size'       => 'lg',
      'class'      => 'w-full',
      'attributes' => ['aria-label' => $due_label . ': ' . $due_item['product']['name']],
    ]); ?>
  </div>
<?php endif; ?>
<?php if ($records['note'] !== ''): ?>
  <div class="<?= e(class_names('account-doctor grid gap-inset', $due_item === null ? '' : 'border-t border-border pt-group')); ?>">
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
    <p class="rounded-container rounded-tl-none bg-surface px-container py-row-y-md text-pretty text-strong"><?= e($records['note']); ?></p>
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
  'side'    => $side_content === '' ? [] : ['label' => 'Refill and doctor', 'content' => $side_content],
  'content' => $content,
]);
