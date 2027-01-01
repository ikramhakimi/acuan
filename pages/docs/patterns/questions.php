<?php
$questions = [
  [
    'title'   => 'How long does delivery take?',
    'content' => '<p>Two to four days. Stools and other large pieces take up to a week.</p>',
    'open'    => true,
  ],
  [
    'title'   => 'Can I choose the day?',
    'content' => '<p>Yes. Pick a day at checkout, or change it from the link in your shipping email.</p>',
  ],
  [
    'title'   => 'What if something arrives broken?',
    'content' => '<p>Send us a photo within 14 days. We replace the piece and collect the old one for free.</p>',
  ],
  [
    'title'   => 'Can I send a piece back?',
    'content' => '<p>Yes, within 30 days. Print the label from your account and drop the box at any pickup point.</p>',
  ],
  [
    'title'   => 'Do you deliver to other countries?',
    'content' => '<p>We deliver to 28 cities. Delivery outside your country costs $18, with taxes included.</p>',
  ],
];
?>
<?= $pattern_card([
  'title'   => 'Delivery questions',
  // The rows have their own space above and below, so the first and the last one give it back to the card.
  'content' => component_html('accordion', [
    'id'    => 'pattern-questions',
    'items' => $questions,
    'class' => '-my-row-y-md',
  ]),
]); ?>
