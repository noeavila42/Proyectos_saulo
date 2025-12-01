<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #001550;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 700;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            width: 100%;
            font-size: 14px;
        }
        input:focus,
        select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        .btn-submit {
            background: #667eea;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn-back {
            display: inline-block;
            margin-top: 15px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-user-plus"></i> Crear Nuevo Usuario</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $matricula = trim($_POST['matricula'] ?? '');
            $tipo = trim($_POST['tipo'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $password_confirm = trim($_POST['password_confirm'] ?? '');

            $errores = [];

            if (empty($nombre)) $errores[] = "El nombre es requerido";
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido";
            if (empty($matricula)) $errores[] = "La matrícula es requerida";
            if (empty($tipo) || !in_array($tipo, ['alumno', 'admin'])) $errores[] = "Tipo de usuario inválido";
            if (empty($password) || strlen($password) < 6) $errores[] = "La contraseña debe tener al menos 6 caracteres";
            if ($password !== $password_confirm) $errores[] = "Las contraseñas no coinciden";

            if (!empty($errores)) {
                echo '<div class="alert alert-error"><strong>Errores:</strong><ul style="margin:5px 0 0 20px">';
                foreach ($errores as $error) {
                    echo '<li>' . htmlspecialchars($error) . '</li>';
                }
                echo '</ul></div>';
            } else {
                // Aquí iría la lógica para guardar en BD
                // Por ahora, mostramos un mensaje de éxito
                echo '<div class="alert alert-success">
                    <strong>✓ Usuario creado exitosamente</strong><br>
                    <small>Nombre: ' . htmlspecialchars($nombre) . '<br>
                    Email: ' . htmlspecialchars($email) . '<br>
                    Tipo: ' . htmlspecialchars($tipo) . '</small>
                </div>';
            }
        }
        ?>

        <form method="POST">
            <div class="form-group">
                <label for="nombre"><i class="fas fa-user"></i> Nombre Completo</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="matricula"><i class="fas fa-id-card"></i> Matrícula</label>
                <input type="text" id="matricula" name="matricula" required>
            </div>

            <div class="form-group">
                <label for="tipo"><i class="fas fa-cog"></i> Tipo de Usuario</label>
                <select id="tipo" name="tipo" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="alumno">Alumno</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirm"><i class="fas fa-lock"></i> Confirmar Contraseña</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-check"></i> Crear Usuario
            </button>
        </form>

        <a href="inicio_admin.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver al Panel
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
