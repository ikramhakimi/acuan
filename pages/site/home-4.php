<?php
// Home page prototype 4, "The Bottle". The shop comes first: press the pump, then add a bottle to the cart.
$page_title   = 'Home 4: The Bottle';
$page_current = 'home-4';
$navbar_tone  = 'light';

require_once __DIR__ . '/data/data.php';
$home           = require __DIR__ . '/data/home-prototypes.php';
$all_products   = site_data('products');
$all_treatments = site_data('treatments');
$assessment_url = url('assessment-quiz');
$home_photo     = fn (string $name): string => asset('images/home/' . $name . '.webp');
$doctor         = $home['doctors'][0];
$partner        = $home['doctors'][1];
$shampoo        = $all_products['PR-001'];
$set            = $all_products['PR-023'];

// What the page says after each press of the pump. The last one stays.
$pump_notes = [
  'One pump. Enough for short hair.',
  'Two pumps. Shoulder length, sorted.',
  'Three pumps. Now it is just a party.',
  'You will want the bigger bottle.',
];

// Product ID => picture, and one line for the tile.
$tiles = [
  'PR-001' => ['photo' => 'shampoo', 'line' => 'Every morning. Two minutes, then rinse.'],
  'PR-003' => ['photo' => 'conditioner', 'line' => 'Ends only. Your scalp makes its own.'],
  'PR-004' => ['photo' => 'serum', 'line' => 'Six drops on a dry scalp.'],
  'PR-005' => ['photo' => 'tonic', 'line' => 'At night, along the parting.'],
];

$worries = [
  'My hairline is moving',
  'I see scalp at the crown',
  'It falls out in the shower',
  'I just want to ask',
];

$treatment_photos = ['TRT-001' => 'medication', 'TRT-002' => 'prp', 'TRT-003' => 'fue'];
?>
<style>
  <?php include __DIR__ . '/home-4/home-4.css'; ?>
</style>

<section class="hero js-pump" data-notes="<?= e(json_encode($pump_notes)); ?>">
  <img class="hero-ribbon" src="<?= e($home_photo('ribbon')); ?>" alt="">
  <h1 class="hero-title">
    <span class="hero-first">Good hair</span>
    <span class="hero-second">starts in <span>the shower</span></span>
  </h1>
  <div class="hero-intro">
    <p class="lead">Everyday care made by hair doctors, and treatment when you need more.</p>
    <a class="button button-light" href="#products">Shop the Bottles</a>
  </div>
  <div class="bottle">
    <img
      class="js-bottle"
      src="<?= e($home_photo('bottle-hero')); ?>"
      alt="A tall violet pump bottle of RR Daily Balance Shampoo"
      width="1100"
      height="1430"
      fetchpriority="high"
    >
  </div>
  <canvas class="foam js-foam" aria-hidden="true"></canvas>
  <div class="pump">
    <p class="pump-note js-pump-note" role="status"></p>
    <button class="button button-coral js-pump-button" type="button">Press the Pump</button>
  </div>
  <form class="hero-buy js-cart-form" method="post" action="<?= e(url('cart')); ?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= e($shampoo['id']); ?>">
    <p>
      <strong><?= e($shampoo['name']); ?></strong><br>
      <?= e(site_price($shampoo['price'])); ?>
      <s><span class="sr-only">Regular price </span><?= e(site_price($shampoo['regular_price'])); ?></s>
    </p>
    <button class="button button-ink" type="submit">Add to Cart</button>
  </form>
</section>

<section class="shop section" id="products">
  <div class="wrap">
    <h2 class="heading">Four bottles.<br><span>Six minutes a day.</span></h2>
    <ul class="shop-grid">
      <?php foreach ($tiles as $id => $tile): ?>
        <?php $product = $all_products[$id]; ?>
        <li class="tile tile-<?= e($tile['photo']); ?>">
          <img src="<?= e($home_photo($tile['photo'])); ?>" alt="" loading="lazy">
          <div class="tile-copy">
            <h3><a href="<?= e(product_url($id)); ?>"><?= e($product['name']); ?></a></h3>
            <p><?= e($tile['line']); ?></p>
          </div>
          <form class="tile-buy js-cart-form" method="post" action="<?= e(url('cart')); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= e($id); ?>">
            <p><strong><?= e(site_price($product['price'])); ?></strong></p>
            <button class="button button-ink" type="submit">
              Add to Cart<span class="sr-only">: <?= e($product['name']); ?></span>
            </button>
          </form>
        </li>
      <?php endforeach; ?>
      <li class="tile tile-set">
        <div class="tile-copy">
          <h3><a href="<?= e(product_url($set['id'])); ?>">Or take the whole routine</a></h3>
          <p>
            One box, the order to use it in, and
            <?= e(site_price($set['regular_price'] - $set['price'])); ?> back in your pocket.
          </p>
          <form class="tile-buy js-cart-form" method="post" action="<?= e(url('cart')); ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= e($set['id']); ?>">
            <button class="button button-light" type="submit">
              Add the Set to Cart
            </button>
            <p>
              <strong><?= e(site_price($set['price'])); ?></strong>
              <s><span class="sr-only">Regular price </span><?= e(site_price($set['regular_price'])); ?></s>
            </p>
          </form>
        </div>
        <img src="<?= e($home_photo('lineup')); ?>" alt="" loading="lazy">
      </li>
    </ul>
  </div>
</section>

<section class="steps section" id="how-it-works">
  <div class="wrap">
    <h2 class="heading">When shampoo<br>is not enough</h2>
    <ol class="stack">
      <li class="sheet sheet-ask">
        <div class="sheet-copy">
          <h3><?= e($home['steps'][0]['title']); ?></h3>
          <p><?= e($home['steps'][0]['text']); ?></p>
        </div>
        <ul class="worries">
          <?php foreach ($worries as $worry): ?>
            <li>
              <a href="<?= e($assessment_url); ?>">
                <?= e($worry); ?>
                <?php component('icon', ['name' => 'arrow-right']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </li>
      <li class="sheet sheet-plan">
        <div class="sheet-copy">
          <h3><?= e($home['steps'][1]['title']); ?></h3>
          <p><?= e($home['steps'][1]['text']); ?></p>
        </div>
        <div class="reply" aria-hidden="true">
          <img src="<?= e(asset($doctor['photo'])); ?>" alt="" loading="lazy">
          <p>You do not need a transplant. You need a tonic, some patience and a photo every month.</p>
        </div>
      </li>
      <li class="sheet sheet-box">
        <div class="sheet-copy">
          <h3><?= e($home['steps'][2]['title']); ?></h3>
          <p><?= e($home['steps'][2]['text']); ?></p>
        </div>
        <div class="box" aria-hidden="true">
          <img src="<?= e($home_photo('lineup')); ?>" alt="" loading="lazy">
          <p>To: You<br>Contents: none of their business</p>
        </div>
      </li>
      <li class="sheet sheet-stay">
        <div class="sheet-copy">
          <h3><?= e($home['steps'][3]['title']); ?></h3>
          <p><?= e($home['steps'][3]['text']); ?></p>
        </div>
        <p class="stay" aria-hidden="true"><strong>24 h</strong> is the longest you wait for a reply</p>
      </li>
    </ol>
  </div>
</section>

<section class="treatments section" id="treatments">
  <div class="wrap">
    <h2 class="heading">Stronger things,<br><span>with a doctor beside you</span></h2>
    <ul class="capsules">
      <?php foreach ($treatment_photos as $id => $photo): ?>
        <li class="capsule">
          <img src="<?= e($home_photo('treatment-' . $photo)); ?>" alt="" loading="lazy">
          <h3><?= e($all_treatments[$id]['name']); ?></h3>
          <p><?= e($all_treatments[$id]['summary']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <a class="button button-coral" href="<?= e($assessment_url); ?>">Find Out Which One</a>
  </div>
</section>

<section class="timeline section" id="timeline">
  <img class="timeline-ribbon" src="<?= e($home_photo('ribbon')); ?>" alt="" loading="lazy">
  <div class="timeline-inner">
    <h2 class="heading">One year,<br>one strand at a time</h2>
    <ol>
      <?php foreach ($home['timeline'] as $month => $stage): ?>
        <li class="month month-<?= $month; ?>">
          <h3>Month <?= $month; ?></h3>
          <p><?= e($stage['text']); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="doctors section" id="doctors">
  <div class="wrap">
    <h2 class="heading">The people behind the pump</h2>
    <div class="voices">
      <figure class="voice voice-lead">
        <blockquote><?= e($doctor['quote']); ?></blockquote>
        <figcaption>
          <img src="<?= e(asset($doctor['photo'])); ?>" alt="" width="64" height="64" loading="lazy">
          <span>
            <strong><?= e($doctor['name']); ?></strong><br>
            <?= e($doctor['role']); ?>, <?= e($doctor['meta']); ?>
          </span>
        </figcaption>
      </figure>
      <figure class="voice voice-second">
        <blockquote><?= e($partner['quote']); ?></blockquote>
        <figcaption>
          <span><strong><?= e($partner['name']); ?></strong><br><?= e($partner['role']); ?>, <?= e($partner['meta']); ?></span>
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<section class="faq section" id="faq">
  <div class="wrap">
    <h2 class="heading">Quick answers</h2>
    <dl class="answers">
      <?php foreach ($home['faq'] as $item): ?>
        <div>
          <dt><?= e($item['question']); ?></dt>
          <dd><?= e($item['answer']); ?></dd>
        </div>
      <?php endforeach; ?>
      <div class="answers-more">
        <dt>Something else?</dt>
        <dd>
          Ask it in the assessment. A doctor reads every one.
          <a class="button button-ink" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
        </dd>
      </div>
    </dl>
  </div>
</section>

<section class="closing">
  <img class="closing-ribbon" src="<?= e($home_photo('ribbon')); ?>" alt="" loading="lazy">
  <div class="wrap">
    <h2 class="hero-title">See you in the shower</h2>
    <div class="closing-actions">
      <a class="button button-light" href="<?= e(product_url($set['id'])); ?>">Shop the Set</a>
      <a class="button button-coral" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
    </div>
  </div>
  <img class="closing-lineup" src="<?= e($home_photo('lineup')); ?>" alt="" loading="lazy">
</section>
<script>
  <?php include __DIR__ . '/home-4/home-4.js'; ?>
</script>
