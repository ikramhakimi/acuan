# Component review

[Shadcn Space catalog](https://shadcnspace.com/components) · [Acuan roadmap](roadmap.php)

The reference groups examples into 78 categories. Acuan has 51 documented components at this review.
Comparing lowercase category names with spaces replaced by hyphens against Acuan folder names gives
28 direct matches. This measures naming only. Neither example counts nor name matches establish feature parity.

## Phase 1 decisions

| Acuan plan | Use case | Scope to check |
| --- | --- | --- |
| Pagination | Tables and product listings | Page links, current page, narrow screens |
| Combobox | Searchable choices | Keyboard selection and empty results first. Evaluate free text and multiple selection separately. |
| Toast | Save confirmation | Announce status without moving focus. Keep persistent errors in Alert. |
| Progress | Uploads and quizzes | Check existing quiz progress before extracting a shared indicator. |
| Stepper | Multi-step forms | Show current and completed steps independently of numeric progress. |

## Check existing behavior first

| Need | Acuan starting point |
| --- | --- |
| Action dropdown, side panel | Menu and Drawer |
| Chat bubbles, question flow, radio choices | Message, Quiz and Radio |
| Fixed image proportions, labels, loading buttons | Image ratio, Field and Button loading state |
| Disclosure, file attachments | Accordion or native details, File upload previews |
| Date, time and color selection | Test native Input types before designing custom pickers. |
| Keyboard hints, scrolling regions, list rows | Try semantic HTML and existing utilities first. |

## Candidates for review

See the dashboard for the current shortlist. Start with **Skeleton** for the product grid.
Shimmer animates text. A skeleton should reserve the shape of an image, title and price while data loads.
Test the idea on a product card before defining a reusable API.

Consider a calendar when a booking flow needs date ranges. Evaluate charts, a command palette,
context actions, input formatting, resizable panels, sorting and tree navigation against specific application needs.
Keep decorative motion and special effects outside the initial UI milestone.

## Phase 2 decisions

Compose the navbar from Nav menu and actions. Include dashboard headers in the app shell.
Combine Table, filters and Pagination in the data table block. Start with a block when the main
work is arranging existing components. Extract new behavior when multiple screens need it.
