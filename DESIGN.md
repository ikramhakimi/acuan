# Design direction

Status: draft. Read this before designing a public page. `AGENTS.md` says how to build; this file says what it should
look like. It covers public pages only. The dashboard and `/docs` keep the existing neutral, bordered style.

## Prototype mode

Prototypes follow the idea and the principles below, not the values. See Prototype mode in `AGENTS.md`.

- Each prototype chooses its own colors. Paper, Mist and Ink are for finished pages, not a limit.
- Type may go past 80px, and buttons may take the scene's color.
- The memorable movement may be longer than 300ms, and may be there for atmosphere. Respect reduced motion.
- Write the copy, numbers and quotes the design needs. See the stages under Copywriting in `AGENTS.md`.
- If an image is missing, ask for it with a file name, size and prompt, and build the rest meanwhile.

## The idea

**A lit object in a colored room.** Each section is a scene: one color, one light source, one real object. The interface
sits quietly around the object.

- Health-tech gives the tone: calm, exact, human. One clear next step.
- E-commerce gives the subject: the product is large, real and close.
- Fintech gives the proof: live-looking interface pieces, such as a score, a plan or a match.
- Depth comes from color, light, scale and overlap. It does not come from outlines.

## What to borrow

Borrow the principle named here, not the brand, the artwork or the copy.

| Reference | Borrow | Leave |
| --- | --- | --- |
| [Hims](https://www.hims.com/) | Each section is one large rounded panel with its own color. The photo fills the panel, and translucent product cards sit on it. Buttons and labels take the panel's color. | The same section layout repeated five times. |
| [Numan](https://www.numan.com/) | One hue across the page: tinted background, dark ink section, saturated button. A product render much larger than its text. | The all-capitals headline. |
| [Noah](https://www.ofnoah.sg/), [Zoey](https://www.ofzoey.sg/) | A soft glow behind the main object. Small cards that overlap it. Light and dark sections in turn. A score as the hero image. | Tiny, faint labels. |
| [Stripe](https://stripe.com/en-my) | One vivid color moment on a quiet page. Working interface pieces shown on a gradient. Two-tone headlines. | The hairline grid and outlined tiles. |
| [AlignUI](https://pro.alignui.com/) | White cards lifted by soft, layered shadows. Careful small details. | The ruler lines, dashed dividers and gray palette. |

## Principles

### 1. Separate with color, not lines

Try these in order: space, a change of background, an overlap, a soft shadow. Use a line only for form fields, tables,
secondary buttons and focus.

- Do not outline cards, tiles, images or sections.
- Do not put a divider under a section heading.

### 2. Give each section a scene

A scene sets the background, the glow, the text color and the accent together. Everything inside the section uses it.

| Scene | Background | Use for |
| --- | --- | --- |
| Paper | `bg-background` | Reading, forms, details. The rest between stronger scenes. |
| Mist | `bg-mist` | Product stages, routines, help. |
| Ink | `bg-ink` | A doctor's statement, proof, the closing action. |
| Warm | Not chosen yet | People, clinic, care. Balances the cool primary. |

- Use at least three scenes on a landing page, and two on a product page.
- Never put the same scene and the same layout next to each other.
- Light panels are neutral: Mist is zinc-50, the lightest step of the gray used across the site. Let the object on it bring
  the color.
- Keep one saturated moment per page. More than one, and none stands out.

### 3. Start from an object

Choose the object before the layout: a product, a person, a result or an interface piece. If a section has no object,
make it plain text on Paper, or remove it.

- The object takes 40% or more of its section.
- Let one object per page break its frame: crop it, overlap an edge or run it off the panel.
- Give objects one light direction, and a contact shadow where they stand.
- Do not stand in for an object with an icon in a circle, a gray box or a decorative blob.

### 4. Build depth in three layers

1. Back: the scene color and one soft glow.
2. Middle: the object.
3. Front: one or two small cards with real content, overlapping the object.

Shadows are wide, soft and tinted (`shadow-lifted`). Never use a small, dark, gray shadow.

### 5. Use strong contrast in scale

- One headline per screen is clearly the largest thing. Keep it to about eight words.
- Make supporting text much smaller than the headline, not slightly smaller. Body text stays at 16px to 18px
  (`text-lg` or `text-xl`).
- Mix one large tile with small ones. A row of equal cards is the last choice, not the first.
- Large panels have large corners, and the small parts inside them have smaller corners.

### 6. Move once, with a reason

Give a page one memorable movement, such as a score filling or a product settling. It must show something about the
product or the care. Respect reduced motion.

### 7. Keep the trust

This is healthcare. Depth and color must never make a page harder to read or a claim harder to check.

- Body text has at least 4.5:1 contrast, including over photos and translucent cards.
- Prices, dosage, warnings and doctor credentials sit on a plain, solid background.
- On production pages, do not invent results, reviews, credentials or medical claims. Mockups and prototypes may use
  realistic samples.

## Signs that it has gone wrong

- The page still makes sense as a black and white wireframe, because color and images carry nothing.
- Every section is a centered heading above three or four equal cards.
- Every section has a small capitals label above its title.
- White cards with gray outlines sit on a near-white page.
- Purple gradients or glass effects appear with no object to light.

## Before showing a design

Required for every new or explored public page or section. Take screenshots at 1440px and 390px, look at them, and fix what
fails. Say what still fails when you show the design.

1. Cover the text. Is it still clear what the page is about?
2. Count the outlined boxes, not counting fields, tables and buttons. The target is zero.
3. Blur your eyes. Is there one focal point per screen, and do the sections look different from each other?
4. Is every image real? List missing images as a request. Do not fill the space with a gray box.
5. Name the one thing a visitor will remember. If there is none, the design is not finished.

## Brief template

```text
Tweak or explore:
Page or section:
The visitor should:            (one action)
The object:                    (file path, or the interface piece to build)
Scene:                         (Paper, Mist or Ink)
Borrow:                        (one principle from one reference, with a screenshot)
Keep:                          (content, components or behavior that must not change)
Free to change:                (layout, order, crop, copy, scene)

Read DESIGN.md first. Build three prototypes that differ in composition, not only in color.
Describe each idea in one sentence before you write code.
Check each one against "Before showing a design", then show me the screenshots.
```

## Tools in the design system

| Need | Use |
| --- | --- |
| Scene colors | `bg-mist` with `text-strong`, `text-body` and `text-primary`. `bg-ink` with `text-on-ink`, `text-on-ink-body` and `text-ink-accent`. |
| Corners | `rounded-scene` (40px) for section panels, `rounded-tile` (24px) for cards and pictures. |
| Display title | `text-6xl sm:text-7xl`, for one headline per page. `text-8xl` from `lg` when it is a few words. |
| Overlapping card | `shadow-lifted`, with no border. |
| Card without an outline | `card` with `tone` set to `plain` or `scene`. |
| Body text | `text-lg` (16px) or `text-xl` (18px). |
| A component that must match its scene | Override its type, padding, radius or color where it is used. |
| A value that no token has | A public page token in `styles/tokens.css` on the project branch. |

Not chosen yet: the color of the Warm scene. Use Paper, Mist and Ink until it is.
