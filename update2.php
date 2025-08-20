<?php
include("connection.php");

$con = connection();

$id = $_GET['id']; // Asegúrate de que uses ?id= en el link

$sql = "SELECT * FROM tb_docentes WHERE ID='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Iconos Bootstrap (opcional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        body {
            background-color: #A3E4D7;
        }
        h2 {
            color: #1ABC9C;
            font-weight: bold;
        }
        .container {
            background-color: #fefefe;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            margin-top: 60px;
        }
        .btn-primary {
            background-color: #1ABC9C;
            border: none;
        }
        .btn-primary:hover {
            background-color: #17A589;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Editar Usuario</h2>

    <form action="edit_crud2.php" method="post" class="row g-3">

        <!-- ID oculto -->
        <input type="hidden" name="ID" value="<?=$row['ID']?>">

        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nombre" value="<?=$row['Nombre']?>" required>
        </div>

        <div class="col-md-4">
            <input type="text" name="lastname" class="form-control" placeholder="Apellido" value="<?=$row['Apellido']?>" required>
        </div>

        <div class="col-md-4">
            <input type="text" name="course" class="form-control" placeholder="Curso" value="<?=$row['Curso']?>" required>
        </div>

        <div class="col-md-6">
            <input type="text" name="assistence" class="form-control" placeholder="Asistencia" value="<?=$row['Asistencia']?>" required>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-arrow-repeat"></i> Actualizar
            </button>
            <a href="docentes.php" class="btn btn-secondary ms-2">
                <i class="bi bi-arrow-left"></i> Cancelar
            </a>
        </div>
    </form>
</div>

<!-- JS Bootstrap (opcional para funcionalidades dinámicas) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>