<?php
// registro.php
session_start();
$error = '';

require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir datos
    $matricula = trim($_POST['matricula'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $apPaterno = trim($_POST['apPaterno'] ?? '');
    $apMaterno = trim($_POST['apMaterno'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $fechaNacimiento = $_POST['fechaNacimiento'] ?? '';
    $telefono = trim($_POST['telefono'] ?? '');
    $carrera = (int)($_POST['carrera'] ?? 0);
    $modalidad = (int)($_POST['modalidad'] ?? 0);
    $password = $_POST['password'] ?? '';

    // Validaciones
    if (empty($matricula) || empty($nombre) || empty($apPaterno) || empty($apMaterno) || empty($email) || empty($fechaNacimiento) || empty($telefono) || empty($password) || $carrera <= 0 || $modalidad <= 0) {
        $error = "❌ Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ El correo no es válido.";
    } elseif (strlen($password) < 6) {
        $error = "❌ La contraseña debe tener al menos 6 caracteres.";
    } else {
        try {
            // Verificar si matrícula o email ya existen
            $stmt = $pdo->prepare("SELECT matricula FROM usuarios WHERE matricula = ? OR email = ?");
            $stmt->execute([$matricula, $email]);
            if ($stmt->fetch()) {
                $error = "❌ La matrícula o el correo ya están registrados.";
            } else {
                // Hashear contraseña
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insertar nuevo usuario
                $stmt = $pdo->prepare("
                    INSERT INTO usuarios 
                    (matricula, nombre, apellido_paterno, apellido_materno, email, fecha_nacimiento, telefono, id_carrera, id_modal, contrasenia, rol)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $matricula,
                    $nombre,
                    $apPaterno,
                    $apMaterno,
                    $email,
                    $fechaNacimiento,
                    $telefono,
                    $carrera,
                    $modalidad,
                    $hashedPassword,
                    'alumno' // rol por defecto
                ]);

                // Asegurar que no haya sesión de usuario activa antes de enviar al login
                unset($_SESSION['usuario_email'], $_SESSION['usuario_nombre'], $_SESSION['usuario_rol'], $_SESSION['matricula']);

                // Mensaje de éxito en sesión y redirección al login
                $_SESSION['message'] = "✅ ¡Registro exitoso! Ahora puede iniciar sesión.";
                header("Location: index.php");
                exit;
            }
        } catch (Exception $e) {
            $error = "❌ Error al registrar: " . htmlspecialchars($e->getMessage());
        }
    }
}

// ========== Intentar usar Smarty si está disponible ==========
$use_smarty = false;
try {
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    }
    if (class_exists('Smarty')) {
        $use_smarty = true;
    } else {
        @include_once 'Smarty.class.php';
        if (class_exists('Smarty')) $use_smarty = true;
    }
} catch (Throwable $e) {
    $use_smarty = false;
}

if ($use_smarty) {
    $smarty = new Smarty();
    $smarty->setTemplateDir(__DIR__ . '/templates');
    $smarty->setCompileDir(__DIR__ . '/templates_c');
    $smarty->setCacheDir(__DIR__ . '/cache');
    $smarty->setConfigDir(__DIR__ . '/configs');

    $smarty->assign('error', $error);
    $smarty->assign('matricula', $_POST['matricula'] ?? '');
    $smarty->assign('nombre', $_POST['nombre'] ?? '');
    $smarty->assign('apPaterno', $_POST['apPaterno'] ?? '');
    $smarty->assign('apMaterno', $_POST['apMaterno'] ?? '');
    $smarty->assign('email', $_POST['email'] ?? '');
    $smarty->assign('fechaNacimiento', $_POST['fechaNacimiento'] ?? '');
    $smarty->assign('telefono', $_POST['telefono'] ?? '');
    $smarty->assign('carrera', $_POST['carrera'] ?? '');
    $smarty->assign('modalidad', $_POST['modalidad'] ?? '');

    $smarty->display('registro.tpl');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRO - BECAS ITESHU</title>
    <link href="bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('img/14.png') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            min-height: 100vh;
            padding-top: 60px;
            padding-bottom: 60px;
        }
        .register-container {
            background: rgba(0, 0, 0, 0.8);
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.7);
        }
        h1 {
            font-size: 2rem;
            margin-bottom: 25px;
            text-align: center;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
        }
        .form-label {
            font-weight: bold;
        }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 15px;
        }
        .btn {
            font-weight: bold;
            padding: 10px;
            border-radius: 8px;
            border: none;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        @media (max-width: 576px) {
            .btn-group { flex-direction: column; }
            h1 { font-size: 1.7rem; }
            .register-container { margin: 0 15px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="register-container">
                <h1>REGISTRO ALUMNOS</h1>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form id="registerForm" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Matrícula</label>
                        <input type="text" class="form-control" name="matricula" value="<?= htmlspecialchars($_POST['matricula'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ap. Paterno</label>
                        <input type="text" class="form-control" name="apPaterno" value="<?= htmlspecialchars($_POST['apPaterno'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ap. Materno</label>
                        <input type="text" class="form-control" name="apMaterno" value="<?= htmlspecialchars($_POST['apMaterno'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fecha de Nacimiento</label>
                        <input type="date" class="form-control" name="fechaNacimiento" value="<?= htmlspecialchars($_POST['fechaNacimiento'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" name="telefono" value="<?= htmlspecialchars($_POST['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Carrera</label>
                        <select class="form-control form-select" name="carrera" required>
                            <option value="">Seleccione carrera</option>
                            <option value="1" <?= (($_POST['carrera'] ?? '') == '1') ? 'selected' : '' ?>>ARQUITECTURA</option>
                            <option value="2" <?= (($_POST['carrera'] ?? '') == '2') ? 'selected' : '' ?>>GASTRONOMIA</option>
                            <option value="3" <?= (($_POST['carrera'] ?? '') == '3') ? 'selected' : '' ?>>ING. ADMINISTRACIÓN</option>
                            <option value="4" <?= (($_POST['carrera'] ?? '') == '4') ? 'selected' : '' ?>>ENERGÍAS RENOVABLES</option>
                            <option value="5" <?= (($_POST['carrera'] ?? '') == '5') ? 'selected' : '' ?>>GESTIÓN EMPRESARIAL</option>
                            <option value="6" <?= (($_POST['carrera'] ?? '') == '6') ? 'selected' : '' ?>>IIAS</option>
                            <option value="7" <?= (($_POST['carrera'] ?? '') == '7') ? 'selected' : '' ?>>INDUSTRIAL</option>
                            <option value="8" <?= (($_POST['carrera'] ?? '') == '8') ? 'selected' : '' ?>>MECATRÓNICA</option>
                            <option value="9" <?= (($_POST['carrera'] ?? '') == '9') ? 'selected' : '' ?>>SISTEMAS</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>
                        <select class="form-control form-select" name="modalidad" required>
                            <option value="">Seleccione modalidad</option>
                            <option value="1" <?= (($_POST['modalidad'] ?? '') == '1') ? 'selected' : '' ?>>Escolarizada</option>
                            <option value="2" <?= (($_POST['modalidad'] ?? '') == '2') ? 'selected' : '' ?>>Mixta</option>
                            <option value="3" <?= (($_POST['modalidad'] ?? '') == '3') ? 'selected' : '' ?>>Virtual</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" required minlength="6">
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-danger" onclick="window.location.href='index.php?logout=1'">REGRESAR</button>
                        <button type="submit" class="btn btn-success">REGISTRARSE</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script src="jquery.min.js"></script>
<script src="bootstrap.bundle.min.js"></script>
</body>
</html>