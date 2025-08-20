<?php
session_start();
session_destroy();
header("Location: login3.php"); // Cambia "login.php" si tu archivo de login tiene otro nombre
exit();
?>
