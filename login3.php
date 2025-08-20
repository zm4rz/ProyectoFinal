                                                                                                                                                                <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Estilo personalizado con paleta combinada -->
    <style>
        body {
            background: linear-gradient(to right, #81ecec, #a2ded0); /* agua combinada */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            background: #ffffffee;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00b894; /* verde agua profesional */
        }

        label {
            margin-top: 10px;
            color: #2d3436;
            font-weight: 500;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #55efc4;
            color: #2d3436;
            font-weight: bold;
            border: none;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #00cec9;
            color: white;
            transform: scale(1.03);
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Colegio Los Pinos</h2>

        <form action="validar.php" method="POST">
    
            <label> Usuario: </label>
            <input type="text" name="usuario" class="form-control" required>
            <br></br>

            <label> Clave: </label>
            <input type="password" name="contrasenia" class="form-control" required>
            <br></br>

            <input type="submit" value="Ingresar" class="btn">
        </form>
    </div>
    

    <!-- Bootstrap JS Bundle (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
