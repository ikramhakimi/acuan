<?php
// Hero 1, "The Orbit". The care circles the person: in front of his chest, then behind his hair.
// Each card is a picture (photo or product) or a note with an icon.
// Version 1b has the same content in white and zinc.
// Data: optional $show_bar, false on a page that has its own navbar, and optional $orbit_cards, which replaces $cards.
$is_zinc  = $item === '1b';
$cards    = $orbit_cards ?? [
  ['photo' => 'treatment-prp'],
  ['note' => 'Regrowth plan', 'text' => 'Set by a doctor', 'icon' => 'clipboard-list'],
  ['product' => 'shampoo', 'color' => $is_zinc ? '#e4e4e7' : '#ffb8a1'],
  ['photo' => 'treatment-medication'],
  ['photo' => 'treatment-fue'],
  ['note' => 'Chat any time', 'text' => 'The same doctor', 'icon' => 'message-square'],
  ['product' => 'serum', 'color' => $is_zinc ? '#d4d4d8' : '#ffd873'],
  ['photo' => 'hair-macro'],
];
$person   = $is_zinc
  ? ['photo' => 'hero-man-three-quarter-v2', 'alt' => 'A man with thick, wavy dark hair, looking up', 'width' => 1600, 'height' => 2000]
  : ['photo' => 'portrait-cutout', 'alt' => 'A man with thick, wavy dark hair, smiling', 'width' => 1600, 'height' => 2000];
$services = [
  ['label' => 'Regrowth plan', 'text' => 'Treatment at home', 'icon' => 'package'],
  ['label' => 'PRP', 'text' => 'In-clinic sessions', 'icon' => 'refresh-cw'],
  ['label' => 'FUE transplant', 'text' => 'One-day procedure', 'icon' => 'user'],
];
$faces    = ['male-07', 'female-12', 'male-12', 'female-10'];
?>
<section class="<?= e(class_names('hero hero-1', $is_zinc ? 'is-zinc' : '')); ?>" id="hero-<?= e($item); ?>">
  <?php if ($show_bar ?? true): ?>
    <header class="bar">
      <a class="logo" href="<?= e(url()); ?>"><span>RR</span> HairClinic</a>
      <nav class="links" aria-label="Main, hero <?= e($item); ?>">
        <?php foreach ($hero_links as $link): ?>
          <a href="<?= e($link['href']); ?>"><?= e($link['label']); ?></a>
        <?php endforeach; ?>
      </nav>
      <a class="button button-dark button-bar" href="<?= e($assessment_url); ?>">
        Get Started <span><?php component('icon', ['name' => 'arrow-up-right', 'size' => 'sm']); ?></span>
      </a>
      <?php include __DIR__ . '/../menu-button.php'; ?>
    </header>
  <?php endif; ?>

  <div class="intro">
    <h1<?= $title_level; ?>>A closer look <em>at your best hair.</em></h1>
    <div class="actions">
      <a class="button button-dark" href="<?= e($assessment_url); ?>">
        Start Assessment <span><?php component('icon', ['name' => 'arrow-up-right', 'size' => 'sm']); ?></span>
      </a>
      <a class="button button-light" href="<?= e($shop_url); ?>">
        Shop the Range <span><?php component('icon', ['name' => 'shopping-bag', 'size' => 'sm']); ?></span>
      </a>
    </div>
  </div>

  <div class="stage">
    <svg class="thread" viewBox="0 0 1200 400" fill="none" aria-hidden="true">
      <path d="M 90 10 C 130 190 260 290 420 290" /><path d="M 1110 10 C 1070 190 940 290 780 290" />
    </svg>
    <img
      class="person"
      src="<?= e($home_photo($person['photo'])); ?>"
      alt="<?= e($person['alt']); ?>"
      width="<?= e($person['width']); ?>"
      height="<?= e($person['height']); ?>"
    >
    <?php foreach ($cards as $index => $card): ?>
      <div class="orbiter" style="--i: <?= $index; ?>" aria-hidden="true">
        <?php if (isset($card['photo'])): ?>
          <img class="face" src="<?= e($home_photo($card['photo'])); ?>" alt="">
        <?php elseif (isset($card['product'])): ?>
          <div class="face face-product" style="background: <?= e($card['color']); ?>"><img src="<?= e($home_photo($card['product'])); ?>" alt=""></div>
        <?php else: ?>
          <div class="face face-note">
            <?php component('icon', ['name' => $card['icon']]); ?>
            <p><strong><?= e($card['note']); ?></strong><br><?= e($card['text']); ?></p>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <figure class="print">
    <img src="<?= e(asset('images/assessment/assessment-banner.jpg')); ?>" alt="A consultation table with two chairs and a scalp camera" width="1800" height="1200">
  </figure>
  <ul class="services">
    <?php foreach ($services as $service): ?>
      <li>
        <a href="<?= e($hero_links[1]['href']); ?>">
          <span class="service-icon"><?php component('icon', ['name' => $service['icon'], 'size' => 'sm']); ?></span>
          <span><strong><?= e($service['label']); ?></strong><br><?= e($service['text']); ?></span>
          <?php component('icon', ['name' => 'arrow-up-right', 'size' => 'sm']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="trust">
    <p>Rated <?= e($home['proof']['rating']); ?> in<br><?= e($home['proof']['reviews']); ?>.</p>
    <div class="faces" aria-hidden="true">
      <?php foreach ($faces as $face): ?>
        <img src="<?= e($avatar_photo($face)); ?>" alt="" width="40" height="40">
      <?php endforeach; ?>
    </div>
  </div>
  <p class="aside">Less guessing.<br>More growing.</p>
</section>
