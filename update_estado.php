<?php
session_start();

// Validar sesión y rol admin
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    http_response_code(401);
    die(json_encode(['success' => false, 'error' => 'No autorizado']));
}

header('Content-Type: application/json; charset=utf-8');

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id']) || !isset($data['status'])) {
        throw new Exception('Datos incompletos');
    }

    $id = intval($data['id']);
    $status = trim($data['status']);

    if (!in_array($status, ['pendiente', 'aceptado', 'rechazado'])) {
        throw new Exception('Estado no válido');
    }

    require_once __DIR__ . '/../../../conexion.php';

    $stmt = $pdo->prepare('UPDATE documentos SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Documento no encontrado']);
    }
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>