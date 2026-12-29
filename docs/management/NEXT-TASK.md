# Next task

- Task: TASK-014
- Title: Doctor has a question
- Prepared: 30 December 2026, at commit 6e91806

The task names a Claude model, so Claude builds it in the chat, not the runner. The code reviewer is an agent that did not write it.

## Goal

When the doctor asks something about an assessment, the client reads the question, replies, can add a photo, and then sees that the
assessment is back with the doctor.

## Current behavior

- An assessment has no outcome yet, or `plan`, `advice` or `closed`: `SAMPLE_NOTES` in `pages/site/data/account.php:12` and
  `ASSESSMENT_STATUSES` in `pages/site/partials/account-page.php:21`. There is no question and no reply.
- `assessment_status()` (`pages/site/data/account.php:330`) is `none`, `pending` for 60 seconds, then `reviewed`. It covers only the
  assessment sent in this session. The overview and the empty cart use it, so they never show a demo assessment.
- Closed says that our doctor had a question and we did not hear back within 14 days (`account_assessment_message()`,
  `pages/site/partials/account-page.php:118`). No page tells the client about those 14 days before that.
- While a sent assessment is with the doctor, Start Again and Renew Prescription lead to it. Since TASK-003 (d5d63fd, merged after this
  spec was written), `can_start_assessment()` also refuses new answers then, and `/assessment-quiz` asks before a reviewed one is replaced.
- No page takes a file. The `input` component supports one. On MAMP a file can be 32 MB, but a whole form only 8 MB.

## Required change

Flow: Waiting for a reply in `flows/assessment.md`, and the state "Doctor has a question" in `flows/client-journey.md`.

### 1. The states

| State | Status label | Result page title | Next step |
| --- | --- | --- | --- |
| `question`, not answered | Doctor has a question, `info` | Your Doctor Has a Question | Reply |
| Answered | With our doctor, as today | With Our Doctor | Wait. Says when they will hear from us |

- `question` becomes an outcome beside `plan`, `advice` and `closed`, and a value of `assessment_status()`.
- A reply is kept in the session under the assessment number: the text, the time, and whether there was a photo. It belongs to the
  demo assessment or the client's own one. Log Out removes it.

### 2. Result page, `/account/assessments/{number}`

Not answered, in this order:

1. **From Your Doctor**: the doctor, "Asked" with the date, and the question. Below it: "Please reply by {asked + 14 days}. If we don’t
   hear from you by then, we close this assessment. You can start again any time. It’s free."
2. **Your Reply**: a required text field "Your reply", an optional file field "Photo (optional)" with the hint "JPG or PNG, up to 5 MB.",
   and the button Send Reply.
3. **What You Told Us**: the answers, as today.

Answered:

1. **What Happens Now**: "Our doctor has your reply. You will hear from us within 24 hours. There is nothing you need to do now." It
   says "our doctor", because another doctor can take over the case. Right after sending, a success alert says "Your reply is sent."
2. **Your Messages**: the question, then the reply with its date, and "Photo added" when there was one.
3. **What You Told Us**.

There is one question per round, so the reply box is gone after sending, and a second post changes nothing. Your Messages stays on the
page after the care plan arrives, above the answers.

### 3. Errors

Use the error summary and field errors of the `form` component. The server checks everything again.

| Case | Message |
| --- | --- |
| No reply, or only spaces, also with a photo | Write a reply to the doctor’s question. |
| Over 1,000 characters | Keep your reply under 1,000 characters. |
| Not a JPG or PNG, judged by the content and not the name | Choose a JPG or PNG photo. |
| Over 5 MB | Choose a photo smaller than 5 MB. |
| The upload broke off | The photo didn’t upload. Choose it again. |
| The form is over the server's 8 MB, so PHP receives no fields | The photo was too large, so nothing was sent. Choose one under 5 MB and write your reply again. |

- The typed reply stays after an error, except in the last case, where the server never gets it.
- The photo is not stored. The page checks the temporary file, never moves it, and keeps only that there was one. PHP deletes the file
  when the request ends. The file name is not kept either.

### 4. List, overview and empty cart

- **List**: the card shows the status, the question, the reply date and the answers. Its button is Reply to Doctor, as a primary button.
  After the reply it is the With our doctor card, with the text of the answered state and See Assessment.
- **Overview**: a card "Your Doctor Has a Question" comes first, before What's Next, with the assessment number, the reply date and Reply
  to Doctor. It shows the first open question: the client's own, or else the demo one, because the account pages show demo records to
  every client. It goes away after the reply. For the client's own question, it replaces the Your Assessment card.
- **Empty cart**: "Our doctor has a question about your assessment. Reply so they can finish the review.", with Reply to Doctor, then
  Browse Products. Only for the client's own assessment, because the cart shows no demo records.

### 5. How to open the state

- **Demo record** A-1126, for every client, first of the demo cards: sent 2 days ago, asked yesterday by Dr Rujhan, so the reply date is
  13 days from today. The answers are from a man with a dry scalp who tried shampoo and finasteride. Sample question: "You told us your
  scalp feels dry or tight. Did this start after you changed a product, and where do you feel it most? If you can, add a photo of that
  area in daylight." After a reply it stays with the doctor until Log Out, which opens the question again.
- **Own assessment**, so the overview and the cart can be seen without demo controls: a sample rule. With the health answer "Major illness
  or surgery in the past 6 months", the doctor asks a question after 60 seconds, instead of giving a care plan. Sample question: "You
  told us about a recent illness or surgery. What was it, when did it happen, and which medicines do you take now?" After the reply it is
  With our doctor for 60 seconds, then the care plan. All other answers work as today.
- An outcome set in `$_SESSION['assessment']['outcome']` comes before this rule. TASK-009 will set it. `question` counts only until there
  is a reply. After that it is `plan`.

### 6. A new assessment while a question is open

A client has one assessment at a time, and replying is quicker than 10 questions. So nothing is replaced while the doctor waits:

- `/assessment-quiz` opens the page of the open question, wherever the client clicked Start Free Assessment.
- Start Again on a closed assessment says See Current Assessment and opens it, and Renew Prescription leads to the list, both as they do
  today while it is with the doctor.
- Only the client's own question counts. The demo one never stops anyone from starting an assessment.
- After the reply, the rules of today for an assessment that is with the doctor apply again.

## Allowed files

- `pages/site/account-assessment.php` the question, the reply form with its checks, and the answered state
- `pages/site/account-assessments.php` the button of a card with a question
- `pages/site/partials/account-page.php` the status, the message, and parts that several pages use
- `pages/site/data/account.php` the state, the reply, the sample rule, and removal on Log Out
- `pages/site/data/account-sample.php` the demo record
- `pages/site/account.php` the question card
- `pages/site/partials/cart-empty.php` the empty cart with an open question
- `pages/site/account-prescriptions.php` where Renew Prescription leads
- `pages/site/assessment-quiz.php` opens the question instead of a new assessment

## Do not change

- The four demo assessments, their order and their look, and the demo records on the other pages
- The 10 questions, the 60 seconds, and the result for every client without the health answer above
- The wording of the closed state
- Components, tokens, CSS files and JS. The page uses only classes that are already in the compiled CSS, or a build is asked for
- Not in this task: closing after 14 days by itself, the day 3 reminder, messages by WhatsApp or email, a second question in a later round,
  the doctor's side, demo controls (TASK-009), and replies in Download My Data

## Acceptance criteria

1. Every client sees A-1126 first of the demo cards, with Doctor has a question. The four older cards are unchanged.
2. Its page shows the doctor, the question, the date it was asked and the reply date, which is 14 days later. The words agree with the
   closed assessment A-0562.
3. A reply without a photo, and one with a JPG or PNG, ends on the same address: With our doctor, "within 24 hours", and the question with
   the reply. Reloading does not send it again.
4. After the reply there is no reply box, a second post changes nothing, and the list and overview no longer ask for a reply.
5. Each case in the errors table shows its message, linked to its field, and keeps the typed reply where the table says so. Nothing is sent.
6. After a reply with a photo, no file from it is left on the server, and the session holds no picture and no file name.
7. An own assessment with "Major illness or surgery" shows the question after 60 seconds on the list, the overview, the empty cart and its
   page. After the reply it is with the doctor, and 60 seconds later there is a care plan. Without that answer it goes to the care plan as
   today.
8. With an own question open, Start Free Assessment and Start Again open the question, and Renew Prescription leads to the list. With
   only the demo question open, a new assessment starts as usual.
9. Text in a reply such as `<b>` shows as typed. Log Out removes the replies. A guest goes to log in, and a post from another site is refused.
10. Each state is clear without color, the form works with a keyboard and has labels, hints and errors that a screen reader can link, and
    nothing overflows at 1440px and 390px.

## Checks

- Claude: PHP 7.4 and 8.3 `-l` on each changed file, criteria 1 to 9 on the local site, and screenshots of each state at 1440px and
  390px, for faults only.
- Code reviewer: the diff against this spec.
- Owner: the look of each state, from links in the chat. No agent judges it.

## Questions

None. The owner approves these choices with the spec: the sample rule in part 5, `/assessment-quiz` opening the question in part 6, a photo
limit of 5 MB with JPG and PNG only, and a reply that always needs text.
