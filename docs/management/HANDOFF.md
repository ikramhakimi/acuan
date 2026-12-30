# Handoff

30 December 2026, branch `sites-RRClinic`. TASK-017, 018 and 019 are completed, built in one spec that `NEXT-TASK.md` still holds.
No next task is chosen yet.

- **Completed:** TASK-001, 003, 004, 005, 006, 007, 008, 011, 012, 013, 014, 015, 016, 017, 018, 019, 020, 031, 033, 036, 037, 038, 039, 071, 072, 073 and 074. The account pages show
  demo records to every client, at the owner's request. Keep them.
- **Open points of TASK-001 and 005, for the owner:** a log in from the assessment without any answers still sends an empty assessment, and
  the last step of the assessment accepts any text as a phone number. See `docs/reviews/CODE-REVIEW.md`.
- **TASK-009, preview states:** completed. A task that adds a state to a page also adds it to `pages/site/data/preview-states.php`. The plan for all pages is in
  [PREVIEW-STATES](../design/PREVIEW-STATES.md). TASK-073 and TASK-074 follow it.
- **Rx product in the assessment:** the ID is in `$_SESSION['assessment']['product']`, or `''`. TASK-021 can use it for the sample decision.
- **Follow-ups:** each delivered product on `/account` shows its state from `product_state()`. In Live only the date moves it, because nobody plays
  the clinic team. Check In on WhatsApp is replaced by TASK-032, and TASK-034 adds to Order Refill.
- **Renewal:** `/account/renewal` opens a new round of the same assessment, in `$_SESSION['rounds']` by assessment number. The rules are in
  `pages/site/data/renewal.php`. After 60 seconds it becomes a new prescription, or doctor's advice after a side effect or health condition.
  TASK-032 can add its rounds with the reason `concern`, and must save each check-in in `$_SESSION['check_ins']`.
- **Branch of TASK-031, 033 and 036:** `rr-task-033`, in the worktree `acuan-pages`. Not merged into `sites-RRClinic` and not pushed.
- **File upload:** use the `file-upload` component for photos and documents. The reply to the doctor still uses `input` with type file.
- **Not tested for the renewal:** Safari, Firefox and a screen reader.
- **Consultation:** every client in Live gets the sample offer in `account-sample.php`. A change is approved after 60 seconds. A missed one shows
  only in the preview. TASK-032 (check-in) should create the offer later.
- **Doctor has a question:** `question` is an outcome and a value of `assessment_status()` in `pages/site/data/account.php`. Replies are in
  `$_SESSION['assessment_replies']`, by assessment number. An own assessment gets a question after "Major illness or surgery".
- **Open points of TASK-014, for the owner:** a shorter status label at 390px, a note that the photo must be chosen again after an error,
  and a form over 8 MB, which loses the typed reply.
- **Message from the doctor:** one for the whole plan, in From Your Doctor. A prescription product shows only its dosage.
- **Check before planning TASK-024:** TASK-071 already limits the cart to one pack and refuses a prescription product without an
  active prescription. Its third part, removing these products on Log Out, closed TASK-025.
- **Waiting for the owner:** the points under "Not decided" in [REQUIREMENTS](../project/REQUIREMENTS.md).
- **Small known fault:** at 390px a list title such as "Hair Assessment A-0714" can break after "A-".
