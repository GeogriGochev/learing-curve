<?php

use Core\Database;

$config = require base_path("config.php");
$db = new Database($config["database"]);

// no login yet, so the user is fixed for now
$userId = 1;

// JOIN adds the owner's name to each note
$notes = $db->query(
  "select notes.id,notes.body, users.name from notes join users on users.id = notes.user_id where notes.user_id = :user_id",
  [":user_id" => $userId]
)->get();

view("notes/index.view.php", [
  "heading" => "My Notes",
  "notes" => $notes,
]);
