<?php

// Content of each treatment page, by treatment ID. From the Wireland project, except highlight, which is a sample.
// To add a treatment: add it to treatments.php, then copy an entry here and change the text. No new markup is needed.
// Never name prescription medicine here: these pages are public.
//
// photo:     one picture, for the top of the page and the cards of other treatments.
// highlight: the section only this treatment needs. link is its name in the page menu. Leave it out if there is none.
// doctors:   ids from doctors.php. Client results come from results.php, once their pictures are there.
return [
  'TRT-001' => [
    'category'     => 'Medication',
    'intro'        => 'Doctor-prescribed medication to slow hair loss and support regrowth, chosen around your '
      . 'type of hair loss and health history.',
    'photo'        => ['src' => 'images/treatments/medication-neutral.webp', 'alt' => 'Golden capsules on a stone ledge'],
    'price_from'   => 'RM 150',
    'price_unit'   => 'month',
    'facts'        => [
      ['label' => 'Format', 'value' => 'Tablet or topical'],
      ['label' => 'Doctor review', 'value' => 'Every 3 months'],
      ['label' => 'Clinic visits', 'value' => 'None required'],
      ['label' => 'Downtime', 'value' => 'None'],
      ['label' => 'Visible results', 'value' => '3–6 months'],
    ],
    'suitability'  => [
      'text'       => 'Medication works on the hair you still have. It tends to help most when hair loss is caught '
        . 'early.',
      'suitable'   => [
        'You are noticing early thinning or a widening part',
        'Your hair loss is gradual rather than sudden',
        'You prefer to start without a procedure',
      ],
      'assessment' => [
        'Areas with no hair left at all',
        'Hair loss caused by a medical condition that needs treatment first',
        'You are pregnant, breastfeeding or planning a pregnancy',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people start with medication. How well it works varies between people.',
      'items' => [
        ['title' => 'No procedure', 'text' => 'Taken at home, with no needles or downtime.'],
        ['title' => 'Slows loss', 'text' => 'May help keep the hair you have.'],
        ['title' => 'Supports regrowth', 'text' => 'Some people see thicker hair over time.'],
        ['title' => 'Doctor reviewed', 'text' => 'Your dose and progress are checked regularly.'],
        ['title' => 'Works alongside', 'text' => 'Can be combined with other treatments.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Check-ins',
      'title' => 'A plan that changes with you',
      'text'  => 'Your doctor looks at your photos every 3 months, then decides with you what happens next.',
      'items' => [
        [
          'label' => 'Month 0',
          'title' => 'Start',
          'text'  => 'Your doctor picks a plan from your photos and health history.',
        ],
        ['label' => 'Month 3', 'title' => 'First review', 'text' => 'You report any side effects and send new photos.'],
        ['label' => 'Month 6', 'title' => 'Compare', 'text' => 'Your photos are placed side by side with month 0.'],
        ['label' => 'Month 12', 'title' => 'Yearly review', 'text' => 'You and your doctor look at the full year.'],
      ],
    ],
    'procedure'    => [
      'text'  => 'It starts online. You do not need to visit the clinic.',
      'items' => [
        ['title' => 'Assessment', 'text' => 'You share photos and answer questions about your hair and health.'],
        ['title' => 'Doctor review', 'text' => 'A doctor checks your suitability and chooses a medication and dose.'],
        ['title' => 'Delivery', 'text' => 'Your medication is posted to you with clear instructions.'],
        ['title' => 'Follow-up', 'text' => 'Your doctor reviews your progress and adjusts your plan if needed.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'Change is slow at first. Most people need three to six months to see it.',
      'items' => [
        [
          'time'  => 'Months 1–2',
          'title' => 'Settling in',
          'text'  => 'Some people notice extra shedding. This often settles.',
        ],
        [
          'time'  => 'Months 3–6',
          'title' => 'Early change',
          'text'  => 'Hair loss may slow and early regrowth may appear.',
        ],
        [
          'time'  => 'Months 6–12',
          'title' => 'Visible progress',
          'text'  => 'Density may improve. Progress photos help you compare.',
        ],
        ['time' => 'Ongoing', 'title' => 'Maintenance', 'text' => 'Results usually last while you continue treatment.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Most people take these medications without problems. Your doctor explains the possible '
        . 'side effects before you start.',
      'common'      => [
        'Temporary shedding in the first weeks',
        'Scalp itching or dryness with topical treatment',
        'Mild headache',
      ],
      'less_common' => ['Changes in libido or sexual function', 'Mood changes', 'Unwanted facial or body hair'],
    ],
    'doctors'      => [
      'text' => 'Your prescription is reviewed and managed by our doctors.',
      'ids'  => ['safwan', 'rujhan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the medication and plan your doctor recommends.',
      'tiers'    => [
        ['label' => 'Topical plan', 'value' => 'RM 150 / month'],
        ['label' => 'Tablet plan', 'value' => 'RM 180 / month'],
        ['label' => 'Combined plan', 'value' => 'RM 250 / month'],
      ],
      'included' => [
        ['title' => 'Doctor assessment', 'text' => 'Online review of your photos and health history.'],
        ['title' => 'Medication', 'text' => 'Monthly supply delivered to your door.'],
        ['title' => 'Progress reviews', 'text' => 'Doctor check-ins every 3 months.'],
        ['title' => 'Chat support', 'text' => 'Questions answered by our team.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Do I need to take it forever?',
          'answer'   => 'Results usually last while you continue. If you stop, hair loss may return over the '
            . 'following months.',
        ],
        [
          'question' => 'Why is my hair shedding more at first?',
          'answer'   => 'Early shedding can happen as hair cycles reset. It usually settles within a few weeks.',
        ],
        [
          'question' => 'Can I combine it with other treatments?',
          'answer'   => 'Often, yes. Your doctor will advise whether PRP or a transplant could work alongside it.',
        ],
        [
          'question' => 'Is it safe for women?',
          'answer'   => 'Some medications suit women and some do not. Your doctor chooses based on your health '
            . 'history.',
        ],
      ],
    ],
    'related'      => ['TRT-002', 'TRT-004', 'TRT-003'],
  ],
  'TRT-002' => [
    'category'     => 'PRP',
    'intro'        => 'Platelet-rich plasma from your own blood, injected into the scalp to support thinning hair '
      . 'and the follicles you still have.',
    'photo'        => ['src' => 'images/treatments/prp-neutral.webp', 'alt' => 'Gloved hand holding a tube of separated blood'],
    'price_from'   => 'RM 800',
    'price_unit'   => 'session',
    'facts'        => [
      ['label' => 'Sessions', 'value' => '3–4, a month apart'],
      ['label' => 'Session length', 'value' => 'About 60 minutes'],
      ['label' => 'Anaesthesia', 'value' => 'Numbing cream'],
      ['label' => 'Back to work', 'value' => 'Same day'],
      ['label' => 'Visible results', 'value' => '3–6 months'],
    ],
    'suitability'  => [
      'text'       => 'PRP aims to support existing follicles. It tends to help most where hair is thinning rather '
        . 'than gone.',
      'suitable'   => [
        'Your hair is thinning but follicles are still present',
        'You want a non-surgical option',
        'You are recovering from a hair transplant',
      ],
      'assessment' => [
        'Areas that are completely bald',
        'You have a blood or platelet disorder',
        'You are taking blood thinners',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people choose PRP. Results vary, and some people respond more than '
        . 'others.',
      'items' => [
        ['title' => 'Your own blood', 'text' => 'Made from a small sample of your blood.'],
        ['title' => 'Non-surgical', 'text' => 'No cuts or stitches.'],
        ['title' => 'Short visits', 'text' => 'About an hour per session.'],
        ['title' => 'No downtime', 'text' => 'Most people go back to work the same day.'],
        ['title' => 'Pairs well', 'text' => 'Often used with medication or after a transplant.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Your visit',
      'title' => 'One hour, start to finish',
      'text'  => 'Most of the visit is preparation. The injections are only the last 15 minutes.',
      'items' => [
        ['label' => '5 minutes', 'title' => 'Blood sample', 'text' => 'A small amount from your arm.'],
        [
          'label' => '15 minutes',
          'title' => 'Spin',
          'text'  => 'The platelets are separated from the rest of the blood.',
        ],
        ['label' => '25 minutes', 'title' => 'Numbing', 'text' => 'The cream works while you wait.'],
        ['label' => '15 minutes', 'title' => 'Injection', 'text' => 'Across the thinning areas.'],
      ],
    ],
    'procedure'    => [
      'text'  => 'Everything happens in one visit of about 60 minutes.',
      'items' => [
        ['title' => 'Blood sample', 'text' => 'A small amount of blood is taken from your arm.'],
        ['title' => 'Preparation', 'text' => 'The sample is spun to separate the platelet-rich plasma.'],
        ['title' => 'Numbing', 'text' => 'Numbing cream is applied to the treatment area.'],
        ['title' => 'Injection', 'text' => 'The plasma is injected across the thinning areas.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'There is little to recover from. The change builds over your course of sessions.',
      'items' => [
        ['time' => 'Days 1–2', 'title' => 'Mild tenderness', 'text' => 'The scalp may feel sore or look slightly red.'],
        ['time' => 'Months 1–3', 'title' => 'Course continues', 'text' => 'Sessions continue about a month apart.'],
        [
          'time'  => 'Months 3–6',
          'title' => 'Early change',
          'text'  => 'Some people notice less shedding and thicker hair.',
        ],
        ['time' => 'Every 6–12 months', 'title' => 'Top-up', 'text' => 'A top-up session may help maintain results.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'PRP uses your own blood, so allergic reactions are uncommon. Your doctor goes through the '
        . 'possible side effects with you.',
      'common'      => [
        'Tenderness or mild pain at injection sites',
        'Redness or slight swelling',
        'Mild headache after the session',
      ],
      'less_common' => ['Bruising', 'Infection at an injection site', 'Feeling faint during the blood draw'],
    ],
    'doctors'      => [
      'text' => 'Your sessions are planned and carried out by our doctors.',
      'ids'  => ['rujhan', 'safwan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the number of sessions you need.',
      'tiers'    => [
        ['label' => 'Single session', 'value' => 'RM 800'],
        ['label' => 'Course of 3 sessions', 'value' => 'RM 2,100'],
        ['label' => 'Course of 4 sessions', 'value' => 'RM 2,700'],
        ['label' => 'Top-up session', 'value' => 'RM 700'],
      ],
      'included' => [
        ['title' => 'Doctor consultation', 'text' => 'Scalp assessment and a plan for your sessions.'],
        ['title' => 'Blood preparation', 'text' => 'Sample taken and processed during your visit.'],
        ['title' => 'Numbing cream', 'text' => 'Applied before each session.'],
        ['title' => 'Progress photos', 'text' => 'Taken at each visit so you can compare.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Does PRP hurt?',
          'answer'   => 'Numbing cream is applied first. Most people feel brief stinging or pressure.',
        ],
        [
          'question' => 'How many sessions will I need?',
          'answer'   => 'Most people start with 3–4 sessions a month apart. Your doctor confirms this after your '
            . 'assessment.',
        ],
        [
          'question' => 'Can PRP replace a transplant?',
          'answer'   => 'No. PRP supports existing hair. It cannot grow hair where follicles are gone.',
        ],
        [
          'question' => 'Can I wash my hair afterwards?',
          'answer'   => 'Usually from the next day. Your doctor gives you aftercare instructions.',
        ],
      ],
    ],
    'related'      => ['TRT-001', 'TRT-005', 'TRT-003'],
  ],
  'TRT-003' => [
    'category'     => 'Hair Transplant',
    'intro'        => 'A doctor-led hair transplant for receding hairlines and thinning areas, planned around your '
      . 'donor hair, your face and how your hair may change over time.',
    'photo'        => ['src' => 'images/treatments/fue-neutral.webp', 'alt' => 'Sapphire-tipped pen on a steel tray'],
    'price_from'   => 'RM 9,000',
    'price_unit'   => '',
    'facts'        => [
      ['label' => 'Grafts per session', 'value' => 'Up to 3,000'],
      ['label' => 'Procedure', 'value' => '6–8 hours'],
      ['label' => 'Anaesthesia', 'value' => 'Local'],
      ['label' => 'Back to desk work', 'value' => '3–5 days'],
      ['label' => 'Visible results', 'value' => '6–12 months'],
    ],
    'suitability'  => [
      'text'       => 'A transplant moves your own hair to thinning areas. It works best when there is enough '
        . 'donor hair to move.',
      'suitable'   => [
        'Your hairline is receding or the crown is thinning',
        'Your hair loss pattern has started to settle',
        'You have healthy hair at the back and sides of your head',
      ],
      'assessment' => [
        'Your hair loss is recent or changing quickly',
        'Your donor area is limited',
        'The cause of your hair loss has not been identified yet',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people choose Sapphire FUE. How much you gain depends on your donor hair.',
      'items' => [
        ['title' => 'Natural hairline', 'text' => 'Each graft follows your natural growth angle.'],
        ['title' => 'Your own hair', 'text' => 'Grows and feels like the rest of your hair.'],
        ['title' => 'No long scar', 'text' => 'Small dot marks instead of a strip scar.'],
        ['title' => 'Quick recovery', 'text' => 'Most people return to desk work in 3–5 days.'],
        ['title' => 'Lasting growth', 'text' => 'Transplanted hair usually keeps growing.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Grafts',
      'title' => 'How many grafts could you need?',
      'text'  => 'Your doctor counts them at your assessment. These are typical numbers for each area.',
      'items' => [
        [
          'label' => 'Temples',
          'title' => 'Around 1,800 grafts',
          'text'  => 'Two small areas at the sides of the hairline.',
        ],
        ['label' => 'Crown', 'title' => 'Around 2,200 grafts', 'text' => 'The whorl at the back of the head.'],
        [
          'label' => 'Frontal hairline',
          'title' => 'Around 2,500 grafts',
          'text'  => 'The full front edge, where density matters most.',
        ],
      ],
    ],
    'procedure'    => [
      'text'  => 'The procedure takes 6–8 hours in one day. You are awake, and the area is numbed.',
      'items' => [
        [
          'title' => 'Hairline design',
          'text'  => 'Your doctor draws the hairline with you. You see it before anything starts.',
        ],
        [
          'title' => 'Extraction',
          'text'  => 'Follicles are taken one by one from the back and sides, under local anaesthesia.',
        ],
        [
          'title' => 'Channel opening',
          'text'  => 'Fine sapphire blades make small channels at the angle of natural growth.',
        ],
        ['title' => 'Placement', 'text' => 'Grafts are placed by hand, with the most care at the front.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'Healing takes about two weeks. New hair takes months, because it grows in cycles.',
      'items' => [
        ['time' => 'Days 1–7', 'title' => 'Healing', 'text' => 'Redness, mild swelling and small crusts.'],
        ['time' => 'Week 2', 'title' => 'Crusts clear', 'text' => 'Most people return to normal routines.'],
        ['time' => 'Months 1–3', 'title' => 'Shedding', 'text' => 'Transplanted hairs often shed. This is expected.'],
        ['time' => 'Months 3–6', 'title' => 'Early growth', 'text' => 'New growth starts to appear.'],
        ['time' => 'Months 6–12+', 'title' => 'Density builds', 'text' => 'Hair thickens and continues to mature.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Most side effects are mild and settle on their own. Your doctor goes through these with '
        . 'you before you decide.',
      'common'      => [
        'Swelling around the forehead for a few days',
        'Tenderness or numbness in the donor and treated areas',
        'Itching while crusts heal',
      ],
      'less_common' => [
        'Infection or folliculitis (inflamed hair follicles)',
        'Visible scarring in the donor area',
        'Fewer grafts growing than expected',
      ],
    ],
    'doctors'      => [
      'text' => 'Your procedure is planned and led by our doctors.',
      'ids'  => ['rujhan', 'safwan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the number of grafts you need.',
      'tiers'    => [
        ['label' => 'Up to 1,500 grafts', 'value' => 'RM 9,000'],
        ['label' => '1,501–2,500 grafts', 'value' => 'RM 12,000–15,000'],
        ['label' => '2,501–3,000 grafts', 'value' => 'RM 15,000–18,000'],
        ['label' => 'Over 3,000 grafts', 'value' => 'Quoted after assessment'],
      ],
      'included' => [
        ['title' => 'Doctor consultation', 'text' => 'Scalp assessment and a treatment plan with your doctor.'],
        ['title' => 'Hairline design', 'text' => 'Drawn and agreed with you before the procedure starts.'],
        ['title' => 'The procedure', 'text' => 'Extraction and placement under local anaesthesia.'],
        ['title' => 'Aftercare kit', 'text' => 'Shampoo, saline spray and home care instructions.'],
        ['title' => 'Follow-up review', 'text' => 'A check-in at 12 months to review your growth and density.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Does a hair transplant hurt?',
          'answer'   => 'The area is numbed with local anaesthesia. Most people feel pressure rather than pain.',
        ],
        [
          'question' => 'How long until I see results?',
          'answer'   => 'Early growth usually shows from 3–6 months. Most people see the full result at 12 months '
            . 'or later.',
        ],
        [
          'question' => 'Are the results permanent?',
          'answer'   => 'Transplanted hair usually keeps growing. Your other hair may still thin over time, so '
            . 'your doctor may suggest ongoing care.',
        ],
        [
          'question' => 'Do I still need medication after a transplant?',
          'answer'   => 'Sometimes. Medication may help protect the hair you have. Your doctor will discuss '
            . 'whether it suits you.',
        ],
      ],
    ],
    'related'      => ['TRT-002', 'TRT-001', 'TRT-009'],
  ],
  'TRT-004' => [
    'category'     => 'Laser Therapy',
    'intro'        => 'Gentle, painless light therapy for the scalp, used to support thinning hair alongside other '
      . 'treatments.',
    'photo'        => ['src' => 'images/treatments/laser-neutral.webp', 'alt' => 'Laser therapy cap with red lights'],
    'price_from'   => 'RM 120',
    'price_unit'   => 'session',
    'facts'        => [
      ['label' => 'Sessions', 'value' => '2–3 per week'],
      ['label' => 'Session length', 'value' => 'About 20 minutes'],
      ['label' => 'Anaesthesia', 'value' => 'Not needed'],
      ['label' => 'Back to work', 'value' => 'Same day'],
      ['label' => 'Visible results', 'value' => '4–6 months'],
    ],
    'suitability'  => [
      'text'       => 'Laser therapy may support follicles that are still active. It is often used together with '
        . 'medication or PRP.',
      'suitable'   => [
        'Your hair is thinning gradually',
        'You want a painless option with no needles',
        'You can attend regular sessions',
      ],
      'assessment' => [
        'Areas that are completely bald',
        'You are sensitive to light or take light-sensitising medication',
        'You cannot commit to frequent visits',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people choose laser therapy. Results tend to be modest and vary '
        . 'between people.',
      'items' => [
        ['title' => 'Painless', 'text' => 'Most people feel nothing or slight warmth.'],
        ['title' => 'No needles', 'text' => 'Nothing is injected or cut.'],
        ['title' => 'Quick sessions', 'text' => 'About 20 minutes per visit.'],
        ['title' => 'No downtime', 'text' => 'Return to your day straight after.'],
        ['title' => 'Pairs well', 'text' => 'Can be combined with medication or PRP.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Visits',
      'title' => 'Can you make the time?',
      'text'  => 'Laser therapy works through regular sessions, so check that the visits fit your week.',
      'items' => [
        ['label' => 'Weeks 1–8', 'title' => '2–3 visits a week', 'text' => 'The busiest stretch.'],
        ['label' => 'Months 3–6', 'title' => '1–2 visits a week', 'text' => 'Your doctor may reduce your visits.'],
        ['label' => 'After month 6', 'title' => '1 visit a week or fewer', 'text' => 'Enough to maintain results.'],
      ],
    ],
    'procedure'    => [
      'text'  => 'You sit back for about 20 minutes. Nothing touches your scalp but light.',
      'items' => [
        ['title' => 'Assessment', 'text' => 'Your doctor checks your scalp and confirms laser therapy suits you.'],
        ['title' => 'Preparation', 'text' => 'Your hair is parted so light can reach the scalp.'],
        ['title' => 'Session', 'text' => 'You sit under a laser cap or device for about 20 minutes.'],
        ['title' => 'Review', 'text' => 'Progress photos are compared at regular check-ins.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'There is no downtime. Regular visits matter more than any single session.',
      'items' => [
        ['time' => 'Weeks 1–8', 'title' => 'Regular sessions', 'text' => 'Sessions continue 2–3 times a week.'],
        ['time' => 'Months 2–4', 'title' => 'Settling', 'text' => 'Shedding may reduce for some people.'],
        ['time' => 'Months 4–6', 'title' => 'Early change', 'text' => 'Hair may look fuller in treated areas.'],
        ['time' => 'Ongoing', 'title' => 'Maintenance', 'text' => 'Fewer sessions may help maintain results.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Side effects are uncommon and usually mild. Your doctor checks your medications before you '
        . 'start.',
      'common'      => ['Mild warmth during the session', 'Slight scalp itching', 'Temporary shedding early on'],
      'less_common' => ['Scalp irritation or redness', 'Headache after a session'],
    ],
    'doctors'      => [
      'text' => 'Your plan is set and reviewed by our doctors.',
      'ids'  => ['safwan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on how many sessions you book.',
      'tiers'    => [
        ['label' => 'Single session', 'value' => 'RM 120'],
        ['label' => 'Package of 12 sessions', 'value' => 'RM 1,200'],
        ['label' => 'Package of 24 sessions', 'value' => 'RM 2,100'],
      ],
      'included' => [
        ['title' => 'Doctor consultation', 'text' => 'Scalp assessment and a session plan.'],
        ['title' => 'Laser sessions', 'text' => 'Supervised sessions in clinic.'],
        ['title' => 'Progress photos', 'text' => 'Taken every month so you can compare.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        ['question' => 'Does laser therapy hurt?', 'answer' => 'No. Most people feel nothing or slight warmth.'],
        [
          'question' => 'How often do I need to come in?',
          'answer'   => 'Usually 2–3 times a week at the start. Your doctor may reduce this later.',
        ],
        [
          'question' => 'Is it safe?',
          'answer'   => 'Low-level laser does not burn or cut the skin. Your doctor checks whether it suits you first.',
        ],
        [
          'question' => 'Will it work on its own?',
          'answer'   => 'For some people. It is often recommended alongside medication or PRP.',
        ],
      ],
    ],
    'related'      => ['TRT-001', 'TRT-002', 'TRT-005'],
  ],
  'TRT-005' => [
    'category'     => 'Mesotherapy',
    'intro'        => 'Vitamins, amino acids and nutrients delivered into the scalp with fine injections, to '
      . 'support thinning hair.',
    'photo'        => ['src' => 'images/treatments/mesotherapy-neutral.webp', 'alt' => 'Vial and fine syringe on a steel tray'],
    'price_from'   => 'RM 450',
    'price_unit'   => 'session',
    'facts'        => [
      ['label' => 'Sessions', 'value' => '4–6, two weeks apart'],
      ['label' => 'Session length', 'value' => 'About 30 minutes'],
      ['label' => 'Anaesthesia', 'value' => 'Numbing cream'],
      ['label' => 'Back to work', 'value' => 'Same day'],
      ['label' => 'Visible results', 'value' => '3–4 months'],
    ],
    'suitability'  => [
      'text'       => 'Mesotherapy aims to nourish the scalp and support existing hair. It suits early thinning '
        . 'more than advanced loss.',
      'suitable'   => [
        'Your hair is thinning or shedding more than usual',
        'You want a non-surgical option',
        'You are looking to support other treatments',
      ],
      'assessment' => [
        'Areas that are completely bald',
        'You have a scalp infection or open wounds',
        'You are allergic to ingredients in the solution',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people choose mesotherapy. Evidence is still developing and results vary.',
      'items' => [
        ['title' => 'Targeted', 'text' => 'Nutrients go directly into the scalp.'],
        ['title' => 'Non-surgical', 'text' => 'Fine needles, no cuts.'],
        ['title' => 'Short visits', 'text' => 'About 30 minutes per session.'],
        ['title' => 'No downtime', 'text' => 'Most people go back to work the same day.'],
        ['title' => 'Pairs well', 'text' => 'Can be used with medication or PRP.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Compared with PRP',
      'title' => 'Mesotherapy or PRP?',
      'text'  => 'Both are injected into the scalp. This is how they differ.',
      'items' => [
        [
          'label' => 'Injected',
          'title' => 'Vitamins, amino acids and nutrients',
          'text'  => 'PRP uses platelets from your own blood.',
        ],
        ['label' => 'Blood sample', 'title' => 'Not needed', 'text' => 'PRP starts with a small sample from your arm.'],
        [
          'label' => 'Typical course',
          'title' => '4–6 sessions, two weeks apart',
          'text'  => 'PRP takes 3–4 sessions, a month apart.',
        ],
        ['label' => 'Single session', 'title' => 'RM 450', 'text' => 'PRP costs RM 800.'],
      ],
    ],
    'procedure'    => [
      'text'  => 'A visit takes about 30 minutes, with most of it spent on numbing.',
      'items' => [
        ['title' => 'Assessment', 'text' => 'Your doctor checks your scalp and chooses a solution.'],
        ['title' => 'Numbing', 'text' => 'Numbing cream is applied to the treatment area.'],
        ['title' => 'Injection', 'text' => 'Small amounts are injected across the thinning areas.'],
        ['title' => 'Review', 'text' => 'Progress is checked over your course of sessions.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'Small marks fade in a day or two. The change builds over your course.',
      'items' => [
        ['time' => 'Days 1–2', 'title' => 'Mild tenderness', 'text' => 'Small marks and mild soreness may appear.'],
        ['time' => 'Months 1–3', 'title' => 'Course continues', 'text' => 'Sessions continue about two weeks apart.'],
        ['time' => 'Months 3–4', 'title' => 'Early change', 'text' => 'Some people notice less shedding.'],
        ['time' => 'Every 3–6 months', 'title' => 'Top-up', 'text' => 'A top-up session may help maintain results.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Most side effects are mild and short-lived. Your doctor checks for allergies before you start.',
      'common'      => ['Tenderness at injection sites', 'Small red marks for a day or two', 'Mild swelling'],
      'less_common' => ['Allergic reaction to the solution', 'Bruising', 'Infection at an injection site'],
    ],
    'doctors'      => [
      'text' => 'Your sessions are planned and carried out by our doctors.',
      'ids'  => ['rujhan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the number of sessions you need.',
      'tiers'    => [
        ['label' => 'Single session', 'value' => 'RM 450'],
        ['label' => 'Course of 4 sessions', 'value' => 'RM 1,600'],
        ['label' => 'Course of 6 sessions', 'value' => 'RM 2,200'],
      ],
      'included' => [
        ['title' => 'Doctor consultation', 'text' => 'Scalp assessment and a plan for your sessions.'],
        ['title' => 'Mesotherapy solution', 'text' => 'Chosen by your doctor for your scalp.'],
        ['title' => 'Numbing cream', 'text' => 'Applied before each session.'],
        ['title' => 'Progress photos', 'text' => 'Taken at each visit so you can compare.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Does mesotherapy hurt?',
          'answer'   => 'Numbing cream is applied first. Most people feel quick pinpricks.',
        ],
        [
          'question' => 'How is it different from PRP?',
          'answer'   => 'PRP uses your own platelets. Mesotherapy uses a prepared solution of vitamins and nutrients.',
        ],
        [
          'question' => 'How many sessions will I need?',
          'answer'   => 'Most people start with 4–6 sessions. Your doctor confirms this after your assessment.',
        ],
        [
          'question' => 'Can I colour my hair afterwards?',
          'answer'   => 'Wait at least 48 hours. Your doctor gives you aftercare instructions.',
        ],
      ],
    ],
    'related'      => ['TRT-002', 'TRT-001', 'TRT-004'],
  ],
  'TRT-006' => [
    'category'     => 'Exosome Therapy',
    'intro'        => 'Growth factors applied to the scalp to support thinning hair. A newer treatment that your '
      . 'doctor will discuss in detail.',
    'photo'        => ['src' => 'images/home/follicle-6.webp', 'alt' => 'Illustration of scalp with new hairs growing'],
    'price_from'   => 'RM 1,800',
    'price_unit'   => 'session',
    'facts'        => [
      ['label' => 'Sessions', 'value' => '1–3, a month apart'],
      ['label' => 'Session length', 'value' => 'About 45 minutes'],
      ['label' => 'Anaesthesia', 'value' => 'Numbing cream'],
      ['label' => 'Back to work', 'value' => 'Same day'],
      ['label' => 'Visible results', 'value' => '3–6 months'],
    ],
    'suitability'  => [
      'text'       => 'Exosome therapy is newer and evidence is still limited. It may suit people who have tried '
        . 'other options first.',
      'suitable'   => [
        'Your hair is thinning but follicles are still present',
        'You have tried medication or PRP',
        'You want a non-surgical option',
      ],
      'assessment' => [
        'Areas that are completely bald',
        'You have an active scalp condition',
        'You are pregnant or breastfeeding',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the reasons some people consider exosome therapy. Research is ongoing and results vary.',
      'items' => [
        ['title' => 'No blood draw', 'text' => 'Unlike PRP, no blood sample is needed.'],
        ['title' => 'Non-surgical', 'text' => 'Fine needles or microneedling, no cuts.'],
        ['title' => 'Fewer sessions', 'text' => 'Often 1–3 sessions.'],
        ['title' => 'No downtime', 'text' => 'Most people go back to work the same day.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Evidence',
      'title' => 'What we know, and what we do not',
      'text'  => 'This is a newer treatment. You should see both sides before you decide.',
      'items' => [
        [
          'label' => 'Known',
          'title' => 'Side effects are usually mild',
          'text'  => 'It is non-surgical and needs no blood sample.',
        ],
        [
          'label' => 'Known',
          'title' => 'Some people notice less shedding',
          'text'  => 'This tends to show after a few months.',
        ],
        [
          'label' => 'Not yet known',
          'title' => 'How long results last',
          'text'  => 'Studies so far are small and short.',
        ],
        [
          'label' => 'Not yet known',
          'title' => 'Who responds best',
          'text'  => 'Your doctor explains this before you decide.',
        ],
      ],
    ],
    'procedure'    => [
      'text'  => 'A visit takes about 45 minutes. No blood sample is needed.',
      'items' => [
        ['title' => 'Assessment', 'text' => 'Your doctor checks whether this treatment suits you.'],
        ['title' => 'Numbing', 'text' => 'Numbing cream is applied to the treatment area.'],
        ['title' => 'Application', 'text' => 'The solution is delivered into the scalp.'],
        ['title' => 'Review', 'text' => 'Progress is checked at follow-up visits.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'Most people feel tender for a day or two, then return to normal.',
      'items' => [
        ['time' => 'Days 1–2', 'title' => 'Mild tenderness', 'text' => 'The scalp may feel sore or look slightly red.'],
        [
          'time'  => 'Months 1–3',
          'title' => 'Course continues',
          'text'  => 'Further sessions if your doctor recommends them.',
        ],
        [
          'time'  => 'Months 3–6',
          'title' => 'Early change',
          'text'  => 'Some people notice less shedding and thicker hair.',
        ],
      ],
    ],
    'side_effects' => [
      'text'        => 'Side effects are usually mild. As a newer treatment, long-term data is limited. Your '
        . 'doctor explains this before you decide.',
      'common'      => ['Tenderness at treated areas', 'Redness for a day or two', 'Mild swelling'],
      'less_common' => ['Allergic reaction', 'Infection at a treated area'],
    ],
    'doctors'      => [
      'text' => 'Your treatment is planned and carried out by our doctors.',
      'ids'  => ['rujhan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the number of sessions you need.',
      'tiers'    => [
        ['label' => 'Single session', 'value' => 'RM 1,800'],
        ['label' => 'Course of 3 sessions', 'value' => 'RM 4,800'],
      ],
      'included' => [
        ['title' => 'Doctor consultation', 'text' => 'Scalp assessment and a treatment plan.'],
        ['title' => 'Exosome solution', 'text' => 'Prepared for each session.'],
        ['title' => 'Follow-up review', 'text' => 'A check-in to review your progress.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Is exosome therapy proven?',
          'answer'   => 'It is a newer treatment and research is still developing. Your doctor explains what is known.',
        ],
        [
          'question' => 'How is it different from PRP?',
          'answer'   => 'PRP uses your own blood. Exosome therapy uses a prepared solution, so no blood draw is '
            . 'needed.',
        ],
        [
          'question' => 'Does it hurt?',
          'answer'   => 'Numbing cream is applied first. Most people feel mild pressure or stinging.',
        ],
      ],
    ],
    'related'      => ['TRT-002', 'TRT-005', 'TRT-001'],
  ],
  'TRT-007' => [
    'category'     => 'Scalp Micropigmentation',
    'intro'        => 'Tiny pigment dots placed in the scalp to create the look of fuller hair or a short-cut '
      . 'hairline, without surgery.',
    'photo'        => ['src' => 'images/treatments/micropigmentation-neutral.webp', 'alt' => 'Pigment pen and a small cup of dark pigment'],
    'price_from'   => 'RM 1,500',
    'price_unit'   => '',
    'facts'        => [
      ['label' => 'Sessions', 'value' => '2–3, a week or two apart'],
      ['label' => 'Session length', 'value' => '2–4 hours'],
      ['label' => 'Anaesthesia', 'value' => 'Numbing cream'],
      ['label' => 'Back to work', 'value' => '1–2 days'],
      ['label' => 'Visible results', 'value' => 'Straight away'],
    ],
    'suitability'  => [
      'text'       => 'Micropigmentation does not grow hair. It changes how the scalp looks, so the effect suits '
        . 'some styles more than others.',
      'suitable'   => [
        'You keep your hair very short or shaved',
        'You want to reduce the contrast of thinning areas',
        'You want to soften a transplant or scar',
      ],
      'assessment' => [
        'You want to grow longer hair over the area',
        'You have an active scalp condition such as psoriasis',
        'You are prone to keloid scarring',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people choose micropigmentation. The result depends on your skin tone '
        . 'and hairstyle.',
      'items' => [
        ['title' => 'Immediate look', 'text' => 'You see the effect after the first session.'],
        ['title' => 'No surgery', 'text' => 'No cuts, grafts or donor hair needed.'],
        ['title' => 'Low maintenance', 'text' => 'No daily products to apply.'],
        ['title' => 'Covers scars', 'text' => 'Can soften the look of transplant scars.'],
        ['title' => 'Natural shading', 'text' => 'Pigment is matched to your hair colour.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Looks',
      'title' => 'Which look are you after?',
      'text'  => 'Micropigmentation does not grow hair. It changes how your scalp looks.',
      'items' => [
        ['label' => 'Very short or shaved hair', 'title' => 'Shaved look', 'text' => 'A full, short-cut hairline.'],
        [
          'label' => 'Short hair with thinning at the crown',
          'title' => 'Added density',
          'text'  => 'Less contrast between scalp and thinning hair.',
        ],
        [
          'label' => 'Transplant or injury scars',
          'title' => 'Scar softening',
          'text'  => 'Pigment blends a scar into the hair around it.',
        ],
      ],
    ],
    'procedure'    => [
      'text'  => 'The look is built in layers over 2–3 sessions, a week or two apart.',
      'items' => [
        ['title' => 'Design', 'text' => 'Your practitioner plans the hairline and shade with you.'],
        ['title' => 'First session', 'text' => 'A base layer of pigment dots is placed.'],
        ['title' => 'Second session', 'text' => 'More dots are added to build density.'],
        ['title' => 'Refinement', 'text' => 'Final touches and adjustments if needed.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'The scalp heals in days. The pigment softens before it settles.',
      'items' => [
        ['time' => 'Days 1–3', 'title' => 'Healing', 'text' => 'Mild redness. Avoid washing or sweating heavily.'],
        ['time' => 'Week 1', 'title' => 'Settling', 'text' => 'The pigment softens and settles into the skin.'],
        ['time' => 'Weeks 2–4', 'title' => 'Final look', 'text' => 'The result is complete after all sessions.'],
        ['time' => 'Every 3–5 years', 'title' => 'Touch-up', 'text' => 'Pigment fades slowly and may need a refresh.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Side effects are usually mild. Your practitioner explains what to expect and how to care '
        . 'for your scalp.',
      'common'      => ['Redness for a day or two', 'Mild tenderness', 'Slight flaking while the scalp heals'],
      'less_common' => ['Pigment spreading or blurring', 'Allergic reaction to pigment', 'Infection'],
    ],
    'doctors'      => [
      'text' => 'Your treatment is planned with our doctors.',
      'ids'  => ['safwan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the size of the area being treated.',
      'tiers'    => [
        ['label' => 'Scar coverage', 'value' => 'From RM 1,500'],
        ['label' => 'Partial scalp', 'value' => 'RM 2,500–3,500'],
        ['label' => 'Full scalp', 'value' => 'RM 4,000–5,000'],
      ],
      'included' => [
        ['title' => 'Consultation', 'text' => 'Hairline design and shade matching.'],
        ['title' => 'All sessions', 'text' => 'Usually 2–3 sessions to build density.'],
        ['title' => 'Aftercare guide', 'text' => 'How to care for your scalp while it heals.'],
        ['title' => 'Touch-up review', 'text' => 'A check-in a few months after treatment.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Does it look natural?',
          'answer'   => 'When shaded and spaced well, it looks like short hair follicles. Your practitioner shows '
            . 'examples first.',
        ],
        [
          'question' => 'Will it fade?',
          'answer'   => 'Pigment fades slowly over several years. A touch-up session refreshes it.',
        ],
        ['question' => 'Can I still grow my hair?', 'answer' => 'You can, but the effect works best with short hair.'],
        [
          'question' => 'Does it hurt?',
          'answer'   => 'Numbing cream is applied. Most people feel a mild scratching sensation.',
        ],
      ],
    ],
    'related'      => ['TRT-003', 'TRT-001', 'TRT-002'],
  ],
  'TRT-008' => [
    'category'     => 'Scalp Care',
    'intro'        => 'A deep cleanse and treatment for an oily, flaky or itchy scalp, planned around your scalp type.',
    'photo'        => ['src' => 'images/marquee/comb.webp', 'alt' => 'White comb'],
    'price_from'   => 'RM 180',
    'price_unit'   => 'session',
    'facts'        => [
      ['label' => 'Sessions', 'value' => 'As needed, often monthly'],
      ['label' => 'Session length', 'value' => 'About 60 minutes'],
      ['label' => 'Anaesthesia', 'value' => 'Not needed'],
      ['label' => 'Back to work', 'value' => 'Same day'],
      ['label' => 'Visible results', 'value' => 'After 1–2 sessions'],
    ],
    'suitability'  => [
      'text'       => 'A healthy scalp is a good base for any hair treatment. This treatment focuses on the scalp '
        . 'itself.',
      'suitable'   => [
        'Your scalp feels oily, flaky or itchy',
        'You have product build-up',
        'You want to prepare your scalp for other treatments',
      ],
      'assessment' => [
        'Your scalp has open wounds or an infection',
        'You have a skin condition that needs medical treatment first',
        'Hair loss is your main concern',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people book scalp care. How often you need it depends on your scalp.',
      'items' => [
        ['title' => 'Deep cleanse', 'text' => 'Clears oil and build-up from the scalp.'],
        ['title' => 'Calms itching', 'text' => 'May reduce flaking and irritation.'],
        ['title' => 'Relaxing', 'text' => 'Includes a gentle scalp massage.'],
        ['title' => 'No downtime', 'text' => 'Return to your day straight after.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Scalp types',
      'title' => 'Start with how your scalp feels',
      'text'  => 'Your scalp is checked under magnification first, then the treatment is chosen.',
      'items' => [
        [
          'label' => 'Oily',
          'title' => 'Deep cleanse and a balancing serum',
          'text'  => 'Hair feels heavy soon after washing.',
        ],
        [
          'label' => 'Flaky',
          'title' => 'Gentle exfoliation and a calming mask',
          'text'  => 'Flakes show on your hair or shoulders.',
        ],
        [
          'label' => 'Itchy',
          'title' => 'Mild cleanse and a soothing serum',
          'text'  => 'Your scalp feels tight or irritated.',
        ],
      ],
    ],
    'procedure'    => [
      'text'  => 'A visit takes about 60 minutes and includes a gentle scalp massage.',
      'items' => [
        ['title' => 'Scalp check', 'text' => 'Your scalp is examined under magnification.'],
        ['title' => 'Cleanse', 'text' => 'A deep cleanse removes oil and build-up.'],
        ['title' => 'Treatment', 'text' => 'A mask or serum is applied for your scalp type.'],
        ['title' => 'Home advice', 'text' => 'You get tips on products and routine.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'There is no downtime. How often you return depends on your scalp.',
      'items' => [
        ['time' => 'Same day', 'title' => 'Fresh scalp', 'text' => 'The scalp feels clean and lighter.'],
        ['time' => 'Weeks 1–4', 'title' => 'Settling', 'text' => 'Oil and flaking may reduce.'],
        ['time' => 'Monthly', 'title' => 'Maintenance', 'text' => 'Regular sessions help keep the scalp balanced.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Scalp care is gentle and side effects are uncommon.',
      'common'      => ['Mild redness straight after', 'Slight tingling from some products'],
      'less_common' => ['Irritation or allergic reaction to a product'],
    ],
    'doctors'      => [
      'text' => 'Your scalp plan is reviewed by our doctors.',
      'ids'  => ['safwan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the treatment your scalp needs.',
      'tiers'    => [
        ['label' => 'Single session', 'value' => 'RM 180'],
        ['label' => 'Package of 4 sessions', 'value' => 'RM 640'],
      ],
      'included' => [
        ['title' => 'Scalp analysis', 'text' => 'Magnified check of your scalp.'],
        ['title' => 'Treatment session', 'text' => 'Cleanse, mask and massage.'],
        ['title' => 'Home care advice', 'text' => 'Product and routine suggestions.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Will this help with hair loss?',
          'answer'   => 'It supports scalp health but does not treat hair loss on its own.',
        ],
        [
          'question' => 'How often should I come in?',
          'answer'   => 'Many people come monthly. It depends on your scalp.',
        ],
        ['question' => 'Can I wash my hair afterwards?', 'answer' => 'Yes, but it is fine to wait until the next day.'],
      ],
    ],
    'related'      => ['TRT-005', 'TRT-001', 'TRT-002'],
  ],
  'TRT-009' => [
    'category'     => 'Facial Hair Transplant',
    'intro'        => 'Follicles moved one by one to fill sparse beard or eyebrow areas, shaped to suit your face.',
    'photo'        => ['src' => 'images/treatments/beard-eyebrow-neutral.webp', 'alt' => 'Curved tweezers and a fine comb tool on a steel tray'],
    'price_from'   => 'RM 6,000',
    'price_unit'   => '',
    'facts'        => [
      ['label' => 'Grafts per session', 'value' => '300–2,000'],
      ['label' => 'Procedure', 'value' => '3–6 hours'],
      ['label' => 'Anaesthesia', 'value' => 'Local'],
      ['label' => 'Back to desk work', 'value' => '3–5 days'],
      ['label' => 'Visible results', 'value' => '6–9 months'],
    ],
    'suitability'  => [
      'text'       => 'A facial transplant moves your own hair, usually from the back of the scalp. It works best '
        . 'with good donor hair.',
      'suitable'   => [
        'Your beard or eyebrows are patchy or sparse',
        'You have healthy hair at the back of your head',
        'Sparse areas have been stable for some time',
      ],
      'assessment' => [
        'Hair loss in the area is recent or patchy from an unknown cause',
        'Your donor area is limited',
        'You have an active skin condition on the face',
      ],
    ],
    'benefits'     => [
      'text'  => 'These are the main reasons people choose a facial transplant. Results depend on your donor hair '
        . 'and skin.',
      'items' => [
        ['title' => 'Your own hair', 'text' => 'Grows like the rest of your hair.'],
        ['title' => 'Shaped to you', 'text' => 'Density and angle planned around your face.'],
        ['title' => 'No long scar', 'text' => 'Small dot marks in the donor area.'],
        ['title' => 'Lasting growth', 'text' => 'Transplanted hair usually keeps growing.'],
      ],
    ],
    'highlight'    => [
      'link'  => 'Grafts',
      'title' => 'How many grafts could you need?',
      'text'  => 'Your doctor counts them once the shape is agreed. These are typical numbers for each area.',
      'items' => [
        ['label' => 'Eyebrows', 'title' => 'Around 400 grafts', 'text' => 'Both brows, shaped to your face.'],
        ['label' => 'Beard patches', 'title' => 'Around 900 grafts', 'text' => 'Gaps on the cheeks and chin.'],
        ['label' => 'Full beard', 'title' => 'Around 1,800 grafts', 'text' => 'Cheeks, jaw, chin and moustache.'],
      ],
    ],
    'procedure'    => [
      'text'  => 'The procedure takes 3–6 hours in one day. You are awake, and the area is numbed.',
      'items' => [
        ['title' => 'Design', 'text' => 'Your doctor maps the shape and density with you.'],
        ['title' => 'Extraction', 'text' => 'Follicles are taken one by one from the back of the scalp.'],
        ['title' => 'Channel opening', 'text' => 'Tiny channels are made at the angle of natural growth.'],
        ['title' => 'Placement', 'text' => 'Grafts are placed by hand, one at a time.'],
      ],
    ],
    'recovery'     => [
      'text'  => 'The face heals in about two weeks. New hair fills in over the following months.',
      'items' => [
        ['time' => 'Days 1–7', 'title' => 'Healing', 'text' => 'Redness and small crusts around grafts.'],
        ['time' => 'Week 2', 'title' => 'Crusts clear', 'text' => 'Most people return to normal routines.'],
        ['time' => 'Months 1–3', 'title' => 'Shedding', 'text' => 'Transplanted hairs often shed. This is expected.'],
        ['time' => 'Months 3–9', 'title' => 'Growth', 'text' => 'New hair grows in and fills out.'],
      ],
    ],
    'side_effects' => [
      'text'        => 'Most side effects are mild and settle on their own. Your doctor goes through these with '
        . 'you before you decide.',
      'common'      => [
        'Redness and swelling around treated areas',
        'Small crusts for about a week',
        'Tenderness in the donor area',
      ],
      'less_common' => [
        'Infection or folliculitis (inflamed hair follicles)',
        'Ingrown hairs',
        'Fewer grafts growing than expected',
      ],
    ],
    'doctors'      => [
      'text' => 'Your procedure is planned and led by our doctors.',
      'ids'  => ['rujhan', 'safwan'],
    ],
    'pricing'      => [
      'text'     => 'Your price depends on the area and number of grafts you need.',
      'tiers'    => [
        ['label' => 'Eyebrows (both)', 'value' => 'RM 6,000–8,000'],
        ['label' => 'Beard patches', 'value' => 'RM 7,000–10,000'],
        ['label' => 'Full beard', 'value' => 'RM 12,000–16,000'],
      ],
      'included' => [
        ['title' => 'Doctor consultation', 'text' => 'Assessment and a shape plan with your doctor.'],
        ['title' => 'Design session', 'text' => 'Shape drawn and agreed before the procedure.'],
        ['title' => 'The procedure', 'text' => 'Extraction and placement under local anaesthesia.'],
        ['title' => 'Aftercare kit', 'text' => 'Saline spray and home care instructions.'],
        ['title' => 'Follow-up review', 'text' => 'A check-in at 9 months to review growth.'],
      ],
    ],
    'concerns'     => [
      'text'  => 'Questions people often ask before they decide.',
      'items' => [
        [
          'question' => 'Does it hurt?',
          'answer'   => 'The area is numbed with local anaesthesia. Most people feel pressure rather than pain.',
        ],
        [
          'question' => 'Can I shave my beard afterwards?',
          'answer'   => 'Usually after about 2 weeks. Your doctor advises based on your healing.',
        ],
        [
          'question' => 'Will the hair look different?',
          'answer'   => 'Scalp hair can be slightly finer. Your doctor selects grafts to match as closely as possible.',
        ],
        ['question' => 'Are results permanent?', 'answer' => 'Transplanted hair usually keeps growing.'],
      ],
    ],
    'related'      => ['TRT-003', 'TRT-007', 'TRT-001'],
  ],
];
