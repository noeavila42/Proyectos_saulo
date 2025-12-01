<?php
session_start();

// Validar que el usuario sea alumno
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'alumno') {
    header('Location: ../../index.php', true, 302);
    exit;
}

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
    
    $nombre_usuario = $_SESSION['usuario_nombre'] ?? $_SESSION['usuario_email'] ?? 'Estudiante';
    $smarty->assign('nombre_usuario', $nombre_usuario);
    
    $smarty->display('inicio_alumnos.tpl');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Proceso de Becas - ITESHU</title>

  <link href="css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Fondo pantalla completa */
    body {
      background: url('img/14.png') center/cover no-repeat fixed;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      height: 100%;
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, sans-serif;
      color: white;
      overflow-x: hidden; /* Evita barras laterales */
    }

    .overlay {
      position: fixed;
      inset: 0;
      backdrop-filter: blur(5px);
      background: rgba(0,0,0,0.45);
      z-index: 1;
    }

    /* Ajusta perfectamente el contenido sin desbordar */
    .cards-container {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 1250px;
      padding: 20px;
      box-sizing: border-box;
      margin: auto;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      width: 100%;
    }

    .recuadro {
      background: rgba(255, 255, 255, 0.97);
      border-radius: 14px;
      padding: 22px;
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.22);
      transition: 0.25s ease;
      color: #1a1a2e;
      display: flex;
      flex-direction: column;
      height: auto;
    }

    .recuadro:hover {
      transform: translateY(-6px);
      box-shadow: 0 14px 32px rgba(0, 0, 0, 0.32);
    }

    .recuadro h2 {
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 10px;
      color: #111a33;
    }

    .recuadro p {
      margin: 6px 0;
      font-size: 0.95rem;
    }

    .recuadro ul {
      margin-top: 10px;
      padding-left: 20px;
      flex-grow: 1;
    }

    .btn-entrar {
      margin-top: auto;
      padding: 10px;
      width: 100%;
      border-radius: 8px;
      background: #111a33;
      color: white;
      font-weight: bold;
      text-align: center;
      text-decoration: none;
      transition: 0.2s;
    }

    .btn-entrar:hover {
      background: #23305a;
    }

    /* Ajustes móviles REALMENTE responsivos */
    @media (max-width: 768px) {
      body {
        align-items: flex-start; /* Evita que todo quede demasiado arriba */
        padding-top: 20px;
        padding-bottom: 20px;
      }

      .cards-container {
        padding: 15px;
      }

      .recuadro {
        padding: 18px;
      }
    }

    @media (max-width: 480px) {
      .recuadro h2 {
        font-size: 1.2rem;
      }
    }
  </style>
</head>

<body>

  <div class="overlay"></div>

  <div class="cards-container">
    <div class="cards-grid">

      <div class="recuadro">
        <h2>Alimenticia</h2>
        <p>Aplica toda la comunidad estudiantil en general.</p>
        <p><strong>Documentación:</strong></p>
        <ul>
          <li>Identificación oficial</li>
          <li>Solicitud</li>
          <li>Carga horaria</li>
          <li>Estudio socioeconómico</li>
        </ul>
        <a href="alimenticia.php" class="btn-entrar">Entrar</a>
      </div>

      <div class="recuadro">
        <h2>Aprovechamiento</h2>
        <p>Alumnos con promedio ≥ 92 en primera oportunidad.</p>
        <p><strong>Documentación:</strong></p>
        <ul>
          <li>Identificación oficial</li>
          <li>Solicitud</li>
        </ul>
        <a href="aprovechamiento.php" class="btn-entrar">Entrar</a>
      </div>

      <div class="recuadro">
        <h2>EGEL</h2>
        <p>Estudiantes del 8° al 12° semestre que presenten EGEL.</p>
        <p><strong>Documentación:</strong></p>
        <ul>
          <li>Identificación oficial</li>
          <li>Solicitud</li>
          <li>Comprobante de pago del examen</li>
        </ul>
        <a href="egel.php" class="btn-entrar">Entrar</a>
      </div>

      <div class="recuadro">
        <h2>Para Trabajadores e Hijos</h2>
        <p>Estudiantes o hijos de trabajadores del ITESHU.</p>
        <p><strong>Documentación:</strong></p>
        <ul>
          <li>Identificación oficial</li>
          <li>Solicitud</li>
          <li>Nombramiento del trabajador</li>
          <li>Acta de nacimiento del hijo</li>
        </ul>
        <a href="trabajadores.php" class="btn-entrar">Entrar</a>
      </div>

    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
