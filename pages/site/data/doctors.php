<?php

// Doctors of the clinic, by ID. From the Wireland project: the MMC numbers, bios and clinic days are samples.
// A large portrait at public/images/doctors/dr-<id>.webp (4:5) replaces the small photo on the doctors page.
return [
  'rujhan' => [
    'name'       => 'Dr Rujhan Raqibi',
    'short_name' => 'Dr Rujhan',
    'days'       => 'Monday to Friday',
    'weekdays'   => [1, 2, 3, 4, 5],
    'bio'        => 'Plans hairlines and transplants, and stays with each case through the twelve-month review.',
    'role'       => 'Lead Hair Specialist · MMC No. 00000',
    'credential' => 'MBBS (UM) · Dip. Trichology',
    'photo'      => 'images/avatars/dr-rujhan.webp',
  ],
  'safwan' => [
    'name'       => 'Dr Safwan Jamael',
    'short_name' => 'Dr Safwan',
    'days'       => 'Tuesday to Saturday',
    'weekdays'   => [2, 3, 4, 5, 6],
    'bio'        => 'Looks after scalp health and early thinning, often before surgery is needed or worth it.',
    'role'       => 'Hair and Scalp Doctor · MMC No. 00000',
    'credential' => 'MD (UKM)',
    'photo'      => '',
  ],
];
