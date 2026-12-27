<?php
// Hero 3, "The Reveal". One portrait, seen as a person and as a doctor reads it. A divider moves between the two.
// x and y are the place on portrait.webp, in percent. Side: where the note sits from the dot.
$readings = [
  ['name' => 'Hairline', 'value' => '6.8 cm', 'note' => 'Steady since March', 'x' => 73.5, 'y' => 13, 'side' => 'left'],
  ['name' => 'Temples', 'value' => 'Stage 2', 'note' => 'Early thinning', 'x' => 85, 'y' => 27, 'side' => 'below'],
  ['name' => 'Density', 'value' => '118 /cm²', 'note' => 'Up 36 in 6 months', 'x' => 60, 'y' => 25, 'side' => 'left'],
];
?>
<section class="hero hero-3 js-reveal" id="hero-3">
  <div class="scene" aria-hidden="true">
    <img class="photo" src="<?= e($home_photo('portrait')); ?>" alt="" width="2400" height="1500">
  </div>
  <div class="scene scene-data">
    <img class="photo" src="<?= e($home_photo('portrait')); ?>" alt="" width="2400" height="1500">
    <div class="tint"></div>
    <div class="photo photo-notes">
      <div class="dots"></div>
      <ul>
        <?php foreach ($readings as $reading): ?>
          <li class="reading reading-<?= e($reading['side']); ?>" style="left: <?= $reading['x']; ?>%; top: <?= $reading['y']; ?>%">
            <p>
              <span><?= e($reading['name']); ?></span>
              <strong><?= e($reading['value']); ?></strong>
              <small><?= e($reading['note']); ?></small>
            </p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="scan"></div>
    <p class="total"><strong>2,400+</strong> scalps read by our doctors</p>
  </div>
  <div class="shade"></div>

  <header class="bar">
    <a class="logo" href="<?= e(url()); ?>"><span>RR</span> HairClinic</a>
    <nav class="links" aria-label="Main, hero 3">
      <?php foreach ($hero_links as $link): ?>
        <a href="<?= e($link['href']); ?>"><?= e($link['label']); ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="bar-end">
      <a class="button button-clear" href="<?= e(url('login')); ?>">Log In</a>
      <a class="button button-light" href="<?= e($assessment_url); ?>">Get Checked</a>
      <?php include __DIR__ . '/../menu-button.php'; ?>
    </div>
  </header>

  <div class="layout">
    <div class="intro">
      <p class="badge">Doctor review within 24 hours</p>
      <h1<?= $title_level; ?>>See what your hair is telling you.</h1>
      <p class="lead">We measure your hairline, temples and density, then a doctor explains what the numbers mean.</p>
      <div class="actions">
        <a class="button button-light" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
        <a class="button button-clear" href="<?= e($hero_links[0]['href']); ?>">How It Works</a>
      </div>
    </div>
  </div>

  <div class="divider js-reveal-divider">
    <input class="js-reveal-range" type="range" min="0" max="100" value="26" aria-label="Doctor's view shown on the photo">
    <div class="handle js-reveal-handle"><?php component('icon', ['name' => 'chevrons-left-right']); ?></div>
    <p class="hint js-reveal-hint" aria-hidden="true">Drag or tap to see inside</p>
  </div>
</section>
