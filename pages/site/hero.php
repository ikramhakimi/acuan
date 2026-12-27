<?php
// Hero explorations. /hero shows all of them in one page, and /hero-1 to /hero-5 show one each.
// A letter marks another version of a hero: 1b uses the files of hero-1.
$heroes = [
  1    => 'The Orbit',
  '1b' => 'The Orbit in zinc',
  2    => 'The Three Questions',
  3    => 'The Reveal',
  4    => 'The Follicle',
  5    => 'The Regulars',
];

$number = $route_params['number'] ?? '';

if (isset($route_params['number']) && !isset($heroes[$number])) {
  http_response_code(404);
  include APP_ROOT . '/pages/404.php';
  return;
}

$is_showcase = $number === '';
$page_title  = $is_showcase ? 'Hero explorations' : 'Hero ' . $number . ': ' . $heroes[$number];
$shown       = $is_showcase ? array_keys($heroes) : [$number];
$folders     = array_unique(array_map('intval', $shown));

$home           = require __DIR__ . '/data/home-prototypes.php';
$assessment_url = url('assessment-quiz');
$shop_url       = url('shop');
$home_photo     = fn (string $name): string => asset('images/home/' . $name . '.webp');
$avatar_photo   = fn (string $name): string => asset('images/avatars/' . $name . '.jpeg');
$hero_links     = [
  ['label' => 'How it works', 'href' => url('#how-it-works')],
  ['label' => 'Treatments', 'href' => url('#services')],
  ['label' => 'Products', 'href' => $shop_url],
  ['label' => 'Our doctors', 'href' => url('#doctors')],
];

// The showcase has a title of its own, so each hero title goes one level down.
$title_level = attributes(['aria-level' => $is_showcase ? '2' : '']);
?>
<style>
  <?php include __DIR__ . '/heroes/heroes.css'; ?>
  <?php foreach ($folders as $folder): ?>
    <?php include __DIR__ . '/heroes/hero-' . $folder . '/hero-' . $folder . '.css'; ?>
  <?php endforeach; ?>
</style>

<?php if ($is_showcase): ?>
  <h1 class="sr-only">Hero explorations</h1>
<?php endif; ?>

<?php foreach ($shown as $item): ?>
  <?php include __DIR__ . '/heroes/hero-' . (int) $item . '/hero-' . (int) $item . '.php'; ?>
<?php endforeach; ?>

<?php include __DIR__ . '/heroes/switcher.php'; ?>
<?php include __DIR__ . '/heroes/drawer.php'; ?>

<script>
  <?php include __DIR__ . '/heroes/heroes.js'; ?>
  <?php foreach (array_intersect($folders, [2, 3, 4]) as $folder): ?>
    <?php include __DIR__ . '/heroes/hero-' . $folder . '/hero-' . $folder . '.js'; ?>
  <?php endforeach; ?>
</script>
