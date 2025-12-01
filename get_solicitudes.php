<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Validar sesión y rol admin
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    http_response_code(401);
    die(json_encode(['error' => 'No autorizado']));
}

header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../../../conexion.php';

    $db = $pdo;
    $base_url_root = "/Becas/05_desarrollo/modulos/alumnos/";

    // Obtener filtro desde la URL (si existe)
    $tipo_beca = $_GET['tipo_beca'] ?? null;

    // Consulta base con JOIN
    $sql = "
        SELECT 
            d.id,
            d.matricula,
            d.tipo_documento,
            d.ruta_archivo,
            d.status,
            b.nombre AS nombre_beca
        FROM documentos d
        INNER JOIN becas b ON d.beca_id = b.id
    ";

    // Aplicar filtro si se proporciona
    if ($tipo_beca !== null && trim($tipo_beca) !== '') {
        $sql .= " WHERE b.nombre = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([trim($tipo_beca)]);
    } else {
        $stmt = $db->prepare($sql);
        $stmt->execute();
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $solicitudes = [];
    foreach ($rows as $row) {
        $ruta = trim($row['ruta_archivo'] ?? '');

        if ($ruta === '') {
            $archivo_url = '';
        } else {
            if (strpos($ruta, '/') === 0 || strpos($ruta, 'http') === 0) {
                $archivo_url = $ruta;
            } else {
                if (strpos($ruta, 'uploads/') === 0) {
                    $ruta = substr($ruta, strlen('uploads/'));
                }
                $archivo_url = $base_url_root . 'uploads/' . $ruta;
            }
        }

        $solicitudes[] = [
            'id' => $row['id'],
            'matricula' => $row['matricula'],
            'nombre_documento' => $row['tipo_documento'],
            'ruta_archivo' => $archivo_url,
            'status' => $row['status'],
            'nombre_beca' => $row['nombre_beca']
        ];
    }

    echo json_encode($solicitudes, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}