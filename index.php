<?php
session_start();

// Si viene con ?logout=1, limpiar credenciales para forzar la pantalla de login
if (isset($_GET['logout'])) {
    unset($_SESSION['usuario_email'], $_SESSION['usuario_nombre'], $_SESSION['usuario_rol'], $_SESSION['matricula']);
}

// Si ya está autenticado, redirigir según su rol
if (isset($_SESSION['usuario_email']) && isset($_SESSION['usuario_rol'])) {
    $rol = $_SESSION['usuario_rol']; // Ya guardado como string limpio

    if ($rol === 'admin') {
        header("Location: modulos/admin/inicio_admin.php", true, 302);
        exit;
    } elseif ($rol === 'alumno') {
        header("Location: modulos/alumnos/inicio_alumnos.php", true, 302);
        exit;
    } else {
        // Rol inválido → cerrar sesión y mostrar error
        session_unset();
        session_destroy();
        $error = "❌ Rol no reconocido. Por favor, inicie sesión nuevamente.";
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Por favor, complete todos los campos.";
    } else {
        try {
            require_once 'conexion.php';

            // Consulta que incluye el campo 'rol'
            $stmt = $pdo->prepare("SELECT email, contrasenia, matricula, nombre, rol FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($password, $usuario['contrasenia'])) {

                // Guardar variables de sesión
                $_SESSION['usuario_email']  = $usuario['email'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['matricula']      = $usuario['matricula'];
                $_SESSION['usuario_rol']    = $usuario['rol']; // Es un ENUM: 'admin' o 'alumno'

                // Redirigir según rol
                if ($_SESSION['usuario_rol'] === 'admin') {
                    header("Location: modulos/admin/inicio_admin.php", true, 302);
                    exit;
                } elseif ($_SESSION['usuario_rol'] === 'alumno') {
                    header("Location: modulos/alumnos/inicio_alumnos.php", true, 302);
                    exit;
                } else {
                    // Caso improbable, pero por seguridad
                    session_unset();
                    session_destroy();
                    $error = "❌ Rol no válido. Contacte al administrador.";
                }

            } else {
                $error = "Email o contraseña incorrectos.";
            }

        } catch (Exception $e) {
            $error = "Error interno. Intente más tarde.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BECAS INTERNAS ITESHU</title>
    <!-- Bootstrap CSS local -->
    <link href="bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('img/Captura%20de%20pantalla%202024-09-25%20101901.png');
            background-size: cover;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            padding: 20px;
        }

        .login-container {
            background: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 20px;
            width: 100%;
            font-size: 1rem;
            color: #333;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-primary:hover {
            background-color: #218838;
            border-color: #218838;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        /* Mensaje de error */
        .alert-error {
            color: #ffcccc;
            background: rgba(220, 53, 69, 0.2);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        @media (max-width: 576px) {
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h1>BECAS INTERNAS ITESHU</h1>

        <?php if ($error): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Ingrese su email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" required>
            </div>

            <div class="btn-group">
                <button type="button" class="btn btn-secondary" onclick="location.href='registro_alumnos.php'">Registrarse</button>
                <button type="submit" class="btn btn-primary">Iniciar sesión</button>
            </div>
        </form>
    </div>

    <!-- Scripts locales -->
    <script src="jquery.min.js"></script>
    <script src="bootstrap.bundle.min.js"></script>

</body>
</html>