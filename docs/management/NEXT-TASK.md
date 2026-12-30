# Next task

- Task: TASK-021
- Title: Sample decision rule
- Prepared: 30 December 2026, checked against the code at commit a3668af

## Goal

When someone asks about a prescription (Rx) product, the pretend doctor's decision depends on their answers: the product is recommended,
another product fits better, or the doctor wants to talk first. The site keeps one answer that the account, shop and cart tasks can read.

## Current behavior

All in `pages/site/data/account.php`, unless another file is named.

- `save_assessment()` keeps the ID of the Rx product as `$_SESSION['assessment']['product']`, or `''` (`:355-371`). Nothing reads it after that.
- `assessment_decision()` looks at one answer only: `illness` in `health` gives `question`, anything else gives `plan` (`:440-450`). After a
  reply, `question` becomes `plan`. So a woman, or a man with a heart condition, who asks about Finox Pro gets a care plan.
- An `outcome` in the session wins over the rule. Only the previews set it (`pages/site/data/preview-states.php:246`), and their assessments
  have no `product` key.
- `assessment_status()` is `pending` for 60 seconds after sending, and again after a reply (`:456-468`). `assessment_outcome()` is `''` until
  the review is done (`:471-474`).
- `doctor_picks()` gives everyday products only, and only for the outcome `plan` (`:523-534`). The account shows them with Add to Cart
  (`pages/site/partials/account-page.php:169-189`), and an empty cart suggests them (`:541-548`).
- The outcome `advice` already works on every page: Doctor's advice on the account and the result page, with Message Us and Visit the
  Clinic (`pages/site/account-assessment.php:165-176`), and its own text in the empty cart (`pages/site/partials/cart-empty.php:8`).
  Today only the previews and one demo assessment reach it.
- `can_order()` allows an Rx product only with an active prescription (`:265-277`). Every client has the demo one for `RR-006`.

## Required change

Flow: `flows/rx-product.md`, "Mockup" and "States", and `flows/assessment.md`, "How it matches the Rx flow".

### 1. Which product the doctor approves

One function takes the answers and the ID of the product asked about, and gives the ID of the approved product, or `''`.

The answers fit when all of these are true. A missing answer does not fit.

- `sex` is only `male`.
- `changes` has at least one of `hairline`, `crown` and `overall`. Other changes may be there too.
- `health` is only `none`.

| Asked about | `finasteride` in `tried` | Approved |
| --- | --- | --- |
| Any Rx product, except the four below | Yes or no | The same product |
| `RR-012`, `RR-013`, `RR-016` or `RR-017` | Yes | The same product |
| `RR-012` Finox Pro, 30 Capsules | No | `RR-008` Finox Red, 30 Capsules |
| `RR-013` Finox Pro, 100 Capsules | No | `RR-009` Finox Red, 100 Capsules |
| `RR-016` Root Activator Pro Starter Kit | No | `RR-014` Root Activator Starter Kit |
| `RR-017` Root Activator Pro Deluxe Kit | No | `RR-015` Root Activator Deluxe Kit |
| Any Rx product, and the answers do not fit | Yes or no | None |

Keep the four pairs in one constant, next to the other sample constants at the top of the file.

### 2. The outcome

`assessment_decision()` decides in this order:

1. An `outcome` in the session wins, as today.
2. `illness` in `health` gives `question` until the client replies, as today, with or without a product.
3. With a product and no approved product: `advice`.
4. Anything else: `plan`, as today.

So after the reply to a question, a client who asked about a product gets `advice`, because an illness is a health condition. Without a
product they still get `plan`.

### 3. One answer for the next tasks

A new function, `rx_decision()`, gives `['state' => ..., 'product' => ...]` for the assessment sent in this session. `product` is a record of
`shop_products()`, or null.

| When | `state` | `product` |
| --- | --- | --- |
| No assessment, no product asked about, review not done, or outcome `closed` | `''` | null |
| Outcome `plan`, approved product is the one asked about | `recommended` | That product |
| Outcome `plan`, approved product is another one | `alternative` | The other product |
| Outcome `question` or `advice` | `talk` | null |

- An outcome `plan` that comes from the session, with no approved product, gives `''` and null.
- Read the product through `assessment_product()`, so an ID that is no longer an Rx product in the catalogue counts as no product.
- Stock does not change the decision. The shop shows Sold out by itself.
- No page calls `rx_decision()` yet. TASK-022, 023 and 024 do.

### 4. Comments

Correct the comments of the functions that change. Say that the rule is a sample and not medical advice.

## Allowed files

- `pages/site/data/account.php` the rule, the outcome and `rx_decision()`

## Do not change

- `doctor_picks()`. An Rx product must not be in it: the account and the empty cart would show an Add to Cart that the server refuses.
- `can_order()`, `account_prescriptions()` and the cart. A recommended product cannot be bought until TASK-024.
- Any page, text, or message of `SAMPLE_NOTES`. Showing the decision is TASK-022 and TASK-023.
- What is saved in the session, `REVIEW_SECONDS`, the 10 questions, the demo records and the preview states.
- An assessment without a product: same outcome and same picks as today.

## Acceptance criteria

1. A man with a receding hairline and None of these, who asks about `RR-006`, gets a care plan 60 seconds after sending. `rx_decision()` is
   `recommended` with `RR-006`. The same with only `crown`, and with only `overall`.
2. The same man without finasteride under tried gets `alternative`: `RR-012` gives `RR-008`, `RR-013` gives `RR-009`, `RR-016` gives `RR-014` and
   `RR-017` gives `RR-015`. With finasteride each of the four is `recommended` as itself.
3. The other 8 Rx products are `recommended` as themselves, with and without finasteride under tried.
4. With a product, each of these gives Doctor's advice on `/account`, on the result page and in the empty cart, no picks, and `talk`
   without a product: female; none of the three changes; any one of the 13 health conditions except `illness`; no answer to one of the
   three questions.
5. With a product and `illness`, the doctor asks a question and `rx_decision()` is `talk`. After the reply it is `''` for 60 seconds, then
   Doctor's advice and `talk`.
6. Without a product, every case of 4 gives a care plan with the same picks as before, `illness` gives a question and then a care plan, and
   `rx_decision()` is `''` and null.
7. In the first 60 seconds, without an assessment, and after Log Out, `rx_decision()` is `''` and null.
8. With `recommended` or `alternative`, the picks in the account and the empty cart are everyday products only, as before. `RR-012` sent to
   the cart by hand is still refused.
9. After Doctor's advice, Start New Assessment works, and the new answers and product give a new decision.
10. All preview states of the account, cart and assessment look as before.
11. No PHP warning on 7.4 and 8.x, also for an assessment saved before this change without a `product` key.

## Checks

- Developer: `php -l pages/site/data/account.php`. No build. No CSS or JavaScript changes.
- Master: 1, 4, 5, 8 and 9 on the local site, by sending answers. The values of `rx_decision()`, and the full tables of 1 to 7, with a script outside
  the project that fills the session, on PHP 7.4 and 8.x. For 10, compare the HTML of each state before and after.
- Code reviewer: the diff against this spec.
- Owner: opens the account after a talk decision, from links in the chat. No page has a new design.
- Master, after approval: update `flows/rx-product.md`, `flows/assessment.md` and the records in `docs/management/` and `docs/reviews/`.

## Questions

None. The flow does not spell out these points, so approving the spec approves them:

- Every answer in the health question except None of these counts as a health condition, also high stress and allergies.
- Patchy bald spots together with hairline, crown or overall thinning still fit, as the flow's table says.
- A client who asked about a product and replied about an illness gets advice, not a care plan.
