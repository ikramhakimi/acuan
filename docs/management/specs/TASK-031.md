# TASK-031 · Follow-up states on the product card

- Prepared: 30 December 2026, checked against the code at commit 3eb0d0d
- Branch: `rr-task-031`, in the worktree `acuan-pages`. Runs beside TASK-017 with the owner's permission
- Developer: Claude
- Approved: 2026-12-30, owner: "approve TASK-031, proceed"

## Goal

After delivery, each product in Your Products on `/account` shows where its follow-up stands, and the one thing the client can do next.

## Current behavior

- `product_state()` in `pages/site/data/product-state.php` already works out every state, with a label, a color, a sentence and an action.
  `account_products()` passes it to the page as `follow_up`.
- The card uses only the label and color, and only before delivery (`pages/site/account.php:63` and `:79-82`). A delivered product shows its days left
  and nothing about the follow-up.
- Outcomes are read from `$_SESSION['follow_ups'][order number][product ID]`. Nothing writes them, in Live or in a preview.
- The previews On Treatment and Refill Due are day 10 and day 23 after delivery, so they already work out as "soon" and "today". The card hides it.
- In the preview Prescription Expired, delivery was 198 days ago without an outcome. It would show "Follow-up today".
- The side panel offers a refill when a product has 10 days left or less (`pages/site/account.php:27-32`). It ignores the follow-up.
- There is no check-in page (TASK-032), renewal page (TASK-033) or choice of the next supply (TASK-034).

## Required change

### 1. The product row, after delivery

- Show the status at the top right, where Order placed and On its way are now.
- Below the days left, show the sentence, then the button, if there is one. The texts and colors come from `product_state()` as they are.
- Rows before delivery stay as they are. The order and prescription pages do not change.

| State | Status on the card | Sentence | Button |
| --- | --- | --- | --- |
| Soon | Follow-up soon | We'll message you on {date} to see how you're getting on. | None |
| Today | Follow-up today | We'll message you today, or you can check in now. | Check In on WhatsApp |
| Waiting for your reply | Waiting for your reply | If you missed our message, you can check in here. | Check In on WhatsApp |
| With your doctor | With your doctor | Your doctor will message you after reviewing your check-in. | None |
| Done, everyday product | Follow-up done | You can order a refill whenever you're ready. | Order Refill |
| Done, prescription product | Follow-up done | Check in with your doctor before ordering a refill. | Check In on WhatsApp |
| Closed | Follow-up closed | You can check in again at any time. | Check In on WhatsApp |
| Stopped | Stopped | Message us on WhatsApp if you'd like to start again. | Message Us |

### 2. What the buttons do until the other pages exist

- **Check In on WhatsApp** opens WhatsApp in a new tab, with "Hi, I'd like to check in about {product}." TASK-032 changes it to Check In,
  and to the check-in page.
- **Order Refill** puts one pack in the cart, with the existing cart form. TASK-034 adds Not Yet and Stopping. When `can_order()` is false,
  the button is left out and the sentence is "This product is sold out right now."
- **Message Us** opens WhatsApp in a new tab, with "Hi, I'd like to start {product} again."
- The helper has an eighth state, Renew your prescription. It is used only to correct Prescription Expired, see part 4. Its button is
  **See Prescription**, which opens `/account/prescriptions`. That page already has Renew Prescription. TASK-033 changes it later.
- All buttons are secondary. Each has the product name in its accessible name, and those for WhatsApp also say that a new tab opens.

### 3. The refill in the side panel

Leave out a product that is with the doctor or stopped, so the page does not sell a refill of something that the client has a problem with or
no longer uses. Everything else about the panel stays.

### 4. Preview states

Soon and today use the two states that exist. Only their descriptions change:

| Key | Name | New description |
| --- | --- | --- |
| `using` | On Treatment | Delivered, follow-up soon |
| `refill` | Refill Due | 7 days left, follow-up today |

Add five after Refill Due, in Client journey and Profile. Both products of the order, one everyday and one prescription, get the same outcome:

| Key | Name | Description | Days since delivery | Days left |
| --- | --- | --- | --- | --- |
| `follow-retry` | Follow-up, No Reply Yet | We messaged, and will try again | 25 | 5 |
| `follow-doctor` | Follow-up with Doctor | A problem from the check-in | 24 | 6 |
| `follow-done` | Follow-up Done | Going well, can order again | 24 | 6 |
| `follow-closed` | Follow-up Closed | No reply after three messages | 30 | 0 |
| `follow-stopped` | Treatment Stopped | The client chose to stop | 30 | Not shown |

- They use the client, order, care plan and prescription of On Treatment. On the page of one assessment they open `A-1042`.
- Stopped has no month and no message from the doctor, because the sample message says to use everything each day.
- Prescription Expired: Finas Blue gets the outcome `renew`, and the shampoo gets `closed`, so neither shows "Follow-up today".
- The outcomes are set in the sample session of the preview. The live session is not touched.

### 5. Live

Nobody plays the clinic team, so Live shows only the states that follow from the date. With the demo records of today that is
Follow-up soon, on the same date as "Dr Rujhan checks in" in What's Next. The other states are seen in the preview.

## Allowed files

- `pages/site/account.php`: the row, its button and the refill rule
- `pages/site/data/preview-states.php`: two descriptions, five states, their samples and Prescription Expired

`data/account.php` and `product-state.php` need no change. TASK-017 also changes `preview-states.php`, but in the assessment list, not in
the parts named here.

## Do not change

- `components/`, `styles/`, `scripts/`, `src/`, layouts. No new CSS, JavaScript or package.
- The assessment pages, `assessment.js`, log in, register and `save_assessment()`.
- The other cards of the overview, What's Next, and the other account pages.
- `account_product_row()`, which other pages share. Its `$end` and `$below` are enough.
- `TASKS.md`, `PROGRESS.md`, `HANDOFF.md` and `NEXT-TASK.md`, until TASK-017 is merged.

## Acceptance criteria

1. Each of the seven states opens from the switcher in two clicks, and shows the status, sentence and button of part 1 on both products.
2. Follow-up Done shows Order Refill on the shampoo and Check In on WhatsApp on Finas Blue.
3. Each button does what part 2 says, with the right product in the WhatsApp message. No link goes to a page that does not exist.
4. In Live, delivered products show Follow-up soon with the date in What's Next, and the products on their way look as before.
5. An outcome set by hand in a live session shows on the card. There, Order Refill adds one pack to the cart. Log Out removes the outcome.
6. The side panel offers no refill in Follow-up with Doctor and Treatment Stopped, and still does in Refill Due and Follow-up Done.
7. Prescription Expired never shows Follow-up today. Finas Blue shows Renew your prescription, and See Prescription opens the prescriptions page.
8. The new states work on all account pages and the profile, the menu keeps them, and dates agree between the pages.
9. No preview sends a form, sets a cookie or changes the live session. All older states still open.
10. Each state is clear without color, and all buttons work by keyboard and have a unique accessible name.
11. No PHP warning on 7.4 and 8.x, no JavaScript error, and nothing overflows at 1440px and 390px.

## Checks

- `php -l` on both files, and the criteria on `http://localhost/acuan-pages/public/account`. For 5, a separate script outside the project sets
  the outcome.
- Screenshots of the seven states and Prescription Expired at 1440px and 390px, for faults only. If the compiled CSS lacks a class, ask the
  owner for a build.
- An independent code review against this spec.
- The owner judges the look, from links in the chat.

## After approval of the result, and after TASK-017 is merged

- `TASKS.md`: approval, files, verification and status of TASK-031.
- `PROGRESS.md`: the points of M5 and a log line. `HANDOFF.md`: TASK-031 done, and what TASK-032, 033 and 034 must replace.
- `docs/reviews/CODE-REVIEW.md`: the review.
- `docs/design/PREVIEW-STATES.md`: the five states and two descriptions.
- `flows/follow-ups.md`: the client side states exist, and where the buttons go for now.

## Questions

None. Two choices to confirm with the approval: check-in goes to WhatsApp until TASK-032, and the side panel hides the refill while a
product is with the doctor.
