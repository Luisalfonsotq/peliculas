<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

include "conexion.php";
$connection = getConnection();

if (!isset($_GET['id'])) {
    echo "ID de película no proporcionado.";
    exit();
}

$id = intval($_GET['id']);

try {
    // Obtener el poster para eliminar el archivo
    $sqlGetPoster = "SELECT poster FROM movies WHERE id = :id";
    $stmt = $connection->prepare($sqlGetPoster);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$movie) {
        echo "Película no encontrada.";
        exit();
    }

    $poster = $movie['poster'];

    // Eliminar la película de la BD
    $sqlDelete = "DELETE FROM movies WHERE id = :id";
    $stmt = $connection->prepare($sqlDelete);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // Eliminar el archivo de imagen si no es default.jpg
        if ($poster !== 'default.jpg' && file_exists(__DIR__ . '/imagenes/' . $poster)) {
            unlink(__DIR__ . '/imagenes/' . $poster);
        }
        header('Location: dashboard.php');
        exit();
    } else {
        echo "Error al eliminar la película.";
    }
} catch (PDOException $e) {
    echo "Error en la base de datos: " . $e->getMessage();
}

$connection = null;
?>