# TASK-036 and TASK-033 · Renew a prescription as a new round

- Prepared: 30 December 2026, checked against the code on `rr-task-031` after TASK-017 was merged in
- Branch: `rr-task-033`, in the worktree `acuan-pages`
- Developer: Claude. This worktree has no `.agents` or `node_modules`
- Approved: 2026-12-30, owner: "approve TASK-036 + 033, proceed"

One spec for both, because a renewal is the first thing that opens a new round. TASK-036 is the round, TASK-033 is the page.

## Goal

A client whose prescription has ended presses Renew Prescription, adds 3 photos, answers a few questions and sends them to the doctor. Their
earlier assessment stays. After the review they can order again. The flow follows Wireland: Prescriptions, Renew Prescription,
`/account/renewal`.

## Current behavior

- Renew Prescription opens `/assessment-quiz`, all 10 questions without photos (`pages/site/account-prescriptions.php:42-51`). Sending them creates
  a separate assessment that has no link to the prescription, and the prescription stays expired.
- An assessment has one set of answers and one result. `account_assessments()` in `pages/site/data/account.php` has no rounds.
- In Live every client sees RX-1187, Finox Red, expired, from assessment A-0871. The preview Prescription Expired has RX-2318 from A-1042.
- `assessment.js` shows one step at a time, keeps the answers in the browser, and at the end opens a link. It cannot send a form or take photos.
- The markup of a question is inside `assessment-quiz.php`. The drawer of the header always says Exit Assessment.
- PHP accepts 8 MB per form on both local versions. Three photos from a phone can be larger, and then PHP drops the whole form.

## Wireland, and what differs here

Same: the page, one step per screen, 3 photos first, the questions and their order, health last, Send to My Doctor, and both pages for "nothing to
renew" and "already with our doctor".

| Wireland | Here | Why |
| --- | --- | --- |
| Side effects of minoxidil only | Those of finasteride, dutasteride and minoxidil | Our prescription products contain them |
| Goes back to the account after sending | Opens the assessment, with "Your renewal is sent." | The client sees that it was received, and what comes next |
| Always 6 steps | One step, health only, after a check-in under 14 days old | A rule in `flows/assessment.md` |
| Photos go up as they are | Made smaller in the browser first | The 8 MB limit |

## Required change

### 1. Rounds (TASK-036)

- A round belongs to an assessment, by number: reason (`renewal`, later `concern` from TASK-032), time sent, answers, number of photos, and
  the prescription it renews. Kept in `$_SESSION['rounds']`. The latest round is the current one. Log Out removes all.
- An assessment with a round shows the state of that round, and moves to the top of `/account/assessments`. Its first answers and the first message of the
  doctor stay readable below, under "Earlier".
- States, with the pretend doctor and `REVIEW_SECONDS` (60 seconds) as today:
  - **With our doctor**, until the review.
  - **Reviewed**: a new prescription for the same product, issued today, valid for 6 months, 3 packs. The doctor's message says that they can order again.
  - **Doctor's advice**: no new prescription, and the existing buttons Message Us and Visit the Clinic. Sample rule: any side effect, or any health
    answer other than None of these, the same as TASK-021 for a prescription product. A doctor sets the real rule in TASK-044.
- Other assessments do not block a renewal, also when one is with the doctor or waits for a reply. One renewal can be open at a time.

### 2. Prescriptions

| Prescription | Status | Button |
| --- | --- | --- |
| Expired, or no packs left | As today | Renew Prescription, to `/account/renewal?prescription=rx-1187` |
| Its renewal is with the doctor | With our doctor | See Renewal, to the assessment |
| Its renewal ended in advice | As today | See Doctor's Advice, to the assessment |
| Renewed | As today | None. "Renewed as RX-…", with a link to the new one |

- The new prescription is first in the list, Active, with Add to Cart. Cart and checkout accept it through `can_order()`, without a change there.
- An order counts only against the prescription that was the latest when it was placed. Otherwise old orders would use up the new packs.

### 3. The page, `/account/renewal` (TASK-033)

- For logged in clients. A guest goes to `/login`. Uses the `assessment` layout, with "Renewal progress", Exit Renewal and Back to
  Prescriptions on the first step.
- `?prescription=` picks one of the client's own that can be renewed. Without it, the newest one that can.
- Six steps:

| Step | Title | Answers |
| --- | --- | --- |
| 1 | Renew Your {product} | 3 photos, all required: Top of your head, Front hairline, Crown. "Only our clinical team sees your photos." |
| 2 | How often have you used your treatment? | Every day, as directed. Most days. Some days. I've stopped using it |
| 3 | How does your hair look since you started? | Better. About the same. Worse. Not sure |
| 4 | How is your hair shedding? | Less than before. About the same. More than before. Not sure |
| 5 | Have you noticed any of these? | Lower sex drive. Erection problems. Breast tenderness or swelling. Low mood. Dizziness or a fast heartbeat. Swollen ankles or face. Itchy or irritated scalp. None of these |
| 6 | Do any of these apply to you? | The health question of the assessment, unchanged. Button: Send to My Doctor |

- Step 1 says why the prescription ended: it expired on its date, or it has no packs left.
- After a check-in for the same assessment in the last 14 days, only step 6 shows. The doctor uses the photos and answers of that check-in. TASK-032
  writes the check-ins. Until then this is seen in the preview only.
- When a renewal is open: "Your Renewal Is with Our Doctor", See Renewal. When nothing can be renewed: "There's Nothing to Renew", Back to Prescriptions.

### 4. Photos

- Each photo shows a small preview and can be changed. JPG or PNG. `reply_photo_error()` checks each one on the server.
- The browser makes each photo at most 1,600 px on its longest side before sending. A file it cannot use shows the message of `file-upload`, with the file name.
- Mockup: photos are checked and never stored. Only their number is kept, as with a reply to the doctor.

### 5. Sending

- Everything is sent in one form, at the last step. The server checks origin, each photo and that every question has a valid answer.
- With an error, nothing is saved. The page shows what is missing, at that step, with the answers kept. The photos must be chosen again, and the message
  says so. A form over 8 MB gets its own message.
- After sending: 303 to `/account/assessments/a-0871`, with "Your renewal is sent." once. Reload does not send again. A second form does not open a
  second round.
- Answers are not kept in the browser, and `rr-assessment` is never read or changed. A reload starts again, because a browser cannot keep the photos.
- Without JavaScript, all steps show in one form, and sending works for photos within the limit.

### 6. The overview

- In Your Products, a product with an ended prescription links straight to the renewal: Renew Prescription in place of See Prescription.
  With its renewal at the doctor it shows "With your doctor". Renewed, it shows "Prescription renewed" and Order Refill.
- What's Next gets "Our doctor reviews your renewal", Within 24 hours, while it is open.

### 7. Shared code

- The markup of a question moves from `assessment-quiz.php` to a partial that both pages use. The HTML of the quiz stays the same.
- `assessment.js` gets an option for a form that is sent at the last step and not kept in the browser. The photo step uses the `file-upload` component.
  TASK-032 uses both again.

### 8. Preview states

**Renewal**, on `/account/renewal`: Live, Nothing to Renew, Photos (step 1), Questions (step 2), Last Step (step 6), After a Check-in
(health only), With Errors, and Renewal Sent.

**Client journey** and **Profile**, after Prescription Expired:

| Key | Name | Description |
| --- | --- | --- |
| `renew-sent` | Renewal Sent | With our doctor |
| `renew-done` | Prescription Renewed | Can order again |
| `renew-advice` | Renewal, Doctor's Advice | Not renewed, talk to us instead |

In Prescription Expired, Renew Prescription opens Photos. Send to My Doctor in the preview opens Renewal Sent, without sending a form.

## Allowed files

- New: `pages/site/account-renewal.php`, `pages/site/data/renewal.php` (rounds, questions, rules), `pages/site/partials/assessment-step.php`,
  `components/file-upload/` (from `main`; it replaced `photo-step.js` on 2026-12-30, by the owner's decision)
- `src/routes.php`: the route. `scripts/app.js`: comes from `main`
- `pages/site/assessment-quiz.php`: use the partial. `pages/site/partials/assessment.js`: the option of part 7
- `layouts/partials/site/assessment-header.php`: labels and exit link as optional values
- `pages/site/account.php`, `account-prescriptions.php`, `account-assessments.php`, `account-assessment.php`, `partials/account-page.php`
- `pages/site/data/account.php`, `data/product-state.php`, `data/preview-states.php`, `data/preview.php`

## Do not change

- `components/`, `styles/`, and the questions, storage and ways to send of the assessment.
- The check-in (TASK-032), next supply (TASK-034), refill approval (TASK-035) and the dashboard side.
- The demo records, and the decision rule of TASK-021. No new package.
- TASK-021 changes `data/account.php` at the same time, in the folder `acuan`. Keep the changes to that file small, and put the rules of a round in
  `data/renewal.php`.

## Acceptance criteria

1. In Live, Renew Prescription on RX-1187 opens the renewal of Finox Red. Six steps lead to A-0871, With our doctor, with the notice once.
2. After 60 seconds, a new prescription for Finox Red is first and Active. Add to Cart, checkout and the count of packs work. RX-1187 has no Renew button.
3. The first answers and message of A-0871 are still there after sending and after the review.
4. A side effect, or any health condition, ends in Doctor's advice, without a new prescription.
5. Continue on step 1 needs 3 photos. A missing or wrong photo, a missing answer or a value that is not in the list saves nothing and shows the error at its step.
6. Three photos of 6 MB each are sent with success. Without JavaScript the form works, and one over 8 MB shows its message.
7. Two sent forms, Back after sending, and Reload give one round. While it is open, the page says that the renewal is with the doctor.
8. Another prescription, an active one, an unknown one or a list in `?prescription` never opens a form for it. A guest goes to `/login`, and a post from
   another site gets 403.
9. After a check-in under 14 days old, only the health step shows. At 14 days or more, all six show. Set by a script.
10. An open assessment or question of another assessment does not stop a renewal, and is unchanged by it.
11. The 10 question assessment works as before: same HTML, reload, product, Exit, and every way to send. A renewal leaves `rr-assessment` alone.
12. Packs left stay right for RX-2318: two orders use it up, it can then be renewed, and the new one starts with 3.
13. All new preview states open in two clicks and keep the menu. No preview sends a form, sets a cookie or changes the live session. Older states still open.
14. Log Out removes the rounds and the renewed prescription, and its product from the cart.
15. Steps, photos and errors work by keyboard, focus moves to the title of each step, and errors are announced.
16. No PHP warning on 7.4 and 8.x, no JavaScript error, and nothing overflows at 1440px and 390px.

## Checks

- `php -l`, and the criteria on `http://localhost/acuan-pages/public/account/prescriptions`, with a separate script outside the project for time, check-ins
  and large photos. Screenshots at 1440px and 390px, for faults only.
- The JavaScript needs a build by the owner before the browser checks. The build in this folder is also older than TASK-017.
- An independent code review against this spec. The owner judges the look.

## After approval of the result

`TASKS.md` (036 and 033), `PROGRESS.md`, `HANDOFF.md`, `CODE-REVIEW.md`, `PREVIEW-STATES.md`, `DECISIONS.md`, `flows/follow-ups.md`,
`flows/assessment.md` and `flows/client-journey.md`.

## Questions

None that block. To confirm with the approval:

1. A side effect or any health condition means no automatic renewal in the mockup: the client gets the doctor's advice.
2. A renewed prescription has 3 packs and is valid for 6 months.
