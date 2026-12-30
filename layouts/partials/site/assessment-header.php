<?php
/**
 * Header of the assessment. From lg: brand, Back with progress, and Help. Below lg, Help and Exit are in a drawer.
 * assessment.js updates the progress, makes Back go to the previous question, and clears the answers on Exit.
 * Data: $assessment_header with back_href, status, percent (0 to 100) and help_href. Optional: progress_label, exit_label,
 *       exit_href, and exit_class, which is empty when there are no answers in the browser to clear.
 */
$assessment_header += [
  'progress_label' => 'Assessment progress',
  'exit_label'     => 'Exit Assessment',
  'exit_href'      => url(),
  'exit_class'     => 'js-assessment-exit',
];
$percent = $assessment_header['percent'];

$progress_attributes = [
  'role'           => 'progressbar',
  'aria-label'     => $assessment_header['progress_label'],
  'aria-valuemin'  => '0',
  'aria-valuemax'  => '100',
  'aria-valuenow'  => (string) $percent,
  'aria-valuetext' => $assessment_header['status'],
];

$new_tab = ['target' => '_blank', 'rel' => 'noopener'];
?>
<header class="assessment-header sticky top-0 z-sticky w-full bg-background">
  <div class="assessment-header-bar mx-auto flex w-full max-w-wide items-center gap-item px-item py-row-y-md lg:px-gutter">
    <div class="assessment-brand hidden flex-1 lg:block">
      <?php component('link', [
        'label'   => 'RR HairClinic',
        'href'    => url(),
        'variant' => 'standalone',
        'class'   => 'text-lg font-semibold text-strong',
      ]); ?>
    </div>
    <div class="assessment-status flex w-full min-w-0 max-w-medium flex-1 items-center gap-related max-lg:max-w-none lg:flex-none">
      <?php component('button', [
        'label'     => 'Back',
        'variant'   => 'secondary',
        'size'      => 'lg',
        'href'      => $assessment_header['back_href'],
        'icon'      => 'arrow-left',
        'icon_only' => true,
        'class'     => 'js-assessment-back',
      ]); ?>
      <div
        class="assessment-progress flex h-control-lg min-w-0 flex-1 items-center justify-between gap-item rounded-control bg-muted px-control-x-md js-assessment-progress"
        <?= attributes($progress_attributes); ?>
      >
        <span class="assessment-progress-step truncate js-assessment-step-label"><?= e($assessment_header['status']); ?></span>
        <span class="assessment-progress-meter flex shrink-0 items-center gap-related font-medium text-strong tabular-nums">
          <svg class="size-5 -rotate-90" viewBox="0 0 20 20" fill="none" stroke-width="2.5" aria-hidden="true">
            <circle class="stroke-field" cx="10" cy="10" r="8"></circle>
            <circle
              class="stroke-primary transition-[stroke-dashoffset] duration-slow ease-move motion-reduce:transition-none js-assessment-ring"
              cx="10"
              cy="10"
              r="8"
              pathLength="100"
              stroke-dasharray="100"
              stroke-dashoffset="<?= 100 - $percent; ?>"
            ></circle>
          </svg>
          <span><span class="js-assessment-percent"><?= $percent; ?></span>%<span class="max-sm:hidden"> complete</span></span>
        </span>
      </div>
    </div>
    <div class="assessment-help hidden flex-1 justify-end lg:flex">
      <?php component('button', [
        'label'      => 'Help',
        'variant'    => 'ghost',
        'href'       => $assessment_header['help_href'],
        'icon'       => 'message-square',
        'attributes' => $new_tab + ['aria-label' => 'Help on WhatsApp (opens in a new tab)'],
      ]); ?>
    </div>
    <?php component('button', [
      'label'      => 'More options',
      'variant'    => 'secondary',
      'size'       => 'lg',
      'icon'       => 'ellipsis',
      'icon_only'  => true,
      'class'      => 'lg:hidden js-dialog-open',
      'attributes' => ['aria-haspopup' => 'dialog', 'data-dialog' => 'assessment-menu'],
    ]); ?>
  </div>
</header>
<?php component('drawer', [
  'id'                => 'assessment-menu',
  'title'             => 'How can we help?',
  'description'       => 'Exiting clears your answers.',
  'side'              => 'bottom',
  'close_on_backdrop' => true,
  'actions'           => [
    [
      'label'      => 'Contact Support',
      'variant'    => 'secondary',
      'size'       => 'lg',
      'href'       => $assessment_header['help_href'],
      'icon'       => 'message-square',
      'class'      => 'w-full',
      'attributes' => $new_tab + ['aria-label' => 'Contact Support on WhatsApp (opens in a new tab)'],
    ],
    [
      'label'   => $assessment_header['exit_label'],
      'variant' => 'secondary',
      'size'    => 'lg',
      'href'    => $assessment_header['exit_href'],
      'class'   => class_names('w-full', $assessment_header['exit_class']),
    ],
  ],
]); ?>
