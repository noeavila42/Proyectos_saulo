<?php
$use_smarty = false;
try {
    $base_path = dirname(dirname(dirname(__FILE__)));
    if (file_exists($base_path . '/vendor/autoload.php')) {
        require_once $base_path . '/vendor/autoload.php';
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
    $smarty->setTemplateDir($base_path . '/templates');
    $smarty->setCompileDir($base_path . '/templates_c');
    $smarty->setCacheDir($base_path . '/cache');
    $smarty->setConfigDir($base_path . '/configs');
    
    $smarty->assign('doc1', $_POST['doc1'] ?? '');
    $smarty->assign('doc2', $_POST['doc2'] ?? '');
    $smarty->assign('doc3', $_POST['doc3'] ?? '');
    
    $smarty->display('cargar_documentos.tpl');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Subir Documentos</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <style>
    body {
      background-color: #000;
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
      background-image: url('background.jpg'); /* Cambia por tu imagen */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .container-form {
      background: rgba(0, 0, 0, 0.7);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
      max-width: 500px;
      width: 100%;
    }

    .form-group {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }

    .form-group label {
      width: 120px;
      margin-right: 10px;
      font-weight: bold;
    }

    .form-control {
      flex: 1;
      background: #222;
      border: 1px solid #444;
      color: #fff;
      border-radius: 5px;
    }

    .btn-browse {
      margin-left: 10px;
      background: #333;
      border: 1px solid #555;
      color: #ccc;
      font-size: 0.85rem;
      padding: 5px 10px;
      border-radius: 5px;
    }

    .btn-submit {
      width: 100%;
      background: #fff;
      color: #000;
      font-weight: bold;
      padding: 10px;
      border: none;
      border-radius: 5px;
      margin-top: 20px;
      transition: all 0.3s ease;
    }

    .btn-submit:hover {
      background: #f0f0f0;
      transform: scale(1.02);
    }

    @media (max-width: 576px) {
      .form-group {
        flex-direction: column;
        align-items: stretch;
      }
      .form-group label {
        width: 100%;
        margin-right: 0;
        margin-bottom: 5px;
      }
      .btn-browse {
        margin-left: 0;
        margin-top: 5px;
      }
    }
  </style>
</head>
<body>

  <div class="container-form">
    <form id="uploadForm">
      <div class="form-group">
        <label for="doc1">Documento 1</label>
        <input type="text" class="form-control" id="doc1" placeholder="Selecciona archivo..." readonly>
        <button type="button" class="btn btn-browse" onclick="browseFile('doc1')">Browse...</button>
      </div>

      <div class="form-group">
        <label for="doc2">Documento 2</label>
        <input type="text" class="form-control" id="doc2" placeholder="Selecciona archivo..." readonly>
        <button type="button" class="btn btn-browse" onclick="browseFile('doc2')">Browse...</button>
      </div>

      <div class="form-group">
        <label for="doc3">Documento 3</label>
        <input type="text" class="form-control" id="doc3" placeholder="Selecciona archivo..." readonly>
        <button type="button" class="btn btn-browse" onclick="browseFile('doc3')">Browse...</button>
      </div>

      <button type="submit" class="btn btn-submit">SUBIR DOCUMENTOS</button>
    </form>
  </div>

  <!-- Bootstrap JS + jQuery (necesario para Bootstrap) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Script personalizado -->
  <script>
    function browseFile(inputId) {
      const input = document.createElement('input');
      input.type = 'file';
      input.onchange = function(e) {
        const fileName = e.target.files[0]?.name || '';
        document.getElementById(inputId).value = fileName;
      };
      input.click();
    }

    // Manejo del envío del formulario (opcional: puedes enviar los archivos con AJAX)
    $('#uploadForm').on('submit', function(e) {
      e.preventDefault();
      alert("¡Documentos listos para subir!\n\nDocumento 1: " + $('#doc1').val() +
            "\nDocumento 2: " + $('#doc2').val() + 
            "\nDocumento 3: " + $('#doc3').val());
      // Aquí puedes agregar lógica de subida real con FormData y AJAX
    });
  </script>

</body>
</html>