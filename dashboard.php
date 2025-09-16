<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, redirigir al login
    header("Location: index.html");
    exit();
}

$usuario = $_SESSION['usuario_nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel - Movies Manager</title>
  <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
  <div class="container">
    <h1>🎬 Gestor de Películas</h1>
    <p>Bienvenido(a) <b><?php echo htmlspecialchars($usuario); ?></b> | 
       <a href="logout.php">Cerrar sesión</a></p>

    <h2>Agregar Película</h2>
    <form action="agregarPelicula.php" method="POST" enctype="multipart/form-data">
      <input type="text" name="title" placeholder="Título" required>
      <input type="number" name="year" placeholder="Año" required>
      <select name="genere" id="genre">
        <option value="">Género</option>
        <option value="accion">Acción</option>
        <option value="drama">Drama</option>
        <option value="comedia">Comedia</option>
        <option value="ciencia ficcion">Ciencia Ficción</option>
      </select>
      <input type="file" name="poster" accept="image/*" required>
      <button type="submit">Agregar</button>
    </form>

    <h2>Lista de Películas</h2>
    <div class="card-grid">
      <div class="card">
        <img src="./imagenes/terminator.jpg" alt="Terminator">
        <h3>Terminator</h3>
        <p>1985 | Ciencia Ficción</p>
        <div class="actions">
          <a href="./edit.html">Editar</a>
          <a href="./delete.html">Eliminar</a>
        </div>
      </div>

      <div class="card">
        <img src="./imagenes/matrix.jpg" alt="The Matrix">
        <h3>The Matrix</h3>
        <p>1999 | Acción</p>
        <div class="actions">
          <a href="./edit.html">Editar</a>
          <a href="./delete.html">Eliminar</a>
        </div>
      </div>
      <!-- Listar -->
      <?php
      include "conexion.php";
      try{
        $sqlGetAll = "SELECT id, title, movie_year, genere, poster FROM movies";
        $stmt = $connection->prepare($sqlGetAll);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(!empty($result)){
          foreach($result as $fila){
            echo "<div class='card'>";
            echo "<img src='./imagenes/" . htmlspecialchars($fila["poster"]) . "'alt='" . htmlspecialchars($fila["title"]) . "'>";
            echo "<h3>" . htmlspecialchars($fila["title"]) . "</h3>";
            echo "<p>" . htmlspecialchars($fila["movie_year"]) . " | " . htmlspecialchars($fila["genere"]) . "</p>";
            echo "  <div class='actions'>";
            echo "    <a href='./edit.php?id=" . $fila["id"] . "'>Editar";
            echo "    <a href='./delete.html?id=" . $fila["id"] . "'>Eliminar";
            echo "  </div>";
            echo "</div>";
          } 
        } else{
          echo "<p> No hay películas registradas. </p>";
        }
      }catch(PDOException $e){
        echo "Ha surgido un error: " . $e->getMessage();
      }
      ?>
    </div>
  </div>
</body>
</html>
