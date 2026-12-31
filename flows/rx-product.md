# Rx product

Last checked against the code and the local site: 30 December 2026. The whole flow is built as a mockup, from the modal to the order of
the recommended product. Only the next pack, after a check-in, is planned. The parts marked **Exists** are built.
The task list and effort are in [rx-product-tasks.md](rx-product-tasks.md).

## Goal

Someone who wants a prescription product understands why a doctor comes first, finishes the free assessment, creates an
account, and can buy the product once a doctor recommends it. Someone who does not want that can still leave with a
product that needs no prescription.

Rx products are the records with `'prescription' => true` in `pages/site/data/clinic-products.php`: 8 medicines and 4 kits.

## Entry points

- The photo, name or Start Assessment button of an Rx card, in the shop and in "You may also like".
- See If I'm Eligible on an Rx product page. The page itself opens as normal, because a dialog must not open by itself.
- See If I'm Eligible in Two Ways to Start, lower on an Rx product page. It goes to the questions without the modal.

A click with Ctrl, Cmd or the middle button still opens the product page in a new tab. Without JavaScript, the photo and
name open the product page, and the buttons open the assessment.

## Flow

### Opening an Rx product

The assessment status determines which modal opens or whether the client can already buy the product.

```mermaid
flowchart TD
  product[Click an Rx product] --> status{Assessment status}
  status -->|Not started or unfinished| modal[Why a doctor comes first]
  status -->|With the doctor| wait[Answers under review]
  status -->|Doctor has a question| question[Reply to the doctor]
  status -->|Recommended| page[Product page with Add to Cart]
  status -->|Another product or a talk| talk[Talk to our doctor]
```

### Starting or continuing an assessment

The modal lets the client start or continue the assessment, read the product details, add a non-Rx product or close it.

```mermaid
flowchart TD
  modal[Why a doctor comes first] -->|View Full Details| details[Product page]
  details -->|See If I'm Eligible| return_modal[Why a doctor comes first]
  modal -->|Start or continue| quiz[10 questions]
  modal -->|Add without Rx| cart[Cart drawer]
  modal -->|Close| back[Same place on the page]
```

### The doctor's decision

The doctor reviews the answers with the requested product and can recommend it, choose a better fit, ask a question or ask to talk.

```mermaid
flowchart TD
  quiz[10 questions] --> register[Sign up, Google or log in]
  register --> sent[Answers sent with the requested product]
  sent --> review{Doctor's decision}
  review -->|Has a question| question[Reply in the account]
  question -->|Reviewed again| talk
  review -->|Recommended| account[Account · Add to Cart is open]
  review -->|Another Rx fits better| alternative[Account · Add the other Rx]
  review -->|Talk first| talk[Talk to our doctor]
  account --> page[Product page with Add to Cart]
  alternative --> page
```

### From product to checkout

Clients can add a non-Rx product from either modal while a recommendation is pending or a conversation is needed.

```mermaid
flowchart TD
  wait[Answers under review] -->|Add without Rx| cart[Cart drawer]
  page[Product page with Add to Cart] -->|Add to Cart| cart
  talk[Talk to our doctor] -->|Add without Rx| cart
  talk -->|WhatsApp| chat[Clinic team]
  cart --> checkout[Checkout]
```

## The modal

One `dialog` component, size `xl`, shared by every Rx product on the page. From 768px the product fills the left side. On
small screens it is a row above the steps. The table is the version before an assessment is sent. After that, the title, lead and main action
follow the state, and the steps, gains and reasons are hidden. See States.

| Part | Content |
| --- | --- |
| Title | Is Finox Pro right for you? With the name of the product, without its pack size |
| Lead | It needs a prescription, so a doctor checks first. |
| Product | Photo, name, price and the Rx label |
| Steps | 1. You answer 10 short questions, then create a free account. 2. A doctor reviews, within 24 hours. 3. You get a plan, with the products that suit you best. |
| What you get | The best products for your hair and scalp, even if it is not this one. A check against your health and other medicines. A free answer, with no need to buy. |
| Why | "Why do I need a doctor first?" Closed at first. Three short reasons, see below |
| Without Rx | "Want something you can use today?" Up to 3 products with price and Add |
| Main action | See If I'm Eligible. It says Continue Assessment when there are saved answers |
| Second action | View Full Details, which opens the product page with side effects and safety information. Not on the product page itself |

The main action stays in view while the content scrolls. The products without Rx come last and use secondary buttons, so
they are an alternative and do not compete with the assessment.

### Why a doctor comes first

| Reason | Copy |
| --- | --- |
| The cause matters | Hair loss has many causes, and this medicine only helps with some of them. |
| Your safety | It can cause side effects, and it is not safe with some health conditions, other medicines or pregnancy. |
| The rules | In Malaysia, prescription medicine can only be supplied after a doctor has assessed you. |

Do not add a law, a poison group or a penalty to the copy until the clinic has confirmed it. See Open questions.

### Products without Rx

- Offer RR Duo Signature first, then RR Volumizing Shampoo and RR Root Activator Solution.
- Leave out anything sold out, or already in the cart.
- Say what they do: "Everyday care for your scalp and fuller-looking hair." Never present them as a substitute for the
  medicine, or as a treatment for hair loss.
- After Add, the modal closes and the cart drawer opens, because two dialogs must not be open together.

## Assessment and registration

- The questions come first and the account second, as today (**Exists**). People commit after they have put in the effort,
  and the modal has already told them that an account is needed.
- The product travels with the answers. The assessment shows "For Finox Pro, 30 Capsules", and the last step says "Create
  a free account to get the doctor's answer about Finox Pro, 30 Capsules." (**Exists**)
- Links from an Rx product open `/assessment-quiz?product=<ID>`. The last product wins, and the answers stay. A link without
  a product keeps the saved one (**Exists**).
- The server accepts only an Rx product. It is kept as `product` with the sent assessment, and the account names it with the decision (**Exists**).
- Saved answers stay in the browser until they are sent, so people can stop and come back (**Exists**).
- An account holder skips the form and only confirms (**Exists**).
- The health question asks what a doctor needs to decide on these medicines: heart disease, low or high blood pressure,
  liver or kidney problems, depression or low mood, prostate problems, and other medicines or allergies (**Exists**). The
  total stays at 10 questions.

## States

| State | Card and product page | Modal |
| --- | --- | --- |
| Not started | Start Assessment | The full modal |
| Unfinished | Continue Assessment | The full modal, with Continue Assessment |
| With the doctor | In Review | "Your Answers Are with Our Doctor". View Account, and products without Rx |
| Doctor has a question | Answer the Question | "Our Doctor Has a Question About Your Assessment", with the date it was sent and the doctor's question. Answer the Question, and products without Rx |
| Recommended | Recommended for You, and Add to Cart | None. The card opens the product page |
| Recommended, and ordered | Recommended for You. View Product on the card, and See Care Plan on the page | None. The card opens the product page |
| Active prescription, next pack not approved | View Product on the card. The page says what comes first, with Check In or See Check-in | None. The card opens the product page |
| Another product fits better | Talk to Our Doctor | Names the product the doctor chose, with a link to it, and products without Rx |
| Needs a talk first | Talk to Our Doctor | "Our doctor would like to ask you more first." WhatsApp, and products without Rx |
| Sold out | Sold out | None. The product page offers WhatsApp |

All of these exist (**Exists**, `rx_state()` in `pages/site/data/account.php`).

- With the doctor and Doctor has a question show on every Rx product without an active prescription, because no new assessment can be sent. The other states show only on
  the product they are about. The rest say Start Assessment.
- A recommendation covers the named product only. The other Rx products stay closed.
- An active prescription also counts as Recommended for You while a pack can be ordered, except when the last decision about that product says otherwise.

## Buying after a recommendation

- Add to Cart opens for the recommended product, one pack at a time, in the account, the shop and on its page (**Exists**).
- One recommendation covers one order. After it, the account says Already ordered, and the product page says "You have ordered your pack. Your
  doctor checks in with you before the next one." (**Exists**)
- The next pack waits for a check-in and the doctor's approval, or a new assessment. See [client-journey.md](client-journey.md).
- An active prescription is separate. Its first pack can be ordered at once, and every later pack after a check-in and the doctor's approval. See
  [follow-ups.md](follow-ups.md) (**Exists**, `pages/site/data/refill.php`).
- The server decides, with `can_order()` in `pages/site/data/account.php`. A form sent by hand for any other Rx product is refused (**Exists**).
- A new assessment replaces the last one, so the product of the old decision leaves the cart (**Exists**).
- Only a logged-in client can put an Rx product in the cart, so checkout has no log in step of its own for it (**Exists**).
- Log Out clears the assessment but keeps the cart, so Rx products leave the cart at the same time (**Exists**).

## Mockup

- No doctor sees the answers. The review ends after 60 seconds, as in the cart flow.
- The decision follows a sample rule, not medical advice (**Exists**, `rx_decision()` in `pages/site/data/account.php`):

  | Answers | Decision |
  | --- | --- |
  | Male, thinning at the hairline, crown or overall, and no health condition | The product they asked about |
  | As above, asks for Finox Pro and has never tried finasteride | Finox Red with the same number of capsules |
  | As above, asks for a Pro kit and has never tried finasteride | The Root Activator kit with the same number of capsules |
  | Anything else | Needs a talk first |

- Every answer in the health question except None of these counts as a health condition, also high stress and allergies.
- Other changes, such as patchy bald spots, do not matter when the hairline, crown or overall thinning is also chosen.
- After a recent illness or surgery the doctor asks a question first. Once the client replies, they still need a talk.
- The decision is the first card on `/account`, with the product or Message Us. The result page and the list show the doctor's message, and the
  product after the everyday picks. The products inside a recommended kit are not also listed one by one (**Exists**).
- Every client has the demo prescription of `RR-006`. Its first pack is ordered already, so the next one needs an approval.
- Someone who starts the assessment without a product gets the everyday picks, or a question first after an illness.

## Files

| File | Change |
| --- | --- |
| `layouts/partials/site/rx-dialog.php` | **Built.** The modal, on the shop and product pages |
| `pages/site/partials/rx-dialog.js` | **Built.** Opens the modal and fills in the product |
| `layouts/site.php`, `scripts/app.js` | **Built.** Load the two files above |
| `pages/site/partials/product-card.php`, `product-buy.php` | **Built.** Open the modal and show the state |
| `pages/site/partials/set-steps.php` | **Built.** Two Ways to Start, on the page of an Rx product |
| `pages/site/partials/assessment.js` | **Built.** Keeps the product with the saved answers |
| `pages/site/partials/cart.js` | **Built.** Closes the modal before the cart opens |
| `pages/site/assessment-quiz.php`, `assessment-quiz-register.php`, `assessment-quiz-complete.php`, `login.php`, `register.php` | **Built.** Show and send the product |
| `pages/site/data/assessment.php` | **Built.** More answers in the health question |
| `pages/site/data/account.php` | **Built.** Keep the product with the sent answers, clear it on Log Out, the sample decision, the state in the shop and who can order |
| `pages/site/data/data.php` | **Built.** What a card or page tells the modal about its product, in `rx_attributes()` |
| `pages/site/data/preview-states.php` | **Built.** The states in the preview switcher |
| `pages/site/data/cart.php` | **Built.** Which products without Rx to offer, and the message for a refused Rx product |
| `pages/site/account.php`, `account-assessment.php`, `account-assessments.php`, `partials/account-page.php` | **Built.** Show the decision |
| `pages/site/checkout.php` | No change needed. It reads the cart, which leaves out an Rx product that the person cannot order |

## Rules

- Use the existing `dialog`, `badge`, `button` and `status` components. No change to core components is needed.
- Focus starts on Close, stays in the modal, and returns to the clicked product when it closes. A click on the photo returns it to the name.
  Escape, the close button and a click outside all close it.
- The modal takes its name and description from its title and lead, which change with the product and the state.
- When the content is taller than the screen, it can be scrolled with the arrow keys, and the main action stays in view.
- Never word it as an obstacle. Say what people get: a doctor's answer, free, within 24 hours.
- No countdowns, no pre-ticked boxes, and no discount to push an Rx product.
- Side effects are one click away from the modal, never hidden behind the assessment.

## Open questions

For the clinic, before launch. None of them stops the mockup.

- **Legal status.** Confirm the current poison group of finasteride, dutasteride and oral minoxidil with a pharmacist.
  Clinic websites call finasteride a Group B poison, but the ministry's site was down when this was written.
- **Selling online.** Ministry guidance says prescription medicine may not be sold over the internet. Confirm whether
  this flow counts as supply by the clinic's own doctor, and whether an online form is enough without a consultation.
- **Showing names and prices.** Confirm that Rx products may be shown to the public under the Medicines (Advertisement
  and Sale) Act 1956, and whether the pages need approval.
- **Returns and discounts.** Confirm whether the 14-day return and the 10% set offer apply to Rx products and kits.
- **How long a recommendation lasts**, and how many packs it covers. The mockup allows one order of one pack, without an end date.
