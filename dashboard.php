<?php
session_start();
include("conexion.php");


if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}


$empleados = $conn->query("SELECT COUNT(*) AS total FROM empleados")->fetch_assoc();
$citas_hoy = $conn->query("SELECT COUNT(*) AS total FROM citas WHERE DATE(fecha) = CURDATE()")->fetch_assoc();
$clientes_semana = $conn->query("SELECT COUNT(*) AS total FROM citas WHERE YEARWEEK(fecha,1)=YEARWEEK(CURDATE(),1)")->fetch_assoc();

$proximas_citas = $conn->query("SELECT c.id, e.nombre AS empleado, c.cliente_nombre, c.fecha, c.hora 
                                FROM citas c
                                JOIN empleados e ON c.empleado_id = e.id
                                WHERE c.fecha >= CURDATE()
                                ORDER BY c.fecha, c.hora
                                LIMIT 5");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Barbería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="styles.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                💈 Barbería 
            </a>
            <div class="d-flex align-items-center">
                <span class="text-light me-3">
                    <i class="bi bi-person-circle"></i> <?php echo $_SESSION['usuario']; ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>


    <div class="container my-5 pt-5">
        <div class="row g-4">
        
            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <i class="bi bi-people-fill display-4 text-primary"></i>
                        <h5 class="card-title mt-2">Empleados</h5>
                        <p class="card-text fs-3 fw-bold text-primary"><?php echo $empleados['total']; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <i class="bi bi-calendar-check-fill display-4 text-success"></i>
                        <h5 class="card-title mt-2">Citas de Hoy</h5>
                        <p class="card-text fs-3 fw-bold text-success"><?php echo $citas_hoy['total']; ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <i class="bi bi-bar-chart-fill display-4 text-warning"></i>
                        <h5 class="card-title mt-2">Clientes esta semana</h5>
                        <p class="card-text fs-3 fw-bold text-warning"><?php echo $clientes_semana['total']; ?></p>
                    </div>
                </div>
            </div>
        </div>
<div class="d-flex justify-content-end my-3">
    <a href="alta_barbero.php" class="btn btn-primary">
        <i class="bi bi-person-plus-fill"></i> Dar de alta barbero
    </a>
</div>


        <div class="card mt-5 shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <i class="bi bi-clock-fill"></i> Próximas Citas
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Empleado</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($proximas_citas->num_rows > 0) { 
                            while($row = $proximas_citas->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['cliente_nombre']; ?></td>
                                    <td><?php echo $row['empleado']; ?></td>
                                    <td><?php echo $row['fecha']; ?></td>
                                    <td><?php echo $row['hora']; ?></td>
                                </tr>
                        <?php }} else { ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No hay citas programadas.</td>
                                </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
