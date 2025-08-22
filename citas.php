<?php
session_start();
include("conexion.php");


if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'barbero') {
    header("Location: login.php");
    exit();
}

$empleado_id = $_SESSION['id']; 


$sql = "SELECT cliente_nombre, cliente_correo, cliente_telefono, fecha, hora, servicio, estado
        FROM citas
        WHERE empleado_id = ?
        ORDER BY fecha, hora";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en la consulta: " . $conn->error);
}
$stmt->bind_param("i", $empleado_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
    <link rel="stylesheet" href="css/sty.css">

<head>
    <meta charset="UTF-8">
    <title>Mis Citas</title>
</head>
<body>
    <h2>Mis Citas (Barbero)</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Cliente</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Servicio</th>
            <th>Estado</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                <td><?php echo htmlspecialchars($row['hora']); ?></td>
                <td><?php echo htmlspecialchars($row['cliente_nombre']); ?></td>
                <td><?php echo htmlspecialchars($row['cliente_correo']); ?></td>
                <td><?php echo htmlspecialchars($row['cliente_telefono']); ?></td>
                <td><?php echo htmlspecialchars($row['servicio']); ?></td>
                <td><?php echo htmlspecialchars($row['estado']); ?></td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="logout.php">Salir</a>
</body>
</html>
