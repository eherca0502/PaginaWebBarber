
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita</title>
     <a href="logout.php" class="btn-logout">Cerrar sesión</a>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Agenda tu Cita</h1>
    <form>
        <label for="fecha">Selecciona la fecha:</label>
        <input type="date" id="fecha" name="fecha" required>

        <label for="barbero">Selecciona el barbero:</label>
        <select id="barbero" name="barbero" required>
            <option value="">-- Selecciona --</option>
            <?php
            include "conexion.php"; 
            $sql = $conn->query("SELECT * FROM empleados");
            while($row = $sql->fetch_assoc()){
                echo "<option value='".$row['id']."'>".$row['nombre']."</option>";
            }
            ?>
        </select>
    </form>

    <div id="horarios"></div>
</div>


<div id="modal" class="modal">
  <div class="modal-content">
    <span id="cerrar" class="cerrar">&times;</span>
    <h2>Confirmar cita</h2>
    <form id="formCita">
        <input type="hidden" id="fechaSeleccionada" name="fecha">
        <input type="hidden" id="barberoSeleccionado" name="barbero">
        <input type="hidden" id="horaSeleccionada" name="hora">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono" required>

        <button type="submit">Confirmar Cita</button>
    </form>
  </div>
</div>

<script>
document.getElementById("fecha").addEventListener("change", cargarHorarios);
document.getElementById("barbero").addEventListener("change", cargarHorarios);

function cargarHorarios(){
    let fecha = document.getElementById("fecha").value;
    let barbero = document.getElementById("barbero").value;

    if(fecha && barbero){
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "horarios.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onload = function(){
            document.getElementById("horarios").innerHTML = this.responseText;

           
            document.querySelectorAll(".hora.disponible").forEach(btn => {
                btn.addEventListener("click", function(){
                    abrirModal(fecha, barbero, this.dataset.hora);
                });
            });
        }
        xhr.send("fecha="+fecha+"&barbero="+barbero);
    }
}

// Modal
let modal = document.getElementById("modal");
let cerrar = document.getElementById("cerrar");

function abrirModal(fecha, barbero, hora){
    document.getElementById("fechaSeleccionada").value = fecha;
    document.getElementById("barberoSeleccionado").value = barbero;
    document.getElementById("horaSeleccionada").value = hora;
    modal.style.display = "block";
}

cerrar.onclick = () => modal.style.display = "none";
window.onclick = e => { if(e.target == modal) modal.style.display = "none"; }


document.getElementById("formCita").addEventListener("submit", function(e){
    e.preventDefault();

    let datos = new FormData(this);

    fetch("guardar_cita.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        modal.style.display = "none";
        cargarHorarios(); 
    });
});
</script>
</body>
</html>

