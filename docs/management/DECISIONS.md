# Decisions

Newest first. Only decisions the owner made or approved.

| Date | Decision | Reason |
| --- | --- | --- |
| 30 December 2026 | Your Check-ins is the first section of the Assessments page, not a page of its own | The owner asked for a place to read check-ins again |
| 30 December 2026 | In Live, the free consultation appears only after a check-in. In the mockup the doctor offers it when hair gets worse, or for a side effect of an Rx product | A consultation is free only when the doctor offers it. Approved with the spec of TASK-032 |
| 30 December 2026 | A check-in is about one product, and is possible before the follow-up date. One assessment never has two open rounds: a problem joins the open one, and a renewal waits for it | The flow did not say. Approved with the spec of TASK-032 |
| 30 December 2026 | One recommendation of an Rx product covers one order of one pack. The next pack waits for a check-in and the doctor's approval, or a new assessment. In Live, `RR-006` still follows its demo prescription. The empty cart suggests everyday products only | The flow did not say. Approved with the spec of TASK-024 |
| 30 December 2026 | While the doctor reads the answers or waits for a reply, every Rx product in the shop shows it. After the decision, the products it is not about go back to Start Assessment. An active prescription also counts as Recommended for You. Every version of the dialog offers products without Rx | The flow did not say. Approved with the spec of TASK-023 |
| 30 December 2026 | The decision about an Rx product is the first card on `/account`, above the demo question. Until TASK-024, an Rx product that cannot be ordered yet shows View Product. When the doctor chooses a kit, its products are not also listed one by one | The flow did not say. Approved with the spec of TASK-022 |
| 30 December 2026 | In the sample Rx rule, every health answer except None of these is a health condition. Patchy bald spots do not matter when the hairline, crown or overall thinning is also chosen. After a reply about an illness, a client who asked about an Rx product gets advice, not a care plan | The flow did not say. Approved with the spec of TASK-021 |
| 30 December 2026 | Uploads use one `file-upload` component from `main`, after the one of Wireland. The renewal photos use it too, in place of a card that is one large button | The owner asked for a component, and one look is used everywhere |
| 30 December 2026 | A renewal needs 3 photos and a few questions, or only the health question after a check-in under 14 days old. In the mockup, any side effect or health condition ends in doctor's advice | The owner asked for the flow of Wireland. Approved with the spec of TASK-036 and 033 |
| 30 December 2026 | Only a client whose doctor offers a free consultation books online, after an assessment and a check-in. A walk-in is paid. At the clinic or by video call, and still free after a missed one | The owner gave the rule. Approved with the spec of TASK-015 |
| 30 December 2026 | Clients can request a change to a booking, and the operations team must approve it. A first booking needs no approval. The 24 hours in the refund policy is advice: a later request is still accepted until the start | The owner gave the rule for approval, and accepted the 24 hours as advice. Approved with the spec of TASK-015 |
| 30 December 2026 | While a client's own question from the doctor is open, a new assessment opens that question instead. A reply needs text, and a photo is a JPG or PNG up to 5 MB. In the mockup, a recent illness or surgery makes the doctor ask | One assessment at a time, and replying is quicker than 10 questions. Approved with the spec of TASK-014 |
| 29 December 2026 | Build the account pages and demo controls first, then bugs that disturb a demo. Edge cases go last (M8) | The project is a mockup: what people see matters most |
| 29 December 2026 | `docs/management/TASKS.md` is the only task list. The task files in `flows/` moved into it | One source of truth for all agents |
| 29 December 2026 | The code review skill is named `task-code-review` | Claude Code already has a built-in `/code-review` |
| 29 December 2026 | Docs that `AGENTS.md`, `DESIGN.md` or `flows/` already cover are short pointers | No duplicated rules |
