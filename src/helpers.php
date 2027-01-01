<?php

/** Escapes text for HTML output. */
function e($value): string
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Builds an internal URL: url('docs') => "/acuan/docs". */
function url(string $path = ''): string
{
  return base_path() . '/' . ltrim($path, '/');
}

/** URL of a file in public/, versioned by its modified time so browsers pick up new builds. */
function asset(string $path): string
{
  $file = APP_ROOT . '/public/' . ltrim($path, '/');

  return url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** True when the request comes from this computer. Development tools show only then. */
function is_local_request(): bool
{
  return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
}

/** Renders components/<name>/<name>.php. The component reads its data from $props. */
function component(string $name, array $props = []): void
{
  $file = APP_ROOT . '/components/' . $name . '/' . $name . '.php';

  if (preg_match('/^[a-z0-9-]+$/D', $name) !== 1 || !is_file($file)) {
    throw new InvalidArgumentException('Unknown component: ' . $name);
  }

  include $file;
}

/** Same as component(), but returns the HTML so it can be passed to another component. */
function component_html(string $name, array $props = []): string
{
  ob_start();

  try {
    component($name, $props);
    return (string) ob_get_contents();
  } finally {
    ob_end_clean();
  }
}

/**
 * Button that sends a form of its own, such as Add to Cart. Without $form['action'] it is only the button.
 * $form: action (URL), fields (name => value, for hidden inputs), method, class (such as a JS hook) and attributes.
 */
function form_button_html(array $button, array $form = [], string $class = ''): string
{
  if (($form['action'] ?? '') === '') {
    return '<div class="' . e(class_names('form-button', $class)) . '">' . component_html('button', $button) . '</div>';
  }

  $attributes = ['method' => $form['method'] ?? 'post', 'action' => $form['action']] + ($form['attributes'] ?? []);
  $html       = '<form class="' . e(class_names('form-button', $class, $form['class'] ?? '')) . '"' . attributes($attributes) . '>';

  foreach ($form['fields'] ?? [] as $name => $value) {
    $html .= '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
  }

  return $html . component_html('button', ['type' => 'submit'] + $button) . '</form>';
}

/** Joins class names and skips empty ones. */
function class_names(string ...$classes): string
{
  return implode(' ', array_filter($classes));
}

/** Picks a variant's classes. An unknown key logs a warning and uses the first variant. */
function variant(array $variants, string $key): string
{
  if (!isset($variants[$key])) {
    trigger_error('Unknown variant "' . $key . '". Use: ' . implode(', ', array_keys($variants)), E_USER_WARNING);
    return (string) reset($variants);
  }

  return $variants[$key];
}

/** Renders HTML attributes. true prints the name only; false, null and '' are skipped. */
function attributes(array $attributes): string
{
  $html = '';

  foreach ($attributes as $name => $value) {
    if ($value === false || $value === null || $value === '') {
      continue;
    }

    $html .= ' ' . e($name) . ($value === true ? '' : '="' . e($value) . '"');
  }

  return $html;
}

/** ID of a form control. Falls back to its name. */
function field_id(array $props): string
{
  return $props['id'] !== '' ? $props['id'] : $props['name'];
}

/** Attributes every form control shares, including the links to its hint and error. */
function field_attributes(array $props): array
{
  $id        = field_id($props);
  $has_error = $props['error'] !== '';

  return [
    'id'               => $id,
    'name'             => $props['name'],
    'required'         => $props['required'],
    'disabled'         => $props['disabled'],
    'aria-invalid'     => $has_error ? 'true' : '',
    'aria-describedby' => field_description_ids($id, $props['hint'], $props['error']),
  ];
}

/** IDs of the hint and error for aria-describedby. Empty parts are skipped. */
function field_description_ids(string $id, string $hint, string $error): string
{
  return class_names($hint !== '' ? $id . '-hint' : '', $error !== '' ? $id . '-error' : '');
}
