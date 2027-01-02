<?php
// Shared by Login and Register. The Code tab includes this markup with the chosen form.
// Keep the ID prefix unique when embedding more than one instance. The demo links preserve the current view.
[$heading, $description] = $headings[$view];
$compact    = $view === 'compact';
$standalone = !$compact || !$embedded;
$social     = $view === 'social';
$center     = in_array($view, ['minimal', 'card', 'social'], true);
$primary    = in_array($view, ['card', 'benefits', 'visual'], true) ? 'primary' : 'dark';
$providers  = [
  'minimal'   => $register ? ['google'] : ['passkey'],
  'card'      => ['google', 'github'],
  'social'    => ['google', 'apple', 'microsoft', 'github'],
  'split'     => ['google'],
  'compact'   => [],
  'workspace' => ['microsoft'],
  'benefits'  => [],
  'visual'    => ['google', 'github', 'discord'],
];
$names = require APP_ROOT . '/components/icon-brand/providers.php';
$names['passkey'] = 'a passkey';
$benefits = [
  ['heart', 'Keep your favorites', 'Save pieces and room ideas to revisit later.'],
  ['package', 'Track every order', 'See delivery dates and past purchases together.'],
  ['clock', 'Check out faster', 'Choose a saved address the next time you shop.'],
];
$colors = ['clay' => 'bg-[#e6b394]', 'sage' => 'bg-[#b9c7ae]', 'sky' => 'bg-[#b5ccea]'];
// The patterns to try in the card view. The first one shows at the start. Keep only that one when integrating.
$textures = ['dots', 'grid', 'graph', 'plus', 'diagonal', 'rings', 'contour', 'checker'];
$sample_sizes = ['plus' => 15, 'contour' => 4];
$policies = [
  'terms'   => ['Terms', 'Use fictional details in this preview. No real account is created.'],
  'privacy' => ['Privacy Policy', 'This preview keeps form details on this page. It sends no details to a provider.'],
];

$layout = [
  'minimal'   => 'grid place-items-center bg-surface px-gutter py-section',
  'card'      => 'grid grid-rows-[1fr_auto] place-items-center gap-group bg-background px-item py-group',
  'social'    => 'grid place-items-center bg-surface px-gutter py-section',
  'split'     => 'grid bg-surface p-inset lg:grid-cols-2 lg:p-item',
  'compact'   => 'grid place-items-center bg-ink p-item',
  'workspace' => 'grid items-center bg-[#285356] px-item pt-32 pb-group sm:px-gutter-lg lg:grid-cols-2 lg:py-section',
  'benefits'  => 'grid bg-background lg:grid-cols-2',
  'visual'    => 'grid bg-surface lg:grid-cols-2',
];
$panel = [
  'minimal'   => 'max-w-sm',
  'card'      => 'max-w-narrow rounded-container-lg border border-border bg-surface p-container-md sm:p-container-xl',
  'social'    => 'max-w-sm',
  'split'     => 'max-w-sm',
  'compact'   => 'max-w-sm rounded-container-lg bg-surface p-container-md shadow-modal sm:p-container-lg',
  'workspace' => 'max-w-narrow rounded-container-lg bg-surface p-container-lg shadow-lifted sm:p-container-xl',
  'benefits'  => 'max-w-sm',
  'visual'    => 'max-w-sm',
];
$column = class_names(
  'account-column relative grid w-full min-w-0 place-items-center',
  in_array($view, ['split', 'benefits', 'visual'], true) ? 'px-gutter py-section lg:px-gutter-lg' : '',
  in_array($view, ['workspace', 'benefits', 'visual'], true) ? 'lg:col-start-2 lg:row-start-1' : '',
  $view === 'benefits' ? 'bg-surface' : ''
);
$panel_class = class_names(
  'account-panel relative w-full min-w-0 [&_.field-required]:text-hint [&_.field-required]:text-muted',
  $standalone ? $panel[$view] : ''
);
$entry_class = class_names('account-entry grid', $compact ? 'gap-item' : 'gap-group');
$title_class = class_names(
  'account-title text-strong text-balance',
  $compact ? 'text-content-title' : 'text-public-title',
  $compact && $standalone ? 'pr-9' : ''
);
$inline = class_names(
  'rounded-item font-medium text-strong underline underline-offset-4 hover:decoration-2',
  'relative cursor-pointer outline-ring focus-visible:outline-2 focus-visible:outline-offset-2',
  'pointer-coarse:after:absolute pointer-coarse:after:inset-x-0 pointer-coarse:after:-inset-y-3'
);
$button_size = $compact ? 'md' : 'lg';
$before_form = in_array($view, ['card', 'split', 'workspace'], true);

// Provider buttons lead to the same local account chooser. No third-party endpoints or SDKs are used.
ob_start();
if ($providers[$view]):
  $buttons_class = class_names(
    'account-providers grid',
    $social ? 'gap-inset' : 'gap-related',
    $view === 'card' ? 'grid-cols-2' : '',
    $view === 'visual' ? 'grid-cols-3' : ''
  );
  ?>
  <div class="<?= e($buttons_class); ?>">
    <?php foreach ($providers[$view] as $provider): ?>
      <?php
      $method = [
        'class'      => 'w-full js-account-next',
        'size'       => $button_size,
        'attributes' => ['data-next' => 'provider', 'data-provider' => $names[$provider]],
      ];
      if ($provider === 'passkey') {
        component('button', $method + ['label' => 'Use a Passkey', 'icon' => 'key-round', 'variant' => 'secondary']);
      } else {
        component('button-social', $method + [
          'provider'  => $provider,
          'label'     => $view === 'card' ? $names[$provider] : '',
          'variant'   => $provider === 'apple' ? 'dark' : 'secondary',
          'icon_only' => $view === 'visual',
        ]);
      }
      ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php
$provider_buttons = trim(ob_get_clean());
$divider          = component_html('separator', ['label' => $before_form ? 'or use email' : 'or']);
$submit           = component_html('button', [
  'label'         => $action,
  'type'          => 'submit',
  'variant'       => $primary,
  'size'          => $button_size,
  'icon'          => $view === 'minimal' || $view === 'workspace' ? 'arrow-right' : '',
  'icon_position' => 'end',
]);
$form = component_html('form', [
  'method'     => 'dialog',
  'class'      => 'gap-item',
  'attributes' => ['data-next' => $register ? 'inbox' : 'complete', 'data-entry' => true],
  'content'    => $fields . $submit,
]);

ob_start();
?>
<div class="<?= e($entry_class); ?>" data-step="entry">
  <header class="account-heading grid gap-related <?= $center ? 'justify-items-center text-center' : ''; ?>">
    <?php if ($social): ?>
      <?php component('avatar-group', [
        'label' => 'Team members',
        'size'  => 'lg',
        'class' => 'mb-inset [&_.avatar]:ring-2 [&_.avatar]:ring-surface',
        'items' => [sample_person('oliver'), sample_person('mei_ling'), sample_person('aisyah')],
      ]); ?>
    <?php elseif ($view === 'card'): ?>
      <span class="account-symbol mb-related grid size-control-lg place-items-center rounded-full bg-checked text-primary">
        <?php component('icon', ['name' => $register ? 'user' : 'key-round']); ?>
      </span>
    <?php elseif (!$compact): ?>
      <span class="account-mark mb-item flex w-fit -skew-x-[18deg] items-end gap-1 text-strong" aria-hidden="true">
        <span class="account-mark-left h-5 w-2 rounded-xs bg-current"></span>
        <span class="account-mark-center h-8 w-2 rounded-xs bg-current"></span>
        <span class="account-mark-right h-6 w-2 rounded-xs bg-current"></span>
      </span>
    <?php endif; ?>
    <h2 class="<?= e($title_class); ?>" tabindex="-1"><?= e($heading); ?></h2>
    <?php if ($description !== ''): ?>
      <p class="account-description text-body"><?= e($description); ?></p>
    <?php endif; ?>
  </header>
  <?php if ($social): ?>
    <div class="account-methods grid gap-item">
      <?= $provider_buttons; ?>
      <?= $divider; ?>
      <?php component('button', [
        'label'      => 'Continue with Email',
        'icon'       => 'mail',
        'variant'    => 'secondary',
        'size'       => 'lg',
        'class'      => 'js-account-next',
        'attributes' => ['data-next' => 'email'],
      ]); ?>
    </div>
  <?php else: ?>
    <?php if ($before_form): ?>
      <?= $provider_buttons; ?>
      <?= $divider; ?>
    <?php endif; ?>
    <?= $form; ?>
    <?php if (!$before_form && $provider_buttons !== ''): ?>
      <?= $divider; ?>
      <?= $provider_buttons; ?>
    <?php endif; ?>
  <?php endif; ?>
  <p class="account-switch text-center text-body">
    <?= $register ? 'Already have an account?' : 'Don’t have an account?'; ?>
    <?php component('link', [
      'label' => $register ? 'Sign in' : 'Create an account',
      'href'  => $other_url,
      'class' => 'inline-flex items-center font-medium text-strong pointer-coarse:min-h-control-lg',
    ]); ?>
  </p>
</div>
<?php if ($social): ?>
  <div class="account-email grid gap-group" data-step="email" hidden>
    <h2 class="account-email-title text-page-title text-strong" tabindex="-1">
      <?= $register ? 'Sign up with email' : 'Sign in with email'; ?>
    </h2>
    <?= $form; ?>
    <?php component('button', [
      'label'      => 'Other Options',
      'icon'       => 'arrow-left',
      'variant'    => 'ghost',
      'class'      => 'js-account-next',
      'attributes' => ['data-next' => 'entry'],
    ]); ?>
  </div>
<?php endif; ?>
<?php if ($register): ?>
  <p class="account-policy mt-item text-center text-balance text-hint leading-5 text-muted js-account-policy">
    By continuing, you accept our
    <?php foreach ($policies as $key => [$label, $text]): ?>
      <?= $key === 'privacy' ? 'and' : ''; ?>
      <button class="account-policy-link <?= e($inline); ?> js-dialog-open" type="button"
        aria-haspopup="dialog" data-dialog="<?= e($prefix . '-' . $key); ?>"><?= e($label); ?></button><?php
    endforeach; ?>.
  </p>
<?php endif; ?>
<?= $extra_steps; ?>
<?php if ($provider_buttons !== ''): ?>
  <div class="account-provider grid justify-items-center gap-item text-center" data-step="provider" hidden>
    <?php component('avatar', sample_person('aisyah', 'md') + ['size' => 'lg', 'decorative' => true]); ?>
    <h2 class="account-provider-title text-page-title text-strong" tabindex="-1">
      Continue with <span class="account-provider-name js-account-provider"></span>
    </h2>
    <p class="account-profile text-lg text-strong">Aisyah Rahman</p>
    <p class="account-demo text-body">This preview uses a sample account. No external service will open.</p>
    <?php component('button', [
      'label'      => 'Continue as Aisyah',
      'class'      => 'w-full js-account-next',
      'attributes' => ['data-next' => 'complete'],
    ]); ?>
    <?php component('button', [
      'label'      => 'Cancel',
      'variant'    => 'ghost',
      'class'      => 'w-full js-account-next',
      'attributes' => ['data-next' => 'entry'],
    ]); ?>
  </div>
<?php endif; ?>
<div class="account-inbox grid gap-item" data-step="inbox" hidden>
  <?php component('icon', ['name' => 'mail', 'size' => 'lg', 'class' => 'text-primary']); ?>
  <h2 class="account-inbox-title text-page-title text-strong" tabindex="-1">Check your email</h2>
  <p class="account-inbox-recipient wrap-anywhere">
    <?= $register ? 'Verification link for' : 'Password reset link for'; ?>
    <strong class="account-address font-medium text-strong js-account-address"></strong>
  </p>
  <p class="account-inbox-notice text-body">This is a preview. Open the link here instead of checking your inbox.</p>
  <?php component('button', [
    'label'      => $register ? 'Verify Email' : 'Open Reset Link',
    'class'      => 'js-account-next',
    'attributes' => ['data-next' => $register ? 'complete' : 'reset'],
  ]); ?>
  <div class="account-inbox-actions flex flex-wrap justify-between gap-related">
    <?php component('button', [
      'label'      => 'Edit Email',
      'variant'    => 'secondary',
      'class'      => 'js-account-next',
      'attributes' => ['data-next' => $register ? ($social ? 'email' : 'entry') : 'recover', 'data-edit' => true],
    ]); ?>
    <?php component('button', ['label' => 'Resend Link', 'variant' => 'ghost', 'class' => 'js-account-resend']); ?>
  </div>
  <p class="account-notice text-hint text-body empty:hidden js-account-notice" role="status"></p>
</div>
<div class="account-complete grid gap-item" data-step="complete" hidden>
  <?php component('icon', ['name' => 'circle-check', 'size' => 'lg', 'class' => 'text-success']); ?>
  <h2 class="account-complete-title text-page-title text-strong" tabindex="-1">
    <?= $compact ? 'Room saved' : ($register ? 'Your account is ready' : 'You’re signed in'); ?>
  </h2>
  <p class="account-confirmation">
    <?= $compact
      ? 'Your room is saved for this preview only.'
      : 'This preview is complete. No account details were saved.'; ?>
  </p>
  <?php if (!$register && !$compact): ?>
    <p class="login-remembered text-body js-account-remembered" hidden>
      You chose to stay signed in. This preference lasts only for the preview.
    </p>
  <?php endif; ?>
  <?php component('button', [
    'label'      => 'Start Over',
    'variant'    => 'secondary',
    'class'      => 'js-account-next',
    'attributes' => ['data-next' => 'entry'],
  ]); ?>
</div>
<?php
$content = ob_get_clean();

// The image files are transparent cutouts. The parent supplies the backdrop, including the selected studio color.
$root = class_names(
  $register ? 'register' : 'login',
  'account relative isolate',
  $standalone ? 'min-h-svh' : '',
  $standalone ? $layout[$view] : '',
  'js-account'
);
?>
<section class="<?= e($root); ?>" data-view="<?= e($view); ?>">
  <?php if ($view === 'card'): ?>
    <?php component('texture', ['pattern' => $textures[0], 'class' => 'account-texture js-account-texture']); ?>
  <?php elseif ($view === 'workspace'): ?>
    <div class="account-desk pointer-events-none absolute inset-0 -z-10 overflow-hidden">
      <img class="account-desk-objects absolute top-0 left-1/2 w-[135%] max-w-none -translate-x-1/2 -translate-y-1/4
        -rotate-12 sm:w-[105%] lg:top-1/2 lg:left-[23%] lg:w-[69%] lg:-translate-y-1/2"
        src="<?= e(url('samples/homeware/desk-flat-lay.webp')); ?>" alt="">
    </div>
  <?php elseif ($compact && $standalone): ?>
    <img class="account-room absolute inset-0 -z-10 size-full object-cover object-[80%_center] sm:object-center"
      src="<?= e(url('samples/homeware/evening-room.webp')); ?>" alt="">
    <?php component('button', [
      'label'      => 'Save Room',
      'icon'       => 'heart',
      'variant'    => 'secondary',
      'size'       => 'lg',
      'class'      => 'js-account-open',
      'attributes' => ['hidden' => true, 'aria-controls' => $prefix . '-panel'],
    ]); ?>
  <?php endif; ?>

  <div class="<?= e($column); ?> js-account-column">
    <div class="<?= e($panel_class); ?>" id="<?= e($prefix . '-panel'); ?>">
      <?php if ($compact && $standalone): ?>
        <?php component('button', [
          'label'     => 'Close',
          'icon'      => 'x',
          'variant'   => 'ghost',
          'size'      => 'sm',
          'icon_only' => true,
          'class'     => 'absolute top-inset right-inset js-account-close',
        ]); ?>
      <?php endif; ?>
      <?= $content; ?>
    </div>
  </div>

  <?php if ($view === 'card'): ?>
    <fieldset class="account-textures relative grid justify-items-center pb-group js-account-textures">
      <legend class="account-textures-legend sr-only">Background pattern</legend>
      <div class="account-textures-list flex flex-wrap justify-center">
        <?php foreach ($textures as $texture): ?>
          <label class="account-texture-option grid size-control-lg cursor-pointer place-items-center">
            <input class="account-texture-input peer sr-only" type="radio" name="<?= e($prefix); ?>-texture"
              value="<?= e($texture); ?>" <?= attributes(['checked' => $texture === $textures[0]]); ?>>
            <span class="account-texture-sample relative isolate size-8 text-strong rounded-control border border-field bg-surface
              outline-ring peer-checked:border-current peer-checked:ring-1 peer-checked:ring-current
              peer-focus-visible:outline-2 peer-focus-visible:outline-offset-3">
              <?php component('texture', [
                'pattern'  => $texture,
                'fade'     => 'none',
                'size'     => $sample_sizes[$texture] ?? 8,
                'strength' => 100,
                'class'    => 'text-muted!',
              ]); ?>
            </span>
            <span class="account-texture-name absolute inset-x-0 bottom-0 text-center text-hint text-strong opacity-0
              peer-checked:opacity-100"><?= e(ucfirst($texture)); ?></span>
          </label>
        <?php endforeach; ?>
      </div>
    </fieldset>
  <?php elseif ($view === 'split'): ?>
    <div class="account-studio flex min-w-0 flex-col items-center justify-center gap-item overflow-hidden
      rounded-container-lg bg-[#e6b394] py-container-xl text-strong transition-colors duration-slow
      has-[[value=sage]:checked]:bg-[#b9c7ae] has-[[value=sky]:checked]:bg-[#b5ccea]
      motion-reduce:transition-none lg:gap-group">
      <p class="account-studio-title max-w-[13ch] text-center text-balance font-serif text-4xl leading-none tracking-tight
        lg:text-[clamp(2.75rem,4.4vw,5rem)]">A place for <em class="account-studio-accent whitespace-nowrap">every idea.</em></p>
      <img class="account-studio-image w-full max-w-reading object-contain lg:max-h-[51svh]"
        src="<?= e(url('samples/homeware/design-studio.webp')); ?>" alt="">
      <fieldset class="account-swatches flex rounded-full bg-surface px-tight text-strong">
        <legend class="account-swatches-legend sr-only">Studio color</legend>
        <?php foreach ($colors as $color => $fill): ?>
          <label class="account-swatch relative grid size-control-lg cursor-pointer place-items-center">
            <input class="account-swatch-input peer sr-only" type="radio" name="<?= e($prefix); ?>-color"
              value="<?= e($color); ?>" <?= attributes(['checked' => $color === 'clay']); ?>>
            <span class="account-swatch-label sr-only"><?= e(ucfirst($color)); ?></span>
            <span class="account-swatch-sample size-7 rounded-full outline-ring peer-focus-visible:outline-2
              peer-focus-visible:outline-offset-2 <?= e($fill); ?>"></span>
            <?php component('icon', [
              'name'  => 'check',
              'size'  => 'sm',
              'class' => 'absolute hidden peer-checked:block',
            ]); ?>
          </label>
        <?php endforeach; ?>
      </fieldset>
    </div>
  <?php elseif ($view === 'benefits'): ?>
    <div class="account-benefits grid place-items-center bg-ink px-gutter py-page-y text-on-ink lg:px-gutter-lg">
      <div class="account-benefits-content grid w-full max-w-narrow gap-section">
        <h2 class="account-benefits-title max-w-[14ch] text-5xl font-medium tracking-tight
          lg:text-[clamp(2.5rem,4vw,4.5rem)] lg:leading-none">Make yourself at home.</h2>
        <ul class="account-benefits-list grid gap-group" role="list">
          <?php foreach ($benefits as [$icon, $title, $text]): ?>
            <li class="account-benefit flex items-start gap-item">
              <span class="account-benefit-icon grid size-control-lg shrink-0 place-items-center
                rounded-full bg-current/10 text-on-ink">
                <?php component('icon', ['name' => $icon]); ?>
              </span>
              <div class="account-benefit-copy grid gap-tight">
                <h3 class="account-benefit-title text-lg font-medium"><?= e($title); ?></h3>
                <p class="account-benefit-text text-on-ink-body"><?= e($text); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="account-members flex flex-wrap items-center gap-item border-t border-current/20 pt-group">
          <?php component('avatar-group', [
            'label' => 'Members',
            'class' => '[&_.avatar]:ring-2 [&_.avatar]:ring-ink',
            'items' => [sample_person('maya'), sample_person('oliver'), sample_person('grace'), sample_person('abena')],
          ]); ?>
          <p class="account-members-text text-on-ink-body">Join 2,400 home enthusiasts.</p>
        </div>
      </div>
    </div>
  <?php elseif ($view === 'visual'): ?>
    <?php // Offset ellipses form a static print. Only the light behind it moves. ?>
    <?php ob_start(); ?>
    <div class="account-print pointer-events-none absolute inset-0 grid place-items-center
      [mask-image:linear-gradient(155deg,black_60%,transparent_84%)]" aria-hidden="true">
      <div class="account-orbits relative aspect-square w-[88%] -rotate-[32deg]">
        <?php for ($index = 0; $index < 28; $index++): ?>
          <span class="account-orbit absolute inset-0 m-auto h-full w-[57%] rounded-[50%] border border-current/40"
            style="transform: translateX(<?= e(($index - 13.5) * 2.7); ?>%) rotate(<?= e($index * 3); ?>deg)"></span>
        <?php endfor; ?>
      </div>
    </div>
    <p class="account-print-title relative max-w-[11ch] text-5xl font-medium tracking-tight
      lg:text-[clamp(3rem,5vw,6rem)] lg:leading-none">Room to create.</p>
    <?php component('glow', [
      'preset'  => 'nebula',
      'class'   => 'account-light grid min-h-80 content-end p-container-xl lg:row-start-1 lg:p-gutter-lg',
      'content' => ob_get_clean(),
    ]); ?>
  <?php endif; ?>

  <?php if ($register): ?>
    <?php foreach ($policies as $key => [$label, $text]): ?>
      <?php component('dialog', [
        'id'          => $prefix . '-' . $key,
        'size'        => 'sm',
        'title'       => $label,
        'description' => $text,
      ]); ?>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
