<!DOCTYPE html> 
<html>
<head>
    <meta charset="UTF-8">
    <title>Menú Principal</title>
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons (opcional para íconos) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilo personalizado aqua + botón azul marino -->
    <style>
        body {
            background: linear-gradient(to right, #a2ded0ff, #81ececff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .menu-container {
            max-width: 500px;
            background-color: #ffffffdd;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        h1 {
            color: #00b894;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.2rem;
            color: #2d3436;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li {
            margin: 15px 0;
        }

        ul li a {
            display: block;
            background-color: #55efc4;
            color: #2d3436;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        ul li a:hover {
            background-color: #00cec9;
            color: #fff;
            transform: scale(1.05);
        }

        .logout-btn {
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background-color: #1a252f;
            color: white;
        }
    </style>
</head>
<body>

    <div class="menu-container">
        <h1>Menú Principal</h1>
        <p>Selecciona una opción:</p>
        <ul>
            <li><a href="docentes.php">Docentes</a></li>
            <li><a href="alumnos.php">Alumnos</a></li>
        </ul>
        <a href="logout.php" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
