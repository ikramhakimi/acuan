<?php
/**
 * Footer of the public site: clinic details and links. From the Wireland project: confirm the address, phone number,
 * email and opening hours before launch. Links to "#" are placeholders until those pages exist.
 */
$footer_links = [
  'Products'   => [
    ['label' => 'RR Volumizing Shampoo', 'href' => product_url('RR-001')],
    ['label' => 'RR Root Activator Solution', 'href' => product_url('RR-002')],
    ['label' => 'RR Performance Styling Powder', 'href' => product_url('RR-003')],
    ['label' => 'RR Duo Signature', 'href' => product_url('RR-004')],
    ['label' => 'RR Hair Complete Trio', 'href' => product_url('RR-005')],
  ],
  'Treatments' => [
    ['label' => 'Hair regrowth treatment', 'href' => url('treatments/hair-regrowth-treatment')],
    ['label' => 'PRP hair treatment', 'href' => url('treatments/prp-hair-treatment')],
    ['label' => 'Sapphire FUE hair transplant', 'href' => url('treatments/sapphire-fue-hair-transplant')],
    ['label' => 'Scalp micropigmentation', 'href' => url('treatments/scalp-micropigmentation')],
    ['label' => 'All treatments', 'href' => url('treatments')],
  ],
  'Clinic'     => [
    ['label' => 'Free assessment', 'href' => url('assessment-quiz')],
    ['label' => 'Our doctors', 'href' => '#'],
    ['label' => 'Results and case studies', 'href' => '#'],
    ['label' => 'Book a consultation', 'href' => '#'],
    ['label' => 'Contact us', 'href' => '#'],
  ],
];

$policy_links = [
  ['label' => 'Privacy policy', 'href' => '#'],
  ['label' => 'Shipping policy', 'href' => '#'],
  ['label' => 'Cancellation and refund', 'href' => '#'],
  ['label' => 'Terms and conditions', 'href' => '#'],
];

$opening_hours = [
  ['label' => 'Mon–Fri', 'value' => '9:00 AM–6:00 PM'],
  ['label' => 'Sat', 'value' => '9:00 AM–1:00 PM'],
  ['label' => 'Sun', 'value' => 'Closed'],
];
?>
<?php // The space at the bottom keeps the last line clear of the bar with Add to Cart. ?>
<footer class="site-footer mx-auto grid w-full max-w-page gap-section px-gutter pb-28">
  <div class="grid gap-section lg:grid-cols-12">
    <div class="grid content-start gap-group sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
      <div class="grid content-start gap-item">
        <p class="text-2xl font-semibold tracking-tight text-strong">RR HairClinic</p>
        <address class="grid gap-item not-italic">
          <span>C-03-03 Blok C, Tamarind Square,<br>63000 Cyberjaya, Selangor</span>
          <span class="grid justify-items-start gap-tight">
            <?php component('link', ['label' => '+6011-1674 1858', 'href' => 'tel:+601116741858', 'variant' => 'standalone', 'class' => 'font-medium text-strong']); ?>
            <?php component('link', ['label' => 'support@rrhairclinic.com', 'href' => 'mailto:support@rrhairclinic.com', 'variant' => 'standalone', 'class' => 'font-medium text-strong']); ?>
          </span>
        </address>
      </div>
      <div class="grid max-w-60 content-start gap-inset">
        <h2 class="text-base font-semibold text-strong">Opening hours</h2>
        <?php component('data-list', ['items' => $opening_hours]); ?>
      </div>
    </div>
    <div class="grid grid-cols-2 gap-section sm:grid-cols-3 lg:col-span-7">
      <?php foreach ($footer_links as $title => $links): ?>
        <nav class="grid content-start gap-inset" aria-label="<?= e($title); ?>">
          <h2 class="text-base font-semibold text-strong"><?= e($title); ?></h2>
          <ul class="grid justify-items-start gap-related pointer-coarse:gap-item">
            <?php foreach ($links as $link): ?>
              <li><?php component('link', $link + ['variant' => 'standalone']); ?></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="grid gap-inset border-t border-border pt-group text-sm lg:flex lg:items-center lg:justify-between">
    <p>© <?= date('Y'); ?> RR Medical Group Sdn Bhd 202401006850 (1552710-H)</p>
    <ul class="flex flex-wrap gap-x-item gap-y-related">
      <?php foreach ($policy_links as $link): ?>
        <li><?php component('link', $link + ['variant' => 'standalone']); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</footer>
