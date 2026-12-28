<?php
/**
 * Footer of the public site: clinic details and links. The details come from data/clinic.php.
 * Links to "#" are placeholders until those pages exist.
 * Products come from the shop catalogue. Prescription products show an Rx label.
 */
require_once APP_ROOT . '/pages/site/data/data.php';

// Sizes of the same capsules share one link, to the first size in the catalogue: "Finas Blue, 30 Capsules" => "Finas Blue".
$product_links = [];
foreach (shop_products() as $product) {
  $product_name = product_base_name($product);

  $product_links[$product_name] = $product_links[$product_name] ?? [
    'label'        => $product_name,
    'href'         => product_url($product['id']),
    'prescription' => $product['prescription'],
  ];
}

$footer_links = [
  'Products'   => $product_links,
  'Treatments' => [
    ['label' => 'Hair regrowth treatment', 'href' => url('treatments/hair-regrowth-treatment')],
    ['label' => 'PRP hair treatment', 'href' => url('treatments/prp-hair-treatment')],
    ['label' => 'Sapphire FUE hair transplant', 'href' => url('treatments/sapphire-fue-hair-transplant')],
    ['label' => 'Scalp micropigmentation', 'href' => url('treatments/scalp-micropigmentation')],
    ['label' => 'All treatments', 'href' => url('treatments')],
  ],
  'Clinic'     => [
    ['label' => 'Free assessment', 'href' => url('assessment-quiz')],
    ['label' => 'Our doctors', 'href' => url('doctors')],
    ['label' => 'Results and case studies', 'href' => '#'],
    ['label' => 'Book a consultation', 'href' => '#'],
    ['label' => 'Contact us', 'href' => url('contact')],
  ],
];

// The link groups in each column.
$footer_columns = [['Products', 'Treatments'], ['Clinic']];

$policy_links = [
  ['label' => 'Privacy policy', 'href' => '#'],
  ['label' => 'Shipping policy', 'href' => '#'],
  ['label' => 'Cancellation and refund', 'href' => '#'],
  ['label' => 'Terms and conditions', 'href' => '#'],
];

$clinic        = require APP_ROOT . '/pages/site/data/clinic.php';
$opening_hours = $clinic['hours'];
?>
<?php // The space at the bottom keeps the last line clear of the bar with Add to Cart. ?>
<footer class="site-footer mx-auto grid w-full max-w-page gap-section px-gutter pb-28">
  <div class="grid gap-section lg:grid-cols-12">
    <div class="grid content-start gap-group sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
      <div class="grid content-start gap-item">
        <p class="text-2xl font-semibold tracking-tight text-strong">RR HairClinic</p>
        <address class="grid gap-item not-italic">
          <span><?= implode('<br>', array_map('e', $clinic['address'])); ?></span>
          <span class="grid justify-items-start gap-tight">
            <?php component('link', ['label' => $clinic['phone'], 'href' => $clinic['phone_href'], 'variant' => 'standalone', 'class' => 'font-medium text-strong']); ?>
            <?php component('link', ['label' => $clinic['email'], 'href' => 'mailto:' . $clinic['email'], 'variant' => 'standalone', 'class' => 'font-medium text-strong']); ?>
          </span>
        </address>
      </div>
      <div class="grid max-w-60 content-start gap-inset">
        <h2 class="text-base font-semibold text-strong">Opening hours</h2>
        <?php component('data-list', ['items' => $opening_hours]); ?>
      </div>
    </div>
    <div class="grid grid-cols-2 gap-section lg:col-span-7">
      <?php foreach ($footer_columns as $titles): ?>
        <div class="grid content-start gap-group">
          <?php foreach ($titles as $title): ?>
            <nav class="grid content-start gap-inset" aria-label="<?= e($title); ?>">
              <h2 class="text-base font-semibold text-strong"><?= e($title); ?></h2>
              <ul class="grid justify-items-start gap-related pointer-coarse:gap-item">
                <?php foreach ($footer_links[$title] as $link): ?>
                  <li>
                    <?php // No line break before Rx: with &nbsp; it stays on the same line as the end of the name. ?>
                    <?php component('link', ['label' => $link['label'], 'href' => $link['href'], 'variant' => 'standalone']); ?><?php if ($link['prescription'] ?? false): ?>&nbsp;<sup class="font-medium text-primary">Rx</sup><?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </nav>
          <?php endforeach; ?>
        </div>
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
