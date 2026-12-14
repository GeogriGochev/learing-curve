<?php

require 'functions.php';
// require 'router.php';
require 'Database.php';

$config = require 'config.php';

$db = new Database($config['database']);

// accept a whole number only, e.g. /?id=1
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// null = no id in the URL, false = id is not a whole number
if ($id === false) {
  http_response_code(400);
  die('id must be a number, like ?id=1');
}

if ($id === null) {
  $posts = $db->query("select * from posts")->fetchAll();
} else {
  // :id is a named placeholder: the value is sent separately and is never read as SQL
  $posts = $db->query("select * from posts where id = :id", [':id' => $id])->fetchAll();
}

dd($posts);
