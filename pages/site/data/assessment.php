<?php

// Hair assessment: 10 questions, one per screen. Used by the two assessment pages.
// Sample questions from the Wireland project: a doctor must confirm them before launch.
//
// questions: name => question. Names and answer values are saved in the browser, so keep them stable.
//   multiple:  several answers. A single answer moves on by itself.
//   optional:  can be left empty with "I'm Not Sure".
//   exclusive: the answer that clears all others, such as "None of these".
// help_href: WhatsApp chat. Confirm the number before launch.
$help_text = 'Hi RR HairClinic, I have a question about the hair assessment.';

return [
  'help_href' => 'https://wa.me/601116741858?text=' . rawurlencode($help_text),
  'questions' => [
    'sex'      => [
      'title'       => 'What was your sex at birth?',
      'description' => 'Hair loss patterns can differ, so this helps us read your answers correctly.',
      'options'     => [
        'male'   => 'Male',
        'female' => 'Female',
      ],
    ],
    'age'      => [
      'title'   => 'How old are you?',
      'options' => [
        '18-24' => '18–24',
        '25-34' => '25–34',
        '35-44' => '35–44',
        '45-54' => '45–54',
        '55+'   => '55 or older',
      ],
    ],
    'changes'  => [
      'title'       => 'What changes have you noticed in your hair?',
      'description' => 'Select all that apply.',
      'multiple'    => true,
      'options'     => [
        'hairline' => 'Receding hairline',
        'crown'    => 'Thinning at the crown',
        'overall'  => 'Overall thinning',
        'part'     => 'Wider parting',
        'shedding' => 'More hair falling out',
        'patches'  => 'Round or patchy bald spots',
        'breakage' => 'Dry hair or breakage',
      ],
    ],
    'duration' => [
      'title'   => 'When did you first notice these changes?',
      'options' => [
        'under-6m' => 'Less than 6 months ago',
        '6-12m'    => '6 to 12 months ago',
        '1-3y'     => '1 to 3 years ago',
        'over-3y'  => 'More than 3 years ago',
      ],
    ],
    'progress' => [
      'title'   => 'How have these changes progressed over the past year?',
      'options' => [
        'fast'   => 'Getting worse quickly',
        'slow'   => 'Getting worse slowly',
        'stable' => 'Staying about the same',
        'unsure' => 'I haven’t noticed',
      ],
    ],
    'family'   => [
      'title'       => 'Does anyone in your family have hair loss?',
      'description' => 'Select all that apply.',
      'multiple'    => true,
      'optional'    => true,
      'exclusive'   => 'none',
      'options'     => [
        'father'   => 'Father or his side of the family',
        'mother'   => 'Mother or her side of the family',
        'siblings' => 'Brothers or sisters',
        'none'     => 'No one that I know of',
      ],
    ],
    'scalp'    => [
      'title'       => 'How would you describe your scalp?',
      'description' => 'Select all that apply.',
      'multiple'    => true,
      'optional'    => true,
      'exclusive'   => 'normal',
      'options'     => [
        'oily'      => 'Oily',
        'dry'       => 'Dry or tight',
        'itchy'     => 'Itchy',
        'flaky'     => 'Flaky',
        'sensitive' => 'Sensitive',
        'normal'    => 'No concerns',
      ],
    ],
    'tried'    => [
      'title'       => 'Have you tried anything for your hair?',
      'description' => 'Select all that apply.',
      'multiple'    => true,
      'exclusive'   => 'none',
      'options'     => [
        'shampoo'     => 'Hair loss shampoo',
        'minoxidil'   => 'Minoxidil',
        'finasteride' => 'Finasteride',
        'supplements' => 'Hair supplements',
        'clinic'      => 'Clinic treatment, such as PRP',
        'none'        => 'Nothing yet',
      ],
    ],
    'health'   => [
      'title'       => 'Do any of these apply to you?',
      'description' => 'Select all that apply. A clinician may ask about these before suggesting treatment.',
      'multiple'    => true,
      'exclusive'   => 'none',
      'options'     => [
        'pregnant'    => 'Pregnant, breastfeeding or planning a pregnancy',
        'thyroid'     => 'Thyroid condition',
        'illness'     => 'Major illness or surgery in the past 6 months',
        'stress'      => 'High stress in the past 6 months',
        'weight-loss' => 'Rapid weight loss or strict dieting',
        'heart'       => 'Heart condition',
        'pressure'    => 'High or low blood pressure',
        'liver'       => 'Liver problems',
        'kidney'      => 'Kidney problems',
        'mood'        => 'Depression or low mood',
        'prostate'    => 'Prostate problems',
        'medicines'   => 'Taking other medicines',
        'allergies'   => 'Allergies to medicine or skin products',
        'none'        => 'None of these',
      ],
    ],
    'goal'     => [
      'title'   => 'What would you most like help with?',
      'options' => [
        'slow'    => 'Slowing down hair loss',
        'regrow'  => 'Regrowing thinning areas',
        'scalp'   => 'Improving my scalp health',
        'explore' => 'Understanding my options',
      ],
    ],
  ],
];
