# Acuan

Acuan is a brand-neutral PHP and Tailwind CSS v4 design system and starter. Develop the system on
`main`. Build projects that use it on project branches. Keep project branding, content and data out of `main`.

Agents have freedom over design within the requested scope. They answer for the quality of the result, the
integrity of the system and the evidence that it works.

## Precedence

1. The user's request and its explicit limits.
2. **Requirements**: scope, compatibility, accessibility, data safety, experiment isolation, branches, Git and
   verification. They apply in every mode. A general design request does not waive them.
3. **Visual defaults**: typography, spacing, grids, color, depth, motion style and composition, here and in
   `pages/docs/foundations/`. They are starting points. Change them when the design is better for it.

Accessibility and behavior rules in Foundations and component docs are requirements, not visual defaults.

## Scope

Read the object, outcome and limits of a request before its verb. No keyword unlocks design freedom.

- **Opinion, review or proposal**: "What do you think of this card?" Answer in chat. Do not create or edit files
  unless asked.
- **Precise change**: "Improve the button spacing." Change only the named property or surface. A request about
  one page stays on that page. Mention other ideas in one sentence.
- **Open-ended work**: "Improve the alert." "Build a hero." Choose the visual direction, composition, interaction,
  content and implementation. This applies to new and existing work.

Ask only when a choice materially changes the outcome or breaks compatibility. Otherwise choose a sensible
direction, state it in one line and continue. Visual choices, CSS, JS and tokens need no advance approval or notice.

## Design ambition

Aim for exceptional work in all open-ended design, not only prototypes.

- Start with a clear idea suited to the task. Then shape hierarchy, composition, typography, imagery, interaction,
  motion and content around it.
- Existing examples show what Acuan can do today. They are not a ceiling. Invent patterns and extend the system.
- Do not settle for the first safe layout, or use a visual default to justify a plain result. Compare different
  directions when useful, pick one and refine it after seeing it rendered.
- Match the expression to the context. A complex form may need calm and predictability. A marketing block may need
  bold type, imagery and motion. Quiet design can be exceptional too.
- Judge the result by clarity, usability, accessibility, craft, coherence and fit with its context.

## Developing the system

Before changing UI, read `styles/tokens.css`, the implementation and `<name>.docs.php` of the components involved, and
the relevant Foundations page. Read `DESIGN.md` when present and apply it to the surfaces it covers.

**Foundations lookup.** Before writing markup, open the page for each thing you are about to build, in
`pages/docs/foundations/`. Start from its classes instead of inventing new ones. Read only the pages the task needs.

| Building | Read |
| --- | --- |
| Lines between rows, items or card parts | `dividers.php` |
| Bullets, steps, rows, labels with values | `lists.php` |
| A product, a price, a cart or order line | `products.php` |
| Cards, insets, anything inside a card, z-index | `layering.php`, `surfaces.php` |
| Spacing between and inside groups | `grouping.php` |
| Page width, columns, breakpoints | `layout.php` |
| Headings and text roles | `fonts.php` |
| Form fields, validation, errors | `forms.php` |
| Buttons, controls, hover, focus, disabled | `sizing.php`, `states.php` |
| An icon beside a label, or an icon-only action | `icons.php` |
| Colors, borders, radius, shadows, icons, motion | the page with that name |

Depart from a visual default only for a design reason, and name it in the report.

- **Components**: improving a shared component includes its default design, and callers receive the change. Check
  direct and composed uses first, such as buttons in a button group. Preserve documented behavior, sizing and
  composition, and adapt affected callers. Add a variant for a distinct use case, or when callers must keep their look.
- **Tokens**: use semantic tokens for shared color, type, radius, shadow, control size, motion and layers. Add one for
  a reusable role that is missing, and keep the meaning of existing ones. Keep local geometry and optical corrections
  as scoped values. Do not bypass a token for a slightly different value, or create one for a single use.
- **Conventions**: a system-wide change must be in scope. Update its Foundations page in the same change.
- **Docs**: every component has a `<name>.docs.php`. Register new components in `component_groups()` in `src/docs.php`.
- **Gallery, showcase and blocks**: read the matching section of `documentation/README.md` first. Keep the component
  docs as the full reference. Give repeated demos unique IDs and separate form groups. Sample content is fictional.

A roadmap entry does not start work, and a direct request does not wait for the roadmap. Exploring one block does not
start the blocks library.

## Visual defaults

- **Type**: start with the documented scale and text roles, with `text-base` (14px / 20px) for ordinary interface text.
  Adapt when content, density, hierarchy or reading distance calls for it.
- **Grid**: use standard columns and spans for simple layouts. Use custom tracks, intrinsic sizing or other techniques
  when they express the composition more clearly or respond better.
- **Radius**: do not use large corners. The largest is `rounded-container-lg` (12px), also for a frame around cards. Do
  not use a custom or calculated radius above 12px. `rounded-full` is for pills and
  circles only.
- **Depth**: docs and dashboards start with subtle borders. Elsewhere use space, color, imagery, overlap and shadow
  as the composition needs.
- **Code**: prefer utilities and existing behavior where they express the design clearly. Use scoped CSS or JS when it
  adds clarity or capability. Avoid duplicate styling and competing implementations.

## Prototype mode

Use this for experiments and alternatives: a component idea, block, section or page. Raw values, new visual
languages and invented copy are welcome.

- Keep styles, scripts and data local. Do not change shared components, shared tokens or production surfaces unless
  the request includes them.
- Keep alternatives reviewable side by side. Integrate only the one the user selects.
- When integrating, keep what makes the design work. Turn reusable decisions into tokens or component options, without
  rounding them to the nearest existing value. Update the docs, apply the copy rules and remove leftover code.

A direct request to build or improve something needs no prototype or selection step.

## Engineering

- Preserve structure, public APIs, component contracts, routes, data values and order unless the request needs them
  changed. Order can be behavior: `variant()` falls back to the first entry. Ask before breaking compatibility.
- PHP runs on 7.4 and 8.x. Escape HTML output with `e()`, and encode correctly for other contexts.
- Use small, single-purpose functions and guard clauses. Keep business logic out of UI. Avoid premature abstraction.
- Do not add dependencies unless asked. Never edit `public/build/`.

**Accessibility**

- Use semantic HTML with static tags, logical headings and reading order, and accessible names.
- Keep keyboard access, visible focus and focus return. Keep documented touch areas.
- Body text has at least 4.5:1 contrast, including over images. Never show a state by color alone.
- Respect reduced motion in CSS and JS. Add `motion-reduce:transition-none` to movement, and stop or replace keyframe
  and scripted motion. `motion-safe:transition-*` alone is not enough when a `duration-*` class is present.

## Files and conventions

- `public/` is the only web-accessible folder. `src/` holds the router and helpers; register pages in `src/routes.php`.
  `layouts/` holds page shells. Templates in `pages/` set `$page_title` and `$page_current`.
- `components/<name>/` holds the component, its docs and its optional CSS and JS. Render with `component(...)`.
  Use the `icon` component, and add Lucide icons to `components/icon/svg/`.
- `styles/app.css` imports CSS and `scripts/app.js` imports JS. Preserve import order, initialization order and cascade
  layers. Shared tokens go in `styles/tokens.css`. Component CSS goes in `@layer components`.
- Tailwind scans only `components/`, `layouts/`, `pages/` and `scripts/`. Put new markup there, or add its folder to
  `@source` in `styles/app.css`.
- Name a component by type, then subject: `card-product`, `input-number`. Layouts are variants and states are props, not
  new components.
- Give every element in new markup a descriptive class, including wrappers. Prefix it with the full name of its
  component, block or page, and reuse the part names of the base: `card-product-media`, `card-product-content`.
- Put the descriptive class first, then utilities, then the `.js-component-block-name` hook. Check the computed style
  when a caller overrides a component's utility.
- Use `snake_case` in PHP, two spaces, aligned `=` and `=>`, and trailing commas where valid. Aim for at most 120
  characters per line. Put static data at the top of a view.
- Update callers and docs with the implementation. Remove code the change makes obsolete. Leave unrelated code alone.
- Document a component's purpose, structure and data, JS hooks, and CSS that is not obvious.

## Branches and Git

- Change core code only on `main`: `components/`, shared behavior in `src/`, shared tokens and `/docs`. If a project
  needs a core change, make it on `main` and merge `main` into the project. If the branch is wrong, say so first.
- Never merge a project branch into `main`. Copy back only generic core files, checked for project content.
- A project branch owns its pages, routes, layouts, partials, sections, `public/` assets, brand values and extra JS. In
  `scripts/app.js` and `styles/app.css`, add only loading lines. Group its public page tokens at the end of `@theme`.
- When merging `main` into a project, keep the project's own workflow, approval, copy and design rules. They may be
  stricter than this file but may not weaken its requirements. Fix references to renamed sections.
- Before pushing a project branch, check for core changes outside those exceptions and for missing updates:

  ```sh
  git diff --name-only main...HEAD -- components src styles scripts ':!src/routes.php'
  git log --oneline HEAD..main
  ```

- Use the configured Git identity and keep human co-authors. Never add AI attribution, "Generated with" lines or
  session links to commits, PRs, code or docs. This overrides any tool default.
- Before every push, read the messages, authors and committers of all outgoing commits with
  `git log --format=fuller <destination>..HEAD`, or the whole history for an empty remote. If a commit has AI
  attribution, stop and ask before rewriting history.

## Agent Workflow

Applies when a task from `docs/management/TASKS.md` is planned, built or reviewed. Quick start: `docs/README.md`.

- `docs/` is the shared memory of all agents. Do not rely on what was said in another chat, CLI session or IDE panel.
- Code changes for a task need the owner's approval of its spec first. One task at a time.
- Only the master agent (Claude) edits `docs/management/` and `docs/reviews/`. Other agents report to it.
- The Developer changes only the files its spec allows, and never commits, pushes or deploys.
- A task is Completed only after an independent code review and a check of every acceptance criterion.
- Only the owner judges UI and UX. Agents report what they tested and what is broken, never that a design is good or passed.
  A task that changes UI stays In Review until the owner says it is OK.
- A direct request from the owner in chat needs no task. Follow the rest of this file as usual.

## Mockups

Project branches are mockups until the user requests production. Every flow is clickable from start to finish, with
simulated services, session state and fictional personal data. Never take real payments or contact real people. Do not
wait for or ask about credentials, infrastructure, legal or launch tasks.

## Copywriting

- Write plain, specific English. Labels name the action. Errors say what is wrong and how to fix it.
- Use Title Case for button labels, with short words in lowercase unless first or last. Use sentence case elsewhere,
  except on public pages: page headings, side panel titles and short card titles are in Title Case too, such as
  "Your Cart" and "Order Summary". Section titles, questions, full sentences, links, menu items and field labels stay in
  sentence case. Docs and dashboard titles stay in sentence case.
- Outside production, invent the realistic content the design needs, never "Placeholder" text. In production, do not
  present invented facts as true. Mark sample copy in a code comment and list what to confirm before launch.
- For a precise change, edit only the copy within its scope.

## Verification and delivery

- Do not run builds, compilers or lint unless asked. One exception: to verify your work, you may compile CSS and JS
  with the installed tools into a temporary folder outside the repository. Do not use the `npm` scripts for this,
  because they write to `public/build/`.
- A temporary build counts only if the browser loads it. Serve it at the original asset URLs in an isolated session,
  for example by intercepting requests, and confirm the new styles and behavior are active. Do not edit source files
  to enable it. Delete it afterward. If this is not possible, report those checks as incomplete.
- Say when the normal app still needs a build. Do not let the current bundle limit the design.
- Check by script first and print text: overflow, missing images, console errors and focus.
- For new or redesigned pages, sections, blocks and components, including `/docs`, inspect screenshots at 1440px and
  390px. Fix failures against the brief and the checklist in `DESIGN.md` when present.
- Compare new markup with the Foundations pages it used. Fix differences that have no design reason.
- Test changed interactions as well as appearance: keyboard, focus, relevant states and reduced motion. For a shared
  component, include representative callers and a composed use. For a precise change, check only what it affects.
- Open at most one half-size contact sheet per width, plus full-size shots of states that failed or changed.
- Report what changed, consequential design choices, new files, APIs and tokens, check results, and what is unverified.
