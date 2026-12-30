# Next task

- Task: TASK-017
- Title: Keep the product with the answers
- Prepared: 30 December 2026, checked against the code at commit 3eb0d0d. Also covers TASK-018 and TASK-019

## Goal

Someone who starts the assessment from a prescription (Rx) product sees which product it is for, during the questions and on the account
step. The product stays with the answers after a reload, and reaches the doctor with them, whichever way the client sends them.

## Current behavior

- Every link from an Rx product goes to plain `/assessment-quiz`, so the product is lost at the first click:
  - the main button of the dialog: `layouts/partials/site/rx-dialog.php`, `'href' => url('assessment-quiz')` under `actions`
  - Start Assessment on a card: `pages/site/partials/product-card.php:37`
  - See If I'm Eligible on the product page: `pages/site/partials/product-buy.php:131`
- `rx_attributes()` gives the dialog the name, title, price, photo and product page, but no assessment link (`pages/site/data/data.php:82-95`).
  `fill_dialog()` in `pages/site/partials/rx-dialog.js` uses them.
- `/assessment-quiz` ignores `?product=` (`pages/site/assessment-quiz.php`). Opening it with `RR-006` shows the normal questions.
- `assessment.js` reads and saves only `index` and `answers` in `localStorage`, under `rr-assessment` (`pages/site/partials/assessment.js:18-33`,
  `:91-94`). `prefill_answer()` rebuilds that object, so it would drop any other field (`:55-60`).
- `assessment.js:185-188` puts the answers, as JSON, in every `.js-assessment-answers` field. All ways to send use that field:
  - sign up with email, Google, and confirm when logged in: `pages/site/assessment-quiz-register.php:31-32`, sent to
    `pages/site/assessment-quiz-complete.php:30`
  - log in, with email, Google or Apple: `pages/site/login.php:38` and `:72`
  - `/register?from=assessment`: `pages/site/register.php:58` and `:101`
- All of them call `save_assessment()`, which keeps `number`, `answers` and `sent_at` (`pages/site/data/account.php:336-349`). `clean_answers()`
  drops every key that is not a question (`:308-322`). No question is called `product`.
- Without JavaScript, the questions are posted to `/assessment-quiz-register`, which puts them in the hidden field (`:30-32`).
- After a review, Start New Assessment posts to `/assessment-quiz`, which redirects to the plain address (`assessment-quiz.php:15-21`, `:80-88`).
- Exit Assessment and the page after sending clear everything saved in the browser (`assessment.js:183-184`).
- The assessment has 8 preview states (`pages/site/data/preview-states.php:40-55`). In a preview, `assessment.js` saves and fills in nothing.

## Required change

Flow: `flows/rx-product.md`, "Assessment and registration".

### 1. The link

- The three links above go to `/assessment-quiz?product=<ID>`. The dialog gets the address of the product that was clicked. It must change
  each time the dialog opens for another product.
- A product counts only when it exists and has `prescription` true. Any other value, or a list, is ignored without an error.
  Use one PHP function for this check, on the page and when saving.

### 2. Keep it

- Save the product, its ID and name, in the same `rr-assessment` entry as the answers. No second storage key.
- With answers already saved, opening the link saves the product at once. Without any, it is saved together with the first answer.
- The last product wins: a link with another product replaces the first one, and keeps the answers and the position.
- A link without a product keeps the saved one, so Continue Assessment and Back from the account step still know it.
- `prefill_answer()` must keep the product.
- Exit Assessment and the page after sending clear the product with the answers, as today.
- Entries saved before this change have no product, and must still work.
- Start New Assessment keeps the product of the address.

### 3. Show it

| Page | With a product | Without |
| --- | --- | --- |
| `/assessment-quiz`, above the question, on all 10 questions | "For Finox Pro, 30 Capsules" | Nothing, and no empty space |
| `/assessment-quiz-register`, guest | "Create a free account to get the doctor's answer about Finox Pro, 30 Capsules. You will hear from us within 24 hours." | The text of today |
| `/assessment-quiz-register`, logged in | "Our doctor will review your answers and reply about Finox Pro, 30 Capsules within 24 hours." | The text of today |

- Use the full product name, with the pack size. On the questions it is supporting text, quieter than the question.
- The server prints the product when it is in the address or the post. Otherwise `assessment.js` fills in the saved one. Set the name with
  `textContent`, never as HTML.
- Text that does not apply is `hidden`, so a screen reader does not read both.

### 4. Send it

- Put the ID in the JSON of the answers field, as `product`, only when there are answers. Then `login.php`, `register.php` and
  `assessment-quiz-complete.php` need no change.
- `save_assessment()` checks the ID and keeps it as `$_SESSION['assessment']['product']`, or `''` without a valid one. The name sent by the
  browser is never used.
- Without JavaScript: the question form sends the product as a hidden field, and `/assessment-quiz-register` adds it to the JSON.
- Log Out already removes the whole assessment, so the product goes with it.

### 5. Preview states

Add two to Assessment, after Last Question and after Send Answers, Logged In:

| Key | Name | Description | Page |
| --- | --- | --- | --- |
| `quiz-product` | Last Question, for a Product | Asked about Finox Pro | `/assessment-quiz` |
| `send-product` | Send Answers, for a Product | Asked about Finox Pro, as a guest | `/assessment-quiz-register` |

- Both use `RR-012`. The last answer in `quiz-product` leads to `send-product`, and Back there leads to `quiz-product`.
- In a preview the product comes only from the state, never from the address or the browser.

## Allowed files

- `pages/site/data/data.php` the address with the product, for the links and the dialog
- `layouts/partials/site/rx-dialog.php` a hook on the main button
- `pages/site/partials/rx-dialog.js` fill in that address
- `pages/site/partials/product-card.php` the button
- `pages/site/partials/product-buy.php` the button
- `pages/site/partials/assessment.js` save, show and send the product
- `pages/site/assessment-quiz.php` read and show the product
- `pages/site/assessment-quiz-register.php` show and send the product
- `pages/site/data/account.php` check the product and keep it with the assessment
- `pages/site/data/preview-states.php` the two states

## Do not change

- `pages/site/login.php`, `pages/site/register.php` and `pages/site/assessment-quiz-complete.php`. They are part of the test only.
- The other links to the assessment, also those on an Rx product page (Start Free Assessment). They stay without a product.
- The dialog's texts and look, the 10 questions, their order and keys, the progress, and all existing preview states.
- The sample decision and the doctor's picks (TASK-021), the states of the card and dialog after sending (TASK-022 and later), and the account
  pages. This task does not show the product there.
- `components/`, `styles/`, `scripts/app.js`. No new CSS, file or package.

## Acceptance criteria

1. On `/shop`, open the dialog of one Rx product, close it, and open another. See If I'm Eligible opens `/assessment-quiz?product=` with the ID of
   the second one. The same button on an Rx product page and its dialog has the ID of that product. A Ctrl or Cmd click on Start Assessment on a card also has it.
2. "For" and the full product name show above the question on all 10 questions, also after a reload on question 5, and after opening
   `/assessment-quiz` without a product, with the answers and position kept.
3. With answers for one product saved, a link of another product shows the new name, on the question where the client was, with the answers kept.
4. The account step names the product, for a guest and for a logged in client, also after a reload. Back returns to the last question with the product.
5. The product ID is in the saved assessment after each way to send: sign up with email, Google, log in through `/login?from=assessment`, and
   confirm when logged in. Also through `/register?from=assessment`, and after a form error on `/login` and `/register`.
6. Without a product, the questions, the account step and all ways to send look and work as before, and `product` in the saved assessment is empty.
   An entry saved in the browser before this change still opens at its question.
7. An unknown ID, a product without a prescription (`RR-001`), a list (`?product[]=RR-012`) and an ID changed by hand in the post give
   no product, no error and no PHP warning. A name with HTML in the browser storage shows as plain text.
8. After sending, and after Exit Assessment, `rr-assessment` is gone from the browser, and `/assessment-quiz` shows no product. Log Out removes the product with the assessment.
9. After a review, `/assessment-quiz?product=RR-012` asks first, and Start New Assessment opens question 1 with the product. While the answers are
   with the doctor, the same address shows "Your Answers Are with Our Doctor" and changes nothing in the sent assessment.
10. Without JavaScript, the product shows above the questions and on the account step, and is saved after sending from there.
11. The two new preview states open in two clicks, lead to each other as in part 5, send no form and leave the browser storage and the live
    session as they were. The 8 existing states show no product, also with `product` in the address.
12. No PHP warning on 7.4 and 8.x, no JavaScript error, and nothing overflows at 1440px and 390px with the longest product name.

## Checks

- Developer: `php -l` on each changed PHP file and `node --check` on each changed JavaScript file. No build.
- Master: criteria 1 to 12 on the local site. The saved product of 5 to 9 is read from the test session, because no page shows it yet. The
  review of 9 is ready 60 seconds after sending. Screenshots at 1440px and 390px, for faults only. The owner's `npm run dev` builds the
  JavaScript and CSS. If it is not running, ask the owner for a build.
- Code reviewer: the diff against this spec.
- Owner: the look, from links in the chat. No agent judges it.
- Master, after approval: update `flows/rx-product.md`, `flows/assessment.md` and `docs/design/PREVIEW-STATES.md`, and record the result of TASK-018 and
  TASK-019 with that of TASK-017.

## Questions

None.
