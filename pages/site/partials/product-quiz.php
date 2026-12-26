<?php
/**
 * Two questions, then suggested products and a way into the assessment. Behaviour is in product-quiz.js.
 * All screens, replies and product lists share one grid cell each, so the card keeps the height of the tallest one.
 * Without JavaScript the card shows the result for everyday care.
 * Data: $product_quiz (data/product-quiz.php) and $products (records from data/products.php).
 */
$quiz_concerns  = $product_quiz['questions']['concern']['options'];
$quiz_durations = $product_quiz['questions']['duration']['options'];

// Only products people can buy now.
$quiz_kits = array_map(fn (array $concern): array => array_values(array_filter(
  array_map(fn (string $id): array => $products[$id] ?? [], $concern['products']),
  fn (array $item): bool => $item !== [] && $item['stock'] > 0
)), $quiz_concerns);

// Sample photos: replace with real product photos before launch.
$quiz_photos = [
  'images/products/white-supplement-bottle.png',
  'images/products/airless-pump-bottle.png',
  'images/products/white-cosmetic-bottle.png',
];

$screen_classes = 'product-quiz-screen col-start-1 row-start-1 flex min-w-0 flex-col';
$title_classes  = 'product-quiz-title text-2xl font-semibold tracking-tight text-pretty text-strong outline-none';
$answer_classes = class_names(
  'product-quiz-answer flex cursor-pointer rounded-container border border-border bg-surface p-container text-left',
  'font-medium text-strong transition-colors duration-fast motion-reduce:transition-none hover:border-control',
  'aria-pressed:border-inverse outline-ring focus-visible:outline-2 focus-visible:outline-offset-2'
);
?>
<section
  class="product-quiz flex min-w-0 scroll-mt-page-y flex-col gap-item rounded-container bg-muted p-container-lg js-product-quiz"
  aria-label="Find products for your hair"
>
  <div class="product-quiz-header flex h-control-md items-center justify-between gap-item noscript:hidden">
    <p class="product-quiz-status font-medium js-product-quiz-status">Question 1 of 2</p>
    <?php component('button', [
      'label'   => 'Back',
      'variant' => 'ghost',
      'icon'    => 'arrow-left',
      'class'   => '-mr-control-x-md invisible js-product-quiz-back',
    ]); ?>
  </div>
  <div class="product-quiz-screens grid flex-1 grid-cols-1">
    <div
      class="<?= e($screen_classes); ?> gap-group noscript:invisible js-product-quiz-screen"
      role="group"
      aria-labelledby="product-quiz-concern"
      data-screen="concern"
      data-status="Question 1 of 2"
    >
      <h3 class="<?= e($title_classes); ?> js-product-quiz-title" id="product-quiz-concern" tabindex="-1">
        <?= e($product_quiz['questions']['concern']['title']); ?>
      </h3>
      <div class="product-quiz-answers grid flex-1 auto-rows-fr grid-cols-2 gap-inset">
        <?php foreach ($quiz_concerns as $value => $concern): ?>
          <button
            class="<?= e($answer_classes); ?> flex-col justify-between gap-inset js-product-quiz-answer"
            type="button"
            aria-pressed="false"
            data-value="<?= e($value); ?>"
            data-reply="<?= e($concern['reply']); ?>"
            data-next="<?= empty($concern['skip']) ? 'duration' : 'result'; ?>"
          >
            <?php // Holds the place of an illustration. ?>
            <span class="grid size-12 place-items-center rounded-full bg-muted" aria-hidden="true">
              <span class="size-8 rounded-full border border-dashed border-control"></span>
            </span>
            <?= e($concern['label']); ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <div
      class="<?= e($screen_classes); ?> invisible gap-group js-product-quiz-screen"
      role="group"
      aria-labelledby="product-quiz-duration"
      data-screen="duration"
      data-status="Question 2 of 2"
    >
      <h3 class="<?= e($title_classes); ?> js-product-quiz-title" id="product-quiz-duration" tabindex="-1">
        <?= e($product_quiz['questions']['duration']['title']); ?>
      </h3>
      <div class="product-quiz-answers grid flex-1 auto-rows-fr gap-inset">
        <?php foreach ($quiz_durations as $value => $duration): ?>
          <button
            class="<?= e($answer_classes); ?> items-center justify-between gap-item js-product-quiz-answer"
            type="button"
            aria-pressed="false"
            data-value="<?= e($value); ?>"
            data-next="result"
          >
            <?= e($duration['label']); ?>
            <?php component('icon', ['name' => 'chevron-right']); ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <div
      class="<?= e($screen_classes); ?> invisible gap-item noscript:visible js-product-quiz-screen"
      data-screen="result"
      data-status="Your result"
    >
      <div class="product-quiz-replies grid">
        <?php foreach ($product_quiz['replies'] as $key => $reply): ?>
          <div
            class="product-quiz-reply col-start-1 row-start-1 grid content-start gap-tight <?= $key === 'care' ? '' : 'invisible '; ?>js-product-quiz-reply"
            data-reply="<?= e($key); ?>"
          >
            <h3 class="<?= e($title_classes); ?> js-product-quiz-title" tabindex="-1"><?= e($reply['title']); ?></h3>
            <p class="text-pretty"><?= e($reply['text']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="product-quiz-kits grid flex-1">
        <?php foreach ($quiz_kits as $value => $kit): ?>
          <?php $kit_total = array_sum(array_column($kit, 'price')); ?>
          <div
            class="product-quiz-kit col-start-1 row-start-1 flex min-w-0 flex-col gap-item <?= $value === 'care' ? '' : 'invisible '; ?>js-product-quiz-kit"
            data-concern="<?= e($value); ?>"
          >
            <?php if ($kit !== []): ?>
              <?php ob_start(); ?>
              <h4 class="sr-only">Suggested products</h4>
              <ul class="product-quiz-products divide-y divide-border">
                <?php foreach ($kit as $index => $item): ?>
                  <li class="product-quiz-product py-row-y-md first:pt-0 last:pb-0">
                    <a
                      class="group/product flex items-center gap-inset rounded-item outline-ring focus-visible:outline-2 focus-visible:outline-offset-2"
                      href="<?= e(url('product') . '?id=' . rawurlencode($item['id'])); ?>"
                    >
                      <div class="w-12 shrink-0">
                        <?php component('image', [
                          'src'   => asset($quiz_photos[$index % count($quiz_photos)]),
                          'ratio' => 'square',
                        ]); ?>
                      </div>
                      <span class="grid min-w-0 flex-1">
                        <span class="font-medium text-strong underline-offset-4 group-hover/product:underline"><?= e($item['name']); ?></span>
                        <span class="text-xs text-muted"><?= e($item['category']); ?></span>
                      </span>
                      <span class="shrink-0 tabular-nums"><?= e(site_price($item['price'])); ?></span>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
              <?php $kit_list = ob_get_clean(); ?>
              <?php // The button is a placeholder: it does nothing until there is a cart. ?>
              <?php component('frame', [
                'panels'  => [['content' => $kit_list]],
                'footer'  => '<p class="text-base font-medium text-strong tabular-nums">Total ' . e(site_price($kit_total)) . '</p>',
                'actions' => [
                  [
                    'label'   => count($kit) === 1 ? 'Add to Cart' : 'Add All ' . count($kit) . ' to Cart',
                    'variant' => 'secondary',
                  ],
                ],
              ]); ?>
            <?php endif; ?>
            <div class="product-quiz-assessment mt-auto grid gap-related">
              <?php // Placeholder: does nothing until there is an assessment page. ?>
              <?php component('button', ['label' => 'Continue Assessment', 'size' => 'lg', 'class' => 'w-full']); ?>
              <p class="text-center text-xs">
                Free · <?= e($quiz_concerns[$value]['questions_left']); ?>
                <?= empty($quiz_concerns[$value]['skip']) ? 'more questions' : 'questions'; ?> · No commitment
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="product-quiz-footer flex items-center justify-between gap-item text-xs">
        <p>This is not a diagnosis.</p>
        <button
          class="relative cursor-pointer rounded-item font-medium text-strong underline-offset-4 outline-ring after:absolute after:-inset-3.5 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 noscript:hidden js-product-quiz-restart"
          type="button"
        >Start again</button>
      </div>
    </div>
  </div>
</section>
