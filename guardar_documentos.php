<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Error: No se envió el formulario correctamente.");
}

if (!isset($_POST['matricula']) || !isset($_FILES['docs']) || !isset($_POST['beca_id'])) {
    die("Error: Datos incompletos. Verifica los límites de subida en php.ini.");
}

$matricula = trim($_POST['matricula']);
$beca_id   = (int) $_POST['beca_id'];
$nombres   = $_POST['nombres'] ?? [];
$docs      = $_FILES['docs'] ?? [];

if ($beca_id <= 0 || empty($matricula)) {
    die("Error: Matrícula o beca inválidos.");
}

if (!is_array($docs['name']) || count($docs['name']) === 0) {
    die("Error: No se recibieron documentos.");
}

// ✅ Conexión única, fuera del bucle
require_once __DIR__ . '/../../conexion.php';

// Carpeta física donde se guardan los archivos
$carpeta = __DIR__ . "/uploads/$matricula/$beca_id/";
if (!file_exists($carpeta)) {
    mkdir($carpeta, 0777, true);
}

$errores = [];

for ($i = 0; $i < count($docs['name']); $i++) {
    $nombreArchivo = $docs['name'][$i];
    $tmp = $docs['tmp_name'][$i];
    $nombreReal = $nombres[$i] ?? 'Documento_' . ($i + 1);

    if (empty($tmp) || $docs['error'][$i] !== UPLOAD_ERR_OK) {
        $errores[] = "Error al subir: " . ($nombreReal ?? 'desconocido');
        continue;
    }

    // Sanitizar nombre del archivo
    $extension = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
    $nombreSeguro = preg_replace('/[^a-zA-Z0-9_]/', '_', $nombreReal) . '.' . $extension;
    $rutaFisica = $carpeta . $matricula . "_" . $nombreSeguro;

    if (move_uploaded_file($tmp, $rutaFisica)) {
        try {
            // ✅ Ruta relativa desde la raíz del proyecto (incluye 'uploads/')
            $rutaRelativa = "uploads/$matricula/$beca_id/" . basename($rutaFisica);

            $stmt = $pdo->prepare("
                INSERT INTO documentos (matricula, beca_id, tipo_documento, ruta_archivo, status)
                VALUES (?, ?, ?, ?, 'pendiente')
            ");
            $stmt->execute([$matricula, $beca_id, trim($nombreReal), $rutaRelativa]);
        } catch (Throwable $e) {
            error_log('DB Error en guardar_documentos: ' . $e->getMessage());
            $errores[] = "Error al guardar en BD: " . $nombreReal;
        }
    } else {
        $errores[] = "No se pudo mover el archivo: " . $nombreReal;
    }
}

if (!empty($errores)) {
    error_log("Errores en guardar_documentos: " . implode("; ", $errores));
    die("⚠️ Algunos documentos no se guardaron. Revise los logs.");
}

echo "Documentos guardados correctamente.";