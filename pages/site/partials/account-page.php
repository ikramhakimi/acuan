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
    $links[$path] = $link + ['href' => url($path), 'current' => $path === $page['current']];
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

/** Photo and name of a product, with a line of text under the name. $end is HTML on the right, $below under both. */
function account_product_row(array $product, string $text, string $end = '', string $below = ''): void
{
  ?>
  <li class="account-product flex items-center gap-item py-row-y-md">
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
        <p class="mt-related max-w-reading text-pretty text-strong"><?= e($note); ?></p>
      </div>
    </div>
  </div>
  <?php
}
