<?php

// Nurses and clerks of the clinic. The numbers (11 nurses, 2 clerks) are from the clinic. Names, duties and photos are
// samples for the mockup: replace them with the real people, with their consent, before launch.
return [
  'nurses' => [
    ['name' => 'Nurul Aina', 'role' => 'Head nurse', 'photo' => 'female-10'],
    ['name' => 'Siti Hajar', 'role' => 'Transplant theatre', 'photo' => 'female-13'],
    ['name' => 'Farah Nadia', 'role' => 'Transplant theatre', 'photo' => 'female-04'],
    ['name' => 'Amira Sofea', 'role' => 'Transplant theatre', 'photo' => 'female-06'],
    ['name' => 'Puteri Balqis', 'role' => 'PRP and mesotherapy', 'photo' => 'female-12'],
    ['name' => 'Izzati Rahim', 'role' => 'PRP and mesotherapy', 'photo' => 'female-09'],
    ['name' => 'Hanis Syafiqah', 'role' => 'Laser therapy', 'photo' => 'female-02'],
    ['name' => 'Liyana Zahra', 'role' => 'Scalp care', 'photo' => 'female-11'],
    ['name' => 'Aisyah Humaira', 'role' => 'Scalp care', 'photo' => 'female-01'],
    ['name' => 'Syazwani Ali', 'role' => 'Aftercare', 'photo' => 'female-03'],
    ['name' => 'Nadhirah Omar', 'role' => 'Aftercare', 'photo' => 'female-14'],
  ],
  'clerks' => [
    [
      'name'  => 'Hakim Danial',
      'role'  => 'Appointments',
      'text'  => 'Books your visit, moves it when plans change and tells you what to bring.',
      'photo' => 'male-07',
      'topic' => 'appointment',
      'label' => 'Ask About a Visit',
    ],
    [
      'name'  => 'Irfan Zikri',
      'role'  => 'Orders and billing',
      'text'  => 'Handles parcels, receipts, returns and payment questions.',
      'photo' => 'male-14',
      'topic' => 'order',
      'label' => 'Ask About an Order',
    ],
  ],
];
