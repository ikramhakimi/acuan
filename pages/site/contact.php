<?php
/**
 * Contact: direct channels, a message form, then the map with the opening hours and whether the clinic is open now.
 * Mockup: nothing is sent. The last message stays in the visitor's session, only to show the confirmation.
 * ?doctor=<id> or ?topic=<key> fills the form in advance.
 */
require_once __DIR__ . '/data/data.php';
require_once __DIR__ . '/data/account.php';
cart_start();

$page_title       = 'Contact Us | RR HairClinic';
$page_description = 'Message, call or visit RR HairClinic in Cyberjaya.';
$page_current     = 'contact';

$clinic  = require __DIR__ . '/data/clinic.php';
$shop    = require __DIR__ . '/data/shop.php';
$doctors = require __DIR__ . '/data/doctors.php';
$topics  = [
  'hair'        => 'Hair loss or scalp question',
  'treatment'   => 'Treatments and prices',
  'appointment' => 'Visiting the clinic',
  'order'       => 'An order or delivery',
];

$preview_key = preview_state();
if ($preview_key === 'live') {
  $doctor_id = is_string($_GET['doctor'] ?? null) && isset($doctors[$_GET['doctor']]) ? $_GET['doctor'] : '';
  $topic     = is_string($_GET['topic'] ?? null) && isset($topics[$_GET['topic']]) ? $_GET['topic'] : '';
} else {
  $doctor_id = preview_group()['states'][$preview_key]['doctor'] ?? '';
  $topic     = '';
}

$account   = (site_account() ?? []) + ['name' => '', 'email' => '', 'phone' => ''];
$values    = [
  'name'    => $account['name'],
  'email'   => $account['email'],
  'phone'   => $account['phone'],
  'topic'   => $doctor_id !== '' ? 'hair' : $topic,
  'message' => $doctor_id !== '' ? 'I would like to ask ' . $doctors[$doctor_id]['short_name'] . ' about ' : '',
];
$messages  = [
  'name'    => 'Enter your name.',
  'email'   => (require __DIR__ . '/data/checkout.php')['contact']['email']['error'],
  'topic'   => 'Choose what your message is about.',
  'message' => 'Write your message.',
];
$errors    = [];

if ($preview_key === 'contact-errors') {
  $errors = $messages;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $values = array_merge(array_fill_keys(array_keys($values), ''), array_intersect_key(posted_fields(), $values));

  if ($values['name'] === '') {
    $errors['name'] = $messages['name'];
  }
  if (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = $messages['email'];
  }
  if (!isset($topics[$values['topic']])) {
    $errors['topic'] = $messages['topic'];
  }
  if ($values['message'] === '') {
    $errors['message'] = $messages['message'];
  }

  if ($errors === []) {
    cart_start(true);
    $_SESSION['contact'] = ['name' => $values['name'], 'email' => $values['email']];
    redirect_to('contact?sent=1');
  }
}

$show_sent = $preview_key === 'live' ? isset($_GET['sent']) : $preview_key === 'contact-sent';
$sent      = $show_sent ? ($_SESSION['contact'] ?? null) : null;

// Open now, from the clinic's own time.
$now   = new DateTime('now', new DateTimeZone($clinic['timezone']));
$today = (int) $now->format('N');
$open  = clinic_is_open($clinic, $now);

$whatsapp_href = whatsapp_url($shop['whatsapp'], 'Hi, I have a question.');
$map_query     = rawurlencode($clinic['name'] . ', ' . implode(' ', $clinic['address']));

$channels = [
  ['icon' => 'message-square', 'title' => 'WhatsApp', 'text' => 'The quickest way to reach our team', 'href' => $whatsapp_href],
  ['icon' => 'phone', 'title' => $clinic['phone'], 'text' => 'Call during opening hours', 'href' => $clinic['phone_href']],
  ['icon' => 'mail', 'title' => $clinic['email'], 'text' => 'We reply within one working day', 'href' => 'mailto:' . $clinic['email']],
];

ob_start();
?>
<div class="contact-fields grid gap-item sm:grid-cols-2">
  <?php component('input', [
    'label'      => 'Name',
    'name'       => 'name',
    'value'      => $values['name'],
    'error'      => $errors['name'] ?? '',
    'required'   => true,
    'class'      => 'sm:col-span-2',
    'attributes' => ['autocomplete' => 'name', 'data-error' => $messages['name']],
  ]); ?>
  <?php component('input', [
    'label'      => 'Email',
    'name'       => 'email',
    'type'       => 'email',
    'value'      => $values['email'],
    'error'      => $errors['email'] ?? '',
    'required'   => true,
    'attributes' => ['autocomplete' => 'email', 'data-error' => $messages['email']],
  ]); ?>
  <?php component('input', [
    'label'      => 'Phone (optional)',
    'name'       => 'phone',
    'type'       => 'tel',
    'value'      => $values['phone'],
    'attributes' => ['autocomplete' => 'tel'],
  ]); ?>
  <?php component('select', [
    'label'       => 'What is it about?',
    'name'        => 'topic',
    'options'     => $topics,
    'value'       => $values['topic'],
    'placeholder' => 'Choose a topic',
    'error'       => $errors['topic'] ?? '',
    'required'    => true,
    'class'       => 'sm:col-span-2',
    'attributes'  => ['data-error' => $messages['topic']],
  ]); ?>
  <?php component('textarea', [
    'label'      => 'Message',
    'name'       => 'message',
    'value'      => $values['message'],
    'error'      => $errors['message'] ?? '',
    'required'   => true,
    'rows'       => 5,
    'class'      => 'sm:col-span-2',
    'attributes' => ['data-error' => $messages['message']],
  ]); ?>
</div>
<?php $form_content = ob_get_clean(); ?>
<div class="contact grid grid-cols-1 gap-page-y">
  <section class="contact-main mx-auto grid w-full max-w-page items-start gap-section px-gutter lg:grid-cols-2" aria-labelledby="contact-title">
    <div class="grid gap-section">
      <div class="grid gap-item">
        <h1 class="text-5xl font-display font-semibold text-balance text-strong sm:text-7xl" id="contact-title">Talk to the Clinic</h1>
        <p class="max-w-medium text-base text-pretty">Ask about your hair, a treatment or an order. A real person answers.</p>
      </div>
      <ul class="contact-channels grid gap-related" role="list">
        <?php foreach ($channels as $channel): ?>
          <li>
            <a
              class="group/channel flex items-center gap-item rounded-container py-row-y-md outline-ring focus-visible:outline-2"
              href="<?= e($channel['href']); ?>"
            >
              <span class="grid size-14 shrink-0 place-items-center rounded-container bg-mist text-primary">
                <?php component('icon', ['name' => $channel['icon']]); ?>
              </span>
              <span class="grid min-w-0">
                <span class="text-xl font-semibold wrap-break-word text-strong underline-offset-4 group-hover/channel:underline"><?= e($channel['title']); ?></span>
                <span><?= e($channel['text']); ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="contact-card scroll-mt-section rounded-container-lg bg-mist p-container-xl lg:p-gutter-lg" id="message-form">
      <?php if ($sent !== null): ?>
        <div class="grid justify-items-start gap-group" role="status">
          <span class="grid size-14 place-items-center rounded-container bg-surface text-success">
            <?php component('icon', ['name' => 'circle-check']); ?>
          </span>
          <div class="grid gap-related">
            <h2 class="text-3xl font-display font-semibold text-balance text-strong">Message Sent, <?= e($sent['name']); ?></h2>
            <p class="text-base text-pretty">We will reply to <?= e($sent['email']); ?> within one working day.</p>
          </div>
          <?php component('button', ['label' => 'Send Another Message', 'variant' => 'secondary', 'href' => url('contact')]); ?>
        </div>
      <?php else: ?>
        <div class="grid gap-group">
          <h2 class="text-3xl font-display font-semibold text-strong">Send a Message</h2>
          <?php component('form', [
            'action'  => url('contact') . '#message-form',
            'content' => $form_content,
            'errors'  => $errors,
            'actions' => [['label' => 'Send Message', 'type' => 'submit', 'size' => 'lg', 'class' => 'w-full']],
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="contact-visit mx-auto grid w-full max-w-wide gap-group px-inset" aria-labelledby="visit-title">
    <div class="mx-auto grid w-full max-w-page gap-related px-inset">
      <h2 class="text-3xl font-display font-semibold text-strong lg:text-5xl" id="visit-title">Visit us in Cyberjaya</h2>
      <p class="text-base text-pretty"><?= e(implode(' ', $clinic['address'])); ?></p>
    </div>

    <?php // The hours card overlaps the map from lg, and sits under it on small screens. ?>
    <div class="contact-location relative grid gap-inset">
      <iframe
        class="h-96 w-full rounded-container-lg bg-muted lg:h-144"
        src="https://maps.google.com/maps?q=<?= e($map_query); ?>&amp;z=15&amp;output=embed"
        title="Map showing <?= e($clinic['name']); ?>"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
      <div class="contact-hours grid gap-group rounded-container bg-ink p-container-xl text-on-ink [--color-ring:var(--text-color-on-ink)] lg:absolute lg:inset-y-group lg:right-group lg:w-96 lg:content-between lg:shadow-lifted">
        <div class="grid gap-related">
          <p class="flex items-center gap-related text-on-ink-body">
            <span class="<?= e(class_names('size-3 rounded-full', $open ? 'bg-green-400' : 'bg-amber-400')); ?>" aria-hidden="true"></span>
            <?= e($now->format('l, g:i A')); ?> in Cyberjaya
          </p>
          <p class="text-4xl font-semibold tracking-tight"><?= $open ? 'Open now' : 'Closed now'; ?></p>
        </div>
        <dl class="grid gap-tight">
          <?php foreach ($clinic['hours'] as $row): ?>
            <?php $is_today = in_array($today, $row['days'], true); ?>
            <div class="<?= e(class_names('flex justify-between gap-item rounded-control px-row-x py-row-y-sm', $is_today ? 'bg-white/10 font-semibold' : 'text-on-ink-body')); ?>">
              <dt><?= e($row['label']); ?><?php if ($is_today): ?><span class="sr-only"> (today)</span><?php endif; ?></dt>
              <dd><?= e($row['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <?php component('button', [
          'label'         => 'Get Directions',
          'variant'       => 'secondary',
          'size'          => 'lg',
          'href'          => 'https://www.google.com/maps/search/?api=1&query=' . $map_query,
          'icon'          => 'external-link',
          'icon_position' => 'end',
          'attributes'    => ['target' => '_blank', 'rel' => 'noopener', 'aria-label' => 'Get Directions (opens in a new tab)'],
        ]); ?>
      </div>
    </div>
  </section>
</div>
