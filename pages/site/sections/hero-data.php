<?php
// Data shared by the hero variations.

// AI-generated pictures for the mockup.
$patient_avatars = [];
foreach (['male-02', 'male-07', 'male-14'] as $index => $file) {
  $patient_avatars[] = ['name' => 'Patient ' . ($index + 1), 'src' => asset('images/avatars/' . $file . '.jpeg')];
}

// Sample copy and an AI-generated picture. Replace with a real, approved patient testimonial before launch.
$testimonial = [
  'quote' => 'I wore a cap for years to hide my hairline. The doctor was honest about what to expect each month, '
    . 'and now I style my hair without thinking twice.',
  'name'  => 'Amir Hakim',
  'meta'  => 'Hair transplant · 12 months on',
  'photo' => asset('images/avatars/male-12.jpeg'),
];

// One "after" picture for each month. The placeholders are dark enough for the white tab text.
$month_tabs = [];
foreach ([3, 6, 12] as $month) {
  $month_tabs[] = ['label' => 'Month ' . $month, 'after' => ['content' => '<div class="size-full bg-control"></div>']];
}
