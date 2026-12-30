# Next task

- Task: TASK-023
- Title: Show the decision in the shop
- Prepared: 30 December 2026, checked against the code at commit 5858e4c

## Goal

A client who sent an assessment sees where they stand on every prescription (Rx) product in the shop: with the doctor, recommended, or
talk to the doctor first. The shop stops asking them to start an assessment that they have already sent.

## Current behavior

- Every Rx card shows Start Assessment, also when sold out or after a decision (`pages/site/partials/product-card.php:30-43`). Photo, name and
  button open the dialog through `js-rx-open`.
- The product page shows See If I'm Eligible for every Rx product (`pages/site/partials/product-buy.php:126-136`), because `$can_buy` is
  `can_add_to_cart()`, which is false for all of them (`pages/site/product.php:30`). `RR-006` can be ordered from the account with the demo
  prescription, but not from its own page.
- "Two Ways to Start" on the page of a single Rx product also says See If I'm Eligible, in every state except when `can_order()` is true
  (`pages/site/data/sets.php:57-59`, `pages/site/partials/set-steps.php:89-97`). Its link leaves out the product.
- One dialog serves every Rx product of a page (`layouts/partials/site/rx-dialog.php`). `rx-dialog.js` fills it from the `data-rx-*` attributes
  of `rx_attributes()` (`pages/site/data/data.php:88-102`). It has one version: steps, gains, reasons, products without Rx, See If I'm Eligible.
- `refresh_assessment_links()` changes the text of every `.js-assessment-start` to Continue Assessment when the browser has saved answers
  (`pages/site/partials/assessment.js:46-54`).
- `rx_decision()`, `assessment_status()`, `can_order()` and `assessment_product()` are in `pages/site/data/account.php`. `rx_decision()` also
  returns `talk` while the doctor's question is open. While an assessment is pending or has a question, no new one can be sent.
- `shop.php` loads only `data/data.php` and does not call `cart_start()`, so it has no session while the cards print. `product.php` has both.
- `product-card.php` is also used on the home pages, which load only `data/data.php`. They show no Rx product today.
- `/shop` has the General previews, and `/product` also has `in-stock`, `sold-out` and `rx` (`pages/site/data/preview-states.php:82-112`). A state
  key that starts with `rx-` already builds the session of `RR-012` (`:241-272`).

## Required change

Flow: `flows/rx-product.md`, "States".

### 1. One function for the state

`rx_state(array $product): string` in `account.php`, for an Rx product. The first match wins:

| Order | State | When |
| --- | --- | --- |
| 1 | `sold_out` | No stock |
| 2 | `recommended` | It is the product of `rx_decision()` |
| 3 | `alternative` or `talk` | It is the product asked about, the assessment is `reviewed`, and that is the state of `rx_decision()` |
| 4 | `recommended` | `can_order()` is true, from an active prescription |
| 5 | `review` | The assessment is `pending`, whichever product it is about |
| 6 | `question` | The doctor waits for a reply, whichever product it is about |
| 7 | `start` | Everything else: no assessment, a closed one, or a product the decision is not about |

The card, the product page, the dialog and `set_steps()` all use this function. None repeats its rules.

### 2. The card

| State | Badge beside Rx | Button | Photo and name |
| --- | --- | --- | --- |
| `start` | None | Start Assessment, as today | Open the dialog, as today |
| `review` | None | In Review | Open the dialog |
| `question` | None | Reply to Doctor | Open the dialog |
| `alternative`, `talk` | None | Talk to Our Doctor | Open the dialog |
| `recommended` | Recommended for You, variant `success` | Add to Cart when `can_order()` is true, with the form of an everyday card. Otherwise View Product | Open the product page |
| `sold_out` | None | None, as on an everyday card | Open the product page |

- Each `aria-label` starts with the visible label and names the product, as today: "In Review: Finox Pro, 30 Capsules".
- The button of `review`, `question`, `alternative` and `talk` links to the result page of the assessment, through `preview_account_url()`,
  for a new tab or without JavaScript. It opens the dialog on a normal click.
- Only `start` keeps `js-assessment-start`. `aria-haspopup` and the `data-rx-*` attributes are only on a card that opens the dialog.
- The badges wrap inside the photo at 390px.

### 3. The product page, buy column

| State | Text | Action |
| --- | --- | --- |
| `start` | As today | See If I'm Eligible, as today |
| `review` | Our doctor has your answers. You will hear within 24 hours. | In Review, secondary, opens the dialog |
| `question` | Our doctor has a question before they can say if this product suits you. | Reply to Doctor, opens the dialog |
| `alternative` | Our doctor thinks {chosen} fits you better. | Talk to Our Doctor, opens the dialog |
| `talk` | Our doctor would like to ask you more before they can say if this product suits you. | Talk to Our Doctor, opens the dialog |
| `recommended`, `can_order()` true | Status Recommended for You, `success`. You can order one pack at a time. | The form with Add to Cart, without Quantity. The sticky bar shows too |
| `recommended`, `can_order()` false | The same status. Our doctor says this product suits you. | See Care Plan, to the result page |
| `sold_out` | The Sold out block of everyday products | Ask on WhatsApp |

- `$can_buy` in `product.php` is `can_add_to_cart()` for an everyday product. For an Rx product it is true when the state is `recommended` and
  `can_order()` is true.
- "Two Ways to Start" shows only in the state `start`. Its See If I'm Eligible gets the product: `assessment_quiz_path($viewing['id'])`.

### 4. The dialog

A page has the version `start` and at most one other, because there is one assessment. Print both in the same dialog. `data-rx-state` on the
card or buy column tells `rx-dialog.js` which one to show.

- `start` is the dialog of today, unchanged.
- The other version hides the steps, gains, reasons and See If I'm Eligible. It keeps the product, the products without Rx and View Full
  Details, with the same rules as today. It has its own title, description and main button:

| State | Title | Description | Main button |
| --- | --- | --- | --- |
| `review` | Your Answers Are with Our Doctor | You will hear within 24 hours. | View Account, to `/account` |
| `question` | Our Doctor Has a Question | Reply in your account, and our doctor will finish the review. | Reply to Doctor, to the result page |
| `alternative` | Your Doctor Chose {chosen} | You asked about {asked}. Our doctor thinks this fits you better. | View {chosen}, to its product page |
| `talk` | Your Doctor Wants to Talk First | You asked about {asked}. Our doctor would like to ask you more. | Message Us, from `account_message_button()` |

- {asked} and {chosen} come from `product_base_name()`. Account links go through `preview_account_url()`.
- The title and description come from the server, in `data-rx-title` and a new `data-rx-description`, so the script holds no copy.
- The main button of the other version has no `js-assessment-start`, or saved answers would change its text.
- `refresh_rx_others()` and `close_rx_dialog()` keep working in both versions. Update the comment on hooks at the top of `rx-dialog.js`.

### 5. Shop page

`shop.php` loads `data/account.php` and calls `cart_start()` before any output. `product-card.php` loads `data/account.php` itself with
`require_once`, so it works on every page.

### 6. Previews

`/shop` gets its own group, Shop: the General states, then the first five below. `/product` gets all seven after `rx`.

| Key | Name | Description | Product page opens |
| --- | --- | --- | --- |
| `pending` | With Our Doctor | Answers sent, no decision yet | `RR-012` |
| `question` | Doctor Has a Question | Waiting for the client's reply | `RR-012` |
| `rx-recommended` | Rx Recommended | The product they asked about | `RR-012` |
| `rx-alternative` | Another Rx Fits Better | Finox Red instead of Finox Pro | `RR-012` |
| `rx-talk` | Rx Needs a Talk | The doctor asks more first | `RR-012` |
| `using` | Active Prescription | One pack at a time | `RR-006` |
| `rx-sold-out` | Rx Sold Out | None left | `RR-012` |

The first six use the client and the key of the account preview with the same name, so account links keep the state. `pending`,
`rx-recommended`, `rx-alternative` and `rx-talk` have the number A-1042, and `question` has A-1126. `rx-sold-out` is a guest.
On `/shop`, Logged In already shows the active prescription.

## Allowed files

- `pages/site/data/account.php` the state, and the copy of the dialog
- `pages/site/data/data.php` the attributes of `rx_attributes()`
- `pages/site/data/sets.php` when Two Ways to Start shows
- `pages/site/data/preview-states.php` the new states
- `pages/site/shop.php` the session
- `pages/site/product.php` `$can_buy`
- `pages/site/partials/product-card.php` the card
- `pages/site/partials/product-buy.php` the buy column
- `pages/site/partials/set-steps.php` the product in the link
- `pages/site/partials/rx-dialog.js` the version of the dialog
- `layouts/partials/site/rx-dialog.php` the second version

## Do not change

- `can_order()`, `rx_decision()`, `assessment_status()` and the cart. Letting a recommended product into the cart is TASK-024. The card and the
  product page must then show Add to Cart without another change.
- Everyday products and sets, on every page. The account pages. The core components and shared tokens.
- `assessment.js` and `cart.js`.
- No new CSS. Prefer classes that the site already uses.
- PHP 7.4: no `match`, `str_starts_with()` or other PHP 8 syntax.

## Acceptance criteria

1. As a guest, `/shop` and `/product?id=RR-012` look and work as before: Start Assessment, See If I'm Eligible and the full dialog. With saved
   answers in the browser they say Continue Assessment.
2. `?state=pending` on both pages: every Rx product says In Review. Its dialog is Your Answers Are with Our Doctor, with View Account, View Full
   Details on a card, and the products without Rx. No steps and no See If I'm Eligible.
3. `?state=question`: every Rx product says Reply to Doctor, and the dialog leads to the result page with the question.
4. `?state=rx-recommended`: Finox Pro, 30 Capsules has Recommended for You on its card, which opens the product page without a dialog. The page
   says Recommended for You with See Care Plan. The other Rx products still say Start Assessment, with the full dialog.
5. `?state=rx-alternative`: Finox Pro, 30 Capsules says Talk to Our Doctor, and its dialog is Your Doctor Chose Finox Red, with View Finox Red. The
   card of Finox Red, 30 Capsules and `/product?id=RR-008&state=rx-alternative` say Recommended for You.
6. `?state=rx-talk`: Finox Pro, 30 Capsules says Talk to Our Doctor. Message Us in its dialog opens WhatsApp in a new tab, with the assessment
   number and the product.
7. `/product?id=RR-006&state=using`: Recommended for You and Add to Cart without Quantity, and the sticky bar. In Live, a logged-in client adds
   Finas Blue from the card and from the page. A second pack is refused with the message of today.
8. `/product?id=RR-012&state=rx-sold-out`: Sold out with Ask on WhatsApp, and no way to start an assessment in the buy column.
9. In Live, the states follow a real assessment about `RR-012`: In Review right after sending, then the decision 60 seconds later. After Log Out
   the shop is back to Start Assessment. `RR-012` sent to the cart by hand is still refused.
10. Two Ways to Start shows only in the state `start`, and its button opens `/assessment-quiz?product=<ID>`.
11. With saved answers in the browser, only the buttons of the state `start` say Continue Assessment. The other labels stay.
12. On one page, opening a card in `start`, then the one in `talk`, then `start` again shows the right version each time. After Add in either version,
    the dialog closes and the cart opens. Focus returns to the clicked product when the dialog closes. Escape works.
13. The everyday cards, the home page, the cart and the older preview states are as before.
14. Nothing overflows or overlaps at 1440px and 390px, also with Root Activator Pro Starter Kit. All controls work with the keyboard and show
    focus. Names, messages and links are escaped. No PHP warning on 7.4 and 8.x.

## Checks

- Developer: `php -l` on each changed PHP file, and `node --check` on a copy of `rx-dialog.js` with the extension `.mjs`, outside the repository.
- Master: 1 to 14 on the local site, with screenshots at 1440px and 390px. For 13, compare the HTML of the older pages and states before and
  after, leaving out the preview menu. For 14, load the pages on PHP 7.4 and 8.x.
- Build: none to approve. `npm run dev` was already running on 30 December 2026 and updates `public/build/` by itself. If it has stopped, ask the owner.
- Code reviewer: the diff against this spec. An agent that did not write the code.
- Owner: judges the UI, from links in the chat.
- Master, after approval: update `flows/rx-product.md`, `docs/design/PREVIEW-STATES.md` and the records in `docs/management/` and `docs/reviews/`.

## Questions

None. The flow does not spell out these points, so approving the spec approves them:

- While the doctor reads the answers or waits for a reply, all Rx products show it, not only the one asked about, because no new assessment can
  be sent. After the decision, the products it is not about go back to Start Assessment.
- An open question from the doctor gets its own label, Reply to Doctor, as on the account.
- An active prescription also counts as Recommended for You. In Live, every logged-in client has the demo one, so Finas Blue, 30 Capsules shows
  Add to Cart for them, also while an assessment is with the doctor.
- Until TASK-024, a recommended product without a prescription shows View Product on the card and See Care Plan on its page.
- The dialog offers the products without Rx in every version, also when the doctor chose another Rx product.
- See If I'm Eligible in Two Ways to Start now sends the product along, as the flow already says for every link from an Rx product.
