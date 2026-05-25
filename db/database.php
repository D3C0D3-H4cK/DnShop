<?php

$server = 'localhost';
$username = 'root';
$password = 'Trueskate2*';
$database = 'php_login_database';

try {
  $conn = new PDO("mysql:host=127.0.0.1;port=3306;dbname=php_login_database;", $username, $password);

} catch (PDOException $e) {
  die('Connection Failed: ' . $e->getMessage());
}

?>