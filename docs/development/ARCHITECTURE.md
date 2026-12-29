# Architecture

The folder structure is in `AGENTS.md`. This file explains how the parts work together.

- **Request:** `public/index.php` loads `src/bootstrap.php`. `src/router.php` matches the URL in `src/routes.php`, renders the
  page file, then puts its output in the layout as `$content`.
- **Page:** a PHP file that sets `$page_title` and `$page_current`, handles its own POST, then prints HTML with
  `component(...)`.
- **Components:** `components/<name>/`, called through `src/helpers.php`. Core code: change them in `main` only.
- **Sample data:** `pages/site/data/*.php`. Each file returns an array. `data.php` holds the shared readers.
- **State:** the visitor's session. `data/cart.php` has the cart, `data/account.php` the account, assessment and order.
  Answers in progress are in the browser, under `rr-assessment` in localStorage, handled by `partials/assessment.js`.
- **Scripts:** `scripts/app.js` imports each component's and partial's script and starts it. Hooks are `.js-*` classes.
- **Styles:** `styles/app.css` loads Tailwind, `tokens.css` and the component CSS.
- **Build:** `npm run dev` watches and writes `public/build/`, which is not in git. The owner runs it.
- **Tests:** there is no test suite. Checks are done on the local site.
