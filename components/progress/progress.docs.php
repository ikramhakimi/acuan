<?php

$uploads = [
  ['label' => 'site-plan.pdf', 'value' => 5.2, 'max' => 8, 'value_text' => '5.2 of 8 MB', 'size' => 'sm'],
  ['label' => 'front-view.jpg', 'value' => 100, 'value_text' => 'Uploaded', 'variant' => 'success', 'size' => 'sm'],
  [
    'label'      => 'walkthrough.mp4',
    'value'      => 38,
    'value_text' => 'Failed',
    'hint'       => 'The connection was lost. Choose the file again to retry.',
    'variant'    => 'danger',
    'size'       => 'sm',
  ],
];

$uploads_html = '<div class="grid gap-item">'
  . implode('', array_map(fn ($upload) => component_html('progress', $upload), $uploads))
  . '</div>';

return [
  'title'         => 'Progress',
  'description'   => 'Bar that shows how much of a task is done, such as an upload or a quiz.',
  'demo'          => [
    'items' => [
      ['label' => 'Uploading 12 photos', 'value' => 64, 'hint' => 'About 2 minutes left', 'class' => 'max-w-narrow'],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('progress', [
  'label' => 'Storage used',
  'value' => $used_gb,
  'max'   => $total_gb,
]); ?>
CODE,
    'notes' => [
      'Use it when people wait for a task or work through one. For a state without an amount, use Status.',
      'Name the task in the label, such as “Uploading 12 photos”, not only “Loading”.',
      'Leave value out only while the amount is not known. Set it as soon as you can measure it.',
      'The percentage is rounded down, so 100% shows only when the task is done.',
      'For a short wait after a button press, use the loading state of Button.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['progress', '<div> as wide as the space around it. Holds the variant.'],
    'parts' => [
      ['label', 'Name of the task. Can be hidden from view.'],
      ['value', 'The amount as text. Can be hidden from view.'],
      ['track', 'The full length of the bar. Has the progressbar role.'],
      ['fill', 'The part that is done. The variant sets the color.'],
      ['hint', 'Optional text, such as the time left or what went wrong.'],
    ],
  ],
  'accessibility' => [
    'The track is a progressbar with the label as its name and the value as text. Always set a label.',
    'The visible label and value are hidden from screen readers, so they are not read twice.',
    'Color is only an extra cue. Say “Uploaded” or “Failed” in value_text when you change the variant.',
    'Screen readers do not announce each change. When the task ends, put a short message in an element with role status.',
    'With reduced motion, the fill changes at once, and an unknown amount shows still stripes instead of a moving bar. '
      . 'The stripes of a striped bar stop too.',
  ],
  'examples'      => [
    [
      'title'       => 'Sizes',
      'description' => 'Use sm in lists and cards, and lg when the task is the main thing on the page.',
      'items'       => [
        ['label' => 'Small', 'value' => 40, 'size' => 'sm', 'class' => 'max-w-narrow'],
        ['label' => 'Medium', 'value' => 40, 'size' => 'md', 'class' => 'max-w-narrow'],
        ['label' => 'Large', 'value' => 40, 'size' => 'lg', 'class' => 'max-w-narrow'],
      ],
    ],
    [
      'title'       => 'Variants',
      'description' => 'Primary or info while the task runs, then success or danger for the result. '
        . 'Warning is for an amount close to its limit. The text must say the same.',
      'items'       => [
        ['label' => 'Syncing calendar', 'value' => 45, 'variant' => 'info', 'class' => 'max-w-narrow'],
        [
          'label'      => 'Storage',
          'value'      => 9.2,
          'max'        => 10,
          'value_text' => '9.2 of 10 GB used',
          'hint'       => 'Almost full. Delete files you no longer need.',
          'variant'    => 'warning',
          'class'      => 'max-w-narrow',
        ],
        ['label' => 'Importing contacts', 'value' => 72, 'class' => 'max-w-narrow'],
        [
          'label'      => 'Importing contacts',
          'value'      => 100,
          'value_text' => 'Imported',
          'variant'    => 'success',
          'class'      => 'max-w-narrow',
        ],
        [
          'label'      => 'Importing contacts',
          'value'      => 72,
          'value_text' => 'Stopped',
          'hint'       => 'Row 184 has no email address. Add one, then import the file again.',
          'variant'    => 'danger',
          'class'      => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Value position',
      'description' => 'Top is the default. End suits a bar with a hidden label, on one line. Floating follows the fill.',
      'items'       => [
        ['label' => 'Top', 'value' => 30, 'value_position' => 'top', 'class' => 'max-w-narrow'],
        [
          'label'          => 'End',
          'label_hidden'   => true,
          'value'          => 55,
          'value_position' => 'end',
          'class'          => 'max-w-narrow',
        ],
        ['label' => 'Floating', 'value' => 80, 'value_position' => 'floating', 'class' => 'max-w-narrow'],
      ],
    ],
    [
      'title'       => 'Striped',
      'description' => 'Moving stripes show that a slow task is still running when the number stands still. '
        . 'They leave when the variant becomes success or danger.',
      'items'       => [
        ['label' => 'Converting video', 'value' => 62, 'striped' => true, 'size' => 'lg', 'class' => 'max-w-narrow'],
      ],
    ],
    [
      'title'       => 'Steps',
      'description' => 'One part for each unit of max, for up to about 12 steps. Value counts the completed steps.',
      'items'       => [
        ['label' => 'Questions answered', 'value' => 3, 'max' => 5, 'steps' => true, 'class' => 'max-w-narrow'],
      ],
    ],
    [
      'title'       => 'Unknown amount',
      'description' => 'Without a value, a short bar keeps moving. Use value_text or hint to say what is happening.',
      'items'       => [
        ['label' => 'Preparing your export', 'hint' => 'Counting the records', 'class' => 'max-w-narrow'],
      ],
    ],
    [
      'title'       => 'Value text',
      'description' => 'Replaces the percentage when the real amount says more.',
      'items'       => [
        [
          'label'      => 'Storage',
          'value'      => 7.5,
          'max'        => 10,
          'value_text' => '7.5 of 10 GB used',
          'class'      => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Bar only',
      'description' => 'Hide the label and value when the text beside the bar already says them. Screen readers still get both.',
      'items'       => [
        [
          'label'        => 'Profile completed',
          'label_hidden' => true,
          'value'        => 80,
          'value_hidden' => true,
          'class'        => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Uploads in a card',
      'description' => 'One bar per file, each with its own result.',
      'component'   => 'card',
      'items'       => [
        ['title' => 'Project files', 'class' => 'w-full max-w-narrow', 'content' => $uploads_html],
      ],
      'code'        => <<<'CODE'
<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('progress', [
    'label'      => 'site-plan.pdf',
    'value'      => 5.2,
    'max'        => 8,
    'value_text' => '5.2 of 8 MB',
    'size'       => 'sm',
  ]); ?>
  <?php component('progress', [
    'label'      => 'front-view.jpg',
    'value'      => 100,
    'value_text' => 'Uploaded',
    'variant'    => 'success',
    'size'       => 'sm',
  ]); ?>
  <?php component('progress', [
    'label'      => 'walkthrough.mp4',
    'value'      => 38,
    'value_text' => 'Failed',
    'hint'       => 'The connection was lost. Choose the file again to retry.',
    'variant'    => 'danger',
    'size'       => 'sm',
  ]); ?>
</div>
<?php component('card', [
  'title'   => 'Project files',
  'class'   => 'w-full max-w-narrow',
  'content' => ob_get_clean(),
]); ?>
CODE,
    ],
    [
      'title'       => 'Update from JavaScript',
      'description' => 'Send a progress-set event with the parts that changed. A value of null means the amount is not known. '
        . 'The preview does not include this script.',
      'items'       => [
        [
          'label'      => 'Uploading brochure.pdf',
          'value'      => 0,
          'class'      => 'max-w-narrow',
          'attributes' => ['id' => 'upload-progress'],
        ],
      ],
      'code'        => <<<'CODE'
<?php component('progress', [
  'label'      => 'Uploading brochure.pdf',
  'value'      => 0,
  'class'      => 'max-w-narrow',
  'attributes' => ['id' => 'upload-progress'],
]); ?>

// In your own JavaScript file:
const progress = document.querySelector("#upload-progress");

function set_progress(detail) {
  progress.dispatchEvent(new CustomEvent("progress-set", { bubbles: true, detail }));
}

// request is your XMLHttpRequest.
request.upload.addEventListener("progress", (event) => {
  set_progress({ value: event.loaded, max: event.total });
});

request.addEventListener("load", () => {
  if (request.status === 200) set_progress({ value_text: "Uploaded", variant: "success" });
  else set_progress({ value_text: "Failed", hint: "Choose the file again to retry.", variant: "danger" });
});
CODE,
    ],
  ],
  'related'       => ['file-upload', 'quiz', 'status', 'shimmer'],
  'props'         => [
    ['label', 'string', "''", 'Name of the task. Always set one.'],
    ['label_hidden', 'bool', 'false', 'Hides the label from view. Screen readers still read it.'],
    ['value', 'number or null', 'null', 'Amount done, from 0 to max. Null means the amount is not known.'],
    ['max', 'number', '100', 'The amount when the task is done.'],
    ['steps', 'bool', 'false', 'Splits the bar into one part per unit of max. Max must be a whole number.'],
    ['value_text', 'string', "''", 'Text instead of the percentage, or of “3 of 5” with steps.'],
    ['value_hidden', 'bool', 'false', 'Hides the value from view. Screen readers still read it.'],
    ['value_position', 'string', "'top'", 'top, end or floating.'],
    ['hint', 'string', "''", 'Text below the bar.'],
    ['variant', 'string', "'primary'", 'primary, info, success, warning or danger.'],
    ['striped', 'bool', 'false', 'Adds moving stripes while the task runs.'],
    ['size', 'string', "'md'", 'sm (4px), md (8px) or lg (12px). Sets the height of the bar.'],
    ['class', 'string', "''", 'Extra layout classes.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the root element.'],
  ],
];
