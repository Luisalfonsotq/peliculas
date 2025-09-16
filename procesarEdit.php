<?php
include "conexion.php";

$id = null;
$pelicula = null;

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  try{
    $sqlGetAll = "SELECT * FROM movies WHERE id = :id";
    $stmt = $connection->prepare($sqlGetAll);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $pelicula = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$pelicula){
      die("Película no encontrada.");
    }
  }catch(PDOException $e){
    die("Ha surgido un error al cargar la película: " .  $e->getMessage());
  }
} 

// Si el formulario fue enviado por POST -> Actualizar película
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $id = $_POST['id'];
  $title = $_POST['title'];
  $year = $_POST['year'];
  $genere = $_POST['genere'];
  $poster = $_FILES['poster']['name'] ? $_FILES['poster']['name'] : $_POST['poster_actual'];

  // En caso de que actualicen el poster (imagen de la peli)
  if(isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK){
    $date = new DateTime();
    $posterName = $date->getTimestamp() . '_' . basename($_FILES['poster']['name']);
    $imgRoute = __DIR__ . './imagenes/' . $posterName;

    if(move_uploaded_file($_FILES['poster']['tmp_name'], $imgRoute)){
      $poster = $posterName;
    }
  }

  try{
    $sqlUpdate = "UPDATE movies SET title = :title, movie_year = :year, genere = :genere, poster = :poster WHERE id = :id";
    $stmt = $connection->prepare($sqlUpdate);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':year', $year);
    $stmt->bindParam(':genere', $genere);
    $stmt->bindParam(':poster', $poster);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if($stmt->execute()){
      header('Location: dashboard.php');
      exit;
    } else {
      echo "Error al actualizar la película.";
    }

  } catch(PDOException $e){
    echo "Error en la base de datos: " . $e->getMessage();
  }

}
?>