# Cart drawer

Last checked against the code: 27 December 2026. The task list is in [cart-drawer-tasks.md](cart-drawer-tasks.md).

## Goal

Let people add and change products without leaving the page, and give an empty cart a clear next step.

## Entry points

- The cart button in the navbar.
- Add to Cart on a product page or product card. The drawer opens after the product is added.
- `/cart` shows the same contents as a page. It is used without JavaScript, and has no product suggestions.

## Flow

### Opening the cart

An empty cart offers products, a link to the shop and a free assessment.

```mermaid
flowchart TD
  open[Open the cart] --> has{Products in cart?}
  has -->|No| empty[Empty cart]
  empty -->|Start assessment| quiz[10 questions]
  empty -->|Browse products| shop[Shop]
  shop -->|Add to Cart| lines[Cart lines and total]
  empty -->|Add| lines
  has -->|Yes| lines
```

### From assessment to cart

Clients can browse while they wait for the doctor's picks in the empty cart and account.

```mermaid
flowchart TD
  quiz[10 questions] --> register[Sign up, Google or log in]
  register --> complete[Answers sent]
  complete -->|Browse products| shop[Shop]
  complete -->|After review| picks[Doctor's picks in the empty cart and account]
  picks -->|Add| lines[Cart lines and total]
  shop -->|Add to Cart| lines
```

### Changing the cart and checking out

Removing a product leaves an Undo option and takes the cart back to the check for remaining products.

```mermaid
flowchart TD
  lines[Cart lines and total] -->|Remove with Undo| has{Products in cart?}
  lines -->|Checkout| checkout[Contact, delivery, payment method]
  lines -->|Swap to Set or Add| updated[Updated cart lines and total]
  checkout --> payment[Atome in 3 payments or pay in full]
  payment -->|Confirm Payment| done[Order confirmed]
  done --> account[Account · Assessment and latest order]
```

## Mockup

This is a clickable mockup. Everything a visitor enters stays in their own PHP session, for up to 30 days.

- There is no database, payment, email or real doctor review.
- Any email and password log in. Passwords are not read or kept. Google logs in as a sample person.
- The assessment counts as reviewed 60 seconds after it is sent, so both states can be shown.
  Change `REVIEW_SECONDS` in `pages/site/data/account.php`.
- Doctor's picks follow a sample rule: no styling powder for scalp concerns, otherwise all three single products.
- The 10% banner is sample copy. The cart does not apply it.
- Log Out clears the account, assessment and order, and keeps the cart.

## States

| State | What people see |
| --- | --- |
| Empty | Start Free Assessment, Browse Products and three products to add |
| Empty, assessment unfinished | The button says Continue Assessment |
| Empty, with the doctor | A note that the answers are being reviewed, and View Assessment |
| Empty, reviewed | The doctor's picks, ready to add |
| Has products | Lines, quantity and Remove. In the drawer, the total and Checkout stay in view while the rest scrolls |
| A set fits the cart | An offer to swap single products for the set, with the saving |
| Other suggestions | "Complete your routine", or "You may also like" when no routine fits |
| Not enough stock | "Only 15 left. Choose a lower quantity." The cart does not change |
| No connection | "Could not update your cart. Check your connection and try again." |
| Product removed | A line with Undo, once. Focus moves to Undo |

## Pages

| URL | Purpose | Status |
| --- | --- | --- |
| `/product?id=RR-001` | Product page | Works, with sample content |
| `/shop` | All products by category, then sets | Works, with sample content |
| `/cart` | Cart as a page, and where cart forms post | Works |
| `/assessment-quiz` | 10 questions, saved in the browser | Works |
| `/assessment-quiz-register` | Sign up, Google, or confirm when logged in | Mockup |
| `/assessment-quiz-complete` | Says the answers were sent, and what happens next | Mockup |
| `/checkout` | Contact, delivery and payment method | Mockup |
| `/checkout/payment` | Stands in for Atome or the card provider | Mockup |
| `/checkout/complete` | Order confirmation | Mockup |
| `/login` | Log in | Mockup |
| `/account` | Assessment, doctor's picks and latest order | Mockup |

## Files

| File | Role |
| --- | --- |
| `layouts/partials/site/cart-drawer.php` | The drawer |
| `pages/site/partials/cart-contents.php` | Empty state, lines and total, in the drawer and on `/cart` |
| `pages/site/partials/cart-suggestions.php` | Set offer and suggested products |
| `pages/site/partials/cart.js` | Sends cart forms, updates the drawer and the count |
| `pages/site/data/cart.php` | Cart rules: add, update, remove, swap and stock limits |
| `pages/site/data/account.php` | Account, assessment and order mockup |
| `pages/site/data/checkout.php` | Fields of the checkout form |
| `pages/site/checkout.php`, `pages/site/checkout-payment.php`, `pages/site/checkout-complete.php` | Checkout pages |
| `pages/site/partials/order-summary.php` | Products and total on the checkout pages |
| `pages/site/login.php`, `pages/site/account.php` | Log in and account |
| `pages/site/cart.php` | Receives cart forms and shows the cart page |
| `pages/site/shop.php` | Shop page |
| `pages/site/partials/assessment.js` | Question steps and saved answers |

## Rules

- The cart lives in the PHP session as product ID and quantity. Prices and stock always come from the catalogue.
- Only people who add something get a cart cookie.
- Quantity cannot go above stock.
- Every cart form also works without JavaScript, through `/cart`.
- Saved assessment answers are cleared on Exit and on the complete page.
- The product photo is the `photo` field of its record in `pages/site/data/clinic-products.php`.
- An Rx product goes in the cart only when the doctor recommended it or a prescription for it is active, one pack at a time. See
  [rx-product.md](rx-product.md).
