# Next task

- Task: TASK-035
- Title: Rx refill approval
- Prepared: 31 December 2026, checked against the code at commit 510b444 and the uncommitted cart changes on top of it

No core change is needed, so nothing goes to `main` first. Flow: `flows/follow-ups.md`, "Rx refill and renewal".

## Goal

A client asks for the next pack of a prescription product, gets the doctor's answer, and can then order one pack. Without that answer, or after
the doctor says to stop, no page, cart or checkout lets them order it.

## Current behavior

- `can_order()` (`pages/site/data/account.php:358`) says yes for any active prescription. A script confirmed it: a logged-in client can order Finas
  Blue without asking, and still can after a side effect and the answer "Please stop taking Finas Blue".
- A refill request is `refill_requested_at` in `$_SESSION['follow_ups'][order][product]` (`pages/site/data/check-in.php:353`). Nothing answers it:
  `check_in_result()` returns `refill` for good, and `can_request_refill()` never allows a second request.
- `save_check_in()` keeps the outcome `doctor` while a request exists, so the card says With your doctor for good.
- `cart_lines()` silently drops a product that `can_order()` refuses. `checkout-payment.php:23` then places a smaller order, with another total than the client saw.
- The demo prescription has no `issued_at` and demo orders have no `at`, so the code cannot tell a first order from a refill.
- `rx_state()` returns `start` for a product that cannot be ordered. A client with an active prescription would be told to start an assessment.
- `checkin-refill` in `preview-states.php` is one hour old, so it would show as approved once requests get an answer.
- `cart-rx` and `checkout-account` put Finas Blue in the cart of the `using` client, who has no approval.

## Required change

- A refill request gets the doctor's answer after 60 seconds, like a renewal. Without a problem it is approved.
- One approval lets the client order one pack, once. The next pack needs a new check-in.
- The first pack of a new or renewed prescription needs no extra approval, because the doctor has just prescribed it.
- A problem reported after an approval stops it at once, also when the pack is already in the cart.
- A request sent with a problem, or before one, is put on hold. The client asks again in a new check-in once their doctor says they can continue.
- The account, prescriptions, care plan, shop, product page, cart and checkout all follow the same rule, and say what to do next.
- The approval is checked again when the order is placed. If it is gone, nothing is ordered, and the cart says why.
- Buy Again adds the other products, and says why the prescription product was left out.
- New preview states show the refill as requested, approved, ordered and on hold, and a cart that refuses the product.

## Build details

### 1. The rule, in a new `pages/site/data/refill.php`

Loaded by `account.php`. An approval is worked out from the records each time. Do not store an `approved` value: Log Out and the previews then need no extra work.

Three things give permission for **one order of one pack**:

| Permission | Counts from | Also needs |
| --- | --- | --- |
| First pack of a prescription | `issued_at` of the active prescription | An active prescription |
| Approved refill | `refill_requested_at`, once `REVIEW_SECONDS` have passed | An active prescription |
| Recommended product | `sent_at` of the assessment | As today: `rx_decision()` names it, and `newer_renewal()` is not `pending` or `advice` |

Look at what happened to the product at or after that time. **The first event decides:**

- an order with the product: the permission is used
- a check-in about the product with a problem (`check_in_problem()` is not `''`), read or not: it is on hold
- `rx_decision()` is `talk` and the assessment asked about this product: on hold, from the `sent_at` of the assessment
- none of these: it is open

`can_order()` for an Rx product: in stock, logged in, and at least one permission open. For products without a prescription nothing changes.

- Compare orders by `at`. Demo orders count only for the first pack of a demo prescription, because their dates move with today. For everything else, count the orders
  of the session. Corrected after the code review.
- A talk still counts while the doctor reads the client's reply, and after a new assessment replaces that one. Corrected after the code review.
- The request is the newest `refill_requested_at` of the product over all orders in `follow_ups`. A newer delivery must not lose it.
- A problem with another product does not count, even when it joined the same round.
- An approval has no end date. It ends when it is ordered, put on hold, or when the prescription ends. A prescription that ended leads to the renewal, as today.

### 2. Data

- `account-sample.php`: add `issued_at` to both prescriptions and `at` to every order, from the same day as their texts. Update the comment at the top.
- `preview-states.php`: the same for its own orders and prescriptions. `plan` gets a prescription issued now.
- `preview-states.php` lists long pages in `$groups` since TASK-078. Add each new state key to a group too, or it shows above the groups.
- `account_prescriptions()` keeps counting packs as it does.

### 3. Status of a product with an active prescription

One function, for every page. It returns `''` without an active prescription, and otherwise the first row that fits. Stock is not part of it.

| Status | When | Text | Button |
| --- | --- | --- | --- |
| `open` | A permission is open | One pack at a time. | Add to Cart, or Order Refill |
| `review` | The last check-in about it has a problem the doctor has not read | Your doctor is reading your check-in. You can order again after they approve it. | See Check-in |
| `held` | The last check-in about it has a problem, answered | Your doctor answered your check-in. Read their advice before you order again. | See Check-in |
| `pending` | A request waits for its answer | Your refill request is with your doctor. We’ll message you when it’s approved. | See Check-in |
| `talk` | It was never ordered, and the doctor wants to talk first | Your doctor would like to talk before you order this. | Message Us |
| `ordered` | It was ordered, and never delivered | Check in after your pack arrives to ask for the next one. | See Orders |
| `check_in` | Anything else | Check in with your doctor to ask for your next pack. | Check In |

Keep these texts in one place. Check In opens `check_in_url($id, 'choose')`, See Check-in opens `check_in_url($id)`. Each button has the product name in its
accessible name.

### 4. Check-in

- `can_request_refill()`: only with the status `check_in` or `held`. So a client on hold can ask again, and nobody asks while one request waits or is approved.
- `check_in_result()`, when there is no problem: `refill` while the request waits, new `approved` while it is approved and open, and otherwise `little` or `done`.
- `save_check_in()`: the outcome is `doctor` with a problem or an open request, otherwise `done`.
- `product_state()`: when the result of the last check-in is `little` or `done`, treat the outcome `doctor` as `done`. Otherwise the card goes back to With your doctor after the refill is ordered.
- Card of an approved request: key `approved`, label Refill approved, variant `success`, text "Your doctor approved your next pack. You can order one now.", action
  `refill`. With a new pack on its way, the status says Refill on its way and only the text and button change, as today.
- Result page: "Your Doctor Approved Your Next Pack", "You can order one pack of {product}." The main button is Order Refill with the price, then Back to Account.
- With a problem, while the doctor reads it: the request "is kept", as today. After the answer, on the card: "Your refill request is on hold." On the result page: "Your
  refill request for {product} is on hold. Check in again when your doctor says you can continue." An ordered request is not mentioned.
- Your Check-ins on `/account/assessments`, only for the check-in that asked: With your doctor, Refill approved, Refill ordered, or Refill on hold.
- Prescription renewed on the card shows only while its first pack is open. After that the card asks for a check-in.
- On `/account`, "This product is sold out right now" shows only when it is sold out.

### 5. Prescriptions, care plan, shop and product page

- `account-prescriptions.php` and the prescription row of `account_assessment_picks()`: the cart button only with the status `open`. Otherwise the text and button of part 3. The dosage stays.
- `rx_state()` gets the state `refill`, for an active prescription whose status is not `open`. It comes before `recommended`, and after `sold_out`, a newer renewal, and a
  question, talk or other product decided about this product. Talk no longer shows once a newer approval is open.
- `rx_attributes()` returns nothing for `refill`, so it opens no dialog. The card shows View Product and no Recommended for You badge.
- The buy column shows the text and one button of part 3, in place of Add to Cart. It has no sticky bar, and does not say Sold out or Start Assessment.
- A recommended product without a prescription keeps its texts: Already ordered, and "You have ordered your pack."

### 6. Cart and checkout

- `cart_change()` refuses with the text of part 3. Without an active prescription the two messages of today stay.
- `order_again()` adds the reason after "Not added", for a prescription product that is in stock.
- One new function in `cart.php` finds Rx products in `$_SESSION['cart']` that are in stock but cannot be ordered, takes them out, and returns "{name} was taken out of your
  cart. {reason}", or `''`.
- `cart.php` on GET shows that message in its alert. `checkout.php` and `checkout-payment.php` call it first, on GET and POST: with a message, save it in
  `cart_message` and go to the cart. Nothing is ordered, the other products stay, and the details of the checkout form stay.
- Paying uses the approval, because the order now exists. A second Confirm Payment, or Back and send again, orders nothing.

### 7. Preview states

| Key | Name | Description | Where |
| --- | --- | --- | --- |
| `checkin-refill` | Refill Requested | No problems, waiting for approval | It exists. Sent now, not an hour ago. New on Product, with RR-006 |
| `checkin-approved` | Refill Approved | Can order one pack now | Client journey, Check-in, Profile, Product with RR-006 |
| `checkin-ordered` | Refill Ordered | The approval is used, a new check-in comes next | Client journey, Check-in, Profile |
| `checkin-held` | Refill on Hold | A side effect after the request | Client journey, Check-in, Profile, Product with RR-006 |
| `using` | Active Prescription | Check in before the next pack | Product. New description |
| `cart-rx-refused` | Prescription Not Approved | Taken out of the cart, with the reason | Cart. The client of `checkin-held`, with RR-001 and RR-006 in the cart |

- The new check-in states follow `checkin-refill` in the list. `cart-rx-refused` follows `cart-rx`.
- `cart-rx` and `checkout-account` now use the client of `checkin-approved`, with the same two products.
- Every link in a preview keeps its state, as today.

## Allowed files

- `pages/site/data/refill.php` new: who can order a prescription product, and what to say when they cannot
- `pages/site/data/account.php` the order rule, the state in the shop, and Buy Again
- `pages/site/data/account-sample.php` the times of the demo orders and prescriptions
- `pages/site/data/check-in.php` the answer to a refill request
- `pages/site/data/product-state.php` the approved and on hold texts on the product card
- `pages/site/data/cart.php` the reason for a refusal, and taking a refused product out
- `pages/site/data/data.php` no dialog for a product that only needs a refill
- `pages/site/data/preview-states.php` the preview states
- `pages/site/account.php` the sold out text
- `pages/site/account-checkin.php` the approved and on hold results
- `pages/site/account-prescriptions.php` the button of an active prescription
- `pages/site/partials/account-page.php` the prescription in a care plan
- `pages/site/partials/product-buy.php` the buy column of the product page
- `pages/site/partials/product-card.php` the product card in the shop
- `pages/site/cart.php` the message in the cart
- `pages/site/checkout.php` the check before the details
- `pages/site/checkout-payment.php` the check before the order is placed

## Do not change

- `components/`, `styles/`, `scripts/`, `layouts/`, `src/`, the dashboard. No new CSS, script or package.
- Not Yet and Stopping (TASK-034).
- The questions of a check-in, the renewal and its 60 seconds, the free consultation, and the messages of the doctor.
- Everyday products, sets, swaps, Undo and the cart drawer.
- How long a recommendation lasts: one order.
- Texts, products, quantities and packs of the demo records.

## Acceptance criteria

1. In a new Live session, a logged-in client cannot order Finas Blue from the account, the prescriptions, the care plan, the shop, its page or a form sent by hand. Each place
   says to check in, and none says to start an assessment.
2. A Progress check-in without a problem, with "Yes, ask my doctor", says the request is with the doctor. After 60 seconds the card, the result page, the prescription and
   the product page let the client order one pack.
3. After that order, every place asks for a new check-in, and Left to order goes from 2 packs to 1. A second request, approval and order bring it to none, and then the
   prescription can be renewed.
4. A side effect, "worse", "stopped", and a problem from Report a Problem each block the order at once, before and after the doctor's answer, and also when the
   refill was approved. The answer says the request is on hold.
5. After such an answer, a new check-in without a problem can ask again, and is approved after 60 seconds. One that says "Not now" approves nothing.
6. A problem with the shampoo does not block an approved Finas Blue.
7. The first pack can be ordered without a refill request in the previews Care Plan Ready and Prescription Renewed, and in Live after renewing RX-1187. A second pack cannot.
8. A recommended product can still be ordered once, and then shows Already ordered. An assessment about Finas Blue that ends in a talk blocks its open approval.
9. With Finas Blue and the shampoo in the cart, a problem sent from another tab before Confirm Payment places no order. The cart opens with the shampoo and the reason. The
   same happens when the checkout or the cart is opened.
10. Confirm Payment sent twice makes one order. A cart with only everyday products checks out as before.
11. Buy Again on the delivered order with Finas Blue adds the other two products, and says why Finas Blue was left out.
12. Each state in part 7 opens in two clicks, or from its link, and shows what its description says. All older states still open. None changes the live session.
13. A sold out Finas Blue says Sold out in the shop. A guest still sees the assessment on every prescription product.
14. Log Out removes requests and approvals. The next client starts without an approval.
15. By keyboard, each new button and link works with visible focus. At 1440px and 390px there is no sideways scroll, overlap or missing image. No JavaScript error, and no
    PHP warning on 7.4 and 8.x.

## Checks

- The Developer runs `php -l` on each changed file, and a script outside the project that loads `pages/site/data/account.php` with a made-up session and prints the result
  of every row in part 1 and part 3. No network, no build.
- The master runs the 15 criteria on `http://localhost/acuan/public/`, on PHP 7.4 and 8.2. A script outside the project sets times and sessions, so nobody waits 60 seconds.
- Results are printed as text first. Then at most one half-size contact sheet per width, and full-size shots only of what failed or changed.
- The `code-reviewer` agent checks the diff against this spec.
- The owner judges the look from links in the chat. The task stays In Review until then.
- After the review, the master updates `flows/follow-ups.md`, `flows/rx-product.md`, `docs/design/PREVIEW-STATES.md`, `DECISIONS.md` and `HANDOFF.md`.

## Questions

None that block. Approving the spec also confirms these choices:

1. The first pack of a new or renewed prescription needs no refill approval. Every later pack does.
2. After the doctor says to stop, a new check-in without a problem is enough for the sample doctor to approve again. The mockup does not wait for the consultation to be done.
3. An approval has no end date. `flows/follow-ups.md` leaves this open for the clinic.
4. A client can ask for another pack while one is still on its way. In Live the newest demo order is always on its way, so blocking this would leave nothing to test.
5. A recommended product without a prescription still stops at one order. Its next pack needs a delivery and a prescription record, and Live has neither. That is a separate task.
6. For the same reason, the second pack of the renewed Finox Red waits for a delivery that never comes in Live.
