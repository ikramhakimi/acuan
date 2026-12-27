<?php
// Hero 2, "The Three Questions". The form is the hero: three short steps, then the full assessment.
$steps    = ['Concern', 'Timing', 'Contact'];
$concerns = [
  'hairline' => ['Receding hairline', 'Temples or forehead', 'user'],
  'crown'    => ['Thinning crown', 'Seen from above', 'circle-dot'],
  'shedding' => ['More shedding', 'Shower, comb or pillow', 'list-collapse'],
  'scalp'    => ['Itchy or oily scalp', 'Flakes, itch or redness', 'layers'],
];
$timings  = [
  'recent' => ['Less than 6 months', 'The easiest time to act'],
  'year'   => ['6 to 12 months', 'Most follicles are still active'],
  'years'  => ['1 to 3 years', 'A plan can slow it down'],
  'long'   => ['More than 3 years', 'We will look at every option'],
];
$promises = ['A doctor reads every answer', 'One clear price before you decide', 'Delivered in a plain, unmarked box'];
$faces    = ['female-13', 'male-11', 'female-09', 'male-05'];
?>
<section class="hero hero-2" id="hero-2">
  <header class="bar">
    <a class="logo" href="<?= e(url()); ?>"><span>RR</span> HairClinic</a>
    <nav class="links" aria-label="Main, hero 2">
      <?php foreach ($hero_links as $link): ?>
        <a href="<?= e($link['href']); ?>"><?= e($link['label']); ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="bar-end">
      <p class="status">Replying in about 2h</p>
      <a class="button button-small" href="<?= e($assessment_url); ?>">Start Assessment</a>
      <?php include __DIR__ . '/../menu-button.php'; ?>
    </div>
  </header>

  <div class="layout">
    <div class="intro">
      <p class="news"><strong>New</strong> Free scalp check in Bangi this month</p>
      <h1<?= $title_level; ?>>Find out why your hair is <mark>thinning</mark>.</h1>
      <p class="lead">Three quick questions to start. A doctor reads your answers and comes back with a plan, a timeline and a fixed price.</p>
      <ul class="promises">
        <?php foreach ($promises as $promise): ?>
          <li><?php component('icon', ['name' => 'check', 'size' => 'sm']); ?> <?= e($promise); ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="proof">
        <div class="faces" aria-hidden="true">
          <?php foreach ($faces as $face): ?>
            <img src="<?= e($avatar_photo($face)); ?>" alt="" width="44" height="44">
          <?php endforeach; ?>
        </div>
        <p>
          <span class="stars" aria-hidden="true">★★★★★</span>
          <strong><?= e($home['proof']['rating']); ?></strong> from <?= e($home['proof']['reviews']); ?>
        </p>
      </div>
    </div>

    <div class="panel">
      <form class="js-lead" novalidate>
        <div class="panel-head">
          <div>
            <h2>Get a free hair check</h2>
            <p>Three quick steps, about a minute.</p>
          </div>
          <p class="count"><span class="sr-only">Step </span><span class="js-lead-count">1</span> / 3</p>
          <ol class="progress" aria-hidden="true">
            <?php foreach ($steps as $index => $step): ?>
              <li class="<?= e(class_names($index === 0 ? 'is-done' : '', 'js-lead-progress')); ?>"><?= e($step); ?></li>
            <?php endforeach; ?>
          </ol>
        </div>

        <div class="panel-body">
          <fieldset class="js-lead-step" tabindex="-1" aria-describedby="lead-concern-error">
            <legend>What have you noticed? <span>Pick all that apply</span></legend>
            <div class="tiles">
              <?php foreach ($concerns as $value => [$label, $text, $icon]): ?>
                <label class="tile">
                  <input type="checkbox" name="concern[]" value="<?= e($value); ?>"<?= $value === 'hairline' ? ' checked' : ''; ?>>
                  <span class="tile-icon"><?php component('icon', ['name' => $icon]); ?></span>
                  <strong><?= e($label); ?></strong>
                  <span><?= e($text); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
            <p class="error js-lead-error" id="lead-concern-error" role="alert"></p>
          </fieldset>

          <fieldset class="js-lead-step" tabindex="-1" aria-describedby="lead-timing-error" hidden>
            <legend>When did it start? <span>A guess is fine</span></legend>
            <div class="rows">
              <?php foreach ($timings as $value => [$label, $text]): ?>
                <label class="tile">
                  <input type="radio" name="timing" value="<?= e($value); ?>">
                  <strong><?= e($label); ?></strong>
                  <span><?= e($text); ?></span>
                </label>
              <?php endforeach; ?>
            </div>
            <p class="error js-lead-error" id="lead-timing-error" role="alert"></p>
          </fieldset>

          <fieldset class="js-lead-step" tabindex="-1" hidden>
            <legend>Where should the doctor reply?</legend>
            <div class="fields">
              <div>
                <label for="lead-name">Your name</label>
                <input id="lead-name" name="name" type="text" autocomplete="name" placeholder="Aiman Hakim" aria-describedby="lead-name-error">
                <p class="error" id="lead-name-error"></p>
              </div>
              <div>
                <label for="lead-phone">WhatsApp number</label>
                <input id="lead-phone" name="phone" type="tel" autocomplete="tel" placeholder="012-345 6789" aria-describedby="lead-phone-error">
                <p class="error" id="lead-phone-error"></p>
              </div>
            </div>
          </fieldset>

          <div class="done js-lead-done" tabindex="-1" hidden>
            <span class="done-icon"><?php component('icon', ['name' => 'check', 'size' => 'lg']); ?></span>
            <h3>Thank you, <span class="js-lead-name"></span></h3>
            <p>A doctor will message you on WhatsApp in about 2 hours. Finish the full assessment now to get your plan sooner.</p>
            <a class="button button-main" href="<?= e($assessment_url); ?>">Continue Assessment <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm']); ?></a>
          </div>
        </div>

        <div class="panel-foot js-lead-foot">
          <p class="js-lead-note">Private. Only your doctor sees this.</p>
          <button class="button button-back js-lead-back" type="button" hidden>Back</button>
          <button class="button button-main" type="submit"><span class="js-lead-next">Continue</span> <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm']); ?></button>
        </div>
      </form>
    </div>
  </div>
</section>
