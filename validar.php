<?php
$usuario = $_POST['usuario'];
$contrasenia = $_POST['contrasenia'];

// Validaciones según usuario y contraseña
if ($usuario === 'admin' && $contrasenia === 'admin123') {
    header("Location: menu.php");
    exit();
} elseif ($usuario === 'docente' && $contrasenia === 'docente123') {
    header("Location: bienvenido.php");
    exit();
} else {
    echo "suario o contraseña incorrectos";
    exit();
}
?>