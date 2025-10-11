<?php
function getConnection() {
    $serverName = 'localhost';
    $userName = 'root';
    $password = '';
    $dbName = 'movie_db';

    try {
        $connection = new PDO("mysql:host=$serverName;dbname=$dbName;charset=utf8", $userName, $password);
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $connection;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
?>
