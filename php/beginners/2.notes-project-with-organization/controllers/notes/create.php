<?php

use Core\Database;
use Core\Validator;

$errors = [];
$body = "";

// the same URL shows the form (GET) and receives it (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $body = trim($_POST["body"] ?? "");

  if ($error = Validator::string($body, 1, 255)) {
    $errors["body"] = $error;
  }

  if (empty($errors)) {
    $config = require base_path("config.php");
    $db = new Database($config["database"]);

    // no login yet, so the user is fixed for now
    $db->query("insert into notes (user_id, body) values (:user_id, :body)", [
      ":user_id" => 1,
      ":body" => $body,
    ]);

    // redirect so a page refresh does not send the form again
    header("Location: /notes");
    die();
  }
}

view("notes/create.view.php", [
  "heading" => "Create a Note",
  "errors" => $errors,
  "body" => $body,
]);
