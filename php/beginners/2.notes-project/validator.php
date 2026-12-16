<?php

// returns an error message, or null when the value is valid
function validator(string $value, int $min = 1, int $max = PHP_INT_MAX): ?string {
  $length = mb_strlen($value);

  if ($length < $min) {
    return $min === 1 ? "Cannot be empty." : "Must be at least {$min} characters.";
  }

  if ($length > $max) {
    return "Must be at most {$max} characters.";
  }

  return null;
}
