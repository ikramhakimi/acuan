<?php
// Hero 1b of /hero without its menu bar, for a page with the site navbar. It shares the files in heroes/hero-1.
$item           = '1b';
$show_bar       = false;
$title_level    = '';
$home           = require __DIR__ . '/../data/home-prototypes.php';
$assessment_url = url('assessment-quiz');
$shop_url       = url('shop');
$home_photo     = fn (string $name): string => asset('images/home/' . $name . '.webp');
$avatar_photo   = fn (string $name): string => asset('images/avatars/' . $name . '.jpeg');
$hero_links     = [
  ['label' => 'How it works', 'href' => url('#how-it-works')],
  ['label' => 'Treatments', 'href' => url('#services')],
];

// Photo, note and product take turns. The CSS below spaces the cards by their number.
$orbit_cards = [
  ['photo' => 'treatment-prp'],
  ['note' => 'Regrowth plan', 'text' => 'Set by a doctor', 'icon' => 'clipboard-list'],
  ['product' => 'shampoo', 'color' => '#e4e4e7'],
  ['photo' => 'treatment-medication'],
  ['note' => 'Free delivery', 'text' => 'In a plain box', 'icon' => 'truck'],
  ['product' => 'serum', 'color' => '#d4d4d8'],
  ['photo' => 'treatment-fue'],
  ['note' => 'Chat any time', 'text' => 'The same doctor', 'icon' => 'message-square'],
  ['product' => 'tonic', 'color' => '#e4e4e7'],
  ['photo' => 'hair-macro'],
];
?>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<style>
  <?php include __DIR__ . '/../heroes/heroes.css'; ?>
  <?php include __DIR__ . '/../heroes/hero-1/hero-1.css'; ?>

  /* Starts right under the navbar, over the top padding of the page. */
  .home-orbit {
    margin-top: calc(var(--spacing-page-y) * -1);
  }

  /* The hero loses the 5.5rem of its own bar, so its height and the cards placed from the top move up by as much. */
  .home-orbit .hero {
    min-height: max(calc(100svh - 5.5rem), 40.5rem);
  }

  /* Smaller cards. They are not flipped on the far side, so their back shows the picture and words mirrored. */
  .home-orbit .hero :is(.orbiter, .face) {
    animation-delay: calc((var(--i) + .4) * -48s / <?= count($orbit_cards); ?>);
  }

  .home-orbit .hero .orbiter {
    animation-name: hero-1-orbit, home-orbit-depth;
  }

  .home-orbit .hero .face {
    scale: .85;
    animation-name: home-orbit-fade;
  }

  /* Dark glass, zinc-900. The card fades itself: opacity on its parent would turn the blur off. */
  .home-orbit .hero .face-note {
    border: 1px solid rgb(255 255 255 / .3);
    background: rgb(24 24 27 / .72);
    color: #e4e4e7;
    backdrop-filter: blur(12px) saturate(1.5);
  }

  .home-orbit .hero.is-zinc .face-note .icon {
    background: rgb(255 255 255 / .16);
  }

  /* The z-index follows the distance, so a nearer card always covers a farther one. The person stands at 100. */
  .home-orbit .hero .person {
    z-index: 100;
  }

  @keyframes home-orbit-depth {
    0%, 100% {
      z-index: 200;
    }

    25%, 75% {
      z-index: 101;
    }

    25.01%, 74.99% {
      z-index: 99;
    }

    50% {
      z-index: 1;
    }
  }

  @keyframes home-orbit-fade {
    0%, 25%, 75%, 100% {
      opacity: 1;
    }

    35%, 65% {
      opacity: .7;
    }
  }

  @media (min-width: 75rem) {
    .home-orbit .hero .print {
      top: 13.5rem;
    }

    .home-orbit .hero .services {
      top: 15.5rem;
    }
  }
</style>
<div class="home-orbit js-home-orbit">
  <?php include __DIR__ . '/../heroes/hero-1/hero-1.php'; ?>
</div>
<script>
  // Pauses the ring while the hero is out of view.
  new IntersectionObserver(([entry]) => {
    entry.target.classList.toggle("is-away", !entry.isIntersecting);
  }).observe(document.querySelector(".js-home-orbit > .hero"));
</script>
