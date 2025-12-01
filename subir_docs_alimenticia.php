<?php
require_once __DIR__ . '/../../conexion.php';

// Nombre que está registrado EXACTAMENTE en la tabla becas.nombre_beca
$nombre_beca = 'alimenticia';

// Obtener ID real de la base de datos
$stmt = $pdo->prepare("SELECT id FROM becas WHERE nombre = ?");
$stmt->execute([$nombre_beca]);
$beca = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$beca) {
    die("Error: No se encontró el ID de la beca '$nombre_beca' en la base de datos.");
}

$beca_id = $beca['id']; // ← este es el ID real que usaremos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Beca de Alimenticia - Subir Documentos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f1f3f5; }
        .card { border-radius: 15px; }
        .titulo { font-weight: 700; color: #2c3e50; }
        .form-label { font-weight: 600; }
        .btn-primary {
            width: 100%; padding: 10px; font-size: 18px; border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h3 class="text-center titulo mb-4">Subir Documentos<br>Beca de Alimenticia</h3>

                <form action="guardar_documentos.php" method="POST" enctype="multipart/form-data">

                    <!-- ID REAL OBTENIDO DE LA BD -->
                    <input type="hidden" name="beca_id" value="<?php echo $beca_id; ?>">

                    <!-- Matrícula -->
                    <div class="mb-3">
                        <label class="form-label">Matrícula:</label>
                        <input type="text" name="matricula" class="form-control" required>
                    </div>

                    <!-- Identificación -->
                    <div class="mb-3">
                        <label class="form-label">Identificación Oficial</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Identificación oficial">
                    </div>

                    <!-- Solicitud -->
                    <div class="mb-3">
                        <label class="form-label">Solicitud</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Solicitud">
                    </div>

                    <!-- Carga Horaria -->
                    <div class="mb-3">
                        <label class="form-label">Carga Horaria</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Carga Horaria">
                    </div>

                    <!-- Estudio Socioeconómico -->
                    <div class="mb-3">
                        <label class="form-label">Estudio Socioeconómico</label>
                        <input type="file" name="docs[]" class="form-control" required>
                        <input type="hidden" name="nombres[]" value="Estudio Socioeconomico">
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
