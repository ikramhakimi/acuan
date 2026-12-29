# Next task

- Task: TASK-009
- Title: Preview switcher, and the account states
- Prepared: 30 December 2026, checked again at commit f43b9e2

## Goal

A reviewer opens any state of the account pages from a Preview button at the bottom of the page, or from a link, without logging in,
waiting 60 seconds or using a dashboard. The other client pages get the same button with a few general states.

## Current behavior

- Every page reads its state from `$_SESSION`, after `cart_start()` in `pages/site/data/cart.php`. `layouts/site.php` calls it too.
- `account_or_login()` in `pages/site/partials/account-page.php` sends a guest to `/login`.
- `demo_records()` in `pages/site/data/account.php` returns `account-sample.php` for every client. So no client can see an empty account.
- `account_sample()` returns those records only for the client with the ID `SAMPLE_EMAIL`. The empty messages show for the others.
- An assessment sent in this session is `pending` for 60 seconds. After that `$_SESSION['assessment']['outcome']` decides, or `plan`.
  In `account_assessments()` its prescription is always empty, and its review date is the date it was sent.
- `pages/site/account.php` always prints What's Next, Your Products, "month N of your treatment" and the doctor's note.
- The errors and the saved message of `/account/profile` show only after a form is sent.

## Required change

The look, texts and list of states are in `docs/design/PREVIEW-STATES.md`. Build only its TASK-009 part.

### 1. Choosing a state

- `?state=<key>` on a GET request opens a preview. Any other request, an unknown key and `live` are Live.
- In a preview, `cart_start()` puts the sample of the state in `$_SESSION` and does **not** call `session_start()`. A later call in the
  same request must not start it either. So nothing can be saved, no cookie is sent, and a guest can open account pages.
- One constant turns it all off: no button on any page, and `?state=` is ignored.
- A preview has `noindex`.

### 2. States of the account

One group for all account pages, including the profile. Records use the shape of `account-sample.php`, with dates counted from today.

| Key | Client and assessment | Orders, supply and prescription |
| --- | --- | --- |
| `new` | Not the sample client. No assessment, birthday or address | None |
| `pending` | Not the sample client. Assessment sent now | None |
| `question` | Not the sample client. The doctor has a question, A-1126 | None |
| `plan` | Not the sample client. Reviewed as a care plan, A-1042 | No orders. RX-2318 is active |
| `advice` | Not the sample client. Doctor's advice, A-0714 | None |
| `closed` | Not the sample client. Closed 14 days or more after it was sent, A-0562 | None |
| `ordered` | Sample client. A-1042 | One order, `ordered`, no tracking. RX-2318 is active |
| `shipped` | Sample client. A-1042 | One order, `shipped`, with tracking. RX-2318 is active |
| `using` | Sample client. A-1042 | One order, `delivered`, more than 10 days left. RX-2318 is active |
| `refill` | Sample client. A-1042 | One order, `delivered`, 7 days left. RX-2318 is active |
| `expired` | Sample client. A-1042 | One older order, `delivered`. RX-2318 has expired |

- `question` comes from TASK-014. Its reply form is a form like any other: it does not send in a preview.
- "Not the sample client" is a second fake person. The pages show their empty messages because of it.
- `pending` also uses a number of a demo assessment, A-1042, so Live opens from every result page.
- On the profile, the list also has `saved` (Personal Details saved) and `errors` (Personal Details with every field wrong). They use the
  client of `using`, and are not in the list on other pages.

### 3. Changes in the pages, needed by these states

- `demo_records()` returns the records of the state in a preview. In Live it returns the same as today.
- An assessment in the session may bring its own prescription number and review date. Without them, it works as today.
- Overview: What's Next and Your Products are left out when they have nothing to show. Without a month, the text under the name is
  "Your orders, assessments and prescriptions in one place." Without a note, the doctor is left out of the side panel, and an empty side
  panel is left out.
- Profile: `errors` shows the messages that the real form shows for empty fields.

### 4. Links

- In a preview, links to `/account` and the pages under it keep the state: the page menu, the avatar menu, and links inside the pages.
  From `saved` and `errors` they go to `using`. All other links go to Live.
- On the page of one assessment, each state links to its own assessment, and `new` is not in the list. `assessment_url()` in
  `pages/site/data/account.php` makes these addresses.
- On other pages a state links to the same address, and keeps other fields of the query, such as `id` of a product.

### 5. General states

Pages with the `site` layout and no group of their own get Live, Guest, Logged In and Items in Cart (two products that can be bought).

No button on `/project`, `/flows`, `/flows/{slug}` and `/home-2`. Also none yet on `/checkout`, `/checkout/payment`, `/checkout/complete` and
`/assessment-quiz-complete`: without a cart, an order or an assessment these redirect. TASK-073 and TASK-074 add them.

### 6. The button

- Use the `popover` component, `side` top and `align` center, with classes set where it is used. The states are links in a list. The current
  one has `aria-current="page"` and the `circle-check` icon, so it is clear without color. Long lists scroll inside the panel.
- It is fixed at the bottom center, below dialogs and drawers. It sits above `.product-bar` when that shows, and above `.cart-bar`
  below `lg`. The end of the page can scroll clear of it.

### 7. Forms in a preview

- A form with `method="post"` does not send. Its values go back to the sample, no button stays in the loading state, and the message
  "Preview only. Choose Live to use this page." shows and is announced. In an open dialog or drawer, it shows inside it.
- `cart.js`, `form.js` and `button.js` also listen for `submit` on `document`, so stop the event before it reaches them.

## Allowed files

- `pages/site/data/preview.php` new, the functions and the constant
- `pages/site/data/preview-states.php` new, the groups, states and samples
- `layouts/partials/site/preview-switcher.php` new, the button and the list
- `layouts/partials/site/preview-switcher.js` new, stops forms in a preview
- `scripts/app.js` the two lines that load it
- `layouts/site.php` shows the button, and `noindex`
- `layouts/partials/site/account-menu.php` links that keep the state
- `pages/site/data/cart.php` `cart_start()`
- `pages/site/data/account.php` `demo_records()` and `account_assessments()`
- `pages/site/partials/account-page.php` links that keep the state
- `pages/site/account.php` parts without records, and links
- `pages/site/account-orders.php` links, if any
- `pages/site/account-assessments.php` links
- `pages/site/account-assessment.php` links
- `pages/site/account-prescriptions.php` links
- `pages/site/account-profile.php` the `errors` state

## Do not change

- Live, for a guest and for a client: the demo cards, the 60 seconds, the cart, log in and Log Out
- `account-sample.php`, and the wording and look of the present cards
- Components, tokens, CSS files and the build in `public/build/`
- Not in this task: states of the shop, cart, checkout, assessment and log in (TASK-073 and TASK-074), follow-up states (TASK-031), and
  playing the doctor

## Acceptance criteria

1. As a guest, each state of part 2 opens in two clicks from an account preview, and also from its link. The page matches its row.
2. `new` shows the empty message on orders, assessments and prescriptions, with no demo cards. In Live the demo cards are still there.
3. Moving through the page menu and the avatar menu keeps the state. From `plan`, every account page shows the same client.
4. With two products in the live cart, a logged in client and a sent assessment, open every state and then Live. All three are unchanged.
   Opening a preview without a session sends no cookie.
5. In a preview, Add to Cart, Save Details and Log Out send nothing and show the message. The same buttons work in Live.
6. `/account/profile` shows `saved` and `errors` with the texts of the real form.
7. An unknown state shows Live. On `/product?id=RR-001`, choosing a state keeps the product.
8. Pages in part 5 have the four general states, and the pages it leaves out have no button.
9. With the constant off, no page has the button and `?state=new` shows Live.
10. The button and list work with Tab, Enter and Escape, and focus is visible. The button covers no control at the end of a page, on the
    product bar or on the cart bar. Nothing overflows at 1440px and 390px.

## Checks

- Developer: `php -l` on each changed PHP file. The code must run on PHP 7.4 and 8.x.
- Master: criteria 1 to 10 on the local site, and screenshots of each state at 1440px and 390px, for faults only. The new classes and
  script need `npm run dev`, which the owner keeps running.
- Code reviewer: the diff against this spec.
- Owner: the look, from links in the chat. No agent judges it.

## Questions

None.
