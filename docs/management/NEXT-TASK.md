# Next task

- Task: TASK-073
- Title: Preview states of the shop, cart and checkout
- Prepared: 30 December 2026, at commit 440f637

## Goal

A reviewer opens any state of the product, cart, checkout, payment and confirmation pages from the Preview button, without filling a cart,
sending a form or paying.

## Current behavior

- TASK-009 built the switcher. `preview_states()` in `pages/site/data/preview-states.php` lists the states of a page, and
  `preview_session()` returns the sample session of a state. `cart_start()` in `pages/site/data/cart.php` uses it and opens no session.
- `/shop`, `/product` and `/cart` have only the general states: Live, Guest, Logged In, Items in Cart.
- The checkout pages are in `$excluded` in `preview_states()`, because they redirect: `/checkout` to `/cart` without products,
  `/checkout/payment` to `/checkout` without `$_SESSION['checkout']`, `/checkout/complete` to `/shop` without `$_SESSION['order']`.
- In a preview no form is sent, so the buttons Continue to Payment and Confirm Payment cannot open the next page.
- Every product has 20 or more in stock, so the sold out product page never shows.
- `/checkout` shows errors only after a POST. A cart error shows in `.js-cart-error`, filled by `pages/site/partials/cart.js`.
- `preview_url()` changes only the state, or the assessment number. Links to the cart and checkout drop the state.

## Required change

The states are in the TASK-073 part of `docs/design/PREVIEW-STATES.md`. Use its keys, names and descriptions as written. The look of the
switcher stays as it is.

### 1. Product page

- `/product` gets In Stock, Sold Out and Needs a Prescription after its general states. The title of the list is "Product".
- Choosing one opens the product in the table: `preview_url()` sets `id`. The other states keep the product that is open.
- All three are a guest with an empty cart.
- Sold Out sets the stock of its product to 0 for this request only. Put it in the sample session as `preview_stock` (ID => stock), and let
  `shop_products()` apply it **after** its static cache. Do not store the changed list in the cache.

### 2. Cart, checkout, payment and confirmation

- `/cart`, `/checkout`, `/checkout/payment` and `/checkout/complete` share one list, "Cart and checkout": Live and the 13 states in the plan.
  It replaces the general states of the cart. Remove the three checkout pages from `$excluded`.
- Each state belongs to one page. Choosing it opens that page. Live opens the current page without a state, and its normal redirect stays.
- `preview_state()` accepts a state only on its own page. On another page of the list it is Live.
- Samples:
  - Guest states with products hold RR-001 and RR-002, one of each, unless the plan says otherwise.
  - Logged in states with products use the client of `using` (Amir Rahman), with RR-001 and RR-006, one of each. His prescription covers
    RR-006.
  - `cart-picks` is the session of `plan`, with an empty cart.
  - `cart-removed` holds RR-001, and `cart_removed` is RR-002 with quantity 1.
  - `checkout-guest` has empty fields. `checkout-account` has the client's details filled in by the existing code.
  - The payment states have contact and delivery details of Danial Lee, fake, that pass the rules in `data/checkout.php`.
  - `complete-guest` has an order with the fields that `place_order()` writes, for the products of `checkout-guest`.
  - `complete-account` uses the session of `ordered`, and its order is the same order, so See Your Orders shows the same number, products
    and total. After an order the cart is empty.
- `cart-error`: `pages/site/cart.php` shows the red bar `.js-cart-error` as it looks after a failed change, with "Only 40 left. Choose a lower
  quantity." Take the number from the catalogue. The cart holds RR-001.
- `checkout-errors`: a few lines in `checkout.php`, as `account-profile.php:109` does. Every field is empty and shows its error from
  `data/checkout.php`. No payment method is chosen, and it shows "Choose how to pay."

### 3. Links

Add `preview_order_url(string $path): string` to `preview.php`, for `cart` and `checkout`. In Live, or without a match, it returns
`url($path)`. Otherwise:

| Link to | From | Opens |
| --- | --- | --- |
| `cart` | `cart` (Items in Cart), `checkout-guest`, `checkout-errors`, `payment-atome`, `payment-card` | `cart-products` |
| `cart` | `checkout-account` | `cart-rx` |
| `checkout` | `cart` (Items in Cart), `cart-products`, `cart-removed`, `cart-error`, `payment-atome`, `payment-card` | `checkout-guest` |
| `checkout` | `cart-rx` | `checkout-account` |

- Use it for the links to the cart and checkout in the cart page, drawer, cart button, order steps, order summary and payment page.
  Never use it for the `action` of a form.
- `preview_account_url()`: `cart-picks` opens `plan`, `cart-rx` and `checkout-account` open `using`, `complete-account` opens `ordered`.
  Other new states become `guest`, as `keep_drawer_state()` in the script needs a value.
- See Your Orders in `checkout-complete.php` uses `preview_account_url(url('account/orders'))`. Nothing else changes in that file.

## Allowed files

- `pages/site/data/preview-states.php` states and samples
- `pages/site/data/preview.php` state per page, addresses and links
- `pages/site/data/data.php` stock of a preview in `shop_products()`
- `pages/site/cart.php` the error bar in a preview
- `pages/site/checkout.php` the errors in a preview
- `pages/site/checkout-payment.php` links to the checkout
- `pages/site/checkout-complete.php` link See Your Orders only
- `pages/site/partials/cart-page.php` links to the checkout
- `pages/site/partials/cart-contents.php` link to the checkout in the drawer
- `pages/site/partials/order-steps.php` links to the cart and checkout
- `pages/site/partials/sidebar-order.php` link Edit cart
- `layouts/partials/site/navbar.php` link of the cart button

## Do not change

- Live: same pages, redirects, forms, messages, cookies and session. Without `?state=`, every link has the address it has now.
- The states and links of the account pages, and the general states of the other pages.
- `PREVIEW_ENABLED = false` hides the switcher and turns off every state, including the new ones.
- What the shop and product pages show to a client with a prescription. TASK-023 and TASK-024 change that and add their own state.
- `/assessment-quiz-complete` stays in `$excluded`. TASK-074 adds it.
- `components/`, `src/`, `styles/`, `scripts/`, the catalogue in `clinic-products.php`, and the look of the switcher.

## Acceptance criteria

1. On `/product`, two clicks open each of In Stock, Sold Out and Needs a Prescription, on the product in the plan. They show Add to Cart, the
   sold out message, and See If I'm Eligible.
2. From `/cart` with an empty live cart, two clicks open each of the 13 states of the list, on the page in the plan, with status 200 and no
   redirect.
3. Each state shows what the plan describes: the undo row, doctor's picks, error bar, every field error, payment method, and the right button
   on the confirmation page (Create Account or See Your Orders).
4. The number on the cart button, the drawer where the page has one, the cart page and the order summary agree in each state.
5. In a preview, the links between cart, checkout and payment open the state in the table of part 3. See Your Orders from
   Order Placed, Logged In shows the same order number, products and total.
6. After any preview, the live cart, account, checkout details and orders are the same as before. A preview sends no cookie and no form.
7. A state on the wrong page, such as `/checkout/complete?state=cart-empty`, and an unknown state behave as Live.
8. Sold Out changes no other request: RR-001 has 40 in stock again in Live and in every other state.
9. At 1440px and 390px the switcher covers no control of the bar at the bottom of the product and cart pages, and the list of 14 can be
   scrolled and used with the keyboard.
10. No PHP warning on 7.4 and 8.x, and no JavaScript error, in any state.

## Checks

- Developer: `php -l` on each changed PHP file. The code must run on PHP 7.4 and 8.x. No build.
- Master: criteria 1 to 10 on the local site, and screenshots of each state at 1440px and 390px, for faults only.
- Code reviewer: the diff against this spec.
- Owner: the look, from links in the chat. No agent judges it.

## Questions

None.
