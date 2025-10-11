<?php
require_once "./conexion.php";
$connection = getConnection();
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['confirm_password'])) {
        $userName = trim($_POST['username']);
        $password = trim($_POST['password']);
        $confirmPassword = trim($_POST['confirm_password']);

        // Validar que coincidan las contraseñas
        if ($password !== $confirmPassword) {
            echo "<p style='color:red;'>Las contraseñas no coinciden.</p>";
            echo "<a href='register.html'>Volver</a>";
            exit();
        }

        // Validar longitud de usuario y contraseña
        if (strlen($userName) < 3 || strlen($userName) > 50) {
            echo "<p style='color:red;'>El nombre de usuario debe tener entre 3 y 50 caracteres.</p>";
            echo "<a href='register.html'>Volver</a>";
            exit();
        }
        if (strlen($password) < 6) {
            echo "<p style='color:red;'>La contraseña debe tener al menos 6 caracteres.</p>";
            echo "<a href='register.html'>Volver</a>";
            exit();
        }

        try {
            // Hashear la contraseña
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insertar usuario
            $sqlInsertar = "INSERT INTO usuarios (nombre, clave) VALUES (:nombre, :clave)";
            $stmt = $connection->prepare($sqlInsertar);
            $stmt->bindParam(':nombre', $userName, PDO::PARAM_STR);
            $stmt->bindParam(':clave', $hashedPassword, PDO::PARAM_STR);
            $stmt->execute();

            // Obtener ID del usuario recién creado
            $userId = $connection->lastInsertId();

            // Iniciar sesión automáticamente
            $_SESSION['usuario_id'] = $userId;
            $_SESSION['usuario_nombre'] = $userName;

            // Redirigir al dashboard
            header("Location: dashboard.php");
            exit();
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error al registrar usuario: " . $e->getMessage() . "</p>";
            echo "<a href='register.html'>Volver</a>";
        }
    } else {
        echo "<p style='color:red;'>Por favor, completa todos los campos.</p>";
        echo "<a href='register.html'>Volver</a>";
    }
}
?>
