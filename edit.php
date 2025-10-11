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
    exit;
}

$id = intval($_GET['id']);

try {
    $sql = "SELECT * FROM movies WHERE id = :id";
    $stmt = $connection->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $pelicula = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pelicula) {
        echo "Película no encontrada.";
        exit;
    }
} catch (PDOException $e) {
    echo "Error al obtener la película: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
   <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Película</title>
  <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
  <div class="container">
    <h1>✏️ Editar Película</h1>
    <form action="procesarEdit.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($pelicula['id']); ?>">
      <input type="hidden" name="poster_actual" value="<?php echo htmlspecialchars($pelicula['poster']); ?>">

      <input type="text" name="title" placeholder="Título" value="<?php echo htmlspecialchars($pelicula['title']); ?>" required>
      <input type="number" name="year" placeholder="Año" value="<?php echo htmlspecialchars($pelicula['movie_year']); ?>" required>
      <input type="text" name="genere" placeholder="Género" value="<?php echo htmlspecialchars($pelicula['genere']); ?>" required>
      <label>Poster actual:</label><br>
      <img src="./imagenes/<?php echo htmlspecialchars($pelicula['poster']); ?>" alt="Poster actual" class="poster-detail"><br><br>
      <input type="file" name="poster" accept="image/*">
      <button type="submit">Guardar Cambios</button>
      <a href="dashboard.php">Cancelar</a>
    </form>
  </div>
</body>
</html>
