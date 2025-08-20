<?php
include("connection.php");

$con = connection();
$sql = "SELECT * FROM tb_asistencia";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (opcional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        body {
            background-color: #A3E4D7;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            margin-top: 40px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1, h2 {
            color: #1ABC9C;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #1ABC9C;
            border: none;
        }

        .btn-primary:hover {
            background-color: #17A589;
        }

        .table thead {
            background-color: #1ABC9C;
            color: white;
        }

        .btn-warning {
            color: white;
        }

        .btn-danger {
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="text-center mb-4">Sección de Alumnos</h1>
    <p class="text-center">Bienvenido al área de alumnos.</p>

    <div class="text-center mb-4">
        <a href="menu.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al menú
        </a>
    </div>

    <h2 class="mb-4">Agregar Alumno</h2>
    <form action="insertar_crud.php" method="post" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nombre" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="lastname" class="form-control" placeholder="Apellido" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="date" class="form-control" placeholder="Fecha" required>
        </div>
        <div class="col-md-6">
            <input type="text" name="assistence" class="form-control" placeholder="Asistencia" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Agregar estudiante
            </button>
        </div>
    </form>

    <hr class="my-5">

    <h2 class="mb-4">Estudiantes existentes</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>CLAVE</th>
                    <th>NOMBRE</th>
                    <th>APELLIDO</th>
                    <th>FECHA</th>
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
                    <td><?= $row['Fecha'] ?></td>
                    <td><?= $row['Asistencia'] ?></td>
                    <td>
                        <a href="update.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                    </td>
                    <td>
                        <a href="delete.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este registro?');">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>