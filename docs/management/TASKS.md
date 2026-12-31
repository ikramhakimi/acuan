# Tasks

The only task list of this project. `flows/*.md` describe how things work; this file says what is left to do. The task files
that used to be in `flows/` were moved here on 29 December 2026.

- Only the master agent edits this file. Statuses, approval and the steps between them are in
  `.agents/skills/project-orchestrator/references/workflow.md`.
- Never change or reuse an ID. Add a new task with the next free number, under the milestone it belongs to.
- Keep each field on one line, with the names used below. The runner and the progress script read them.
- Size: **S** is one small change (1 point), **M** touches several files or adds logic (2), **L** is new UI with several
  states (4). Tasks without a size do not count towards progress. Pictures and copy never count.
- Model and Effort are the recommended ones for a task that is not built yet, set on 29 December 2026. For a `gpt` model,
  give them to the runner as `CODEX_MODEL` and `CODEX_EFFORT`. A task with a `claude` model is built or checked by Claude, not
  by the runner, and code written by Claude is reviewed by an agent that did not write it.
- Assignee: **Developer** builds with that model, **Claude** built it in the chat, **Master** checks on the local site, which
  Codex cannot open, and **Owner** decides.
- This is a mockup: pages and states a visitor can see come before edge cases. The owner agreed this order on 29 December 2026.
- Titles and descriptions appear on `/project`. Write them in plain, full sentences about what the client or clinic gets, and
  never name an AI agent or model in them. The same goes for the sections of NEXT-TASK.md that the page shows.
- A Backlog task has draft criteria. The planner makes them specific and testable before the task is Ready.
- A task that changes UI has 1440px, 390px, keyboard and focus in its own criteria. Do not plan a separate task for
  screenshots or keyboard checks. The owner agreed this on 30 December 2026, and TASK-041 was removed for it.

Progress: `php .agents/skills/flow-pm/progress.php`

## M1. Account pages

### TASK-011 · Account home with product cards

- Status: Completed
- Priority: High
- Size: L
- Assignee: Developer
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-29, owner: "approve TASK-011, guna effort high"
- Depends on: None
- Description: The account overview at `/account` shows what happens next, the client's products with the days left, and a side panel with the refill and the doctor
- Acceptance criteria:
  - The sample person sees four products in different states, with the next dates
  - Order Refill puts the product in the cart
  - Every other client sees the same demo records, with their own orders first. Until they order, an empty message with a button to the shop shows below the demo
  - The assessment shows correctly in its three states
  - States are clear without color and with a screen reader, and nothing overflows at 1440px and 390px
- Relevant files: `pages/site/account.php`, `pages/site/data/account.php` and new `pages/site/data/account-orders.php`
- Verification: Checked on 29 December 2026: refill, own orders before the demo, empty message, three assessment states, names in the accessibility tree, no overflow at 1440px and 390px. A real screen reader was not used. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-007 · Order list with statuses

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: gpt-6.3-astra
- Effort: medium
- Approved: 2026-12-29, owner: "OK proceed"
- Depends on: TASK-011
- Description: Orders from the checkout join the sample orders on the account. Each one shows its dates and whether it is Placed, Shipped or Delivered
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: each state shows one clear next step, or says when the client will hear from the clinic.
- Relevant files: `flows/client-journey.md`. The planner adds the code files before Ready
- Verification: Checked on 29 December 2026: new orders join the list, newest first, and a guest order goes only to the first client who logs in. Demo controls in TASK-009 move an order on. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-012 · Order history and details

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-29, owner: "OK proceed"
- Depends on: TASK-011, TASK-007
- Description: The orders page at `/account/orders` has one card per order, with its products, quantities, delivery, tracking, address, total and a Buy Again button
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: each state shows one clear next step, or says when the client will hear from the clinic.
- Relevant files: `flows/client-journey.md`. The planner adds the code files before Ready
- Verification: Checked on 29 December 2026: orders with 1 to 3 products, Buy Again, demo orders with the empty message below. Known limit: when Buy Again skips a product, only screen readers are told. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-008 · Product state helper

- Status: Completed
- Priority: High
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: high
- Approved: 2026-12-29, owner: "approve TASK-008, guna effort high"
- Depends on: TASK-007
- Description: One shared rule works out the state of each product a client ordered, so every page shows the same state
- Acceptance criteria:
  - Each of the ten product states can be returned, with its label and next action
  - Follow-up soon becomes Follow-up today 23 days after delivery, by the date in Malaysia
  - A finished follow-up offers a refill for an everyday product, and a check-in for a prescription product
  - A later contact date is followed, and an unknown outcome changes nothing
  - The demo products get the right state, and Log Out removes every outcome
  - The overview and orders pages show the same as before
- Relevant files: new `pages/site/data/product-state.php`, `pages/site/data/account.php`, `pages/site/data/account-sample.php`, `pages/site/account.php`, `pages/site/account-orders.php`
- Verification: Checked on 30 December 2026 with a separate script: all ten states, day 22, 23 and 40, midnight in Malaysia, a later date, unknown outcomes and Log Out. The HTML of the four account pages is identical before and after, for the sample client and a new client. Review in `docs/reviews/CODE-REVIEW.md`, logs in `.agents/runs/TASK-008/`

### TASK-013 · Assessment result page

- Status: Completed
- Priority: High
- Size: L
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-30, owner: "approve TASK-013, guna effort high"
- Depends on: None
- Description: The result page shows the care plan with the doctor's message, the doctor's advice, or a closed assessment with a button to start again
- Acceptance criteria:
  - Each demo assessment opens on its own page: two care plans, one doctor's advice and one closed
  - A care plan leads to the prescription or the cart, advice to WhatsApp or the clinic, and closed to a new assessment
  - An assessment sent now goes from With our doctor to the care plan on the same address
  - Without a care plan, no page says that products were picked
  - An unknown number gives a 404, and no client can open what another client sent
  - The list keeps its demo cards, with the empty message below
  - States are clear without color, and nothing overflows at 1440px and 390px
- Relevant files: new `pages/site/account-assessment.php`. The full list is in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026: all four outcomes, a sent assessment before and after 60 seconds, 404, guest, another client, Add to Cart, no packs left, the texts of the overview and the cart, no overflow at 1440px and 390px. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`. A real screen reader was not used

### TASK-014 · Doctor has a question

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-014"
- Depends on: None
- Description: When the doctor needs more information, the client sees the question, a reply box and an optional photo upload
- Acceptance criteria:
  - Every client can open the demo assessment A-1126 with a question, and the four older demo cards are unchanged
  - The page shows the question and the date to reply by, 14 days after it was asked, in words that agree with the closed state
  - A reply, with or without a photo, puts the assessment back with the doctor and says when the client will hear from us
  - There is one reply per question, and the reply box is gone after it
  - An empty reply and a wrong photo type or size show an error, and no photo is stored
  - The list, the overview and the empty cart show an open question and lead to it
  - While the client's own question is open, a new assessment opens the question instead
  - States are clear without color, and nothing overflows at 1440px and 390px
- Relevant files: `pages/site/account-assessment.php` and `pages/site/data/account.php`. The full list is in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026: the demo question and an own one from question to care plan, a reply with and without a photo, a second post, the errors except an upload that breaks off, no stored photo, Log Out, guest, another origin, and no overflow at 1440px and 390px. Review passed after one correction, in `docs/reviews/CODE-REVIEW.md`. A real screen reader was not used. The owner accepted the UI

### TASK-015 · Consultation booking

- Status: Completed
- Priority: High
- Size: L
- Assignee: Developer
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-30, owner: "ok proceed TASK-015"
- Depends on: None
- Description: A client who is offered a free consultation books a clinic visit or a video call at `/account/consultation`. The page then shows it as booked, done or missed, with a way to book again. The clinic team approves any change
- Acceptance criteria:
  - In Live, a logged in client sees the offer on `/account`. Its button opens `/account/consultation`, with the doctor's message and why it is free.
  - The form shows five days, all Monday to Friday and none before tomorrow in Malaysia, four times, and a choice between the clinic and a video call.
  - Pressing Book Consultation books at once, without approval. The same day and time show on the page, the overview card and once in What's Next. The clinic choice shows the address. The video choice shows how the link arrives, and no address. Reload does not book again.
  - Sending without a place, a day or a time, or with a value that is not in the lists shows the error at that field and saves nothing.
  - Send Request keeps the current booking on the page, the card and in What's Next, and shows the requested one as waiting. Request a Change is gone. The form mentions the 24 hours. After 60 seconds and a refresh, the new booking shows everywhere, once. Keep This Booking and sending the same choices change nothing.
  - With the time set in the past, the page shows done and See Care Plan opens A-1042. With the result missed, it shows missed, and Book Again leads to booked. Before the start plus 30 minutes it is still booked, but Request a Change is gone once it starts. A request still waiting at the start has no effect.
  - A post while the state is none, changing or done, or after a booking has started, changes nothing. A post from another origin gets 403.
  - After Log Out and a new log in, the consultation is offered again, without a time. A guest who opens the page goes to `/login`.
  - Each state shows only its next step from part 2, and the state is clear without color.
  - Two clicks open each of the nine entries on `/account/consultation`, and each of the six new states on the other account pages. The account menu keeps the state. No preview sends a form, sets a cookie or changes the live booking.
  - In every preview, the check-in and offer dates come before the consultation, and done and missed are on a working day, whatever day today is.
  - No PHP warning on 7.4 and 8.x, no JavaScript error, and nothing overflows at 1440px and 390px. The switcher covers no control at the end of the page.
- Relevant files: `src/routes.php`, `pages/site/account-consultation.php`, `pages/site/data/consultation.php`, `pages/site/data/account.php`, `pages/site/data/account-sample.php`, `pages/site/account.php`, `pages/site/data/preview-states.php`, `pages/site/data/preview.php`. Spec: `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 12 criteria met: the full Live flow with the time and result set in a test session, 403 from another origin, repeated and old forms, Log Out, all nine entries and the six states on every account page with no redirect, cookie or POST, dates on 401 days in a row, no JavaScript error, overflow or covered control at 1440px and 390px, no PHP warning on 7.4.33 and 8.2.0. Not used: a real screen reader, and a browser with JavaScript off. Code review passed, one minor finding fixed, in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI: "UI ni OK"

### TASK-016 · Profile page

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: gpt-6.3-astra
- Effort: medium
- Approved: 2026-12-29, owner: "OK proceed"
- Depends on: None
- Description: The profile page at `/account/profile` covers name, email, phone, date of birth, address, notifications, password, data download and account deletion. Checkout fills in the saved address
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: each state shows one clear next step, or says when the client will hear from the clinic.
- Relevant files: `flows/client-journey.md`. The planner adds the code files before Ready
- Verification: Checked on 29 December 2026: saving each form, errors, download, delete, and a saved address reaches the checkout and an unfinished one. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-071 · Prescriptions page

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Approved: 2026-12-29, owner: "OK proceed"
- Depends on: None
- Description: The prescriptions page is at `/account/prescriptions`. An active prescription can go in the cart, one pack at a time. An expired one leads to a new assessment. The assessments page at `/account/assessments` shows the doctor's note and the client's answers
- Acceptance criteria:
  - An active prescription product can be ordered, and the packs left go down
  - A prescription product without an active prescription is refused by the cart
  - Log Out takes prescription products out of the cart
- Relevant files: `pages/site/account-prescriptions.php`, `pages/site/account-assessments.php`, `pages/site/data/account.php`, `pages/site/data/cart.php`
- Verification: Checked on 29 December 2026: packs left go 2, 1, 0 and then the cart refuses. Log Out and another log in remove prescription products from the cart. The prescriptions are samples: the decision rule is TASK-021. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-072 · Avatar and account menu

- Status: Completed
- Priority: High
- Size: S
- Assignee: Claude
- Approved: 2026-12-29, owner: "OK proceed"
- Depends on: None
- Description: The navbar shows the client's initials, which open a menu with Overview, Orders, Assessments, Prescriptions, Profile and Log Out
- Acceptance criteria:
  - The menu works with a mouse and a keyboard, and guests still see Login
- Relevant files: `layouts/partials/site/navbar.php`, `layouts/partials/site/account-menu.php`, `pages/site/logout.php`
- Verification: Checked on 29 December 2026: arrow keys, Enter, Escape, Log Out, and 320px to 1440px. The owner accepted the UI. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-075 · Same thin edge on every picture

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-31, owner: "ok proceed"
- Depends on: None
- Description: Every product, treatment and doctor photo with its own corners has the same thin edge, and the design system documents the rule
- Acceptance criteria:
  - Every picture of the image component has one edge, never two. A flush picture has none of its own
  - The rule is in the docs of Image and in Foundations, Borders
  - Nothing overflows at 1440px and 390px
- Relevant files: `components/image/`, `components/gallery/gallery.php` and `pages/docs/foundations/borders.php` on `main`. Callers in `pages/site/`
- Verification: Checked by script on 31 December 2026 at 1440px and 390px: account, cart, checkout, shop, product, treatments, doctors and home pages have no picture without an edge or with two, no broken picture and no overflow. Core commits are on `main`, merged. The owner accepted the UI on 31 December 2026: "yang lain OK". Code review passed on 31 December 2026 after its findings were fixed. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-076 · Clearer product rows with supply left

- Status: Completed
- Priority: High
- Size: S
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-31, owner: "ok proceed"
- Depends on: TASK-075
- Description: Product photos line up with the top of their text on all account pages, and the supply left shows as a labeled bar that turns to a warning at 10 days
- Acceptance criteria:
  - The photo is at the top of the row on overview, orders, assessments and prescriptions
  - The bar is the `progress` component, says "7 of 30 days left", and is a warning at 10 days or less
  - A screen reader gets the name and the amount
- Relevant files: `pages/site/partials/account-page.php`, `pages/site/account.php`
- Verification: Checked by script on 31 December 2026 at 1440px and 390px: 7 of 30 days is a warning, 20 of 30 is not, and the text is in `aria-valuetext`. The fill does not animate with reduced motion. A real screen reader was not used. The owner accepted the UI on 31 December 2026: "yang lain OK". Code review passed on 31 December 2026 after its findings were fixed. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-077 · Refill card in the side panel

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-31, owner: "ok proceed"
- Depends on: TASK-076
- Description: The side panel of the account shows the product to refill as a small card, with its photo, the supply left, the date to order by and Order Refill
- Acceptance criteria:
  - The large heading and large photo are gone
  - The card shows photo, name, size, supply, the date to order by and Order Refill
  - The date counts back 2 working days. When that is today or earlier, the card says to order today
  - Nothing overflows at 1440px and 390px
- Relevant files: `pages/site/account.php`
- Verification: Checked by script on 31 December 2026 at 1440px and 390px: the card in the preview Refill Due, with order by 5 January for 7 days left. The text for 2 days or less was not seen on a page, because no preview has it. Order Refill itself was not changed or tested again. The owner then asked for a border and shadow on the card, which were added. The owner closed the task on 31 December 2026: "ok, tandakan Completed" Code review passed on 31 December 2026 after its findings were fixed. Review in `docs/reviews/CODE-REVIEW.md`

## M2. Demo controls

### TASK-009 · Preview switcher, and the account states

- Status: Completed
- Priority: High
- Size: L
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: high
- Approved: 2026-12-30, owner: "ok proceed", then "commit dan run TASK-009"
- Depends on: TASK-008, TASK-013
- Description: A Preview button at the bottom of every client page opens a list of states. The account pages have 11, from New Client to Prescription Expired. They show each state at once, without the 60-second wait or the dashboard
- Acceptance criteria:
  - A guest opens each account state in two clicks, or from its link
  - New Client shows the empty pages without demo cards. Live still shows the demo cards
  - The page menu and the avatar menu keep the state
  - After any preview, Live has the same cart, account and assessment, and a preview sends no cookie
  - Forms send nothing in a preview, and the page says why. They work in Live
  - The profile also shows its saved message and its errors
  - An unknown state shows Live, and a product page keeps its product
  - Other client pages have Guest, Logged In and Items in Cart, except the pages the spec leaves out
  - One setting removes the button and the previews from every page
  - It works with a keyboard, covers no control, and nothing overflows at 1440px and 390px
- Relevant files: The spec, with the full list, is in `docs/management/NEXT-TASK.md`. States in `docs/design/PREVIEW-STATES.md`
- Verification: Checked on 30 December 2026: all 11 account states on every account page as a guest, no cookie, 97 links without overflow or a covered control at 1440px and 390px, Live unchanged after every preview, no form sent in a preview, message in the drawer and the dialog, keyboard, unknown state, and the setting off. Review passed, in `docs/reviews/CODE-REVIEW.md`. A real screen reader was not used. The owner accepted the UI, with smaller text

### TASK-073 · Preview states of the shop, cart and checkout

- Status: Completed
- Priority: High
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: high
- Approved: 2026-12-30, owner: "Run TASK-073", "I approve the spec in docs/management/NEXT-TASK.md as committed in f225af2". Then "ok proceed, tambah file tu dan run Codex semula", for `pages/site/checkout-complete.php`
- Depends on: TASK-009
- Description: The shop, product, cart, checkout, payment and confirmation pages can each preview their states, such as an empty cart, a sold out product or a form with errors
- Acceptance criteria:
  - On `/product`, two clicks open each of In Stock, Sold Out and Needs a Prescription, on the product in the plan. They show Add to Cart, the sold out message, and See If I'm Eligible.
  - From `/cart` with an empty live cart, two clicks open each of the 13 states of the list, on the page in the plan, with status 200 and no redirect.
  - Each state shows what the plan describes: the undo row, doctor's picks, error bar, every field error, payment method, and the right button on the confirmation page (Create Account or See Your Orders).
  - The number on the cart button, the drawer where the page has one, the cart page and the order summary agree in each state.
  - In a preview, the links between cart, checkout and payment open the state in the table of part 3 of the spec. See Your Orders from Order Placed, Logged In shows the same order number, products and total.
  - After any preview, the live cart, account, checkout details and orders are the same as before. A preview sends no cookie and no form.
  - A state on the wrong page, such as `/checkout/complete?state=cart-empty`, and an unknown state behave as Live.
  - Sold Out changes no other request: RR-001 has 40 in stock again in Live and in every other state.
  - At 1440px and 390px the switcher covers no control of the bar at the bottom of the product and cart pages, and the list of 14 can be scrolled and used with the keyboard.
  - No PHP warning on 7.4 and 8.x, and no JavaScript error, in any state.
- Relevant files: `pages/site/data/preview-states.php`, `pages/site/data/preview.php`, `pages/site/data/data.php`, `pages/site/cart.php`, `pages/site/checkout.php`, `pages/site/checkout-payment.php`, `pages/site/checkout-complete.php`, `pages/site/partials/cart-page.php`, `pages/site/partials/cart-contents.php`, `pages/site/partials/order-steps.php`, `pages/site/partials/sidebar-order.php`, `layouts/partials/site/navbar.php`
- Verification: Checked on 30 December 2026, all 10 criteria met: all 16 states in two clicks at 1440px and 390px, status 200, no redirect, no cookie, no JavaScript error, 47 forms submitted in previews without a POST, live cart, checkout, order and account unchanged, links, same order number and total, stock, keyboard, and the setting off. No PHP warning on 7.4 and 8.3. An older fault was fixed by Claude on the owner's request, "ok proceed, betulkan $set_products dalam product.php": the variable was missing since commit fcd1cb8, so product pages failed on PHP 8.x. All 17 products now open on both versions. Review in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI: "UI OK, commit TASK-073". A first run stopped with no code changed, because the spec missed `checkout-complete.php`

### TASK-074 · Preview states of the assessment, log in and other pages

- Status: Completed
- Priority: High
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: high
- Approved: 2026-12-30, owner: "approve TASK-074, run Codex"
- Depends on: TASK-009, TASK-073
- Description: The assessment, log in, register, forgot password and contact pages can each preview their states. The home, treatment, doctor and 404 pages were covered in TASK-009
- Acceptance criteria:
  - From `/assessment-quiz`, two clicks open each of the 8 states of the list, on the page in the plan, with status 200 and no redirect.
  - First Question, Halfway and Last Question show steps 1, 6 and 10 of 10, with the earlier questions answered when going Back.
  - With real answers saved at question 4, open all 8 states, answer a question, use Exit, and return to Live. The quiz is still at question 4 with the same answers. The value in `localStorage` is the same throughout.
  - In a preview the questions work by mouse and keyboard, the last one opens Send Answers, Guest, and Back from there opens Last Question.
  - Two clicks open each state of `/login`, `/register`, `/forgot-password` and `/contact`. With Errors shows every field error, with the words the real form uses.
  - Changing state or choosing Live on the contact and forgot password pages never leaves an old `sent`, `doctor` or `topic`. `from` stays.
  - Links to the account open the state in part 1 of the spec.
  - After any preview the live cart, account and assessment are the same as before. A preview sends no cookie and no POST.
  - Every client page has the switcher with at least two states. The pages under "Do not change" in the spec have none.
  - At 1440px and 390px the switcher covers no control when the page is scrolled to its end, and the list works with the keyboard.
  - No PHP warning on 7.4 and 8.x, and no JavaScript error, in any state.
- Relevant files: `pages/site/data/preview-states.php`, `pages/site/data/preview.php`, `layouts/assessment.php`, `layouts/partials/site/preview-switcher.js`, `pages/site/partials/assessment.js`, `pages/site/assessment-quiz.php`, `pages/site/assessment-quiz-register.php`, `pages/site/assessment-quiz-complete.php`, `pages/site/login.php`, `pages/site/register.php`, `pages/site/forgot-password.php`, `pages/site/contact.php`. Spec: `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 11 criteria met: all 21 states in two clicks at 1440px and 390px, status 200, no redirect, no cookie, no POST, no JavaScript error, no overflow or covered control at the end of the page. The value of `rr-assessment` stayed the same through every state, answers by mouse and keyboard, Exit and a prefill link. Live cart, account and assessment unchanged. The full Live assessment and the errors of the Live forms work as before. No PHP warning on 7.4.33 and 8.3.12. The setting off removes the switcher and every state. Review passed with one minor finding open, in `docs/reviews/CODE-REVIEW.md`. A real screen reader was not used. The owner accepted the UI: "UI OK, biarkan label tu, commit TASK-074"

### TASK-078 · Grouped list of preview states

- Status: Completed
- Priority: High
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-31, owner: "ok proceed"
- Depends on: TASK-009
- Description: The long lists of preview states are in groups that open one at a time, so any state is quick to find
- Acceptance criteria:
  - The account shows all its states in six groups. Cart, product and check-in pages have groups too, and short lists stay as they are
  - The group of the current state starts open, and Live stays on top
  - The links of the states do not change
  - It works with the keyboard, and Escape returns focus to the pill
  - Nothing overflows at 1440px and 390px
- Relevant files: `layouts/partials/site/preview-switcher.php`, `pages/site/data/preview-states.php`
- Verification: Checked by script on 31 December 2026 at 1440px and 390px: all states are still listed, the right group opens, Tab, Enter and Escape work, and the account list fits a height of 900px without scrolling. The owner accepted the UI on 31 December 2026: "yang lain OK". Code review passed on 31 December 2026 without findings in the code. Review in `docs/reviews/CODE-REVIEW.md`

## M3. Fix what gets in the way of a demo

### TASK-001 · Keep assessment answers when logging in with Google or Apple

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: No
- Depends on: None
- Description: A client who logs in or registers with Google or Apple during an assessment keeps their answers and goes on to the assessment sent page. The log in is simulated, with a sample person and no connection to Google or Apple
- Acceptance criteria:
  - Google and Apple on `/login` and `/register`, with `from=assessment`, end on the assessment sent page, and `/account` shows the assessment
  - The email form on both pages still does the same
  - Without `from=assessment` there is no answers field, and the redirects stay the same
  - The answers that were posted are the ones saved
- Relevant files: `pages/site/login.php`, `pages/site/register.php`, `pages/site/partials/auth.php`
- Verification: Commit 1ffdd38. Checked on 30 December 2026: Google, Apple and email on both pages end on the assessment sent page. With Google and Apple the account shows the assessment with all 10 answers. Without `from=assessment` there is no answers field, and the redirects are the same. Review in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI

### TASK-003 · Ask before a second assessment

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: No
- Depends on: None
- Description: A client who already has an assessment is asked to confirm before a new one replaces it, even when a doctor has reviewed the first
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: all ways to log in or sign up end on the assessment sent page, with the answers saved.
- Relevant files: `flows/assessment.md`. The planner adds the code files before Ready
- Verification: Commit d5d63fd. Checked on 30 December 2026: a reviewed assessment is replaced only after Start New Assessment, also when the client logs in again with new answers. While one is pending or has an open question, a new one cannot be sent. Review in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI

### TASK-004 · Link to the account after sending and ordering

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: low
- Approved: No
- Depends on: None
- Description: The assessment sent page and the order confirmation link to the account. A guest sees Create Account instead
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: all ways to log in or sign up end on the assessment sent page, with the answers saved.
- Relevant files: `flows/assessment.md`. The planner adds the code files before Ready
- Verification: Commit 3c71588. Checked on 30 December 2026: the assessment sent page links to the account. After an order a guest gets Create Account, and a client who is logged in gets See Your Orders. Review in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI

### TASK-005 · Ask for name and phone on register

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: No
- Depends on: None
- Description: The register page at `/register` asks for a name and phone number, so the clinic knows who the client is and how to reach them
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: all ways to log in or sign up end on the assessment sent page, with the answers saved.
- Relevant files: `flows/assessment.md`. The planner adds the code files before Ready
- Verification: Commit 40ac6a0. Checked on 30 December 2026: an empty name and a wrong phone number or email show an error, and the values show on the profile. Review in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI

### TASK-006 · Forgot password page

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: No
- Depends on: None
- Description: A client who forgot their password can ask for a reset link, then sees a "check your email" message
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: all ways to log in or sign up end on the assessment sent page, with the answers saved.
- Relevant files: `flows/assessment.md`. The planner adds the code files before Ready
- Verification: Commit f0b3953. Checked on 30 December 2026: the form, its error and the "check your email" state work, and `from=assessment` stays in the links back to log in. Review in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI

## M4a. Rx: product in the assessment

TASK-017, TASK-018 and TASK-019 follow the same data. Plan and build them in one spec, under TASK-017, and check the criteria of
all three.

### TASK-017 · Keep the product with the answers

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-017, proceed build"
- Depends on: None
- Description: The product a client chose is passed to the assessment and saved with their answers
- Acceptance criteria:
  - On `/shop`, open the dialog of one Rx product, close it, and open another. See If I'm Eligible opens `/assessment-quiz?product=` with the ID of the second one. The same button on an Rx product page and its dialog has the ID of that product. A Ctrl or Cmd click on Start Assessment on a card also has it.
  - "For" and the full product name show above the question on all 10 questions, also after a reload on question 5, and after opening `/assessment-quiz` without a product, with the answers and position kept.
  - With answers for one product saved, a link of another product shows the new name, on the question where the client was, with the answers kept.
  - The account step names the product, for a guest and for a logged in client, also after a reload. Back returns to the last question with the product.
  - The product ID is in the saved assessment after each way to send: sign up with email, Google, log in through `/login?from=assessment`, and confirm when logged in. Also through `/register?from=assessment`, and after a form error on `/login` and `/register`.
  - Without a product, the questions, the account step and all ways to send look and work as before, and `product` in the saved assessment is empty. An entry saved in the browser before this change still opens at its question.
  - An unknown ID, a product without a prescription (`RR-001`), a list (`?product[]=RR-012`) and an ID changed by hand in the post give no product, no error and no PHP warning. A name with HTML in the browser storage shows as plain text.
  - After sending, and after Exit Assessment, `rr-assessment` is gone from the browser, and `/assessment-quiz` shows no product. Log Out removes the product with the assessment.
  - After a review, `/assessment-quiz?product=RR-012` asks first, and Start New Assessment opens question 1 with the product. While the answers are with the doctor, the same address shows "Your Answers Are with Our Doctor" and changes nothing in the sent assessment.
  - Without JavaScript, the product shows above the questions and on the account step, and is saved after sending from there.
  - The two new preview states open in two clicks, lead to each other as in part 5, send no form and leave the browser storage and the live session as they were. The 8 existing states show no product, also with `product` in the address.
  - No PHP warning on 7.4 and 8.x, no JavaScript error, and nothing overflows at 1440px and 390px with the longest product name.
- Relevant files: `pages/site/data/data.php`, `layouts/partials/site/rx-dialog.php`, `pages/site/partials/rx-dialog.js`, `pages/site/partials/product-card.php`, `pages/site/partials/product-buy.php`, `pages/site/partials/assessment.js`, `pages/site/assessment-quiz.php`, `pages/site/assessment-quiz-register.php`, `pages/site/data/account.php`, `pages/site/data/preview-states.php`. Flow: `flows/rx-product.md`. Spec: `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 12 criteria met: links and dialog, the product on 10 questions and the account step, reload, change of product, every way to send with the saved product read from the test session, form errors, old browser storage, invalid input, Exit, Log Out, a new assessment after a review, no JavaScript, and all 10 preview states. No JavaScript error or overflow at 1440px and 390px, no PHP warning on 7.4.33 and 8.3.12. Not used: a real screen reader. Code review passed without findings, in `docs/reviews/CODE-REVIEW.md`. The owner accepted the UI: "UI OK"

### TASK-018 · Show the product in the assessment

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: medium
- Approved: 2026-12-30, with TASK-017, in one spec
- Depends on: None
- Description: The chosen product stays in view during the questions and on the account step
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: the product survives a page reload and all four ways to send the answers.
- Relevant files: see TASK-017
- Verification: Built and checked with TASK-017 on 30 December 2026. The owner accepted the UI: "UI OK"

### TASK-019 · Send the product with every sign up path

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: medium
- Approved: 2026-12-30, with TASK-017, in one spec
- Depends on: None
- Description: The chosen product is sent with the assessment whether the client registers, uses Google, logs in or confirms an existing account
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: the product survives a page reload and all four ways to send the answers.
- Relevant files: see TASK-017
- Verification: Built and checked with TASK-017 on 30 December 2026. The owner accepted the UI: "UI OK"

### TASK-020 · Add the missing health answers

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Claude
- Model: gpt-6.2-sol
- Effort: low
- Approved: 2026-12-30, owner: "This is a direct request from me, so build them yourself without Codex or the runner"
- Depends on: None
- Description: The assessment also asks about heart, blood pressure, liver, kidney, mood and prostate conditions, medicines and allergies
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: the product survives a page reload and all four ways to send the answers.
- Relevant files: `pages/site/data/assessment.php`, `flows/rx-product.md`
- Verification: Checked on 30 December 2026: 8 new answers before "None of these", old keys and order kept, still 10 questions. "None of these" clears them, and sent answers show in the account. Not checked: the milestone check, which needs the other tasks of M4. The sample decision does not use the new answers yet, see TASK-021. Built by Claude at the owner's direct request, commit 6f20a50. Code review passed, in another chat than the one that built it. The owner accepted the UI: "ok UI OK, merge lepas TASK-074 siap"

## M4b. Rx: doctor's decision

### TASK-021 · Sample decision rule

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: high
- Approved: 2026-12-30, owner: "approve TASK-021"
- Depends on: TASK-017, TASK-018, TASK-019, TASK-020, TASK-013
- Description: A sample rule decides whether the product is recommended, another product suits the client better, or the client needs to talk to the doctor
- Acceptance criteria:
  - A man with a receding hairline and None of these, who asks about `RR-006`, gets a care plan 60 seconds after sending. `rx_decision()` is `recommended` with `RR-006`. The same with only `crown`, and with only `overall`.
  - The same man without finasteride under tried gets `alternative`: `RR-012` gives `RR-008`, `RR-013` gives `RR-009`, `RR-016` gives `RR-014` and `RR-017` gives `RR-015`. With finasteride each of the four is `recommended` as itself.
  - The other 8 Rx products are `recommended` as themselves, with and without finasteride under tried.
  - With a product, each of these gives Doctor's advice on `/account`, on the result page and in the empty cart, no picks, and `talk` without a product: female; none of the three changes; any one of the 13 health conditions except `illness`; no answer to one of the three questions.
  - With a product and `illness`, the doctor asks a question and `rx_decision()` is `talk`. After the reply it is `''` for 60 seconds, then Doctor's advice and `talk`.
  - Without a product, every case of 4 gives a care plan with the same picks as before, `illness` gives a question and then a care plan, and `rx_decision()` is `''` and null.
  - In the first 60 seconds, without an assessment, and after Log Out, `rx_decision()` is `''` and null.
  - With `recommended` or `alternative`, the picks in the account and the empty cart are everyday products only, as before. `RR-012` sent to the cart by hand is still refused.
  - After Doctor's advice, Start New Assessment works, and the new answers and product give a new decision.
  - All preview states of the account, cart and assessment look as before.
  - No PHP warning on 7.4 and 8.x, also for an assessment saved before this change without a `product` key.
- Relevant files: `pages/site/data/account.php`. Spec in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 11 criteria met. A script outside the project ran 237 checks of the decision on PHP 7.4, 8.2 and 8.3, none failed and no warning. On the local site, answers sent with `curl` gave a care plan, Doctor's advice and a question as expected, also after a reply and after Start New Assessment, and the cart refused `RR-012`. The HTML of 134 preview pages is the same as before. No browser was used, because no page or style changed. Built by Codex with effort high. Code review passed without findings. The owner accepted the UI: "UI OK". Review in `docs/reviews/CODE-REVIEW.md`

### TASK-022 · Show the decision in the account

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Developer
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-022"
- Depends on: TASK-017, TASK-018, TASK-019, TASK-020, TASK-013
- Description: The account shows the doctor's decision and the next step
- Acceptance criteria:
  - `/account?state=rx-recommended`: the first card says Your Doctor Recommends Finox Pro, with the Finox Pro row, View Product and See Care Plan. Your Assessment does not show a second time.
  - `/account?state=rx-alternative`: the first card says Your Doctor Chose Finox Red, names Finox Pro in the text, and has the Finox Red row.
  - `/account?state=rx-talk`: the first card says Your Doctor Wants to Talk First and names Finox Pro. Message Us opens WhatsApp with the assessment number and the product, and See Advice opens the result page. No product row.
  - See Care Plan opens the result page in the same state. The message is the one from the table in the spec, and Products for You ends with the Rx product. The list at `/account/assessments` shows the same message and rows.
  - In Live, the same three answers sent through the assessment give the same three results 60 seconds after sending. Before that, the account says that the doctor is reading the answers, without a decision.
  - In Live, a client who asks about `RR-006` and gets it sees Add to Cart on the card, and it puts Finas Blue in the cart. For `RR-012` they see View Product, which opens `/product?id=RR-012`.
  - With a kit, such as `RR-014`, the row says "Set", there is no PHP warning, and `RR-001` and `RR-002` are not listed as separate picks. The empty cart still suggests them.
  - With a product and a recent illness, the question card shows as today. After the reply and 60 seconds, the card of the talk state shows.
  - Without a product, the care plan, advice, question and closed states look as before. So do all the older preview states and the demo records.
  - Product names, messages and links are escaped. The accessible names of Add to Cart and View Product include the product.
  - Nothing overflows or overlaps at 1440px and 390px, also with the longest name, Root Activator Pro Starter Kit. All controls work with the keyboard and show focus.
  - No PHP warning on 7.4 and 8.x, also for an assessment without a `product` key.
- Relevant files: `pages/site/data/account.php`, `pages/site/partials/account-page.php`, `pages/site/account.php`, `pages/site/account-assessment.php`, `pages/site/account-assessments.php`, `pages/site/data/preview-states.php`. Spec in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 12 criteria met. On the local site, eight sets of answers sent with `curl` gave the expected decision after 60 seconds: recommended, another product, a talk, both kit cases, a question and then a talk after the reply, and no decision without a product. `RR-006` went into the cart, and `RR-012` sent by hand was refused. The HTML of 129 older pages is the same as before, apart from the three new preview items. No PHP warning on 7.4, 8.2 and 8.3, also without a `product` key. In Chrome at 1440px and 390px nothing overflows, and the controls of the card work with the keyboard and show focus. Built by Claude. Code review passed without findings. The owner accepted the UI: "UI OK". Review in `docs/reviews/CODE-REVIEW.md`

### TASK-023 · Show the decision in the shop

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-023"
- Depends on: TASK-017, TASK-018, TASK-019, TASK-020, TASK-013
- Description: Product cards, the product page and the prescription modal all show the doctor's decision
- Acceptance criteria:
  - As a guest, `/shop` and `/product?id=RR-012` look and work as before: Start Assessment, See If I'm Eligible and the full dialog. With saved answers in the browser they say Continue Assessment.
  - `?state=pending` on both pages: every Rx product says In Review. Its dialog is Your Answers Are with Our Doctor, with View Account, View Full Details on a card, and the products without Rx. No steps and no See If I'm Eligible.
  - `?state=question`: every Rx product says Reply to Doctor, and the dialog leads to the result page with the question.
  - `?state=rx-recommended`: Finox Pro, 30 Capsules has Recommended for You on its card, which opens the product page without a dialog. The page says Recommended for You with See Care Plan. The other Rx products still say Start Assessment, with the full dialog.
  - `?state=rx-alternative`: Finox Pro, 30 Capsules says Talk to Our Doctor, and its dialog is Your Doctor Chose Finox Red, with View Finox Red. The card of Finox Red, 30 Capsules and `/product?id=RR-008&state=rx-alternative` say Recommended for You.
  - `?state=rx-talk`: Finox Pro, 30 Capsules says Talk to Our Doctor. Message Us in its dialog opens WhatsApp in a new tab, with the assessment number and the product.
  - `/product?id=RR-006&state=using`: Recommended for You and Add to Cart without Quantity, and the sticky bar. In Live, a logged-in client adds Finas Blue from the card and from the page. A second pack is refused with the message of today.
  - `/product?id=RR-012&state=rx-sold-out`: Sold out with Ask on WhatsApp, and no way to start an assessment in the buy column.
  - In Live, the states follow a real assessment about `RR-012`: In Review right after sending, then the decision 60 seconds later. After Log Out the shop is back to Start Assessment. `RR-012` sent to the cart by hand is still refused.
  - Two Ways to Start shows only in the state `start`, and its button opens `/assessment-quiz?product=<ID>`.
  - With saved answers in the browser, only the buttons of the state `start` say Continue Assessment. The other labels stay.
  - On one page, opening a card in `start`, then the one in `talk`, then `start` again shows the right version each time. After Add in either version, the dialog closes and the cart opens. Focus returns to the clicked product when the dialog closes. Escape works.
  - The everyday cards, the home page, the cart and the older preview states are as before.
  - Nothing overflows or overlaps at 1440px and 390px, also with Root Activator Pro Starter Kit. All controls work with the keyboard and show focus. Names, messages and links are escaped. No PHP warning on 7.4 and 8.x.
- Relevant files: `pages/site/data/account.php`, `pages/site/data/data.php`, `pages/site/data/sets.php`, `pages/site/data/preview-states.php`, `pages/site/shop.php`, `pages/site/product.php`, `pages/site/partials/product-card.php`, `pages/site/partials/product-buy.php`, `pages/site/partials/set-steps.php`, `pages/site/partials/rx-dialog.js`, `layouts/partials/site/rx-dialog.php`. Spec in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 14 criteria met. On the local site, six assessments sent with `curl` showed In Review or the active prescription at once, and after 60 seconds the expected state: recommended, another product, a talk, a question and a kit. After Log Out the shop says Start Assessment again. `RR-006` went into the cart from the card and the page, a second pack was refused, and `RR-012` sent by hand was refused. In Chrome at 1440px and 390px nothing overflows in the new states, both versions of the dialog switch correctly, and Escape, focus, Add and saved answers work. The HTML of the home, cart, checkout and account pages is the same as before, and so are the everyday cards. No PHP warning on 7.4, 8.2 and 8.3. Built by Codex. Code review passed after one correction. The owner accepted the UI: "UI OK". Review in `docs/reviews/CODE-REVIEW.md`

## M4c. Rx: buying

### TASK-024 · Allow the recommended Rx product in the cart

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: high
- Approved: 2026-12-30, owner: "approve TASK-024"
- Depends on: TASK-021, TASK-022, TASK-023
- Description: A client can add the Rx product their doctor recommended to the cart, one pack at a time
- Acceptance criteria:
  - In Live, a client who asks about `RR-012` and gets it can press Add to Cart on `/account`, on the result page, on the list, on the card and on the product page. Each puts one Finox Pro, 30 Capsules in the cart.
  - The same client can go through checkout and payment to the confirmation, and the order shows on `/account` and `/account/orders`.
  - A client who asks about `RR-012` and gets Finox Red can add `RR-008`. `RR-012` sent by hand is refused.
  - With a kit, such as `RR-016`, the kit can be added. `RR-012` inside it, sent by hand on its own, is refused.
  - Sent by hand, an Rx product is refused for a guest, before the 60 seconds are over, while the doctor has a question, and after a talk. The exception is `RR-006`, with its demo prescription, for a logged-in client.
  - A second pack is refused with "You can order one pack of a prescription product at a time.", with add and with update.
  - After the order, the account says Already ordered, the product page says "You have ordered your pack.", and the product sent by hand is refused with the new message. `RR-006` can still be ordered while its prescription has packs left.
  - With the product in the cart, Log Out removes it. After a new assessment is sent, the product of the old decision is no longer in the cart or the checkout.
  - `?state=rx-recommended` and `?state=rx-alternative`: Add to Cart for the chosen product on `/account`, `/shop` and `/product`, with the sticky bar on its product page. `RR-008` in the second.
  - `?state=rx-ordered` on `/account`, `/account/orders`, `/shop` and `/product?id=RR-012` shows the texts of section 2 and the order.
  - The other preview states, the everyday products and the guest pages are as before.
  - Nothing overflows or overlaps at 1440px and 390px. The new controls work with the keyboard. No PHP warning on 7.4 and 8.x.
- Relevant files: `pages/site/data/account.php`, `pages/site/data/cart.php`, `pages/site/partials/account-page.php`, `pages/site/partials/product-buy.php`, `pages/site/data/preview-states.php`. Spec in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 12 criteria met. On the local site, 55 checks with `curl` sessions passed on PHP 7.4 and 8.2: the recommended product, Finox Red in its place, a kit, a guest, the 60 seconds of review, a question, a talk, the second pack, the order, Log Out and a new assessment. In Chrome at 390px, Add to Cart worked with the keyboard in all five places and the client got to the confirmation. At 1440px and 390px nothing overflows in `rx-recommended`, `rx-alternative` and `rx-ordered`. The HTML of the other preview states, the everyday products and the guest pages is the same as before. No PHP warning on 7.4 and 8.2. Built by Codex in one attempt. Code review passed. The owner accepted the UI: "UI OK". Review in `docs/reviews/CODE-REVIEW.md`

### TASK-025 · Remove Rx products on log out

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: No
- Depends on: TASK-021, TASK-022, TASK-023
- Description: Logging out removes Rx products from the cart
- Acceptance criteria:
  - Log Out takes prescription products out of the cart, and leaves everyday products in it
  - After Log Out, a prescription product sent by hand is refused
- Relevant files: `log_out()` in `pages/site/data/account.php`
- Verification: Checked on 29 December 2026: with RR-006 and RR-001 in the cart, Log Out left only RR-001, and RR-006 sent by hand after it was refused. Built with TASK-071, before the tasks it depended on, and reviewed there. Review in `docs/reviews/CODE-REVIEW.md`

### TASK-026 · Ask for a log in at Rx checkout

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: 2026-12-30, owner: "close TASK-026 as already covered and update the docs"
- Depends on: TASK-021, TASK-022, TASK-023
- Description: A client with an Rx product in the cart must log in before checkout
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: after the doctor recommends an Rx product, the client can buy it from the account.
- Relevant files: `pages/site/data/account.php`, `pages/site/data/cart.php`, `flows/rx-product.md`
- Verification: Closed on 30 December 2026 as already covered, with no code change. The log in comes before the cart, so a guest never has an Rx product at checkout. On the local site with `curl` sessions: a guest is refused all 12 Rx products and the reorder of a demo order. Log Out removes `RR-006`, and the recommended `RR-007`, from the cart and the checkout, also when the checkout or payment page was already open. Another client who logs in does not get the Rx product of the first. A guest session forced to hold all 12 gives none in `cart_lines()`, which the checkout, the payment and the order all read. Buying the recommended product from the account up to the confirmation was checked in TASK-024

## M4d. Rx: check

### TASK-027 · Walk through the Rx flow

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Master
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-027"
- Depends on: TASK-024, TASK-025, TASK-026
- Description: Every path in the Rx flow is tested, from the first click to the order
- Acceptance criteria:
  - All 42 paths in section 1 have a result: passed, failed or minor, with the walk or the task that proves it.
  - Before the walks, the check for code changes finds none, or the paths it touches are walked too.
  - Walk 1: a guest who clicks the photo of Finox Pro, 30 Capsules gets to a confirmation with one `RR-012` for RM 150.00, only by clicking and typing on the pages. Before the 60 seconds are over, `RR-012` says In Review and has no Add to Cart. After the order, the order is on `/account/orders`, the account says Already ordered, and the product page says "You have ordered your pack."
  - Walk 2: the account says Your Doctor Chose Finox Red. The order has one `RR-008` for RM 110.00 and no `RR-012`.
  - Walk 3: the account says Your Doctor Wants to Talk First. The link of Message Us has the assessment number and Finox Red. RR Duo Signature can be ordered from the dialog, and `RR-009` has no Add to Cart.
  - Walk 4: the questions open for Finox Pro, 30 Capsules without the dialog. The shop says Reply to Doctor, then In Review after the reply, then Talk to Our Doctor 60 seconds later.
  - Walk 5: Cmd click opens the product page in a new tab. Continue Assessment on `RR-007` opens question 4 with the 3 answers kept, for Finas Blue, 100 Capsules. The guest orders RR Duo Signature without a log in.
  - Walk 6: the first session orders `RR-016` for RM 360.00, the second `RR-014` for RM 340.00, each with one `RR-003`. Undo puts the kit back.
  - Walk 7: after a new assessment with the same answers, `RR-012` can be ordered once more, and then is refused. `RR-006` can be ordered twice, and then the shop says Start Assessment for it. Log Out leaves only `RR-001` in the cart.
  - Walk 8: the same result as Walk 1, with links and forms from the HTML only.
  - Walk 9: the account shows a care plan with everyday picks and no card about an Rx product. `RR-012` still says Start Assessment.
  - No page in the walks answers with an error status, shows a PHP warning or writes a JavaScript error in the console. No page in Walks 1 to 5 scrolls sideways.
  - After the task, `git status` shows changes in `docs/` and `flows/` only, besides `DESIGN.md`, which had changes before.
- Relevant files: No application file changes. Records in `docs/management/`, findings in `docs/reviews/CODE-REVIEW.md`, and `flows/rx-product.md` where a text does not match the site. Spec in `docs/management/NEXT-TASK.md`
- Verification: Checked on 30 December 2026, all 13 criteria met. All 42 paths pass: 35 walked, and 7 on the proof of TASK-017, 021, 023, 024 and 026, whose code has not changed. Walks 1 to 5 in Chrome with 77 checks, each in its own empty browser session, at 1440px and 390px. Walks 6 to 9 with `curl` sessions and 73 checks. Seven orders of an Rx product or kit were placed from a doctor's decision, and two of `RR-006` from the prescription. No error status, no line in the PHP log, no JavaScript error and no sideways scroll. The totals of Walk 6 are RM 409.00 and RM 389.00, the kit and `RR-003`; the checkout shows the regular prices and takes off the saving. Failures on the first runs came from the test scripts, and those walks were run again in full. The State field at checkout was set by script, not by clicking. No code change. Three minor points for the owner in `docs/reviews/CODE-REVIEW.md`

### TASK-028 · Modal keyboard and screen reader check

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Master
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-30, owner: "TASK-028, TASK-029, TASK-030 aku nak buat sekaligus"
- Depends on: TASK-024, TASK-025, TASK-026
- Description: The Rx modal is tested for keyboard use, focus, the Escape key and screen reader names
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: `layouts/partials/site/rx-dialog.php`, `pages/site/partials/rx-dialog.js`, `components/dialog/`
- Verification: Checked on 30 December 2026 in Chrome with real key presses, at 1440px and 390px, in the 5 states that open the modal, on the shop and the product page. No code change and no fault found. Focus starts on Close, Tab and Shift+Tab stay in the modal, and every stop has a visible outline. Escape, Close and a click outside close it, and focus returns to what opened it, or to the name after a click on the photo. Name and description follow the product and state. Headings, lists, buttons and "opens in a new tab" have names in the accessibility tree. Add with the keyboard closes the modal, opens the cart and announces the change, and a lost connection is announced in the modal. Touch targets are 44px on touch screens, text contrast is 4.5:1 or more, reduced motion is followed, and at 320 by 568 the content scrolls with the arrow keys. Not checked: a real screen reader such as VoiceOver, Safari and Firefox. Log in `.agents/runs/TASK-028/`

### TASK-029 · Rx screenshots

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Master
- Model: claude-opus-5-6
- Effort: low
- Approved: 2026-12-30, owner: "TASK-028, TASK-029, TASK-030 aku nak buat sekaligus"
- Depends on: TASK-024, TASK-025, TASK-026
- Description: The Rx pages are captured at desktop (1440px) and mobile (390px) width for review
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: None. Nothing is changed
- Verification: Screenshots taken on 30 December 2026 at 1440px and 390px: the modal, shop, product page, account, result page, assessment, cart and checkout, in their Rx states. No sideways scroll, missing picture or script error. No build was needed. One older fault, already known: at 390px, Continue Assessment is 180px wide on a photo of 165px. Pictures in `.agents/runs/TASK-029/`, with one sheet per page in `overview/`. The owner accepted them on 30 December 2026: "TASK-029 OK"

### TASK-030 · Update the Rx documents

- Status: Completed
- Priority: Medium
- Size: S
- Assignee: Master
- Model: claude-opus-5-6
- Effort: low
- Approved: 2026-12-30, owner: "TASK-028, TASK-029, TASK-030 aku nak buat sekaligus"
- Depends on: TASK-024, TASK-025, TASK-026
- Description: The Rx product, cart drawer and flow overview documents match what was built
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: `flows/rx-product.md`, `flows/cart-drawer.md`, `flows/README.md`
- Verification: Done on 30 December 2026 by the master, because two of the files had uncommitted changes and Codex could not start. `rx-product.md`: the Doctor has a question path, Two Ways to Start, the keyboard rules and three files. `cart-drawer.md`: checked against the code for the first time since 27 December, with the new `/cart` layout, sets, states, pages and files. `README.md`: the status of the Rx flow. On the local site `/flows`, `/flows/rx-product` and `/flows/cart-drawer` draw all diagrams at both sizes. No independent review, because no code changed

## M5. After delivery

### TASK-036 · Reopen the assessment as a new round

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-036 + 033, proceed"
- Depends on: TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016
- Description: A concern or a renewal reopens the client's assessment as a new round, and keeps the earlier answers
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: a client can go from delivery to a second order, for an everyday and an Rx product.
- Relevant files: `pages/site/data/renewal.php`, `pages/site/data/account.php`. Flow: `flows/follow-ups.md`. Spec: `docs/management/specs/TASK-033.md`, for TASK-036 and 033
- Verification: Checked on 30 December 2026: all 16 criteria of the spec met, on PHP 7.4 and 8.2 and in Chrome at 1440px and 390px. A renewal from Prescriptions to the new prescription and its order, doctor's advice, wrong and large photos, double send, a check-in at 13 and 14 days, Log Out, no JavaScript, and previews that leave the live session unchanged. Code review passed after one correction. Not tested: Safari, Firefox and a screen reader. The owner accepted the UI: "UI renewal OK"

### TASK-031 · Follow-up states on the product card

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-30, owner: "approve TASK-031, proceed"
- Depends on: TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016
- Description: The product card shows where the follow-up stands: soon, today, waiting for the client's reply, with the doctor, done, closed or stopped
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: a client can go from delivery to a second order, for an everyday and an Rx product.
  - The demo controls from TASK-009 open each of these states
- Relevant files: `pages/site/account.php`, `pages/site/data/preview-states.php`. Flow: `flows/follow-ups.md`. Spec: `docs/management/specs/TASK-031.md`
- Verification: Checked on 30 December 2026, all 11 criteria of the spec met: the seven states and Prescription Expired in two clicks at 1440px and 390px, buttons and WhatsApp messages, Live with each outcome set by a script, sold out, Order Refill, Log Out, and the live session unchanged by previews. No PHP warning on 7.4 and 8.2, no JavaScript error, no overflow. Tested again after TASK-017 was merged in. Code review passed without findings. The owner accepted the UI: "UI TASK-031 OK"

### TASK-032 · Check-in page

- Status: Completed
- Priority: Medium
- Size: L
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-30, owner: "approve TASK-032, proceed"
- Depends on: TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016, TASK-036
- Description: On the check-in page at `/account/checkin`, a client shares their progress or reports a concern, adds at least 2 photos, and sees a result that fits their answers
- Acceptance criteria:
  - The 18 criteria in the spec
  - Part of the milestone check: a client can go from delivery to a second order, for an everyday and an Rx product.
- Relevant files: `pages/site/account-checkin.php`, `pages/site/data/check-in.php`, `pages/site/data/renewal.php`, `pages/site/data/product-state.php`, `pages/site/data/consultation.php`, `pages/site/account.php`. Flow: `flows/follow-ups.md`. Spec: `docs/management/specs/TASK-032.md`
- Verification: Checked on 30 December 2026: all 18 criteria of the spec met, on PHP 7.4 and 8.2 and in Chrome at 1440px and 390px. Both check-ins to each result, the doctor's answer and its booking, joined rounds, a renewal after a check-in at 13 and 14 days, wrong and large photos, double send, no JavaScript, keyboard, Log Out, and previews that leave the live session unchanged. Code review passed after one correction. Not tested: Safari, Firefox and a screen reader. The owner accepted the UI: "UI TASK-032 OK"

### TASK-033 · Renewal page

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: medium
- Approved: 2026-12-30, owner: "approve TASK-036 + 033, proceed"
- Depends on: TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016, TASK-036
- Description: The renewal page at `/account/renewal` asks only the health questions when the client has checked in recently
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: a client can go from delivery to a second order, for an everyday and an Rx product.
- Relevant files: `pages/site/account-renewal.php`, `pages/site/partials/assessment-step.php`, `components/file-upload/`. Flow: `flows/follow-ups.md`. Spec: `docs/management/specs/TASK-033.md`, for TASK-036 and 033
- Verification: Checked on 30 December 2026: all 16 criteria of the spec met, on PHP 7.4 and 8.2 and in Chrome at 1440px and 390px. A renewal from Prescriptions to the new prescription and its order, doctor's advice, wrong and large photos, double send, a check-in at 13 and 14 days, Log Out, no JavaScript, and previews that leave the live session unchanged. Code review passed after one correction. Not tested: Safari, Firefox and a screen reader. The owner accepted the UI: "UI renewal OK"

### TASK-034 · Next supply choices

- Status: Ready
- Priority: Medium
- Size: M
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: medium
- Approved: No
- Depends on: TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016
- Description: When a supply runs low, the client chooses Order Refill, Not Yet with a date, or Stopping
- Acceptance criteria:
  - The 16 criteria in the spec
  - Part of the milestone check: a client can go from delivery to a second order, for an everyday and an Rx product.
- Relevant files: `pages/site/data/next-supply.php` (new), `pages/site/account-refill.php` (new), `pages/site/account.php`, `pages/site/data/account.php`, `pages/site/data/product-state.php`, `pages/site/data/refill.php`. The full list is in the spec. Flow: `flows/follow-ups.md`. Spec: `docs/management/NEXT-TASK.md`
- Verification: Not started

### TASK-035 · Rx refill approval

- Status: Completed
- Priority: Medium
- Size: M
- Assignee: Claude
- Model: claude-opus-5-6
- Effort: high
- Approved: 2026-12-31, owner: "approve, bagi codex build". Then "ok commit file cart tu, lepas ko build lah. biarkan codex"
- Depends on: TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016, TASK-024, TASK-025, TASK-026
- Description: A client asks for the next pack of a prescription product, and can order it once the doctor approves. The account, cart and checkout all follow the same approval
- Acceptance criteria:
  - The 15 criteria in the spec
  - Part of the milestone check: a client can go from delivery to a second order, for an everyday and an Rx product.
- Relevant files: `pages/site/data/refill.php` (new), `pages/site/data/account.php`, `pages/site/data/check-in.php`, `pages/site/data/cart.php`, `pages/site/checkout-payment.php`, `pages/site/data/preview-states.php`. The full list is in the spec. Flow: `flows/follow-ups.md`. Spec: `docs/management/specs/TASK-035.md`
- Verification: Checked on 31 December 2026, on PHP 7.4 and 8.2 and in Chrome at 1440px and 390px: all 15 criteria of the spec, and 618 links to preview states. The code review found two major and five minor points, all corrected. Not tested: Safari, Firefox and a screen reader. The owner accepted the UI: "UI TASK-035 OK, commit"

## M6. Supporting pages

### TASK-037 · Footer link to book a consultation

- Status: Completed
- Priority: Low
- Size: S
- Assignee: Claude
- Model: gpt-6.2-sol
- Effort: low
- Approved: 2026-12-30, owner: "This is a direct request from me, so build them yourself without Codex or the runner"
- Depends on: None
- Description: The Book a consultation link in the footer opens the contact form with the topic already chosen
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: no link on the client side goes to `#`.
- Relevant files: `layouts/partials/site/footer.php`
- Verification: Checked on 30 December 2026: the link opens `/contact?topic=appointment` with Visiting the clinic chosen. Built by Claude at the owner's direct request, commit 6f20a50. Code review passed, in another chat than the one that built it. The owner accepted the UI: "ok UI OK, merge lepas TASK-074 siap"

### TASK-038 · Results and case studies link

- Status: Completed
- Priority: Low
- Size: S
- Assignee: Claude
- Model: gpt-6.2-sol
- Effort: low
- Approved: 2026-12-30, owner: "This is a direct request from me, so build them yourself without Codex or the runner"
- Depends on: None
- Description: The Results and case studies link in the footer gets its own page, or is removed
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: no link on the client side goes to `#`.
- Relevant files: `layouts/partials/site/footer.php`
- Verification: Checked on 30 December 2026: the link was removed, because it has no page. No link in the footer goes to `#`. Built by Claude at the owner's direct request, commit 6f20a50. Code review passed, in another chat than the one that built it. The owner accepted the UI: "ok UI OK, merge lepas TASK-074 siap"

### TASK-039 · Privacy, shipping, refund and terms pages

- Status: Completed
- Priority: Low
- Size: M
- Assignee: Claude
- Model: gpt-6.2-sol
- Effort: medium
- Approved: 2026-12-30, owner: "This is a direct request from me, so build them yourself without Codex or the runner"
- Depends on: None
- Description: The privacy, shipping, refund and terms pages share one layout, with links in the footer and on the register page
- Acceptance criteria:
  - The description is true on the local site
  - Part of the milestone check: no link on the client side goes to `#`.
- Relevant files: `pages/site/policy.php`, `pages/site/data/policies.php`, `layouts/partials/site/footer.php`, `layouts/site.php`, `src/routes.php`, `pages/site/register.php`
- Verification: Checked on 30 December 2026: four pages at `/policies/<slug>`, linked in the footer, with no PHP error and no overflow at 1440px and 390px. The privacy link on `/register` was added after TASK-074, and works in Live and in both previews. The copy is a mockup that the clinic must confirm. Built by Claude at the owner's direct request, commit 6f20a50. Code review passed, in another chat than the one that built it. The owner accepted the UI: "ok UI OK, merge lepas TASK-074 siap"

## M7. Final check

### TASK-040 · Short walk through the main flows

- Status: Backlog
- Priority: Low
- Size: S
- Assignee: Master
- Model: claude-opus-5-6
- Effort: medium
- Approved: No
- Depends on: TASK-001, TASK-003, TASK-004, TASK-005, TASK-006, TASK-007, TASK-008, TASK-009, TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016, TASK-027, TASK-028, TASK-029, TASK-030, TASK-031, TASK-032, TASK-033, TASK-034, TASK-035, TASK-036, TASK-037, TASK-038, TASK-039
- Description: A few main flows that cross several tasks are tested from start to finish, with and without an account
- Acceptance criteria:
  - The planner names at most five main flows before Ready, and each one ends where it should on the local site
  - A path that an earlier task proved is skipped when its code has not changed since. The result names that task
  - No error status, PHP warning, JavaScript error or sideways scroll at 1440px and 390px, checked by script
- Relevant files: `flows/client-journey.md`. The planner adds the code files before Ready
- Verification: Not started

### TASK-042 · Update the flow documents

- Status: Backlog
- Priority: Low
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: low
- Approved: No
- Depends on: TASK-001, TASK-003, TASK-004, TASK-005, TASK-006, TASK-007, TASK-008, TASK-009, TASK-011, TASK-012, TASK-013, TASK-014, TASK-015, TASK-016, TASK-027, TASK-028, TASK-029, TASK-030, TASK-031, TASK-032, TASK-033, TASK-034, TASK-035, TASK-036, TASK-037, TASK-038, TASK-039
- Description: The two flow documents, the follow-up document (`follow-ups.md`), the flow links (`FLOW_LINKS` in `pages/site/data/flows.php`) and the overview table in the README match the finished site
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: `flows/client-journey.md`. The planner adds the code files before Ready
- Verification: Not started

## M8. Edge cases, if there is time

### TASK-002 · Refuse an empty assessment

- Status: Backlog
- Priority: Low
- Size: S
- Assignee: Developer
- Model: gpt-6.2-sol
- Effort: medium
- Approved: No
- Depends on: None
- Description: An assessment without answers cannot be sent. Today, a visitor can open `/assessment-quiz-register` directly and send an empty one
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: `flows/assessment.md`. The planner adds the code files before Ready
- Verification: Not started

### TASK-010 · Restore records at log in

- Status: Backlog
- Priority: Low
- Size: S
- Assignee: Developer
- Model: gpt-6.3-astra
- Effort: medium
- Approved: No
- Depends on: TASK-007
- Description: A client who logs in again gets their records back. Today, logging out deletes the assessment and orders
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: `flows/client-journey.md`. The planner adds the code files before Ready
- Verification: Not started

### TASK-070 · Refuse other Rx products on the server

- Status: Completed
- Priority: Low
- Size: -
- Assignee: Master
- Model: -
- Effort: -
- Approved: No
- Depends on: TASK-024
- Description: The server refuses an Rx product that the doctor did not recommend, even when a request is sent by hand. This was built with TASK-024, so it has no points of its own
- Acceptance criteria:
  - The description is true on the local site
- Relevant files: `flows/rx-product.md`. `can_order()` in `pages/site/data/account.php`
- Verification: Checked on 30 December 2026 with TASK-024: another Rx product sent by hand was refused for a guest, during the review, during a question, after a talk, after another product was chosen, and inside a kit. Review in `docs/reviews/CODE-REVIEW.md`

## Clinic decisions before launch

### TASK-043 · Confirm the legal status of each medicine

- Status: Backlog
- Priority: Low
- Size: -
- Assignee: Owner
- Approved: No
- Depends on: None
- Description: The pharmacist confirms the legal status of each medicine, and whether it may be sold and shown online
- Acceptance criteria:
  - The owner records the answer in DECISIONS.md
- Relevant files: `flows/rx-product.md`. The planner adds the code files before Ready
- Verification: Not started

### TASK-044 · Approve Rx copy, health answers and rules

- Status: Backlog
- Priority: Low
- Size: -
- Assignee: Owner
- Approved: No
- Depends on: None
- Description: The doctor approves the modal copy, the health answers and the real decision rules
- Acceptance criteria:
  - The owner records the answer in DECISIONS.md
- Relevant files: `flows/rx-product.md`. The planner adds the code files before Ready
- Verification: Not started

### TASK-045 · Decide returns, discounts and approval length

- Status: Backlog
- Priority: Low
- Size: -
- Assignee: Owner
- Approved: No
- Depends on: None
- Description: The clinic decides on returns, discounts, how long a recommendation lasts and how many packs it covers
- Acceptance criteria:
  - The owner records the answer in DECISIONS.md
- Relevant files: `flows/rx-product.md`. The planner adds the code files before Ready
- Verification: Not started

## Done before this list: site

### TASK-046 · Shop and product pages

- Status: Completed
- Priority: -
- Size: L
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Shop and product pages
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-047 · Treatment, doctor and contact pages

- Status: Completed
- Priority: -
- Size: M
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Treatment, doctor and contact pages that lead to the assessment
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-048 · Assessment questions

- Status: Completed
- Priority: -
- Size: L
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Assessment with 10 questions, saved in the browser
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-049 · Account step of the assessment

- Status: Completed
- Priority: -
- Size: M
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Account step of the assessment: sign up, or confirm when logged in
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-050 · Assessment sent page

- Status: Completed
- Priority: -
- Size: S
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Assessment sent page
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-051 · Cart drawer and cart page

- Status: Completed
- Priority: -
- Size: L
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Cart drawer and cart page
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-052 · Checkout, payment and confirmation

- Status: Completed
- Priority: -
- Size: L
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Checkout, payment and confirmation
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-053 · Log in, register and log out

- Status: Completed
- Priority: -
- Size: M
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Log in, register and log out
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-054 · Account page

- Status: Completed
- Priority: -
- Size: M
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Account with the assessment, the doctor's picks and the latest order
- Relevant files: `flows/client-journey.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

## Done before this list: Rx modal

### TASK-055 · Rx modal

- Status: Completed
- Priority: -
- Size: M
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Modal with the product, reasons, steps and actions, in `rx-dialog.php`
- Relevant files: `flows/rx-product.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-056 · Open the modal from cards and product page

- Status: Completed
- Priority: -
- Size: M
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Open it from the card photo, name and button, and from the product page. Keep new-tab clicks and no-JavaScript links
- Relevant files: `flows/rx-product.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-057 · Products without Rx in the modal

- Status: Completed
- Priority: -
- Size: S
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Up to 3 products without Rx, leaving out sold out products and those in the cart
- Relevant files: `flows/rx-product.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-058 · Close the modal before the cart opens

- Status: Completed
- Priority: -
- Size: S
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Close the modal before the cart drawer opens
- Relevant files: `flows/rx-product.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-059 · Continue Assessment in the modal

- Status: Completed
- Priority: -
- Size: S
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Continue Assessment when there are saved answers
- Relevant files: `flows/rx-product.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

## Done before this list: cart drawer

### TASK-060 · Empty cart

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Empty cart leads to the assessment, the shop and products to add
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-061 · Shop page and links

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Shop page, with links in the navbar and mobile menu
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-062 · Product photos

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: The right photo for each product
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-063 · Free delivery above the total

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Free delivery above the total
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-064 · Undo after Remove

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Undo after Remove
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-065 · Continue Assessment in the cart

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Continue Assessment when there are saved answers
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-066 · Cart kept for 30 days

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Cart kept for 30 days
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-067 · Checkout and confirmation

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Checkout, Atome or card, and order confirmation
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-068 · Accounts

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Sign up, log in, account and log out
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026

### TASK-069 · Answers and picks in the cart and account

- Status: Completed
- Priority: -
- Size: -
- Assignee: -
- Approved: Before this list
- Depends on: None
- Description: Assessment answers in the account, and doctor's picks in the empty cart
- Relevant files: `flows/cart-drawer.md`
- Verification: Ticked in the old task file. Not checked again during the move on 29 December 2026
