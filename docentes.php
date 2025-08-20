<?php
include("connection.php");

$con = connection();
$sql = "SELECT * FROM tb_docentes";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Docentes</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (opcional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #A3E4D7;
        }
        h1, h2 {
            color: #1ABC9C;
            font-weight: bold;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            margin-top: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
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
    <h1 class="text-center mb-4">Sección de Docentes</h1>
    <p class="text-center">Bienvenido al área de docentes.</p>
    <div class="text-center mb-4">
        <a href="menu.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al menú
        </a>
    </div>

    <h2 class="mb-3">Agregar Docente</h2>
    <form action="insertar_crud2.php" method="post" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nombre" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="lastname" class="form-control" placeholder="Apellido" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="course" class="form-control" placeholder="Curso" required>
        </div>
        <div class="col-md-6">
            <input type="text" name="assistence" class="form-control" placeholder="Asistencia" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Agregar docente
            </button>
        </div>
    </form>

    <hr class="my-5">

    <h2 class="mb-3">Docentes existentes</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>CLAVE</th>
                    <th>NOMBRE</th>
                    <th>APELLIDO</th>
                    <th>CURSO</th>
                    <th>ASISTENCIA</th>
                    <th colspan="2">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= $row['ID'] ?></td>
                    <td><?= $row['Nombre'] ?></td>
                    <td><?= $row['Apellido'] ?></td>
                    <td><?= $row['Curso'] ?></td>
                    <td><?= $row['Asistencia'] ?></td>
                    <td>
                        <a href="update2.php?id=<?= $row['ID'] ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                    </td>
                    <td>
                        <a href="delete2.php?id=<?= $row['ID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este docente?');">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS (opcional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>