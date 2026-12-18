<?php

namespace Core;

class Router {
  public function __construct(protected array $routes) {}

  public function route(string $uri): void {
    if (array_key_exists($uri, $this->routes)) {
      require base_path($this->routes[$uri]);
    } else {
      abort();
    }
  }
}
