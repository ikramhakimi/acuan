# Next task

- Task: TASK-011
- Title: Account home with product cards
- Prepared: 29 December 2026, at commit d5b2fbb

Approved by the owner on 29 December 2026, with effort high.

## Goal

A client opens the account and sees each product they ordered, how far it is, and the one thing to do next.

## Current behavior

- `pages/site/account.php` shows the assessment, the doctor's picks and one latest order, as a plain list of lines. It does not
  use the page shell.
- An order never moves past "placed". `place_order()` in `pages/site/data/account.php` keeps one order in the session.
- Google and Apple log in a sample person, Aina Rahman, `aina.rahman@example.com`.

## Required change

- Rebuild the page with `page_shell()`: a header with the client's name and Log Out, the product cards as content, and the
  assessment in the side panel.
- One card per product: photo, name, order number, a status, a tracker with Ordered, Delivery, Follow-up and Refill, one line
  that says what happens next, and at most one main button.
- Four states now, with the words of the States table in `flows/client-journey.md`: Order placed, On its way, Follow-up soon
  and Follow-up done. TASK-031 adds the rest.
- Follow-up done, for an everyday product, has Order Refill. It adds the product to the cart like the shop does.
- The sample person has three everyday products from sample data: one On its way, one Follow-up soon and one Follow-up done.
  Dates are counted from today, so they never look old.
- Any other client sees only the order they placed in this session, as Order placed.
- No orders yet: one short message and a button to the shop.
- The assessment keeps its three states, the doctor's picks and the answers.

## Allowed files

- `pages/site/account.php` the page
- `pages/site/data/account.php` reads the products of an account
- `pages/site/data/account-orders.php` new, the sample orders
- `pages/site/partials/account-product.php` new, one product card

## Do not change

- Components, tokens, the page shell, the cart and the checkout
- Log Out: it still clears the account, assessment, order and checkout, and keeps the cart
- No links to pages that do not exist yet, such as order details

## Acceptance criteria

1. After Google on `/login`, `/account` shows three product cards, each in a different state, with the right tracker step and
   one line about what happens next.
2. Order Refill puts that product in the cart.
3. A client who logs in with another email and has no order sees the empty message with a button to the shop.
4. After a checkout, that client sees one card per product in the order, as Order placed.
5. The assessment shows correctly when there is none, when it is with the doctor and when it is reviewed.
6. The tracker makes sense without color, and a screen reader can tell the current step.
7. At 1440px and 390px nothing overflows, and the page looks like it belongs with the cart and treatment pages.

## Checks

- Codex: `/Applications/MAMP/bin/php/php7.4.33/bin/php -l` on each changed PHP file.
- Master: walk through criteria 1 to 5 on the local site, screenshots of each state at 1440px and 390px, keyboard and focus.

## Questions

None. The sample products show only for the sample person, so a new client still sees an honest empty account.
