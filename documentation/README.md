# Acuan development

[Open the local dashboard](http://localhost/acuan-main/development) · [Edit the roadmap](roadmap.php)

Track work on the design system in `main`. With a different local setup, open `/development` under the
app's base URL. The route is available to loopback requests only. Keep sensitive information out of the roadmap.

## Update progress

1. Edit the sprint name, review date and tasks in `roadmap.php`. Put the most important work first.
2. Set each task to `planned`, `active`, `blocked` or `done`. Include the reason for a block in the detail.
3. List the work in a task under `work`, one line per item. Use one task per component.
4. Give each task the next free `code` for its type: `COMP-` for a component, `REV-` for a review,
   `BLOCK-` for a block. Keep the code when the task moves, and never reuse it.
5. Once the work has a page, add its path under `link`, such as `docs/blocks/ecommerce/receipt`. The dashboard links
   to it, so people can see the latest version.
6. Record the result of a completed task in its detail. Refresh the dashboard to check the totals.
7. Keep future work under `later`. Move it into `tasks` when it enters the sprint.

Each sprint task has equal weight. Only completed tasks count toward the percentage.
The dashboard reads the saved file on every request. Git commits do not change task status automatically.

## Font preview

Choose a sans font on the dashboard or in the Showcase to see it on every page. The choice stays in
`localStorage`, in this browser only, until you go back to the current token. To keep a font, copy the
line into `styles/tokens.css`, and the link into `layouts/partials/head.php` when the picker shows one.
Add fonts to the list in `layouts/partials/preview-fonts.php`. Like the dashboard, it works on loopback requests only.

## Studio

[Open the studio](http://localhost/acuan-main/docs/studio) to try a brand on a wall of patterns: font, text size,
primary color, neutrals, corners, spacing and shadows. It starts from `styles/tokens.css`, keeps the draft in
`localStorage` and never edits files. **Export** gives three things to hand over:

- `DESIGN.md`: the direction, tokens, type roles, components, rules and a checklist, for an agent to follow.
- `tokens.css`: a complete replacement for `styles/tokens.css`.
- A prompt that tells an agent how to apply both on a project branch.

Keep the exported files on the project branch, because `main` stays brand-neutral. The code is in `pages/docs/studio/`:
`color.js` does the color math, `tokens.js` turns the controls into tokens, `design-md.js` writes the files and
`studio.js` runs the page. A new token appears in the export once it is in the token index.

The preview shows `/docs/patterns`. Each pattern is one file in `pages/docs/patterns/`. To add one, create the file and
put it in a band in `pages/docs/patterns.php`. A band has three columns, for cards of 1/3 and 2/3, or two, for halves. A
span of 3 fills the full width, for the top of a page. Every card keeps its own height, and `masonry.js` moves a later
card up to fill a gap. Keep every pattern complete on its own. What opens above a page, such as a dialog, goes in
`$overlay_bands` and uses the `preview` of its component, so it shows open. The component usage table under the wall
reads the pattern files, so it updates by itself.

People come from `pages/docs/partials/sample-people.php`: a name, sex, age, race and look for each picture. Call
`sample_person('aisyah')` instead of typing a name beside a picture.

## Glow editor

[Open the glow editor](http://localhost/acuan-main/docs/studio/glow) to shape the lights of the `glow` component. It
starts from a preset, keeps the draft in the address, and gives the component call, or HTML and CSS for another page.
Presets are in `components/glow/presets.json`. `glow-state.js` and `components/glow/backdrop.php` write the same markup,
so change both together.

## New components

Track proposals under `components` in priority order. Each name maps to a priority, status and use case.
Use the same statuses as sprint tasks. Mark a component done after its implementation, docs and checks
are complete. The component count is independent of the current sprint and its status filters.

## UI review

Check the documented variants, keyboard focus, reduced motion and responsive layout.
Record the affected page, observed behavior and expected result. Track implementation separately from review.
Keep project-specific requests on their own branches.

## Future UI showcase

Let people browse and try component variants on one page. Group demos by component and choose
the desktop column count per group. Keep the current Components and Foundations docs intact.
The existing Showcase continues to demonstrate complete screens. This gallery is separate from
the blocks library and does not delay work on blocks.

| Reference | Desktop columns | Reason |
| --- | ---: | --- |
| [Input](https://shadcnspace.com/components/input) | 3 | Compare compact controls side by side. |
| [Accordion](https://shadcnspace.com/components/accordion) | 1 | Leave room for expanded answers. |
| [Alert](https://shadcnspace.com/components/alert) | 2 | Keep messages and actions readable. |

On small screens, stack demos on small screens, reuse live examples from component docs and
link each group to its existing documentation for code and props. Give repeated controls unique IDs
and isolate form groups so interacting with one demo cannot change another.

## Phase 2 · Blocks library

This phase runs beside the remaining UI review tasks. Fix a component problem in the component, not in the block
that found it. Each block is one task under `blocks` in [the roadmap](roadmap.php), in its group. These tasks have the
same fields as sprint tasks, and their own count on the dashboard.

A block is a reusable page section composed of Acuan components and tokens. Use
[Shadcn Space](https://shadcnspace.com/blocks) as a reference for browsing by use case.
Keep layouts original, brand-neutral and compatible with PHP 7.4 and Tailwind.

1. Build the library together with the Product listing, then finish Ecommerce: Cart summary, Product detail, Checkout
   and Receipt.
2. Build Marketing. Assemble the six sections into one landing page to check spacing, heading order and navigation
   across sections.
3. Expand into Dashboard UI and Applications. Add variants when a different layout solves a distinct use case.

[Open the library](http://localhost/acuan-main/docs/blocks). Each block is one file in
`pages/docs/blocks/<group>/<name>.php`, with its sample data on top. To add one, create the file and describe it in
`block_groups()` in `src/docs.php`: what it is, when to use it and when not to. A group shows once it has a block.
Each block has its own docs page at `/docs/blocks/<group>/<name>`, and the page of a group lists its blocks.
The Code tab reads the file, and so does the list of components. The preview is the block without the docs around it,
at `/docs/blocks/<group>/<name>/preview`, so its breakpoints follow the width of the frame.
A block with several looks sets `$view` at the top of its file and lists them as `views`. Each gets its own preview.
A block that needs JavaScript has a file with the same name beside it, loaded in `scripts/app.js`. Say so at the top of
the block, because the Code tab shows only the PHP.

Login and Register share `_account.php` and `account.js`. The Code tab expands a local partial when its entire
line is `<?php require __DIR__ . '/_account.php'; ?>`. This works for files beginning with an underscore in
the same directory, one level deep. Keep the JavaScript import when copying either demo.

Use the sprint status names for each block. Mark it done once its preview and copied example work
with keyboard navigation, visible focus, reduced motion and layouts checked at 390px and 1440px.

See the [component review](component-review.md) for the catalog comparison and scope decisions.
Entries in `consider` are proposals. Move one into `components` when it joins the plan.
