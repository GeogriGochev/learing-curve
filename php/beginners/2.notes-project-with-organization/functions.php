<?php

use Core\Response;

function isUrlActive(string $url): bool {
  return parse_url($_SERVER['REQUEST_URI'])['path'] === $url;
}

function dd(array | string $value) {
  echo "<pre>";
  print_r($value);
  echo "</pre>";
  die();
}

function abort(int $code = 404): never {
  http_response_code($code);
  require base_path("controllers/{$code}.php");
  die();
}

function authorize(bool $condition, $status = Response::HTTP_FORBIDDEN) {
  if (!$condition) {
    abort($status);
  }
}

// full path to a file, counted from the project root
function base_path(string $path): string {
  return BASE_PATH . $path;
}

// shows a view inside the page layout; $attributes become variables in the view
function view(string $path, array $attributes = []): void {
  extract($attributes, EXTR_SKIP);

  $view = $path;
  require base_path("views/partials/layout.php");
}
