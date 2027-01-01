<?php

// Sample numbers for a fictional homeware shop.
$months  = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
$weeks   = ['1 Mar', '4 Mar', '7 Mar', '10 Mar', '13 Mar', '16 Mar', '19 Mar', '22 Mar'];
$online  = [18200, 21400, 20100, 24800, 27300, 31600];
$store   = [12400, 11800, 14100, 13600, 15200, 16900];
$this_mo = [3200, 3900, 3600, 4700, 4300, 5600, 5900, 6800];
$last_mo = [2900, 3100, 3500, 3300, 3900, 4100, 4000, 4600];

$lines = [
  'label'  => 'Visitors in March, compared with February',
  'labels' => $weeks,
  'series' => [
    ['label' => 'This month', 'values' => $this_mo],
    ['label' => 'Last month', 'values' => $last_mo, 'color' => 'muted', 'dashed' => true],
  ],
  'class'  => 'max-w-reading',
];

return [
  'title'         => 'Chart',
  'description'   => 'Shows a small set of numbers as a trend, a comparison or the parts of a whole.',
  'demo'          => ['items' => [$lines]],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('chart', [
  'type'   => 'bar',
  'label'  => 'Sales by month',
  'labels' => ['Jan', 'Feb', 'Mar'],
  'series' => [['label' => 'Sales', 'values' => [18200, 21400, 20100]]],
  'prefix' => '$',
]); ?>
CODE,
    'notes' => [
      'Line or area for a trend over time, bar to compare amounts, donut or meter for parts of a whole.',
      'Put the main number and its name above the chart, such as with Stat. The chart then shows how it got there.',
      'Use five series or parts at most. Group the rest as Other.',
      'Do not put two different units in one chart. Use two charts.',
      'The scale starts at 0, and values below 0 are not supported.',
      'It suits up to about 30 points. For zoom, live data or thousands of points, use a chart library.',
      'To switch between periods, render one chart per period and show one with a segmented Radio. The Studio has an example.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['chart', '<figure> as wide as the space around it. Sparkline is only an <svg>.'],
    'parts' => [
      ['legend', 'Names each series. Donut and meter also print the values here.'],
      ['scale', 'Three to five round numbers, from 0.'],
      ['marks', 'The plot with the lines or bars. Can be focused.'],
      ['tooltip', 'Values of one point, on hover, touch or with the arrow keys.'],
      ['labels', 'At most six labels under the plot, so they never touch.'],
      ['data', 'Table with every value, for screen readers.'],
    ],
  ],
  'accessibility' => [
    'The plot is one image with the label as its name. A hidden table after it has every value.',
    'Tab reaches the plot. Left, Right, Home and End move between points, and Escape closes the values.',
    'The colors are at least 3:1 on surface. Color is never the only cue: the legend, a dashed line or a printed value says the same.',
    'Sparkline is decorative without a label. Set one when the trend is not in the text beside it.',
    'Without JavaScript the chart still shows. Only the tooltip is missing.',
  ],
  'examples'      => [
    [
      'title'       => 'Line',
      'description' => 'For trends. Draw the period you compare with in muted and dashed.',
      'items'       => [$lines],
    ],
    [
      'title'       => 'Area',
      'description' => 'One series where the amount matters as much as the trend.',
      'items'       => [
        [
          'type'   => 'area',
          'label'  => 'Online sales by month',
          'labels' => $months,
          'series' => [['label' => 'Online sales', 'values' => $online]],
          'prefix' => '$',
          'class'  => 'max-w-reading',
        ],
      ],
    ],
    [
      'title'       => 'Bar with a highlight',
      'description' => 'highlight is the position of one bar, from 0. The others get the soft color.',
      'items'       => [
        [
          'type'      => 'bar',
          'label'     => 'Online sales by month',
          'labels'    => $months,
          'series'    => [['label' => 'Online sales', 'values' => $online]],
          'highlight' => 5,
          'prefix'    => '$',
          'class'     => 'max-w-reading',
        ],
      ],
    ],
    [
      'title'       => 'Grouped and stacked bars',
      'description' => 'Grouped compares the series. Stacked shows the total and what it is made of.',
      'items'       => [
        [
          'type'   => 'bar',
          'label'  => 'Sales by month, online and in store',
          'labels' => $months,
          'series' => [['label' => 'Online', 'values' => $online], ['label' => 'Store', 'values' => $store]],
          'prefix' => '$',
          'class'  => 'max-w-narrow',
        ],
        [
          'type'    => 'bar',
          'label'   => 'Total sales by month',
          'labels'  => $months,
          'series'  => [['label' => 'Online', 'values' => $online], ['label' => 'Store', 'values' => $store]],
          'stacked' => true,
          'prefix'  => '$',
          'class'   => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Donut',
      'description' => 'Two to five parts of one whole. value and caption fill the middle.',
      'items'       => [
        [
          'type'    => 'donut',
          'label'   => 'Orders by channel',
          'value'   => '1,284',
          'caption' => 'orders',
          'suffix'  => '%',
          'series'  => [
            ['label' => 'Online store', 'value' => 52],
            ['label' => 'Showroom', 'value' => 27],
            ['label' => 'Trade', 'value' => 14],
            ['label' => 'Phone', 'value' => 7],
          ],
          'class'   => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Shades',
      'description' => 'One color from dark to light, for parts that have an order.',
      'items'       => [
        [
          'type'   => 'donut',
          'label'  => 'Orders by size',
          'shades' => true,
          'suffix' => '%',
          'series' => [
            ['label' => '1 item', 'value' => 41],
            ['label' => '2 to 3 items', 'value' => 33],
            ['label' => '4 to 6 items', 'value' => 17],
            ['label' => 'More than 6', 'value' => 9],
          ],
          'class'  => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Meter',
      'description' => 'The same parts in a low bar, for storage or a budget. Use the color track for what is left. For one amount, use Progress.',
      'items'       => [
        [
          'type'   => 'meter',
          'label'  => 'Storage used',
          'suffix' => ' GB',
          'series' => [
            ['label' => 'Photos', 'value' => 28],
            ['label' => 'Documents', 'value' => 19],
            ['label' => 'Other', 'value' => 9],
            ['label' => 'Free', 'value' => 44, 'color' => 'track'],
          ],
          'class'  => 'max-w-narrow',
        ],
      ],
    ],
    [
      'title'       => 'Sparkline',
      'description' => 'Only the shape of a trend, beside its number. Its range is its own lowest to highest value.',
      'items'       => [
        ['type' => 'sparkline', 'label' => 'Sales went up', 'series' => [['values' => $online]]],
        ['type' => 'sparkline', 'label' => 'Returns went down', 'series' => [['values' => array_reverse($last_mo), 'color' => 'muted']]],
      ],
    ],
  ],
  'related'       => ['stat', 'progress', 'table'],
  'props'         => [
    ['type', 'string', "'line'", 'line, area, bar, donut, meter or sparkline.'],
    ['label', 'string', "''", 'Says what the chart shows, for screen readers. Required, except for a decorative sparkline.'],
    ['labels', 'array', '[]', 'Names of the points, in order. For line, area and bar.'],
    ['series', 'array', '[]', 'List of label and values, or label and value for donut and meter. Optional color: 1 to 5, muted or track. Optional dashed, for lines.'],
    ['prefix', 'string', "''", 'Text before every value, such as a currency.'],
    ['suffix', 'string', "''", 'Text after every value, such as % or a unit with a space.'],
    ['decimals', 'int', '0', 'Digits after the decimal point in values.'],
    ['size', 'string', "'md'", 'sm, md or lg. Height of the plot or bar, or the size of the ring.'],
    ['stacked', 'bool', 'false', 'Puts the bars of one label on top of each other.'],
    ['highlight', 'int|null', 'null', 'Position of the bar that stands out, from 0. For one series.'],
    ['shades', 'bool', 'false', 'Uses shades of primary instead of different colors.'],
    ['legend_hidden', 'bool', 'false', 'Leaves out the legend of line, area and bar. Only when the series are named nearby.'],
    ['value', 'string', "''", 'Main number in the middle of a donut.'],
    ['caption', 'string', "''", 'Text under that number.'],
    ['class', 'string', "''", 'Extra layout classes, such as a maximum width.'],
  ],
];
