<?php
/**
 * Block:     faq
 * Purpose:   Answers the questions that stop someone from buying, and takes the ones that are not listed.
 * Structure: split:  Section > heading and contact beside an accordion.
 *            topics: Section > heading and search, then a menu of topics beside an accordion per topic, no results,
 *                    contact.
 *            open:   Section > heading, a grid with every answer in view, contact.
 *            order:  Section > heading, then a receipt beside an accordion. The open question marks its line.
 *            tabs:   Section > heading, tabs with an accordion per topic, contact. All in one narrow column.
 *            photo:  Section > picture with the contact on it, beside the heading and a plain accordion.
 *            help:   Section > dark panel with the search, then cards of topics and popular questions. A topic opens in
 *                    their place, with a way back.
 *            journey: Section > heading, then a list of stages on a line, each with its own accordion.
 *            hotspot: Section > picture with numbered pins beside an accordion. The open question marks its pin.
 *            finder: Section > heading and contact beside a panel that asks two questions and ends with what to do.
 *            All views end with the dialog to ask a question.
 * Data:      $view, $topics, $questions, $featured and $contact. Answers are plain text. Every question has a slug,
 *            which makes its link: #faq-<slug>. related lists slugs, and only those in the same view show. short is the
 *            answer in a few words, for the open view. keywords are other words people use, for the search and the
 *            suggestions. The order view has its own questions, in $order_questions. line names the line of the
 *            receipt. The help, journey, hotspot and finder views have data of their own, each under a comment.
 *            Delete what you do not use.
 * Layout:    The page needs the toast component once, to confirm a copied link.
 * Places:    The help and finder views show one place at a time. Each place has its own link, so the Back button of the
 *            browser works. Without JavaScript all places show, and the links go to them.
 * Behavior:  faq.js, beside this file, runs the search, links to a question, feedback, the marked line and the form.
 *            Load it in scripts/app.js. Nothing is sent or saved. In a real project, send the question to your server.
 */

// split, topics, open, order, tabs, photo, help, journey, hotspot or finder.
$view = $view ?? 'split';

// Sample content. Replace it with your own questions and details.
$topics    = [
  'delivery' => 'Delivery',
  'returns'  => 'Returns',
  'orders'   => 'Orders',
  'products' => 'Products',
];
$questions = [
  'delivery-time'   => [
    'topic'    => 'delivery',
    'title'    => 'How long does delivery take?',
    'keywords' => 'shipping ship arrive',
    'short'    => '2 to 4 days',
    'answer'   => 'Two to four days. Stools and other large pieces take up to a week.',
    'related'  => ['delivery-day', 'delivery-cost'],
  ],
  'delivery-cost'   => [
    'topic'    => 'delivery',
    'title'    => 'How much is delivery?',
    'keywords' => 'shipping cost price fee',
    'short'    => '$6, or free',
    'answer'   => 'Delivery costs $6 for any number of pieces. It is free when your order is over $200.',
    'related'  => ['delivery-abroad'],
  ],
  'delivery-day'    => [
    'topic'  => 'delivery',
    'title'  => 'Can I choose the day?',
    'answer' => 'Yes. Pick a day at checkout, or change it from the link in your shipping email.',
  ],
  'delivery-abroad' => [
    'topic'    => 'delivery',
    'title'    => 'Do you deliver to other countries?',
    'keywords' => 'international overseas shipping',
    'answer'   => 'Yes, to 12 countries. Delivery abroad costs $18, with taxes included, and takes up to ten days.',
    'related'  => ['delivery-time'],
  ],
  'return-window'   => [
    'topic'    => 'returns',
    'title'    => 'Can I send a piece back?',
    'keywords' => 'return exchange',
    'short'    => 'Within 30 days',
    'answer'   => 'Yes, within 30 days. Print the label from your account and drop the box at any pickup point.',
    'related'  => ['refund-time', 'return-sale'],
  ],
  'refund-time'     => [
    'topic'    => 'returns',
    'title'    => 'When do I get my money back?',
    'keywords' => 'refund',
    'short'    => 'In 5 days',
    'answer'   => 'Five days after your box reaches us. The refund goes to the card you paid with.',
    'related'  => ['return-window'],
  ],
  'return-broken'   => [
    'topic'    => 'returns',
    'title'    => 'What if something arrives broken?',
    'keywords' => 'damaged cracked faulty',
    'short'    => 'We replace it',
    'answer'   => 'Send us a photo within 14 days. We replace the piece and collect the old one for free.',
    'related'  => ['warranty'],
  ],
  'return-sale'     => [
    'topic'   => 'returns',
    'title'   => 'Can I return something from the sale?',
    'answer'  => 'Yes. Sale pieces have the same 30 days, and you get back the price you paid.',
    'related' => ['return-window'],
  ],
  'change-order'    => [
    'topic'    => 'orders',
    'title'    => 'Can I change my order after I pay?',
    'keywords' => 'cancel edit',
    'answer'   => 'Yes, in the first hour. Open the order in your account to change the address, color or size. '
      . 'After that we start packing.',
  ],
  'payment-methods' => [
    'topic'    => 'orders',
    'title'    => 'How can I pay?',
    'keywords' => 'payment credit card',
    'answer'   => 'With Visa, Mastercard, American Express, PayPal or Google Pay. We charge you when you place the order.',
  ],
  'discount-code'   => [
    'topic'    => 'orders',
    'title'    => 'Why does my discount code not work?',
    'keywords' => 'promo voucher coupon',
    'answer'   => 'Each code works once, and only until the date in your email. You can use one code per order.',
  ],
  'lamp-bulb'       => [
    'topic'  => 'products',
    'title'  => 'Do the lamps come with a bulb?',
    'answer' => 'Yes, a warm white LED bulb is in the box. Any E27 bulb up to 40 W fits when you need a new one.',
  ],
  'dishwasher'      => [
    'topic'  => 'products',
    'title'  => 'Can the mugs go in the dishwasher?',
    'answer' => 'Yes, and in the microwave too. Wash vases by hand, because their glaze is softer.',
  ],
  'warranty'        => [
    'topic'    => 'products',
    'title'    => 'Is there a warranty?',
    'keywords' => 'guarantee repair',
    'short'    => '2 years',
    'answer'   => 'Yes, two years on every piece. It covers faults in the material and the work, but not drops or stains.',
    'related'  => ['return-broken'],
  ],
];
// The questions of the split and open views, in order.
$featured  = ['delivery-time', 'delivery-cost', 'return-window', 'refund-time', 'return-broken', 'warranty'];
$contact   = [
  'name'   => 'Maya Sulaiman',
  'avatar' => asset('images/avatars/female-06.webp'),
  'title'  => 'Is your question not here?',
  'text'   => 'Maya from our shop replies within one working day.',
  'reply'  => 'We reply by email within one working day.',
  'email'  => 'hello@example.com',
];
$headings  = [
  'split'   => ['Questions before you buy', 'What people ask us most about delivery, returns and the things we make.'],
  'topics'  => ['How can we help?', 'Search all answers, or start with a topic.'],
  'open'    => ['The short answers', 'Six things to know before you order.'],
  'order'   => ['Your receipt, explained', 'Open a question to see which line it is about.'],
  'tabs'    => ['Good to know', 'Choose a topic, then open a question.'],
  'photo'   => ['Before it comes home', 'Delivery, returns and the years after that.'],
  'help'    => ['Help center', 'Search all answers, or choose a topic.'],
  'journey' => ['From our shop to your shelf', 'What people ask at each step, in the order it happens.'],
  'hotspot' => ['A closer look at the lamp', 'Press a number on the picture to read about that part.'],
  'finder'  => ['What can we fix for you?', 'Two quick questions, and you know what to do next.'],
];

// Only in the order view. Work out the amounts on the server.
$order = [
  'store'    => 'Northside Home',
  'number'   => '1284',
  'date'     => '18 December 2026, 14:20',
  'code'     => 'WELCOME10',
  'payment'  => 'Visa ending in 4242',
  'delivery' => '22 to 24 December',
  'items'    => [
    ['name' => 'Dome Table Lamp', 'detail' => '32 cm, quantity 1', 'price' => 84, 'picture' => 'dome-table-lamp'],
    ['name' => 'Everyday Mug', 'detail' => 'White, quantity 2', 'price' => 36, 'picture' => 'straight-sided-mug'],
    [
      'name'      => 'Rounded Vase',
      'detail'    => 'Sand stoneware, quantity 1',
      'price'     => 30,
      'old_price' => 38,
      'picture'   => 'rounded-vase',
      'line'      => 'sale',
    ],
  ],
];

$money         = fn (float $amount): string => ($amount < 0 ? '−' : '') . '$' . number_format(abs($amount), 2);
$subtotal      = array_sum(array_column($order['items'], 'price'));
$discount      = round($subtotal * 0.1, 2);
$discounted    = $subtotal - $discount;
$delivery_fee  = 6;
$free_delivery = 200;
$tax           = round($discounted * 0.06, 2);
$total         = $discounted + $delivery_fee + $tax;

// Line => [label, value]. A line without a question has no number.
$receipt_lines   = [
  'subtotal' => ['Subtotal', $money($subtotal)],
  'discount' => ['Discount, code ' . $order['code'], $money(-$discount)],
  'delivery' => ['Delivery', $money($delivery_fee)],
  'tax'      => ['Tax (6%)', $money($tax)],
  'total'    => ['Total paid', $money($total)],
];
$delivery_lines  = [
  'payment' => ['Paid with', $order['payment']],
  'arrives' => ['Arrives', $order['delivery']],
];
$order_questions = [
  'order-sale'     => [
    'line'   => 'sale',
    'title'  => 'Why is one price crossed out?',
    'answer' => 'The Rounded Vase was on sale. It was $38.00, and you paid $30.00. Your code came off after that.',
  ],
  'order-discount' => [
    'line'   => 'discount',
    'title'  => 'What did my code take off?',
    'answer' => $order['code'] . ' takes 10% off the products, so ' . $money($discount) . ' off ' . $money($subtotal)
      . '. It does not change the price of delivery.',
  ],
  'order-delivery' => [
    'line'   => 'delivery',
    'title'  => 'Why was delivery not free?',
    'answer' => 'Delivery is free for orders over ' . $money($free_delivery) . ' after discounts. Yours came to '
      . $money($discounted) . '.',
  ],
  'order-tax'      => [
    'line'   => 'tax',
    'title'  => 'How do you work out the tax?',
    'answer' => 'Tax is 6% of what you paid for the products: ' . $money($discounted) . ' after the discount. There is no '
      . 'tax on delivery.',
  ],
  'order-charge'   => [
    'line'   => 'total',
    'title'  => 'When do you charge my card?',
    'answer' => 'We charged ' . $money($total) . ' when you placed the order. Your bank shows it as ' . $order['store']
      . ' within two days.',
  ],
  'order-arrives'  => [
    'line'   => 'arrives',
    'title'  => 'What if I am not home?',
    'answer' => 'The driver tries again the next day. You can also choose a neighbor or a pickup point from the link in '
      . 'your shipping email.',
  ],
];

// Only in the help view. Topic => [icon, description].
$topic_cards = [
  'delivery' => ['truck', 'Times, prices and where we deliver'],
  'returns'  => ['undo-2', 'Send something back, or get it replaced'],
  'orders'   => ['credit-card', 'Payment, codes and changes'],
  'products' => ['package', 'Bulbs, care and the warranty'],
];

// Only in the journey view. The questions are slugs of $questions.
$stages = [
  [
    'title'     => 'Before you order',
    'time'      => 'Take all the time you need',
    'icon'      => 'shopping-bag',
    'questions' => ['lamp-bulb', 'payment-methods', 'discount-code'],
  ],
  [
    'title'     => 'On its way',
    'time'      => '2 to 4 days',
    'icon'      => 'truck',
    'questions' => ['change-order', 'delivery-time', 'delivery-day'],
  ],
  [
    'title'     => 'At your home',
    'time'      => 'The first 30 days',
    'icon'      => 'house',
    'questions' => ['return-broken', 'return-window', 'refund-time'],
  ],
  [
    'title'     => 'Years later',
    'time'      => 'Up to 2 years, and after',
    'icon'      => 'shield-check',
    'questions' => ['warranty', 'dishwasher'],
  ],
];

// Only in the hotspot view. pin is the place on the picture, in percent from the left and the top.
$product           = [
  'name'  => 'Dome Table Lamp',
  'image' => asset('samples/homeware/dome-table-lamp-three-quarter.webp'),
  'alt'   => 'White table lamp with a dome shade on a round base',
];
$product_questions = [
  'lamp-clean'  => [
    'pin'    => [36, 26],
    'title'  => 'How do I clean the shade?',
    'answer' => 'Switch the lamp off and let it cool. Wipe the shade with a soft, damp cloth, without soap.',
  ],
  'lamp-light'  => [
    'pin'    => [50, 41],
    'title'  => 'Which bulb does it take?',
    'answer' => 'Any E27 bulb up to 40 W. A warm white LED bulb is in the box, so it works on the first evening.',
  ],
  'lamp-dimmer' => [
    'pin'    => [53, 52],
    'title'  => 'Can I dim the light?',
    'answer' => 'Yes. Turn the ring on the neck for more or less light. Use a bulb that says it can be dimmed.',
  ],
  'lamp-stable' => [
    'pin'    => [57, 68],
    'title'  => 'Does it fall over easily?',
    'answer' => 'No. The base is solid stoneware and weighs 2 kg, so it stays in place when a child or cat bumps into it.',
  ],
  'lamp-cable'  => [
    'pin'    => [33, 76],
    'title'  => 'How long is the cable?',
    'answer' => 'Two meters, in a light gray fabric. It leaves the base at the back, 1 cm above the table.',
  ],
];

// Only in the finder view. An option leads to a step or a result by its name. from is the option that led there, and
// builds the trail above it. In a result, an action without href opens the form.
$finder_steps   = [
  'start'  => [
    'title'   => 'What happened?',
    'options' => [
      'broken' => ['Something is broken', 'It arrived damaged, or stopped working', 'triangle-alert'],
      'late'   => ['My order is not here', 'It is late, or you cannot find it', 'truck'],
      'return' => ['I want to send something back', 'It does not fit, or you changed your mind', 'undo-2'],
      'change' => ['I want to change my order', 'Another address, color or size', 'pencil'],
    ],
  ],
  'broken' => [
    'title'   => 'When did it arrive?',
    'options' => [
      'replace'  => ['In the last 14 days'],
      'warranty' => ['14 days to 2 years ago'],
      'repair'   => ['More than 2 years ago'],
    ],
  ],
  'late'   => [
    'title'   => 'When did you order?',
    'options' => [
      'wait'  => ['In the last 4 days'],
      'large' => ['5 to 7 days ago'],
      'trace' => ['More than a week ago'],
    ],
  ],
  'return' => [
    'title'   => 'When did it arrive?',
    'options' => [
      'send-back' => ['In the last 30 days'],
      'too-late'  => ['More than 30 days ago'],
    ],
  ],
  'change' => [
    'title'   => 'When did you pay?',
    'options' => [
      'edit'   => ['Less than an hour ago'],
      'packed' => ['More than an hour ago'],
    ],
  ],
];
$finder_results = [
  'replace'   => [
    'title'   => 'We replace it for free',
    'steps'   => ['Take a photo of the damage.', 'Send it to us with your order number.', 'We bring a new one and collect the old one.'],
    'actions' => [['label' => 'Send a Photo', 'href' => 'mailto:hello@example.com']],
  ],
  'warranty'  => [
    'title'   => 'Your warranty may cover it',
    'text'    => 'It covers faults in the material and the work for two years, but not drops or stains.',
    'steps'   => ['Find your order number, on the receipt or in your email.', 'Tell us what stopped working, and since when.'],
    'actions' => [['label' => 'Ask About the Warranty']],
  ],
  'repair'    => [
    'title'   => 'We can often repair it',
    'text'    => 'The warranty has ended, but we keep spare parts. Tell us what is broken, and we send you a price first.',
    'actions' => [['label' => 'Ask for a Price']],
  ],
  'wait'      => [
    'title'   => 'It is still on time',
    'text'    => 'Delivery takes two to four days. The link in your shipping email shows where your parcel is.',
    'actions' => [['label' => 'Track Parcel', 'href' => '#faq']],
  ],
  'large'     => [
    'title'   => 'Large pieces take up to a week',
    'text'    => 'Stools and tables travel on their own van. If you ordered something small, ask us to look for it.',
    'actions' => [
      ['label' => 'Track Parcel', 'href' => '#faq'],
      ['label' => 'Ask Us to Look', 'variant' => 'secondary'],
    ],
  ],
  'trace'     => [
    'title'   => 'We look for your parcel',
    'text'    => 'That is too long. Send us your order number, and we call the driver. If it is lost, we send a new one.',
    'actions' => [['label' => 'Ask Us to Look']],
  ],
  'send-back' => [
    'title'   => 'You can send it back',
    'steps'   => [
      'Print the label from your account.',
      'Put the piece in its box, and the label on top.',
      'Drop it at any pickup point. You get your money back five days after it reaches us.',
    ],
    'actions' => [['label' => 'Print the Label', 'href' => '#faq']],
  ],
  'too-late'  => [
    'title'   => 'The 30 days are over',
    'text'    => 'We cannot give you your money back. If something is wrong with the piece, the warranty may still help.',
    'actions' => [['label' => 'Check the Warranty', 'href' => '#faq-find-broken', 'variant' => 'secondary']],
  ],
  'edit'      => [
    'title'   => 'You can still change it',
    'steps'   => ['Open the order in your account.', 'Change the address, color or size.', 'Save. We send you a new receipt.'],
    'actions' => [['label' => 'Open My Order', 'href' => '#faq']],
  ],
  'packed'    => [
    'title'   => 'We are already packing it',
    'text'    => 'We cannot change it now. When it arrives, you have 30 days to send it back.',
    'actions' => [['label' => 'See How to Send It Back', 'href' => '#faq-find-send-back', 'variant' => 'secondary']],
  ],
];

$is_split  = $view === 'split';
$is_topics = $view === 'topics';
$is_open   = $view === 'open';
$is_order  = $view === 'order';
$is_photo  = $view === 'photo';
$is_help   = $view === 'help';
$is_finder = $view === 'finder';

[$title, $description] = $headings[$view];
$featured_questions    = array_replace(array_flip($featured), array_intersect_key($questions, array_flip($featured)));
// Views that do not show the featured questions.
$view_questions        = [
  'order'   => $order_questions,
  'topics'  => $questions,
  'tabs'    => $questions,
  'help'    => $questions,
  'journey' => array_intersect_key($questions, array_flip(array_merge(...array_column($stages, 'questions')))),
  'hotspot' => $product_questions,
];
$shown                 = $view_questions[$view] ?? $featured_questions;
$question_count        = count($shown);
// Line => number of its question, and the slug.
$line_questions        = [];

foreach (array_keys($order_questions) as $index => $slug) {
  $line_questions[$order_questions[$slug]['line']] = ['number' => $index + 1, 'slug' => $slug];
}

// The option that leads to each step or result of the finder: name => [step it is in, label].
$finder_from = [];

foreach ($finder_steps as $step_name => $step) {
  foreach ($step['options'] as $option_name => $option) {
    $finder_from[$option_name] = [$step_name, $option[0]];
  }
}

$ask_attributes = ['aria-haspopup' => 'dialog', 'data-dialog' => 'faq-ask'];
$marker_classes = 'grid size-6 shrink-0 place-items-center rounded-full border text-sm font-medium tabular-nums';
$line_classes   = class_names(
  'faq-line group/line -mx-related flex items-center gap-inset rounded-control px-related py-1.5',
  'transition-colors duration-normal ease-move data-active:bg-primary-subtle motion-reduce:transition-none js-faq-line'
);

// The sides of the accordion line up with the heading, and its text is as large as the text around it.
// The details get a margin, so a link to one does not put it against the edge or under the menu of topics.
$accordion_classes = class_names(
  'faq-list [&_.accordion-item]:scroll-mt-20 [&_.accordion-item]:scroll-mb-group lg:[&_.accordion-item]:scroll-mt-group',
  '[&_.accordion-trigger]:py-row-y-lg'
);

// Hides every place but the one that shows, before the script runs. Without JavaScript all of them stay.
$place_classes  = '[@media(scripting:enabled)]:not-data-shown:hidden js-faq-place';
// A card or row that is one link.
$choice_classes = class_names(
  'rounded-container-lg border border-border bg-surface text-left outline-ring transition-colors duration-fast',
  'hover:bg-hover focus-visible:outline-2 focus-visible:outline-offset-2 active:bg-pressed motion-reduce:transition-none'
);
?>
<?php // The link to a question points at its answer. faq.js opens the question around it. ?>
<?php $render_answer = function (string $slug, array $question) use ($shown, $ask_attributes, $receipt_lines, $delivery_lines, $order, $money): string { ?>
  <?php $related = array_intersect_key($shown, array_flip($question['related'] ?? [])); ?>
  <?php ob_start(); ?>
  <div class="faq-answer grid gap-item js-faq-answer" id="faq-<?= e($slug); ?>"<?= attributes(['data-keywords' => $question['keywords'] ?? '']); ?>>
    <?php if (isset($question['line'])): ?>
      <?php // On a small screen the receipt is out of view, so the answer repeats its line. ?>
      <?php $item = array_column($order['items'], null, 'line')[$question['line']] ?? null; ?>
      <?php [$label, $value] = $item !== null
        ? [$item['name'], $money($item['price'])]
        : ($receipt_lines + $delivery_lines)[$question['line']]; ?>
      <p class="faq-answer-line flex justify-between gap-item rounded-control bg-primary-subtle p-inset text-strong tabular-nums lg:hidden">
        <span class="faq-answer-line-label min-w-0"><?= e($label); ?></span>
        <span class="faq-answer-line-value shrink-0 font-medium"><?= e($value); ?></span>
      </p>
    <?php endif; ?>
    <p class="faq-answer-text max-w-reading js-faq-text"><?= e($question['answer']); ?></p>
    <?php if ($related !== []): ?>
      <div class="faq-related grid gap-tight">
        <p class="faq-related-title text-label text-strong">Related questions</p>
        <ul class="faq-related-list grid justify-items-start gap-tight" role="list">
          <?php foreach ($related as $related_slug => $related_question): ?>
            <li class="faq-related-item">
              <?php component('link', [
                'label' => $related_question['title'],
                'href'  => '#faq-' . $related_slug,
                'class' => 'faq-related-link inline-block pointer-coarse:py-row-y-sm',
              ]); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <div class="faq-answer-footer flex flex-wrap items-center justify-between gap-related">
      <?php // Without icons on a phone, so the row fits beside the button to copy. ?>
      <div class="faq-feedback js-faq-feedback" role="group" aria-label="Feedback on this answer">
        <div class="faq-feedback-question flex flex-wrap items-center gap-tight js-faq-feedback-question">
          <p class="faq-feedback-label mr-tight text-muted">Did this help?</p>
          <?php component('button', [
            'label'   => 'Yes',
            'icon'    => 'thumbs-up',
            'variant' => 'ghost',
            'size'    => 'sm',
            'class'   => 'faq-feedback-yes max-sm:[&_svg]:hidden js-faq-feedback-yes',
          ]); ?>
          <?php component('button', [
            'label'   => 'No',
            'icon'    => 'thumbs-down',
            'variant' => 'ghost',
            'size'    => 'sm',
            'class'   => 'faq-feedback-no max-sm:[&_svg]:hidden js-faq-feedback-no',
          ]); ?>
        </div>
        <p class="faq-feedback-thanks rounded-item text-strong outline-ring focus-visible:outline-2 js-faq-feedback-thanks" tabindex="-1" hidden>
          Thank you. Good to know.
        </p>
        <div class="faq-feedback-sorry flex flex-wrap items-center gap-related rounded-item outline-ring focus-visible:outline-2 js-faq-feedback-sorry" tabindex="-1" hidden>
          <p class="faq-feedback-sorry-text text-strong">Sorry about that. We can answer you ourselves.</p>
          <?php component('button', [
            'label'      => 'Ask a Question',
            'variant'    => 'secondary',
            'size'       => 'sm',
            'class'      => 'faq-feedback-ask js-dialog-open',
            'attributes' => $ask_attributes,
          ]); ?>
        </div>
      </div>
      <?php // The label does not fit on a phone. Only one of the two buttons shows. The margins line the text up. ?>
      <?php component('button', [
        'label'      => 'Copy Link',
        'icon'       => 'link',
        'variant'    => 'ghost',
        'size'       => 'sm',
        'class'      => 'faq-copy -mr-control-x-sm max-sm:hidden js-faq-copy',
        'attributes' => ['aria-label' => 'Copy Link to ' . $question['title']],
      ]); ?>
      <?php component('button', [
        'label'     => 'Copy Link to ' . $question['title'],
        'icon'      => 'link',
        'icon_only' => true,
        'variant'   => 'ghost',
        'size'      => 'sm',
        'class'     => 'faq-copy -mr-1.5 sm:hidden js-faq-copy',
      ]); ?>
    </div>
  </div>
  <?php return ob_get_clean(); ?>
<?php }; ?>

<?php $render_questions = function (string $id, array $list, array $props = [], bool $starts_open = true) use ($render_answer, $accordion_classes, $marker_classes): void {
  $items = [];

  foreach ($list as $slug => $question) {
    $number  = isset($question['line']) || isset($question['pin']) ? count($items) + 1 : 0;
    $items[] = [
      'title'   => $question['title'],
      'start'   => $number > 0
        ? '<span class="faq-question-number border-border bg-surface ' . $marker_classes . '" aria-hidden="true">' . $number . '</span>'
        : '',
      'content' => $render_answer($slug, $question),
      'open'    => $items === [] && $starts_open && empty($props['multiple']),
    ];
  }

  component('accordion', ['id' => $id, 'items' => $items, 'class' => $accordion_classes] + $props);
}; ?>

<?php // The number links a line of the receipt to its question. Lines without one keep the space, so amounts line up. ?>
<?php $render_marker = function (string $line) use ($line_questions, $order_questions, $marker_classes): void { ?>
  <?php $question = $line_questions[$line] ?? null; ?>
  <?php if ($question === null): ?>
    <span class="faq-line-space w-6 shrink-0"></span>
    <?php return; ?>
  <?php endif; ?>
  <a
    class="<?= e(class_names(
      'faq-line-number relative border-field bg-surface text-strong outline-ring hover:border-primary focus-visible:outline-2 focus-visible:outline-offset-2',
      'group-data-active/line:border-primary group-data-active/line:bg-primary group-data-active/line:text-on-primary',
      'pointer-coarse:after:absolute pointer-coarse:after:-inset-x-2.5 pointer-coarse:after:-inset-y-1.5',
      $marker_classes
    )); ?>"
    href="#faq-<?= e($question['slug']); ?>"
    aria-label="Question <?= e($question['number'] . ': ' . $order_questions[$question['slug']]['title']); ?>"
  ><?= e($question['number']); ?></a>
<?php }; ?>

<?php // The first question starts open, so its line starts marked. ?>
<?php $line_attributes = fn (string $line): string => attributes([
  'data-question' => isset($line_questions[$line]) ? 'faq-' . $line_questions[$line]['slug'] : '',
  'data-active'   => ($line_questions[$line]['number'] ?? 0) === 1,
]); ?>

<?php ob_start(); ?>
<div class="<?= e(class_names(
  'faq-header grid max-w-reading content-start gap-related',
  $view === 'tabs' || $is_help ? 'mx-auto justify-items-center text-center' : ''
)); ?>">
  <h2 class="<?= e(class_names(
    'faq-title text-public-title text-balance sm:text-5xl sm:font-semibold',
    $is_help ? 'text-on-ink' : 'text-strong'
  )); ?>" id="faq-title"><?= e($title); ?></h2>
  <p class="<?= e(class_names('faq-description text-lg text-pretty', $is_help ? 'text-on-ink-body' : '')); ?>"><?= e($description); ?></p>
</div>
<?php $header_html = ob_get_clean(); ?>

<?php // Beside the heading it is a column. Under the questions it is a card with the buttons at the end. ?>
<?php ob_start(); ?>
<div class="<?= e(class_names(
  'faq-contact grid gap-item rounded-container-lg border border-border bg-surface p-container-md',
  $is_split || $is_finder || $is_photo ? 'max-w-narrow' : ($view === 'hotspot' ? '' : 'sm:flex sm:items-center sm:justify-between lg:p-container-lg')
)); ?>">
  <div class="faq-contact-person flex min-w-0 items-center gap-inset">
    <?php component('avatar', [
      'name'       => $contact['name'],
      'src'        => $contact['avatar'],
      'size'       => 'lg',
      'decorative' => true,
      'class'      => 'faq-contact-avatar shrink-0',
    ]); ?>
    <div class="faq-contact-text grid min-w-0 gap-tight">
      <h3 class="faq-contact-title text-card-title text-strong"><?= e($contact['title']); ?></h3>
      <p class="faq-contact-description"><?= e($contact['text']); ?></p>
    </div>
  </div>
  <div class="faq-contact-actions flex shrink-0 flex-wrap gap-related">
    <?php component('button', [
      'label'      => 'Ask a Question',
      'class'      => 'faq-contact-ask js-dialog-open',
      'attributes' => $ask_attributes,
    ]); ?>
    <?php component('button', [
      'label'   => 'Send Email',
      'icon'    => 'mail',
      'variant' => 'secondary',
      'href'    => 'mailto:' . $contact['email'],
      'class'   => 'faq-contact-email',
    ]); ?>
  </div>
</div>
<?php $contact_html = ob_get_clean(); ?>

<?php // In the topics and help views. ?>
<?php ob_start(); ?>
<form class="faq-search grid gap-related js-faq-search" role="search" aria-label="Questions">
  <?php component('input-group', [
    'label'      => 'Search the questions',
    'name'       => 'faq_search',
    'type'       => 'search',
    'start'      => [['icon' => 'search']],
    'class'      => $is_help ? '[&_.field-label]:text-on-ink' : '',
    'attributes' => ['placeholder' => 'Refund, bulb, card', 'autocomplete' => 'off', 'enterkeyhint' => 'search'],
  ]); ?>
  <?php // Read out after a pause in typing, from the status below. ?>
  <p class="<?= e(class_names(
    'faq-count text-hint tabular-nums js-faq-count',
    $is_help ? 'text-on-ink-muted' : 'text-muted'
  )); ?>"><?= e($question_count); ?> questions</p>
  <p class="faq-status sr-only js-faq-status" role="status"></p>
</form>
<?php $search_html = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="faq-empty mt-section js-faq-empty" hidden>
  <?php component('empty', [
    'icon'        => 'search',
    'title'       => 'No answer to that yet',
    'description' => 'Try another word, or send us your question.',
    'variant'     => 'outline',
    'actions'     => [
      [
        'label'      => 'Ask This Question',
        'class'      => 'faq-empty-ask js-dialog-open js-faq-ask-search',
        'attributes' => $ask_attributes,
      ],
      ['label' => 'Clear Search', 'variant' => 'secondary', 'class' => 'faq-empty-clear js-faq-clear'],
    ],
  ]); ?>
</div>
<?php $empty_html = ob_get_clean(); ?>

<?php $get_topic_questions = fn (string $topic): array => array_filter($questions, fn ($question) => $question['topic'] === $topic); ?>

<?php // The choices so far, above a step or result of the finder. Each goes back to where it was made. ?>
<?php $render_trail = function (string $name) use ($finder_from, $finder_steps): void { ?>
  <?php
  $trail = [];

  while (isset($finder_from[$name])) {
    [$step_name, $label] = $finder_from[$name];
    array_unshift($trail, ['step' => $step_name, 'label' => $label]);
    $name = $step_name;
  }
  ?>
  <ul class="faq-trail divide-y divide-border border-b border-border" role="list">
    <?php foreach ($trail as $choice): ?>
      <li class="faq-trail-item flex items-center justify-between gap-item py-row-y-md first:pt-0">
        <p class="faq-trail-text grid min-w-0 gap-tight">
          <span class="faq-trail-question text-hint text-muted"><?= e($finder_steps[$choice['step']]['title']); ?></span>
          <span class="faq-trail-answer font-medium text-strong"><?= e($choice['label']); ?></span>
        </p>
        <?php component('link', [
          'label'      => 'Change',
          'href'       => '#faq-find-' . $choice['step'],
          'class'      => 'faq-trail-change shrink-0 pointer-coarse:py-row-y-sm',
          'attributes' => ['aria-label' => 'Change: ' . $finder_steps[$choice['step']]['title']],
        ]); ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php }; ?>

<section class="faq mx-auto w-full max-w-page px-gutter py-page-y text-base text-body group/faq js-faq" id="faq" aria-labelledby="faq-title">
  <?php if ($is_split): ?>
    <?php // On a small screen the contact comes after the questions. ?>
    <div class="faq-layout grid gap-section lg:grid-cols-12 lg:grid-rows-[auto_1fr] lg:gap-x-gutter-lg lg:gap-y-group">
      <div class="faq-intro lg:col-span-5"><?= $header_html; ?></div>
      <div class="faq-questions min-w-0 lg:col-span-7 lg:col-start-6 lg:row-span-2 lg:row-start-1">
        <?php $render_questions('faq-list', $shown, ['variant' => 'bordered']); ?>
      </div>
      <div class="faq-aside lg:col-span-5"><?= $contact_html; ?></div>
    </div>

  <?php elseif ($is_topics): ?>
    <div class="faq-top grid items-end gap-group lg:grid-cols-12">
      <div class="faq-intro lg:col-span-7"><?= $header_html; ?></div>
      <div class="faq-search-area lg:col-span-5"><?= $search_html; ?></div>
    </div>
    <?php // Not a grid on a small screen, so the menu can stay in view next to all topics. Give it the color of your page. ?>
    <div class="faq-layout mt-section lg:grid lg:grid-cols-12 lg:items-start lg:gap-x-gutter-lg js-faq-results">
      <nav
        class="faq-menu sticky top-0 z-sticky -mx-gutter overflow-x-auto border-b border-border bg-muted px-gutter [scrollbar-width:none] lg:top-group lg:col-span-3 lg:mx-0 lg:overflow-visible lg:border-b-0 lg:bg-transparent lg:px-0 js-faq-menu"
        aria-label="Topics"
      >
        <ul class="faq-menu-list -mx-row-x flex lg:mx-0 lg:grid lg:border-l lg:border-border" role="list">
          <?php foreach ($topics as $topic => $topic_title): ?>
            <li class="faq-menu-item lg:-ml-px">
              <a
                class="<?= e(class_names(
                  'faq-menu-link flex h-control-lg items-center gap-related border-b-2 border-transparent px-row-x text-label whitespace-nowrap',
                  'text-body hover:text-strong aria-[current=true]:border-inverse aria-[current=true]:text-strong',
                  'lg:h-control-md lg:justify-between lg:rounded-r-control lg:border-b-0 lg:border-l-2 lg:hover:bg-hover',
                  'outline-ring focus-visible:outline-2 focus-visible:-outline-offset-2 js-faq-menu-link'
                )); ?>"
                href="#faq-topic-<?= e($topic); ?>"
                <?= attributes(['aria-current' => $topic === array_key_first($topics) ? 'true' : '']); ?>
              >
                <?= e($topic_title); ?>
                <span class="faq-menu-count font-normal text-muted tabular-nums">
                  <span class="faq-menu-count-value js-faq-menu-count"><?= e(count($get_topic_questions($topic))); ?></span>
                </span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="faq-topics grid min-w-0 gap-section max-lg:mt-group lg:col-span-9">
        <?php foreach ($topics as $topic => $topic_title): ?>
          <section class="faq-topic grid scroll-mt-20 gap-related lg:scroll-mt-group js-faq-topic" id="faq-topic-<?= e($topic); ?>" aria-labelledby="faq-topic-<?= e($topic); ?>-title">
            <h3 class="faq-topic-title text-section-title text-strong" id="faq-topic-<?= e($topic); ?>-title"><?= e($topic_title); ?></h3>
            <?php // Several can be open, because the search opens every answer that has a match. ?>
            <?php $render_questions(
              'faq-list-' . $topic,
              $get_topic_questions($topic),
              ['heading_level' => 4, 'multiple' => true, 'variant' => 'bordered']
            ); ?>
          </section>
        <?php endforeach; ?>
      </div>
    </div>
    <?= $empty_html; ?>
    <div class="faq-aside mt-section"><?= $contact_html; ?></div>

  <?php elseif ($is_open): ?>
    <?= $header_html; ?>
    <?php // The gaps show the color behind them, so the cells share one line in any number of columns. ?>
    <div class="faq-grid mt-section grid gap-px overflow-hidden rounded-container-lg border border-border bg-border sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($shown as $slug => $question): ?>
        <article class="faq-cell grid scroll-my-group content-start gap-related bg-surface p-container-lg" id="faq-<?= e($slug); ?>">
          <h3 class="faq-cell-question text-label"><?= e($question['title']); ?></h3>
          <p class="faq-cell-short text-page-title text-balance text-strong"><?= e($question['short']); ?></p>
          <p class="faq-cell-answer leading-content"><?= e($question['answer']); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="faq-aside mt-group"><?= $contact_html; ?></div>

  <?php elseif ($view === 'tabs'): ?>
    <div class="faq-narrow mx-auto grid max-w-reading gap-group">
      <?= $header_html; ?>
      <?php
      $tabs = [];

      foreach ($topics as $topic => $topic_title) {
        ob_start();
        $render_questions('faq-list-' . $topic, $get_topic_questions($topic), ['variant' => 'bordered']);
        $tabs[] = ['label' => $topic_title, 'content' => '<div class="faq-tab pt-group">' . ob_get_clean() . '</div>'];
      }

      component('tabs', [
        'id'    => 'faq-tabs',
        'label' => 'Topics',
        'tabs'  => $tabs,
        'class' => 'faq-tabs mt-item [&_.tabs-tab]:flex-1',
      ]);
      ?>
      <div class="faq-aside"><?= $contact_html; ?></div>
    </div>

  <?php elseif ($is_photo): ?>
    <?php // On a small screen the picture and the contact come after the questions. ?>
    <div class="faq-layout grid gap-section lg:grid-cols-12 lg:gap-x-gutter-lg">
      <div class="faq-content grid min-w-0 content-start gap-group lg:col-span-7 lg:col-start-6 lg:row-start-1 lg:py-section">
        <?= $header_html; ?>
        <?php $render_questions('faq-list', $shown); ?>
      </div>
      <div class="faq-photo relative flex min-h-[34rem] items-end overflow-hidden rounded-container-lg bg-media p-item lg:col-span-5 lg:row-start-1">
        <img
          class="faq-photo-image absolute inset-x-0 top-0 h-[calc(100%-8rem)] w-full object-cover"
          src="<?= e(asset('samples/homeware/dome-table-lamp-three-quarter-clay.webp')); ?>"
          width="1200"
          height="1200"
          alt="Clay-colored table lamp with a dome shade"
          loading="lazy"
        >
        <div class="faq-aside relative w-full [&_.faq-contact]:max-w-none"><?= $contact_html; ?></div>
      </div>
    </div>

  <?php elseif ($is_help): ?>
    <?php ob_start(); ?>
    <?= $header_html; ?>
    <div class="faq-search-area mx-auto mt-group max-w-medium"><?= $search_html; ?></div>
    <?php component('glow', [
      'preset'  => 'midnight',
      'content' => ob_get_clean(),
      'class'   => 'faq-panel rounded-container-lg px-container-lg py-section sm:px-section sm:py-page-y',
    ]); ?>
    <div class="faq-results mt-section js-faq-results">
      <div class="faq-home grid gap-section <?= e($place_classes); ?>" id="faq-home" data-shown>
        <section class="faq-topic-choices grid gap-item" aria-labelledby="faq-home-title">
          <h3 class="faq-home-title rounded-item text-section-title text-strong outline-ring focus-visible:outline-2 js-faq-place-title" id="faq-home-title" tabindex="-1">Topics</h3>
          <ul class="faq-topic-cards grid gap-item sm:grid-cols-2 lg:grid-cols-4" role="list">
            <?php foreach ($topic_cards as $topic => [$icon, $topic_description]): ?>
              <li class="faq-topic-card-item">
                <a class="faq-topic-card flex h-full gap-item p-container-md lg:flex-col <?= e($choice_classes); ?>" href="#faq-topic-<?= e($topic); ?>">
                  <span class="faq-topic-card-icon grid size-control-lg shrink-0 place-items-center rounded-container bg-primary-subtle text-primary">
                    <?php component('icon', ['name' => $icon]); ?>
                  </span>
                  <span class="faq-topic-card-text grid flex-1 content-start gap-tight">
                    <span class="faq-topic-card-title text-card-title text-strong"><?= e($topics[$topic]); ?></span>
                    <span class="faq-topic-card-description"><?= e($topic_description); ?></span>
                  </span>
                  <span class="faq-topic-card-count text-hint text-muted tabular-nums max-lg:sr-only"><?= e(count($get_topic_questions($topic))); ?> questions</span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
        <section class="faq-popular grid gap-related" aria-labelledby="faq-popular-title">
          <h3 class="faq-popular-title text-section-title text-strong" id="faq-popular-title">Popular questions</h3>
          <ul class="faq-popular-list grid gap-x-gutter-lg sm:grid-cols-2" role="list">
            <?php foreach ($featured_questions as $slug => $question): ?>
              <li class="faq-popular-item border-b border-border">
                <a
                  class="faq-popular-link flex items-center justify-between gap-item rounded-item py-row-y-lg font-medium text-strong outline-ring hover:underline focus-visible:outline-2"
                  href="#faq-<?= e($slug); ?>"
                >
                  <?= e($question['title']); ?>
                  <?php component('icon', ['name' => 'chevron-right', 'size' => 'sm', 'class' => 'faq-popular-icon shrink-0']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      </div>
      <?php // A search shows every topic with a match, without the links back. ?>
      <div class="faq-topics grid gap-section">
        <?php foreach ($topics as $topic => $topic_title): ?>
          <section
            class="faq-topic grid scroll-mt-group gap-item js-faq-topic <?= e($place_classes); ?>"
            id="faq-topic-<?= e($topic); ?>"
            aria-labelledby="faq-topic-<?= e($topic); ?>-title"
          >
            <div class="faq-topic-header grid justify-items-start gap-related">
              <?php component('button', [
                'label'   => 'All Topics',
                'icon'    => 'arrow-left',
                'variant' => 'secondary',
                'size'    => 'sm',
                'href'    => '#faq-home',
                'class'   => 'faq-topic-back group-data-searching/faq:hidden',
              ]); ?>
              <h3
                class="faq-topic-title rounded-item text-page-title text-strong outline-ring focus-visible:outline-2 js-faq-place-title"
                id="faq-topic-<?= e($topic); ?>-title"
                tabindex="-1"
              ><?= e($topic_title); ?></h3>
            </div>
            <?php $render_questions(
              'faq-list-' . $topic,
              $get_topic_questions($topic),
              ['heading_level' => 4, 'multiple' => true, 'variant' => 'bordered']
            ); ?>
          </section>
        <?php endforeach; ?>
      </div>
    </div>
    <?= $empty_html; ?>
    <div class="faq-aside mt-section"><?= $contact_html; ?></div>

  <?php elseif ($view === 'journey'): ?>
    <?= $header_html; ?>
    <ol class="faq-journey mt-section grid" role="list">
      <?php foreach ($stages as $index => $stage): ?>
        <li class="faq-stage relative grid gap-item pb-section pl-[calc(var(--spacing-control-lg)+var(--spacing-item))] last:pb-0 lg:grid-cols-12 lg:gap-x-gutter-lg">
          <span class="faq-stage-marker absolute top-0 left-0 grid size-control-lg place-items-center rounded-full bg-primary text-on-primary">
            <?php component('icon', ['name' => $stage['icon']]); ?>
          </span>
          <?php if ($index < count($stages) - 1): ?>
            <span class="faq-stage-line absolute top-13 bottom-2 left-5.5 w-px bg-field" aria-hidden="true"></span>
          <?php endif; ?>
          <div class="faq-stage-header grid min-h-control-lg content-center lg:col-span-4 lg:self-start">
            <h3 class="faq-stage-title text-section-title text-strong"><?= e($stage['title']); ?></h3>
            <p class="faq-stage-time"><?= e($stage['time']); ?></p>
          </div>
          <div class="faq-stage-questions min-w-0 lg:col-span-8">
            <?php $render_questions(
              'faq-list-stage-' . $index,
              array_replace(array_flip($stage['questions']), array_intersect_key($questions, array_flip($stage['questions']))),
              ['heading_level' => 4, 'variant' => 'bordered'],
              $index === 0
            ); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <div class="faq-aside mt-section"><?= $contact_html; ?></div>

  <?php elseif ($view === 'hotspot'): ?>
    <?php $first_pin = array_key_first($product_questions); ?>
    <div class="faq-layout grid items-start gap-group lg:grid-cols-12 lg:gap-x-gutter-lg">
      <?php // The pins follow the picture, so its box keeps the shape of the file. ?>
      <div class="faq-product relative aspect-square overflow-hidden rounded-container-lg bg-media lg:sticky lg:top-group lg:col-span-6">
        <img
          class="faq-product-image size-full object-cover"
          src="<?= e($product['image']); ?>"
          width="1200"
          height="1200"
          alt="<?= e($product['alt']); ?>"
        >
        <ol class="faq-pins" role="list" aria-label="Parts of the <?= e($product['name']); ?>">
          <?php foreach (array_keys($product_questions) as $index => $slug): ?>
            <?php [$left, $top] = $product_questions[$slug]['pin']; ?>
            <li
              class="faq-pin group/line absolute -translate-1/2 js-faq-line"
              style="left: <?= e($left); ?>%; top: <?= e($top); ?>%"
              data-question="faq-<?= e($slug); ?>"
              <?= attributes(['data-active' => $slug === $first_pin]); ?>
            >
              <a
                class="<?= e(class_names(
                  'faq-pin-link relative grid size-control-md place-items-center rounded-full border border-border-overlay bg-surface bg-clip-padding',
                  'text-label text-strong tabular-nums shadow-popover outline-ring hover:bg-hover focus-visible:outline-2 focus-visible:outline-offset-2',
                  'group-data-active/line:bg-primary group-data-active/line:text-on-primary group-data-active/line:ring-6 group-data-active/line:ring-primary-subtle-hover',
                  'transition-[background-color,box-shadow] duration-normal ease-move motion-reduce:transition-none',
                  'pointer-coarse:after:absolute pointer-coarse:after:-inset-1'
                )); ?>"
                href="#faq-<?= e($slug); ?>"
                aria-label="<?= e($index + 1 . ': ' . $product_questions[$slug]['title']); ?>"
              ><?= e($index + 1); ?></a>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
      <div class="faq-content grid min-w-0 gap-group lg:col-span-6 max-lg:contents">
        <div class="faq-intro max-lg:order-first"><?= $header_html; ?></div>
        <?php $render_questions('faq-list', $shown, ['variant' => 'bordered']); ?>
        <div class="faq-aside"><?= $contact_html; ?></div>
      </div>
    </div>

  <?php elseif ($is_finder): ?>
    <div class="faq-layout grid gap-section lg:grid-cols-12 lg:grid-rows-[auto_1fr] lg:gap-x-gutter-lg lg:gap-y-group">
      <div class="faq-intro lg:col-span-5"><?= $header_html; ?></div>
      <div class="faq-finder grid min-w-0 content-start gap-section rounded-container-lg border border-border bg-surface p-container-lg sm:p-container-xl lg:col-span-7 lg:col-start-6 lg:row-span-2 lg:row-start-1">
        <?php foreach ($finder_steps as $name => $step): ?>
          <section
            class="faq-step grid scroll-mt-group gap-group <?= e($place_classes); ?>"
            id="faq-find-<?= e($name); ?>"
            aria-labelledby="faq-find-<?= e($name); ?>-title"
            <?= attributes(['data-shown' => $name === 'start']); ?>
          >
            <?php if ($name !== 'start'): ?>
              <?php $render_trail($name); ?>
            <?php endif; ?>
            <div class="faq-step-header grid gap-tight">
              <p class="faq-step-count text-hint text-muted">Question <?= $name === 'start' ? 1 : 2; ?> of 2</p>
              <h3
                class="faq-step-title rounded-item text-page-title text-strong outline-ring focus-visible:outline-2 js-faq-place-title"
                id="faq-find-<?= e($name); ?>-title"
                tabindex="-1"
              ><?= e($step['title']); ?></h3>
            </div>
            <ul class="faq-options grid gap-related" role="list">
              <?php foreach ($step['options'] as $option_name => $option): ?>
                <li class="faq-option-item">
                  <a class="faq-option flex items-center gap-item p-container <?= e($choice_classes); ?>" href="#faq-find-<?= e($option_name); ?>">
                    <?php if (isset($option[2])): ?>
                      <span class="faq-option-icon grid size-control-lg shrink-0 place-items-center rounded-container bg-primary-subtle text-primary">
                        <?php component('icon', ['name' => $option[2]]); ?>
                      </span>
                    <?php endif; ?>
                    <span class="faq-option-text grid min-w-0 flex-1">
                      <span class="faq-option-label text-label text-strong"><?= e($option[0]); ?></span>
                      <?php if (isset($option[1])): ?>
                        <span class="faq-option-description"><?= e($option[1]); ?></span>
                      <?php endif; ?>
                    </span>
                    <?php component('icon', ['name' => 'chevron-right', 'size' => 'sm', 'class' => 'faq-option-arrow shrink-0']); ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
        <?php foreach ($finder_results as $name => $result): ?>
          <section
            class="faq-result grid scroll-mt-group gap-group <?= e($place_classes); ?>"
            id="faq-find-<?= e($name); ?>"
            aria-labelledby="faq-find-<?= e($name); ?>-title"
          >
            <?php $render_trail($name); ?>
            <div class="faq-result-answer grid gap-item">
              <h3
                class="faq-result-title rounded-item text-page-title text-balance text-strong outline-ring focus-visible:outline-2 js-faq-place-title"
                id="faq-find-<?= e($name); ?>-title"
                tabindex="-1"
              ><?= e($result['title']); ?></h3>
              <?php if (isset($result['text'])): ?>
                <p class="faq-result-text leading-content"><?= e($result['text']); ?></p>
              <?php endif; ?>
              <?php if (isset($result['steps'])): ?>
                <ol class="faq-result-steps grid list-decimal gap-related pl-indent-list leading-content">
                  <?php foreach ($result['steps'] as $result_step): ?>
                    <li class="faq-result-step"><?= e($result_step); ?></li>
                  <?php endforeach; ?>
                </ol>
              <?php endif; ?>
            </div>
            <div class="faq-result-actions flex flex-wrap gap-related">
              <?php foreach ($result['actions'] as $action): ?>
                <?php component('button', $action + (isset($action['href'])
                  ? ['class' => 'faq-result-action']
                  : ['class' => 'faq-result-action js-dialog-open', 'attributes' => $ask_attributes])); ?>
              <?php endforeach; ?>
              <?php component('button', [
                'label'   => 'Start Again',
                'icon'    => 'repeat',
                'variant' => 'ghost',
                'href'    => '#faq-find-start',
                'class'   => 'faq-result-restart',
              ]); ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
      <div class="faq-aside lg:col-span-5"><?= $contact_html; ?></div>
    </div>

  <?php else: ?>
    <?= $header_html; ?>
    <div class="faq-layout mt-section grid items-start gap-section lg:grid-cols-12 lg:gap-x-gutter-lg">
      <?php // The mask cuts the torn edge. It would cut a shadow too, so the wrapper draws the shadow around it. ?>
      <div class="faq-receipt-shadow filter-[drop-shadow(0_0_1px_rgb(24_24_27/0.3))_drop-shadow(0_4px_8px_rgb(24_24_27/0.08))] lg:sticky lg:top-group lg:col-span-5">
        <section
          class="faq-receipt divide-y divide-dashed divide-field rounded-t-container bg-surface px-container-lg pb-related mask-[conic-gradient(from_-45deg_at_bottom,transparent,black_1deg_89deg,transparent_90deg)] mask-size-[1rem_100%] mask-repeat-round"
          aria-labelledby="faq-receipt-title"
        >
          <header class="faq-receipt-header grid gap-tight py-container-lg">
            <h3 class="faq-receipt-title text-card-title text-strong" id="faq-receipt-title">Receipt for order <?= e($order['number']); ?></h3>
            <p class="faq-receipt-date text-hint text-muted"><?= e($order['store'] . ', ' . $order['date']); ?></p>
          </header>
          <ul class="faq-receipt-items grid gap-tight py-item" role="list">
            <?php foreach ($order['items'] as $item): ?>
              <li class="<?= e($line_classes); ?>"<?= $line_attributes($item['line'] ?? ''); ?>>
                <div class="faq-line-item min-w-0 flex-1">
                  <?php component('item-product', [
                    'name'   => $item['name'],
                    'detail' => $item['detail'],
                    'image'  => asset('samples/homeware/' . $item['picture'] . '.webp'),
                    'fit'    => 'contain',
                    'size'   => 'sm',
                    'price'  => [
                      'current' => $money($item['price']),
                      'old'     => isset($item['old_price']) ? $money($item['old_price']) : '',
                    ],
                  ]); ?>
                </div>
                <?php $render_marker($item['line'] ?? ''); ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php foreach ([$receipt_lines, $delivery_lines] as $lines): ?>
            <dl class="faq-receipt-lines grid gap-tight py-item">
              <?php foreach ($lines as $line => [$label, $value]): ?>
                <div class="<?= e($line_classes); ?>"<?= $line_attributes($line); ?>>
                  <dt class="<?= e(class_names('faq-line-label min-w-0 flex-1', $line === 'total' ? 'font-medium text-strong' : '')); ?>"><?= e($label); ?></dt>
                  <dd class="<?= e(class_names(
                    'faq-line-value flex items-center gap-inset text-strong tabular-nums',
                    $line === 'total' ? 'text-section-title' : ''
                  )); ?>">
                    <?= e($value); ?>
                    <?php $render_marker($line); ?>
                  </dd>
                </div>
              <?php endforeach; ?>
            </dl>
          <?php endforeach; ?>
        </section>
      </div>
      <div class="faq-questions grid min-w-0 gap-group lg:col-span-7">
        <?php $render_questions('faq-list', $shown, ['variant' => 'bordered']); ?>
        <div class="faq-aside"><?= $contact_html; ?></div>
      </div>
    </div>
  <?php endif; ?>

  <?php ob_start(); ?>
  <?php component('textarea', [
    'label'      => 'Your question',
    'name'       => 'faq_question',
    'rows'       => 3,
    'required'   => true,
    'attributes' => ['data-error' => 'Write your question.', 'autofocus' => true],
  ]); ?>
  <div class="faq-suggestions grid gap-related rounded-control bg-muted p-inset js-faq-suggestions" hidden>
    <p class="faq-suggestions-title text-label text-strong">We may have answered this</p>
    <ul class="faq-suggestions-list grid justify-items-start gap-related js-faq-suggestions-list" role="list"></ul>
    <template class="js-faq-suggestion-template">
      <li class="faq-suggestion">
        <?php component('link', ['label' => '', 'href' => '#faq', 'class' => 'faq-suggestion-link inline-block text-strong pointer-coarse:py-row-y-sm']); ?>
      </li>
    </template>
  </div>
  <p class="faq-suggestions-status sr-only js-faq-suggestions-status" role="status"></p>
  <?php component('input', [
    'label'      => 'Email',
    'name'       => 'faq_email',
    'type'       => 'email',
    'required'   => true,
    'attributes' => ['autocomplete' => 'email', 'data-error' => 'Enter an email address, such as name@example.com.'],
  ]); ?>
  <?php $fields_html = ob_get_clean(); ?>

  <?php ob_start(); ?>
  <?php component('form', [
    'class'   => 'faq-form js-faq-form',
    'content' => $fields_html,
    'actions' => [
      ['label' => 'Send Question', 'type' => 'submit', 'class' => 'faq-form-send js-faq-form-send'],
      ['label' => 'Cancel', 'variant' => 'secondary', 'class' => 'faq-form-cancel js-dialog-close'],
    ],
  ]); ?>
  <div class="faq-done grid justify-items-start gap-item js-faq-done" hidden>
    <div class="faq-done-message grid gap-tight rounded-item outline-ring focus-visible:outline-2 focus-visible:outline-offset-2 js-faq-done-message" tabindex="-1">
      <p class="faq-done-title flex items-center gap-related font-medium text-strong">
        <?php component('icon', ['name' => 'circle-check', 'class' => 'faq-done-icon text-success']); ?>
        We have your question
      </p>
      <p class="faq-done-text wrap-anywhere">Look for our reply at <span class="faq-done-email font-medium text-strong js-faq-done-email"></span>.</p>
    </div>
    <?php component('button', ['label' => 'Close', 'variant' => 'secondary', 'class' => 'faq-done-close js-dialog-close']); ?>
  </div>
  <?php component('dialog', [
    'id'          => 'faq-ask',
    'title'       => 'Ask a question',
    'description' => $contact['reply'],
    'content'     => ob_get_clean(),
    'class'       => 'faq-dialog',
  ]); ?>
</section>
