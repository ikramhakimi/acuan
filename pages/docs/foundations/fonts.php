<?php
$text_values = token_values();
$typography  = require APP_ROOT . '/pages/docs/partials/typography.php';
$weights     = $typography['weights'];
$text_roles  = $typography['roles'];

// The names come from styles/tokens.css, so they always match the current fonts.
$families = [
  'font-sans' => [font_family_name('--font-sans'), 'All interface and page text. Falls back to Google Sans Flex, then Inter.'],
  'font-mono' => [font_family_name('--font-mono'), 'Code, token names and reference numbers. Falls back to the system mono font.'],
];

// Surface => [surface class, strong, base and muted text class].
$text_colors = text_color_pairs();

// Rule => [title on top of a card, title of an article, product or similar].
$card_title_rules = [
  'Role'        => ['text-card-title', 'text-content-title text-pretty'],
  'Lines'       => ['One', 'Two at most. Add line-clamp-2 when people write the title.'],
  'Length'      => ['2 to 4 words, up to 28 characters. Up to 20 beside a button.', 'Up to 50 characters'],
  'Wording'     => ['Name the subject: “Team members”, not “Manage your team members”', 'Say what the reader gets'],
  'Description' => ['Takes what does not fit in the title', 'One or two sentences'],
];

ob_start();
?>
<div class="grid gap-related">
  <h3 class="max-w-64 text-content-title text-pretty text-strong">How to style a shelf you use every day</h3>
  <p class="leading-content">Start with the things you reach for, then leave a third of the space empty.</p>
</div>
<?php
$story_html = ob_get_clean();

// Full class names, so Tailwind can find them.
$type_sizes = [
  'xs'   => 'text-xs',
  'sm'   => 'text-sm',
  'base' => 'text-base',
  'lg'   => 'text-lg',
  'xl'   => 'text-xl',
  '2xl'  => 'text-2xl',
  '3xl'  => 'text-3xl',
  '4xl'  => 'text-4xl',
  '5xl'  => 'text-5xl',
];
?>
<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Families</h2>
  <p class="docs-section-description mt-tight leading-content text-body">The current fonts, read from styles/tokens.css.</p>
  <ul class="mt-item divide-y divide-border">
    <?php foreach ($families as $family_class => [$family, $usage]): ?>
      <li class="py-row-y-lg">
        <p class="text-2xl <?= e($family_class); ?>"><?= e($family); ?></p>
        <p class="font-mono text-sm font-medium text-strong"><?= e($family_class); ?></p>
        <p class="text-body"><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Weights</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Use three weights only.</p>
  <ul class="mt-item divide-y divide-border">
    <?php foreach ($weights as $weight_class => [$weight, $usage]): ?>
      <li class="py-row-y-lg">
        <p class="text-lg <?= e($weight_class); ?>">Plan your next meeting</p>
        <p class="font-mono text-sm"><?= e($weight_class); ?> <span class="text-body"><?= e($weight); ?></span></p>
        <p class="text-body"><?= e($usage); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Scale</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Font size / line height. Interface text is text-base at 14px / 20px. Content adds leading-content for 14px / 24px. Every line height is a multiple of 4px.</p>
  <ul class="mt-item grid gap-item">
    <?php foreach ($type_sizes as $name => $size_class): ?>
      <li>
        <p class="font-mono text-sm text-muted"><?= e($size_class); ?> (<?= e($text_values['--text-' . $name] . ' / ' . $text_values['--text-' . $name . '--line-height']); ?>)</p>
        <p class="wrap-anywhere <?= e($size_class); ?>">Plan your next meeting</p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Color</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The surface decides the text color, and every surface has three levels: strong, base and muted. On a color, all three use shades of that color.
    Levels are closer together on primary and danger, because lighter text would be too hard to read there.
  </p>
  <ul class="docs-text-colors mt-item grid gap-item sm:grid-cols-2">
    <?php foreach ($text_colors as $surface => [$surface_class, $strong_class, $base_class, $muted_class]): ?>
      <li class="grid gap-tight rounded-container border border-border p-container <?= e($surface_class); ?>">
        <p class="font-medium <?= e($strong_class); ?>">On <?= e($surface); ?></p>
        <?php foreach (['strong' => $strong_class, 'base' => $base_class, 'muted' => $muted_class] as $level => $level_class): ?>
          <p class="flex flex-wrap justify-between gap-x-item <?= e($level_class); ?>">
            <span>Color <?= e($level); ?></span>
            <span class="font-mono text-sm leading-5"><?= e($level_class); ?></span>
          </p>
        <?php endforeach; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Hierarchy</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Choose a role, not a size. Classes such as text-card-title bring size, line height, tracking and weight together.
    Add the color beside them. Between levels, change size first, then weight, then color.
    The role sets the look; the heading level (h1 to h6) follows the page outline.
  </p>
  <ul class="docs-text-roles mt-item divide-y divide-border">
    <?php foreach ($text_roles as $role => [$role_class, $usage]): ?>
      <li class="grid gap-x-item gap-y-tight py-row-y-lg sm:grid-cols-2">
        <p class="<?= e($role_class); ?>"><?= e($role); ?></p>
        <div class="min-w-0">
          <p class="font-mono text-sm wrap-break-word"><?= e($role_class); ?></p>
          <p class="text-body"><?= e($usage); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Hierarchy in a layout</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Titles get smaller as you move into a surface: page, section, card, group.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-background p-container">
    <div class="grid gap-tight">
      <p class="text-page-title text-strong">Meetings</p>
      <p class="text-body">Page title and interface text, on background</p>
    </div>
    <div class="grid gap-item">
      <p class="text-section-title text-strong">Today</p>
      <div class="grid gap-item rounded-container border border-border bg-surface p-container">
        <div class="grid gap-tight">
          <p class="text-card-title text-strong">Follow-up visit</p>
          <p class="text-body">Card title and interface text, on surface</p>
        </div>
        <div class="grid gap-related">
          <p class="font-semibold text-strong">Details</p>
          <p class="leading-content">Content sits under its group title, with more space between lines.</p>
          <p class="text-hint text-muted">Hint: updated 5 minutes ago</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title scroll-mt-group text-section-title text-strong" id="card-titles">Card titles</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    The title on top of a card names it: text-card-title, 16px / 20px. The title of an article or product is the content itself: text-content-title, 20px / 24px.
    Both line heights are tight, so there is little empty space above them and two lines read as one title.
  </p>
  <div class="docs-sample mt-item grid items-start gap-item rounded-container border border-border bg-background p-container sm:grid-cols-2">
    <div class="grid gap-related">
      <p class="text-hint text-muted">On top of a card: one line</p>
      <?php component('card', [
        'title'         => 'Team members',
        'description'   => 'Manage who has access to this workspace.',
        'header_action' => component_html('button', ['label' => 'Invite', 'variant' => 'secondary']),
      ]); ?>
    </div>
    <div class="grid gap-related">
      <p class="text-hint text-muted">Title of an article or product: up to two lines</p>
      <?php component('card', ['content' => $story_html]); ?>
    </div>
  </div>
  <div class="docs-card-titles mt-item overflow-x-auto outline-ring focus-visible:outline-2" tabindex="0" role="region" aria-label="Rules for card titles">
    <table class="w-full min-w-medium">
      <thead class="border-b border-border text-hint text-muted">
        <tr>
          <th class="py-row-y-sm pr-item text-left font-normal" scope="col">Rule</th>
          <th class="py-row-y-sm pr-item text-left font-normal" scope="col">On top of a card</th>
          <th class="py-row-y-sm text-left font-normal" scope="col">Article, product and similar</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-border border-b border-border">
        <?php foreach ($card_title_rules as $rule => [$on_top, $story]): ?>
          <tr class="align-top">
            <th class="py-row-y-md pr-item text-left font-medium text-strong" scope="row"><?= e($rule); ?></th>
            <td class="py-row-y-md pr-item"><?= e($on_top); ?></td>
            <td class="py-row-y-md"><?= e($story); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Do not use text-section-title or text-page-title for a card title. They are made for the space of a page, so two lines drift apart.</li>
    <li>One exception may use text-page-title, on one line: a card that is the whole page, such as sign in.</li>
    <li>A title without a description lines up with the middle of its button or badge. With a description, both start at the top.</li>
    <li>If a title does not fit, rewrite it before you change its size.</li>
  </ul>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Numbers</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Add tabular-nums when numbers stand above each other, so their digits line up: times, table columns, and the amounts
    in an order summary. Put it on the list around them, and align amounts to the right with the same number of decimals.
    Leave it off a price on its own, such as on a product card or a large total.
  </p>
  <div class="docs-sample mt-item rounded-container border border-border grid grid-cols-2 gap-item bg-surface p-container">
    <?php foreach (['Default' => '', 'tabular-nums' => 'tabular-nums'] as $label => $number_class): ?>
      <div class="docs-numbers-sample grid max-w-32 gap-tight">
        <p class="docs-numbers-label text-hint text-muted"><?= e($label); ?></p>
        <div class="<?= e(class_names('docs-numbers-list text-right', $number_class)); ?>">
          <p>$132.00</p>
          <p>$11.11</p>
          <p>$7.92</p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Links</h2>
  <p class="docs-section-description mt-tight leading-content text-body">
    Links use the text color and an underline. The underline gets thicker on hover, and focus uses the same outline as controls.
  </p>
  <div class="docs-sample mt-item grid gap-item rounded-container border border-border bg-surface p-container">
    <p class="max-w-reading">
      Inside a sentence, a link is always underlined. Read more about the
      <?php component('link', ['label' => 'link component', 'href' => url('docs/components/link')]); ?>.
    </p>
  </div>
</section>

<section class="docs-section mt-section">
  <h2 class="docs-section-title text-section-title text-strong">Line length and tracking</h2>
  <p class="docs-section-description mt-tight leading-content text-body">Two details that keep text easy to read.</p>
  <ul class="mt-item grid list-square gap-related pl-indent-list leading-content">
    <li>Limit paragraphs to max-w-reading (672px).</li>
    <li>Page and public titles are set tighter by their role. Everything else keeps the default.</li>
  </ul>
</section>
