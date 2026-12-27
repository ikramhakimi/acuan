<?php
// Hero 5, "The Regulars". People stand in a curved row, and the row moves past like a crowd.
// Name => [first name, month of the plan]. Sample people.
$people = [
  'male-07'   => ['Haziq', 9],
  'female-12' => ['Nadia', 5],
  'male-14'   => ['Irfan', 12],
  'male-08'   => ['Daniel', 4],
  'female-05' => ['Aisyah', 7],
  'male-02'   => ['Amir', 6],
  'male-13'   => ['Syafiq', 14],
  'female-11' => ['Mei Ling', 8],
  'male-12'   => ['Faizal', 11],
];
$faces  = ['male-07', 'female-12', 'male-13', 'female-10'];
?>
<section class="hero hero-5" id="hero-5">
  <header class="bar">
    <div class="capsule capsule-brand">
      <a class="logo" href="<?= e(url()); ?>"><span>RR</span> HairClinic</a>
      <p class="tagline">Hair care led<br>by real doctors.</p>
    </div>
    <div class="capsule capsule-menu">
      <a class="button" href="<?= e($assessment_url); ?>">Start Free <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm']); ?></a>
      <?php include __DIR__ . '/../menu-button.php'; ?>
    </div>
  </header>

  <div class="intro">
    <div class="proof">
      <div class="faces" aria-hidden="true">
        <?php foreach ($faces as $face): ?>
          <img src="<?= e($avatar_photo($face)); ?>" alt="" width="40" height="40">
        <?php endforeach; ?>
      </div>
      <p><strong><?= e($home['proof']['rating']); ?>/5 rating</strong><br><?= e($home['proof']['reviews']); ?></p>
    </div>
    <h1<?= $title_level; ?>>Built for real <em>regrowth</em>, trusted by real people</h1>
    <p class="lead">A doctor sets your plan, answers your messages and stays with you for the whole twelve months.</p>
    <a class="button button-main" href="<?= e($assessment_url); ?>">Start Free Assessment</a>
  </div>

  <ul class="crowd" aria-label="People on a plan">
    <?php foreach (array_keys($people) as $index => $photo): ?>
      <li style="--i: <?= $index; ?>">
        <img src="<?= e($avatar_photo($photo)); ?>" alt="" width="600" height="600">
        <p><strong><?= e($people[$photo][0]); ?></strong> Month <?= $people[$photo][1]; ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
