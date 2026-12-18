<?php

use Core\Router;

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$router = new Router(require base_path("routes.php"));
$router->route($uri);
