<?php

// The clinic's own products: all 17 on rrhairclinic.com/shop on 28 Dec 2026, with fuller content for each.
// Separate from products.php, which holds the older sample catalogue.
// The shop, product page, cart, quiz and footer read this file through shop_products() in data.php.
//
// Records with 'prescription' => true show an Rx label and cannot go in the cart:
// their button starts the assessment. See can_add_to_cart() in data.php.
//
// From the clinic's shop: names, sizes, prices, active ingredients, and the powder's directions and ingredient list.
// Sample copy: everything else, including stock. A doctor must approve the medicine records before any use.
//
// Fields are those of products.php and product-details.php together, with these differences:
// prescription: true for a medicine, or a kit with one in it.
// photo:        path in public/. Unbranded sample pictures with the closest packaging, until there are real photos.
// ingredients:  name => what it is for.
// side_effects: medicines only, as in treatment-details.php.
// supply:       medicines and kits only, how long the capsules last at one a day.

// Shared by both pack sizes of every medicine, and by the kits.
$medicine_steps = [
  'Take one capsule a day, or as your doctor tells you.',
  'Swallow it whole with water. Do not open, crush or chew it.',
  'Take it at the same time each day, so it is easier to remember.',
  'If you miss a dose, skip it and take the next one as usual. Do not take two.',
  'Go to your follow-up reviews, and ask your doctor before you stop.',
];

$finasteride_precautions = [
  'Prescription only. Take it only if a doctor prescribed it for you, and never share it.',
  'Women who are or may be pregnant must not take it or handle broken capsules. It can harm an unborn baby boy.',
  'Tell your doctor if you have had liver disease, prostate problems, depression or low mood.',
  'Tell your doctor before a PSA blood test. This medicine lowers the result.',
  'Do not donate blood while you take it, or for at least one month after your last dose.',
  'Stop and contact a doctor quickly if you notice low mood, thoughts of self-harm, or a lump, pain or discharge in the breast.',
  'Get medical help at once for swelling of the face or throat, or trouble breathing.',
  'Store as the label says, away from sunlight. Use within 6 months of the compounding date.',
  'Keep out of reach of children.',
];

$minoxidil_precautions = [
  'Tell your doctor if you have heart disease, low blood pressure or kidney problems, or take blood pressure medicine.',
  'Stand up slowly at first, because minoxidil can make you dizzy.',
  'Stop and get medical help for chest pain, a fast heartbeat, fainting, sudden weight gain or swelling.',
];

$supplement_precautions = [
  'Biotin can change some blood test results, including heart and thyroid tests. Tell the clinic or lab before a test.',
];

$dutasteride_precautions = [
  'Prescription only. Take it only if a doctor prescribed it for you, and never share it.',
  'Women who are or may be pregnant must not take it or handle broken capsules. It can harm an unborn baby boy.',
  'Tell your doctor if you have had liver disease, prostate problems, depression or low mood.',
  'Tell your doctor before a PSA blood test. This medicine lowers the result.',
  'Do not donate blood while you take it, or for at least six months after your last dose.',
  'Dutasteride stays in the body for months after you stop, so side effects can take longer to clear.',
  'Stop and contact a doctor quickly if you notice low mood, thoughts of self-harm, or a lump, pain or discharge in the breast.',
  'Get medical help at once for swelling of the face or throat, or trouble breathing.',
  'Store as the label says, away from sunlight. Use within 6 months of the compounding date.',
  'Keep out of reach of children.',
];

$hormone_side_effects = [
  'Lower sex drive',
  'Difficulty getting or keeping an erection',
  'Less semen',
  'Breast tenderness or swelling',
  'Low mood',
];

$minoxidil_side_effects = [
  'Extra shedding in the first weeks',
  'More hair on the face or body',
  'Headache or dizziness',
  'Swollen ankles',
  'A faster heartbeat',
];

$medicine_not_for = [
  'Women who are or may be pregnant, or are breastfeeding',
  'Anyone under 18',
  'Anyone allergic to an ingredient',
  'Hair loss that a doctor has not assessed',
];

$minoxidil_not_for = ['Heart disease or low blood pressure, unless your doctor agrees'];

$medicine_faqs = [
  [
    'question' => 'Why do I need a prescription?',
    'answer'   => 'These capsules contain controlled medicine. A doctor checks your health, your other medicines and the cause of your hair loss first.',
  ],
  [
    'question' => 'When will I see a change?',
    'answer'   => 'Most people need four to six months of daily use, and results vary. Extra shedding in the first weeks can happen and often settles.',
  ],
  [
    'question' => 'What happens if I stop?',
    'answer'   => 'The effect usually fades, and hair loss may return over the following months. Talk to your doctor before you stop.',
  ],
];

// Content of each medicine, used by its 30 and 100 capsule packs.
$finas_blue = [
  'format'       => 'Capsule',
  'step'         => 'Treat',
  'headline'     => 'One active ingredient, once a day',
  'introduction' => 'A daily finasteride 1 mg capsule for male pattern hair loss, prescribed and followed up by a doctor.',
  'description'  => [
    'Finas Blue contains finasteride 1 mg. It is for men with a receding hairline or thinning on the top of the head caused by male pattern hair loss.',
    'Finasteride lowers DHT, the hormone that shrinks hair follicles in male pattern hair loss. With less DHT, hair loss can slow down and some hair may grow back.',
    'It is the simplest capsule in the range, with no minoxidil or supplements. Each batch is compounded for the clinic by a pharmacy.',
  ],
  'benefits'     => [
    'Lowers DHT, a main cause of male pattern hair loss.',
    'Can slow hair loss and support regrowth.',
    'One active ingredient, one capsule a day.',
    'Prescribed and reviewed by a doctor.',
  ],
  'steps'        => $medicine_steps,
  'ingredients'  => [
    'Finasteride 1 mg' => 'Lowers DHT',
  ],
  'side_effects' => $hormone_side_effects,
  'precautions'  => $finasteride_precautions,
  'note'         => 'Take a photo of your hairline and crown before your first capsule. It is the easiest way to see change later.',
  'suitable'     => [
    'Men with male pattern hair loss',
    'Early thinning or a receding hairline',
    'Men who cannot take minoxidil',
  ],
  'not_for'      => $medicine_not_for,
  'faqs'         => array_merge([
    [
      'question' => 'How is it different from Finox Red?',
      'answer'   => 'Finas Blue has finasteride only. Finox Red adds minoxidil, which supports hair growth in a different way. Your doctor chooses which one suits you.',
    ],
  ], $medicine_faqs),
];

$finox_red = [
  'format'       => 'Capsule',
  'step'         => 'Treat',
  'headline'     => 'Two active ingredients in one daily capsule',
  'introduction' => 'Finasteride and minoxidil in one daily capsule for male pattern hair loss, prescribed and followed up by a doctor.',
  'description'  => [
    'Finox Red combines finasteride and minoxidil for men with male pattern hair loss.',
    'The two work in different ways. Finasteride lowers DHT, the hormone that shrinks hair follicles. Minoxidil helps hair stay longer in its growing phase.',
    'One capsule replaces two separate medicines, which makes the plan easier to keep up. Each batch is compounded for the clinic by a pharmacy.',
  ],
  'benefits'     => [
    'Works on hair loss in two ways.',
    'Can slow hair loss and support regrowth.',
    'One capsule a day in place of two medicines.',
    'Used to start treatment or to maintain results.',
  ],
  'steps'        => $medicine_steps,
  // The shop does not give the strengths: get them from the clinic.
  'ingredients'  => [
    'Finasteride' => 'Lowers DHT',
    'Minoxidil'   => 'Supports hair growth',
  ],
  'side_effects' => array_merge($hormone_side_effects, $minoxidil_side_effects),
  'precautions'  => array_merge($finasteride_precautions, $minoxidil_precautions),
  'note'         => 'Tell us about every medicine you take, above all for blood pressure. It changes which capsule is right for you.',
  'suitable'     => [
    'Men with male pattern hair loss',
    'Thinning at the crown and hairline',
    'Men who prefer one capsule to several products',
  ],
  'not_for'      => array_merge($medicine_not_for, $minoxidil_not_for),
  'faqs'         => array_merge([
    [
      'question' => 'How is it different from Finox+ Grey?',
      'answer'   => 'Both have finasteride and minoxidil. Finox+ Grey also has biotin and zinc.',
    ],
  ], $medicine_faqs),
];

$finox_grey = [
  'format'       => 'Capsule',
  'step'         => 'Treat',
  'headline'     => 'Hair loss medicine and hair nutrients together',
  'introduction' => 'Finasteride, minoxidil, biotin and zinc in one daily capsule, prescribed and followed up by a doctor.',
  'description'  => [
    'Finox+ Grey combines two hair loss medicines with two nutrients, for men with male pattern hair loss.',
    'Finasteride lowers DHT, the hormone that shrinks hair follicles. Minoxidil helps hair stay longer in its growing phase. Biotin and zinc add to what you get from food.',
    'The nutrients help most if your diet is low in them. Each batch is compounded for the clinic by a pharmacy.',
  ],
  'benefits'     => [
    'Works on hair loss in two ways.',
    'Can slow hair loss and support regrowth.',
    'Adds biotin and zinc, nutrients that hair needs.',
    'One capsule a day in place of several.',
  ],
  'steps'        => $medicine_steps,
  // The shop does not give the strengths: get them from the clinic.
  'ingredients'  => [
    'Finasteride' => 'Lowers DHT',
    'Minoxidil'   => 'Supports hair growth',
    'Biotin'      => 'A B vitamin that hair needs',
    'Zinc'        => 'A mineral that hair and skin need',
  ],
  'side_effects' => array_merge($hormone_side_effects, $minoxidil_side_effects, ['Nausea from the zinc']),
  'precautions'  => array_merge($finasteride_precautions, $minoxidil_precautions, $supplement_precautions),
  'note'         => 'If you already take a hair or multivitamin supplement, bring it to your review so you do not double up on zinc.',
  'suitable'     => [
    'Men with male pattern hair loss',
    'Starting treatment or maintaining results',
    'Men who want medicine and nutrients in one capsule',
  ],
  'not_for'      => array_merge($medicine_not_for, $minoxidil_not_for),
  'faqs'         => array_merge([
    [
      'question' => 'Can I take it with other supplements?',
      'answer'   => 'Check with your doctor first. Many hair supplements also contain biotin and zinc, and too much zinc can make you unwell.',
    ],
  ], $medicine_faqs),
];

$finox_pro = [
  'format'       => 'Capsule',
  'step'         => 'Treat',
  'headline'     => 'A stronger option when hair loss keeps going',
  'introduction' => 'Dutasteride, minoxidil, biotin and zinc in one daily capsule, for hair loss that needs a stronger plan.',
  'description'  => [
    'Finox Pro is the strongest capsule in the range. It is for men whose hair loss is more advanced, or keeps going on other treatment.',
    'Dutasteride lowers DHT more than finasteride does. Minoxidil helps hair stay longer in its growing phase, and biotin and zinc add to what you get from food.',
    'In many countries dutasteride is approved for prostate problems and not for hair loss, so your doctor will explain why it may suit you. It also stays in the body for months after the last dose.',
  ],
  'benefits'     => [
    'Lowers DHT more than finasteride.',
    'Adds minoxidil to support regrowth.',
    'Includes biotin and zinc.',
    'One capsule a day, with doctor follow-up.',
  ],
  'steps'        => $medicine_steps,
  'ingredients'  => [
    'Dutasteride 0.5 mg'    => 'Lowers DHT more than finasteride',
    'Minoxidil 2.5 mg'      => 'Supports hair growth',
    'Biotin 1,500 mcg'      => 'A B vitamin that hair needs',
    'Zinc picolinate 25 mg' => 'A mineral that hair and skin need',
  ],
  'side_effects' => array_merge($hormone_side_effects, $minoxidil_side_effects, ['Nausea from the zinc']),
  'precautions'  => array_merge($dutasteride_precautions, $minoxidil_precautions, $supplement_precautions),
  'note'         => 'Stronger is not always better. Many men do well on finasteride, so we usually talk through that option first.',
  'suitable'     => [
    'Men with advanced or ongoing male pattern hair loss',
    'Men who did not get enough from finasteride',
    'Men who can come for regular reviews',
  ],
  'not_for'      => array_merge($medicine_not_for, $minoxidil_not_for, ['Men who plan to have children soon, until they ask a doctor']),
  'faqs'         => array_merge([
    [
      'question' => 'Can I switch from Finox Red or Grey?',
      'answer'   => 'Only on your doctor’s advice. Do not take them together, because both lower DHT.',
    ],
  ], $medicine_faqs),
];

// Content every kit shares. Each kit adds its medicine's side effects, precautions and limits.
$kit_steps = [
  'Take one capsule a day, swallowed whole with water, or as your doctor tells you.',
  'Wash with the shampoo: massage into the scalp for about a minute, then rinse.',
  'Apply the solution to a towel-dried scalp, massage in and leave it.',
  'On days you do not wash, still take the capsule and apply the solution.',
  'Go to your follow-up reviews, and ask your doctor before you stop.',
];

$kit_benefits = [
  'Capsule, shampoo and scalp solution in one plan.',
  'The capsule treats hair loss from within. The other two care for the scalp and help hair look fuller.',
  'Prescribed and reviewed by a doctor.',
];

$kit_faqs = [
  [
    'question' => 'Can I buy the kit without a prescription?',
    'answer'   => 'No. The capsules need a prescription. You can buy the shampoo and solution on their own as the RR Duo Signature.',
  ],
  [
    'question' => 'Do the shampoo and solution last as long as the capsules?',
    'answer'   => 'It depends on how much you use. You can buy either one on its own when it runs out.',
  ],
];

$grey_kit = [
  'format'       => 'Set',
  'introduction' => 'Finox+ Grey capsules with RR Volumizing Shampoo and RR Root Activator Solution, prescribed by a doctor.',
  'description'  => [
    'This kit puts treatment and daily care together. Finox+ Grey has finasteride, minoxidil, biotin and zinc for male pattern hair loss.',
    'The SLS-free shampoo keeps the scalp clean, and the leave-in solution conditions it. Both are cosmetic, so the capsule is the part that treats hair loss.',
  ],
  'benefits'     => $kit_benefits,
  'steps'        => $kit_steps,
  'side_effects' => $finox_grey['side_effects'],
  'precautions'  => array_merge($finox_grey['precautions'], ['Refer to the precautions on the shampoo and solution.']),
  'suitable'     => $finox_grey['suitable'],
  'not_for'      => $finox_grey['not_for'],
  'faqs'         => array_merge($kit_faqs, $medicine_faqs),
];

$pro_kit = [
  'format'       => 'Set',
  'introduction' => 'Finox Pro capsules with RR Volumizing Shampoo and RR Root Activator Solution, prescribed by a doctor.',
  'description'  => [
    'This kit is for men who need a stronger plan. Finox Pro has dutasteride, minoxidil, biotin and zinc for more advanced or ongoing hair loss.',
    'The SLS-free shampoo keeps the scalp clean, and the leave-in solution conditions it. Both are cosmetic, so the capsule is the part that treats hair loss.',
  ],
  'benefits'     => $kit_benefits,
  'steps'        => $kit_steps,
  'side_effects' => $finox_pro['side_effects'],
  'precautions'  => array_merge($finox_pro['precautions'], ['Refer to the precautions on the shampoo and solution.']),
  'suitable'     => $finox_pro['suitable'],
  'not_for'      => $finox_pro['not_for'],
  'faqs'         => array_merge($kit_faqs, $medicine_faqs),
];

return [
  [
    'id'            => 'RR-001',
    'type'          => 'single',
    'name'          => 'RR Volumizing Shampoo',
    'category'      => 'Hair Care',
    'summary'       => 'An SLS-free shampoo for fine, flat or thinning-looking hair.',
    'size'          => '300 ml',
    'price'         => 90,
    'stock'         => 40,
    'prescription'  => false,
    'photo'         => 'images/products/pr-002.jpg',
    'status'        => 'published',
    'format'        => 'Liquid',
    'step'          => 'Cleanse',
    'headline'      => 'A gentle wash that gives fine hair more body',
    'introduction'  => 'An SLS-free shampoo for fine, flat or thinning-looking hair. It cleans the scalp gently and helps hair look fuller from the roots.',
    'description'   => [
      'RR Volumizing Shampoo is a rinse-out shampoo developed with Dr Rujhan for hair that looks thin, breaks easily or falls flat by midday. It cleans away oil, sweat and styling powder without SLS, so it suits regular washing.',
      'The formula contains AnaGain™, an extract from organic pea sprouts, and the TrichoBoost+ Complex. Together with the mild wash, they leave hair feeling softer, stronger and easier to lift at the roots.',
      'Use it as the first step of your routine, then follow with RR Root Activator Solution on a towel-dried scalp. It is a cosmetic shampoo, not a treatment for hair loss.',
    ],
    'benefits'      => [
      'Helps fine and flat hair look fuller from the roots.',
      'Cleans without SLS, so it is gentle on the scalp.',
      'Leaves hair feeling soft and less prone to breaking.',
      'Made with AnaGain™ pea sprout extract.',
      'Suits men and women.',
    ],
    'steps'         => [
      'Wet your hair and scalp thoroughly.',
      'Work a small amount into a lather between your palms.',
      'Massage into the scalp with your fingertips for about a minute.',
      'Rinse until the water runs clear.',
      'Towel-dry, then apply RR Root Activator Solution if you use it.',
    ],
    'ingredients'   => [
      'AnaGain™'             => 'Extract from organic pea sprouts',
      'TrichoBoost+ Complex' => 'For softer, stronger-feeling hair',
    ],
    'precautions'   => [
      'For external use only.',
      'Avoid contact with eyes. If it gets in your eyes, rinse with plenty of water.',
      'Stop use if your scalp becomes red, itchy or sore.',
      'Do not use on broken or infected skin.',
      'If you are allergic to peas or other legumes, check with your doctor first.',
      'Check the complete ingredient list on the box before use.',
      'Keep out of reach of children.',
    ],
    'note'          => 'Massage the shampoo into your scalp, not only your hair, and give it a full minute before you rinse. Most people wash it out too quickly.',
    'suitable'      => [
      'Fine, flat or thinning-looking hair',
      'Hair that breaks easily',
      'Hair that feels thinner after pregnancy',
      'Regular washing',
    ],
    'not_for'       => [
      'Treating hair loss on its own',
      'Broken, sore or infected scalps',
    ],
    'faqs'          => [
      [
        'question' => 'Can I use it every day?',
        'answer'   => 'Yes. It has no SLS and is made for regular washing. If your scalp feels dry, wash every other day instead.',
      ],
      [
        'question' => 'Will it stop my hair loss?',
        'answer'   => 'A shampoo cannot treat the cause of hair loss. It cleans the scalp and helps hair look fuller. If you are shedding more than usual, take the free assessment so a doctor can look at it.',
      ],
      [
        'question' => 'Can I use it after pregnancy or while breastfeeding?',
        'answer'   => 'It suits hair that feels thinner after pregnancy. If you are pregnant or breastfeeding, show the ingredient list to your doctor first.',
      ],
      [
        'question' => 'Do I need a conditioner after it?',
        'answer'   => 'Short hair usually does not. If your hair is long or tangles easily, use a conditioner on the lengths and ends only.',
      ],
    ],
  ],
  [
    'id'            => 'RR-002',
    'type'          => 'single',
    'name'          => 'RR Root Activator Solution',
    'category'      => 'Scalp Care',
    'summary'       => 'A light leave-in scalp solution for daily use.',
    'size'          => '100 ml',
    'price'         => 150,
    'stock'         => 30,
    'prescription'  => false,
    'photo'         => 'images/products/pr-005.jpg',
    'status'        => 'published',
    'format'        => 'Liquid',
    'step'          => 'Care',
    'headline'      => 'One light step for your scalp, every day',
    'introduction'  => 'A light leave-in solution you apply straight to the scalp. The long nozzle reaches through your hair, and nothing needs rinsing out.',
    'description'   => [
      'RR Root Activator Solution is a leave-in scalp toner developed with Dr Rujhan. It goes on after washing and dries without a greasy feel, so you can style your hair as usual.',
      'The formula contains Polygro-Activ™ and the Kapilarine™ Complex, a blend of plant extracts chosen to condition and comfort the scalp. A healthy scalp is a good base for hair that looks dense and full.',
      'It works best as a daily habit after RR Volumizing Shampoo. It is a cosmetic scalp product and does not replace medication or a plan from your doctor.',
    ],
    'benefits'      => [
      'Conditions and comforts the scalp.',
      'Helps hair look denser and fuller.',
      'Light and non-greasy, with nothing to rinse out.',
      'Long nozzle puts the solution on the scalp, not the hair.',
      'Suits men and women.',
    ],
    'steps'         => [
      'Start with a clean, towel-dried scalp.',
      'Part your hair and place the nozzle close to the scalp.',
      'Apply along each parting, focusing on the areas that look thinner.',
      'Massage in with your fingertips for about a minute.',
      'Leave it in, let it dry and style as usual.',
    ],
    'ingredients'   => [
      'Polygro-Activ™'      => 'For hair that looks denser',
      'Kapilarine™ Complex' => 'Plant extracts that comfort the scalp',
    ],
    'precautions'   => [
      'For external use only.',
      'Avoid contact with eyes. If it gets in your eyes, rinse with plenty of water.',
      'Try a little on a small area first if your skin is sensitive.',
      'Stop use if your scalp becomes red, itchy or sore.',
      'Do not use on broken or infected skin.',
      'After a hair transplant, wait until your doctor says you can use it.',
      'Keep out of reach of children.',
    ],
    'note'          => 'Pick a time you will remember, such as after your evening shower. Using it every day matters more than using a lot at once.',
    'suitable'      => [
      'Hair that looks thinner at the parting or crown',
      'A daily scalp-care routine',
      'People who dislike oily products',
    ],
    'not_for'       => [
      'Treating hair loss on its own',
      'Broken, sore or infected scalps',
      'The first weeks after a hair transplant',
    ],
    'faqs'          => [
      [
        'question' => 'When will I notice a difference?',
        'answer'   => 'Hair grows slowly, so use it daily for about three months before you decide. Take a photo in the same light at the start to compare.',
      ],
      [
        'question' => 'Do I have to wash my hair before each use?',
        'answer'   => 'No. A clean scalp is best, but on days you do not wash, apply it to a dry scalp.',
      ],
      [
        'question' => 'Will it make my hair look oily?',
        'answer'   => 'No. It is a light liquid that dries without a greasy feel. If your hair looks wet, use a little less.',
      ],
      [
        'question' => 'Can I use it with hair loss medication?',
        'answer'   => 'Ask your doctor first, especially if you already apply something else to your scalp. They can tell you which to use and when.',
      ],
    ],
  ],
  [
    'id'            => 'RR-003',
    'type'          => 'single',
    'name'          => 'RR Performance Styling Powder',
    'category'      => 'Hair Care',
    'summary'       => 'A matte styling powder for instant volume and texture.',
    'size'          => '10 g',
    'price'         => 49,
    'regular_price' => 59,
    'stock'         => 35,
    'prescription'  => false,
    'photo'         => 'images/products/pr-011.jpg',
    'status'        => 'published',
    'format'        => 'Powder',
    'step'          => 'Style',
    'headline'      => 'Fuller-looking hair in under a minute',
    'introduction'  => 'A light styling powder that adds volume, hold and a matte finish, with rosemary extract and menthol for a fresh feel.',
    'description'   => [
      'RR Performance Styling Powder lifts fine hair at the roots and makes thinner areas less noticeable. It sets with a dry, matte finish, so your hair looks natural and not coated.',
      'Silica and corn starch take up oil and give grip, and kaolin keeps the finish matte. Rosemary leaf extract and menthol leave the scalp feeling cool and fresh.',
      'The result lasts until you wash it out. It is a styling product: it changes how your hair looks today, not how it grows.',
    ],
    'benefits'      => [
      'Adds instant volume and texture.',
      'Makes thinner areas less noticeable.',
      'Holds your style with a natural matte finish.',
      'Takes up oil during the day.',
      'Cool, fresh feel from menthol.',
    ],
    'steps'         => [
      'Start with dry hair. Shake the bottle well and unscrew the cap.',
      'Press the spray head and apply evenly where the scalp shows.',
      'Comb out the extra powder and shape your style.',
      'Wash it out with shampoo at the end of the day.',
    ],
    'ingredients'   => [
      'Silica Silylate'                                => 'Lifts the roots and gives grip',
      'Zea Mays (Corn) Starch'                         => 'Takes up oil',
      'Kaolin'                                         => 'A soft clay for a matte finish',
      'Magnesium Carbonate'                            => 'Keeps the powder dry and light',
      'PVP'                                            => 'Holds the style in place',
      'Fragrance'                                      => 'A light scent',
      'Menthol'                                        => 'Gives a cool, fresh feel',
      'Rosmarinus Officinalis (Rosemary) Leaf Extract' => 'Rosemary extract that conditions',
    ],
    'precautions'   => [
      'For external use only.',
      'Keep away from your eyes, nose and mouth. Do not breathe in the powder.',
      'Stop use if your scalp becomes red, itchy or sore.',
      'Do not use on broken or infected skin.',
      'Store in a cool, dry place with the cap closed.',
      'Keep out of reach of children.',
    ],
    'note'          => 'Start with two or three light sprays and build up. It is easier to add more than to comb out too much.',
    'suitable'      => [
      'Fine, flat or thinning hair',
      'Short to medium styles',
      'Hair that gets oily by midday',
      'Meetings, photos and events',
    ],
    'not_for'       => [
      'Wet hair',
      'People sensitive to menthol or fragrance',
      'The first weeks after a hair transplant',
    ],
    'faqs'          => [
      [
        'question' => 'Is it the same as hair fibres?',
        'answer'   => 'No. Fibres are coloured strands that cling to your hair. This is a styling powder that lifts and separates the hair you have.',
      ],
      [
        'question' => 'Will it stay on if I sweat?',
        'answer'   => 'Light sweat is usually fine because the powder takes up moisture. Heavy sweat, rain or swimming will flatten the style.',
      ],
      [
        'question' => 'Can I use it every day?',
        'answer'   => 'Yes. Wash it out at the end of the day so it does not build up on your scalp.',
      ],
      [
        'question' => 'Can I use it with Root Activator Solution?',
        'answer'   => 'Yes. Apply the solution first, let your hair dry fully, then style with the powder.',
      ],
    ],
  ],
  [
    'id'            => 'RR-004',
    'type'          => 'set',
    'name'          => 'RR Duo Signature',
    'category'      => 'Hair Care',
    'summary'       => 'The Volumizing Shampoo and Root Activator Solution in one set.',
    'items'         => ['RR-001', 'RR-002'],
    'price'         => 220,
    'regular_price' => 240,
    'stock'         => 20,
    'prescription'  => false,
    'photo'         => 'images/products/pr-021.jpg',
    'status'        => 'published',
    'format'        => 'Set',
    'headline'      => 'Wash, apply, done: a two-step scalp routine',
    'introduction'  => 'RR Volumizing Shampoo and RR Root Activator Solution, made to be used one after the other.',
    'description'   => [
      'RR Duo Signature pairs our two core products. The shampoo cleans the scalp without SLS and gives fine hair more body. The solution then goes straight onto the clean scalp and stays in.',
      'Both were developed with Dr Rujhan for hair that looks thin or flat. The set costs RM 20 less than buying the two on their own.',
      'It is a cosmetic routine for daily care. If you are losing more hair than usual, see a doctor as well.',
    ],
    'benefits'      => [
      'Covers cleansing and leave-in care in two steps.',
      'Helps fine hair look fuller.',
      'SLS-free shampoo and a non-greasy solution.',
      'Costs RM 20 less than buying each on its own.',
    ],
    'steps'         => [
      'Massage the shampoo into a wet scalp for about a minute, then rinse well.',
      'Towel-dry until your hair is damp, not dripping.',
      'Part your hair and apply the solution along the scalp.',
      'Massage in, leave it to dry and style as usual.',
      'On days you do not wash, use the solution only.',
    ],
    'precautions'   => [
      'For external use only.',
      'Stop use if your scalp becomes red, itchy or sore.',
      'After a hair transplant, wait until your doctor says you can use them.',
      'Refer to the precautions on each product.',
    ],
    'note'          => 'This is the set to start with if you want a simple routine. Give it about three months of steady use before you add anything else.',
    'suitable'      => [
      'Fine, flat or thinning-looking hair',
      'People new to scalp care',
      'Sharing at home, for men and women',
    ],
    'not_for'       => [
      'Treating hair loss on its own',
      'Broken, sore or infected scalps',
      'The first weeks after a hair transplant',
    ],
    'faqs'          => [
      [
        'question' => 'Should I get the Duo or the Trio?',
        'answer'   => 'Choose the Duo for daily care. Choose the Trio if you also want a powder to add volume when you style your hair.',
      ],
      [
        'question' => 'Which one do I use first?',
        'answer'   => 'The shampoo first, then the solution on a towel-dried scalp. Do not rinse the solution out.',
      ],
    ],
  ],
  [
    'id'            => 'RR-005',
    'type'          => 'set',
    'name'          => 'RR Hair Complete Trio',
    'category'      => 'Hair Care',
    'summary'       => 'Shampoo, scalp solution and styling powder in one set.',
    'items'         => ['RR-001', 'RR-002', 'RR-003'],
    'price'         => 239,
    'regular_price' => 289,
    'stock'         => 20,
    'prescription'  => false,
    'photo'         => 'images/products/pr-022.jpg',
    'status'        => 'published',
    'format'        => 'Set',
    'headline'      => 'Cleanse, care and style from one box',
    'introduction'  => 'RR Volumizing Shampoo, RR Root Activator Solution and RR Performance Styling Powder: your full routine from shower to styling.',
    'description'   => [
      'RR Hair Complete Trio brings together all three RR HairScience products. The shampoo cleans, the solution cares for the scalp, and the powder adds volume when you style.',
      'The first two are for steady daily care. The powder works straight away, so your hair looks fuller from the first morning.',
      'The set costs RM 50 less than buying the three on their own at today’s prices.',
    ],
    'benefits'      => [
      'Covers washing, scalp care and styling.',
      'Instant volume from the powder, daily care from the other two.',
      'Products that work in order without weighing hair down.',
      'Our biggest saving on RR HairScience products.',
    ],
    'steps'         => [
      'Cleanse: massage the shampoo into a wet scalp, then rinse well.',
      'Care: apply the solution to a towel-dried scalp and massage in.',
      'Let your hair dry fully.',
      'Style: spray the powder where the scalp shows, then comb through.',
      'Wash the powder out at the end of the day.',
    ],
    'precautions'   => [
      'For external use only.',
      'Keep the powder away from your eyes, nose and mouth.',
      'Stop use if your scalp becomes red, itchy or sore.',
      'After a hair transplant, wait until your doctor says you can use them.',
      'Refer to the precautions on each product.',
    ],
    'note'          => 'Let the solution dry completely before you use the powder. On a damp scalp, the powder clumps.',
    'suitable'      => [
      'Fine, flat or thinning-looking hair',
      'People who style their hair most days',
      'A gift for someone starting a routine',
    ],
    'not_for'       => [
      'Treating hair loss on its own',
      'People sensitive to menthol or fragrance',
      'The first weeks after a hair transplant',
    ],
    'faqs'          => [
      [
        'question' => 'Do I have to use all three every day?',
        'answer'   => 'No. Use the solution daily, the shampoo on wash days and the powder only when you want more volume.',
      ],
      [
        'question' => 'Which one runs out first?',
        'answer'   => 'It depends on how often you use each one. You can buy any of the three on its own when it runs out.',
      ],
    ],
  ],

  // Prescription medicines and the kits that contain one. The clinic must check the rules on advertising
  // medicine before launch.
  [
    'id'            => 'RR-006',
    'type'          => 'single',
    'name'          => 'Finas Blue, 30 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Finasteride 1 mg for male pattern hair loss.',
    'size'          => '30 capsules',
    'price'         => 90,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 1 month',
  ] + $finas_blue,
  [
    'id'            => 'RR-007',
    'type'          => 'single',
    'name'          => 'Finas Blue, 100 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Finasteride 1 mg for male pattern hair loss.',
    'size'          => '100 capsules',
    'price'         => 270,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 3 months',
  ] + $finas_blue,
  [
    'id'            => 'RR-008',
    'type'          => 'single',
    'name'          => 'Finox Red, 30 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Finasteride and minoxidil in one capsule.',
    'size'          => '30 capsules',
    'price'         => 110,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 1 month',
  ] + $finox_red,
  [
    'id'            => 'RR-009',
    'type'          => 'single',
    'name'          => 'Finox Red, 100 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Finasteride and minoxidil in one capsule.',
    'size'          => '100 capsules',
    'price'         => 330,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 3 months',
  ] + $finox_red,
  [
    'id'            => 'RR-010',
    'type'          => 'single',
    'name'          => 'Finox+ Grey, 30 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Finasteride, minoxidil, biotin and zinc in one capsule.',
    'size'          => '30 capsules',
    'price'         => 125,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 1 month',
  ] + $finox_grey,
  [
    'id'            => 'RR-011',
    'type'          => 'single',
    'name'          => 'Finox+ Grey, 100 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Finasteride, minoxidil, biotin and zinc in one capsule.',
    'size'          => '100 capsules',
    'price'         => 360,
    'regular_price' => 375,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 3 months',
  ] + $finox_grey,
  [
    'id'            => 'RR-012',
    'type'          => 'single',
    'name'          => 'Finox Pro, 30 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Dutasteride, minoxidil, biotin and zinc in one capsule.',
    'size'          => '30 capsules',
    'price'         => 150,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 1 month',
  ] + $finox_pro,
  [
    'id'            => 'RR-013',
    'type'          => 'single',
    'name'          => 'Finox Pro, 100 Capsules',
    'category'      => 'Hair Care',
    'summary'       => 'Dutasteride, minoxidil, biotin and zinc in one capsule.',
    'size'          => '100 capsules',
    'price'         => 400,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-013.jpg',
    'status'        => 'published',
    'supply'        => 'About 3 months',
  ] + $finox_pro,
  [
    'id'            => 'RR-014',
    'type'          => 'set',
    'name'          => 'Root Activator Starter Kit',
    'category'      => 'Hair Care',
    'summary'       => 'Finox+ Grey 30 capsules, shampoo and scalp solution.',
    'items'         => ['RR-010', 'RR-001', 'RR-002'],
    'price'         => 340,
    'regular_price' => 365,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-022.jpg',
    'status'        => 'published',
    'supply'        => 'About 1 month',
    'headline'      => 'Your first month of treatment and scalp care',
    'note'          => 'One month is enough to see how the capsule suits you, not to judge results. Book your review before it runs out.',
  ] + $grey_kit,
  [
    'id'            => 'RR-015',
    'type'          => 'set',
    'name'          => 'Root Activator Deluxe Kit',
    'category'      => 'Hair Care',
    'summary'       => 'Finox+ Grey 100 capsules, shampoo and scalp solution.',
    'items'         => ['RR-011', 'RR-001', 'RR-002'],
    'price'         => 570,
    'regular_price' => 605,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-022.jpg',
    'status'        => 'published',
    'supply'        => 'About 3 months',
    'headline'      => 'Three months of treatment, ready to go',
    'note'          => 'Choose this one once your doctor is happy with how the capsule suits you. It saves reordering every month.',
  ] + $grey_kit,
  [
    'id'            => 'RR-016',
    'type'          => 'set',
    'name'          => 'Root Activator Pro Starter Kit',
    'category'      => 'Hair Care',
    'summary'       => 'Finox Pro 30 capsules, shampoo and scalp solution.',
    'items'         => ['RR-012', 'RR-001', 'RR-002'],
    'price'         => 360,
    'regular_price' => 400,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-022.jpg',
    'status'        => 'published',
    'supply'        => 'About 1 month',
    'headline'      => 'A stronger plan, one month at a time',
    'note'          => 'Start with one month. Your doctor will want to know how you feel on dutasteride before you order more.',
  ] + $pro_kit,
  [
    'id'            => 'RR-017',
    'type'          => 'set',
    'name'          => 'Root Activator Pro Deluxe Kit',
    'category'      => 'Hair Care',
    'summary'       => 'Finox Pro 100 capsules, shampoo and scalp solution.',
    'items'         => ['RR-013', 'RR-001', 'RR-002'],
    'price'         => 615,
    'regular_price' => 650,
    'stock'         => 20,
    'prescription'  => true,
    'photo'         => 'images/products/pr-022.jpg',
    'status'        => 'published',
    'supply'        => 'About 3 months',
    'headline'      => 'Three months of our strongest plan',
    'note'          => 'This suits men already doing well on Finox Pro. If you are new to it, ask about the Starter Kit first.',
  ] + $pro_kit,
];
