<?php

/**
 * Component groups in menu order: group title => [component name => icon].
 * A component that is missing here still appears, under "Other".
 */
function component_groups(): array
{
  return [
    'Actions'      => [
      'button' => 'square-mouse-pointer',
      'link'   => 'link',
      'menu'   => 'square-menu',
    ],
    'Forms'        => [
      'form'        => 'clipboard-list',
      'fieldset'    => 'group',
      'field-group' => 'rows-3',
      'field'       => 'brackets',
      'input'       => 'text-cursor',
      'textarea'    => 'text-align-start',
      'select'      => 'chevrons-up-down',
      'checkbox'    => 'square-check',
      'radio'       => 'circle-dot',
      'switch'      => 'toggle-right',
      'slider'      => 'sliders-horizontal',
    ],
    'Layout'       => [
      'card'      => 'panel-top',
      'frame'     => 'frame',
      'tabs'      => 'folder',
      'separator' => 'separator-horizontal',
    ],
    'Data display' => [
      'table'      => 'table',
      'badge'      => 'tag',
      'icon'       => 'shapes',
      'code-block' => 'code',
    ],
    'Feedback'     => [
      'alert'  => 'triangle-alert',
      'dialog' => 'app-window',
    ],
  ];
}

/** Component docs by group, in menu order: group title => [component name => [title, icon]]. Skips empty groups. */
function grouped_component_docs(): array
{
  $docs   = component_docs();
  $groups = [];

  foreach (component_groups() as $group => $icons) {
    foreach (array_intersect_key($icons, $docs) as $name => $icon) {
      $groups[$group][$name] = ['title' => $docs[$name]['title'], 'icon' => $icon];
      unset($docs[$name]);
    }
  }

  foreach ($docs as $name => $doc) {
    $groups['Other'][$name] = ['title' => $doc['title'], 'icon' => 'shapes'];
  }

  return $groups;
}

/** Finds every components/<name>/<name>.docs.php, keyed by component name, in menu order. */
function component_docs(): array
{
  static $docs = null;

  if ($docs !== null) {
    return $docs;
  }

  $docs = [];
  foreach (glob(APP_ROOT . '/components/*/*.docs.php') ?: [] as $file) {
    $docs[basename($file, '.docs.php')] = require $file;
  }

  // Menu order first, then components without a group.
  $order = array_merge([], ...array_values(array_map('array_keys', component_groups())));
  $docs  = array_merge(array_intersect_key(array_flip($order), $docs), $docs);

  return $docs;
}

/** Foundation topics in menu order. Each slug has a file in pages/docs/foundations/. */
function foundation_docs(): array
{
  return [
    'colors'   => ['title' => 'Colors', 'description' => 'The palette, and the role each color plays.'],
    'surfaces' => ['title' => 'Surfaces', 'description' => 'Backgrounds that content sits on.'],
    'borders'  => ['title' => 'Borders', 'description' => 'Outlines for containers, controls and focus.'],
    'dividers' => ['title' => 'Dividers', 'description' => 'Lines that separate content, and the space around them.'],
    'radius'   => ['title' => 'Radius', 'description' => 'Corner sizes, matched to element size.'],
    'shadows'  => ['title' => 'Shadows', 'description' => 'Depth for elements that float above the page.'],
    'layering' => ['title' => 'Layering', 'description' => 'How surfaces stack on the page, and which element appears on top.'],
    'grouping' => ['title' => 'Grouping', 'description' => 'Spacing that shows what belongs together.'],
    'layout'   => ['title' => 'Layout', 'description' => 'Page widths, breakpoints, gutters and columns.'],
    'fonts'    => ['title' => 'Fonts', 'description' => 'Font families, sizes, colors and text hierarchy.'],
    'icons'    => ['title' => 'Icons', 'description' => 'The icon set, sizes and usage.'],
    'motion'   => ['title' => 'Motion', 'description' => 'Timing and easing for transitions.'],
    'states'   => ['title' => 'States', 'description' => 'How controls respond, and how states combine.'],
    'sizing'   => ['title' => 'Sizing', 'description' => 'Control heights, padding and hit areas.'],
    'forms'    => ['title' => 'Forms', 'description' => 'Field order, groups, validation and errors.'],
    'tokens'   => ['title' => 'Token index', 'description' => 'Every token in styles/tokens.css, by its full CSS name.'],
  ];
}

/**
 * Tokens of one type from styles/tokens.css, e.g. design_tokens('color') => ['primary' => 'zinc-900'].
 * A same-line comment replaces the raw value, so radius shows "8px" instead of "0.5rem".
 */
function design_tokens(string $type): array
{
  $css     = (string) file_get_contents(APP_ROOT . '/styles/tokens.css');
  $pattern = '/--' . preg_quote($type, '/') . '-([a-z0-9-]+):\s*([^;]+);(?:[ \t]*\/\*\s*(.*?)\s*\*\/)?/';
  $tokens  = [];

  preg_match_all($pattern, $css, $matches, PREG_SET_ORDER);
  foreach ($matches as $match) {
    $tokens[$match[1]] = $match[3] ?? preg_replace('/^var\(--color-([a-z0-9-]+)\)$/', '$1', $match[2]);
  }

  return $tokens;
}

/**
 * Every declaration in styles/tokens.css in source order, as [name, value, note, group] rows.
 * Resets such as --leading-*: initial are left out. Unlike design_tokens(), the raw value and comment stay separate.
 * The group is the start of the comment above, e.g. "Surfaces", up to its first colon or full stop.
 */
function theme_declarations(): array
{
  $css         = (string) file_get_contents(APP_ROOT . '/styles/tokens.css');
  $comment     = '\/\*\s*(?<comment>.*?)\s*\*\/[ \t]*$';
  $declaration = '(?<name>--[a-z0-9-]+):\s*(?<value>[^;]+);(?:[ \t]*\/\*\s*(?<note>.*?)\s*\*\/)?';
  $group       = '';
  $rows        = [];

  preg_match_all('/^[ \t]*(?:' . $comment . '|' . $declaration . ')/ms', $css, $matches, PREG_SET_ORDER);
  foreach ($matches as $match) {
    if ($match['comment'] !== '') {
      $group = (string) strtok($match['comment'], ':.');
      continue;
    }

    $rows[] = ['name' => $match['name'], 'value' => $match['value'], 'note' => $match['note'] ?? '', 'group' => $group];
  }

  return $rows;
}

/**
 * Tokens whose full name starts with one of the prefixes, by group: ['Surfaces' => [[name, value, role], ...]].
 * The value is the readable one, or the note when the raw value is a formula.
 */
function token_groups(string ...$prefixes): array
{
  $metadata = token_metadata();
  $groups   = [];

  foreach (theme_declarations() as $token) {
    if (array_filter($prefixes, fn ($prefix) => strpos($token['name'], $prefix) === 0) === []) {
      continue;
    }

    $display = token_display_value($token['value']);

    $groups[$token['group']][] = [
      'name'  => $token['name'],
      'value' => $display === $token['value'] && $token['note'] !== '' ? $token['note'] : $display,
      'role'  => $metadata[$token['name']][1] ?? 'No description yet',
    ];
  }

  return $groups;
}

/** Size, line height and weight of a text role, read from its classes, e.g. "24px / 32px, weight 600". */
function text_role_spec(string $classes, array $weights): string
{
  $values = token_values();
  $weight = $weights['font-normal'][0];
  $sizes  = [];

  foreach (explode(' ', $classes) as $class) {
    $parts      = explode(':', $class);
    $utility    = (string) array_pop($parts);
    $breakpoint = $parts === [] ? '' : 'from ' . implode(' ', $parts) . ' ';

    if (isset($weights[$utility])) {
      $weight = $weights[$utility][0];
    } elseif (isset($values['--' . $utility . '--line-height'])) {
      $sizes[] = $breakpoint . $values['--' . $utility] . ' / ' . $values['--' . $utility . '--line-height'];
    }
  }

  // Without a size of its own, a role takes the body size.
  if ($sizes === []) {
    $sizes[] = $values['--text-base'] . ' / ' . $values['--text-base--line-height'];
  }

  return implode(', ', $sizes) . ', weight ' . $weight;
}

/**
 * Props for a preview outside the component's own page: the items of its first example.
 * Examples that show another component are skipped.
 * Links such as #props-title exist only on that page, so they get its full address.
 */
function component_preview_items(string $name): array
{
  $examples = array_filter(component_docs()[$name]['examples'] ?? [], fn ($example) => !isset($example['component']));
  $items    = reset($examples)['items'] ?? [];

  array_walk_recursive($items, function (&$value, $key) use ($name) {
    if ($key === 'href' && strpos((string) $value, '#') === 0) {
      $value = url('docs/components/' . $name) . $value;
    }
  });

  return $items;
}

/** Readable value: "0.5rem" => "8px" and "var(--color-zinc-50)" => "zinc-50". Other values stay the same. */
function token_display_value(string $value): string
{
  if (preg_match('/^([\d.]+)rem$/D', $value, $match) === 1) {
    return (float) $match[1] * 16 . 'px';
  }

  return (string) preg_replace('/^var\(--color-([a-z0-9-]+)\)$/D', '$1', $value);
}

/** Display values by full name, e.g. ['--radius-container' => '8px']. */
function token_values(): array
{
  return array_map('token_display_value', array_column(theme_declarations(), 'value', 'name'));
}

/** Usage notes for the token index: full name => [utility, role, foundation slug]. */
function token_metadata(): array
{
  return require APP_ROOT . '/pages/docs/partials/token-metadata.php';
}

/**
 * Compares styles/tokens.css with the token index in both directions. Every list is empty when all is well.
 * References to the Tailwind palette are checked only where node_modules is installed.
 */
function token_problems(): array
{
  $declarations  = theme_declarations();
  $names         = array_column($declarations, 'name');
  $metadata      = token_metadata();
  $tailwind_file = APP_ROOT . '/node_modules/tailwindcss/theme.css';
  $references    = [];

  if (is_file($tailwind_file)) {
    preg_match_all('/^\s*(--[a-z0-9-]+):/m', (string) file_get_contents($tailwind_file), $tailwind);
    preg_match_all('/var\((--[a-z0-9-]+)\)/', implode(' ', array_column($declarations, 'value')), $used);
    $references = array_diff(array_unique($used[1]), $names, $tailwind[1]);
  }

  $incomplete = array_filter($metadata, fn ($entry) => in_array('', $entry, true) || !isset(foundation_docs()[$entry[2]]));

  return [
    'Declared more than once'            => array_values(array_unique(array_diff_assoc($names, array_unique($names)))),
    'In tokens.css, not in the index'    => array_values(array_diff($names, array_keys($metadata))),
    'In the index, not in tokens.css'    => array_values(array_diff(array_keys($metadata), $names)),
    'Missing a utility, role or topic'   => array_keys($incomplete),
    'Points to a token that is not there' => array_values($references),
  ];
}

/** PHP snippet for a component call, generated from the same props the preview uses. */
function component_snippet(string $name, array $props): string
{
  return "<?php component('" . $name . "', " . export_php($props) . "); ?>";
}

/** Exports a value as PHP code in the project's format: short arrays, 2 spaces, aligned arrows. */
function export_php($value, int $depth = 0): string
{
  if (!is_array($value)) {
    return is_bool($value) ? ($value ? 'true' : 'false') : var_export($value, true);
  }

  if ($value === []) {
    return '[]';
  }

  $indent  = str_repeat('  ', $depth + 1);
  $is_list = array_keys($value) === range(0, count($value) - 1);
  $keys    = array_map(fn ($key) => var_export($key, true), array_keys($value));
  $width   = max(array_map('strlen', $keys));
  $lines   = [];

  foreach (array_values($value) as $index => $item) {
    $prefix  = $is_list ? '' : str_pad($keys[$index], $width) . ' => ';
    $lines[] = $indent . $prefix . export_php($item, $depth + 1) . ',';
  }

  return "[\n" . implode("\n", $lines) . "\n" . str_repeat('  ', $depth) . ']';
}

/** Code shown for an example. Its own 'code' wins, for props that contain HTML from other components. */
function component_example_code(string $name, array $example): string
{
  $name = $example['component'] ?? $name;

  return $example['code'] ?? implode("\n\n", array_map(fn ($props) => component_snippet($name, $props), $example['items']));
}

/** The components before and after this one in the menu, as ['previous' => name or null, 'next' => name or null]. */
function component_neighbors(string $name): array
{
  $names = array_keys(component_docs());
  $index = (int) array_search($name, $names, true);

  return ['previous' => $names[$index - 1] ?? null, 'next' => $names[$index + 1] ?? null];
}

/**
 * Splits PHP code into [type, text] parts for coloring. Types: name, value, comment and plain.
 * Joining every text gives back the original code.
 */
function php_code_parts(string $code): array
{
  $tokens = token_get_all($code);
  $parts  = [];

  foreach ($tokens as $index => $token) {
    $text = is_array($token) ? $token[1] : $token;
    $type = php_code_type($tokens, $index);
    $last = count($parts) - 1;

    if ($last >= 0 && $parts[$last][0] === $type) {
      $parts[$last][1] .= $text;
      continue;
    }

    $parts[] = [$type, $text];
  }

  return $parts;
}

/** Type of one token for php_code_parts(). A string before => is an array key, so it counts as a name. */
function php_code_type(array $tokens, int $index): string
{
  $id = $tokens[$index][0];

  if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
    return 'comment';
  }

  if ($id === T_VARIABLE) {
    return 'name';
  }

  if ($id === T_STRING) {
    return in_array(strtolower($tokens[$index][1]), ['true', 'false', 'null'], true) ? 'value' : 'name';
  }

  if ($id === T_CONSTANT_ENCAPSED_STRING) {
    $next = $tokens[$index + 1][0] ?? null;
    $next = $next === T_WHITESPACE ? ($tokens[$index + 2][0] ?? null) : $next;

    return $next === T_DOUBLE_ARROW ? 'name' : 'value';
  }

  return in_array($id, [T_LNUMBER, T_DNUMBER, T_ENCAPSED_AND_WHITESPACE], true) ? 'value' : 'plain';
}
