# Preview states

Plan for TASK-009, TASK-073 and TASK-074. Prepared on 30 December 2026, at commit 6e91806, from the owner's request: every page
can preview its states, with a switcher like the one on `http://localhost/wireland/account/`.

This is the plan, not an approved spec. The spec of each task goes in `docs/management/NEXT-TASK.md` when it is
that task's turn.

## What the reviewer sees

- A dark pill at the bottom center of the page: a green dot, "Preview:", the name of the state, and a chevron.
- It opens a dark panel above it. The heading is "Prototype · " and the name of the group, such as "Prototype · Client journey". Below it
  is a list of states, each with a name and one line of text. The current one has a check icon.
- A long list is in groups that open one at a time, from `groups` in `preview-states.php`. The group of the current state starts open. A state without a
  group stays above them, such as Live. A new state on a page with groups must be added to one.
- A state is a link, `?state=<key>`, so it can be sent to the clinic. Two clicks open any state of the page.
- **Live** is first and the default. It is the page as it works today, with what is saved in this session.
- An unknown state shows Live.

## Rules

1. **A preview never changes the session.** Choosing Live brings back the same cart, account and assessment as before.
2. **Forms do not send in a preview.** The pill says "Preview only. Choose Live to use this page." Otherwise a button would change the live
   cart behind the preview. Links, accordions, the cart drawer and other controls still work.
3. **States that come after a form is sent**, such as errors and "saved", are states of their own in the list.
4. **The client journey follows the reviewer.** The account menu and the links between account pages keep the state. Other links go to Live.
5. **A preview shows only its own records.** In Live, every client still sees the demo records, as the owner asked. In New client those
   cards are left out, or the empty page could not be seen.
6. **A guest can open every preview**, including the account pages. Nobody needs to log in to review.
7. Previews are for the mockup. They have `noindex`, and one setting removes the switcher from every page before launch.

## How it works

| Part | File | What it does |
| --- | --- | --- |
| List of states | `pages/site/data/preview-states.php`, new | Group => pages, heading, and states: name, text, and the sample session of that state |
| Functions | `pages/site/data/preview.php`, new | Finds the group of the page and the chosen state, and adds the state to a link |
| Session | `pages/site/data/cart.php`, `cart_start()` | On a GET with a valid state, `$_SESSION` becomes the sample and the real session is not opened, so nothing can be saved |
| Records | `pages/site/data/account.php`, `demo_records()` | In a preview, returns the records of the state in place of `account-sample.php` |
| Switcher | `layouts/partials/site/preview-switcher.php`, new | The `popover` component, opening upwards, with dark classes set where it is used |
| Script | `layouts/partials/site/preview-switcher.js`, new, and its lines in `scripts/app.js` | Stops POST forms in a preview and shows the message |

Every page already reads its state through `cart_start()` and `$_SESSION`, so most pages need no change. No core component, shared token or
new package is needed. Everything stays on the project branch.

The pill must not cover the fixed bars: `product-bar` on the product page, and `cart-bar` on the cart below `lg`. It sits above them there.

## States

### TASK-009: the switcher, and the account

**Client journey**: `/account`, `/account/orders`, `/account/assessments`, `/account/assessments/{number}`, `/account/prescriptions`

| Key | Name | Text |
| --- | --- | --- |
| `live` | Live | What is saved in this session |
| `new` | New Client | No assessment or orders yet |
| `pending` | With Our Doctor | Assessment sent, no answer yet |
| `question` | Doctor Has a Question | Waiting for the client's reply |
| `plan` | Care Plan Ready | Products and a prescription, nothing ordered |
| `advice` | Doctor's Advice | No products, a clinic visit instead |
| `closed` | Assessment Closed | No reply within 14 days |
| `ordered` | Order Placed | Paid, not shipped yet |
| `shipped` | On Its Way | Shipped, with tracking |
| `using` | On Treatment | Delivered, follow-up soon |
| `refill` | Refill Due | 7 days left, follow-up today |
| `expired` | Prescription Expired | A new review is needed to order |

On the page of one assessment, New Client is left out, and each state opens the assessment that belongs to it.

**Profile**: `/account/profile`: the same states, so the account menu can keep them, and also Saved and With Errors.

**Other pages with the `site` layout**, until they get their own group: Live, Guest, Logged In, Items in Cart. The checkout pages and
`/assessment-quiz-complete` wait for TASK-073 and TASK-074, because they redirect without an order or an assessment.

### TASK-073: shop, cart and checkout

**Shop**: `/shop` keeps its general states. TASK-023 added more, below.

**Product**: `/product`: the general states, and three that open a product that fits.

| Key | Name | Description | Product |
| --- | --- | --- | --- |
| `in-stock` | In Stock | Ready to buy | RR-001 |
| `sold-out` | Sold Out | None left | RR-001 |
| `rx` | Needs a Prescription | A doctor must review first | RR-006 |

**Cart and checkout**: one list on all four pages, because no form is sent in a preview, so a reviewer could not reach payment or the
confirmation from the checkout. Each state opens its own page.

| Key | Name | Description | Page |
| --- | --- | --- | --- |
| `cart-empty` | Empty Cart | A guest without an assessment | `/cart` |
| `cart-picks` | Empty Cart, Doctor's Picks | Care plan ready, nothing added yet | `/cart` |
| `cart-products` | Cart with Products | Two products, as a guest | `/cart` |
| `cart-rx` | Cart with a Prescription | A prescription product, one pack at most | `/cart` |
| `cart-removed` | Product Removed | With the option to undo | `/cart` |
| `cart-error` | Cart with an Error | More than we have in stock | `/cart` |
| `checkout-guest` | Checkout, Guest | Empty form | `/checkout` |
| `checkout-account` | Checkout, Logged In | Details filled in | `/checkout` |
| `checkout-errors` | Checkout with Errors | Every field is wrong | `/checkout` |
| `payment-atome` | Pay with Atome | Payment schedule | `/checkout/payment` |
| `payment-card` | Pay by Card or Bank | Full amount today | `/checkout/payment` |
| `complete-guest` | Order Placed, Guest | Can create an account | `/checkout/complete` |
| `complete-account` | Order Placed, Logged In | Can open their orders | `/checkout/complete` |

### TASK-074: assessment, log in and contact

**Assessment**: one list on the three pages, for the same reason as the checkout.

| Key | Name | Description | Page |
| --- | --- | --- | --- |
| `quiz-first` | First Question | Nothing answered yet | `/assessment-quiz` |
| `quiz-half` | Halfway | Question 6 of 10 | `/assessment-quiz` |
| `quiz-last` | Last Question | Question 10 of 10 | `/assessment-quiz` |
| `quiz-product` | Last Question, for a Product | Asked about Finox Pro | `/assessment-quiz` |
| `quiz-sent` | Already Sent | Answers are with our doctor | `/assessment-quiz` |
| `quiz-reviewed` | Already Reviewed | Asks before starting again | `/assessment-quiz` |
| `send-guest` | Send Answers, Guest | Creates an account first | `/assessment-quiz-register` |
| `send-account` | Send Answers, Logged In | Only confirms | `/assessment-quiz-register` |
| `send-product` | Send Answers, for a Product | Asked about Finox Pro, as a guest | `/assessment-quiz-register` |
| `sent` | Assessment Sent | What happens next | `/assessment-quiz-complete` |

The answers saved in the browser stay as they are in every preview. The two states for a product were added by TASK-017.

**Other forms**: each page has its own states. `/contact` also keeps the general ones, and its empty form is Guest.

| Page | Key | Name | Description |
| --- | --- | --- | --- |
| `/login`, `/register` | `form-empty` | Empty Form | Nothing filled in |
| `/login`, `/register` | `form-errors` | With Errors | Every field is wrong |
| `/forgot-password` | `form-empty` | Empty Form | Nothing filled in |
| `/forgot-password` | `form-errors` | With Errors | The email is wrong |
| `/forgot-password` | `email-sent` | Email Sent | Check your email |
| `/contact` | `contact-doctor` | Doctor Chosen | From Ask Dr on the doctors page |
| `/contact` | `contact-errors` | With Errors | Every required field is wrong |
| `/contact` | `contact-sent` | Message Sent | Confirmation in place of the form |

The home, treatment, doctor and 404 pages got Guest, Logged In and Items in Cart in TASK-009.

### TASK-015: consultation

**Client journey**, on every account page, after Prescription Expired:

| Key | Name | Description |
| --- | --- | --- |
| `consult-offer` | Consultation Offered | Free, no time chosen yet |
| `consult-booked` | Consultation Booked | At the clinic |
| `consult-video` | Video Call Booked | The link comes on WhatsApp |
| `consult-change` | Change Requested | Waiting for our clinic team |
| `consult-done` | Consultation Done | With the doctor's result |
| `consult-missed` | Consultation Missed | Can book again, still free |

**Consultation**: `/account/consultation` lists only Live, New Client ("No consultation offered yet"), these six, and `consult-errors`, With
Errors, "Nothing chosen".

### TASK-022: the doctor's decision

**Client journey**, on every account page, after Doctor's Advice:

| Key | Name | Description |
| --- | --- | --- |
| `rx-recommended` | Rx Recommended | The product they asked about |
| `rx-alternative` | Another Rx Fits Better | Finox Red instead of Finox Pro |
| `rx-talk` | Rx Needs a Talk | Doctor's advice, no products |

### TASK-023: the decision in the shop

**Shop** has the first five, after its general states. **Product** has all seven, after Needs a Prescription.

| Key | Name | Description | Product page opens |
| --- | --- | --- | --- |
| `pending` | With Our Doctor | Answers sent, no decision yet | RR-012 |
| `question` | Doctor Has a Question | Waiting for the client's reply | RR-012 |
| `rx-recommended` | Rx Recommended | The product they asked about | RR-012 |
| `rx-alternative` | Another Rx Fits Better | Finox Red instead of Finox Pro | RR-012 |
| `rx-talk` | Rx Needs a Talk | The doctor asks more first | RR-012 |
| `using` | Active Prescription | One pack at a time | RR-006 |
| `rx-sold-out` | Rx Sold Out | None left | RR-012 |

On `/shop`, Logged In shows the active prescription.

### TASK-024: the recommended product is ordered

Right after Rx Recommended in **Client journey**, **Shop** and **Product**, where it opens RR-012:

| Key | Name | Description |
| --- | --- | --- |
| `rx-ordered` | Rx Ordered | The recommended pack is paid |

### TASK-031: follow-ups

**Client journey** and **Profile**, after Refill Due. Follow-up soon is On Treatment, and Follow-up today is Refill Due.

| Key | Name | Description |
| --- | --- | --- |
| `follow-retry` | Follow-up, No Reply Yet | We messaged, and will try again |
| `follow-doctor` | Follow-up with Doctor | A problem from the check-in |
| `follow-done` | Follow-up Done | Going well, can order again |
| `follow-closed` | Follow-up Closed | No reply after three messages |
| `follow-stopped` | Treatment Stopped | The client chose to stop |

### TASK-036 and 033: renewal

**Client journey** and **Profile**, after Prescription Expired:

| Key | Name | Description |
| --- | --- | --- |
| `renew-sent` | Renewal Sent | With our doctor |
| `renew-done` | Prescription Renewed | Can order again |
| `renew-advice` | Renewal, Doctor’s Advice | Not renewed, talk to us instead |

**Renewal**: `/account/renewal` has its own steps.

| Key | Name | Description |
| --- | --- | --- |
| `new` | Nothing to Renew | No prescription that ended |
| `renew-photos` | Photos | Step 1 of 6 |
| `renew-questions` | Questions | Step 2 of 6 |
| `renew-last` | Last Step | Step 6 of 6 |
| `renew-check-in` | After a Check-in | Only the health question |
| `renew-errors` | With Errors | A wrong photo and a missing answer |
| `renew-sent` | Renewal Sent | With our doctor |

### TASK-032: check-in

**Client journey** and **Profile**, after Follow-up Closed and Treatment Stopped. **Check-in**, on `/account/checkin`, has them too.

| Key | Name | Description |
| --- | --- | --- |
| `checkin-doctor` | Check-in with Doctor | A side effect, refill request kept |
| `checkin-answer` | Doctor Answered | Stop for now, free consultation offered |
| `checkin-stopped` | Doctor Answered, No Offer | The client stopped using it |
| `checkin-refill` | Refill Requested | No problems, waiting for approval |
| `checkin-done` | Check-in Done | Shampoo, going well |
| `checkin-little` | Little Progress | Shampoo, free assessment offered |
| `checkin-concern-sent` | Problem Sent | A new round, with our doctor |
| `checkin-concern-answer` | Problem Answered | Shown on the assessment too |

**Consultation** has `checkin-answer` and `checkin-concern-answer`. Only `/account/checkin` has these:

| Key | Name | Description |
| --- | --- | --- |
| `new` | Nothing to Check In | No delivered products yet |
| `checkin-choose` | Choose a Check-in | Progress or a problem |
| `checkin-progress` | Progress, Photos | Step 1 of 6 |
| `checkin-last` | Progress, Last Step | Step 6 of 6 |
| `checkin-concern` | Problem, First Step | Step 1 of 4 |
| `checkin-concern-last` | Problem, Last Step | Step 4 of 4 |
| `checkin-errors` | With Errors | A wrong photo and a missing answer |

### Later tasks

### TASK-035: Rx refill approval

| Key | Name | Description | Where |
| --- | --- | --- | --- |
| `checkin-refill` | Refill Requested | No problems, waiting for approval | It existed. New on Product, with RR-006 |
| `checkin-approved` | Refill Approved | Can order one pack now | Client journey, Check-in, Profile, Product with RR-006 |
| `checkin-ordered` | Refill Ordered | The approval is used, a new check-in comes next | Client journey, Check-in, Profile |
| `checkin-held` | Refill on Hold | A side effect after the request | Client journey, Check-in, Profile, Consultation, Product with RR-006 |
| `cart-rx-refused` | Prescription Not Approved | Taken out of the cart, with the reason | Cart |

`using` on Product now says "Check in before the next pack". `cart-rx` and `checkout-account` use the client of `checkin-approved`.

A task that adds a state to a page also adds it to `preview-states.php`: TASK-034 for the next supply.

## Left out

- `/project` and `/flows`: tools for the owner, with no client states.
- `/home-2` and `/hero-{number}`: design explorations. `/docs` and `/dashboard`: pages of the design system.
- `/logout`: it has no page of its own.
- Playing the doctor or the clinic team. TASK-009 used to include it. Choosing a state replaces it.
