<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #001550;
            margin-bottom: 30px;
        }
        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            padding: 25px;
            text-align: center;
            width: 300px;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h2 {
            color: #001550;
            margin-top: 0;
        }
        .btn-card {
            display: inline-block;
            padding: 10px 20px;
            background: #001550;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 10px;
        }
        .btn-card:hover {
            background: #000f3a;
        }
        .logout {
            text-align: center;
            margin-top: 30px;
        }
        .logout a {
            color: #d32f2f;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Panel de Administración</h1>

        <div class="menu">
            <div class="card">
                <h2>Crear Usuario</h2>
                <p>Registra nuevos usuarios en el sistema.</p>
                <a href="crear_usuario.php" class="btn-card">Ir a Crear Usuario</a>
            </div>

            <div class="card">
                <h2>Ver Documentos</h2>
                <p>Consulta y gestiona los documentos subidos.</p>
                <a href="admin_solicitudes.php" class="btn-card">Ver Documentos</a>
            </div>
        </div>

        <div class="logout">
            <a href="logout.php">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>
