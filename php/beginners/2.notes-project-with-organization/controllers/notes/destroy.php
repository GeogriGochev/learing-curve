<?php

use Core\Database;
use Core\Response;

// deleting changes data, so only a POST (the form button) may do it
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  abort(Response::HTTP_NOT_FOUND);
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
  abort(Response::HTTP_NOT_FOUND);
}

$config = require base_path("config.php");
$db = new Database($config["database"]);

$note = $db->query("select * from notes where id = :id", [":id" => $id])->findOrFailure();

// no login yet, so the user is fixed for now
authorize($note["user_id"] === 1);

$db->query("delete from notes where id = :id", [":id" => $id]);

header("Location: /notes");
die();
