# Handoff

31 December 2026, branch `sites-RRClinic`. `rr-task-033`, with TASK-031, 033 and 036, is merged in. M4 is done, and M5, the time after delivery, has
TASK-034 left. TASK-035 is completed. No next task is chosen yet. `NEXT-TASK.md` still holds the spec of TASK-035.

- **In Review:** TASK-075, 076, 077 and 078, built by Claude. Reviewed and committed, not pushed. They wait for the owner to call them Completed.
- **Completed:** TASK-001, 003, 004, 005, 006, 007, 008, 011, 012, 013, 014, 015, 016, 017, 018, 019, 020, 021, 022, 023, 024, 025, 026, 027, 028, 029, 030, 031, 032, 033, 035, 036, 037, 038, 039, 070, 071, 072, 073 and 074. The account pages show
  demo records to every client, at the owner's request. Keep them.
- **Open points of TASK-027, for the owner:** Start Free Assessment on an Rx product page loses the product, the decision comes after the refill panel at
  390px, and a long email breaks on the confirmation page. See `docs/reviews/CODE-REVIEW.md`.
- **Open points of TASK-001 and 005, for the owner:** a log in from the assessment without any answers still sends an empty assessment, and
  the last step of the assessment accepts any text as a phone number. See `docs/reviews/CODE-REVIEW.md`.
- **TASK-009, preview states:** completed. A task that adds a state to a page also adds it to `pages/site/data/preview-states.php`. The plan for all pages is in
  [PREVIEW-STATES](../design/PREVIEW-STATES.md). TASK-073 and TASK-074 follow it.
- **Rx product in the assessment:** the ID is in `$_SESSION['assessment']['product']`, or `''`. `rx_decision()` in `pages/site/data/account.php` gives
  the sample decision: `recommended` or `alternative` with a product, `talk`, or `''`. `rx_state()` gives the state in the shop.
- **Who can order an Rx product:** `can_order()` in `account.php`, with the rules in `pages/site/data/refill.php`. Approvals are worked out from the records, never stored.
  `rx_refill_status()` says why an active prescription cannot be ordered now. `require_cart_approval()` checks again at checkout and payment.
- **Refill limits of Live:** no order is ever delivered, so the second pack of a renewed Finox Red and of a recommended product cannot be reached.
- **No log in step at checkout for Rx products:** a guest cannot get there with one, see TASK-026. Small known gap: after Log Out in another
  tab, an open checkout goes on without the Rx product and does not say so.
- **Open points of TASK-023, for the owner:** at 390px, Continue Assessment is wider than the photo of a card, as before the task. And the
  Free Hair Assessment card on the product page says Start Free Assessment also after an assessment was sent.
- **Follow-ups:** each delivered product on `/account` shows its state from `product_state()`. In Live the date and
  a check-in move it, because nobody plays the clinic team. TASK-034 adds to Order Refill.
- **Renewal:** `/account/renewal` opens a new round of the same assessment, in `$_SESSION['rounds']` by assessment number. The rules are in
  `pages/site/data/renewal.php`. After 60 seconds it becomes a new prescription, or doctor's advice after a side effect or health condition.
- **Check-in:** `/account/checkin?product=`, with its rules in `pages/site/data/check-in.php`. `$_SESSION['check_ins']` is a list by assessment number. A problem opens
  or joins a round with the reason `concern`. The outcome goes to `$_SESSION['follow_ups'][follow_up_key($order)][product]`: always use that helper,
  because the number of a demo order changes every day.
- **For TASK-034:** an outcome other than `doctor` or `done` takes the place of the check-in on the card.
- **A renewal and a decision about the same product:** the newest answer of the doctor counts. `newer_renewal()` in `renewal.php` closes a
  recommendation when a later renewal of that product is open or ended in advice. The shop then says In Review or Talk to Our Doctor.
- **File upload:** use the `file-upload` component for photos and documents. The reply to the doctor still uses `input` with type file.
- **Not tested for the renewal and the check-in:** Safari, Firefox and a screen reader.
- **Consultation:** a check-in creates the offer: see `check_in_offer()`. The one in `account-sample.php` is for previews. A change is approved after 60 seconds. A missed one shows
  only in the preview.
- **Doctor has a question:** `question` is an outcome and a value of `assessment_status()` in `pages/site/data/account.php`. Replies are in
  `$_SESSION['assessment_replies']`, by assessment number. An own assessment gets a question after "Major illness or surgery".
  After the reply it gets advice when it is about an Rx product, or else a care plan.
- **Open points of TASK-014, for the owner:** a shorter status label at 390px, a note that the photo must be chosen again after an error,
  and a form over 8 MB, which loses the typed reply.
- **Message from the doctor:** one for the whole plan, in From Your Doctor. A prescription product shows only its dosage.
- **Waiting for the owner:** the points under "Not decided" in [REQUIREMENTS](../project/REQUIREMENTS.md).
- **Outdated comment:** the top of `pages/site/data/clinic-products.php` still says Rx products cannot go in the cart.
- **Small known fault:** at 390px a list title such as "Hair Assessment A-0714" can break after "A-", and an order number after a hyphen.
