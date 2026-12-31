<?php
/**
 * Generator on the docs page of toast: choose a type, color, position and duration, try the toast and copy the code.
 * Include it once per page. Without JavaScript it shows the code of the first choices.
 */
$messages = [
  'success' => 'Changes saved',
  'info'    => 'A new version is available',
  'warning' => 'You have 2 invites left',
  'danger'  => 'Message not sent',
];

$fields = [
  [
    'label'   => 'Type',
    'name'    => 'toast_variant',
    'options' => ['success' => 'Success', 'info' => 'Info', 'warning' => 'Warning', 'danger' => 'Danger'],
  ],
  [
    'label'   => 'Color',
    'name'    => 'toast_tone',
    'options' => ['dark' => 'Dark (default)', 'color' => 'Full color'],
  ],
  [
    'label'   => 'Position',
    'name'    => 'toast_position',
    'options' => [
      'bottom-right'  => 'Bottom right (default)',
      'bottom-center' => 'Bottom center',
      'bottom-left'   => 'Bottom left',
      'top-right'     => 'Top right',
      'top-center'    => 'Top center',
      'top-left'      => 'Top left',
    ],
  ],
  [
    'label'   => 'Duration',
    'name'    => 'toast_duration',
    'options' => [
      ''      => 'By type and length (default)',
      '3000'  => '3 seconds',
      '5000'  => '5 seconds',
      '10000' => '10 seconds',
      '0'     => 'Until dismissed',
    ],
  ],
];

$first_toast = ['message' => $messages['success'], 'variant' => 'success'];

$codes = [
  'js'     => ['JavaScript', "show_toast({\n  message: \"Changes saved\",\n  variant: \"success\",\n});"],
  'button' => ['Button', "<?php component('button', [\n  'label'      => 'Show Toast',\n  'class'      => 'js-toast-open',\n"
    . "  'attributes' => [\n    'data-toast' => json_encode([\n      'message' => 'Changes saved',\n"
    . "      'variant' => 'success',\n    ]),\n  ],\n]); ?>"],
  'server' => ['Reload', "\$_SESSION['toasts'][] = [\n  'message' => 'Changes saved',\n  'variant' => 'success',\n];"],
];

$code_tabs = [];
foreach ($codes as $key => [$label, $code]) {
  $code_tabs[] = [
    'label'   => $label,
    'content' => component_html('code-block', [
      'code'     => $code,
      'label'    => $label . ' code',
      'language' => 'text',
      'variant'  => 'flush',
      'class'    => 'js-toast-generator-' . $key,
    ]),
  ];
}
?>
<div class="toast-generator grid w-full gap-group js-toast-generator" data-messages="<?= e(json_encode($messages)); ?>">
  <div class="grid gap-item sm:grid-cols-2">
    <?php foreach ($fields as $field): ?>
      <?php component('select', $field + ['attributes' => ['autocomplete' => 'off']]); ?>
    <?php endforeach; ?>
  </div>
  <div>
    <?php component('button', [
      'label'      => 'Show Toast',
      'class'      => 'js-toast-open',
      'attributes' => ['data-toast' => json_encode($first_toast)],
    ]); ?>
  </div>
  <?php component('tabs', [
    'id'      => 'toast-generator-code',
    'label'   => 'Code for this toast',
    'variant' => 'framed',
    'tabs'    => $code_tabs,
  ]); ?>
</div>
<script>
  (() => {
    const generator = document.querySelector(".js-toast-generator");
    const messages  = JSON.parse(generator.dataset.messages);
    const button    = generator.querySelector(".js-toast-open");
    const get_value = (name) => generator.querySelector(`[name="toast_${name}"]`).value;

    // Leaves out the defaults, so the code has only what matters.
    function get_options() {
      const variant  = get_value("variant");
      const tone     = get_value("tone");
      const position = get_value("position");
      const duration = get_value("duration");

      return {
        message: messages[variant],
        variant,
        ...(tone !== "dark" && { tone }),
        ...(position !== "bottom-right" && { position }),
        ...(duration !== "" && { duration: Number(duration) }),
      };
    }

    function to_php(options, indent) {
      const width = Math.max(...Object.keys(options).map((key) => key.length)) + 2;
      const value = (item) => (typeof item === "number" ? item : `'${item}'`);

      return Object.entries(options)
        .map(([key, item]) => `${indent}${`'${key}'`.padEnd(width)} => ${value(item)},`)
        .join("\n");
    }

    function set_code(name, code) {
      generator.querySelector(`.js-toast-generator-${name} .js-code-block-source`).textContent = code;
    }

    function update() {
      const options = get_options();
      const lines   = Object.entries(options).map(([key, item]) => `  ${key}: ${JSON.stringify(item)},`).join("\n");

      button.dataset.toast = JSON.stringify(options);
      set_code("js", `show_toast({\n${lines}\n});`);
      set_code("button", [
        "<" + "?php component('button', [",
        "  'label'      => 'Show Toast',",
        "  'class'      => 'js-toast-open',",
        "  'attributes' => [",
        "    'data-toast' => json_encode([",
        to_php(options, "      "),
        "    ]),",
        "  ],",
        "]); ?" + ">",
      ].join("\n"));
      set_code("server", `$_SESSION['toasts'][] = [\n${to_php(options, "  ")}\n];`);
    }

    generator.addEventListener("change", update);
    update();
  })();
</script>
