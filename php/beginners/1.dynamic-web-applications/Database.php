<?php

class Database {

  public pdo $connection;
  public function __construct() {
    $dsn = 'mysql:host=localhost;port=3306;dbname=demo;charset=utf8mb4';
    $this->connection = new PDO($dsn, 'root', '');
  }

  public function query(string $query) {

    $statement = $this->connection->prepare($query);

    $statement->execute();

    return $statement;
  }
};
