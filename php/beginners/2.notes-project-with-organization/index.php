<?php

const BASE_PATH = __DIR__ . '/';

require BASE_PATH . 'functions.php';

// runs when PHP meets a class it does not know: Core\Database -> Core/Database.php
spl_autoload_register(function ($class) {
  require base_path(str_replace('\\', '/', $class) . '.php');
});

require base_path('router.php');
