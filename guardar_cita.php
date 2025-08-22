<?php
include "conexion.php";

if(isset($_POST['fecha'], $_POST['barbero'], $_POST['hora'], $_POST['nombre'], $_POST['telefono'])){
    $fecha = $_POST['fecha'];
    $barbero = $_POST['barbero'];
    $hora = $_POST['hora'];
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];

    $sql = $conn->prepare("INSERT INTO citas (empleado_id, fecha, hora, cliente_nombre, cliente_telefono) VALUES (?, ?, ?, ?, ?)");
    $sql->bind_param("issss", $barbero, $fecha, $hora, $nombre, $telefono);

    if($sql->execute()){
        echo "✅ Cita agendada correctamente.";
    } else {
        echo "❌ Error al agendar la cita.";
    }
}
?>
