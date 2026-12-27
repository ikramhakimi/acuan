<?php
// Home page prototype 3, "Twelve Months". The page moves through one day: morning in the hero, night at the end.
$page_title   = 'Home 3: Twelve Months';
$page_current = 'home-3';
$navbar_tone  = 'dark';

require_once __DIR__ . '/data/data.php';
$home           = require __DIR__ . '/data/home-prototypes.php';
$all_products   = site_data('products');
$all_treatments = site_data('treatments');
$assessment_url = url('assessment-quiz');
$start_month    = 6;

// Month => hairs per square centimetre, and the doctor's note in the hero.
$density = [0 => 82, 3 => 74, 6 => 118, 12 => 164];
$notes   = [
  0  => 'Let us see where you are starting from.',
  3  => 'Shedding now is normal. Keep going.',
  6  => 'See the fine ones? Those are new.',
  12 => 'This is what patience looks like.',
];

$stages = [];
foreach ($home['timeline'] as $month => $stage) {
  $stages[] = $stage + ['month' => $month, 'density' => $density[$month], 'note' => $notes[$month]];
}
$start_stage = $stages[2];

$answers  = ['I’m just exploring', 'Within the last month', '1 to 12 months ago', 'More than a year ago'];
$delivery = ['Confirmed', 'Packed', 'Shipped', 'Delivered'];
$doctor   = $home['doctors'][0];
$partner  = $home['doctors'][1];

$set              = $all_products['PR-023'];
$home_photo       = fn (string $name): string => asset('images/home/' . $name . '.webp');
$singles          = ['PR-001' => 'bottle-hero', 'PR-003' => 'conditioner', 'PR-004' => 'serum'];
$treatment_photos = ['TRT-001' => 'medication', 'TRT-002' => 'prp', 'TRT-003' => 'fue'];

// The pictures of the scalp. Month 3 has none: it is the doctor's message between the first two.
$follicles = array_filter($stages, fn (array $stage): bool => $stage['month'] !== 3);
?>
<style>
  <?php include __DIR__ . '/home-3/home-3.css'; ?>
</style>

<section class="hero js-months" data-stages="<?= e(json_encode($stages)); ?>">
  <div class="hero-copy">
    <h1 class="display">Give it twelve months</h1>
    <p class="lead">Hair grows slowly, then all at once. A doctor stays with you for every month of it.</p>
    <div class="actions">
      <a class="button button-ink" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
      <p class="hero-proof">
        <strong><?= e($home['proof']['rating']); ?></strong> from <?= e($home['proof']['reviews']); ?>
      </p>
    </div>
  </div>

  <div class="stage js-stage">
    <canvas class="stage-canvas js-scalp" aria-hidden="true"></canvas>
    <div class="sun js-sun" aria-hidden="true">
      <span class="sun-label">Month</span>
      <span class="sun-month js-month"><?= $start_month; ?></span>
    </div>
    <label class="sr-only" for="month-range">Month of treatment</label>
    <input
      class="sr-only js-range"
      id="month-range"
      type="range"
      min="0"
      max="12"
      step="0.1"
      value="<?= $start_month; ?>"
      aria-valuetext="Month <?= $start_month; ?>, <?= e($start_stage['phase']); ?>"
    >
  </div>

  <div class="hero-cards">
    <div class="float-card phase-card">
      <p class="phase-name js-phase"><?= e($start_stage['phase']); ?></p>
      <p class="js-text"><?= e($start_stage['text']); ?></p>
    </div>
    <div class="month-picker" role="group" aria-label="Jump to a month">
      <?php foreach ($stages as $stage): ?>
        <button
          class="month-button js-jump"
          type="button"
          data-month="<?= $stage['month']; ?>"
          aria-pressed="<?= $stage['month'] === $start_month ? 'true' : 'false'; ?>"
          aria-label="Month <?= $stage['month']; ?>"
        ><?= $stage['month']; ?></button>
      <?php endforeach; ?>
    </div>
    <div class="float-card count-card">
      <p class="count"><span class="js-density"><?= $start_stage['density']; ?></span> <small>hairs per cm²</small></p>
      <p class="doctor-note">
        <img src="<?= e(asset($doctor['photo'])); ?>" alt="" width="40" height="40">
        <span class="js-note"><?= e($start_stage['note']); ?></span>
      </p>
    </div>
  </div>
</section>

<section class="steps section" id="how-it-works">
  <div class="wrap">
    <h2 class="heading">Four small steps.<br><span>Then your hair does the work.</span></h2>
    <ol class="steps-grid">
      <li class="tile step-ask">
        <div class="tile-copy">
          <h3><?= e($home['steps'][0]['title']); ?></h3>
          <p><?= e($home['steps'][0]['text']); ?></p>
        </div>
        <div class="ask" aria-hidden="true">
          <p class="ask-progress"><span></span></p>
          <p class="ask-question">When did you first notice your hair thinning?</p>
          <?php foreach ($answers as $index => $answer): ?>
            <p class="<?= e(class_names('ask-answer', $index === 2 ? 'is-chosen' : '')); ?>">
              <?= e($answer); ?>
              <?php if ($index === 2): ?>
                <?php component('icon', ['name' => 'check']); ?>
              <?php endif; ?>
            </p>
          <?php endforeach; ?>
          <p class="ask-note">
            <img src="<?= e(asset($doctor['photo'])); ?>" alt="">
            <span>Good to know. That gives us more options to work with.</span>
          </p>
        </div>
      </li>
      <li class="tile step-plan">
        <div class="tile-copy">
          <h3><?= e($home['steps'][1]['title']); ?></h3>
          <p><?= e($home['steps'][1]['text']); ?></p>
        </div>
        <div class="plan" aria-hidden="true">
          <img src="<?= e($home_photo('bottle-hero')); ?>" alt="">
          <p>
            <img src="<?= e(asset($doctor['photo'])); ?>" alt="">
            <span>Reviewed by <strong>Dr Rujhan</strong></span>
          </p>
        </div>
      </li>
      <li class="tile step-send">
        <div class="tile-copy">
          <h3><?= e($home['steps'][2]['title']); ?></h3>
          <p><?= e($home['steps'][2]['text']); ?></p>
        </div>
        <svg class="parcel" viewBox="0 0 240 230" aria-hidden="true">
          <path fill="#f0c48f" d="M120 6 232 62 120 118 8 62Z"/>
          <path fill="#d59a5d" d="M8 62 120 118V224L8 168Z"/>
          <path fill="#b5753b" d="M232 62 120 118V224L232 168Z"/>
          <path fill="#fbe3bf" d="M76 28 188 84V118L164 130V96L52 40Z"/>
        </svg>
        <div class="send" aria-hidden="true">
          <p class="send-time">Today, by 4:30 pm</p>
          <p class="send-track"><span></span></p>
          <p class="send-labels">
            <?php foreach ($delivery as $label): ?>
              <span><?= e($label); ?></span>
            <?php endforeach; ?>
          </p>
        </div>
      </li>
      <li class="tile step-chat">
        <div class="tile-copy">
          <h3><?= e($home['steps'][3]['title']); ?></h3>
          <p><?= e($home['steps'][3]['text']); ?></p>
        </div>
        <div class="chat" aria-hidden="true">
          <p>Week 10. How is the routine going?</p>
          <p class="chat-mine">More hair in the shower than usual. Should I worry?</p>
          <p>That is the reset phase. It settles by month four.</p>
        </div>
      </li>
    </ol>
  </div>
</section>

<section class="growth section" id="timeline">
  <div class="wrap">
    <h2 class="heading">It gets worse<br>before it gets better.</h2>
    <p class="lead">Nobody tells you about month three, so most people stop there. We tell you now, and stay on chat when it comes.</p>
    <ol class="follicles">
      <?php foreach ($follicles as $stage): ?>
        <li class="follicle follicle-<?= $stage['month']; ?>">
          <img
            src="<?= e($home_photo('follicle-' . $stage['month'])); ?>"
            alt="Cross-section of the scalp at month <?= $stage['month']; ?>"
            width="1200"
            height="992"
          >
          <h3>Month <?= $stage['month']; ?></h3>
          <p><?= e($stage['text']); ?></p>
        </li>
      <?php endforeach; ?>
      <li class="float-card reset-card">
        <h3>Month 3</h3>
        <p><?= e($stages[1]['text']); ?></p>
        <p class="doctor-note">
          <img src="<?= e(asset($doctor['photo'])); ?>" alt="" width="40" height="40">
          <span><?= e($stages[1]['note']); ?></span>
        </p>
      </li>
    </ol>
  </div>
</section>

<section class="treatments section" id="treatments">
  <div class="wrap">
    <h2 class="heading">Three ways forward.<br><span>Your doctor helps you choose one.</span></h2>
    <ul class="treatment-grid">
      <?php foreach ($treatment_photos as $id => $photo): ?>
        <?php $treatment = $all_treatments[$id]; ?>
        <li class="tile treatment">
          <img src="<?= e($home_photo('treatment-' . $photo)); ?>" alt="">
          <div class="tile-copy">
            <h3><?= e($treatment['name']); ?></h3>
            <p><?= e($treatment['summary']); ?></p>
            <p class="treatment-type"><?= e($treatment['type']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="products section" id="products">
  <div class="wrap">
    <div class="products-grid">
      <a class="tile product-set" href="<?= e(product_url($set['id'])); ?>">
        <span class="tile-copy">
          <strong class="heading">The whole routine, in one box</strong>
          <span class="price">
            <?= e(site_price($set['price'])); ?>
            <s><span class="sr-only">Regular price </span><?= e(site_price($set['regular_price'])); ?></s>
          </span>
          <span class="button button-ink">Shop the Set</span>
        </span>
        <img src="<?= e($home_photo('lineup')); ?>" alt="Shampoo, conditioner, serum and tonic, standing together">
      </a>
      <?php foreach ($singles as $id => $photo): ?>
        <?php $product = $all_products[$id]; ?>
        <a class="tile product" href="<?= e(product_url($id)); ?>">
          <img src="<?= e($home_photo($photo)); ?>" alt="">
          <span class="product-name"><?= e($product['name']); ?></span>
          <span class="price"><?= e(site_price($product['price'])); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="doctors section" id="doctors">
  <div class="wrap">
    <h2 class="sr-only">Our doctors</h2>
    <figure>
      <blockquote><?= e($doctor['quote']); ?></blockquote>
      <figcaption>
        <img src="<?= e(asset($doctor['photo'])); ?>" alt="" width="96" height="96">
        <span>
          <strong><?= e($doctor['name']); ?></strong>
          <?= e($doctor['role']); ?><br><?= e($doctor['meta']); ?>
        </span>
      </figcaption>
    </figure>
    <div class="doctor-facts">
      <p class="tile"><strong>24 hours</strong> is the longest you wait for a reply.</p>
      <p class="tile"><strong>One doctor</strong> from your first answer to month twelve.</p>
      <p class="tile">
        <strong><?= e($partner['name']); ?></strong>
        <?= e($partner['role']); ?>, <?= e($partner['meta']); ?>. Leads follow-up care with Dr Rujhan.
      </p>
    </div>
  </div>
</section>

<section class="faq section" id="faq">
  <div class="wrap faq-layout">
    <h2 class="heading">Things people ask at 2 am</h2>
    <div class="questions">
      <?php foreach ($home['faq'] as $index => $item): ?>
        <details name="home-3-faq"<?= $index === 0 ? ' open' : ''; ?>>
          <summary>
            <?= e($item['question']); ?>
            <?php component('icon', ['name' => 'plus']); ?>
          </summary>
          <p><?= e($item['answer']); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="closing">
  <div class="closing-panel">
    <h2 class="display">Month 0 is today</h2>
    <p class="lead">Ten questions. Three minutes. A doctor reads every answer.</p>
    <a class="button button-ink" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
    <canvas class="js-field" data-month="0" aria-hidden="true"></canvas>
  </div>
</section>
<script>
  <?php include __DIR__ . '/home-3/home-3.js'; ?>
</script>
