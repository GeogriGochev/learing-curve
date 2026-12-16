<?php
$heading = "Single Note";

$config = require __DIR__ . "/../../config.php";
$db = new Database($config['database']);

// no login yet, so the user is fixed for now

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// missing or not a whole number: no such note
if (!$id) {
  abort(Response::HTTP_NOT_FOUND);
}

// JOIN adds the owner's name to each note
$note = $db->query(
  "select * from notes where notes.id = :id",
  [":id" => $id]
)->findOrFailure();

authorize($note['user_id'] === 1);


$view = "notes/show.view.php";
require __DIR__ . "/../../views/partials/layout.php";
