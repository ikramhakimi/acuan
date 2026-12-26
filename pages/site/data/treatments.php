<?php

// Treatments of the clinic. Sample list from the Wireland project: confirm it with the clinic before launch.
// Never name prescription medicine here: this list is public.
//
// status: 'published' or 'draft'. Drafts stay off the site.
return [
  [
    'id'      => 'TRT-001',
    'name'    => 'Hair Regrowth Treatment',
    'slug'    => 'hair-regrowth-treatment',
    'type'    => 'Doctor-led plan',
    'summary' => 'A plan from a doctor to manage hair loss.',
    'status'  => 'published',
  ],
  [
    'id'      => 'TRT-002',
    'name'    => 'PRP Hair Treatment',
    'slug'    => 'prp-hair-treatment',
    'type'    => 'In-clinic procedure',
    'summary' => 'Your own platelets to support hair growth.',
    'status'  => 'published',
  ],
  [
    'id'      => 'TRT-003',
    'name'    => 'Sapphire FUE Hair Transplant',
    'slug'    => 'sapphire-fue-hair-transplant',
    'type'    => 'Surgical procedure',
    'summary' => 'Follicles moved to thinning areas.',
    'status'  => 'published',
  ],
  [
    'id'      => 'TRT-004',
    'name'    => 'Low-Level Laser Therapy',
    'slug'    => 'low-level-laser-therapy',
    'type'    => 'In-clinic procedure',
    'summary' => 'Light therapy to support thinning hair.',
    'status'  => 'published',
  ],
  [
    'id'      => 'TRT-005',
    'name'    => 'Hair Mesotherapy',
    'slug'    => 'hair-mesotherapy',
    'type'    => 'In-clinic procedure',
    'summary' => 'Vitamins and nutrients delivered to the scalp.',
    'status'  => 'published',
  ],
  [
    'id'      => 'TRT-006',
    'name'    => 'Exosome Hair Therapy',
    'slug'    => 'exosome-hair-therapy',
    'type'    => 'In-clinic procedure',
    'summary' => 'Growth factors applied to the scalp.',
    'status'  => 'draft',
  ],
  [
    'id'      => 'TRT-007',
    'name'    => 'Scalp Micropigmentation',
    'slug'    => 'scalp-micropigmentation',
    'type'    => 'In-clinic procedure',
    'summary' => 'Pigment that adds the look of density.',
    'status'  => 'published',
  ],
  [
    'id'      => 'TRT-008',
    'name'    => 'Scalp Care Treatment',
    'slug'    => 'scalp-care-treatment',
    'type'    => 'In-clinic procedure',
    'summary' => 'Deep cleanse for an oily or flaky scalp.',
    'status'  => 'draft',
  ],
  [
    'id'      => 'TRT-009',
    'name'    => 'Beard & Eyebrow Transplant',
    'slug'    => 'beard-eyebrow-transplant',
    'type'    => 'Surgical procedure',
    'summary' => 'Follicles moved to fill sparse areas.',
    'status'  => 'published',
  ],
];
