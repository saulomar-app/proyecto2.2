<?php
session_start();
include "conexión.php";

// Verificar si los datos del formulario están presentes
if (!isset($_POST['usuario']) || !isset($_POST['contrasena'])) {
    $_SESSION['error'] = "Faltan datos de inicio de sesión.";
    header("Location: index.php");
    exit;
}

// Sanitizar y asignar variables
$usuario = htmlspecialchars(trim($_POST['usuario']));
$contrasena = md5(trim($_POST['contrasena'])); // Compatibilidad con db.sql (recomiendo password_hash)

// Preparar y ejecutar la consulta segura
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ? AND contrasena = ?");
if ($stmt === false) {
    $_SESSION['error'] = "Error en la consulta a la base de datos.";
    header("Location: index.php");
    exit;
}
$stmt->bind_param("ss", $usuario, $contrasena);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
    header("Location: dashboard.php");
} else {
    $_SESSION['error'] = "Usuario o contraseña incorrectos.";
    header("Location: index.php");
}

// Cerrar recursos
$stmt->close();
$conn->close();
exit();
?>