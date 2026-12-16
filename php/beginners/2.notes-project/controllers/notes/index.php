<?php
$heading = "My Notes";

$config = require __DIR__ . "/../../config.php";
$db = new Database($config['database']);

// no login yet, so the user is fixed for now
$userId = 1;

// JOIN adds the owner's name to each note
$notes = $db->query(
  "select notes.id,notes.body, users.name from notes join users on users.id = notes.user_id where notes.user_id = :user_id",
  [":user_id" => $userId]
)->get();


$view = "notes/index.view.php";
require __DIR__ . "/../../views/partials/layout.php";
