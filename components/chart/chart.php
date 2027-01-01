<?php
/**
 * Component: chart
 * Purpose:   Shows a small set of numbers as a picture: a trend, a comparison or the parts of a whole.
 * Structure: <figure> > legend, plot and a table for screen readers. Each group of types has its own file:
 *            plot.php (line, area, bar), parts.php (donut, meter) and sparkline.php.
 *            PHP draws everything, so a chart shows without JavaScript. Positions are percentages, so it fits any width.
 *            Text is HTML and keeps its size. Only lines, rings and sparklines are SVG.
 *            chart.js shows the values of one point, which it reads from the table.
 * Data:      See chart.docs.php.
 */
$props = array_merge([
  'type'          => 'line',
  'label'         => '',
  'labels'        => [],
  'series'        => [],
  'prefix'        => '',
  'suffix'        => '',
  'decimals'      => 0,
  'size'          => 'md',
  'stacked'       => false,
  'highlight'     => null,
  'shades'        => false,
  'legend_hidden' => false,
  'value'         => '',
  'caption'       => '',
  'class'         => '',
], $props);

$files = [
  'line'      => 'plot',
  'area'      => 'plot',
  'bar'       => 'plot',
  'donut'     => 'parts',
  'meter'     => 'parts',
  'sparkline' => 'sparkline',
];

// Marks are drawn with the text color (bg-current, stroke="currentColor"), so one class colors every kind of mark.
$colors = [
  '1'     => 'text-chart-1',
  '2'     => 'text-chart-2',
  '3'     => 'text-chart-3',
  '4'     => 'text-chart-4',
  '5'     => 'text-chart-5',
  'muted' => 'text-neutral-bright',
  'track' => 'text-track',
];

$soft_colors = [
  '1' => 'text-chart-1-soft',
  '2' => 'text-chart-2-soft',
  '3' => 'text-chart-3-soft',
  '4' => 'text-chart-4-soft',
  '5' => 'text-chart-5-soft',
];

$shade_colors = [
  '1' => 'text-chart-shade-1',
  '2' => 'text-chart-shade-2',
  '3' => 'text-chart-shade-3',
  '4' => 'text-chart-shade-4',
  '5' => 'text-chart-shade-5',
];

// A series without a color takes the next one in the fixed order.
$series = [];
foreach (array_values($props['series']) as $index => $item) {
  $item += ['label' => '', 'values' => [], 'value' => 0, 'color' => $index + 1, 'dashed' => false];
  $key   = (string) $item['color'];

  $item['values']      = array_values(array_map('floatval', $item['values']));
  $item['color_class'] = variant($props['shades'] && isset($shade_colors[$key]) ? $shade_colors : $colors, $key);
  $item['soft_class']  = $soft_colors[$key] ?? 'text-track';
  $series[]            = $item;
}

$format_value = fn (float $value): string => $props['prefix']
  . number_format($value, (int) $props['decimals'])
  . $props['suffix'];

include __DIR__ . '/' . variant($files, $props['type']) . '.php';
