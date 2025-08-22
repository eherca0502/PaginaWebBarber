<?php
session_start();
include("conexion.php");


if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = '';
$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    
    $checkUser = $conn->prepare("SELECT * FROM empleados WHERE usuario = ?");
    $checkUser->bind_param("s", $usuario);
    $checkUser->execute();
    $result = $checkUser->get_result();

    if ($result->num_rows > 0) {
        $error = "El usuario ya existe.";
    } else {
        $sql = $conn->prepare("INSERT INTO empleados (nombre, usuario, contrasena, correo, fecha_registro) VALUES (?, ?, ?, ?, NOW())");
        $sql->bind_param("ssss", $nombre, $usuario, $passwordHash, $correo);

        if ($sql->execute()) {
            $mensaje = "Barbero registrado correctamente";
        } else {
            $error = "Error al registrar barbero";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Barbero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Dar de alta a un barbero</h2>

    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if($mensaje) echo "<div class='alert alert-success'>$mensaje</div>"; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre completo</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>

        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>

        <div class="mb-3">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-success">Registrar Barbero</button>
        <a href="dashboard.php" class="btn btn-secondary">Volver al Dashboard</a>
    </form>
</div>
</body>
</html>
