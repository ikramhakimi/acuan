# Handoff

30 December 2026, branch `sites-RRClinic`. TASK-023 is completed. `NEXT-TASK.md` holds its spec.
TASK-024 is the recommended next task, not planned yet.

- **Completed:** TASK-001, 003, 004, 005, 006, 007, 008, 011, 012, 013, 014, 015, 016, 017, 018, 019, 020, 021, 022, 023, 037, 038, 039, 071, 072, 073 and 074. The account pages show
  demo records to every client, at the owner's request. Keep them.
- **Open points of TASK-001 and 005, for the owner:** a log in from the assessment without any answers still sends an empty assessment, and
  the last step of the assessment accepts any text as a phone number. See `docs/reviews/CODE-REVIEW.md`.
- **TASK-009, preview states:** completed. A task that adds a state to a page also adds it to `pages/site/data/preview-states.php`. The plan for all pages is in
  [PREVIEW-STATES](../design/PREVIEW-STATES.md). TASK-073 and TASK-074 follow it.
- **Rx product in the assessment:** the ID is in `$_SESSION['assessment']['product']`, or `''`. `rx_decision()` in `pages/site/data/account.php` gives
  the sample decision: `recommended` or `alternative` with a product, `talk`, or `''`. The account shows it since TASK-022 and the shop since TASK-023. TASK-024 uses it next. Do not add
  the product to `doctor_picks()` before TASK-024, because the cart would refuse it.
- **Rx decision in the account and the shop:** `account_rx_row()`, the card and the product page show Add to Cart when `can_order()` allows it.
  Otherwise they show View Product, or See Care Plan on the product page. So TASK-024 only has to change `can_order()` for the buttons.
  `rx_state()` in `account.php` gives the state in the shop. Previews: `rx-recommended`, `rx-alternative` and `rx-talk`.
- **Open points of TASK-023, for the owner:** at 390px, Continue Assessment is wider than the photo of a card, as before the task. And the
  Free Hair Assessment card on the product page says Start Free Assessment also after an assessment was sent.
- **Consultation:** every client in Live gets the sample offer in `account-sample.php`. A change is approved after 60 seconds. A missed one shows
  only in the preview. TASK-032 (check-in) should create the offer later.
- **Doctor has a question:** `question` is an outcome and a value of `assessment_status()` in `pages/site/data/account.php`. Replies are in
  `$_SESSION['assessment_replies']`, by assessment number. An own assessment gets a question after "Major illness or surgery".
  After the reply it gets advice when it is about an Rx product, or else a care plan.
- **Open points of TASK-014, for the owner:** a shorter status label at 390px, a note that the photo must be chosen again after an error,
  and a form over 8 MB, which loses the typed reply.
- **Message from the doctor:** one for the whole plan, in From Your Doctor. A prescription product shows only its dosage.
- **Check before planning TASK-024:** TASK-071 already limits the cart to one pack and refuses a prescription product without an
  active prescription. Its third part, removing these products on Log Out, closed TASK-025.
- **Waiting for the owner:** the points under "Not decided" in [REQUIREMENTS](../project/REQUIREMENTS.md).
- **Small known fault:** at 390px a list title such as "Hair Assessment A-0714" can break after "A-".
