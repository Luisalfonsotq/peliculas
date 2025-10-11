<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

require "conexion.php";
$connection = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $year = intval($_POST['year']);
    $genere = trim($_POST['genere']);
    $poster_actual = $_POST['poster_actual'];

    // Validaciones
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

    $poster = $poster_actual;

    // Manejar nueva imagen
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['poster']['type'], $allowedTypes)) {
            echo "Tipo de archivo no permitido.";
            exit;
        }
        if ($_FILES['poster']['size'] > 2 * 1024 * 1024) {
            echo "Archivo demasiado grande.";
            exit;
        }

        $date = new DateTime();
        $posterName = $date->getTimestamp() . '_' . basename($_FILES['poster']['name']);
        $imgRoute = __DIR__ . '/imagenes/' . $posterName;

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $imgRoute)) {
            $poster = $posterName;
            // Eliminar imagen anterior si no es default
            if ($poster_actual !== 'default.jpg' && file_exists(__DIR__ . '/imagenes/' . $poster_actual)) {
                unlink(__DIR__ . '/imagenes/' . $poster_actual);
            }
        } else {
            echo "Error al mover el archivo.";
            exit;
        }
    }

    try {
        $sqlUpdate = "UPDATE movies SET title = :title, movie_year = :year, genere = :genere, poster = :poster WHERE id = :id";
        $stmt = $connection->prepare($sqlUpdate);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':genere', $genere);
        $stmt->bindParam(':poster', $poster);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit();
        } else {
            echo "Error al actualizar la película.";
        }
    } catch (PDOException $e) {
        echo "Error en la base de datos: " . $e->getMessage();
    }

    $connection = null;
}
?>
