<?php
// Copy of hero.php with a person on the right and a full-width marquee of glass tiles in front of them.
// The marquee mixes questions, people and proof with two treatments. Content from the Wireland project.

// AI-generated pictures for the mockup.
$patient_avatars = [];
foreach (['male-02', 'male-07', 'male-14', 'male-05', 'male-09'] as $index => $file) {
  $patient_avatars[] = ['name' => 'Patient ' . ($index + 1), 'src' => asset('images/avatars/' . $file . '.jpeg')];
}

// Pictures need a transparent background, so the glass shows around the object.
$highlights = [
  [
    'type'  => 'picture',
    'width' => 'w-72',
    'image' => 'images/marquee/comb.webp',
    'title' => 'More hair on your comb lately?',
    'text'  => 'Find out what it could mean',
    'href'  => url('assessment-quiz'),
  ],
  [
    'type'  => 'picture',
    'width' => 'w-80',
    'image' => 'images/marquee/fue.webp',
    'title' => 'Sapphire FUE Hair Transplant',
    'text'  => 'Moved one follicle at a time',
  ],
  [
    'type'  => 'doctor',
    'width' => 'w-72',
    'image' => 'images/avatars/dr-rujhan.webp',
    'title' => 'A doctor reads every answer you send',
    'name'  => 'Dr Rujhan Raqibi',
    'role'  => 'Lead Hair Specialist',
    'text'  => 'You hear back within 24 hours',
  ],
  [
    'type'  => 'story',
    'width' => 'w-72',
    'title' => '“I only wish I had asked sooner.”',
    'name'  => 'Hariz, 34',
    'text'  => 'Month 8 of his plan',
  ],
  [
    'type'    => 'question',
    'width'   => 'w-80',
    'title'   => 'What have you noticed?',
    'options' => ['Receding hairline', 'Thinning crown', 'More shedding', 'Itchy scalp'],
    'text'    => 'Start the free 10-question check',
    'href'    => url('assessment-quiz'),
  ],
  [
    'type'  => 'picture',
    'width' => 'w-64',
    'image' => 'images/marquee/prp.webp',
    'title' => 'PRP Hair Treatment',
    'text'  => 'Uses your own platelets',
  ],
  [
    'type'  => 'progress',
    'width' => 'w-96',
    'image' => 'images/home/follicle-12.webp',
    'value' => '+46',
    'unit'  => 'hairs/cm²',
    'title' => 'Growth you can count at 12 months',
    'text'  => 'Individual results vary',
  ],
  [
    'type'     => 'chat',
    'width'    => 'w-72',
    'messages' => [
      ['from' => 'clinic', 'text' => 'Hi Faizal, how is week 2 going?'],
      ['from' => 'patient', 'text' => 'Shedding a bit more. Is that normal?'],
      ['from' => 'clinic', 'text' => 'It can be early on. Send a photo and we’ll check.'],
    ],
    'title'    => 'We check in after you start',
    'text'     => 'Follow-up on WhatsApp',
  ],
  [
    'type'  => 'picture',
    'width' => 'w-80',
    'image' => 'images/marquee/routine.webp',
    'title' => 'Everyday Hair and Scalp Care',
    'text'  => 'Shop the routine',
    'href'  => url('shop'),
  ],
  [
    'type'  => 'picture',
    'width' => 'w-72',
    'image' => 'images/marquee/parcel.webp',
    'title' => 'Nobody knows what’s inside',
    'text'  => 'Free delivery in a plain box',
  ],
];
?>
<section class="home-hero relative isolate grid grid-cols-1 gap-section lg:gap-page-y">
  <?php // Mist scene. It starts and ends in white, so it meets the navbar and the next section without an edge. ?>
  <div
    class="home-hero-scene pointer-events-none absolute inset-x-0 -top-page-y bottom-0 -z-2 bg-linear-to-b from-background via-mist via-25% to-background"
  ></div>
  <?php // Starts under the navbar and fades out behind the lower half of the marquee. On phones it stands below the text. ?>
  <div
    class="home-hero-person pointer-events-none absolute inset-x-0 bottom-0 -z-1 h-160 overflow-hidden mask-[linear-gradient(to_bottom,black_calc(100%-11rem),transparent)] md:-top-page-y md:h-auto"
  >
    <?php // Follows the page width, so the person stays near the title on wide screens. ?>
    <div class="home-hero-person-frame relative mx-auto h-full max-w-page">
      <?php // The light behind the head. Its top fades in, because the section cuts it off there. ?>
      <div
        class="home-hero-glow absolute -top-20 -right-40 size-160 bg-radial from-primary/35 via-primary/15 via-40% to-transparent to-70% mask-[linear-gradient(to_bottom,transparent_5rem,black_18rem)] md:size-200 lg:-top-40 lg:-right-60 lg:size-280 lg:mask-[linear-gradient(to_bottom,transparent_10rem,black_26rem)]"
      ></div>
      <?php // From lg the image runs up to 9rem past the page width. Its cut shoulder fades out on the right. ?>
      <img
        class="home-hero-person-image absolute top-0 right-0 h-auto w-108 max-w-none md:-right-10 md:w-144 lg:right-[max(-9rem,calc((100%-100vw)/2))] lg:w-148 lg:mask-[linear-gradient(to_left,transparent,black_9%)] xl:w-184 2xl:w-200"
        src="<?= e(asset('images/home/hero-man-three-quarter.webp')); ?>"
        alt=""
        width="1024"
        height="1536"
        fetchpriority="high"
      >
    </div>
  </div>
  <div class="home-hero-container mx-auto w-full max-w-page px-gutter max-md:pb-65">
    <div class="home-hero-intro grid justify-items-start gap-group mb-10">
      <div class="home-hero-proof flex flex-wrap items-center gap-item mt-10 mb-5">
        <?php component('avatar-group', ['label' => 'Patients', 'items' => $patient_avatars, 'size' => 'sm']); ?>
        <p class="flex items-center gap-related">
          <?php include __DIR__ . '/../partials/rating-star.php'; ?>
          <span><span class="font-semibold text-strong">4.9</span> · 500+ Google reviews</span>
        </p>
      </div>
      <h1 class="home-hero-title max-w-4xl text-4xl md:max-w-88 lg:max-w-lg xl:max-w-2xl font-semibold text-balance text-strong sm:text-5xl">
        Hair Transplant &amp; Hair Loss Treatment in Malaysia
      </h1>
      <p class="home-hero-note">Free Online Assessment · Doctor review within 24 hours</p>
      <div class="home-hero-actions flex flex-wrap gap-related">
        <?php component('button', [
          'label'         => 'Start Free Assessment',
          'icon'          => 'arrow-up-right',
          'icon_position' => 'end',
          'size'          => 'lg',
        ]); ?>
        <?php component('button', [
          'label'   => 'Shop Hair Care',
          'href'    => '#products-compare',
          'variant' => 'secondary',
          'size'    => 'lg',
        ]); ?>
      </div>
    </div>
  </div>

  <div
    class="home-hero-marquee snap-x snap-mandatory overflow-x-auto overscroll-x-contain outline-ring [scrollbar-width:none] focus-visible:outline-2 focus-visible:-outline-offset-2 data-animated:snap-none data-animated:overflow-x-hidden js-marquee"
    role="region"
    aria-label="Care, treatments and patient stories"
    tabindex="0"
  >
    <div class="home-hero-marquee-track flex w-max js-marquee-track">
      <ul class="home-hero-marquee-list flex shrink-0 gap-related pr-related">
        <?php foreach ($highlights as $highlight): ?>
          <?php
          $type         = $highlight['type'];
          $is_question  = $type === 'question';
          $tile_classes = class_names(
            'home-hero-highlight relative isolate flex h-85 shrink-0 snap-start flex-col justify-end overflow-hidden',
            'rounded-container-lg p-container-lg',
            $is_question
              ? 'bg-primary text-on-primary [--color-ring:var(--text-color-on-primary)]'
              : 'border border-surface/60 bg-[#ededf1]/70 backdrop-blur-xl backdrop-saturate-150',
            $highlight['width']
          );
          ?>
          <li class="<?= e($tile_classes); ?>">
            <?php if ($type === 'picture'): ?>
              <img
                class="home-hero-highlight-image absolute inset-x-0 top-0 -z-1 h-62 w-full object-contain"
                src="<?= e(asset($highlight['image'])); ?>"
                alt=""
                draggable="false"
              >
            <?php elseif ($type === 'doctor'): ?>
              <div class="home-hero-highlight-doctor mb-auto flex items-center gap-inset">
                <img class="size-16 rounded-full object-cover overlay-border" src="<?= e(asset($highlight['image'])); ?>" alt="" draggable="false">
                <div>
                  <p class="font-semibold text-strong"><?= e($highlight['name']); ?></p>
                  <p><?= e($highlight['role']); ?></p>
                </div>
              </div>
            <?php elseif ($type === 'progress'): ?>
              <img
                class="home-hero-highlight-image absolute top-container right-container -z-1 h-50 w-auto max-w-none"
                src="<?= e(asset($highlight['image'])); ?>"
                alt=""
                draggable="false"
              >
              <p class="home-hero-highlight-value absolute top-container-lg left-container-lg rounded-container bg-surface px-inset py-related">
                <span class="block text-3xl font-medium text-strong"><?= e($highlight['value']); ?></span>
                <?= e($highlight['unit']); ?>
              </p>
            <?php elseif ($type === 'chat'): ?>
              <ul class="home-hero-highlight-chat mb-auto grid gap-related">
                <?php foreach ($highlight['messages'] as $message): ?>
                  <?php $is_patient = $message['from'] === 'patient'; ?>
                  <li class="max-w-52 rounded-container-lg px-inset py-related <?= $is_patient ? 'justify-self-end bg-inverse text-on-inverse' : 'justify-self-start bg-surface'; ?>">
                    <span class="sr-only"><?= $is_patient ? 'Patient:' : 'Clinic:'; ?></span>
                    <?= e($message['text']); ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <?php if ($type === 'story'): ?>
              <figure class="home-hero-highlight-story flex h-full flex-col justify-between">
                <blockquote class="text-3xl font-semibold text-strong"><?= e($highlight['title']); ?></blockquote>
                <figcaption>
                  <span class="block font-semibold text-strong"><?= e($highlight['name']); ?></span>
                  <?= e($highlight['text']); ?>
                </figcaption>
              </figure>
            <?php elseif ($is_question): ?>
              <p class="mb-item text-2xl font-semibold"><?= e($highlight['title']); ?></p>
              <ul class="home-hero-highlight-options mb-auto flex flex-wrap gap-related">
                <?php foreach ($highlight['options'] as $option): ?>
                  <li class="rounded-full bg-surface px-inset py-related font-medium text-strong"><?= e($option); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p class="font-semibold text-strong <?= $type === 'doctor' ? 'mb-related text-3xl' : 'text-lg'; ?>">
                <?= e($highlight['title']); ?>
              </p>
            <?php endif; ?>

            <?php // The link covers the whole tile. ?>
            <?php if (isset($highlight['href'])): ?>
              <a
                class="home-hero-highlight-link flex items-center gap-tight outline-ring after:absolute after:inset-0 after:rounded-container-lg hover:underline focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:-outline-offset-4 focus-visible:after:outline-ring"
                href="<?= e($highlight['href']); ?>"
                draggable="false"
              >
                <?= e($highlight['text']); ?>
                <?php component('icon', ['name' => 'arrow-right', 'size' => 'sm']); ?>
              </a>
            <?php elseif ($type !== 'story'): ?>
              <p><?= e($highlight['text']); ?></p>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
