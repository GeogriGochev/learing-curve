<?php

use Core\Database;
use Core\Response;

$config = require base_path("config.php");
$db = new Database($config["database"]);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// missing or not a whole number: no such note
if (!$id) {
  abort(Response::HTTP_NOT_FOUND);
}

$note = $db->query(
  "select * from notes where notes.id = :id",
  [":id" => $id]
)->findOrFailure();

// no login yet, so the user is fixed for now
authorize($note["user_id"] === 1);

view("notes/show.view.php", [
  "heading" => "Single Note",
  "note" => $note,
]);
