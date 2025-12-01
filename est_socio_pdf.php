<?php
require 'C:/Program Files/Ampps/www/Becas/05_desarrollo/modulos/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {

        // ====================== IMAGEN ======================
        $tmpFilePath = $_FILES['imagen']['tmp_name'];
        $imageData = file_get_contents($tmpFilePath);
        $base64Image = 'data:' . $_FILES['imagen']['type'] . ';base64,' . base64_encode($imageData);

        // ====================== DOMPDF ======================
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // ====================== DATOS DEL FORMULARIO ======================
        $dia = $_POST['dia'];
        $mes = $_POST['mes'];
        $anio = $_POST['anio'];
        $nombre_completo = $_POST['nombre_completo'];
        $curp = $_POST['curp'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $sexo = $_POST['sexo'];
        $genero = $_POST['genero'];
        $nacionalidad = $_POST['nacionalidad'];
        $Estado_Civil = $_POST['Estado_Civil'];
        $Programa_Educativo = $_POST['Programa_Educativo'];
        $Semestre = $_POST['Semestre'];
        $Promedio_General = $_POST['Promedio_General'];
        $telefono = $_POST['telefono'];
        $correo_electronico = $_POST['correo_electronico'];

        $colonia_familia = $_POST['colonia_familia'];
        $localidad_familia = $_POST['localidad_familia'];
        $municipio_familia = $_POST['municipio_familia'];
        $estado_familia = $_POST['estado_familia'];
        $cp_familia = $_POST['cp_familia'];

        $colonia_renta = $_POST['colonia_renta'];
        $localidad_renta = $_POST['localidad_renta'];
        $municipio_renta = $_POST['municipio_renta'];
        $estado_renta = $_POST['estado_renta'];
        $cp_renta = $_POST['cp_renta'];

        $apoyoEconomico = $_POST['apoyo_economico'] ?? "No se seleccionó ninguna opción";

        // ====================== HTML DEL PDF ======================
        $html = <<<EOD
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cuestionario Socioeconómico</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 22px;
    color: #111;
}
h1, h3 {
    text-align: center;
    color: #001550;
}
.fieldset-title {
    font-weight: bold;
    padding: 6px 10px;
    border-left: 5px solid #001550;
    margin-top: 18px;
    background: #eef3ff;
}
p { margin: 6px 0; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    border: 1px solid #001550;
    padding: 6px;
}
th {
    background: #dfe7ff;
    font-weight: bold;
}
.total-row {
    background: #e7f0ff;
    font-weight: bold;
}
.total-row-egresos {
    background: #ffe9e6;
    font-weight: bold;
}
.foto-box {
    width: 150px;
    border: 2px solid #001550;
    padding: 4px;
    display: block;
    margin: 8px auto;
}
.text-right { text-align: right; }
.text-center { text-align: center; }
</style>
</head>

<body>

<h1>CUESTIONARIO SOCIOECONÓMICO</h1>
<h3>INSTITUTO TECNOLÓGICO SUPERIOR DE HUICHAPAN</h3>

<p class="text-right">El Saucillo, Huichapan, Hidalgo a $dia de $mes de $anio</p>

<div class="fieldset-title">Datos Personales</div>
<p><strong>Nombre Completo:</strong> $nombre_completo</p>
<p><strong>CURP:</strong> $curp</p>
<p><strong>Fecha de Nacimiento:</strong> $fecha_nacimiento</p>
<p><strong>Sexo:</strong> $sexo</p>
<p><strong>Género:</strong> $genero</p>
<p><strong>Nacionalidad:</strong> $nacionalidad</p>
<p><strong>Estado Civil:</strong> $Estado_Civil</p>
<p><strong>Programa Educativo:</strong> $Programa_Educativo</p>
<p><strong>Semestre:</strong> $Semestre</p>
<p><strong>Promedio General:</strong> $Promedio_General</p>
<p><strong>Teléfono:</strong> $telefono</p>
<p><strong>Correo Electrónico:</strong> $correo_electronico</p>

<div class="fieldset-title">Fotografía</div>
<img src="$base64Image" class="foto-box">

<div class="fieldset-title">Domicilio Familiar</div>
<p><strong>Colonia:</strong> $colonia_familia</p>
<p><strong>Localidad:</strong> $localidad_familia</p>
<p><strong>Municipio:</strong> $municipio_familia</p>
<p><strong>Estado:</strong> $estado_familia</p>
<p><strong>Código Postal:</strong> $cp_familia</p>

<div class="fieldset-title">Domicilio Actual (Renta)</div>
<p><strong>Colonia:</strong> $colonia_renta</p>
<p><strong>Localidad:</strong> $localidad_renta</p>
<p><strong>Municipio:</strong> $municipio_renta</p>
<p><strong>Estado:</strong> $estado_renta</p>
<p><strong>Código Postal:</strong> $cp_renta</p>

<div class="fieldset-title">Integración Familiar</div>

<table>
<tr>
    <th>No.</th>
    <th>Nombre</th>
    <th>Sexo</th>
    <th>Edad</th>
    <th>Parentesco</th>
    <th>Escolaridad</th>
    <th>Ocupación</th>
</tr>
EOD;

        for ($i = 1; $i <= 10; $i++) {
            $html .= "
<tr>
    <td>$i</td>
    <td>" . ($_POST["nombre$i"] ?? "") . "</td>
    <td>" . ($_POST["sexo$i"] ?? "") . "</td>
    <td>" . ($_POST["edad$i"] ?? "") . "</td>
    <td>" . ($_POST["parentesco$i"] ?? "") . "</td>
    <td>" . ($_POST["escolaridad$i"] ?? "") . "</td>
    <td>" . ($_POST["ocupacion$i"] ?? "") . "</td>
</tr>";
        }

        $html .= <<<EOD
</table>

<div class="fieldset-title">Situación Económica</div>
<p><strong>Principal apoyo económico:</strong> $apoyoEconomico</p>
<!-- ======================= NUEVA SECCIÓN: INFORMACIÓN ADICIONAL ======================= -->

<div class="fieldset-title">Información Adicional</div>

<p><strong>3- ¿Cuántas personas incluyéndote dependen económicamente del principal apoyo o sustento?</strong><br>
{$_POST['dependientes']}</p>

<p><strong>4- ¿El domicilio donde radicas actualmente es el mismo donde vive tu familia?</strong><br>
{$_POST['domicilio_mismo']}</p>

<p><strong>5- ¿Cuántas personas dependen del ingreso del hogar para alimento?</strong><br>
{$_POST['dependientes_alimento']}</p>

<p><strong>6- ¿Qué institución brinda servicios de salud a tu familia?</strong><br>
{$_POST['servicio_salud']}</p>

<p><strong>7- Tipo de vivienda:</strong><br>
{$_POST['tipo_vivienda']}</p>

<p><strong>8- Material del techo:</strong><br>
{$_POST['material_techo']}</p>

<p><strong>9- Cuartos para dormir:</strong><br>
{$_POST['cuartos_dormir']}</p>

<p><strong>10- Total de cuartos de la vivienda:</strong><br>
{$_POST['cuartos_total']}</p>

<p><strong>11- ¿Tienen acceso a internet?</strong><br>
{$_POST['acceso_internet']}</p>

<p><strong>12- ¿Cuentas con computadora o laptop?</strong><br>
{$_POST['computadora']}</p>

<p><strong>13- Automóviles en tu hogar:</strong><br>
{$_POST['automoviles']}</p>

<p><strong>14- Servicio de TV de paga:</strong><br>
{$_POST['tv_paga']}</p>

<p><strong>15- Miembros con teléfono celular:</strong><br>
{$_POST['miembros_telefono']}</p>

<p><strong>16- Medio de transporte para ir a la escuela:</strong><br>
{$_POST['medio_transporte']}</p>

<p><strong>17- ¿Recibes beca o apoyo?</strong><br>
{$_POST['tipo_beca_apoyo']}</p>

<p><strong>18- ¿Perteneces a un grupo indígena?</strong><br>
{$_POST['grupo_indigena']}</p>

<p><strong>19- ¿Tienes alguna discapacidad?</strong><br>
{$_POST['discapacidad']}</p>

<div class="fieldset-title">Ingresos Mensuales</div>
<table>
<tr><td>Padre</td><td>{$_POST['ingreso_padre']}</td></tr>
<tr><td>Madre</td><td>{$_POST['ingreso_madre']}</td></tr>
<tr><td>Hermanos</td><td>{$_POST['ingreso_hermano']}</td></tr>
<tr><td>Usted</td><td>{$_POST['ingreso_usted']}</td></tr>
<tr><td>Otros</td><td>{$_POST['ingreso_otros']}</td></tr>
<tr class="total-row"><td>Total</td><td>{$_POST['ingreso_total']}</td></tr>
</table>

<div class="fieldset-title">Egresos Mensuales</div>
<table>
<tr><td>Alimentación</td><td>{$_POST['egresos_alimentacion']}</td></tr>
<tr><td>Vestido</td><td>{$_POST['egresos_vestido']}</td></tr>
<tr><td>Transporte</td><td>{$_POST['egresos_transporte']}</td></tr>
<tr><td>Educación</td><td>{$_POST['egresos_educacion']}</td></tr>
<tr><td>Renta de Casa</td><td>{$_POST['renta_casa']}</td></tr>
<tr><td>Otros</td><td>{$_POST['egresos_otros']}</td></tr>
<tr class="total-row-egresos"><td>Total</td><td>{$_POST['total_egresos']}</td></tr>
</table>



<!-- ======================= FIN INFORMACIÓN ADICIONAL ======================= -->

<div class="fieldset-title">Firma</div>
<p class="text-center">______________________________</p>
<p class="text-center">{$_POST['nombre_firma']}</p>

</body>
</html>
EOD;

        // ====================== GENERAR PDF ======================
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('cuestionario_socioeconomico.pdf', ['Attachment' => true]);
        exit;

    } else {
        echo "Error al subir la imagen.";
    }

} else {
    echo "Método no válido.";
}
?>
