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
    
    $smarty->assign('dia', $_POST['dia'] ?? '');
    $smarty->assign('mes', $_POST['mes'] ?? '');
    $smarty->assign('anio', $_POST['anio'] ?? '');
    $smarty->assign('nombre_estudiante', $_POST['nombre_estudiante'] ?? '');
    $smarty->assign('semestre', $_POST['semestre'] ?? '');
    $smarty->assign('programa', $_POST['programa'] ?? '');
    $smarty->assign('matricula', $_POST['matricula'] ?? '');
    $smarty->assign('periodo', $_POST['periodo'] ?? '');
    $smarty->assign('anio_beca', $_POST['anio_beca'] ?? '');
    $smarty->assign('relacion', $_POST['relacion'] ?? '');
    $smarty->assign('nombre_trabajador', $_POST['nombre_trabajador'] ?? '');
    $smarty->assign('puesto', $_POST['puesto'] ?? '');
    $smarty->assign('clave_afiliacion', $_POST['clave_afiliacion'] ?? '');
    $smarty->assign('nombre_firma', $_POST['nombre_firma'] ?? '');
    $smarty->assign('telefono', $_POST['telefono'] ?? '');
    $smarty->assign('correo', $_POST['correo'] ?? '');
    
    $smarty->display('trabajadores.tpl');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Beca para Trabajadores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0b7ed6;
            --success-color: #28a745;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        
        .container-main {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0556a8 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header-section h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .header-section p {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .content-section {
            padding: 40px;
        }
        
        .fecha-box {
            background: var(--light-bg);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: right;
            border-left: 4px solid var(--primary-color);
        }
        
        .letter-heading {
            background: #f1f3f5;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid var(--border-color);
        }
        
        .letter-heading p {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        .letter-heading p:last-child {
            margin-bottom: 0;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .form-section {
            background: white;
            padding: 0;
        }
        
        .form-text {
            line-height: 1.8;
            color: #333;
            margin-bottom: 20px;
            text-align: justify;
        }
        
        .form-text input[type="text"],
        .form-text input[type="email"] {
            border: none;
            border-bottom: 2px solid var(--primary-color);
            padding: 0 8px;
            margin: 0 4px;
            font-weight: 500;
            color: var(--primary-color);
            background: transparent;
            width: auto;
            min-width: 120px;
        }
        
        .form-text input[type="text"]:focus,
        .form-text input[type="email"]:focus {
            outline: none;
            border-bottom: 2px solid var(--success-color);
            color: var(--success-color);
        }
        
        .form-text input::placeholder {
            color: #bbb;
            font-style: italic;
            font-weight: 400;
        }
        
        .signature-section {
            margin-top: 40px;
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }
        
        .signature-line {
            margin: 60px 0 10px;
            border-top: 2px solid #333;
            display: inline-block;
            width: 250px;
        }
        
        .signature-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
        }
        
        .contact-info {
            background: var(--light-bg);
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            border-left: 4px solid var(--success-color);
        }
        
        .contact-info p {
            margin-bottom: 10px;
        }
        
        .contact-info strong {
            color: var(--primary-color);
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 35px;
            flex-wrap: wrap;
        }
        
        .boton-estilo {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0556a8 100%);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .boton-estilo:hover {
            background: linear-gradient(135deg, #0556a8 0%, var(--primary-color) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 126, 214, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .boton-estilo.btn-siguiente {
            background: linear-gradient(135deg, var(--success-color) 0%, #20c997 100%);
        }
        
        .boton-estilo.btn-siguiente:hover {
            background: linear-gradient(135deg, #20c997 0%, var(--success-color) 100%);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        
        @media (max-width: 768px) {
            .header-section h1 { font-size: 1.5rem; }
            .content-section { padding: 25px; }
            .button-group { flex-direction: column; }
            .boton-estilo { width: 100%; justify-content: center; }
            .form-text input[type="text"],
            .form-text input[type="email"] { min-width: 80px; }
        }
    </style>
</head>
<body>
    <div class="container-main">
        <div class="header-section">
            <h1><i class="fas fa-graduation-cap"></i> Solicitud de Beca</h1>
            <p>Para Trabajadores e Hijos de Trabajadores</p>
        </div>
        
        <div class="content-section">
            <form action="solicitud_trabajadores.php" method="post">
                <div class="fecha-box">
                    <strong>Fecha de solicitud:</strong> El Saucillo, Huichapan, Hidalgo a
                    <input type="number" name="dia" placeholder="Día" min=1 max=31 required> de
                    <input type="text" name="mes" placeholder="Mes" required> de
                    <input type="number" name="anio" placeholder="Año" required min=2024 max=2100>
                </div>
                
                <!-- Encabezado de la carta -->
                <div class="letter-heading">
                    <p style="text-align: center; font-weight: 700; margin-bottom: 15px;">Asunto: Solicitud de Beca para Trabajadores e Hijos de Trabajadores</p>
                    <p>COMITÉ DE BECAS</p>
                    <p>DEL INSTITUTO TECNOLÓGICO SUPERIOR DE HUICHAPAN</p>
                    <p><strong>P R E S E N T E</strong></p>
                </div>
                
                <!-- Cuerpo de la solicitud -->
                <div class="form-section">
                    <p class="form-text">
                        Con el gusto de saludarle, el que subscribe
                        <input type="text" name="nombre" placeholder="Nombre completo" required />
                        estudiante del
                        <input type="text" name="semestre" placeholder="Semestre" required />
                        semestre del Programa Educativo de Ingeniería en
                        <input type="text" name="programa" placeholder="Programa Educativo" required />
                        con número de matrícula
                        <input type="text" name="matricula" placeholder="Número de matrícula" required />,
                        me dirijo de la manera más atenta y respetuosa, para postularme al proceso de la Beca para Trabajadores e
                        Hijos de Trabajadores
                        <input type="text" name="semestre_beca" placeholder="Semestre (enero-junio/agosto-diciembre)" required />
                        del año
                        <input type="text" name="anio_beca" placeholder="Año" required />.
                    </p>
                    
                    <p class="form-text">
                        Es importante mencionar que en el semestre inmediato anterior acredite todas mis asignaturas y obtuve un
                        promedio general mayor o igual a 80; así mismo comentar que <input type="text" name="tutor"
                            placeholder="Nombre completo del tutor" required /> es mi tutor
                        y actualmente se encuentra laborando en el Instituto Tecnológico Superior de Huichapan.
                    </p>
                    
                    <p class="form-text">
                        Sin más por el momento agradezco de antemano la atención prestada; quedando en espera de una respuesta
                        favorable.
                    </p>
                </div>
                
                <!-- Sección de firma -->
                <div class="signature-section">
                    <p style="font-weight: 600; margin-bottom: 20px;">A T E N T A M E N T E</p>
                    <div class="signature-line"></div>
                    <div class="signature-name">
                        <input type="text" name="nombre_firma" placeholder="Nombre completo" required />
                    </div>
                </div>
                
                <!-- Información de contacto -->
                <div class="contact-info">
                    <p><strong><i class="fas fa-phone"></i> Teléfono:</strong> <input type="text" name="telefono" placeholder="0000000000" required style="border: none; border-bottom: 1px solid #bbb; width: 250px;" /></p>
                    <p><strong><i class="fas fa-envelope"></i> Correo electrónico:</strong> <input type="email" name="correo" placeholder="tuemail@iteshu.edu.mx" required style="border: none; border-bottom: 1px solid #bbb; width: 250px;" /></p>
                </div>
                
                <!-- Botones de acción -->
                <div class="button-group">
                    <button type="submit" class="boton-estilo">
                        <i class="fas fa-file-pdf"></i> GENERAR PDF
                    </button>
                    <a href="subir_docs_hij_tra.php" class="boton-estilo btn-siguiente">
                        <i class="fas fa-arrow-right"></i> SIGUIENTE
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

