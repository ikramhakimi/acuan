// Writes DESIGN.md and the prompt for an agent. Values come from the tokens, so the text never repeats a number by hand.
import { to_display } from "./tokens.js";

const table = (head, rows) => [head, head.map(() => "---"), ...rows].map((cells) => `| ${cells.join(" | ")} |`).join("\n");
const list = (items) => items.map((item) => `- ${item}`).join("\n");
const code = (text) => `\`${text}\``;

// The docs name some sizes of the current scale. The table below has the new ones.
const without_sizes = (text) => text.split(/(?<=\.) /).filter((sentence) => !/\d+px/.test(sentence)).join(" ");

// Font settings and line heights are part of another row.
const is_listed = ({ name }) => !/--(line-height|letter-spacing|font-weight|font-feature-settings)$/.test(name);

function token_table(tokens, get_value) {
  return table(["Utility", "Token", "Value", "Use"], tokens.filter(is_listed).map((token) => [
    code(token.utility), code(token.name), get_value(token), token.role,
  ]));
}

function color_sections(tokens, get_color) {
  const groups = Map.groupBy
    ? Map.groupBy(tokens, ({ group }) => group)
    : tokens.reduce((map, token) => map.set(token.group, [...(map.get(token.group) ?? []), token]), new Map());

  return [...groups].map(([group, items]) => (
    `### ${group}\n\n${token_table(items, ({ name }) => code(get_color(name)))}`
  )).join("\n\n");
}

function component_list(components) {
  return Object.entries(components).map(([group, items]) => (
    `**${group}**\n\n${list(Object.entries(items).map(([name, text]) => `${code(name)}: ${text}`))}`
  )).join("\n\n");
}

export function write_design_md({ data, state, font, values, get_color, get_size, checks }) {
  const { tokens, roles, weights, components } = data;
  const by_prefix = (...prefixes) => tokens.filter(({ name }) => prefixes.some((prefix) => name.startsWith(prefix)));
  const show = ({ name }) => code(get_size(name));
  const show_text = ({ name }) => {
    const line = `${name}--line-height`;
    return code(get_size(name) + (line in values ? ` / ${get_size(line)}` : ""));
  };
  const failed = checks.filter(({ is_pass }) => !is_pass);

  return `# ${state.name} design system

Follow this file for every screen, section and component you create or change in this project. The project uses Acuan:
PHP templates, Tailwind CSS v4 and the components in \`components/\`. When something is not covered here, extend these
rules instead of falling back to generic defaults.

## Direction

${state.direction || "Not written yet. Ask for the direction before you design a new page."}

## How to work

1. Read \`AGENTS.md\` first. Its requirements for accessibility, branches and verification still apply.
2. Look for an existing component before you write markup. Its props and examples are in \`components/<name>/<name>.docs.php\`.
3. Style with the semantic utilities below. Never use a raw hex value or a palette class such as \`bg-zinc-900\`.
4. The tokens live in \`styles/tokens.css\`. If this file and the tokens disagree, stop and report it.
5. Before you finish, go through the checklist at the end.

## Color

- Primary is ${code(get_color("--color-primary"))}. Use it for the main action, checked controls and focus. One primary button per section.
- Everything else is neutral (${state.neutral}). Status colors only report a status, and never decorate.
- On a colored fill, use the matching \`text-on-*\` color.
- Never show a state by color alone. Add text, an icon or a line.

${color_sections(by_prefix("--color-", "--text-color-"), get_color)}

### Contrast

${table(["Pair", "Ratio", "Needs", "Result"], checks.map(({ label, ratio, needs, is_pass }) => [
    label, `${ratio}:1`, `${needs}:1`, is_pass ? "Pass" : "**Fail**",
  ]))}
${failed.length ? `\nDo not use the pairs that fail. ${failed.map(({ label, advice }) => `${label}: ${advice}`).join(" ")}\n` : ""}
## Typography

- Text font: ${font.family}. Stack: ${code(values["--font-sans"])}.
- Code font: ${code(values["--font-mono"])}.
- Weights: ${Object.values(weights).map(([weight, use]) => `${weight} for ${use.charAt(0).toLowerCase()}${use.slice(1).replace(/\.$/, "")}`).join("; ")}.
- Text people read adds \`leading-content\`, a line height of ${to_display(values["--leading-content"])}. The interface keeps ${to_display(values["--text-base--line-height"])}.
- Use text roles, not sizes picked by eye. Set headings in sentence case, and keep their levels in order.
- The title on top of a card is \`text-card-title\`: one line of two to four words, and the description holds the rest. The title of an article, product or similar in a card is \`text-content-title\` with \`text-pretty\`, on up to two lines. Do not use a section or page title in a card.

### Roles

${table(["Role", "Classes", "Use"], Object.entries(roles).map(([role, [classes, use]]) => [role, code(classes), without_sizes(use)]))}

### Scale

${token_table(by_prefix("--text-").filter(({ name }) => !name.startsWith("--text-color-")), show_text)}

## Spacing and layout

- Show what belongs together with space first, then a title, then a divider. Add a card last.
- Padding is at least as large as the gaps inside it.
- Use at most three levels: the page, a card on it, and an inset in the card. Do not put a card in a card.
- Every value is a multiple of 4px, apart from hairlines and optical corrections.

${token_table(by_prefix("--spacing-", "--container-"), show)}

## Shape and depth

- The larger the element, the larger its radius. A nested corner is never rounder than the one around it.
- Start with a subtle border. Shadows are for elements that float, and for buttons.

${token_table(by_prefix("--radius-", "--shadow-"), show)}

## States and motion

- Hover is \`bg-hover\` and pressed is \`bg-pressed\` on neutral controls. Filled buttons use their own hover and pressed color.
- Keyboard focus is a 2px \`outline-ring\` with a 2px gap. Never remove it without a replacement.
- Selected items need a second cue beside the fill. Disabled controls say why nearby.
- Respect reduced motion: add \`motion-reduce:transition-none\` to anything that moves.

${token_table(by_prefix("--transition-duration-", "--ease-"), show)}

## Components

Render them with \`<?php component('button', ['label' => 'Save Changes']); ?>\`. Do not rebuild one by hand.

${component_list(components)}

## Copy

- Write plain, specific text. A button names its action in Title Case. Other text is in sentence case.
- An error says what is wrong and how to fix it.

## Checklist

- [ ] The page fits the direction above.
- [ ] Every color, size, radius and shadow comes from a token.
- [ ] Existing components are used where they fit.
- [ ] Each section has one clear main action.
- [ ] Body text has at least 4.5:1 contrast, also over images.
- [ ] Every control works with a keyboard and shows its focus.
- [ ] Nothing overflows at 390px or 1440px.
- [ ] Empty, loading, error and disabled states are designed.
`;
}

export function write_prompt({ state, font, overrides }) {
  const changes = Object.entries(overrides);
  const link = font.href
    ? `\n4. Load the font in \`layouts/partials/head.php\`, unless the page already does:\n   \`<link href="${font.href}" rel="stylesheet">\``
    : "\n4. The font needs no new link.";

  return `Set up the ${state.name} design system in this Acuan project.

I am giving you two files: DESIGN.md and tokens.css.

1. Check that you are on a project branch. The \`main\` branch stays brand-neutral. If you are on \`main\`, stop and tell me.
2. Save DESIGN.md in the root of the project.
3. Replace \`styles/tokens.css\` with tokens.css. If the project has tokens that my file lacks, keep them.${link}
5. Run \`php scripts/check-tokens.php\` and fix what it reports.
6. Report what changed. Do not redesign any page yet.

After that, read DESIGN.md before every UI task and check your work against its checklist.

${changes.length
    ? `Tokens that differ from the current ones (${changes.length}):\n\n${changes.map(([name, value]) => `${name}: ${value};`).join("\n")}`
    : "No tokens changed, so tokens.css is the same as the current file."}
`;
}
