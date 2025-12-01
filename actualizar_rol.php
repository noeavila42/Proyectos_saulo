<?php
session_start();

// Este archivo es para actualizar roles de usuarios
// USO: Abre en navegador y sigue las instrucciones

require_once 'conexion.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $nuevo_rol = trim($_POST['rol'] ?? '');

    if (empty($email) || empty($nuevo_rol)) {
        $error = "❌ Email y rol son requeridos.";
    } elseif ($nuevo_rol !== 'admin' && $nuevo_rol !== 'alumno') {
        $error = "❌ El rol debe ser 'admin' o 'alumno'.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE usuarios SET rol = ? WHERE email = ?");
            $stmt->execute([$nuevo_rol, $email]);
            
            if ($stmt->rowCount() > 0) {
                $mensaje = "✅ Rol actualizado a '$nuevo_rol' para el usuario: $email";
            } else {
                $error = "❌ No se encontró usuario con ese email.";
            }
        } catch (Exception $e) {
            $error = "❌ Error: " . $e->getMessage();
        }
    }
}

// Obtener lista de usuarios
try {
    $stmt = $pdo->prepare("SELECT email, nombre, rol FROM usuarios ORDER BY email");
    $stmt->execute();
    $usuarios = $stmt->fetchAll();
} catch (Exception $e) {
    $usuarios = [];
    $error = "Error al obtener usuarios: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Roles</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #001550; margin-bottom: 30px; text-align: center; }
        .form-section { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        .alert { margin-bottom: 20px; }
        table { width: 100%; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #001550; color: white; }
        .badge { padding: 5px 10px; border-radius: 4px; }
        .badge-admin { background: #dc3545; color: white; }
        .badge-alumno { background: #28a745; color: white; }
        .btn { margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🔐 Actualizar Roles de Usuarios</h1>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-section">
        <h3>Cambiar Rol de Usuario</h3>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email del Usuario</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="rol" class="form-label">Nuevo Rol</label>
                <select class="form-control" id="rol" name="rol" required>
                    <option value="">Seleccionar...</option>
                    <option value="admin">Admin</option>
                    <option value="alumno">Alumno</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar Rol</button>
        </form>
    </div>

    <h3>Lista de Usuarios Actuales</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Email</th>
                <th>Nombre</th>
                <th>Rol Actual</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td>
                        <span class="badge <?= $usuario['rol'] === 'admin' ? 'badge-admin' : 'badge-alumno' ?>">
                            <?= htmlspecialchars($usuario['rol']) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>
    <p style="text-align: center; color: #666; margin-top: 30px;">
        ⚠️ <strong>IMPORTANTE:</strong> Elimina este archivo después de actualizar los roles por seguridad.
    </p>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
