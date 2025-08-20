<?php 
include("connection.php");

// Establecer conexión antes de usarla
$con = connection();

// Obtener datos del formulario
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$date = $_POST['date'];
$assistance = $_POST['assistence']; // CORREGIDO: debe coincidir con el formulario

// Insertar sin ID si es autoincremental
$sql = "INSERT INTO tb_asistencia (Nombre, Apellido, Fecha, Asistencia) 
        VALUES ('$name', '$lastname', '$date', '$assistance')";

$query = mysqli_query($con, $sql);

// Redirigir si fue exitoso
if($query){
    header("Location: alumnos.php");
    exit();
} else {
    echo "Error al insertar datos: " . mysqli_error($con);
}
?>

 