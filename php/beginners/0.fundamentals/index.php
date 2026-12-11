<?php
  $name = "John";
  $reading = true;
  $book_name = "The Great Gatsby";
  $books = ["The Great Gatsby", "To Kill a Mockingbird", "1984"];
  $message = $reading ? "I am currently reading $book_name." : "I am not reading $book_name at the moment.";

  $books_assoc = [
    ["name" => "The Great Gatsby",
    "title" => "To Kill a Mockingbird",
    "year" => 1984
    ],
    [
      "name" => "F. Scott Fitzgerald",
      "title" => "Harper Lee",
      "year" => 1988
    ]
  ];

  function filterByTitle(array $books, string $title): array {
    $filtered_books = [];
    foreach ($books as $book) {
      if ($book["title"] === $title) {
        $filtered_books[] = $book;
      }
    }
    return $filtered_books;
  }

  $filtered_books = filterByTitle($books_assoc, "Harper Lee");
  

  $filter = function ($items, $fn): array {
    $filtered_data = [];
    foreach ($items as $item) {
      if ($fn($item)) { 
        $filtered_data[] = $item;
      }
    }
    return $filtered_data;
  };

  $filterByParameter = $filter($books_assoc, function ($book) {
    return $book["year"] >= 1987;
  });

  $filterByParameterPhpWay = array_filter($books_assoc, function ($book) {
    return $book["name"] === "The Great Gatsby";
  });

  require "index.view.php";
