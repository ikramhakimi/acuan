# Handoff

30 December 2026, branch `sites-RRClinic`. TASK-014 is committed, and `NEXT-TASK.md` still holds its spec until the next one is written.

- **Completed:** TASK-007, 008, 011, 012, 013, 014, 016, 071 and 072. The account pages show demo records to every client, at the owner's
  request. Keep them.
- **Built and merged, but still Backlog in TASKS:** TASK-001 (1ffdd38), TASK-005 (40ac6a0), TASK-006 (f0b3953) and TASK-004 (3c71588),
  from other chats. This chat did not review them or check their criteria. Do that, and get the owner's verdict on the UI, before
  they are marked Completed.
- **Next:** TASK-009, the demo controls.
- **Doctor has a question:** `question` is an outcome and a value of `assessment_status()` in `pages/site/data/account.php`. Replies are in
  `$_SESSION['assessment_replies']`, by assessment number. An own assessment gets a question after "Major illness or surgery".
- **Open points of TASK-014, for the owner:** a shorter status label at 390px, a note that the photo must be chosen again after an error,
  and a form over 8 MB, which loses the typed reply.
- **Message from the doctor:** one for the whole plan, in From Your Doctor. A prescription product shows only its dosage.
- **Check before planning TASK-024:** TASK-071 already limits the cart to one pack and refuses a prescription product without an
  active prescription. Its third part, removing these products on Log Out, closed TASK-025.
- **Waiting for the owner:** the points under "Not decided" in [REQUIREMENTS](../project/REQUIREMENTS.md).
- **Small known fault:** at 390px a list title such as "Hair Assessment A-0714" can break after "A-".
