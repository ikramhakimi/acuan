# Next task

- Task: TASK-034
- Title: Next supply choices
- Prepared: 31 December 2026, checked against commit 2bad2de

No core change is needed, so nothing goes to `main` first. Flow: `flows/follow-ups.md`, "The next supply".

## Goal

When a product runs low, the client says what comes next: Order Refill, Not Yet with a date, or Stopping. The account follows that choice
until the date comes, or until they order again.

## Current behavior

- `product_state()` (`pages/site/data/product-state.php`) already reads the outcomes `later` (with `due_at`) and `stopped`. Nothing on the
  site sets them. Only the preview `follow-stopped` does.
- A script set `later` in Live, 14 days ahead. The product said "We’ll message you on 14 January", but it stayed `upcoming`, What’s Next still
  said that the shampoo runs out, and `account.php:55` still picks it for the refill panel. That filter leaves out only `doctor`, `answered` and `stopped`.
- A script set `stopped` on an approved refill of `RR-006`. `can_order()` still said yes, so the shop and cart would sell it.
- The refill panel has only Order Refill. A row in Your Products has one next step and Report a Problem.
- `REFILL_DAYS` (10) is in `pages/site/partials/account-page.php:30`, where the data files cannot use it alone.
- In Live, `RR-001` has 7 days left and can be chosen. `RR-006` has a new pack on its way, so the prescription choices show only in previews.

## Required change

### 1. The rules, in a new `pages/site/data/next-supply.php`

Loaded by `account.php`. Move `REFILL_DAYS` here.

A product has the choices when all of these are true for its item of `account_products(true)`:

- `state` is `delivered`, so no new pack is ordered or on its way
- `days_left` is not null, and is `REFILL_DAYS` or less
- the key of its follow-up is `upcoming`, `due`, `retry`, `closed`, `done`, `approved`, `later` or `stopped`

So there are none while a doctor reads a check-in or a refill request, after advice about a problem, or when a prescription needs a renewal.

Saving a choice changes `$_SESSION['follow_ups'][follow_up_key($order)][product]` of `delivered_order()`. Keep its other fields, above all
`refill_requested_at`.

| Choice | Saves |
| --- | --- |
| Not Yet | `outcome` `later`, and `due_at`: noon at the clinic on the chosen date. `consultation_at()` gives that time |
| Stopping | `outcome` `stopped`, and `stopped_at`: now |

Dates to choose: 7, 14 and 30 days from today at the clinic. The value is the date itself, as `2027-01-07`. A date that is not in today’s
list is an error, also when it comes from a page opened yesterday.

### 2. What follows from a choice

- **Not Yet, before the date:** `product_state()` returns the key `later` and its `due_at`. The label stays Follow-up soon. Text: "We’ll ask you
  again on 14 January. You can order or check in before then." The action stays `check_in`.
- **Not Yet, from the date on:** Follow-up today, as now. The product can be in the refill panel again.
- **Refill panel:** leaves out `later` too. The next low product takes its place, or the panel is gone.
- **What’s Next:** an event with that product is left out while it is `later` or `stopped`. `later` adds one on its date: "We ask about Volumizing
  Shampoo again", with "We’ll message you to see if you need the next pack." Use `product_base_name()`.
- **Stopping:** the existing Stopped state. Its row shows no supply bar. The general note of the doctor says to keep going, so it is hidden
  while any product is stopped, like after a check-in.
- **Stopping a prescription product** ends every permission to order it that came before, also when it is in the cart. Add `stopped_at` to
  `product_problem_times()` in `refill.php`. `rx_refill_status()` then gives `check_in` without more changes, and the cart refuses the product as today.
- **Changing their mind:** both choices can be changed on the same page. An order or a check-in also takes over, as today. A new check-in without
  a problem can be approved again. `stopped_at` stays, so a later Not Yet does not bring an old approval back.

### 3. The page `/account/refill?product=rr-001`

New `pages/site/account-refill.php`, layout `site`, built like `account-consultation.php`: `account_or_login()`, `account_page()` with current
`account`, Back to Overview, `page_section_card()`, and `head_noindex`. Title "Refill Options". Text: the product name and how many days are left.

Three cards, in this order:

| Card | Content |
| --- | --- |
| Order Refill | The product with its price. `can_order()`: the button Order Refill, with `account_cart_form()`. Sold out: "This product is sold out right now." A prescription product that needs a step first: its text in `REFILL_TEXTS`, and `rx_refill_button()` |
| Not Yet | "Pick a date, and we’ll ask you again." Radio group: In 1 Week, In 2 Weeks and In 1 Month, each with its day and date as description. Button Save Date. After an earlier choice: the current date in the text, selected when it is in the list |
| Stopping | "We won’t ask about {product} again. You can come back at any time." For a prescription product also: "To order it again, you need a new check-in." Then "Is something wrong? Report a Problem", which links to `check_in_url($id, 'concern')`. Button Stop This Product. Once stopped: the status Stopped, and no button |

- Two forms post to the page itself, with `choice` as `later` or `stop`. Start with `require_same_origin()`.
- No date, or a wrong one: "Choose a date." with the `form` and `radio` components, like the consultation form. Nothing is saved.
- Saved: redirect to `/account`, with one toast there, once, like the one after a reply to the doctor: "We’ll ask you about Volumizing Shampoo again on 14 January." or "You stopped Volumizing
  Shampoo. We won’t ask about it again." `log_out()` removes the message.
- A post for a product without the choices, or with another `choice`, saves nothing and redirects to the page.
- No product, an unknown one, or one without the choices: "Nothing to Choose Yet", one sentence, and Go to Your Account.

### 4. Ways to the page

- Refill panel: a secondary button Refill Options under Order Refill. Order Refill stays one click.
- Your Products: a link Refill Options beside Report a Problem, or alone, on every product with the choices.
- Both have the product name in their accessible name, and use `preview_account_url()`.

### 5. Preview states

| Key | Name | Where |
| --- | --- | --- |
| `supply-later` | Not Yet, Date Chosen | Client journey, Profile, Refill Options. `RR-001`, 14 days ahead |
| `supply-stopped` | Product Stopped | Client journey, Profile, Refill Options. `RR-001` |
| `new` | Nothing to Choose | Refill Options |
| `refill` | Everyday Product | Refill Options, `RR-001` |
| `refill-rx` | Prescription, Check In First | Refill Options, `RR-006`, client `refill` |
| `checkin-approved` | Prescription, Refill Approved | Refill Options, `RR-006` |
| `refill-errors` | No Date Chosen | Refill Options, client `refill` |

- `supply-later` and `supply-stopped` use the records of `refill`, with 7 days left and its event. Put them in the group Follow-up.
- A `product` in the address comes before the one of the state, so links from the account open the right product. `preview_url()` removes it when
  another state is chosen, as for `/account/checkin`.
- `preview_session()` has no general rule for `account`. Add what `refill-rx` and `refill-errors` need.

## Decisions to approve with this spec

The flow does not say these:

1. The choices show from 10 days left, the same limit as the refill panel.
2. Not Yet offers 1 week, 2 weeks or 1 month, not a free date.
3. Stopping a prescription product also ends an approval that was not used. Ordering it again needs a new check-in.
4. Stopping has no extra confirmation, because the client can change it on the same page.

## Allowed files

- `pages/site/data/next-supply.php` new, the rules
- `pages/site/account-refill.php` new, the page
- `src/routes.php` the route
- `pages/site/account.php` links, refill panel, supply bar, doctor’s note and message
- `pages/site/data/account.php` loads the rules, What’s Next and log out
- `pages/site/data/product-state.php` the state `later`
- `pages/site/data/refill.php` a stop ends the permission
- `pages/site/partials/account-page.php` `REFILL_DAYS` moves out
- `pages/site/data/preview-states.php` the new states
- `pages/site/data/preview.php` the product in the address
- `flows/follow-ups.md` rules and the Files table

## Do not change

- The reply to the doctor’s question on `/account`. It posts to the same page and has its own message.
- Check-in, renewal, consultation, and how a refill is requested and approved.
- Checkout and the cart. They already ask `can_order()`.
- The preview `follow-stopped`, and the texts and order of `FOLLOW_UP_OUTCOMES`.
- Components, tokens and scripts. The page needs no JavaScript of its own. Use Tailwind classes that the account pages already use.
- `docs/`. The master updates it.

## Acceptance criteria

1. In Live, Volumizing Shampoo has Refill Options in the refill panel and in its row. Root Activator, with 37 days left, has none.
2. Refill Options opens the page with three cards for that product. Order Refill puts one in the cart.
3. Not Yet with 2 weeks returns to `/account` with the message. The row says Follow-up soon with that date, and the panel no longer shows the shampoo.
4. What’s Next then shows the chosen date for the shampoo, and no longer that it runs out.
5. When the chosen date is today, the row says Follow-up today, and the panel shows the shampoo again.
6. Not Yet without a date, or with one that is not in the list, shows "Choose a date." and saves nothing.
7. Stopping returns to `/account` with the message. The row says Stopped, without a supply bar. The panel and What’s Next leave the shampoo out.
8. After either choice, Refill Options still opens, and the client can choose the other one or order.
9. After an order of the shampoo, its row shows the state of the new order, and it has no choices.
10. `RR-006` with 7 days left and no approval shows Check In in place of Order Refill. With an approval it shows Order Refill.
11. After Stopping an approved `RR-006`, `can_order()` is false in the shop and cart. After a new check-in with an approved request it is true.
12. Not Yet on an approved `RR-006` keeps the approval, and it can still be ordered.
13. A product with its doctor, with advice about a problem, or with a new pack on its way has no choices. A direct post for it saves nothing.
14. A guest goes to log in. An unknown product shows "Nothing to Choose Yet". A post from another site gets 403.
15. All preview states above open the state they name, and their links keep the same client and product.
16. No PHP warning on 7.4 and 8.2, and no JavaScript error or sideways scroll at 1440px and 390px. Every control works with the keyboard and has visible focus.

## Checks

Developer, without network or browser:

- `php -l` on each changed PHP file, with `/Applications/MAMP/bin/php/php7.4.33/bin/php` and `/Applications/MAMP/bin/php/php8.2.0/bin/php`
- A script outside the repository that loads `pages/site/partials/account-page.php` with a session in memory, for criteria 3 to 5, 7 and 9 to 13

Master, in the browser on the local site: every criterion, at 1440px and 390px, with keyboard and focus. Then the code review. The owner judges the UI.

No build is needed when only existing classes are used. If a new one is needed, name it in the report.

## Questions

None
