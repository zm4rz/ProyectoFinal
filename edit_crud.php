<?php
include("connection.php");
$con = connection();

// Recibir datos del formulario
$id = $_POST['ID'];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$date = $_POST['date'];
$assistence = $_POST['assistence'];

// Consulta de actualización
$sql = "UPDATE tb_asistencia SET Nombre='$name', Apellido='$lastname', Fecha='$date', Asistencia='$assistence' WHERE ID='$id'";
$query = mysqli_query($con, $sql);

// Verificación y redirección
if ($query) {
    header("Location: alumnos.php");
    exit();
} else {
    echo "Error al actualizar el registro.";
}
?>
