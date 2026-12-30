# Next task

- Task: TASK-027
- Title: Walk through the Rx flow
- Prepared: 30 December 2026, checked against the code at commit 02b0f36

## Goal

Know that a visitor can follow every path of the prescription (Rx) flow on the local site, from the first click to an order or to another
clear end, without a dead end. This is a check by the master. Nothing is built.

## Current behavior

Each part was built and checked in its own task. No task has walked from the click on a product to the order in one session.

- Entry: every `.js-rx-open` link opens the dialog (`pages/site/partials/rx-dialog.js:37-53`). It is on the shop and product pages only
  (`layouts/site.php:31-33`). See If I'm Eligible in Two Ways to Start goes to the questions without the dialog
  (`pages/site/partials/set-steps.php:89-97`).
- Sending: `save_assessment()` keeps the answers and the product. The sent page, the log in and the register page all call it.
- Decision: `rx_decision()` in `pages/site/data/account.php`, 60 seconds after sending. `rx_state()` gives the shop its state.
- Buying: `can_order()` in the same file. The buttons, `cart_change()`, `cart_lines()` and so the checkout, payment and order all read it.

Since commit 02b0f36, which closed TASK-024, no file in `pages/`, `layouts/`, `src/`, `scripts/`, `components/` or `styles/` has changed. The
sources inside `public/build/app.js.map` are the same as the files on disk, so no build is needed.

## Required change

None. Walk the paths below and record the result of each one. The flow is `flows/rx-product.md`.

### 1. Every path

Proof: **Walk** is done in this task, with the walk that covers it. **Reuse** relies on the task named, under the rule in section 3.

| ID | Path | Must end in | Proof |
| --- | --- | --- | --- |
| **Entry** | | | |
| E1 | Photo of an Rx card in the shop | Dialog for that product | Walk 1 |
| E2 | Start Assessment on an Rx card | Dialog for that product | Walk 5 |
| E3 | Name of an Rx card in You may also like | Dialog for that product | Walk 3 |
| E4 | See If I'm Eligible on an Rx product page | Dialog, without View Full Details | Walk 2 |
| E5 | View Full Details in the dialog, then See If I'm Eligible | Product page, then the dialog | Walk 3 |
| E6 | See If I'm Eligible in Two Ways to Start | Questions for that product, no dialog | Walk 4 |
| E7 | Start Free Assessment on an Rx product page | Questions without a product, unless one is saved | Walk 9 |
| E8 | Click with Cmd | Product page in a new tab, no dialog | Walk 5 |
| E9 | No JavaScript | Photo opens the product page, the button opens the questions | Walk 8 |
| **Dialog** | | | |
| D1 | Start the assessment | 10 questions, "For" and the product name | Walk 1 |
| D2 | Stop, come back, Continue Assessment on another Rx product | Same question and answers, the new product | Walk 5 |
| D3 | Add a product without Rx | Dialog closes, cart opens | Walk 5 |
| D4 | Close, Escape | Same place on the page, focus on the product | Reuse TASK-023, and TASK-028 checks it in full |
| **Sending** | | | |
| S1 | Sign up with email | Assessment Sent | Walk 1 |
| S2 | Continue with Google | Assessment Sent | Walk 2 |
| S3 | Log in | Assessment Sent | Walk 3 |
| S4 | Logged in already, confirm | Assessment Sent | Walk 4 |
| S5 | Google or Apple on the log in page, and the register page | Assessment Sent | Reuse TASK-017 |
| **Decision** | | | |
| R1 | With the doctor | In Review on every Rx product except one with an active prescription, no order possible | Walk 1 |
| R2 | Recommended | Add to Cart for that product | Walk 1 |
| R3 | Another Rx fits better | Add to Cart for the other product, the first stays closed | Walk 2 |
| R4 | Needs a talk | Message Us with the number and product, or a product without Rx | Walk 3 |
| R5 | Doctor has a question, then a reply | In Review again, then a talk | Walk 4 |
| R6 | A kit, as asked and as another kit | Add to Cart for the kit | Walk 6 |
| R7 | Assessment without a product | Care plan with everyday picks, Rx products say Start Assessment | Walk 9 |
| R8 | The rule for all other answers and products | As in the table of the flow | Reuse TASK-021 |
| **Buying** | | | |
| B1 | Add from the account | Cart with one pack | Walk 1 |
| B2 | Add from the product page | Cart with one pack | Walk 2 |
| B3 | Add from the card | Cart with one pack | Walk 6 |
| B4 | Add from the result page and from the list | Cart with one pack | Reuse TASK-024 |
| B5 | Checkout and payment with Atome | Confirmation, order in the account | Walk 1 |
| B6 | Checkout and payment with a card | Confirmation, order in the account | Walk 2 |
| B7 | Rx product and an everyday product in one order | Both in the order | Walk 6 |
| B8 | Remove the Rx product, then Undo | The pack is back | Walk 6 |
| B9 | Product without Rx, as a guest | Confirmation, no log in asked | Walk 5 |
| B10 | Second pack, or an Rx product sent by hand | Refused | Reuse TASK-024 and 026 |
| **After** | | | |
| A1 | Ordered | Already ordered, no second order | Walk 1 |
| A2 | A new assessment after the order | The product can be ordered once more | Walk 7 |
| A3 | Active prescription, `RR-006`, without an assessment | Two orders, then Start Assessment | Walk 7 |
| A4 | Log Out with an Rx product in the cart | Rx product gone, everyday product stays | Walk 7 |
| A5 | Log Out in another tab during checkout | Order goes on without the Rx product | Reuse TASK-026, a known gap |
| A6 | Sold out | Sold out, with WhatsApp on the page | Reuse TASK-023, preview only |

### 2. The walks

Each walk starts with an empty session and empty browser storage, and uses fake personal data. The answers that decide are below. For the
other questions, take the first answer. "Fits" is Male, Receding hairline, and None of these for health.

| Walk | In | Product and answers | Steps |
| --- | --- | --- | --- |
| 1 Recommended | Chrome, 390px | `RR-012`. Fits, has tried Finasteride | Shop, photo, dialog, questions, sign up, sent, shop while in review, account after 60 seconds, Add to Cart, checkout, Atome, confirmation, orders, account and product page again |
| 2 Another product | Chrome, 1440px | `RR-012`. Fits, Nothing yet | Product page, dialog, questions, Google, sent, account, `RR-012` in the shop, View Finox Red in its dialog, Add to Cart, checkout, card, confirmation, orders |
| 3 Talk | Chrome, 1440px | `RR-009`, from You may also like on `/product?id=RR-012`, which never lists `RR-012` itself. Heart condition | Name, dialog, View Full Details, dialog, questions, log in, sent, account, dialog in the shop, add RR Duo Signature there, checkout, confirmation |
| 4 Question | Chrome, 390px | `RR-012`, logged in first. Major illness or surgery | Two Ways to Start, questions, confirm, dialog in the shop, Reply to Doctor, reply, in review, account after 60 seconds, Message Us |
| 5 Guest | Chrome, 390px | `RR-012`, then `RR-007` | Cmd click, Start Assessment, 3 answers, leave without Exit, Continue Assessment on `RR-007`, back to the shop, add RR Duo Signature in the dialog, checkout, confirmation |
| 6 Kits | `curl` | `RR-016`, one session that has tried Finasteride and one that has not | Send, wait, add `RR-016` or `RR-014` with the form of the card, remove, Undo, add `RR-003`, order |
| 7 After | `curl` | `RR-012` that fits, and `RR-006` without an assessment | Order `RR-012`, new assessment, order again. Order `RR-006` twice, try a third. In a new session, Log Out with the recommended `RR-012` and `RR-001` in the cart |
| 8 No JavaScript | `curl` | `RR-012`. Fits, has tried Finasteride | Only follow links and forms that are in the HTML, from the shop to the confirmation |
| 9 No product | `curl` | Start Free Assessment on `/product?id=RR-012`. Fits | Send without a product, wait, account and shop |

### 3. When old proof counts

A **Reuse** row counts only while its code is the same. Checked on 30 December 2026:

| Proof of | Changed since that proof | Covered by |
| --- | --- | --- |
| TASK-017, sending | The log in, register and assessment pages, `assessment.js` and `save_assessment()`: nothing | Itself |
| TASK-021, the rule | `approved_rx_id()`, `assessment_decision()` and `rx_decision()`: nothing | Itself |
| TASK-022, the account | The row of the Rx product and `can_order()`, in TASK-024 | TASK-024 |
| TASK-023, the shop | `product-buy.php`, `can_order()` and the preview states, in TASK-024. Card and dialog: nothing | TASK-024, and itself for the card and dialog |
| TASK-024, buying | Nothing | Itself |
| TASK-025, Log Out | `log_out()`: nothing. `can_order()`, in TASK-024 | TASK-024, and Walk 7 |
| TASK-026, checkout | Nothing | Itself |

If the first check below finds a code change, walk every Reuse row that the changed file touches.

### 4. When a path fails

- Do not fix it. Finish the other walks, and record the step, what was expected and what happened.
- **Fails:** the path does not reach its end, orders something it may not, loses answers or the cart, or shows a PHP or JavaScript error. TASK-027
  becomes Blocked, and the fix is a new task for the owner to approve. After the fix, walk that path again.
- **Minor:** the path reaches its end, but a text, link or layout is wrong. Record it for the owner. It does not stop TASK-027.
- The open points already in `HANDOFF.md` are not new findings.

## Allowed files

None in the application. The master may write only the records in `docs/management/`, `docs/reviews/CODE-REVIEW.md` for findings, and
`flows/rx-product.md` where a text does not match the site. Scripts and screenshots stay outside the project.

## Do not change

- Any file in `pages/`, `layouts/`, `src/`, `scripts/`, `components/`, `styles/` or `public/`.
- The review time of 60 seconds. Wait for it, so that the walk is the one a client gets.

## Acceptance criteria

1. All 42 paths in section 1 have a result: passed, failed or minor, with the walk or the task that proves it.
2. Before the walks, the check for code changes finds none, or the paths it touches are walked too.
3. Walk 1: a guest who clicks the photo of Finox Pro, 30 Capsules gets to a confirmation with one `RR-012` for RM
   150.00, only by clicking and typing on the pages. Before the 60 seconds are over, `RR-012` says In Review and has
   no Add to Cart. After the order, the order is on `/account/orders`, the account says Already ordered, and the
   product page says "You have ordered your pack."
4. Walk 2: the account says Your Doctor Chose Finox Red. The order has one `RR-008` for RM 110.00 and no `RR-012`.
5. Walk 3: the account says Your Doctor Wants to Talk First. The link of Message Us has the assessment number and
   Finox Red. RR Duo Signature can be ordered from the dialog, and `RR-009` has no Add to Cart.
6. Walk 4: the questions open for Finox Pro, 30 Capsules without the dialog. The shop says Reply to Doctor, then In
   Review after the reply, then Talk to Our Doctor 60 seconds later.
7. Walk 5: Cmd click opens the product page in a new tab. Continue Assessment on `RR-007` opens question 4 with the 3
   answers kept, for Finas Blue, 100 Capsules. The guest orders RR Duo Signature without a log in.
8. Walk 6: the first session orders `RR-016` for RM 360.00, the second `RR-014` for RM 340.00, each with one `RR-003`.
   Undo puts the kit back.
9. Walk 7: after a new assessment with the same answers, `RR-012` can be ordered once more, and then is refused.
   `RR-006` can be ordered twice, and then the shop says Start Assessment for it. Log Out leaves only `RR-001` in the
   cart.
10. Walk 8: the same result as Walk 1, with links and forms from the HTML only.
11. Walk 9: the account shows a care plan with everyday picks and no card about an Rx product. `RR-012` still says
    Start Assessment.
12. No page in the walks answers with an error status, shows a PHP warning or writes a JavaScript error in the
    console. No page in Walks 1 to 5 scrolls sideways.
13. After the task, `git status` shows changes in `docs/` and `flows/` only, besides `DESIGN.md`, which had changes
    before.

## Checks

All by the master, on `http://localhost/acuan/public`, PHP 7.4.

- First: `git diff --stat 02b0f36 -- pages layouts src scripts components styles` is empty, and the sources in `public/build/app.js.map` are the same as the
  files on disk.
- Walks 1 to 5 in Chrome with a new profile each, driven by a script that clicks and types like a person. A screenshot at each step, looked at for faults only.
- Walks 6 to 9 with `curl`, each session with its own cookie file.
- Run the sessions side by side, so they share the wait for the doctor. Do not open WhatsApp links: read the address only.
- PHP 8.x: reuse TASK-024, which ran on 8.2 with this code.
- Build: none. Code reviewer: none, because no code changes. Owner: no UI verdict needed, because no UI changes.

Not in this task: Tab order, focus and screen reader names in the dialog, which are TASK-028. The next pack after a check-in, which is TASK-035.

## Questions

None. Approving the spec approves these points:

- A failed path makes the task Blocked until a new task fixes it. A minor fault does not.
- A Reuse row counts as checked without a new walk.
- Sold out is checked in the preview only, because no Rx product is sold out in the sample data.
