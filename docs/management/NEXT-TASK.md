# Next task

- Task: TASK-024
- Title: Allow the recommended Rx product in the cart
- Prepared: 30 December 2026, checked against the code at commit 2da6298

## Goal

After the doctor recommends a prescription (Rx) product, the client can put that product in the cart from the account, the shop or its own
page, and order it. One pack. Any other Rx product stays closed.

## Current behavior

- `can_order()` allows an Rx product only with an active prescription (`pages/site/data/account.php:283-296`). In Live every client has the demo
  one for `RR-006`, so the other 11 Rx products are refused, also after a recommendation.
- Everything that sells reads `can_order()`: `cart_change()` and `cart_lines()` (`pages/site/data/cart.php:87`, `:248`), the row on the account
  (`pages/site/partials/account-page.php:173`), the card (`pages/site/partials/product-card.php:13-15`) and the product page
  (`pages/site/product.php:31-33`). Checkout, payment and `place_order()` read `cart_lines()`, so they check it again.
- `cart_limit()` already holds an Rx product at one pack in the cart (`pages/site/data/cart.php:74-77`, `:262-264`).
- Without an order right, the row and the card say View Product, and the product page says "Our doctor says this product suits you." with See
  Care Plan (`pages/site/partials/product-buy.php:94-109`).
- `rx_decision()` returns the product for `recommended` and `alternative`, only after the review (`account.php:522-549`).
- `session_orders()` returns the orders of this client, each with `at` (time) and `lines` (`account.php:147-155`, `:698-718`).
  `$_SESSION['assessment']['sent_at']` is the time the answers were sent.
- `log_out()` removes Rx products and the assessment. A new assessment replaces the old one, so an Rx product of the old decision drops out of
  `cart_lines()` by itself.
- A preview key that starts with `rx-` builds a client who asked about `RR-012` (`pages/site/data/preview-states.php:257-289`).

## Required change

Flow: `flows/rx-product.md`, "Buying after a recommendation". `flows/client-journey.md` says a refill of an Rx product needs a check-in and a
doctor's approval, so one recommendation covers one order.

### 1. The rule

In `account.php`:

- `rx_ordered(array $product): bool`: true when a client who is logged in has an order in `session_orders()` with this product, made at or after
  `sent_at` of the current assessment. False without an assessment.
- `can_order()` for an Rx product: in stock, the client is logged in, and one of these is true:
  1. There is an active prescription for it, as today.
  2. It is the product of `rx_decision()`, and `rx_ordered()` is false.

The buttons on the account, the card and the product page then become Add to Cart without another change. Do not repeat the rule in them.

### 2. After the order

With the product of `rx_decision()`, when `can_order()` is false and `rx_ordered()` is true:

| Place | Shows |
| --- | --- |
| Row on `/account`, the result page and the list | The text "Already ordered", as the everyday picks do, in place of the button |
| Card in the shop | As today: Recommended for You and View Product |
| Product page | Status Recommended for You. "You have ordered your pack. Your doctor checks in with you before the next one." See Care Plan |

The message of `cart_change()` for this product is "You have already ordered this product. Your doctor checks in with you before the next pack."
For every other refused Rx product it stays as today.

### 3. Preview

Add `rx-ordered`, Rx Ordered, "The recommended pack is paid", right after `rx-recommended` in Client journey, Shop and Product. It is the client of
`rx-recommended`, with number A-1042, plus one order of today with one `RR-012`, in the shape that `place_order()` stores and with the client's
`account_id`. On `/product` it opens `RR-012`. The older states keep their order.

## Allowed files

- `pages/site/data/account.php` the rule
- `pages/site/data/cart.php` the message
- `pages/site/partials/account-page.php` Already ordered in the row
- `pages/site/partials/product-buy.php` the text after the order
- `pages/site/data/preview-states.php` the new state

## Do not change

- `rx_decision()`, `approved_rx_id()`, `rx_state()`, `doctor_picks()`, `cart_limit()` and `log_out()`.
- The prescriptions page, the demo records and how packs of a prescription are counted. A decision or an order creates no prescription record.
- Asking for a log in at checkout. That is TASK-026. Refills after a check-in are TASK-035.
- Everyday products and sets. The dialog. The core components.
- No new CSS or JavaScript. PHP 7.4: no PHP 8 syntax.

## Acceptance criteria

1. In Live, a client who asks about `RR-012` and gets it can press Add to Cart on `/account`, on the result page, on the list, on the card and on
   the product page. Each puts one Finox Pro, 30 Capsules in the cart.
2. The same client can go through checkout and payment to the confirmation, and the order shows on `/account` and `/account/orders`.
3. A client who asks about `RR-012` and gets Finox Red can add `RR-008`. `RR-012` sent by hand is refused.
4. With a kit, such as `RR-016`, the kit can be added. `RR-012` inside it, sent by hand on its own, is refused.
5. Sent by hand, an Rx product is refused for a guest, before the 60 seconds are over, while the doctor has a question, and after a talk. The
   exception is `RR-006`, with its demo prescription, for a logged-in client.
6. A second pack is refused with "You can order one pack of a prescription product at a time.", with add and with update.
7. After the order, the account says Already ordered, the product page says "You have ordered your pack.", and the product sent by hand is
   refused with the new message. `RR-006` can still be ordered while its prescription has packs left.
8. With the product in the cart, Log Out removes it. After a new assessment is sent, the product of the old decision is no longer in the cart or
   the checkout.
9. `?state=rx-recommended` and `?state=rx-alternative`: Add to Cart for the chosen product on `/account`, `/shop` and `/product`, with the sticky bar
   on its product page. `RR-008` in the second.
10. `?state=rx-ordered` on `/account`, `/account/orders`, `/shop` and `/product?id=RR-012` shows the texts of section 2 and the order.
11. The other preview states, the everyday products and the guest pages are as before.
12. Nothing overflows or overlaps at 1440px and 390px. The new controls work with the keyboard. No PHP warning on 7.4 and 8.x.

## Checks

- Developer: `php -l` on each changed file.
- Master: 1 to 12 on the local site. Live with `curl` sessions, the buttons and the checkout once in Chrome, screenshots at 1440px and 390px. For 11,
  compare the HTML before and after, leaving out the preview menu. Save the pages before the run. For 12, load the pages on PHP 7.4 and 8.x.
- Build: none. No JavaScript or new class.
- Code reviewer: the diff against this spec. An agent that did not write the code.
- Owner: judges the UI, from links in the chat.
- Master, after approval: update `flows/rx-product.md`, the rule about Rx products in `flows/cart-drawer.md`, `docs/design/PREVIEW-STATES.md` and the
  records in `docs/management/` and `docs/reviews/`.

## Questions

None. The flow does not spell out these points, so approving the spec approves them:

- One recommendation covers one order of one pack. The next pack waits for the check-in and approval of TASK-035, or a new assessment.
- For `RR-006`, the demo prescription still decides in Live. A client can order it from Prescriptions also after a talk about it.
- The empty cart keeps suggesting everyday products only, not the recommended Rx product.
