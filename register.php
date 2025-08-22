<?php
include 'conexion.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $rol = $_POST['rol'];

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $checkUser = "SELECT * FROM usuarios WHERE nombre_usuario = ? OR email = ?";
    $stmt = $conn->prepare($checkUser);
    $stmt->bind_param("ss", $usuario, $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "El usuario o correo ya están registrados.";
    } else {
        $sql = "INSERT INTO usuarios (id, nombre_usuario, email, contrasena, rol) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nombre, $usuario, $correo, $passwordHash, $rol);

        if ($stmt->execute()) {
            header("Location: login.php?msg=Usuario registrado correctamente");
            exit();
        } else {
            $error = "Error al registrar usuario.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Barbería</title>
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body>
<div class="container">


    <div class="left">
        <img src="imagenes/logo.jpeg" alt="Logo Barbería">
        <h1>Bienvenido a Big League</h1>
        <p>Crea tu cuenta y comienza tu experiencia 💈</p>
    </div>

    <div class="right">
        <div class="login-box">
            <h2>Registro</h2>
            <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

            <form action="register.php" method="POST">
                <div class="input-group">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="input-group">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" required>
                </div>

                <div class="input-group">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" required>
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="input-group">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol" required>
                        <option value="cliente">Cliente</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <button type="submit">Registrarse</button>
            </form>
            <p class="register-link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</div>
</body>
</html>
