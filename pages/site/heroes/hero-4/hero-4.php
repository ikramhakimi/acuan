<?php
// Hero 4, "The Follicle". A piece of scalp leans towards the cursor, and its hair grows as the cursor moves right.
// Month => [title, text, hairs per square centimetre].
$months = [
  0  => ['Month 0', 'Thin, but still active.', 82],
  6  => ['Month 6', 'Fine new hairs show.', 118],
  12 => ['Month 12', 'Thicker, longer strands.', 164],
];
?>
<section class="hero hero-4 js-follicle" id="hero-4">
  <header class="bar">
    <a class="logo" href="<?= e(url()); ?>"><span>RR</span> HairClinic</a>
    <nav class="links" aria-label="Main, hero 4">
      <?php foreach ($hero_links as $link): ?>
        <a href="<?= e($link['href']); ?>"><?= e($link['label']); ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="find" href="<?= e($assessment_url); ?>">
      <span><?php component('icon', ['name' => 'plus']); ?></span> Free Assessment
    </a>
    <?php include __DIR__ . '/../menu-button.php'; ?>
  </header>

  <div class="layout">
    <div class="intro">
      <p class="label">Doctor-led hair clinic, Malaysia</p>
      <h1<?= $title_level; ?>>One follicle. Twelve months. Fuller hair.</h1>
      <p class="lead">Thinning starts under the skin, so treatment does too. Your doctor sets a plan for the follicles you still have.</p>
      <div class="actions">
        <a class="button button-main" href="<?= e($assessment_url); ?>">See Your Plan <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm']); ?></a>
        <a class="button button-light" href="<?= e($hero_links[0]['href']); ?>">How It Works</a>
      </div>
    </div>

    <div class="stage js-follicle-stage">
      <svg class="orbit" viewBox="0 0 600 600" fill="none" aria-hidden="true">
        <path d="M 124 476 A 249 249 0 1 1 476 476" stroke="currentColor" stroke-opacity=".3" stroke-width="1.5" />
        <path class="js-follicle-arc" d="M 124 476 A 249 249 0 1 1 476 476" stroke="#e2582a" stroke-width="4" stroke-linecap="round" pathLength="100" stroke-dasharray="100 200" />
        <g class="js-follicle-dot" transform="rotate(270 300 300)"><circle cx="124" cy="476" r="11" fill="#e2582a" stroke="#d3e4f0" stroke-width="5" /></g>
      </svg>
      <div class="object js-follicle-object">
        <?php foreach (array_keys($months) as $month): ?>
          <img
            class="js-follicle-layer"
            src="<?= e($home_photo('follicle-' . $month)); ?>"
            alt="<?= $month === 12 ? 'A cross-section of scalp with thick, dark hair growing from its follicles' : ''; ?>"
            width="1200"
            height="992"
          >
        <?php endforeach; ?>
      </div>
      <p class="readout" aria-hidden="true">
        <span>Month <b class="js-follicle-month">12</b></span>
        <strong><span class="js-follicle-count">164</span> hairs/cm²</strong>
      </p>
    </div>
  </div>

  <div class="months js-follicle-months" role="group" aria-label="Month of treatment">
    <?php foreach ($months as $month => [$title, $text, $count]): ?>
      <button class="js-follicle-button" type="button" data-month="<?= $month; ?>" data-count="<?= $count; ?>" aria-pressed="<?= $month === 12 ? 'true' : 'false'; ?>">
        <strong><?= e($title); ?></strong>
        <span><?= e($text); ?></span>
      </button>
    <?php endforeach; ?>
    <p>Illustration. Results vary from person to person.</p>
  </div>
</section>
