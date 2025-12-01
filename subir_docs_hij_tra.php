<?php
require_once __DIR__ . '/../../conexion.php';

$nombre_beca = 'Para Trabajadores e Hijos'; // ✅ Nombre exacto como en la BD

$stmt = $pdo->prepare("SELECT id FROM becas WHERE nombre = ?");
$stmt->execute([$nombre_beca]);
$beca = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$beca) {
    die("Error: No se encontró la beca '$nombre_beca' en la base de datos. Verifica que el nombre coincida exactamente (incluyendo mayúsculas y espacios).");
}

$beca_id = (int)$beca['id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Beca de Trabajadores e Hijos de Trabajadores - Subir Documentos</title>
    <!-- ✅ Corregido: espacio extra eliminado en el enlace de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f3f5;
        }
        .card {
            border-radius: 15px;
        }
        .titulo {
            font-weight: 700;
            color: #2c3e50;
        }
        .form-label {
            font-weight: 600;
        }
        .btn-primary {
            width: 100%;
            padding: 10px;
            font-size: 18px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h3 class="text-center titulo mb-4">Subir Documentos<br>Beca de Trabajadores e Hijos de Trabajadores</h3>

                <form action="guardar_documentos.php" method="POST" enctype="multipart/form-data">
                    <!-- ✅ CAMBIO CLAVE: Enviar beca_id en lugar de tipo_beca -->
                    <input type="hidden" name="beca_id" value="<?= htmlspecialchars($beca_id) ?>">

                    <div class="mb-3">
                        <label class="form-label">Matrícula:</label>
                        <input type="text" name="matricula" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Identificación Oficial</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Identificación oficial">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Solicitud</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Solicitud">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombramiento Trabajador</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Nombramiento Trabajador">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Acta de nacimiento del Hijo</label>
                        <input type="file" name="docs[]" class="form-control"> <!-- opcional -->
                        <input type="hidden" name="nombres[]" value="Acta Nacimiento Hijo">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar Documentos
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>