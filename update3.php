<?php
include("connection.php");
$con = connection();

$id = $_GET['id'];

$sql = "SELECT * FROM tb_asistencia WHERE ID = '$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fecha = $_POST['fecha'];
    $asistencia = $_POST['asistencia'];

    $updateSql = "UPDATE tb_asistencia SET Fecha='$fecha', Asistencia='$asistencia' WHERE ID='$id'";
    mysqli_query($con, $updateSql);

    header("Location: bienvenido.php"); // o el nombre de tu archivo principal
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Alumno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #A3E4D7;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            margin-top: 60px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            max-width: 500px;
        }

        h2 {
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
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4 text-center">Editar Alumno</h2>

    <form method="POST">
        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" id="fecha" name="fecha" class="form-control" value="<?= $row['Fecha'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="asistencia" class="form-label">Asistencia</label>
            <select id="asistencia" name="asistencia" class="form-select" required>
                <option value="Presente" <?= $row['Asistencia'] === 'Presente' ? 'selected' : '' ?>>Presente</option>
                <option value="Ausente" <?= $row['Asistencia'] === 'Ausente' ? 'selected' : '' ?>>Ausente</option>
                <option value="Justificada" <?= $row['Asistencia'] === 'Justificada' ? 'selected' : '' ?>>Justificada</option>
            </select>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="bienvenido.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>