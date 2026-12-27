<?php
/**
 * Navbar of the home page prototypes: a translucent bar over the hero, without a line.
 * Data: $navbar_tone, see layouts/prototype.php. The links point to the section IDs every prototype has.
 */
$navbar_links = [
  ['label' => 'How it works', 'href' => '#how-it-works'],
  ['label' => 'Treatments', 'href' => '#treatments'],
  ['label' => 'Products', 'href' => '#products'],
  ['label' => 'Our doctors', 'href' => '#doctors'],
  ['label' => 'Questions', 'href' => '#faq'],
];

$is_light     = ($navbar_tone ?? 'dark') === 'light';
$tone_classes = $is_light ? 'bg-black/25 text-white' : 'bg-white/60 text-strong';
$cta_classes  = $is_light ? 'bg-white text-zinc-900' : 'bg-zinc-900 text-white';
$focus        = 'outline-current focus-visible:outline-2 focus-visible:outline-offset-2';
$icon_button  = 'relative inline-flex size-11 items-center justify-center rounded-full hover:bg-current/10 ' . $focus;
$cart_count   = cart_count();

ob_start();
?>
<nav class="grid gap-tight" aria-label="Main">
  <?php foreach ($navbar_links as $link): ?>
    <?php component('link', $link + ['variant' => 'nav', 'class' => 'js-dialog-close']); ?>
  <?php endforeach; ?>
</nav>
<?php $drawer_content = ob_get_clean(); ?>
<header class="prototype-navbar absolute inset-x-0 top-0 z-sticky p-3 text-base sm:p-4">
  <div class="<?= e(class_names('mx-auto flex max-w-wide items-center justify-between gap-item rounded-full py-1.5 pr-1.5 pl-6 backdrop-blur-xl', $tone_classes)); ?>">
    <a class="<?= e(class_names('rounded-item text-xl font-semibold tracking-tight whitespace-nowrap', $focus)); ?>" href="<?= e(url()); ?>">RR HairClinic</a>
    <nav class="hidden lg:block" aria-label="Main">
      <ul class="flex items-center gap-tight">
        <?php foreach ($navbar_links as $link): ?>
          <li>
            <a class="<?= e(class_names('block rounded-full px-4 py-2 font-medium hover:bg-current/10', $focus)); ?>" href="<?= e($link['href']); ?>"><?= e($link['label']); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="flex items-center gap-tight">
      <span class="relative inline-flex js-cart-button">
        <a
          class="<?= e(class_names($icon_button, 'js-dialog-open js-cart-open')); ?>"
          href="<?= e(url('cart')); ?>"
          data-dialog="cart-drawer"
          aria-label="<?= e(cart_label($cart_count)); ?>"
        ><?php component('icon', ['name' => 'shopping-bag']); ?></a>
        <span
          class="pointer-events-none absolute top-0.5 right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-xs font-medium text-on-primary tabular-nums js-cart-count"
          aria-hidden="true"
          <?= attributes(['hidden' => $cart_count === 0]); ?>
        ><?= $cart_count; ?></span>
      </span>
      <button
        class="<?= e(class_names($icon_button, 'cursor-pointer lg:hidden js-dialog-open')); ?>"
        type="button"
        aria-label="Menu"
        aria-haspopup="dialog"
        data-dialog="prototype-drawer"
      ><?php component('icon', ['name' => 'menu']); ?></button>
      <a class="<?= e(class_names('hidden h-11 items-center rounded-full px-5 font-medium whitespace-nowrap sm:inline-flex', $cta_classes, $focus)); ?>" href="<?= e(url('assessment-quiz')); ?>">Start Free Assessment</a>
    </div>
  </div>
</header>
<?php component('drawer', [
  'id'                => 'prototype-drawer',
  'title'             => 'Menu',
  'content'           => $drawer_content,
  'actions'           => [['label' => 'Start Free Assessment', 'href' => url('assessment-quiz'), 'class' => 'w-full']],
  'close_on_backdrop' => true,
]); ?>
