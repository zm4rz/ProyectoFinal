<?php
include("connection.php");

$con = connection();


$id = $_GET['id'];

// Eliminar la fila
$sql = "DELETE FROM tb_asistencia WHERE ID = '$id'";
$elim = mysqli_query($con, $sql);

if ($elim) {
    header("Location: alumnos.php");
    exit(); // Para asegurar la redirección
} else {
    echo "Error al eliminar: " . mysqli_error($con);
}
?>