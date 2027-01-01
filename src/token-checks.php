<?php

// Two checks on the use of tokens, for scripts/check-tokens.php and the token index: palette colors in markup, and the
// contrast of the text colors on every surface.

const TEXT_CONTRAST = 4.5;

// Chosen exceptions: a pair => the ratio it needs instead. Hints on gray are zinc-500, at 4.39:1, like on white.
const TEXT_CONTRAST_EXCEPTIONS = ['text-muted on bg-muted' => 4.3];

/** Text colors for each surface: surface => [surface class, strong, base and muted text class]. */
function text_color_pairs(): array
{
  return require APP_ROOT . '/pages/docs/partials/text-colors.php';
}

/** Places that use a palette color, such as bg-zinc-900 or text-white, instead of a role: ["file:line class", ...]. */
function palette_color_uses(): array
{
  // These two show or list the palette itself.
  $allowed   = ['pages/docs/foundations/colors.php', 'pages/docs/partials/token-metadata.php'];
  $utilities = 'bg|text|border(?:-[trblxyse])?|ring|inset-ring|outline|divide|fill|stroke|from|via|to|decoration|shadow|accent|caret';
  $hues      = 'slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet'
    . '|purple|fuchsia|pink|rose|primary';
  $pattern   = '/(?<![\w`-])(?:' . $utilities . ')-(?:(?:' . $hues . ')-\d{2,3}|white|black)(?![\w-])/';
  $uses      = [];

  foreach (['components', 'layouts', 'pages', 'scripts'] as $folder) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(APP_ROOT . '/' . $folder, FilesystemIterator::SKIP_DOTS));

    foreach ($files as $file) {
      $path = substr($file->getPathname(), strlen(APP_ROOT) + 1);
      if (!in_array($file->getExtension(), ['php', 'js', 'css'], true) || in_array($path, $allowed, true)) {
        continue;
      }

      foreach (preg_grep($pattern, (array) file($file->getPathname())) as $index => $line) {
        preg_match_all($pattern, $line, $matches);
        $uses[] = $path . ':' . ($index + 1) . ' ' . implode(' ', $matches[0]);
      }
    }
  }

  sort($uses);
  return $uses;
}

/** Text colors below 4.5:1 on their surface, or below the ratio of their exception. Empty without node_modules, because the palette values are there. */
function text_contrast_problems(): array
{
  $theme_file = APP_ROOT . '/node_modules/tailwindcss/theme.css';
  if (!is_file($theme_file)) {
    return [];
  }

  preg_match_all('/^\s*(--[a-z0-9-]+):\s*([^;]+);/m', (string) file_get_contents($theme_file), $theme);
  $values   = array_column(theme_declarations(), 'value', 'name') + array_combine($theme[1], $theme[2]);
  $problems = [];

  foreach (text_color_pairs() as [$surface_class, $strong_class, $base_class, $muted_class]) {
    $surface = css_color_to_oklab('var(--color-' . substr($surface_class, 3) . ')', $values);

    foreach ([$strong_class, $base_class, $muted_class] as $text_class) {
      // A text color has a token of its own, or shares the one of the fill, such as text-info.
      $name  = substr($text_class, 5);
      $token = isset($values['--text-color-' . $name]) ? '--text-color-' . $name : '--color-' . $name;
      $text  = css_color_to_oklab('var(' . $token . ')', $values);

      if ($surface === null || $text === null) {
        $problems[] = $text_class . ' on ' . $surface_class . ' (color not understood)';
        continue;
      }

      $ratio = contrast_ratio($text, $surface);
      $pair  = $text_class . ' on ' . $surface_class;
      if ($ratio < (TEXT_CONTRAST_EXCEPTIONS[$pair] ?? TEXT_CONTRAST)) {
        $problems[] = $pair . ' (' . number_format(floor($ratio * 100) / 100, 2) . ':1)';
      }
    }
  }

  return $problems;
}

/** An opaque CSS color as [lightness, a, b] in OKLab. Reads var(), #hex, oklch() and color-mix(in oklab), else null. */
function css_color_to_oklab(string $color, array $values): ?array
{
  $color = trim($color);

  if (preg_match('/^var\((--[a-z0-9-]+)\)$/D', $color, $match) === 1) {
    return isset($values[$match[1]]) ? css_color_to_oklab($values[$match[1]], $values) : null;
  }

  if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/Di', $color, $match) === 1) {
    return hex_to_oklab($match[1]);
  }

  if (preg_match('/^oklch\(([\d.]+)% ([\d.]+) ([\d.]+|none)\)$/D', $color, $match) === 1) {
    $hue = deg2rad((float) $match[3]);
    return [(float) $match[1] / 100, (float) $match[2] * cos($hue), (float) $match[2] * sin($hue)];
  }

  if (preg_match('/^color-mix\(in oklab, (\S+) ([\d.]+)%, (\S+)\)$/D', $color, $match) === 1) {
    $first  = css_color_to_oklab($match[1], $values);
    $second = css_color_to_oklab($match[3], $values);
    $share  = (float) $match[2] / 100;

    return $first === null || $second === null
      ? null
      : array_map(fn ($one, $other) => $one * $share + $other * (1 - $share), $first, $second);
  }

  return null;
}

function hex_to_oklab(string $digits): array
{
  $digits     = strlen($digits) === 3 ? preg_replace('/./', '$0$0', $digits) : $digits;
  $to_linear  = fn ($channel) => $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
  [$r, $g, $b] = array_map(fn ($pair) => $to_linear(hexdec($pair) / 255), str_split($digits, 2));

  $l = (0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b) ** (1 / 3);
  $m = (0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b) ** (1 / 3);
  $s = (0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b) ** (1 / 3);

  return [
    0.2104542553 * $l + 0.793617785 * $m - 0.0040720468 * $s,
    1.9779984951 * $l - 2.428592205 * $m + 0.4505937099 * $s,
    0.0259040371 * $l + 0.7827717662 * $m - 0.808675766 * $s,
  ];
}

/** WCAG contrast ratio of two OKLab colors, from 1 to 21. */
function contrast_ratio(array $one, array $other): float
{
  $luminance = function (array $color): float {
    [$lightness, $a, $b] = $color;
    $l = ($lightness + 0.3963377774 * $a + 0.2158037573 * $b) ** 3;
    $m = ($lightness - 0.1055613458 * $a - 0.0638541728 * $b) ** 3;
    $s = ($lightness - 0.0894841775 * $a - 1.291485548 * $b) ** 3;

    // Colors outside sRGB are clipped, as a browser does.
    $red   = min(1, max(0, 4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s));
    $green = min(1, max(0, -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s));
    $blue  = min(1, max(0, -0.0041960863 * $l - 0.7034186147 * $m + 1.707614701 * $s));
    return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
  };

  $levels = [$luminance($one), $luminance($other)];
  return (max($levels) + 0.05) / (min($levels) + 0.05);
}
