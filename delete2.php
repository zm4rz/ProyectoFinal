<?php
include("connection2.php");

$con = connection();


$id = $_GET['id'];

// Eliminar la fila
$sql = "DELETE FROM tb_docentes WHERE ID = '$id'";
$elim = mysqli_query($con, $sql);

if ($elim) {
    header("Location: docentes.php");
    exit(); // Para asegurar la redirección
} else {
    echo "Error al eliminar: " . mysqli_error($con);
}
?>