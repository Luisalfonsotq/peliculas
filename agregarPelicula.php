<?php

// Conexión a la base de datos
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $year = $_POST['year'];
  $genere = $_POST['genere'];
  $poster = 'default.jpg';

  if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $date = new DateTime();
    $posterName = $date->getTimestamp() . '_' . basename($_FILES['poster']['name']);
    $imgRoute = __DIR__ . './imagenes/' . $posterName;

    if (move_uploaded_file($_FILES['poster']['tmp_name'], $imgRoute)) {
      $poster = $posterName;
    } else {
      echo "Error al mover el archivo.";
      exit;
    }
  }

  try {
    $sqlInsert = "INSERT INTO movies (
      title, movie_year, genere, poster
    ) VALUES (:title, :year, :genere, :poster)";

    $stmt = $connection->prepare($sqlInsert);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':year', $year);
    $stmt->bindParam(':genere', $genere);
    $stmt->bindParam(':poster', $poster);


    if ($stmt->execute()) {
      header('Location: dashboard.php');
    } else {
      echo "Error al insertar la película.";
    }
  } catch (PDOException $e) {
    echo "Error en la base de datos: " . $e->getMessage();
  }

  $connection = null;
}

?>