<?php 
include("connection.php");


$con = connection();


$name = $_POST['name'];
$lastname = $_POST['lastname'];
$course = $_POST['course'];
$assistance = $_POST['assistence']; 

$sql = "INSERT INTO tb_docentes (Nombre, Apellido, Curso, Asistencia) 
        VALUES ('$name', '$lastname', '$course', '$assistance')";

$query = mysqli_query($con, $sql);

// Redirigir si fue exitoso
if($query){
    header("Location: docentes.php");
    exit();
} else {
    echo "Error al insertar datos: " . mysqli_error($con);
}
?>