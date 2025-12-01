<?php
session_start();

// Validar que el usuario sea admin
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Documentos</title>
    <!-- ✅ Corregido: espacio extra eliminado -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            padding: 20px;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .doc-link {
            color: #0d6efd;
            cursor: pointer;
            text-decoration: underline;
        }
        .doc-link:hover {
            color: #0a58ca;
        }
        #pdfModal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.85);
            z-index: 1050;
        }
        .document-item {
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .document-actions {
            display: flex;
            gap: 5px;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">📄 Administración de Documentos</h2>

    <!-- 🔽 Filtro por tipo de beca -->
    <div class="mb-4 text-center">
        <label for="filtroBeca" class="form-label fw-bold">Filtrar por tipo de beca:</label>
        <select id="filtroBeca" class="form-select d-inline w-auto">
            <option value="">Todas las becas</option>
            <option value="alimenticia">Beca Alimenticia</option>
            <option value="aprovechamiento">Beca de Aprovechamiento</option>
            <option value="EGEL">Beca EGEL</option>
            <option value="Para Trabajadores e Hijos">Beca para Trabajadores e Hijos</option>
        </select>
    </div>

    <div class="table-container">
        <table class="table table-hover text-center align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Matrícula</th>
                    <th>Beca</th>
                    <th>Documentos y Acciones</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="tabla-solicitudes">
                <tr><td colspan="4">Cargando documentos...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL PDF -->
<div id="pdfModal">
    <div style="position:absolute; top:50%; left:50%;
                transform:translate(-50%, -50%);
                background:white; width:90%; max-width:900px; height:90%;
                border-radius:10px; display:flex; flex-direction:column;">
        <div style="padding:10px; background:#001550; color:white; display:flex; justify-content:space-between; align-items:center;">
            <strong>Vista Previa del Documento</strong>
            <button id="pdfClose" style="background:none; border:none; color:white; font-size:28px; cursor:pointer;">&times;</button>
        </div>
        <iframe id="pdfViewer" style="flex:1; border:none;"></iframe>
    </div>
</div>

<!-- ✅ Corregido: espacio extra eliminado -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function cargarSolicitudes(tipoBeca = '') {
    const url = tipoBeca 
        ? `api/get_solicitudes.php?tipo_beca=${encodeURIComponent(tipoBeca)}`
        : "api/get_solicitudes.php";

    $.get(url, function(data) {
        if (!Array.isArray(data) || data.length === 0) {
            $("#tabla-solicitudes").html(`<tr><td colspan="4">No hay documentos registrados.</td></tr>`);
            return;
        }

        const grupos = {};
        data.forEach(doc => {
            const clave = `${doc.matricula}|${doc.nombre_beca}`;
            if (!grupos[clave]) {
                grupos[clave] = {
                    matricula: doc.matricula,
                    nombre_beca: doc.nombre_beca,
                    documentos: []
                };
            }
            grupos[clave].documentos.push(doc);
        });

        let tbody = "";
        Object.values(grupos).forEach(grupo => {
            let docsHtml = '';
            grupo.documentos.forEach(doc => {
                let badge = "";
                if (doc.status === "pendiente") badge = `<span class="badge bg-warning text-dark">Pendiente</span>`;
                if (doc.status === "aceptado")  badge = `<span class="badge bg-success">Aceptado</span>`;
                if (doc.status === "rechazado") badge = `<span class="badge bg-danger">Rechazado</span>`;

                docsHtml += `
                    <div class="document-item">
                        <span>
                            <a href="#" class="doc-link" data-src="${doc.ruta_archivo}" onclick="abrirVisor(event)">
                                📄 ${doc.nombre_documento}
                            </a>
                        </span>
                        <span class="document-actions">
                            ${badge}
                            <button class="btn btn-success btn-sm" onclick="cambiarEstado(${doc.id}, 'aceptado')">Aceptar</button>
                            <button class="btn btn-danger btn-sm" onclick="cambiarEstado(${doc.id}, 'rechazado')">Rechazar</button>
                        </span>
                    </div>
                `;
            });

            tbody += `
                <tr>
                    <td>${grupo.matricula}</td>
                    <td>${grupo.nombre_beca}</td>
                    <td style="text-align: left;">${docsHtml}</td>
                    <td>${grupo.documentos.length}</td>
                </tr>
            `;
        });

        $("#tabla-solicitudes").html(tbody);
    })
    .fail(() => {
        $("#tabla-solicitudes").html(`<tr><td colspan="4">Error al cargar los datos.</td></tr>`);
    });
}

function abrirVisor(e) {
    e.preventDefault();
    const src = e.currentTarget.getAttribute("data-src");
    if (!src) {
        alert("No se encontró el archivo.");
        return;
    }
    $("#pdfViewer").attr("src", src);
    $("#pdfModal").fadeIn(200);
}

$(document).ready(function() {
    $("#pdfClose").on("click", function(){
        $("#pdfModal").fadeOut(200, () => $("#pdfViewer").attr("src", ""));
    });

    $("#pdfModal").on("click", function(e){
        if (e.target.id === "pdfModal") $("#pdfClose").click();
    });

    // Escuchar cambios en el filtro
    $("#filtroBeca").on("change", function() {
        const tipo = $(this).val();
        cargarSolicitudes(tipo);
    });

    cargarSolicitudes(); // Cargar todos al inicio
});

function cambiarEstado(id, status) {
    if (!confirm(`¿Está seguro de marcar este documento como ${status}?`)) return;

    $.ajax({
        url: "api/update_estado.php",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ id, status }),
        success: function(res) {
            if (res.success) {
                alert("Estado actualizado correctamente.");
                const tipoActual = $("#filtroBeca").val();
                cargarSolicitudes(tipoActual);
            } else {
                alert("Error: " + (res.error || "No se pudo actualizar."));
            }
        },
        error: function() {
            alert("Error de conexión al actualizar el estado.");
        }
    });
}
</script>
</body>
</html>