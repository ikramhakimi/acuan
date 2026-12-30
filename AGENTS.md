# AGENTS.md

PHP + Tailwind project: production-grade design system in `main`; UI mockups on project branches.
Priorities: maintainability, readability, accessibility, consistency.

Acuan is a brand-neutral design system and starter. Keep the branding, content and data of the projects that use it out of `main`.

## Structure

- `public/`: the only web-accessible folder. `index.php` is the entry point; `build/` is compiled output, never edit it.
- `src/`: bootstrap, router, helpers. Add pages to `src/routes.php`.
- `components/<name>/`: `<name>.php`, `<name>.docs.php`, and `<name>.css` / `<name>.js` only when needed.
- `layouts/`, `pages/`: page shells and page templates.
- `styles/`: `app.css` (Tailwind entry and imports), `tokens.css` (design tokens) and `fonts.css` (`@font-face`).
- `scripts/app.js`: JS entry.

Rules come in three tiers:
- **Strict**: never break without explicit user permission.
- **Default**: follow unless there is a clear reason not to; if you deviate, say why.
- **Creative latitude**: use your judgment and propose better ideas.

---

## Strict — Branches

`main` holds the design system. Every other branch is a project built on it.

- Create, update and delete core code in `main` only: `components/`, shared behaviour in `src/`, shared tokens and
  the `/docs` pages. If a project needs a core change, make it in `main` first, then merge `main` into the branch.
- A project branch holds its own pages, `src/routes.php`, layouts, partials, sections, `public/` assets, brand values
  and public page tokens in `styles/tokens.css`, and extra JS. In `scripts/app.js` and `styles/app.css`, add only the
  lines that load them.
- Merge `main` into project branches. Never merge a project branch into `main`. To bring a generic change back,
  copy only the core files to `main` and check that no project content comes with them.
- A public page token is one that only the project's public pages use. Add it in its own commented group at the end of
  `@theme`. Do not change what a shared token means.
- If the current branch is wrong for the change, say so before editing.
- Check a project branch before pushing it:
  - `git diff --name-only main...HEAD -- components src styles scripts ':!src/routes.php'` lists core files that
    differ from `main`. Only the exceptions above are allowed.
  - `git log --oneline HEAD..main` lists `main` commits the branch does not have yet.

## Strict — Agent Workflow

Applies when a task from `docs/management/TASKS.md` is planned, built or reviewed. Quick start: `docs/README.md`.

- `docs/` is the shared memory of all agents. Do not rely on what was said in another chat, CLI session or IDE panel.
- Code changes for a task need the owner's approval of its spec first. One task at a time.
- Only the master agent (Claude) edits `docs/management/` and `docs/reviews/`. Other agents report to it.
- The Developer changes only the files its spec allows, and never commits, pushes or deploys.
- A task is Completed only after an independent code review and a check of every acceptance criterion.
- Only the owner judges UI and UX. Agents report what they tested and what is broken, never that a design is good or passed.
  A task that changes UI stays In Review until the owner says it is OK.
- A direct request from the owner in chat needs no task. Follow the rest of this file as usual.

## Strict — Delivery

- Keep changes scoped and compatible. Preserve existing structure, APIs,
  component contracts, and array values/order.
- Never run build, compile, lint, or CSS build unless explicitly asked.
  For verification, run relevant checks only and report commands, results, and gaps.
- A new or explored public page or section is not done until you take screenshots at 1440px and 390px, look at them, and
  fix what fails "Before showing a design" in `DESIGN.md`. Report what still fails. For a tweak, check only what changed.
  If the compiled CSS lacks a class you used, say so and ask for a build.
- Check by script first (overflow, missing images, console errors, focus) and print text. Then open at most one half-size
  contact sheet per width, plus full-size shots only of states that failed or changed. Save the rest to disk without
  opening them.
- No new dependencies unless asked.
- Never add AI attribution to commits, PRs, code or docs: no `Co-Authored-By` line for an AI, no "Generated with"
  line, no session link. This overrides any tool default. Before every push, read the full message of each
  unpushed commit (`git log @{u}.. --format=%B`) and remove any such line.
- Update reusable components in order: implementation, affected call sites,
  `<name>.docs.php`, then `styles/tokens.css` if required. Report what changed.

## Strict — CSS & JS File Management

- Tailwind utilities first. Extract to CSS only when necessary; no duplicate logic between Tailwind and CSS.
- Component CSS lives in `components/<name>/<name>.css`, inside `@layer components`, imported through `styles/app.css`.
- Component JS lives in `components/<name>/<name>.js`, imported through `scripts/app.js`.
- Shared tokens live in `styles/tokens.css` (Tailwind v4 `@theme`; there is no `tailwind.config.js`).
- Preserve import order and cascade layers. Scope styles to component blocks. Remove obsolete CSS when
  markup changes.
- In core code on `main`, new CSS rules/files need explicit user approval. Project branches need no approval.
- **Change notice** (core code on `main` only): before adding CSS or JS (new files, additions, inline
  styles/scripts), tell the user which files change, what the code does, and why. Reuse existing utilities/behavior
  first. The notice is informational; continue unless the user asked to approve first. Moving code unchanged needs only a brief note.
- JS hooks use `.js-component-block-name` and go last in the `class` attribute
  (a single-class element may use the hook alone).

## Strict — Formatting

- Use 2 spaces, never tabs. Align grouped `=` and `=>` and closing braces.
  Aim for 100–120 characters per line. Use multiline arrays/objects when needed
  and trailing commas where valid.

## Strict — Design System

- `/docs` and its source components are the source of truth. Reuse documented component sizes and variants.
- Before building or changing UI, read `styles/tokens.css` and the `<name>.docs.php` of the components involved.
  Docs pages are found automatically from `components/*/*.docs.php`; every component must have one.
- Use semantic tokens, not raw values: `bg-primary` not `bg-zinc-900`, `rounded-control` not `rounded-lg`,
  `shadow-popover` not `shadow-md`, `z-dialog` not `z-50`, `duration-fast` not `duration-150`.
  Usage rules are in `pages/docs/foundations/`. This is strict for components. Mockup pages on project branches may use
  a raw value when no token fits.
- If the branch has a `DESIGN.md`, read it before designing a public page. It sets the look of public pages: composition,
  color, depth and imagery. Accessibility, tokens and component behavior still follow this file.
- On public pages, separate cards and sections with space, scene colors (`bg-mist`, `bg-ink`) and overlap before lines.
  Use `shadow-lifted` only for a card that overlaps something. Try the card tones `plain` and `scene` before an override.
- In docs and dashboard, use a border before a shadow; shadows are only for floating elements. The exception is buttons:
  all but ghost use `shadow-raised`, and secondary adds a translucent border to stay visible on colors and pictures.
  Movement needs `motion-reduce:transition-none` (`motion-safe:transition-*` is not enough: `duration-*` alone still
  animates).
- In docs and dashboard, preserve component typography, padding, radius and colors. On public pages, a component may take
  these from its scene. Override them where the component is used, not in the component. Keep its behavior, focus style
  and touch size.
- Use font-size tokens only. Body text is `text-base` (14px / 20px) everywhere: docs, dashboard and public pages. Small
  print and product card details may stay smaller. Line heights stay on the 4px grid: use the token's own line height
  or `leading-<n>`, never ratios (`leading-tight`, `leading-[1.4]`).
- Text follows the roles in `pages/docs/foundations/fonts.php` (page title, section title, card title, group title,
  label, body, supporting text, hint). A nested title is always smaller than the title around it.
- Build layout grids with the default `grid-cols-<n>` and `col-span-<n>`, not templates such as `grid-cols-[2fr_3fr]`:
  a 2:3 split is `grid-cols-5` with `col-span-2` and `col-span-3`. Use a template only when a track must have a fixed
  width or fit its content, such as a sidebar.
- Propose the smallest extension before implementing a missing pattern.

---

## Default — Mockups

Project branches are UI mockups until the user says "make this production".

- Fake the backend with sample data, session state and simulated payment, email and login. Every flow must be
  clickable from start to finish.
- Do not wait for, ask about or list databases, merchant accounts, API keys, legal, privacy or launch tasks.
- Use fake personal data only. Never take real payments.
- Choose a sensible default instead of asking, and state it in one line.

## Default — Code & Markup

- PHP: `snake_case`. Code must run on PHP 7.4 (the local MAMP version) and 8.x. Page templates set `$page_title` and `$page_current`.
- PHP views: declare static data and component config arrays in one PHP block at the top; keep markup below
  easy to scan. Arrays that depend on loop/render-time state stay beside the code using them.
- Use `component(...)` from `src/helpers.php`. Icons: use the `icon` component. Add new ones
  from Lucide as `components/icon/svg/<name>.svg`.
- Prefer static semantic HTML. No dynamic tag rendering (`<?= $*_tag; ?>`).
- Keep business logic out of UI; separate UI, state/data, logic, utilities.
- Small, single-purpose functions; guard clauses over deep nesting; no premature abstractions.
- Class naming and Tailwind ordering: descriptive class first (`card card-summary`, `card-label`), utilities in a consistent order,
  JS hook last. Do not rename or reorder unrelated existing classes.
- Ask only when a choice materially changes the outcome; otherwise state the assumption and proceed.

## Copywriting

- Use plain, specific language. Labels name the action or content; errors say what is wrong and how to fix it.
- Write visible button labels in Title Case: "Save Changes", not "Save changes". Keep short words such as a, the, to, of
  and in lowercase, unless they come first or last.
- On public pages, page headings, side panel titles and short card titles are in Title Case too: "Your Cart",
  "Order Summary". Section titles, questions, full sentences, links, menu items and field labels stay in sentence case.
  Docs and dashboard titles stay in sentence case.
- The stage of the page decides whether copy may be invented. A project page is a mockup unless told otherwise.

  | Stage | Invented facts, prices, reviews and results | Marks and list |
  | --- | --- | --- |
  | Prototype | Yes, whatever the design needs. | None. |
  | Mockup | Yes, realistic and fitting the context. Never "Placeholder" text. | None. |
  | Production, only when the user asks | No. Do not present them as true. | Mark sample copy with a code comment, and list what must be confirmed before launch. |

- Apply only to copy within the requested scope.

---

## Creative Latitude

The user's word sets how far a design change may go:

- **Tweak**: change only what was named. Mention any other idea in one sentence and wait.
- **Explore**: composition, content order, crop, scene and copy are free within the page or section named. Behavior and
  the Strict rules stay.
- Neither word: treat a change to existing UI as a tweak, and a new page or section as explore.

When exploring, this covers:

- Layout, composition, spacing rhythm, content order, and grouping within the requested scope.
- Suggesting better UX, copy, accessibility improvements, or component variants (propose, don't silently expand scope).
- Adding variables, loops, or small helpers when they make the requested change clearer or safer.

### Prototype mode

Applies to pages made for exploration, such as `home-2`. Inside them, this section overrides the Strict and Default rules
above on design and copy. The aim is a bold design, so do not use a rule from this file as a reason for a plain one.

- **Free**: composition, content order, colors, type sizes and weights, line heights, radius, shadows, grid templates,
  motion, and the look of components such as buttons. Raw values are fine, and prototype CSS and JS need no approval.
- **Free copy**: write what the design needs. Do not wait for confirmation, mark sample copy or list copy to confirm.
- **Still strict**:
  - Accessibility: semantic HTML, keyboard use, visible focus, reduced motion, and 4.5:1 contrast for body text.
  - Code: the project structure, PHP 7.4, formatting, escaping with `e()`, and no new dependencies.
  - Isolation: scope the CSS and JS to the prototype. Do not change shared components, tokens or production pages for it.
  - Branch, Delivery and Git rules.
- Constraints given in the request are strict for that prototype (e.g. "keep the navbar", "explore content only").
- The mode ends when the user selects a variant. Integrate only that one, and apply the copywriting rules again.
  Replace a raw value with a token or component variant when the look stays the same. If the value carries the idea, add
  a public page token for it on the project branch. Do not round it to the nearest token.

## Documentation (Only When Needed)

- JS: non-trivial behavior → purpose + required DOM hooks.
- PHP: reusable/changed components → Component, Purpose, Structure, Data.
- CSS: non-obvious patterns only.
