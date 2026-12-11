<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <title>php for beginners</title>
  <style>
    body {
      max-width: 60rem;
      margin: 0 auto;
      padding: 1rem;
      font-family: system-ui, sans-serif;
      line-height: 1.5;
    }
  </style>
</head>
<body>
  <main>
    <h1> 
      <!-- variables -->
      <?php
        echo "Hello, $name!";
      ?>  
    </h1>
    <p>
      <!-- conditional statements -->
      <?php
        echo $message;
      ?>
    </p>
    <!-- arrays -->
     <ul>
      <!-- for php only files -->
      <?php
        foreach ($books as $book) {
          echo "<li>$book</li>";
        }
      ?>
      <!-- for html templates -->
      <?php
        foreach ($books as $book) :  ?>
          <li><?= $book ?></li>
        <?php endforeach; ?>
    </ul>
    <!-- associative arrays -->
    <ul>
      <ol><?= $books[1] ?></ol>
      <ol><?= $books_assoc[0]["title"] ?></ol>
      <?php foreach ($books_assoc as $book) : ?>
          <?php if ($book["name"] === "The Great Gatsby") : ?>
            <li><?= $book["name"] ?> - <?= $book["title"] ?> - <?= $book["year"] ?></li>
          <?php endif; ?>
      <?php endforeach; ?>
    </ul>
    <!-- function call -->
    <h3>Books by Harper Lee</h3> 
    <?php foreach (filterByTitle($books_assoc, "Harper Lee") as $book) : ?>
       <p><?= $book["name"] ?> - <?= $book["title"] ?> - <?= $book["year"] ?></p>
    <?php endforeach; ?>
    <!-- lambda function -->
     <h3>Lambda-Filtered Books</h3>
    <?php foreach ($filterByParameter as $book) : ?>
      <p><?= $book["name"] ?> - <?= $book["title"] ?> - <?= $book["year"] ?></p>
    <?php endforeach; ?>
    <!-- PHP-way filtered books -->
    <h3>PHP-Way Filtered Books</h3>
    <?php foreach ($filterByParameterPhpWay as $book) : ?>
      <p><?= $book["name"] ?> - <?= $book["title"] ?> - <?= $book["year"] ?></p>
    <?php endforeach; ?>
  </main>

  <footer>
    <p>Footer</p>
  </footer>
</body>
</html>
