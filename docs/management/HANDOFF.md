# Handoff

30 December 2026, branch `sites-RRClinic`. TASK-026 is closed as already covered, with no code change. The documents are not committed.
TASK-027, the walk through the Rx flow, is completed: all 42 paths pass. `NEXT-TASK.md` still holds its spec.
M4 is done: the owner accepted the screenshots of TASK-029. Next: M5, the time after delivery.

- **Completed:** TASK-001, 003, 004, 005, 006, 007, 008, 011, 012, 013, 014, 015, 016, 017, 018, 019, 020, 021, 022, 023, 024, 025, 026, 027, 028, 029, 030, 037, 038, 039, 070, 071, 072, 073 and 074. The account pages show
  demo records to every client, at the owner's request. Keep them.
- **Open points of TASK-027, for the owner:** Start Free Assessment on an Rx product page loses the product, the decision comes after the refill panel at
  390px, and a long email breaks on the confirmation page. See `docs/reviews/CODE-REVIEW.md`.
- **Open points of TASK-001 and 005, for the owner:** a log in from the assessment without any answers still sends an empty assessment, and
  the last step of the assessment accepts any text as a phone number. See `docs/reviews/CODE-REVIEW.md`.
- **TASK-009, preview states:** completed. A task that adds a state to a page also adds it to `pages/site/data/preview-states.php`. The plan for all pages is in
  [PREVIEW-STATES](../design/PREVIEW-STATES.md). TASK-073 and TASK-074 follow it.
- **Rx product in the assessment:** the ID is in `$_SESSION['assessment']['product']`, or `''`. `rx_decision()` in `pages/site/data/account.php` gives
  the sample decision: `recommended` or `alternative` with a product, `talk`, or `''`. `rx_state()` gives the state in the shop.
- **Who can order an Rx product:** `can_order()` in `account.php`, read by every button, the cart and the checkout. It needs a log in, and an
  active prescription or the recommended product. `rx_ordered()` closes the recommended product after one order. TASK-035 opens the next one.
- **No log in step at checkout for Rx products:** a guest cannot get there with one, see TASK-026. Small known gap: after Log Out in another
  tab, an open checkout goes on without the Rx product and does not say so.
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
- **Waiting for the owner:** the points under "Not decided" in [REQUIREMENTS](../project/REQUIREMENTS.md).
- **Outdated comment:** the top of `pages/site/data/clinic-products.php` still says Rx products cannot go in the cart.
- **Small known fault:** at 390px a list title such as "Hair Assessment A-0714" can break after "A-", and an order number after a hyphen.
