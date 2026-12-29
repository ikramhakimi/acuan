# Page specs

Pages of the public site, from `src/routes.php`. The states of each page are in its flow file.

| Page | File in `pages/site/` | Flow |
| --- | --- | --- |
| `/` | `home.php` | |
| `/shop`, `/product` | `shop.php`, `product.php` | cart-drawer, rx-product |
| `/treatments`, `/treatments/{slug}` | `treatments.php`, `treatment.php` | client-journey |
| `/doctors`, `/contact` | `doctors.php`, `contact.php` | client-journey |
| `/assessment-quiz`, `-register`, `-complete` | `assessment-quiz.php`, `assessment-quiz-register.php`, `assessment-quiz-complete.php` | assessment |
| `/cart`, `/checkout`, `/checkout/payment`, `/checkout/complete` | `cart.php`, `checkout.php`, `checkout-payment.php`, `checkout-complete.php` | cart-drawer |
| `/login`, `/register`, `/account` | `login.php`, `register.php`, `account.php` | client-journey |

`/project` (`project.php`) is for the owner, not for clients. It shows the task list and roadmap from `docs/`.

`/home-2` and `/hero-{number}` are design explorations.

## New pages

Add a spec here before a new page is built: goal, one main action, sections in order, states, and components used.

None yet. The planned pages are in TASK-006, TASK-011 to TASK-016, TASK-032, TASK-033 and TASK-039.
