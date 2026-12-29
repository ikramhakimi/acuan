# Next task

- Task: TASK-008
- Title: Product state helper
- Prepared: 29 December 2026, at commit fcd1cb8

## Goal

One function says where each ordered product is, from Order placed to the follow-up, and what the client can do next. The demo
controls (TASK-009) and the follow-up states on the page (TASK-031) will use it. The pages look the same after this task.

## Current behavior

- `account_products()` in `pages/site/data/account.php:153` lists each product once, from its latest order. Its `state` is only
  `ordered`, `shipped` or `delivered`.
- The labels are written twice: `pages/site/account.php:72` and `$order_states` in `pages/site/account-orders.php`.
- An order has no delivery date as a time. The sample has only text, such as "Delivered 6 December", in `account-sample.php`.
- Nothing stores the result of a follow-up.

## Required change

1. Add `product_state(array $order, string $product_id, ?int $now = null): array` in the new file. `$now` defaults to `time()`, so
   each date can be checked. It returns `key`, `label`, `variant` (of the `status` component), `text` and `action`.
2. Use these states. The labels come from the States table in `flows/client-journey.md`:

   | key | When | label | action |
   | --- | --- | --- | --- |
   | `ordered` | Order state `ordered` | Order placed | `none` |
   | `shipped` | Order state `shipped` | On its way | `none` |
   | `upcoming` | Delivered, and the contact day is later than today | Follow-up soon | `none` |
   | `due` | Delivered, and the contact day is today or has passed | Follow-up today | `check_in` |
   | `retry` | Outcome `retry` | Waiting for your reply | `check_in` |
   | `doctor` | Outcome `doctor` | With your doctor | `none` |
   | `done` | Outcome `done` | Follow-up done | `refill`, or `check_in` for a prescription product |
   | `closed` | Outcome `closed` | Follow-up closed | `check_in` |
   | `stopped` | Outcome `stopped` | Stopped | `whatsapp` |
   | `renew` | Outcome `renew` | Renew your prescription | `renew` |

3. `action` is a key, not a link, because the check-in and renewal pages do not exist yet.
4. `text` is one sentence for the client. It gives the next step, or says when they will hear from the clinic. `upcoming` names the
   contact date. Never show an attempt count, an internal note or the words "No Reply".
5. The contact day is 23 days after delivery, as a constant. An order may set its own `follow_up_days`. Compare calendar days in the
   clinic's time zone, with `clinic_date()`.
6. Read outcomes from `$_SESSION['follow_ups'][order number][product ID]`, as `['outcome' => 'done', 'due_at' => null]`. With a
   `due_at` time and the outcome `later` (Not Yet), that day replaces the contact day. Ignore an unknown outcome, and any outcome of
   an order that is not delivered. This task only reads them. TASK-009 writes them.
7. Add `delivered_at` as a time to the delivered sample orders. Give the order of 25 days ago `follow_up_days` of 26, so its contact
   day is the "Dr Rujhan checks in" date already on the overview, 3 days from today.
8. Add the result to each item of `account_products()` as `follow_up`. Keep the existing keys and values.
9. Take the Order placed and On its way labels and variants on the overview and the orders page from the same place. The orders page
   keeps Delivered for a whole order.
10. `log_out()` also removes `$_SESSION['follow_ups']`.

## Allowed files

- `pages/site/data/product-state.php` new, the states and the function
- `pages/site/data/account.php` load it, `account_products()` and `log_out()`
- `pages/site/data/account-sample.php` delivery times
- `pages/site/account.php` labels only
- `pages/site/account-orders.php` labels only

## Do not change

- What the pages show: text, order, cards, demo records and the empty messages below them
- The refill panel, `account_events()`, the cart and the prescription rules
- Components, tokens, routes, CSS and JS

## Acceptance criteria

1. Each of the ten states can be returned, with the label and action of the table.
2. 22 days after delivery is Follow-up soon, 23 days is Follow-up today, and 40 days without an outcome is still Follow-up today.
   The day changes at midnight in Malaysia, not in UTC.
3. An everyday product with outcome `done` gives `refill`. A prescription product gives `check_in`.
4. Outcome `later` with a date in 10 days gives Follow-up soon with that date. On that day it gives Follow-up today.
5. An unknown outcome, or an outcome on an order on its way, changes nothing and gives no PHP notice.
6. For the demo records, Finas Blue and Styling Powder are On its way. Volumizing Shampoo and Root Activator are Follow-up soon, with
   the same date as "Dr Rujhan checks in".
7. After Log Out, no outcome is left in the session.
8. The overview and orders pages show the same as before, for the sample client and for a new client, at 1440px and 390px.

## Checks

- Codex: `/Applications/MAMP/bin/php/php7.4.33/bin/php -l` on each changed file, and a short script with `php -r` or in the system's
  temporary folder that covers criteria 1 to 5. Leave no test file in the project.
- Master: criteria 1 to 7 again with a separate script, and the text and screenshots of both pages before and after for criterion 8.
- Code reviewer: the diff against this spec.

## Questions

None.
