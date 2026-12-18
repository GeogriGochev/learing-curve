<?php

use Core\Database;
use Core\Response;
use Core\Validator;

$config = require base_path("config.php");
$db = new Database($config["database"]);

// the form posts to this same URL, so the id stays in the query string
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
  abort(Response::HTTP_NOT_FOUND);
}

$note = $db->query("select * from notes where id = :id", [":id" => $id])->findOrFailure();

// no login yet, so the user is fixed for now
authorize($note["user_id"] === 1);

$errors = [];
$body = $note["body"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $body = trim($_POST["body"] ?? "");

  if ($error = Validator::string($body, 1, 255)) {
    $errors["body"] = $error;
  }

  if (empty($errors)) {
    $db->query("update notes set body = :body where id = :id", [
      ":body" => $body,
      ":id" => $id,
    ]);

    header("Location: /note?id={$id}");
    die();
  }
}

view("notes/edit.view.php", [
  "heading" => "Edit Note",
  "errors" => $errors,
  "body" => $body,
  "note" => $note,
]);
