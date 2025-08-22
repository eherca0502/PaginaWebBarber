<?php
session_start();
require "conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['contrasena'] ?? '';

    if ($usuario === "" || $password === "") {
        $error = "Por favor, complete todos los campos.";
    } else {
        $valido = false;
        $rol = "";
        $usuario_bd = "";
        $id_bd = "";

       
        $sql = "SELECT id, nombre_usuario, contrasena, rol FROM usuarios WHERE nombre_usuario = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
       
                if (password_verify($password, $row['contrasena'])) {
                    $valido = true;
                    $id_bd = $row['id'];
                    $usuario_bd = $row['nombre_usuario'];
                    $rol = $row['rol']; 
                }
            }
            $stmt->close();
        }

        if (!$valido) {
            $sql = "SELECT id, usuario, contrasena FROM empleados WHERE usuario = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $usuario);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
              
                    if (password_verify($password, $row['contrasena'])) {
                        $valido = true;
                        $id_bd = $row['id'];
                        $usuario_bd = $row['usuario'];
                        $rol = "barbero";
                    }
                }
                $stmt->close();
            }
        }

        if ($valido) {
            
            $_SESSION['id'] = $id_bd;
            $_SESSION['usuario'] = $usuario_bd;
            $_SESSION['rol'] = $rol;

            
            if ($rol === "admin") {
                header("Location: dashboard.php");
                exit();
            } elseif ($rol === "barbero") {
                header("Location: citas.php");
                exit();
            } else {
                header("Location: agendar.php");
                exit();
            }
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="left">
            <img src="imagenes/logo.jpeg" alt="Logo Barbería">
            <h1>Bienvenido a Big League</h1>
            <p>La mejor experiencia en cortes de cabello</p>
        </div>
        <div class="right">
            <div class="login-box">
                <h2>Iniciar Sesión</h2>
                <?php if ($error): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="input-group">
                        <label for="usuario">Usuario</label>
                        <input type="text" id="usuario" name="usuario" required>
                    </div>
                    <div class="input-group">
                        <label for="contrasena">Contraseña</label>
                        <input type="password" id="contrasena" name="contrasena" required>
                    </div>
                    <button type="submit">Entrar</button>
                </form>
                <p class="register-link">¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</body>
</html>