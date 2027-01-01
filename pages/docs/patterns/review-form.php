<?php ob_start(); ?>
<div class="grid gap-item">
  <?php component('rating', ['legend' => 'Your rating', 'name' => 'pattern_rating', 'value' => 4]); ?>
  <?php component('textarea', [
    'label' => 'Your review',
    'name'  => 'pattern_review',
    'rows'  => 3,
    'hint'  => 'What should other people know before they buy?',
  ]); ?>
  <?php component('button', ['label' => 'Post Review']); ?>
</div>
<?= $pattern_card(['title' => 'How is the Round Stool?', 'content' => ob_get_clean()]); ?>
