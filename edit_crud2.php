<?php
include("connection.php");

$con = connection();

$id = $_POST['ID'];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$course = $_POST['course'];
$assistence = $_POST['assistence']; // ← punto y coma agregado

$sql = "UPDATE tb_docentes SET Nombre='$name', Apellido='$lastname', Curso='$course', Asistencia='$assistence' WHERE ID='$id'";
$query = mysqli_query($con, $sql);

if ($query) {
    header("Location: docentes.php");
    exit();
} else {
    echo "Error al actualizar: " . mysqli_error($con);
}
?>