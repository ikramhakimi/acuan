<?php
/**
 * Component: reply composer
 * Purpose:   Reply to the doctor's question in one box, as in a chat: the text, a photo and the send button.
 * Structure: Form > alert with a dismiss button, input group (textarea, then a bar with the buttons), file input
 *            (visually hidden), deadline. Made for the dark frame on the account overview.
 *            Not the form component: its error summary, red borders and field errors are too much for one box on a dark
 *            frame. The alert shows every error instead. The checks and the photo are in reply-composer.js.
 * Data:      $question is a record of account_assessments(). $text and $errors come from read_assessment_reply().
 */
function reply_composer(array $question, string $text, array $errors): void
{
  // A white box on a dark frame: the label and the field error are for screen readers, because the alert shows the error.
  // The focus line is inside the box, where it has a white background. The box grows with the text.
  $box_classes = class_names(
    // grid-cols-1 lets a long file name shorten instead of making the box wider.
    'grid-cols-1 [&_.field-label]:sr-only [&_.field-error]:sr-only',
    '[&_.input-group-box]:rounded-container [&_.input-group-box]:border-transparent!',
    '[&_.input-group-box]:-outline-offset-2 [&_.input-group-box]:outline-ring',
    '[&_.input-group-control]:field-sizing-content',
    '[&_.input-group-control]:min-h-24 [&_.input-group-control]:max-h-60 [&_.input-group-control]:resize-none',
    '[&_.input-group-control]:px-container [&_.input-group-control]:pt-container',
    '[&_.input-group-bottom]:flex-nowrap [&_.input-group-bottom]:px-related [&_.input-group-bottom]:pb-related'
  );

  ?>
  <form
    class="reply-composer mt-related grid w-full grid-cols-1 gap-related js-reply-composer"
    method="post"
    action="<?= e(url('account') . '#question'); ?>"
    enctype="multipart/form-data"
  >
    <div
      class="reply-composer-alert flex items-start justify-between gap-item rounded-container bg-danger-subtle py-related pr-related pl-container text-danger js-reply-alert"
      role="alert"
      <?= attributes(['hidden' => $errors === []]); ?>
    >
      <p class="min-w-0 py-tight font-medium text-pretty whitespace-pre-line js-reply-alert-message"><?= e(implode("\n", $errors)); ?></p>
      <?php component('button', [
        'label'     => 'Dismiss',
        'icon'      => 'x',
        'icon_only' => true,
        'variant'   => 'ghost',
        'size'      => 'sm',
        'class'     => 'shrink-0 text-danger! hover:bg-danger-soft! js-reply-alert-dismiss',
      ]); ?>
    </div>
    <?php
    component('input-group', [
      'label'      => 'Your reply',
      'name'       => 'reply',
      'value'      => $text,
      'error'      => $errors['reply'] ?? '',
      'required'   => true,
      'multiline'  => true,
      'class'      => $box_classes,
      // No maxlength: the browser would cut a pasted reply without a word. The server says when it is too long.
      'attributes' => [
        'placeholder' => 'Write your reply…',
        'data-error'  => 'Write a reply to the doctor’s question.',
      ],
      'bottom'     => [
        [
          'label'   => 'Attach Photo',
          'icon'    => 'image',
          'variant' => 'secondary',
          'size'    => 'md',
          'class'   => 'js-reply-attach',
        ],
        [
          'text'  => 'JPG or PNG, up to 5 MB',
          'class' => 'block! min-h-0! min-w-0 truncate pl-related text-sm text-muted max-sm:sr-only js-reply-file',
        ],
        [
          'label'      => 'Remove photo',
          'icon'       => 'x',
          'icon_only'  => true,
          'size'       => 'md',
          'class'      => 'js-reply-remove',
          'attributes' => ['hidden' => true],
        ],
        ['label' => 'Send Reply', 'type' => 'submit', 'variant' => 'primary', 'size' => 'md', 'class' => 'ml-auto'],
      ],
    ]);
    component('input', [
      'label'      => 'Photo (optional)',
      'name'       => 'photo',
      'type'       => 'file',
      'error'      => $errors['photo'] ?? '',
      'class'      => 'relative [&_.field-label]:sr-only [&_.input-control]:sr-only [&_.field-error]:sr-only',
      'attributes' => ['accept' => 'image/jpeg,image/png', 'tabindex' => '-1', 'data-max-size' => REPLY_PHOTO_BYTES],
    ]);
    ?>
    <input type="hidden" name="assessment" value="<?= e($question['number']); ?>">
    <p class="px-container pb-related text-pretty text-on-inverse-muted">
      Reply by <?= e($question['reply_by']); ?> to keep this assessment open.
    </p>
  </form>
  <?php
}
