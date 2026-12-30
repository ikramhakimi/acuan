# Code reviews

Newest first. Added by the master agent from the report of the `code-reviewer` agent.

## TASK-035, Rx refill approval · 31 December 2026 · Passed after one correction

Reviewed: the changed files, by the `code-reviewer` agent, twice. Claude built it.

- Major, fixed: after two days the newest demo order counted as the client's own order and used up an approval, because demo dates move with today.
  `product_order_times()` in `pages/site/data/refill.php`.
- Major, fixed: a hold after the doctor asked to talk ended when the client replied or sent a new assessment. `product_problem_times()`.
- Minor, all fixed: two points in the preview Refill on Hold, checkout details lost when a product is refused, a wrong next step for a pack that was never
  ordered, and old texts.
- To know: while the doctor reads a reply about an assessment, a new check-in without a problem can still get a refill approved, because it is newer.

## TASK-075, 076, 077 and 078, pictures, product rows, refill card and preview groups · 31 December 2026 · Passed after fixes

Reviewed: the changed files, by the `code-reviewer` agent, once. Claude built them, and checked the fixes by script. No agent reviewed the fixes.

- Major, fixed: six treatment photos on the home page had no edge. `pages/site/sections/treatments.php`.
- Major, fixed: the date to order by counted calendar days, but delivery takes working days. `order_by_date()` in `pages/site/data/account.php` now
  counts Monday to Friday. It does not know public holidays.
- Minor, fixed: a set without a size would give a PHP warning on the refill card, and the Borders page did not name the pictures without an edge.

## TASK-032, check-in page · 30 December 2026 · Passed after one correction

Reviewed: the changed files, by the `code-reviewer` agent, twice. Claude built it.

- Major, fixed: a check-in and its refill request left the card after midnight, because the number of a demo order changes with the date.
  `follow_up_key()` in `pages/site/data/product-state.php`.
- Major, fixed: Pick a Time in a preview opened Live. Two states were added to the Consultation group.
- Minor, all fixed: Pick a Time was missing after a second problem, a Problem form over 8 MB opened at the wrong step, a finished consultation was still
  offered, and three points of formatting.
- Closed by TASK-035: Finas Blue could still be ordered with its active prescription after the doctor said to stop.
- Note: a page load stopped for 30 seconds in some test runs. 36 later loads were normal. The cause is not known.

## Merge of `rr-task-033` into `sites-RRClinic` · 30 December 2026 · Checked by the master

The Rx decision and the renewal were built on separate branches. A read of the merged code found two faults that neither branch had alone. Both are fixed
and tested. No other agent reviewed these fixes.

- Major, fixed: a client could still order the recommended product after a newer renewal of that same product ended in doctor's advice, or was open.
  `can_order()` and `rx_state()` now follow the newest answer, through `newer_renewal()` in `pages/site/data/renewal.php`.
- Major, fixed: the doctor's decision disappeared from `/account` when a renewal was newer than the assessment. `pages/site/account.php`.
- Minor, open for the owner, as on `rr-task-033`: without an own assessment, the shop says Start Assessment for a product whose renewal is with the doctor.

## TASK-027, walk through the Rx flow · 30 December 2026 · Passed

A check by the master on the local site. No code changed, so there was no diff to review. No path failed. Minor, open for the owner:

- Start Free Assessment on an Rx product page does not take the product along. The client gets a care plan with everyday picks, and no answer about
  that product. Two links on the page do this. `pages/site/partials/product-information.php:35`, `pages/site/partials/product-assessment.php`.
- At 390px on `/account`, the refill and doctor panel comes before the doctor's decision, so the decision starts near the bottom of the first screen.
- At 390px on the confirmation page, a long email address breaks in the middle: "test.client@example.co" and "m".
- Note: `rx_ordered()` counts an order made in the same second as a new assessment. Only a script can be that fast.

## TASK-024, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-024/attempt-1/task.diff`, by the `code-reviewer` agent. Codex built it. The master ran the checks that reading
cannot prove.

- No findings. Only the 5 allowed files changed.
- Note: the comment at the top of `pages/site/data/clinic-products.php` still says Rx products cannot go in the cart. The file was outside the spec.
- Older fault, open for the owner: at 390px an order number can break after a hyphen, as in "RR-261230-" and "6142".

## TASK-023, attempt 2 · 30 December 2026 · Passed after one correction

Reviewed: `.agents/runs/TASK-023/attempt-1/task.diff` and `attempt-2/task.diff`, by the `code-reviewer` agent.

- Major, fixed: Start Assessment on every Rx card got less side padding, 136px wide in place of 152px.
- Minor, fixed: the comment at the top of `rx-dialog.php` did not mention the second version of the dialog.
- Older fault, open for the owner: at 390px, Continue Assessment is 180px wide on a photo of 165px. It was the same before this task.
- Note: the Free Hair Assessment card on the product page says Start Free Assessment in every state. The file was outside the spec.

## TASK-022, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-022/attempt-1/task.diff`, by the `code-reviewer` agent. Claude built it. The master ran the checks that reading
cannot prove.

- No findings. Only the 6 allowed files changed.

## TASK-021, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-021/attempt-1/task.diff`, by the `code-reviewer` agent. Codex built it. The master ran the checks that reading
cannot prove.

- No findings. Only the allowed file changed.

## TASK-036 and 033, attempt 2 · 30 December 2026 · Passed

Reviewed: the branch `rr-task-033` at 4e7db91, with the `file-upload` component from `main`, and the fixes at 270a651, by the `code-reviewer` agent.
Claude built it. The master ran the checks that reading cannot prove.

- Major, fixed: without JavaScript a photo row still said "No photo chosen" after a choice. The browser's own file field shows now.
- 12 minor, fixed, and read again by the reviewer. Most are in `components/file-upload/file-upload.js`: files that came back after a reset, a drop that
  did not say it was busy, lost focus, and a drop beside the field that opened the photo and lost the form. A post from another site to
  `/account/renewal` now gets 403 before the log in check. `public/.htaccess` hides a PHP 8 warning for a form over 8 MB.
- 2 minor from the second read, fixed: the state of a saved file after a reload in Firefox, and the docs of `form`. The reviewer did not read these.
- Minor, accepted by the master: without the `DataTransfer` constructor every choice is refused. Those browsers are older than Tailwind 4 supports.
- Minor, accepted, older than this task: the summary of a `form` keeps its count until the next send.
- Note: `pages/site/account-assessment.php` still checks the log in before the origin, so a post from another site goes to `/login`. Nothing is saved.

## TASK-036 and 033, attempt 1 · 30 December 2026 · Changes required

Reviewed: the first version of the renewal, by the `code-reviewer` agent. Claude built it.

- Major, fixed: a refused photo was not announced to screen readers.
- 3 minor, fixed: unknown answers were dropped without a message, older browsers did not know an option for turned photos, and one class was not used.

## TASK-031, attempt 1 · 30 December 2026 · Passed

Reviewed: the diff of commit ab4787d, by the `code-reviewer` agent. Claude built it. The master ran the checks that reading cannot prove.

- No findings. Only the two allowed files changed.

## TASK-017, 018 and 019, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-017/attempt-1/task.diff`, by the `code-reviewer` agent. Codex built it. The master ran the checks that reading
cannot prove.

- No findings. Only the 10 allowed files changed.
- Changed after the review, at the owner's request: the product line on the questions uses `text-xs text-muted`. `pages/site/assessment-quiz.php`.

## TASK-020, 037, 038 and 039 · 30 December 2026 · Passed

Reviewed: commits 6f20a50 and ea9c5ad, by the master agent, in another chat than the one that built them.

- No findings in the code. An unknown policy gives a 404, and no link on the client side goes to `#`.
- The policy copy agrees with the delivery, returns, reply and consultation texts on the site. The clinic must still confirm all of it.
- Not reviewed by another agent: the privacy link on `/register`, added by the master afterwards and tested.

## TASK-015, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-015/attempt-1/task.diff`, by the `code-reviewer` agent. Claude built it. The master ran the checks that reading cannot
prove.

- Minor, fixed after the review: a change form that was open while the client logged out and in again, or missed the consultation, booked a
  time without approval. `pages/site/account-consultation.php`. The master tested the fix. The reviewer did not read it.
- Note: a post from another site by a guest goes to `/login`, not 403, as on the assessment page. Nothing is saved.

## TASK-074, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-074/attempt-1/task.diff`, by the `code-reviewer` agent. The master ran the checks that reading cannot prove.

- Minor, accepted by the owner: with saved answers, a start button on an older preview, such as `/treatments?state=guest`, now says Start in place of Continue
  Assessment. It still opens Live at the saved question. `refresh_assessment_links()` in `pages/site/partials/assessment.js`. The spec did
  not ask for this change.
- Note, older than this task: at 390px the header of the send page cuts "Assessment complete" to "Assessment com…".

## TASK-073, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-073/attempt-1/task.diff`, by the `code-reviewer` agent. The master ran the checks that reading cannot prove.

- No findings in the diff.
- Major, fixed, older than this task: `$set_products` was used in `pages/site/partials/product-information.php:55-66` and set nowhere since commit
  fcd1cb8. On PHP 8.x every product page gave error 500. On PHP 7.4 a single product showed "In this set" in place of Ingredients. The master
  found it and fixed it in `product.php` with the owner's approval. The reviewer did not read this fix.
- Note: Order Placed, Logged In also offers Start Free Assessment, because the sample client has no assessment of their own. The spec allows
  no other change in that file.
- Note: at 390px a long email on the confirmation page breaks inside the word.

## TASK-001, 003, 004, 005 and 006 · 30 December 2026 · Passed

Reviewed: commits 1ffdd38, d5d63fd, 3c71588, 40ac6a0 and f0b3953, by the master agent, in another chat than the one that built them.
The flows were tested with `curl` on the local site, with the uncommitted work of TASK-009 in place. No browser was used.

- Minor, open: `/login?from=assessment` without any answers still sends an assessment, so the doctor gets an empty one. The cause is
  `save_assessment()` in `pages/site/data/account.php`.
- Minor, open: the last step of the assessment accepts any text as a phone number on the server. `/register` refuses it.

```text
## TASK-009 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-009/attempt-1/task.diff`, by the `code-reviewer` agent. Codex built it.

- Minor, fixed: Download My Data in Care Plan Ready leaves out the prescription. `pages/site/account-profile.php`, the `download` part.
- Minor, open: without JavaScript, a form in a preview is sent and changes the live session. The spec asks for the block in the script.

## TASK-014 · 30 December 2026 · Passed after one correction

Reviewed: `.agents/runs/TASK-014/attempt-2/task.diff`, by the `code-reviewer` agent. Claude built it.

- Major, fixed: the browser cut a pasted reply at 1,000 characters without a word, so the error never showed.
- Minor, fixed: a care plan could show a review date before the client's reply. One line was too long.
- Note: after an error the browser empties the photo field, so the client chooses the photo again. The page does not say so.
- Note: with a form over 8 MB, PHP 8.2 on MAMP prints its own warning above the page, because `display_startup_errors` is on. PHP 7.4 does not.

## TASK-000, attempt 1 · date · Passed or Changes required
Reviewed: path to task.diff
Findings: [Blocker | Major | Minor] file:line, problem, fix
Criteria: each one, met or not, with evidence
Not checked:
```

## TASK-013, attempt 2 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-013/attempt-2/task.diff`, after the prescription product moved into the list of products.

- No findings. The master ran the checks that reading cannot prove.
- Note: a few new lines are longer than 120 characters.

## TASK-013, attempt 1 · 30 December 2026 · Changes required, then fixed

Reviewed: `.agents/runs/TASK-013/attempt-1/task.diff`. The master checked the fixes on the local site.

- Major, fixed: the prescription came before the products, against the spec.
- Minor, fixed: an expired prescription looked current, WhatsApp was not named on screen, and a sample note did not match the answers.

## TASK-008, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-008/attempt-1/task.diff`

- No findings. All eight criteria met. The master ran the checks that reading cannot prove.

## TASK-007, 011, 012, 016, 071 and 072 · 29 December 2026 · Passed after two corrections

Reviewed: `.agents/runs/account-review/attempt-1/task.diff`, by the `code-reviewer` agent. The page `/project` was included.

- Major, fixed: prescription products stayed in the session cart after Log Out, and showed for the next client.
- Major, fixed: a log in over another account kept the first client's assessment, order and checkout details.
- Major, fixed: the profile had the ID `address` twice, so the label missed its field.
- Major, fixed: found in the first correction. Saving Personal Details could empty the address of an unfinished checkout. The master
  tested this last fix. The reviewer proposed it and did not read it again.
- Minor, fixed: missing size of a set, checkout after a profile change, Renew Prescription during a review, time zone, formatting.
- Minor, open: when Buy Again skips a product, only screen readers are told.
- Minor, open: an order from a session older than this change is not listed on the account.
- Note: `/project` has no log in. Decide before the site goes on a public server.

## TASK-011, attempt 2 · 29 December 2026 · Passed

Reviewed: `.agents/runs/TASK-011/attempt-2/task.diff`

- No findings. Both corrections are right, and nothing else changed.
- Known limit: a guest's order shows for whoever logs in next in the same browser, until Log Out.

## TASK-011, attempt 1 · 29 December 2026 · Changes required

- Major, fixed: `account_products()` hid a client's order when the checkout email differed from the account email.
- Minor, open: after the sample person orders a refill, the new order does not show on the account. Part of TASK-007.
