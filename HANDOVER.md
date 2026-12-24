# Handover: Acuan design system

Status on 25 December 2026. Rules live in `AGENTS.md`; this file covers status, decisions, gaps and next steps.
Update it when a gap closes, and delete it when none are left.

## Summary

- [Foundations](http://localhost/acuan/docs/foundations) has an overview and 17 topics.
- [Components](http://localhost/acuan/docs/components) has an overview of all 46 components, by group.
- Gaps 1–5 and 16, the page review, and the four next steps from the earlier handover are done.
- [Design system](http://localhost/acuan/docs/overview) sums up every color, text role, spacing token and component on one
  page. It reads `styles/tokens.css` and the docs files. Text roles live in `pages/docs/partials/typography.php`.
- The [token index](http://localhost/acuan/docs/foundations/tokens) lists every token and reports missing ones.
- Every component page has a demo with Preview and Code tabs, usage, anatomy, accessibility, examples, props, related
  components and "On this page". The keys of a docs file are explained in `pages/docs/component.php`.
- [Field](http://localhost/acuan/docs/components/field) was rewritten on 25 December 2026, with an example for every form control.
  Switch, slider, field group and separator are new. Radio and checkbox have a `card` variant, input styles `type="file"`,
  and input, select, textarea and slider take an `orientation`.
- [Dialog](http://localhost/acuan/docs/components/dialog) was extended on 25 December 2026: five sizes, a title and buttons that
  stay in view, and an optional close on an outside click. Image, video and lightbox are new, in the group Media.
- [Accordion](http://localhost/acuan/docs/components/accordion) is new, in the group Layout. It uses native `<details>`, so it
  needs no JavaScript. One item is open at a time unless `multiple` is set.
- [Drawer](http://localhost/acuan/docs/components/drawer) is new, in the group Feedback. It opens from any of four sides and
  uses the behaviour in `dialog.js`.
- [Button group](http://localhost/acuan/docs/components/button-group) is new, in the group Actions. It joins buttons, menus, inputs and selects.
- [Avatar](http://localhost/acuan/docs/components/avatar) and avatar group are new, in the group Data display.
- [Message](http://localhost/acuan/docs/components/message) is new, in the group Data display. It covers the message row and its
  bubbles in one component, without reactions. Its actions can open a tooltip.
- [Empty](http://localhost/acuan/docs/components/empty) is new, in the group Feedback. It covers the empty part of gap 9.
- [Quiz](http://localhost/acuan/docs/components/quiz) is new, in the group Forms. It asks one question at a time, based on the shadcn/ui
  questionnaire, without letter or number shortcuts and without animation. It does not score answers.
- [Sidebar](http://localhost/acuan/docs/components/sidebar) is new, in the group Layout. It collapses to icons or out of
  view. The docs and dashboard layouts still use `layouts/partials/sidebar.php`.
  In the docs, that menu has a finder that filters the links by name (`layouts/partials/sidebar.js`).
- [Status](http://localhost/acuan/docs/components/status) is new, in the group Data display. It is a dot with a label, based on
  shadcn.io, without animation.
- [Popover](http://localhost/acuan/docs/components/popover) and [input group](http://localhost/acuan/docs/components/input-group)
  are new. Tooltip is for a short note, popover for a few fields, dialog for a longer task. Menu, tooltip and popover each
  have their own positioning code.
- [Input number](http://localhost/acuan/docs/components/input-number) is new, in the group Forms. It is based on shadcn.io and
  uses the native number input inside an input group, without drag to change, mouse wheel or formatted values.
- [Input password](http://localhost/acuan/docs/components/input-password) is new, in the group Forms. It is based on shadcn.io,
  without sizes, auto-hide or a Caps Lock notice. It shows asterisks through a one-character font
  (`public/fonts/password-mask.woff2`, token `--font-mask`), because CSS cannot change the browser's own dots.
- [Tooltip](http://localhost/acuan/docs/components/tooltip) is new, in the group Feedback. It opens on hover or on click, set
  with `open_on`. It is based on the shadcn.io toggle tooltip.
- [Comparison](http://localhost/acuan/docs/components/comparison) is new, in the group Media. A divider shows more of one
  version or the other, by drag, hover or keyboard. It is based on shadcn.io, without right-to-left support.
- [Shimmer](http://localhost/acuan/docs/components/shimmer) is new, in the group Feedback. It is moving light on status text,
  based on shadcn.io, without a choice of angle. It is the first component with its own CSS file.
- [Data list](http://localhost/acuan/docs/components/data-list) is new, in the group Data display. It shows the labels and
  values of one record, based on shadcn.io. Labels share one column (subgrid), so values line up without a set width.
- [Nav menu](http://localhost/acuan/docs/components/nav-menu) is new, in the group Actions. It is a row of links with dropdowns of
  links, one level deep. It uses the positioning in `popover.js`. A mega menu is not built.
- The home page holds content from the Wireland project for now. Acuan is brand-neutral, so move it to that project's copy.
- What remains waits for a feature or an owner decision. See [Open gaps](#open-gaps).
- Acuan started on 25 December 2026 as a copy of the `rr-clinic` project, without its branding.
- `public/fonts/menlo-regular.ttf` is not in git because it is an Apple font without a redistribution license.
  A fresh clone falls back to the next mono font. Choose an openly licensed font before publishing.

## Run it

| Task | Command or URL |
|---|---|
| Site, dashboard and docs (MAMP) | `http://localhost/acuan/`, `/dashboard` and `/docs` |
| Watch CSS and JS | `npm run dev`. The owner usually has it running, so check before starting another. |
| Production build | `npm run build`. Only when the owner asks (see `AGENTS.md`). |
| Check the tokens | `php scripts/check-tokens.php`. Exits with 1 when a token is undocumented. |
| See PHP errors | `APP_DEBUG=1 php -S localhost:8000 -t public`. MAMP shows a blank page on errors. |

## Decisions

**Made by the owner**
- Plain PHP and Tailwind v4, written fresh. Do not bring back the old project's structure or routes.
- A component's CSS sits in its own folder, not in `styles/`.
- Zinc for the interface and indigo as the accent: primary actions, checked, selected and focus. Secondary and
  ghost buttons and hover stay neutral. There is no logo yet.
- 14px body text, and line heights on a 4px grid.
- Hanken Grotesk for text, loaded from Google Fonts (changed from Outfit), and a hosted mono font.
- Three text colors: `text-strong` for headings, labels, fields and important text, `text-body` for body text,
  `text-muted` for metadata. Text on a filled color is `text-on-primary`, `text-on-danger` or `text-on-inverse`.
- Dividers have three densities, based on the Wireland design page.
- Control heights are 28, 36 and 44px. Cards have 16px padding by default, 24px as an option.
- Docs show token data in rows, one token per row, not in a grid of columns.
- Paddings, gaps and margins have tokens. Components use them instead of numbers.
- The project is UI only: no logins or personal data. Plain PHP stays; Laravel is not needed.
- The interface is in English.
- There are two areas: a public site and a dashboard.
- Acuan is the main repo for the design system. Projects copy it as a starter and note the version they used.

**Made by the assistant, open to change**
- `field` borders (input, select, textarea, checkbox, radio) are zinc-300 and `control` borders are zinc-400, by the
  owner's choice, so inputs and buttons look different. That is about 1.5:1 and 2.6:1 on surface, below the 3:1 in WCAG 1.4.11.
- Menlo (Regular only) as the mono font, and Lucide for icons.
- All values for radius, shadow, motion and layers, and the text roles.
- `text-muted` is zinc-500. It passes 4.5:1 on background and surface, but not on muted (4.39:1).
- Selected is indigo-100 and hover is zinc-200. They are close in lightness, so every selected item also needs a
  line, a check or a darker edge.
- The docs menu is an exception, by the owner's choice: the current page has a neutral fill, with heavier, darker text
  as the second cue. It uses the `nav-subtle` variant of link. The dashboard menu keeps `nav`.
- Dashboard content is at most 1280px wide.
- Buttons use the hand cursor, like links.
- Disabled buttons turn grey, like disabled fields. They no longer fade.
- Menu and dialog use the native popover and dialog elements, so they need a browser from about 2024 or later.
- Slider uses the browser's own range input with the accent color, so its look differs a little between browsers.
- Responsive fields follow the width of their field group (448px), not the screen. They need a field group around them.
- An example in a docs file can set `component` to show another component. The overview page skips those examples.
- Dialog left out corner positions, a transparent backdrop and a choice of animation. A dialog always blocks the page, so
  a small panel in a corner would look optional when it is not. For a side panel, use drawer.
- In a dialog the main action comes first, on the left, as in a form.
- `overlay-strong` (zinc-950 at 95%) is for the lightbox only.
- Accordion animates its height, an exception to the motion rules, because the content below has to move with it. Browsers
  without `interpolate-size` open it at once. Arrow keys do not move between items.
- Shimmer loops for 1 to 3 seconds and animates the background position, an exception to the motion rules, because it shows
  work in progress and the band has to stay inside the letters.
- Image, video and lightbox play and show files only, not YouTube or similar players.
- The files in `public/samples/` were made for this repo, so they have no license terms. They are for the docs only.
- Forms validate when sent, then recheck a field with an error on every change.

## Open gaps

The numbers come from the earlier list.

| # | Gap | When |
|---|---|---|
| 9 | No pattern for loading or failed content. Only the button has a loading state, and Shimmer covers status text. For empty content, use Empty. | With the first data list. |
| 11 | Only status colors exist. A calendar would misuse them for services or staff. | When a calendar or chart is planned. |
| 12 | No format for dates, times, prices or phone numbers. | With the first real content. |
| 13 | No logo or photo rules. `public/favicon.svg` is temporary. | When the brand is ready. |
| 14 | No dark mode. | Only if requested. |
| 15 | Print and high contrast are not checked. | When a page needs printing, such as a receipt. |

**Not proven yet:** no component uses `shadow-raised`, or the z-index tokens other than `z-tooltip`
(the skip link). Native dialogs and popovers ignore z-index. Expect to adjust these with the first toast
or sticky header.

## Known issues

- **Placeholder content:** the home page, `/dashboard` and `/dashboard/example-form` hold sample content.
- **`/docs` and `/dashboard` are public** if deployed. They are hidden from search engines only. Decide whether to
  block them in production.
- **PHP 7.4** in MAMP no longer gets security updates. The code also runs on 8.2, which MAMP has installed.
- **Tests:** only the token check is automated.
- **Fieldset with checkboxes:** `required` adds the text only. HTML has no “choose at least one” rule, so check it
  on the server.

## What was checked, 24 December 2026

- Every page in Chrome at 320, 375, 640, 768, 1024 and 1280px: no sideways scrolling, duplicate IDs, skipped headings,
  broken label references or console errors.
- Keyboard: skip link, mobile navigation, alert dismissal, menu keys, a menu inside a dialog, Escape order and focus
  return.
- Forms: summary, field errors, recheck, loading, and that a form is sent only once.
- Touch sizes, reduced motion, and type sizes compared with their tokens.
- PHP syntax and the token check on 7.4 and 8.2.
- 25 December 2026, for the form components: 15 pages in Chrome at the same widths, with mouse and touch. No sideways
  scrolling, duplicate IDs, broken references or console errors. Slider and switch keys, form reset, validation and
  reduced motion work. Syntax and token check pass on 7.4 and 8.2.
- 25 December 2026, for dialog, image, video and lightbox: 9 docs pages in Chrome at the same widths, with every dialog
  open. No sideways scrolling, duplicate IDs, broken references or console errors. Focus, Escape, outside clicks, form
  validation, arrow keys, video pause and reduced motion work. Syntax and token check pass on 7.4 and 8.2.
- 25 December 2026, for accordion: its docs page in Chrome at 320, 768 and 1280px. No sideways scrolling or duplicate IDs.
  Clicks, Tab, Enter, Space, the height animation and reduced motion work. Syntax and token check pass on 7.4 and 8.2.
- 25 December 2026, for comparison: its docs page in Chrome at 320, 375, 768 and 1280px. No sideways scrolling, duplicate IDs
  or console errors. Mouse drag, hover, keys, touch drag and page scroll by touch work. Syntax and token check pass on 7.4
  and 8.2.
- **Not checked:** Safari, Firefox, Windows, real phones, screen readers, forced colors, and the production build.

## Next steps

1. Owner: review the assistant's decisions above, and `/dashboard` for the layout.
2. Decide what the dashboard shows first. That feature will close gaps 9 and 12.
3. Run the production build before deploying.

## Traps

- Do not give a `--spacing-*` token the same name as a `--container-*` token. `max-w-*` reads both.
- `text-muted` (zinc-500) and `bg-muted` (zinc-100) are different tokens: `--text-color-muted` and `--color-muted`.
- The layouts set `text-body`, so headings and labels need `text-strong`. On a filled or status color they inherit.
- `text-base` is **14px** here, not Tailwind's 16px. Adjust markup copied from elsewhere.
- `leading-tight` and similar do not exist. Use `leading-5`, `leading-6` and so on.
- Tailwind only finds full class names. `'bg-' . $name` will not work. It does not scan `src/`.
- A new token also needs an entry in `pages/docs/partials/token-metadata.php`. The token index shows what is missing.
- A new foundation page needs a file in `pages/docs/foundations/` and an entry in a group in `foundation_groups()` in `src/docs.php`.
- The order of the `init_` calls in `scripts/app.js` matters. The reason is in the file.
- Set `outline-ring` without `focus-visible:`. Otherwise `transition-colors` animates the focus outline.
- `npm run dev` leaves unminified files in `public/build/`, which git ignores. Run the production build when deploying.
