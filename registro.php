<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($password !== $password2) {
        die("Las contraseñas no coinciden");
    }

    // Hashear la contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar usuario
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$nombre, $email, $password_hash]);
        echo "Usuario registrado correctamente. <a href='login.html'>Inicia sesión</a>";
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) {
            die("El correo ya está registrado");
        } else {
            die("Error: " . $e->getMessage());
        }
    }
}
?>