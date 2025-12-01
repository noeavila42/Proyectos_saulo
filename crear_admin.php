<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Crear Administrador</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #ffe3e3ff;
      color: #f0f0f0;
      padding: 20px;
    }
    .card {
      background: #ffdedeff;
      border: 1px solid #333;
      box-shadow: 0 0 15px rgba(255, 255, 255, 1);
    }
    .card-header {
      background: #ffe6e6ff;
      border-bottom: 1px solid #444;
      font-weight: bold;
    }
    .form-control, .form-select {
      background: #fde5e5ff;
      border: 1px solid #444;
      color: #fff;
    }
    .btn-primary {
      background: #6c63ff;
      border: none;
    }
  </style>
</head>

<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">

      <div class="card">
        <div class="card-header text-center">🛠️ Crear Nuevo Administrador</div>

        <div class="card-body">
          <form action="guardar_admin.php" method="POST">

            <div class="mb-3">
              <label class="form-label">Matrícula</label>
              <input type="text" name="matricula" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Apellido paterno</label>
              <input type="text" name="apellido_paterno" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Apellido materno</label>
              <input type="text" name="apellido_materno" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Correo</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="contrasenia" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Rol</label>
              <select name="rol" class="form-select" required>
                <option value="">-- Seleccionar --</option>
                <option value="admin">Administrador</option>
                <option value="alumno">Alumno</option>
              </select>
            </div>

            <button class="btn btn-primary w-100" type="submit">Crear Usuario</button>
          </form>

          <div id="mensaje" class="mt-3"></div>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
