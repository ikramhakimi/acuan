# Next task

- Task: TASK-032
- Title: Check-in page
- Prepared: 30 December 2026, checked against the code at commit ad47616

Built by Claude in this chat, on `sites-RRClinic`. No core change is needed, so nothing goes to `main` first.

## Goal

After delivery, a client opens Check In on `/account`, says how it is going or what is wrong, adds photos, and gets a clear result. A problem
reaches a doctor the same day.

## Current behavior

- Check In opens WhatsApp (`pages/site/account.php`, `$render_follow_up`). There is no check-in page.
- `product_state()` in `pages/site/data/product-state.php` reads `$_SESSION['follow_ups'][order][product]['outcome']`. Only previews write it.
- **In Live, nobody can check in today.** The shampoo and Root Activator show Follow-up soon, which has no button, until 3 days from now. Finas Blue
  shows On its way, because a new pack was sent yesterday, although the client already uses an older one.
- Rounds only know a renewal. `open_renewal()` counts every round as one, and `with_round()` always writes a renewal message. It shows the latest
  round and the first answers, so a second round would hide the message of the first.
- `recent_check_in()` in `pages/site/data/renewal.php` reads only `sent_at`, for the whole assessment. Two faults would follow from real check-ins:
  - A check-in about the shampoo would let a renewal of Finas Blue skip its side effect question.
  - A side effect told in the check-in would be lost, and the renewal would be approved.
- `photo_step()` makes every photo required, and `can_leave()` in `assessment.js` waits for all of them. It does not know a text field.
- The free consultation is a demo record. In Live every client has it from the start, without a check-in.
- PHP accepts 8 MB per form. The browser makes each photo at most 2 MB, so three fit.

## Required change

### 1. The way in, on `/account`

A check-in is about one product. It belongs to the latest delivered order with that product.

| Product row | Buttons |
| --- | --- |
| Follow-up soon, today, waiting for your reply, closed. Done, for an Rx product | **Check In** |
| On its way, when an earlier pack was delivered | **Check In**, with "How is it going so far? Check in any time." The status says Refill on its way |
| Done, for an everyday product | Order Refill, and the link **Report a Problem** |
| With your doctor, after a check-in, and Doctor's advice | **See Check-in**, and the link **Report a Problem** |
| Stopped, renew, and With your doctor without a saved check-in | As today, and the link **Report a Problem** |
| On its way, first pack | None, as today |

- Follow-up soon says "We'll message you on {date}, or you can check in now."
- Every button and link has the product name in its accessible name. No check-in opens WhatsApp. Message Us stays WhatsApp.

### 2. The page, `/account/checkin?product=rr-001`

Uses the `assessment` layout, with "Check-in progress" and Exit Check-in. Each address works without JavaScript.

| Address | Shows |
| --- | --- |
| `?product=` | The result, when this delivery has a check-in. Otherwise the choice: **How It's Going** or **Something Is Wrong**, as two links |
| `&type=progress` | The Progress form. While the latest check-in of this product is with a doctor, the result instead |
| `&type=concern` | The Concern form. Always open for a delivered product |
| No product, a wrong one, or one never delivered | "Nothing to Check In Yet", with Back to Account. Never a form |

A guest goes to `/login`. A post from another site gets 403.

### 3. Progress

| Step | Question | Answers |
| --- | --- | --- |
| 1 | Photos | Top of your head, Front hairline, and Crown (optional) |
| 2 to 4 | Usage, change and shedding | The same three questions as a renewal |
| 5, only an Rx product with an active prescription | Would you like your next pack? | Yes, ask my doctor. Not now |
| Last | Have you noticed any of these? | Rx product: the list of the renewal. Everyday product: Itchy or irritated scalp, Redness, Dry or flaky scalp, Oilier hair, None of these. Button: Send Check-in |

The first matching row decides:

| Answers | Result |
| --- | --- |
| Stopped, worse, or any side effect | With your doctor, today. A refill request is kept, and shown |
| Wants the next pack | With your doctor: "Your refill request is with your doctor." It stays there until TASK-035 adds the approval |
| About the same, or not sure, for an everyday product | Follow-up done, with a free assessment offered. Order Refill stays |
| Anything else | Follow-up done |

More shedding alone is not a problem, because it can be normal in the first weeks.

### 4. Concern

| Step | Question | Answers |
| --- | --- | --- |
| 1 | What is wrong? Select all that apply | I feel unwell or have a side effect. My scalp is itchy, sore or red. I'm losing more hair. I have a bald patch. Something else |
| 2 | When did it start? | Today or yesterday. In the last week. In the last month. Longer ago |
| 3 | Photos | The problem, close up. The same area, from further away. Another angle (optional) |
| 4 | Tell your doctor what happened | Text, required, up to 1,000 characters. The field stops at the limit, because an error would lose the photos. Button: Send to My Doctor |

- Step 1 also says: "If you have chest pain, trouble breathing or a swollen face or throat, call 999 now."
- It always goes to a doctor today, and opens a round with the reason `concern` in `$_SESSION['rounds']`, on the assessment of the product: the
  one of its prescription, or else the one with it in its picks.
- **When that assessment has an open round, the concern joins it.** The round keeps its answers, gets the concern beside them, and its 60 seconds start
  again. A renewal with a concern always ends in doctor's advice, never in a new prescription.
- While a concern is open, a renewal on the same assessment waits. `/account/renewal` says "Your Doctor Is Looking at a Problem First", with See
  Check-in. So one assessment never has two open rounds.

### 5. What is saved

- `$_SESSION['check_ins'][assessment]` is a list, oldest first: type, order, product, sent_at, answers, number of photos, message and offer.
- `$_SESSION['follow_ups'][order][product]` gets the outcome: `doctor` or `done`. A refill request is a separate value beside it, so no later answer
  removes it.
- The renewal uses only a **Progress** check-in, about **the same product**, under 14 days old. It takes over those answers, so a side effect
  still ends in doctor's advice.
- Photos are checked and never stored. Log Out removes everything above.

### 6. After sending

A 303 to `?product=`, the result page. The card on `/account` shows the same state, and What's Next gets "Today, your doctor reads your check-in"
while one is open. A concern also shows on its assessment page, with every earlier round and the first answers under Earlier.

| Result | What the client can do |
| --- | --- |
| Your Check-in Is with Your Doctor | Nothing now. "Your doctor reads it today." Back to Account |
| Your Refill Request Is with Your Doctor | Back to Account |
| Your Doctor Answered | Read the message. Pick a Time when a consultation is offered, or else Message Us |
| Thank You, No Problems Found, everyday product | Order Refill |
| The same, with little progress | "Most people see changes after 3 to 6 months", Start Free Assessment, Order Refill. See Assessment while one is open |
| The same, Rx product | Back to Account |

An answered or done result also has the link Check In Again.

**Your Check-ins**, added on 30 December 2026 at the owner's request ("ya, tambah section Your Check-ins dalam page Assessments"): the first section of
`/account/assessments`, when there is a check-in. It lists every one, newest first, with the product, type, date, status, the doctor's message and the client's
own answers.

### 7. The sample doctor, 60 seconds after sending a problem

Status on the card: Doctor's advice, with See Check-in. The side panel offers no refill of that product. The first matching row decides the message:

| Problem | Message | Free consultation |
| --- | --- | --- |
| Side effect, Rx product | Stop taking it until we have spoken | Offered |
| Worse, more hair loss or a bald patch | Your doctor wants to look at it with you | Offered |
| Side effect or sore scalp, everyday product | Stop using it for a week, then check in again | No |
| Stopped | Don't start again yet. Tell us why you stopped | No |
| Something else | Your doctor read it, and will message you on WhatsApp | No |

- For a Concern, "I feel unwell" counts as a side effect. So does a sore scalp, with an Rx product.
- **The offer now comes from the check-in.** In Live, the consultation card shows only after such an answer. A client with an offer or a booking gets no
  second one. After a consultation is done, a new check-in can bring a new offer. A walk-in stays paid, and no text here says otherwise.
- The demo consultation in `account-sample.php` stays as the sample for previews and as the source of the texts.

### 8. Errors

- Everything is sent in one form. The server checks each photo, each answer and the text. With an error nothing is saved: the page opens at the first
  step with a fault, keeps the answers and the text, and says that the photos must be chosen again.
- Missing, wrong type and over 5 MB use the messages of `reply_photo_error()`. Over 8 MB in total gets the message of the renewal.
- **Double send:** the form holds the time of the previous check-in of this product. A second send, or Back and send again, no longer matches it. It saves
  nothing and shows the result.

### 9. Preview states

**Check-in**, on `/account/checkin`, for Finas Blue unless the text says otherwise. Every result is also in **Client journey** and **Profile**, after the
follow-ups, so the links between the account pages keep it.

| Key | Name | Description | Also in Client journey |
| --- | --- | --- | --- |
| `new` | Nothing to Check In | No delivered products yet | It exists |
| `checkin-choose` | Choose a Check-in | Progress or a problem | No |
| `checkin-progress` | Progress, Photos | Step 1 of 6 | No |
| `checkin-last` | Progress, Last Step | Step 6 of 6 | No |
| `checkin-concern` | Problem, First Step | Step 1 of 4 | No |
| `checkin-concern-last` | Problem, Last Step | Step 4 of 4 | No |
| `checkin-errors` | With Errors | A wrong photo and a missing answer | No |
| `checkin-doctor` | Check-in with Doctor | A side effect, refill request kept | Yes |
| `checkin-answer` | Doctor Answered | Stop for now, free consultation offered | Yes |
| `checkin-stopped` | Doctor Answered, No Offer | The client stopped using it | Yes |
| `checkin-refill` | Refill Requested | No problems, waiting for approval | Yes |
| `checkin-done` | Check-in Done | Shampoo, going well | Yes |
| `checkin-little` | Little Progress | Shampoo, free assessment offered | Yes |
| `checkin-concern-sent` | Problem Sent | A new round, with our doctor | Yes |
| `checkin-concern-answer` | Problem Answered | Shown on the assessment too | Yes |

In a preview, Check In opens Choose a Check-in, Report a Problem opens the first step of a problem, and the last step opens a sent state without sending.
`renew-check-in` gets the new shape of a check-in.

## Allowed files

- `pages/site/account-checkin.php` new: the page and its form
- `pages/site/data/check-in.php` new: questions, rules, saving, results and messages
- `src/routes.php` the route
- `pages/site/account.php` the buttons, the refill rule, the consultation card
- `pages/site/account-assessment.php` texts of a concern, and all earlier rounds
- `pages/site/account-assessments.php` the section Your Check-ins
- `pages/site/account-prescriptions.php` a renewal that waits for a concern
- `pages/site/account-renewal.php` the same, and the new shape of a check-in
- `pages/site/partials/account-page.php` answers of a concern
- `pages/site/partials/assessment-step.php` an optional photo, and a text step
- `pages/site/partials/assessment.js` Continue with an optional photo, and with a required text
- `pages/site/data/account.php` load the new file, the delivered order of a product, What's Next, Log Out
- `pages/site/data/product-state.php` texts, actions and the answered state
- `pages/site/data/renewal.php` rounds with a reason, joining, and which check-in counts
- `pages/site/data/consultation.php` the offer from a check-in
- `pages/site/data/account-sample.php` comments and texts of the offer only
- `pages/site/data/preview-states.php` the states above
- `pages/site/data/preview.php` the address of the new page

## Do not change

- `components/`, `styles/`, `scripts/`, `layouts/`, the dashboard. No new CSS file or package.
- Not Yet and Stopping (TASK-034). Approving a refill, and any change to `can_order()`, the cart or checkout (TASK-035).
- The 10 question assessment, its storage, and the renewal except for what is named above.
- The demo orders, prescriptions, assessments and dates.

## Acceptance criteria

1. In Live, Check In on the shampoo and on Finas Blue opens this page. No check-in link on the site opens WhatsApp.
2. Progress without a problem closes as Follow-up done, on the result and the card. For the shampoo, Order Refill adds one pack to the cart.
3. Stopped, worse and a side effect, each alone, go to the doctor. With a refill request for Finas Blue, the request still shows before and after the
   doctor's answer. Without a problem it waits with the doctor.
4. Little progress offers a free assessment for the shampoo, and not for Finas Blue.
5. A Concern opens one round with the reason `concern` on A-1042. A second one within 60 seconds, about any product of A-1042, joins it. Set by a script: a
   concern joins an open renewal, that renewal then ends in advice, and a renewal cannot start while a concern is open.
6. After 60 seconds the message fits the table in part 7. After two concerns, both messages and the first answers can still be read.
7. A new Live session has no consultation card. It appears only after an answer that offers one, and can be booked. A second offer never replaces a booking.
8. A renewal skips its questions only after a Progress check-in about the same product, at 13 days and not at 14. A side effect in it ends in advice.
9. Continue and Send need 2 photos, not 3. A missing, wrong or 6 MB photo sent without JavaScript, a value not in the list, an empty or too long text and
   a form over 8 MB save nothing, and show the message at the right step.
10. Three phone photos of 6 MB each are sent with success with JavaScript. Without it, both forms work from the first link to the result.
11. Two sends at once, Back and send again, and Reload give one check-in. A Concern can still be sent while another is with the doctor.
12. A guest goes to `/login`. A post from another site gets 403. An unknown product, a list, or one never delivered never opens a form.
13. Log Out removes check-ins, rounds, follow-ups, refill requests, the offer and its booking.
14. Each preview state opens in two clicks and keeps the menu. None sends a form, sets a cookie or changes the live session. All older states still open.
15. By keyboard: the choice, steps, photos, text, errors and Send all work with visible focus. Focus moves to the title of each step, and errors are announced.
16. At 1440px and 390px: no sideways scroll, overlap or missing image. No JavaScript error, and no PHP warning on 7.4 and 8.x.
17. The 10 question assessment and a full renewal of RX-1187 work as before.
18. Your Check-ins lists every check-in, newest first, with its status, answers and the doctor's message. Without one, and after Log Out, it is not there.

## Checks

- The master runs `php -l` on 7.4 and 8.2, then a script in a browser on `http://localhost/acuan/public/account` for every criterion. A separate script outside the
  project sets times and sessions. No build: `npm run dev` is running and writes the new classes and script.
- Results are printed as text first. Then at most one half-size contact sheet per width, and full-size shots only of what failed or changed.
- The `code-reviewer` agent checks the diff against this spec.
- The owner judges the look, from links in the chat. The task stays In Review until then.
- Not tested: Safari, Firefox and a screen reader.

## Questions

None that block. Approving the spec also confirms these choices:

1. The free consultation no longer shows from the start in Live. It appears after a check-in.
2. Check In also shows before the follow-up date, and for a product with a new pack on its way. Otherwise Live has nothing to test.
3. A check-in is about one product. A client with two products checks in twice, each with photos.
4. "Never two open rounds" counts per assessment. A renewal on another assessment is separate.
5. A refill request waits with the doctor, without an answer, until TASK-035. Finas Blue can still be ordered with its active prescription, also after the doctor
   says to stop. TASK-035 should close that.
6. Which problems get a free consultation, in part 7. All medical texts are samples.
