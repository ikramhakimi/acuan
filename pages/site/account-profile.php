<?php
/**
 * Profile: photo, personal details, delivery address, notifications, password, and the client's data.
 * Every form posts here with its section name. Mockup: changes stay in the session until Log Out, and passwords are only
 * checked for length, never kept. ?download=1 sends the client's records as a file.
 */
require_once __DIR__ . '/partials/account-page.php';

$account       = account_or_login();
$head_noindex  = true;
$page_title    = 'Your Profile | RR HairClinic';
$page_current  = 'account';
$page_has_band = true;

// The same fields as the checkout, so the saved values fill it in.
$checkout = require __DIR__ . '/data/checkout.php';
$sections = [
  'details'  => [
    'name'     => $checkout['delivery']['name'] + ['class' => 'sm:col-span-2'],
    'email'    => $checkout['contact']['email'],
    'phone'    => $checkout['contact']['phone'] + ['hint' => 'We send doctor replies here on WhatsApp.'],
    'birthday' => [
      'label'        => 'Date of birth',
      'autocomplete' => 'bday',
      'pattern'      => '[0-9]{2}/[0-9]{2}/[0-9]{4}',
      'placeholder'  => 'DD/MM/YYYY',
      'hint'         => 'Our doctor needs this to recommend safe treatment.',
      'error'        => 'Enter your date of birth, such as 14/02/1994.',
    ],
  ],
  'address'  => [
    'address'  => $checkout['delivery']['address'] + ['class' => 'sm:col-span-2'],
    'city'     => $checkout['delivery']['city'],
    'postcode' => $checkout['delivery']['postcode'],
    'state'    => $checkout['delivery']['state'],
  ],
  'password' => [
    'current_password' => ['label' => 'Current password', 'error' => 'Enter your current password.'],
    'new_password'     => [
      'label'        => 'New password',
      'autocomplete' => 'new-password',
      'hint'         => 'Use at least 8 characters.',
      'minlength'    => 8,
      'error'        => 'Enter a password with at least 8 characters.',
    ],
  ],
];
$notifications = [
  'doctor_whatsapp' => ['label' => 'Doctor replies on WhatsApp', 'hint' => 'Questions from your doctor and when your plan is ready.'],
  'doctor_email'    => ['label' => 'Doctor replies by email', 'hint' => 'A copy of every doctor update, for your records.'],
  'reminders'       => ['label' => 'Check-ins and refill reminders', 'hint' => 'How your treatment is going, and when you’re running low.'],
  'offers'          => ['label' => 'Offers and hair care tips', 'hint' => 'Occasional emails. Unsubscribe any time.'],
];
$saved_texts   = [
  'photo'         => 'Your photo is saved.',
  'details'       => 'Your details are saved.',
  'address'       => 'Your address is saved. It fills in the checkout.',
  'notifications' => 'Your choices are saved.',
  'password'      => 'Your password is changed.',
];

$values = $account;
$errors = [];
$posted = '';

$is_birthday = function (string $value): bool {
  [$day, $month, $year] = array_map('intval', explode('/', $value)) + [0, 0, 0];

  return checkdate($month, $day, $year) && $year >= 1900 && mktime(0, 0, 0, $month, $day, $year) < time();
};

$is_valid = function (string $name, array $field, string $value) use ($is_birthday): bool {
  return $value !== ''
    && ($name !== 'birthday' || $is_birthday($value))
    && (($field['type'] ?? '') !== 'email' || filter_var($value, FILTER_VALIDATE_EMAIL) !== false)
    && mb_strlen($value) >= ($field['minlength'] ?? 1)
    && (!isset($field['pattern']) || preg_match('~^' . $field['pattern'] . '$~D', $value) === 1)
    && (!isset($field['options']) || isset($field['options'][$value]));
};

if (isset($_GET['download'])) {
  $orders = array_map(fn (array $order): array => [
    'number' => $order['number'],
    'date'   => $order['date'],
    'items'  => array_map(fn (array $line): string => $line['quantity'] . ' x ' . $line['product']['name'], $order['lines']),
    'total'  => site_price($order['total']),
  ], account_orders());
  $prescriptions = array_map(fn (array $item): array => [
    'number'  => $item['number'],
    'product' => $item['product']['name'],
    'issued'  => $item['issued'],
    'until'   => $item['until'],
  ], account_prescriptions(preview_state() !== 'live'));
  $answers = array_column(account_sample()['assessments'] ?? [], 'answers', 'number');
  if (isset($_SESSION['assessment'])) {
    $answers[$_SESSION['assessment']['number'] ?? 'latest'] = $_SESSION['assessment']['answers'];
  }

  header('Content-Type: application/json; charset=utf-8');
  header('Content-Disposition: attachment; filename="rr-hairclinic-my-data.json"');
  echo json_encode([
    'profile'       => array_diff_key($account, ['id' => '']),
    'orders'        => $orders,
    'prescriptions' => $prescriptions,
    'assessments'   => array_map('answer_items', $answers),
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

if (preview_state() === 'errors') {
  $posted = 'details';
  $values = array_fill_keys(array_keys($sections[$posted]), '') + $values;
  $errors = array_map(fn (array $field): string => $field['error'], $sections[$posted]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_same_origin();
  $fields = posted_fields();
  $posted = $fields['section'] ?? '';

  if ($posted === 'delete' && ($fields['delete_password'] ?? '') !== '') {
    log_out();
    unset($_SESSION['cart']);
    redirect_to('');
  }

  // Over post_max_size, PHP drops every field. Only the photo can be that large.
  if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $posted          = 'photo';
    $errors['photo'] = 'Choose a photo smaller than 5 MB.';
  } elseif ($posted === 'photo') {
    $file       = $_FILES['photo'] ?? null;
    $has_file   = $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE;
    $is_removed = !$has_file && isset($fields['photo_remove']);
    $error      = reply_photo_error($file);
    $photo      = $has_file && $error === '' ? profile_photo($file['tmp_name']) : '';

    if ($has_file && $error === '' && $photo === '') {
      $error = 'This photo couldn’t be opened. Choose another one.';
    } elseif (!$has_file && !$is_removed && empty($account['photo'])) {
      $error = 'Choose a photo.';
    }

    if ($error !== '') {
      $errors['photo'] = $error;
    } elseif ($has_file) {
      $_SESSION['account']['photo'] = $photo;
    } elseif ($is_removed) {
      unset($_SESSION['account']['photo']);
      $_SESSION['profile_photo_removed'] = true;
    }
  }

  foreach ($sections[$posted] ?? [] as $name => $field) {
    if (!$is_valid($name, $field, $fields[$name] ?? '')) {
      $errors[$name] = $field['error'];
    }
  }

  if ($errors === [] && isset($saved_texts[$posted])) {
    if ($posted === 'notifications') {
      $_SESSION['account']['notifications'] = array_map(fn (string $key): bool => isset($fields[$key]), array_combine(
        array_keys($notifications),
        array_keys($notifications)
      ));
    } elseif (isset($sections[$posted]) && $posted !== 'password') {
      $_SESSION['account'] = array_intersect_key($fields, $sections[$posted]) + $_SESSION['account'];
      if (isset($_SESSION['checkout'])) {
        // An unfinished checkout takes the new values too.
        $_SESSION['checkout'] = array_intersect_key($fields, $sections[$posted], $_SESSION['checkout']) + $_SESSION['checkout'];
      }
    }
    $_SESSION['profile_saved'] = $posted;
    redirect_to('account/profile#section-' . $posted);
  }

  $values = $fields + $values;
}

$saved = $_SESSION['profile_saved'] ?? '';
if (isset($_SESSION['profile_photo_removed'])) {
  $saved_texts['photo'] = 'Your photo is removed.';
}
unset($_SESSION['profile_saved'], $_SESSION['profile_photo_removed']);

$render_field = function (string $name, array $field) use ($values, $errors): void {
  $is_password = strpos($name, 'password') !== false;
  $props       = [
    'label'      => $field['label'],
    'name'       => $name,
    'hint'       => $field['hint'] ?? '',
    'error'      => $errors[$name] ?? '',
    'required'   => true,
    'class'      => $field['class'] ?? '',
    'attributes' => [
      'data-error'  => $field['error'],
      'pattern'     => $field['pattern'] ?? '',
      'minlength'   => $field['minlength'] ?? '',
      'placeholder' => $field['placeholder'] ?? '',
      'inputmode'   => in_array($name, ['postcode', 'birthday'], true) ? 'numeric' : '',
    ],
  ];

  if ($is_password) {
    component('input-password', $props + ['autocomplete' => $field['autocomplete'] ?? 'current-password']);
    return;
  }

  $props['value']                      = $values[$name] ?? '';
  $props['attributes']['autocomplete'] = $field['autocomplete'];

  if (isset($field['options'])) {
    component('select', $props + ['options' => $field['options'], 'placeholder' => 'Choose a state']);
    return;
  }

  component('input', $props + ['type' => $field['type'] ?? 'text']);
};

// One card with one form. $content is the HTML of its fields.
$render_section = function (string $id, string $title, string $text, string $button, string $content, array $attributes = []) use ($saved, $saved_texts, $posted, $errors): void {
  $notice = $saved !== $id ? '' : component_html('alert', ['message' => $saved_texts[$id], 'variant' => 'success', 'announce' => true]);
  ?>
  <section class="account-section scroll-mt-group" id="section-<?= e($id); ?>" aria-label="<?= e($title); ?>">
    <?php component('card', [
      'title'         => $title,
      'heading_level' => 2,
      'description'   => $text,
      'padding'       => 'lg',
      'content'       => component_html('form', [
        'action'     => url('account/profile') . '#section-' . $id,
        'content'    => $notice . '<input type="hidden" name="section" value="' . e($id) . '">' . $content,
        'errors'     => $posted === $id ? $errors : [],
        'actions'    => [['label' => $button, 'type' => 'submit']],
        'attributes' => $attributes,
      ]),
    ]); ?>
  </section>
  <?php
};

$field_grids = [];
foreach ($sections as $id => $fields_of_section) {
  ob_start();
  ?>
  <div class="<?= e(class_names('grid items-start gap-item', $id === 'password' ? 'max-w-sm' : 'sm:grid-cols-2')); ?>">
    <?php foreach ($fields_of_section as $name => $field): ?>
      <?php $render_field($name, $field); ?>
    <?php endforeach; ?>
  </div>
  <?php
  $field_grids[$id] = ob_get_clean();
}

ob_start();
?>
<div class="<?= e(ACCOUNT_ROWS); ?>">
  <?php foreach ($notifications as $key => $option): ?>
    <div class="py-row-y-lg first:pt-0 last:pb-0">
      <?php component('switch', $option + ['name' => $key, 'checked' => $account['notifications'][$key] ?? false]); ?>
    </div>
  <?php endforeach; ?>
</div>
<?php
$switches = ob_get_clean();

ob_start();
?>
<ul class="grid list-disc gap-related pl-indent-list text-pretty">
  <li>Your profile, saved answers and preferences are deleted.</li>
  <li>You’re logged out, and need a new account to log in again.</li>
  <li>Orders already on their way are still delivered.</li>
  <li>Medical records we must keep by law are stored securely, and removed when that period ends.</li>
</ul>
<?php component('form', [
  'action'     => url('account/profile'),
  'class'      => 'mt-group',
  'content'    => '<input type="hidden" name="section" value="delete">' . component_html('input-password', [
    'label'      => 'Enter your password to confirm',
    'name'       => 'delete_password',
    'required'   => true,
    'attributes' => ['data-error' => 'Enter your password.'],
  ]),
  'attributes' => ['id' => 'delete-form'],
]); ?>
<?php
$delete_content = ob_get_clean();

$photo_field = component_html('file-upload', [
  'label'        => 'Your photo',
  'name'         => 'photo',
  'value'        => empty($account['photo']) ? [] : ['name' => 'Profile photo', 'src' => $account['photo']],
  'accept'       => 'image/jpeg,image/png',
  'max_size'     => REPLY_PHOTO_BYTES,
  'shrink_to'    => 1024,
  'icon'         => 'user',
  'button_label' => 'Choose Photo',
  'empty_label'  => 'No photo yet',
  'hint'         => 'JPG or PNG. We use the middle of the photo.',
  'error'        => $errors['photo'] ?? '',
]);

ob_start();
$render_section(
  'photo',
  'Profile Photo',
  'Shows in place of your initials at the top of every page.',
  'Save Photo',
  $photo_field,
  ['enctype' => 'multipart/form-data']
);
$render_section('details', 'Personal Details', 'Your doctor sees these when reviewing your assessment.', 'Save Details', $field_grids['details']);
$render_section('address', 'Delivery Address', 'Where we send your orders. The box is plain and unmarked.', 'Save Address', $field_grids['address']);
$render_section('notifications', 'Notifications', 'Choose how we contact you. Order and delivery updates are always sent.', 'Save Preferences', $switches);
$render_section('password', 'Password', 'Choose one you don’t use anywhere else.', 'Change Password', $field_grids['password']);
?>
<section class="account-section" aria-label="Your Data">
  <?php component('card', [
    'title'         => 'Your Data',
    'heading_level' => 2,
    'description'   => 'Only our clinical team sees your assessments and prescriptions. They are protected under Malaysia’s PDPA.',
    'padding'       => 'lg',
    'content'       => '<div class="flex flex-wrap gap-related">'
      . component_html('button', [
        'label'      => 'Download My Data',
        'href'       => preview_account_url(url('account/profile') . '?download=1'),
        'variant'    => 'secondary',
        'attributes' => ['download' => 'rr-hairclinic-my-data.json'],
      ])
      . component_html('dialog', [
        'id'          => 'delete-account',
        'title'       => 'Delete Your Account?',
        'description' => 'This can’t be undone.',
        'content'     => $delete_content,
        'trigger'     => ['label' => 'Delete My Account', 'variant' => 'secondary'],
        'actions'     => [
          ['label' => 'Delete My Account', 'type' => 'submit', 'variant' => 'danger', 'attributes' => ['form' => 'delete-form']],
          ['label' => 'Keep My Account', 'variant' => 'secondary', 'class' => 'js-dialog-close'],
        ],
      ])
      . '</div>',
  ]); ?>
</section>
<?php
account_page([
  'current' => 'account/profile',
  'title'   => 'Your Profile',
  'text'    => 'Keep your details up to date, so your doctor and deliveries can reach you.',
  'content' => ob_get_clean(),
]);
