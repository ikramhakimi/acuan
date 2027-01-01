<?php

/** Props of a button that opens a toast. */
$opener = fn (string $label, array $toast) => [
  'label'      => $label,
  'variant'    => 'secondary',
  'class'      => 'js-toast-open',
  'attributes' => ['data-toast' => json_encode($toast)],
];

$long_message = 'We sent the invoice to accounts@example.com and a copy to everyone who follows the project. '
  . 'Replies go to your inbox, and you can send it again from the Invoices page.';

$variant_toasts = [
  ['message' => 'Your export has started', 'variant' => 'info'],
  ['message' => 'Changes saved', 'variant' => 'success'],
  ['message' => 'You have 2 invites left', 'variant' => 'warning'],
  ['message' => 'Message not sent', 'variant' => 'danger'],
];

$content_toasts = [
  ['title' => 'Invite sent', 'message' => 'Sam Lee can join until Friday.', 'variant' => 'success'],
  ['message' => 'Project archived', 'variant' => 'success', 'action' => ['label' => 'Undo']],
  ['message' => 'Report ready', 'variant' => 'info', 'action' => ['label' => 'View Report', 'href' => '#']],
  ['title' => 'Invoice sent', 'message' => $long_message, 'variant' => 'success', 'action' => ['label' => 'Undo']],
  ['message' => 'Link copied', 'variant' => 'success', 'dismissible' => false],
];

$in_color = fn (array $toast) => ['tone' => 'color'] + $toast;

// A function, so the variables of item.php stay out of this file.
$render_all_toasts = function (array $toast_groups): string {
  ob_start();
  include __DIR__ . '/all-toasts.php';
  return ob_get_clean();
};

$all_toasts = $render_all_toasts([
  'Dark'                => $variant_toasts,
  'Full color'          => array_map($in_color, $variant_toasts),
  'Dark, content'       => $content_toasts,
  'Full color, content' => array_map($in_color, $content_toasts),
]);

ob_start();
include __DIR__ . '/generator.php';
$generator = ob_get_clean();

// The demo has no session, so the result of the form is in the address.
$is_saved    = ($_GET['toast_demo'] ?? '') === 'saved';
$reload_form = '<p>The page loads again, then the toast from the server shows.</p>'
  . '<input type="hidden" name="toast_demo" value="saved">'
  . ($is_saved ? component_html('toast', ['toasts' => [['message' => 'Profile updated', 'variant' => 'success']]]) : '');

return [
  'title'         => 'Toast',
  'description'   => 'Short message that confirms an action, then leaves. Focus stays where it is.',
  'demo'          => [
    'component' => 'button',
    'items'     => [
      $opener('Archive Project', [
        'message' => 'Project archived',
        'variant' => 'success',
        'action'  => ['label' => 'Undo'],
      ]),
    ],
    'code'      => <<<'CODE'
<?php component('button', [
  'label'      => 'Archive Project',
  'variant'    => 'secondary',
  'class'      => 'js-toast-open',
  'attributes' => [
    'data-toast' => json_encode([
      'message' => 'Project archived',
      'variant' => 'success',
      'action'  => ['label' => 'Undo'],
    ]),
  ],
]); ?>
CODE,
  ],
  'usage'         => [
    'code'  => <<<'CODE'
// Once per page, at the end of <body> in the layout:
<?php component('toast'); ?>

// In a script that is part of scripts/app.js:
import { show_toast } from "../components/toast/toast.js";

show_toast({ message: "Changes saved", variant: "success" });

// In any other script:
document.dispatchEvent(new CustomEvent("toast-show", {
  detail: { message: "Changes saved", variant: "success" },
}));
CODE,
    'notes' => [
      'Use it to confirm something people just did, when missing the message does no harm.',
      'Use Alert when people must read it, fix something or come back to it. Errors in a form stay in Alert or on the field.',
      'Say what happened in a few words, such as “Changes saved”. Add a title only when the message needs two parts.',
      'Offer the action somewhere else too, because a toast can be missed.',
      'Use one position in a project. Bottom right is the default. Choose one that does not cover the buttons of your drawers.',
      'Text from PHP and from scripts is escaped, so it is safe to show names and other input.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['toaster', 'Invisible layer over the page, with a list for each position. Clicks go through it.'],
    'parts' => [
      ['toast', 'Dark glass, or the color of the variant with tone. The newest one is closest to the edge of the screen.'],
      ['icon', 'One shape and color per variant. Screen readers hear Information, Success, Warning or Error.'],
      ['title', 'Optional. Short summary in bold.'],
      ['message', 'What happened.'],
      ['action', 'Optional button or link. Moves below the message when there is no room beside it.'],
      ['dismiss', 'Button that closes the toast. Optional when the toast closes by itself.'],
      ['announcer', 'Hidden text that screen readers read when a toast opens.'],
    ],
  ],
  'accessibility' => [
    'Focus does not move when a toast opens. F8 moves it to the newest toast with a button, and F8 again moves it back.',
    'Info, success and warning wait until the screen reader is done. Danger interrupts it.',
    'Escape closes the toast that has focus. Inside a dialog, a second Escape closes the dialog.',
    'When a toast with focus closes, focus goes back to where it was. If that is gone, it goes to the dialog or main content.',
    'The timers of all toasts wait during hover, while a toast has focus, and while the browser tab is hidden.',
    'Danger, and a toast with an action, stay until someone closes them, unless you set a duration.',
    'While a dialog is open, toasts move into it. They stay visible, announced and clickable, and move back when it closes.',
    'With reduced motion, toasts appear, move and leave at once.',
    'Without JavaScript, a message from the server stays at the bottom of the screen and ends up below the content. '
      . 'The dismiss button and action buttons are hidden, and links still work.',
  ],
  'examples'      => [
    [
      'title'       => 'All toasts',
      'description' => 'Every variant, tone and kind of content at a glance. These stay on the page and their buttons do '
        . 'nothing. Use the examples below to open real ones.',
      'component'   => 'card',
      'items'       => [['content' => $all_toasts, 'tone' => 'plain', 'padding' => 'sm', 'class' => 'w-full']],
      'code'        => <<<'CODE'
// Variants: info, success, warning or danger. Add tone: "color" to any of them for full color.
show_toast({ message: "Changes saved", variant: "success" });
show_toast({ message: "Changes saved", variant: "success", tone: "color" });

// Title
show_toast({ title: "Invite sent", message: "Sam Lee can join until Friday.", variant: "success" });

// Action button, or a link with href
show_toast({ message: "Project archived", variant: "success", action: { label: "Undo" } });
show_toast({ message: "Report ready", variant: "info", action: { label: "View Report", href: "/report" } });

// Without the dismiss button
show_toast({ message: "Link copied", variant: "success", dismissible: false });
CODE,
    ],
    [
      'title'       => 'Generator',
      'description' => 'Choose the options, try the toast, then copy the code.',
      'component'   => 'card',
      'items'       => [['content' => $generator, 'tone' => 'plain', 'padding' => 'sm', 'class' => 'w-full']],
      'code'        => <<<'CODE'
<?php component('button', [
  'label'      => 'Show Toast',
  'class'      => 'js-toast-open',
  'attributes' => [
    'data-toast' => json_encode([
      'message'  => 'Changes saved',
      'variant'  => 'success',
      'position' => 'bottom-right', // The default
      'duration' => 5000, // Milliseconds. 0 stays until dismissed.
    ]),
  ],
]); ?>
CODE,
    ],
    [
      'title'       => 'Variants',
      'description' => 'Danger stays until someone closes it. Warning stays at least 15 seconds, the others at least 5. Longer messages stay longer.',
      'component'   => 'button',
      'items'       => [
        $opener('Info', ['message' => 'Your export has started', 'variant' => 'info']),
        $opener('Success', ['message' => 'Changes saved', 'variant' => 'success']),
        $opener('Warning', ['message' => 'You have 2 invites left', 'variant' => 'warning']),
        $opener('Danger', ['message' => 'Message not sent', 'variant' => 'danger']),
      ],
    ],
    [
      'title'       => 'Full color',
      'description' => 'Set tone to color on the toaster for every toast, or on one toast. Dark is the default.',
      'component'   => 'button',
      'items'       => [
        $opener('Info', ['message' => 'Your export has started', 'variant' => 'info', 'tone' => 'color']),
        $opener('Success', [
          'title'   => 'Invite sent',
          'message' => 'Sam Lee can join until Friday.',
          'variant' => 'success',
          'tone'    => 'color',
        ]),
        $opener('Warning', ['message' => 'You have 2 invites left', 'variant' => 'warning', 'tone' => 'color']),
        $opener('Danger', [
          'message' => 'Message not sent',
          'variant' => 'danger',
          'tone'    => 'color',
          'action'  => ['label' => 'Try Again'],
        ]),
      ],
      'code'        => <<<'CODE'
// For every toast, in the layout:
<?php component('toast', ['tone' => 'color']); ?>

// For one toast:
show_toast({ message: "Your export has started", variant: "info", tone: "color" });
CODE,
    ],
    [
      'title'       => 'Title, action and long message',
      'description' => 'An action with a label only closes the toast. Add href for a link, or name to handle it in a script.',
      'component'   => 'button',
      'items'       => [
        $opener('With Title', [
          'title'   => 'Invite sent',
          'message' => 'Sam Lee can join until Friday.',
          'variant' => 'success',
        ]),
        $opener('With Link', [
          'message' => 'Report ready',
          'variant' => 'info',
          'action'  => ['label' => 'View Report', 'href' => '#example-title-action-and-long-message'],
        ]),
        $opener('Long Message', [
          'title'   => 'Invoice sent',
          'message' => $long_message,
          'variant' => 'success',
          'action'  => ['label' => 'Undo'],
        ]),
        $opener('Without Dismiss', [
          'message'     => 'Link copied',
          'variant'     => 'success',
          'dismissible' => false,
        ]),
      ],
    ],
    [
      'title'       => 'Over a dialog',
      'description' => 'The first button opens a toast while the dialog stays open. The second closes the dialog and confirms.',
      'component'   => 'dialog',
      'items'       => [
        [
          'id'          => 'toast-dialog',
          'title'       => 'Share project',
          'description' => 'Anyone with the link can view it.',
          'trigger'     => ['label' => 'Open Dialog', 'variant' => 'secondary'],
          'actions'     => [
            $opener('Copy Link', ['message' => 'Link copied', 'variant' => 'success']),
            [
              'label'      => 'Save and Close',
              'class'      => 'js-dialog-close js-toast-open',
              'attributes' => ['data-toast' => json_encode(['message' => 'Sharing updated', 'variant' => 'success'])],
            ],
          ],
        ],
      ],
    ],
    [
      'title'       => 'After a reload',
      'description' => 'Save the message in the session, redirect, then pass it to the toaster. This demo keeps it in the '
        . 'address instead, so refreshing the page shows it again.',
      'component'   => 'form',
      'items'       => [
        [
          'method'  => 'get',
          'action'  => '#example-after-a-reload',
          'class'   => 'max-w-narrow',
          'content' => $reload_form,
          'actions' => [['label' => 'Save Profile', 'type' => 'submit']],
        ],
      ],
      'code'        => <<<'CODE'
<?php
// After saving the form. The page must have called session_start().
$_SESSION['toasts'][] = ['message' => 'Profile updated', 'variant' => 'success'];
header('Location: ' . url('profile'), true, 303);
exit;

// At the end of <body> in the layout. Removing the messages makes each one show once.
$toasts = $_SESSION['toasts'] ?? [];
unset($_SESSION['toasts']);
component('toast', ['toasts' => $toasts]);
CODE,
    ],
    [
      'title'       => 'Action in a script',
      'description' => 'on_click runs when the action is pressed. For a toast from a button or the server, give the action '
        . 'a name and listen for toast-action. The toast closes after both. The preview does not include this script.',
      'component'   => 'button',
      'items'       => [
        $opener('Delete File', [
          'message'  => 'site-plan.pdf deleted',
          'variant'  => 'success',
          'duration' => 10000,
          'action'   => ['label' => 'Undo', 'name' => 'restore-file'],
        ]),
      ],
      'code'        => <<<'CODE'
const toast = show_toast({
  message: "site-plan.pdf deleted",
  variant: "success",
  duration: 10000,
  action: { label: "Undo", on_click: restore_file },
});

// Closes it early, such as when the file is restored somewhere else.
toast.close();

// With 'action' => ['label' => 'Undo', 'name' => 'restore-file'] in PHP:
document.addEventListener("toast-action", (event) => {
  if (event.detail.name === "restore-file") restore_file();
});
CODE,
    ],
  ],
  'related'       => ['alert', 'announcement', 'dialog', 'button'],
  'props'         => [
    ['toasts', 'array', '[]', 'Messages from the server, oldest first. Each one takes the options below.'],
    ['position', 'string', "'bottom-right'", 'bottom-right, bottom-center, bottom-left, top-right, top-center or top-left. Phones use only the top or bottom.'],
    ['tone', 'string', "'dark'", 'dark, or color to fill each toast with the color of its variant.'],
    ['limit', 'int', '3', 'Most toasts in one position. A new one replaces the oldest that closes by itself, then the oldest that stays.'],
    ['preview', 'bool', 'false', 'Shows it open in the page. For docs only. The actions work, but the toasts do not close.'],
    ['toast: message', 'string', "''", 'What happened. Required.'],
    ['toast: title', 'string', "''", 'Short summary above the message.'],
    ['toast: variant', 'string', "'info'", 'info, success, warning or danger.'],
    ['toast: tone', 'string', "''", 'Tone of this toast, instead of the one of the toaster.'],
    ['toast: action', 'array', '[]', 'label, plus optional href or name. In JavaScript also on_click.'],
    ['toast: duration', 'int', 'null', 'Milliseconds, or 0 to stay until dismissed. Without it, danger and a toast with an action stay, and for the others the variant and the length of the text decide.'],
    ['toast: dismissible', 'bool', 'true', 'Shows the dismiss button. A toast that stays always has one.'],
    ['toast: position', 'string', "''", 'Position of this toast, instead of the one of the toaster.'],
  ],
];
