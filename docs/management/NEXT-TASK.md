# Next task

- Task: TASK-022
- Title: Show the decision in the account
- Prepared: 30 December 2026, checked against the code at commit 8ec9785

## Goal

A client who asked about a prescription (Rx) product sees the doctor's answer about that product in their account: it is recommended,
another product fits better, or the doctor wants to talk first. Each answer comes with the next step.

## Current behavior

- `rx_decision()` gives `['state' => ..., 'product' => ...]` for the assessment of this session (`pages/site/data/account.php:511-538`). No page
  calls it. `$_SESSION['assessment']['product']` holds the ID of the product asked about.
- `account_assessments()` builds the record of the session's own assessment, then adds the demo ones (`pages/site/data/account.php:545-583`).
  The doctor's message comes from `SAMPLE_NOTES` and never names a product (`:19-24`, `:572`).
- `/account` shows Your Assessment as the last card, with one line of text and See Assessment, which opens the list
  (`pages/site/account.php:34-40`, `:169-186`). A question has its own card at the top (`:91-111`).
- The result page shows From Your Doctor, then Products for You with the everyday picks (`pages/site/account-assessment.php:156-163`). Doctor's
  advice also has Talk to Us, with Message Us and Visit the Clinic (`:165-176`).
- The list at `/account/assessments` shows the picks too (`pages/site/account-assessments.php:22-24`).
- `account_assessment_picks()` prints the picks, and a prescription product last (`pages/site/partials/account-page.php:169-220`). It reads
  `$product['size']`. The four Rx kits, `RR-014` to `RR-017`, have no `size` key.
- All four kits contain `RR-001` and `RR-002`, which are also everyday picks.
- `can_order()` allows an Rx product only with an active prescription. In Live every client has the demo one for `RR-006`, so `RR-006` can be
  ordered now, and the other 11 cannot until TASK-024.
- The previews set an `outcome` and no `product`, so no preview shows a decision (`pages/site/data/preview-states.php:239-247`).

## Required change

Flow: `flows/rx-product.md`, "The doctor's decision" and "States".

### 1. The record

In `account_assessments()`, every record gets two more keys:

- `rx`: the result of `rx_decision()` for the session's own assessment. For a demo record: `['state' => '', 'product' => null]`.
- `requested`: the product asked about, from `assessment_product()`, or null. For a demo record: null.

When `rx` has the state `recommended` or `alternative` and its product is a kit, leave the products inside the kit (`items`) out of
`picks` in this record. Do this in `account_assessments()`, not in `doctor_picks()`.

### 2. The doctor's message

With an Rx decision and the outcome `plan` or `advice`, `note` is one of these. Otherwise it stays as today. Keep the texts in one constant
next to `SAMPLE_NOTES`. Names come from `product_base_name()`: `{asked}` is the product asked about and `{product}` the one the doctor chose.

| State | Message |
| --- | --- |
| `recommended` | I read your answers, and {product} suits what you told me. Read about the side effects before you start, and message us if anything feels wrong. |
| `alternative` | You asked about {asked}. You haven’t tried finasteride before, so I’d start with {product} instead. Read about the side effects before you start, and message us if anything feels wrong. |
| `talk`, outcome `advice` | Thank you for your answers. I’d like to ask you more before I can say if {asked} is right for you. Message us, or come and see us at the clinic. |

### 3. The product row

One function in `account-page.php` prints the Rx product of a record as a row, with `account_product_row()`. The two pages and the list below use it.

- Text: size, price and the word prescription, as the prescription row does now: "30 capsules, RM 150.00, prescription". A kit has "Set"
  in place of the size.
- Below: "The product you asked about." for `recommended`, or "Our doctor chose this instead of {asked}." for `alternative`.
- On the right, when `can_order()` is true: Add to Cart, with `account_cart_form()` as on the other rows. Otherwise a secondary button
  View Product to the product page. Both have an `aria-label` that starts with the visible label and names the product.
- No dosage: there is no prescription record for it yet.

### 4. Account home, `/account`

With the state `recommended` or `alternative`, or with `talk` and the outcome `advice`, a card replaces Your Assessment. It is the
first card of the page, above the question card. Its ID stays `assessment`, and it has the status of `ASSESSMENT_STATUSES` beside the title.

| State | Title | Text | Content |
| --- | --- | --- | --- |
| `recommended` | Your Doctor Recommends {product} | You asked about it, and it suits what you told us. | The product row, then See Care Plan |
| `alternative` | Your Doctor Chose {product} | You asked about {asked}. Our doctor thinks this fits you better. | The product row, then See Care Plan |
| `talk` | Your Doctor Wants to Talk First | You asked about {asked}. Our doctor would like to ask you more. | Message Us, and See Advice as a secondary button |

- See Care Plan is a primary button. It and See Advice open the result page of this assessment, through `preview_account_url()`.
- Message Us opens WhatsApp in a new tab, with the same `aria-label` as the other Message Us buttons. The message:
  "Hi, I have a question about my assessment {number} and {asked}."
- In every other case the page stays as it is: no product asked about, with the doctor, a question, closed, or no assessment.

### 5. Result page and list

- Products for You shows the picks, then the Rx product row last. It also shows when the picks are empty and there is an Rx product.
- The list at `/account/assessments` shows the same rows for the same record.
- On Doctor's advice, the WhatsApp message of Message Us also names the product asked about, as in 4. Without a product it stays as today.

### 6. Previews

Add three states to Client journey, right after Doctor's Advice. They show on every page of that group, also Profile.

| Key | Name | Description | Asked about | Answers |
| --- | --- | --- | --- | --- |
| `rx-recommended` | Rx Recommended | The product they asked about | `RR-012` | Those of A-1042 |
| `rx-alternative` | Another Rx Fits Better | Finox Red instead of Finox Pro | `RR-012` | Those of A-1042, with `tried` as `['shampoo']` |
| `rx-talk` | Rx Needs a Talk | Doctor's advice, no products | `RR-012` | Those of A-1042, with `health` as `['pressure']` |

Number A-1042, sent one day ago, with a `product` and without an `outcome`, so `rx_decision()` decides as in Live. No prescriptions or orders.

## Allowed files

- `pages/site/data/account.php` the record and the messages
- `pages/site/partials/account-page.php` the product row, and the picks
- `pages/site/account.php` the card
- `pages/site/account-assessment.php` the result page
- `pages/site/account-assessments.php` the list
- `pages/site/data/preview-states.php` the three states

## Do not change

- `rx_decision()`, `approved_rx_id()`, `assessment_decision()`, `doctor_picks()`, `can_order()` and the cart. Buying is TASK-024.
- The shop, product page and modal. They are TASK-023.
- The prescriptions page and the demo records. A decision creates no prescription record.
- The rows of a care plan with a prescription, such as A-1042: same order, dosage and buttons.
- No new CSS or JavaScript, and no CSS build. Use only classes that the account pages already use.

## Acceptance criteria

1. `/account?state=rx-recommended`: the first card says Your Doctor Recommends Finox Pro, with the Finox Pro row, View Product and See Care Plan.
   Your Assessment does not show a second time.
2. `/account?state=rx-alternative`: the first card says Your Doctor Chose Finox Red, names Finox Pro in the text, and has the Finox Red row.
3. `/account?state=rx-talk`: the first card says Your Doctor Wants to Talk First and names Finox Pro. Message Us opens WhatsApp with the
   assessment number and the product, and See Advice opens the result page. No product row.
4. See Care Plan opens the result page in the same state. The message is the one from the table in 2, and Products for You ends with the Rx
   product. The list at `/account/assessments` shows the same message and rows.
5. In Live, the same three answers sent through the assessment give the same three results 60 seconds after sending. Before that, the
   account says that the doctor is reading the answers, without a decision.
6. In Live, a client who asks about `RR-006` and gets it sees Add to Cart on the card, and it puts Finas Blue in the cart. For `RR-012` they see
   View Product, which opens `/product?id=RR-012`.
7. With a kit, such as `RR-014`, the row says "Set", there is no PHP warning, and `RR-001` and `RR-002` are not listed as separate picks.
   The empty cart still suggests them.
8. With a product and a recent illness, the question card shows as today. After the reply and 60 seconds, the card of criterion 3 shows.
9. Without a product, the care plan, advice, question and closed states look as before. So do all the older preview states and the demo records.
10. Product names, messages and links are escaped. The accessible names of Add to Cart and View Product include the product.
11. Nothing overflows or overlaps at 1440px and 390px, also with the longest name, Root Activator Pro Starter Kit. All controls work with the
    keyboard and show focus.
12. No PHP warning on 7.4 and 8.x, also for an assessment without a `product` key.

## Checks

- Developer: `php -l` on each changed file.
- Master: 1 to 8, 10 and 11 on the local site, with screenshots at 1440px and 390px. For 9, compare the HTML of every older preview state before
  and after, leaving out the preview menu, which gets three more items. For 12, load the pages on PHP 7.4 and 8.x.
- Code reviewer: the diff against this spec. An agent that did not write the code.
- Owner: judges the UI, from links in the chat.
- Master, after approval: update `flows/rx-product.md`, `docs/design/PREVIEW-STATES.md` and the records in `docs/management/` and `docs/reviews/`.

## Questions

None. The flow does not spell out these points, so approving the spec approves them:

- The decision is the first card on `/account`, above the demo question that every client sees.
- Until TASK-024, 11 of the 12 Rx products show View Product in place of Add to Cart. Until TASK-023, that page still says See If I'm Eligible.
- When the doctor chooses a kit, the products inside it are not also listed one by one.
- The doctor's messages above are sample copy.
