<?php
include "conexion.php";

if(isset($_POST['fecha']) && isset($_POST['barbero'])){
    $fecha = $_POST['fecha'];
    $barbero = $_POST['barbero'];

    $horarios = [
        "09:00", "10:00", "11:00", "12:00",
        "13:00", "14:00", "15:00", "16:00",
        "17:00", "18:00"
    ];

    $sql = $conn->prepare("SELECT hora FROM citas WHERE fecha=? AND empleado_id=?");
    $sql->bind_param("si", $fecha, $barbero);
    $sql->execute();
    $result = $sql->get_result();

    $ocupados = [];
    while($row = $result->fetch_assoc()){
        $ocupados[] = substr($row['hora'],0,5);
    }

    echo "<h2>Horarios disponibles</h2>";
    echo "<div class='horarios-grid'>";
    foreach($horarios as $hora){
        if(in_array($hora, $ocupados)){
            echo "<button class='hora ocupada' disabled>$hora</button>";
        } else {
            echo "<button class='hora disponible' data-hora='$hora'>$hora</button>";
        }
    }
    echo "</div>";
}
?>
