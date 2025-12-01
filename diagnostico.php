<?php
// Diagnostico de documentos
require_once 'conexion.php';

echo "<h2>🔍 Diagnóstico de Documentos</h2>";

// 1. Verificar BD
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM documentos");
    $stmt->execute();
    $result = $stmt->fetch();
    echo "<p><strong>Total de documentos en BD:</strong> " . $result['total'] . "</p>";
} catch (Throwable $e) {
    echo "<p style='color:red'><strong>Error BD:</strong> " . $e->getMessage() . "</p>";
}

// 2. Mostrar registros
echo "<table border='1' cellpadding='10' style='margin-top:20px'>";
echo "<tr><th>ID</th><th>Matrícula</th><th>Tipo</th><th>Ruta en BD</th><th>¿Existe archivo?</th><th>URL esperada</th></tr>";

try {
    $stmt = $pdo->prepare("SELECT id, matricula, tipo_documento, ruta_archivo, status FROM documentos LIMIT 10");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($rows as $row) {
        $ruta_en_bd = $row['ruta_archivo'];
        
        // Construir ruta física desde raíz del proyecto
        $ruta_fisica = __DIR__ . '/modulos/alumnos/uploads/' . $ruta_en_bd;
        $existe = file_exists($ruta_fisica) ? "✅ SÍ" : "❌ NO";
        
        // URL que se enviaría al navegador
        $url_navegador = "/Becas/05_desarrollo/modulos/alumnos/uploads/" . $ruta_en_bd;
        
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['matricula'] . "</td>";
        echo "<td>" . $row['tipo_documento'] . "</td>";
        echo "<td><small>" . $ruta_en_bd . "</small></td>";
        echo "<td>" . $existe . "</td>";
        echo "<td><small><a href='" . $url_navegador . "' target='_blank'>Ver</a></small></td>";
        echo "</tr>";
    }
} catch (Throwable $e) {
    echo "<tr><td colspan='6' style='color:red'>Error: " . $e->getMessage() . "</td></tr>";
}

echo "</table>";

// 3. Verificar estructura de carpetas
echo "<h3>📁 Estructura de carpetas</h3>";
$carpeta = __DIR__ . '/modulos/alumnos/uploads';
if (is_dir($carpeta)) {
    $subdirs = array_diff(scandir($carpeta), ['.', '..']);
    echo "<p>Carpetas en uploads/: " . implode(', ', $subdirs) . "</p>";
    
    // Mostrar contenido de primera carpeta
    if (!empty($subdirs)) {
        $primera = reset($subdirs);
        $ruta_primera = $carpeta . '/' . $primera;
        if (is_dir($ruta_primera)) {
            $archivos = array_diff(scandir($ruta_primera), ['.', '..']);
            echo "<p>Archivos en uploads/$primera: " . implode(', ', array_slice($archivos, 0, 5)) . "...</p>";
        }
    }
} else {
    echo "<p style='color:red'>❌ Carpeta uploads/ no existe!</p>";
}

?>
