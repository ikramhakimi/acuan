# Next task

- Task: TASK-074
- Title: Preview states of the assessment, log in and contact pages
- Prepared: 30 December 2026, checked against the code at commit 9f91f0c, after TASK-073

## Goal

A reviewer opens any state of the assessment, log in, register, forgot password and contact pages from the Preview button, without answering
10 questions or sending a form.

## Current behavior

- The home, treatment, doctor and 404 pages already have Guest, Logged In and Items in Cart from TASK-009. They need no work.
- `/login`, `/register`, `/forgot-password` and `/contact` have only those general states. Their errors show after a POST.
- `/assessment-quiz` and `/assessment-quiz-register` have no switcher: `preview_group()` (`preview.php:13`) accepts only the `site` layout,
  and `layouts/assessment.php` does not include it. `/assessment-quiz-complete` already uses the `site` layout.
- TASK-073 made a list shared by several pages: a state with a `path` belongs to one page, `preview_state()` accepts it only there, and
  `preview_url()` opens it. `account` names the client state that account links open.
- `preview_session()` sends every state with a `path` to `preview_order_session()`, which gives a guest two products in the cart. A state
  it does not know gets the session of Danial Lee, logged in. So the new states need their own samples.
- `/assessment-quiz-complete` is in `$excluded` (`preview-states.php:8`). It redirects unless the assessment is `pending`.
- `pages/site/partials/assessment.js` keeps the question and answers in `localStorage`. It clears them on Exit and on the page after sending.
  A PHP sample cannot reach them, and a preview of the page after sending would delete the reviewer's real answers.
- `/forgot-password` and `/contact` show "sent" from `?sent=1` and the session. `preview_url()` keeps other query fields, so `sent`, `doctor`
  and `topic` would stay when another state is chosen.
- `login.php` and `register.php` pass no `error` to `input-password`, because the server never checks the password. The component supports it.
  The words of the password errors are in `data-error`.
- `preview-switcher.js` stops the submit of every POST form at the window, and the quiz is a POST form.

## Required change

Keys, names and descriptions are in the TASK-074 part of `docs/design/PREVIEW-STATES.md`. The look of the switcher stays as it is.
The titles of the lists are "Assessment", "Log in", "Register", "Forgot password" and "Contact".

### 1. Assessment

- `/assessment-quiz`, `/assessment-quiz-register` and `/assessment-quiz-complete` share one list, "Assessment". It works like the "Cart and
  checkout" list: each state has a `path` and an `account`, opens its own page, and on another page it is Live. Use the same code. Remove
  `/assessment-quiz-complete` from `$excluded`.
- `preview_group()` accepts the `assessment` layout too. `layouts/assessment.php` shows the switcher, sets the default `--preview-bottom` and
  `scroll-pb` classes of `layouts/site.php` (not those for the product and cart bars), and sets `noindex` in a preview. The hero and prototype layouts stay without it.
- Samples: the quiz states and `send-guest` are a guest. `send-account` is the session of `new`. `quiz-sent` and `sent` are the session of
  `pending`. `quiz-reviewed` is the session of `plan`. The cart is empty in all 8. The samples of the cart and checkout states do not change.
- Questions: in a preview the quiz form gets a data attribute with the question number, the answers and the address of
  `send-guest`, as JSON. The `action` of the form stays `url('assessment-quiz-register')`. `quiz-first` has no answers.
  `quiz-half` opens question 6 with the first 5 answered. `quiz-last` opens question 10 with the first 9 answered. Take the answers from
  assessment A-1042 in `account-sample.php`.
- `assessment.js` uses that data in place of `localStorage`. It knows a preview by `.js-preview-switcher[data-preview]`, which is on every page
  with a state. In any preview it never writes to or clears `localStorage`: not by answering,
  Exit, a prefill link, or the page after sending.
- In a preview the questions still work: a choice moves on, Back goes back, and Enter continues. So `preview-switcher.js` must not stop the
  submit of `.js-assessment`. It still stops every other POST form.
- After the last question the page opens `send-guest`. Back on the register page opens `quiz-last`, from both of its states. In Live both
  addresses stay as they are now.
- See Your Assessment and Go to Your Account use `preview_account_url()`: `quiz-sent` and `sent` open `pending`, `quiz-reviewed` opens `plan`,
  `send-account` opens `new`.

### 2. Log in, register and forgot password

- They get their own states in place of the general ones. All are a guest with an empty cart, and have `account` set to `guest`.
- With Errors shows the error of every field, with the same words as the real form, including the password: "Enter your password." on log in, and
  "Enter a password with at least 8 characters." on register. The summary above the form lists the same errors. No field is filled in.
- Email Sent shows `SAMPLE_EMAIL`, a fake address, through `password_reset_email` in the sample session.

### 3. Contact

- It keeps the general states and gets three more, all a guest with an empty cart. Logged In still shows the form filled in.
- Doctor Chosen sets `doctor=rujhan` in the address. With Errors has empty fields and the errors of name, email, topic and
  message. The phone number is optional and has none. Message Sent uses `SAMPLE_NAME` and `SAMPLE_EMAIL`, through `contact` in the sample session.

### 4. Query fields

- On the contact and forgot password pages, choosing a state or Live removes `sent`, `doctor` and `topic`, then adds what the state needs. `from` stays.
- In a preview the state alone decides if "sent" shows, whatever `?sent` says.
- If an error text is needed in more than one place, keep it in one variable. Do not change any text.

## Allowed files

- `pages/site/data/preview-states.php` states and samples
- `pages/site/data/preview.php` assessment layout, addresses and links
- `layouts/assessment.php` the switcher
- `layouts/partials/site/preview-switcher.js` lets the quiz form through
- `pages/site/partials/assessment.js` questions of a preview, and no change to saved answers
- `pages/site/assessment-quiz.php` data of a preview and links
- `pages/site/assessment-quiz-register.php` link Back
- `pages/site/assessment-quiz-complete.php` link to the account
- `pages/site/login.php` errors in a preview
- `pages/site/register.php` errors in a preview
- `pages/site/forgot-password.php` errors and Email Sent in a preview
- `pages/site/contact.php` errors and Message Sent in a preview

## Do not change

- Live: same pages, redirects, forms, messages, cookies, session and saved answers.
- States, samples and links of the account, product, cart and checkout pages, and the general states of the other pages.
- `PREVIEW_ENABLED = false` hides the switcher and turns off every state, also in the assessment layout.
- `/project`, `/flows`, `/home-2`, `/logout` and the hero pages stay without the switcher.
- `components/`, `src/`, `styles/`, `scripts/`, the assessment questions, and the look of the switcher.

## Acceptance criteria

1. From `/assessment-quiz`, two clicks open each of the 8 states of the list, on the page in the plan, with status 200 and no redirect.
2. First Question, Halfway and Last Question show steps 1, 6 and 10 of 10, with the earlier questions answered when going Back.
3. With real answers saved at question 4, open all 8 states, answer a question, use Exit, and return to Live. The quiz is still at question 4
   with the same answers. The value in `localStorage` is the same throughout.
4. In a preview the questions work by mouse and keyboard, the last one opens Send Answers, Guest, and Back from there opens Last Question.
5. Two clicks open each state of `/login`, `/register`, `/forgot-password` and `/contact`. With Errors shows every field error, with the
   words the real form uses.
6. Changing state or choosing Live on the contact and forgot password pages never leaves an old `sent`, `doctor` or `topic`. `from` stays.
7. Links to the account open the state in part 1.
8. After any preview the live cart, account and assessment are the same as before. A preview sends no cookie and no POST.
9. Every client page has the switcher with at least two states. The pages under "Do not change" have none.
10. At 1440px and 390px the switcher covers no control when the page is scrolled to its end, and the list works with the keyboard.
11. No PHP warning on 7.4 and 8.x, and no JavaScript error, in any state.

## Checks

- Developer: `php -l` on each changed PHP file, and `node --check` on each changed script. PHP 7.4 and 8.x. No build.
- Master: criteria 1 to 11 on the local site, and screenshots of each state at 1440px and 390px, for faults only. The owner's `npm run dev`
  builds the script.
- Code reviewer: the diff against this spec.
- Owner: the look, from links in the chat. No agent judges it.

## Known limits, not faults

- Live on Assessment Sent goes to the questions when no assessment was sent, as it does today.
- Links that leave the list, such as Log in, Send Another Message and Try another email, open Live, as rule 4 of the plan says.

## Questions

None.
