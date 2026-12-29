<?php
/**
 * Account: the assessment with the doctor's picks, and the latest order. Mockup, see data/account.php.
 */
require_once __DIR__ . '/data/account.php';
cart_start();

$head_noindex = true;
$page_title   = 'Your Account | RR HairClinic';
$page_current = 'account';

$account = site_account();

if ($account === null) {
  redirect_to('login');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Log out also removes the answers and the order, for shared computers. The cart stays.
  require_same_origin();
  unset($_SESSION['account'], $_SESSION['assessment'], $_SESSION['order'], $_SESSION['checkout']);
  redirect_to('');
}

$status       = assessment_status();
$order        = $_SESSION['order'] ?? null;
$questions    = (require __DIR__ . '/data/assessment.php')['questions'];
$answer_items = [];

foreach ($_SESSION['assessment']['answers'] ?? [] as $name => $answers) {
  $labels         = array_map(fn (string $value): string => $questions[$name]['options'][$value], $answers);
  $answer_items[] = ['label' => $questions[$name]['title'], 'value' => implode(', ', $labels)];
}

$status_texts = [
  'pending'  => ['label' => 'With our doctor', 'variant' => 'warning', 'text' => 'You will hear from us within 24 hours.'],
  'reviewed' => ['label' => 'Reviewed', 'variant' => 'success', 'text' => 'Our doctor picked these products for you.'],
];
?>
<div class="account mx-auto grid w-full max-w-page grid-cols-1 gap-section px-gutter">
  <header class="account-header flex flex-wrap items-end justify-between gap-item">
    <div class="grid gap-related">
      <h1 class="text-4xl font-display font-normal text-strong">Hello, <?= e($account['name']); ?></h1>
      <p class="text-lg wrap-anywhere"><?= e($account['email']); ?></p>
    </div>
    <form method="post" action="<?= e(url('account')); ?>">
      <?php component('button', ['label' => 'Log Out', 'type' => 'submit', 'variant' => 'secondary']); ?>
    </form>
  </header>
  <section class="account-assessment grid gap-group rounded-tile bg-mist p-container-lg lg:p-container-xl" aria-labelledby="account-assessment-title">
    <?php if ($status === 'none'): ?>
      <div class="grid gap-related">
        <h2 class="text-2xl font-display font-normal text-strong" id="account-assessment-title">Your Assessment</h2>
        <p>Answer 10 short questions and a doctor will review them for free.</p>
      </div>
      <div>
        <?php component('button', ['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'js-assessment-start']); ?>
      </div>
    <?php else: ?>
      <div class="grid justify-items-start gap-related">
        <h2 class="text-2xl font-display font-normal text-strong" id="account-assessment-title">Your Assessment</h2>
        <?php component('status', ['label' => $status_texts[$status]['label'], 'variant' => $status_texts[$status]['variant']]); ?>
        <p><?= e($status_texts[$status]['text']); ?></p>
      </div>
      <?php if ($status === 'reviewed'): ?>
        <ul class="account-picks grid grid-cols-2 gap-x-inset gap-y-group md:grid-cols-3 lg:grid-cols-4 [&_.text-muted]:text-body" role="list">
          <?php foreach (doctor_picks() as $product): ?>
            <li class="min-w-0">
              <?php
              $product_label = $product['size'];
              $product_level = 3;
              include __DIR__ . '/partials/product-card.php';
              ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if ($answer_items !== []): ?>
        <?php component('accordion', [
          'id'    => 'account-answers',
          'items' => [[
            'title'   => 'Your answers',
            'content' => component_html('data-list', ['items' => $answer_items, 'orientation' => 'vertical']),
          ]],
        ]); ?>
      <?php endif; ?>
    <?php endif; ?>
  </section>
  <section class="account-order grid gap-group" aria-labelledby="account-order-title">
    <h2 class="text-2xl font-display font-normal text-strong" id="account-order-title">Your Latest Order</h2>
    <?php if ($order === null): ?>
      <p>No orders yet. <?php component('link', ['label' => 'Browse products', 'href' => url('shop'), 'class' => 'font-medium text-strong']); ?></p>
    <?php else: ?>
      <div class="grid max-w-reading gap-group">
        <p>Order <span class="font-medium text-strong"><?= e($order['number']); ?></span>, placed on <?= e($order['date']); ?></p>
        <?php
        $order_lines = $order['lines'];
        $order_total = $order['total'];
        include __DIR__ . '/partials/order-summary.php';
        ?>
      </div>
    <?php endif; ?>
  </section>
</div>
