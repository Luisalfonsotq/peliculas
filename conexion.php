<?php
$serverName = 'localhost';
$userName = 'root';
$password = '';
$dbName = 'movie_db';

try {
  $connection = new PDO("mysql:host=$serverName;dbname=$dbName", $userName, $password);
  // Set the PDO error to exception
  $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  // echo "<p style='color:green';> Connection successfully </p>" ."<br>";
} catch (PDOException $e) {
  echo "Connection failed:" . $e->getMessage();
}
?>