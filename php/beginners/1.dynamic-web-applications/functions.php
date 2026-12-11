<?php

function isUrlActive(string $url): bool {
  return parse_url($_SERVER['REQUEST_URI'])['path'] === $url;
}

function dd(array | string $value) {
  echo "<pre>";
  var_dump($value);
  echo "</pre>";
  die();
}
