<?php
require_once "./conexion.php";
$connection = getConnection();
session_start();

// Asegurar que el método sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit();
}

// Validar que se reciban los datos necesarios
if (empty($_POST['username']) || empty($_POST['password'])) {
    echo "<p style='color:red;'>Por favor, ingresa usuario y contraseña.</p>";
    echo "<a href='index.html'>Volver</a>";
    exit();
}

// Limpiar datos
$userName = trim($_POST['username']);
$password = trim($_POST['password']);

try {
    // Buscar usuario en la base de datos
    $sql = "SELECT id, nombre, clave FROM usuarios WHERE nombre = :nombre LIMIT 1";
    $stmt = $connection->prepare($sql);
    $stmt->bindParam(':nombre', $userName, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Usuario no encontrado
        echo "<p style='color:red;'>Usuario o contraseña incorrectos.</p>";
        echo "<a href='index.html'>Volver</a>";
        exit();
    }

    // Verificar contraseña hasheada
    if (password_verify($password, $user['clave'])) {
        // Iniciar sesión
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];

        // Redirigir al dashboard protegido
        header("Location: dashboard.php");
        exit();
    } else {
        // Contraseña incorrecta
        echo "<p style='color:red;'>Usuario o contraseña incorrectos.</p>";
        echo "<a href='index.html'>Volver</a>";
        exit();
    }

} catch (PDOException $e) {
    echo "<p style='color:red;'>Error al iniciar sesión. Intenta más tarde.</p>";
    echo "<a href='index.html'>Volver</a>";
    exit();
}
