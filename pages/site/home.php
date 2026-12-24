<?php
$page_title   = 'Acuan';
$page_current = 'home';

// Placeholder copy. Replace every text on this page with real content.
$services = [
  ['icon' => 'layers', 'title' => 'First service', 'description' => 'Say what it is and who it helps, in one or two sentences.'],
  ['icon' => 'users', 'title' => 'Second service', 'description' => 'Say what it is and who it helps, in one or two sentences.'],
  ['icon' => 'settings', 'title' => 'Third service', 'description' => 'Say what it is and who it helps, in one or two sentences.'],
];

$steps = [
  ['title' => 'First step', 'description' => 'What the visitor does to start.'],
  ['title' => 'Second step', 'description' => 'What happens after that.'],
  ['title' => 'Third step', 'description' => 'What the visitor has at the end.'],
];

$questions = [
  ['title' => 'First common question?', 'content' => '<p>Placeholder answer. Keep it short and direct.</p>'],
  ['title' => 'Second common question?', 'content' => '<p>Placeholder answer. Keep it short and direct.</p>'],
  ['title' => 'Third common question?', 'content' => '<p>Placeholder answer. Keep it short and direct.</p>'],
];

$contact_details = [
  ['icon' => 'mail', 'label' => 'Email', 'value' => 'Email address'],
  ['icon' => 'phone', 'label' => 'Phone', 'value' => 'Phone number'],
  ['icon' => 'map-pin', 'label' => 'Address', 'value' => 'Street, city and postcode'],
];

$section_classes = 'grid scroll-mt-section gap-group border-t border-border pt-section lg:grid-cols-3 lg:gap-section';
?>
<div class="home grid gap-page-y">
  <section class="home-intro grid items-center gap-section lg:grid-cols-2">
    <div class="home-intro-text grid max-w-reading justify-items-start gap-group">
      <h1 class="home-title text-4xl font-semibold tracking-tight text-balance text-strong sm:text-5xl">
        Say what you offer in one clear sentence
      </h1>
      <p class="home-description text-lg text-body">
        Placeholder introduction. Say who it is for, and what they can do next.
      </p>
      <div class="home-actions flex flex-wrap gap-related">
        <?php component('button', ['label' => 'Get in touch', 'href' => '#contact', 'size' => 'lg']); ?>
        <?php component('button', [
          'label'   => 'View services',
          'href'    => '#services',
          'variant' => 'secondary',
          'size'    => 'lg',
        ]); ?>
      </div>
    </div>
    <?php // Replace this box with the image component. ?>
    <div class="home-image grid aspect-4/3 place-items-center rounded-container border border-border bg-muted text-body">
      Image placeholder
    </div>
  </section>

  <section class="home-services <?= e($section_classes); ?>" id="services">
    <h2 class="home-section-title text-xl font-semibold text-strong">Services</h2>
    <ul class="home-services-list grid gap-group lg:col-span-2">
      <?php foreach ($services as $service): ?>
        <li class="home-service flex gap-item">
          <?php component('icon', ['name' => $service['icon'], 'size' => 'lg', 'class' => 'text-strong']); ?>
          <div class="grid min-w-0 gap-tight">
            <h3 class="home-service-title text-lg font-semibold text-strong"><?= e($service['title']); ?></h3>
            <p class="home-service-description max-w-reading"><?= e($service['description']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="home-steps <?= e($section_classes); ?>" id="how-it-works">
    <h2 class="home-section-title text-xl font-semibold text-strong">How it works</h2>
    <ol class="home-steps-list grid gap-group sm:grid-cols-3 lg:col-span-2">
      <?php foreach ($steps as $index => $step): ?>
        <li class="home-step grid content-start gap-tight">
          <span class="home-step-number text-sm text-body" aria-hidden="true"><?= e($index + 1); ?></span>
          <h3 class="home-step-title text-lg font-semibold text-strong"><?= e($step['title']); ?></h3>
          <p class="home-step-description"><?= e($step['description']); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="home-questions <?= e($section_classes); ?>">
    <h2 class="home-section-title text-xl font-semibold text-strong">Common questions</h2>
    <?php component('accordion', [
      'id'    => 'home-questions',
      'items' => $questions,
      'class' => 'lg:-mt-related lg:col-span-2',
    ]); ?>
  </section>

  <section class="home-contact <?= e($section_classes); ?>" id="contact">
    <div class="grid content-start gap-tight">
      <h2 class="home-section-title text-xl font-semibold text-strong">Contact</h2>
      <p class="home-contact-description">Say when people can expect a reply.</p>
    </div>
    <dl class="home-contact-list grid gap-group sm:grid-cols-3 lg:col-span-2">
      <?php foreach ($contact_details as $detail): ?>
        <div class="home-contact-item grid content-start gap-tight">
          <dt class="flex items-center gap-related font-medium text-strong">
            <?php component('icon', ['name' => $detail['icon']]); ?>
            <?= e($detail['label']); ?>
          </dt>
          <dd><?= e($detail['value']); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>
</div>
