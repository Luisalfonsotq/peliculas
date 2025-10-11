<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

// Conexión a la base de datos
include 'conexion.php';
$connection = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Validar y sanitizar entradas
  $title = trim($_POST['title']);
  $year = intval($_POST['year']);
  $genere = trim($_POST['genere']);
  $poster = 'default.jpg';

  // Validaciones básicas
  if (empty($title) || strlen($title) > 255) {
    echo "Título inválido.";
    exit;
  }
  if ($year < 1900 || $year > date('Y') + 10) {
    echo "Año inválido.";
    exit;
  }
  $allowedGeneres = ['accion', 'drama', 'comedia', 'ciencia ficcion'];
  if (!in_array($genere, $allowedGeneres)) {
    echo "Género inválido.";
    exit;
  }

  if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($_FILES['poster']['type'], $allowedTypes)) {
      echo "Tipo de archivo no permitido.";
      exit;
    }
    if ($_FILES['poster']['size'] > 2 * 1024 * 1024) { // 2MB
      echo "Archivo demasiado grande.";
      exit;
    }

    $date = new DateTime();
    $posterName = $date->getTimestamp() . '_' . basename($_FILES['poster']['name']);
    $imgRoute = __DIR__ . '/imagenes/' . $posterName;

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
      exit();
    } else {
      echo "Error al insertar la película.";
    }
  } catch (PDOException $e) {
    echo "Error en la base de datos: " . $e->getMessage();
  }

  $connection = null;
}

?>