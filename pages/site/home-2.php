<?php
// Home page prototype 2, "The Portrait". The hero looks at one person the way a doctor does: whole, then up close.
$page_title   = 'Home 2: The Portrait';
$page_current = 'home-2';
$navbar_tone  = 'light';

require_once __DIR__ . '/data/data.php';
$home           = require __DIR__ . '/data/home-prototypes.php';
$all_products   = site_data('products');
$all_treatments = site_data('treatments');
$assessment_url = url('assessment-quiz');
$home_photo     = fn (string $name): string => asset('images/home/' . $name . '.webp');
$doctor         = $home['doctors'][0];
$partner        = $home['doctors'][1];

// Places the doctor looks at. x and y are where they are on portrait.webp, in percent.
$zones = [
  'density'  => [
    'label' => 'Density',
    'x'     => 62,
    'y'     => 23,
    'title' => 'Half can go before the mirror tells you',
    'text'  => 'We count the hairs that share one follicle. Fewer of them is the earliest sign, and the easiest to treat.',
  ],
  'hairline' => [
    'label' => 'Hairline',
    'x'     => 73.5,
    'y'     => 12.5,
    'title' => 'A hairline moves a few millimetres a year',
    'text'  => 'We look for fine, short hairs along the edge. If they are still there, the follicles are still working.',
  ],
  'temples'  => [
    'label' => 'Temples',
    'x'     => 84.5,
    'y'     => 25,
    'title' => 'Temples thin first, and rarely evenly',
    'text'  => 'We compare both sides with an old photo of yours. The gap between them shows how fast things are moving.',
  ],
];

// Each step is a short exchange. From: 'you' or 'doctor'. Photo: 'scalp' or 'plan'.
$talks = [
  [
    ['from' => 'you', 'text' => 'My barber went quiet last week. Is it that bad?', 'photo' => 'scalp'],
  ],
  [
    ['from' => 'doctor', 'text' => 'Not bad. Thinning at the crown, and the follicles are active. Here is what I would do.'],
    ['from' => 'doctor', 'text' => 'One tonic at night, one shampoo, one check in week 12.', 'photo' => 'plan'],
  ],
  [
    ['from' => 'you', 'text' => 'Box is here. My housemate thinks I bought a phone case.'],
  ],
  [
    ['from' => 'you', 'text' => 'Week 9. I see more hair on the pillow.'],
    ['from' => 'doctor', 'text' => 'Expected. Old hairs make room for new ones. Send me a photo on Friday.'],
  ],
];

$treatment_photos = ['TRT-001' => 'medication', 'TRT-002' => 'prp', 'TRT-003' => 'fue'];

// In the order they stand in lineup.webp.
$shelf = ['PR-001', 'PR-003', 'PR-004', 'PR-005'];
?>
<style>
  <?php include __DIR__ . '/home-2/home-2.css'; ?>
</style>

<section class="hero js-exam">
  <div class="view js-view">
    <div class="photo js-photo">
      <img
        src="<?= e($home_photo('portrait')); ?>"
        alt="A man with thick, wavy dark hair, looking up into warm light"
        width="2400"
        height="1500"
        fetchpriority="high"
      >
      <?php foreach ($zones as $id => $zone): ?>
        <button
          class="zone js-zone"
          type="button"
          style="left: <?= $zone['x']; ?>%; top: <?= $zone['y']; ?>%"
          data-zone="<?= e($id); ?>"
          data-x="<?= $zone['x']; ?>"
          data-y="<?= $zone['y']; ?>"
          aria-pressed="false"
        ><span class="sr-only">Look closer: </span><?= e($zone['label']); ?></button>
      <?php endforeach; ?>
    </div>
    <div class="shade"></div>
  </div>
  <div class="wrap hero-layout">
    <div class="hero-panels" aria-live="polite">
      <div class="hero-panel js-panel" data-panel="whole">
        <h1 class="display">Hair worth turning around for</h1>
        <p class="lead">A doctor-led plan for thicker, fuller hair. It starts with someone looking properly.</p>
      </div>
      <?php foreach ($zones as $id => $zone): ?>
        <div class="hero-panel js-panel" data-panel="<?= e($id); ?>" hidden>
          <h2 class="heading"><?= e($zone['title']); ?></h2>
          <p class="lead"><?= e($zone['text']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="actions">
      <a class="button button-light" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
      <button class="button button-clear js-zoom-out" type="button" hidden>See the Whole Picture</button>
      <p class="proof js-proof">
        <strong><?= e($home['proof']['rating']); ?></strong> from <?= e($home['proof']['reviews']); ?>
      </p>
    </div>
  </div>
</section>

<section class="visit section" id="how-it-works">
  <div class="wrap visit-layout">
    <div class="visit-intro">
      <h2 class="heading">Your first visit happens on the sofa</h2>
      <p class="lead">No waiting room, no small talk about the weather. Four steps, and most of them are messages.</p>
      <a class="button button-red" href="<?= e($assessment_url); ?>">Send Your First Answer</a>
    </div>
    <ol class="talks">
      <?php foreach ($home['steps'] as $index => $step): ?>
        <li class="talk">
          <h3><?= e($step['title']); ?></h3>
          <p class="talk-text"><?= e($step['text']); ?></p>
          <div class="bubbles" aria-hidden="true">
            <?php foreach ($talks[$index] as $message): ?>
              <div class="bubble bubble-<?= e($message['from']); ?>">
                <?php if (($message['photo'] ?? '') === 'scalp'): ?>
                  <img class="bubble-photo" src="<?= e($home_photo('hair-macro')); ?>" alt="" loading="lazy">
                <?php elseif (($message['photo'] ?? '') === 'plan'): ?>
                  <span class="bubble-plan">
                    <img src="<?= e($home_photo('shampoo')); ?>" alt="" loading="lazy">
                    <img src="<?= e($home_photo('tonic')); ?>" alt="" loading="lazy">
                  </span>
                <?php endif; ?>
                <p><?= e($message['text']); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="treatments section" id="treatments">
  <div class="wrap">
    <h2 class="heading">Keep it, wake it,<br>or move it</h2>
    <ul class="strips js-strips">
      <?php foreach ($treatment_photos as $id => $photo): ?>
        <?php $is_open = $id === 'TRT-001'; ?>
        <li class="<?= e(class_names('strip', $is_open ? 'is-open' : '', 'js-strip')); ?>">
          <img src="<?= e($home_photo('treatment-' . $photo)); ?>" alt="" loading="lazy">
          <div class="strip-copy">
            <h3>
              <button
                class="js-strip-button"
                type="button"
                aria-expanded="<?= $is_open ? 'true' : 'false'; ?>"
                aria-controls="strip-<?= e($photo); ?>"
              ><?= e($all_treatments[$id]['name']); ?></button>
            </h3>
            <div class="strip-details" id="strip-<?= e($photo); ?>">
              <p><?= e($all_treatments[$id]['summary']); ?></p>
              <p class="strip-type"><?= e($all_treatments[$id]['type']); ?></p>
              <a class="button button-light" href="<?= e($assessment_url); ?>">See If It Suits You</a>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="months section" id="timeline">
  <img class="months-photo" src="<?= e($home_photo('hair-macro')); ?>" alt="" loading="lazy">
  <div class="wrap">
    <h2 class="heading">First you notice.<br>Then everyone else does.</h2>
    <ol class="months-list">
      <?php foreach ($home['timeline'] as $month => $stage): ?>
        <li class="month month-<?= $month; ?>">
          <h3><span class="sr-only">Month </span><?= $month; ?></h3>
          <p><strong><?= e($stage['phase']); ?></strong> <?= e($stage['text']); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="shelf section" id="products">
  <div class="wrap">
    <div class="shelf-intro">
      <h2 class="heading">Four bottles.<br>One clear shelf.</h2>
      <p class="lead">Made by the same doctors who read your answers. No assessment needed for these.</p>
    </div>
    <div class="shelf-stage">
      <img
        src="<?= e($home_photo('lineup')); ?>"
        alt="Shampoo, conditioner, serum and tonic in matching deep violet bottles"
        width="1900"
        height="1169"
        loading="lazy"
      >
      <ul class="tags">
        <?php foreach ($shelf as $id): ?>
          <?php $product = $all_products[$id]; ?>
          <li>
            <a class="tag" href="<?= e(product_url($id)); ?>">
              <strong><?= e($product['name']); ?></strong>
              <span><b><?= e(site_price($product['price'])); ?></b> <i><?= e($product['size']); ?></i></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<section class="doctors section" id="doctors">
  <div class="wrap doctors-layout">
    <h2 class="sr-only">Our doctors</h2>
    <figure class="quote">
      <blockquote><?= e($doctor['quote']); ?></blockquote>
      <figcaption>
        <img src="<?= e(asset($doctor['photo'])); ?>" alt="" width="72" height="72" loading="lazy">
        <span><strong><?= e($doctor['name']); ?></strong><br><?= e($doctor['role']); ?>, <?= e($doctor['meta']); ?></span>
      </figcaption>
    </figure>
    <figure class="quote quote-reply">
      <blockquote><?= e($partner['quote']); ?></blockquote>
      <figcaption>
        <span><strong><?= e($partner['name']); ?></strong><br><?= e($partner['role']); ?>, <?= e($partner['meta']); ?></span>
      </figcaption>
    </figure>
  </div>
</section>

<section class="faq section" id="faq">
  <div class="wrap">
    <h2 class="heading">Ask it here first</h2>
    <div class="questions">
      <?php foreach ($home['faq'] as $index => $item): ?>
        <details name="home-2-faq"<?= $index === 0 ? ' open' : ''; ?>>
          <summary>
            <?= e($item['question']); ?>
            <?php component('icon', ['name' => 'chevron-down']); ?>
          </summary>
          <p><?= e($item['answer']); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="closing">
  <img src="<?= e($home_photo('portrait')); ?>" alt="" loading="lazy">
  <div class="wrap">
    <h2 class="display">Let us take a look</h2>
    <p class="lead">Three minutes of questions. An answer from a doctor within 24 hours. Free.</p>
    <a class="button button-light" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
  </div>
</section>
<script>
  <?php include __DIR__ . '/home-2/home-2.js'; ?>
</script>
