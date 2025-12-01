<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cuestionario Socioeconómico</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 16px;
            color: #111;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        h1, h2, h3 {
            color: #001550;
            margin: 6px 0 14px;
            text-align: center;
        }

        fieldset {
            border: 2px solid #001550;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            background: #fff;
        }

        legend {
            font-weight: 700;
            color: #001550;
            padding: 0 8px;
        }

        label {
            display: inline-block;
            margin: 6px 6px 2px 0;
            font-size: 13px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="email"],
        select,
        textarea {
            padding: 6px 8px;
            border-radius: 6px;
            border: 1px solid #bfbfbf;
            font-size: 14px;
            box-sizing: border-box;
        }

        input[type="file"] {
            margin-top: 6px;
        }

        .row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .col {
            min-width: 140px;
        }

        table.s_Tablaconcuadrcula {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        table.s_Tablaconcuadrcula th, table.s_Tablaconcuadrcula td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }

        table.s_Tablaconcuadrcula th {
            background: #eef3ff;
            color: #001550;
            font-weight: 700;
        }

        .section-title {
            text-align: center;
            font-weight: 700;
            margin: 12px 0;
            color: #001550;
        }

        .boton-estilo {
            background-color: rgb(0, 21, 80);
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
            margin: 8px;
        }

        .boton-estilo:hover { background-color: #333; }

        .center { text-align:center; }

        .small-muted { font-size: 12px; color: #666; }
        /* responsive */
        @media (max-width:700px){
            .row { flex-direction: column; align-items: stretch; }
            .col { min-width: auto; width: 100%; }
        }

        /* make readonly totals appear distinct */
        input[readonly] {
            background: #f2f2f2;
            font-weight: bold;
        }

    </style>

    <script>
        // suma ingresos (manteniendo los nombres originales)
        function sumarIngresos() {
            const ids = ["ingreso_padre", "ingreso_madre", "ingreso_hermano", "ingreso_usted", "ingreso_otros"];
            let total = 0;
            ids.forEach(name => {
                const el = document.getElementsByName(name)[0];
                if (!el) return;
                const v = parseFloat(el.value);
                if (!isNaN(v)) total += v;
            });
            const out = document.getElementsByName("ingreso_total")[0];
            if (out) out.value = total;
        }

        // suma egresos (usando los nombres que tenías en tu código original)
        function sumarEgresos() {
            const ids = [
                "egresos_alimentacion",
                "egresos_vestido",
                "egresos_transporte",
                "egresos_educacion",
                "renta_casa",
                "egresos_otros"
            ];
            let total = 0;
            ids.forEach(name => {
                const el = document.getElementsByName(name)[0];
                if (!el) return;
                const v = parseFloat(el.value);
                if (!isNaN(v)) total += v;
            });
            const out = document.getElementsByName("total_egresos")[0];
            if (out) out.value = total;
        }

        // función auxiliar para asignar listeners a todos los inputs numéricos relevantes al cargar
        window.addEventListener('DOMContentLoaded', () => {
            const ingresoNames = ["ingreso_padre","ingreso_madre","ingreso_hermano","ingreso_usted","ingreso_otros"];
            const egresoNames = ["egresos_alimentacion","egresos_vestido","egresos_transporte","egresos_educacion","renta_casa","egresos_otros"];

            ingresoNames.forEach(n => {
                const el = document.getElementsByName(n)[0];
                if (el) el.addEventListener('input', sumarIngresos);
            });

            egresoNames.forEach(n => {
                const el = document.getElementsByName(n)[0];
                if (el) el.addEventListener('input', sumarEgresos);
            });

            // Inicia valores en 0 si están vacíos (opcional)
            sumarIngresos();
            sumarEgresos();
        });
    </script>
</head>

<body>
    <div class="container">
        <h1>CUESTIONARIO SOCIOECONÓMICO</h1>
        <h3>INSTITUTO TECNOLÓGICO SUPERIOR DE HUICHAPAN</h3>

        <form action="est_socio_pdf.php" method="POST" enctype="multipart/form-data">

            <p style="text-align:right;">
                El Saucillo, Huichapan, Hidalgo a
                <input type="text" name="dia" placeholder="Día" required style="width:60px"> de
                <input type="text" name="mes" placeholder="Mes" required style="width:80px"> de
                <input type="text" name="anio" placeholder="Año" required style="width:80px">
            </p>

            <!-- DATOS PERSONALES -->
            <fieldset>
                <legend>Datos Personales</legend>

                <div class="row">
                    <div class="col">
                        <label for="nombre_completo">Nombre Completo:</label><br>
                        <input type="text" name="nombre_completo" id="nombre_completo" style="width:100%;">
                    </div>

                    <div class="col">
                        <label for="curp">CURP:</label><br>
                        <input type="text" name="curp" id="curp" style="width:100%;">
                    </div>

                    <div class="col">
                        <label for="fecha_nacimiento">Fecha de Nacimiento:</label><br>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" style="width:100%;">
                    </div>

                    <div class="col">
                        <label for="sexo">Sexo:</label><br>
                        <select name="sexo" id="sexo" style="width:100%;">
                            <option value="">Selecciona</option>
                            <option value="masculino">Masculino</option>
                            <option value="femenino">Femenino</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                </div>

                <div class="row" style="margin-top:8px;">
                    <div class="col">
                        <label>Género</label><br>
                        <input type="text" name="genero" style="width:100%">
                    </div>

                    <div class="col">
                        <label>Nacionalidad</label><br>
                       <select name="nacionalidad" id="nacionalidad" style="width:100%;">
                            <option value="">Selecciona</option>
                            <option value="Mexicana">Mexicana</option>
                            <option value="Extranjera">Extranjera</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="col">
                        <label>Estado Civil</label><br>
                        <input type="text" name="Estado_Civil" style="width:100%">
                    </div>

                    <div class="col">
                        <label>Programa Educativo</label><br>
                        <input type="text" name="Programa_Educativo" style="width:100%">
                    </div>

                    <div class="col">
                        <label>Semestre</label><br>
                        <input type="number" name="Semestre" style="width:100%" min="1" max="12">
                    </div>

                    <div class="col">
                        <label>Promedio General</label><br>
                        <input type="number" name="Promedio_General" style="width:100%" step="0.01" min="0" max="100">
                    </div>
                </div>

                <div class="row" style="margin-top:8px;">
                    <div class="col" style="flex:1;">
                        <label for="telefono">Teléfono:</label><br>
                        <input type="number" name="telefono" id="telefono" style="width:100%;">
                    </div>

                    <div class="col" style="flex:2;">
                        <label for="correo_electronico">Correo electrónico:</label><br>
                        <input type="email" name="correo_electronico" id="correo_electronico" style="width:100%;">
                    </div>
                </div>
            </fieldset>

            <!-- FOTO -->
            <fieldset>
                <legend>FOTO</legend>
                <label for="imagen">Selecciona una imagen:</label><br>
                <input type="file" name="imagen" id="imagen" accept="image/*" required>
            </fieldset>

            <!-- DOMICILIO -->
            <fieldset>
                <legend>Domicilio de residencia (FAMILIA)</legend>
                <div class="row">
                    <div class="col"><label for="colonia_familia">Colonia:</label><br><input type="text" name="colonia_familia" id="colonia_familia" style="width:100%;"></div>
                    <div class="col"><label for="localidad_familia">Localidad:</label><br><input type="text" name="localidad_familia" id="localidad_familia" style="width:100%;"></div>
                    <div class="col"><label for="municipio_familia">Municipio:</label><br><input type="text" name="municipio_familia" id="municipio_familia" style="width:100%;"></div>
                    <div class="col"><label for="estado_familia">Estado:</label><br><input type="text" name="estado_familia" id="estado_familia" style="width:100%;"></div>
                    <div class="col" style="min-width:100px;"><label for="cp_familia">Código Postal:</label><br><input type="number" name="cp_familia" id="cp_familia" style="width:100%;"></div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Domicilio actual (RENTA)</legend>
                <div class="row">
                    <div class="col"><label for="colonia_renta">Colonia:</label><br><input type="text" name="colonia_renta" id="colonia_renta" style="width:100%;"></div>
                    <div class="col"><label for="localidad_renta">Localidad:</label><br><input type="text" name="localidad_renta" id="localidad_renta" style="width:100%;"></div>
                    <div class="col"><label for="municipio_renta">Municipio:</label><br><input type="text" name="municipio_renta" id="municipio_renta" style="width:100%;"></div>
                    <div class="col"><label for="estado_renta">Estado:</label><br><input type="text" name="estado_renta" id="estado_renta" style="width:100%;"></div>
                    <div class="col" style="min-width:100px;"><label for="cp_renta">Código Postal:</label><br><input type="number" name="cp_renta" id="cp_renta" style="width:100%;"></div>
                </div>
            </fieldset>

            <!-- INTEGRACIÓN FAMILIAR (tabla extensa, igual que la original) -->
            <fieldset>
                <legend>Integración Familiar</legend>
                <span>1. Enlista en esta tabla a todas las personas que viven en tu hogar incluyéndote a ti.</span>
                <table class="s_Tablaconcuadrcula">
                    <tr>
                        <th>No.</th>
                        <th>Nombre</th>
                        <th>Sexo</th>
                        <th>Edad</th>
                        <th>Parentesco</th>
                        <th>Escolaridad</th>
                        <th>Ocupación</th>
                    </tr>
                    <!-- 10 filas como en tu original -->
                    <tr>
                        <td>1</td>
                        <td><input type="text" name="nombre1" style="width:100%;"></td>
                        <td><input type="text" name="sexo1" style="width:100%;"></td>
                        <td><input type="number" name="edad1" style="width:100%;"></td>
                        <td><input type="text" name="parentesco1" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad1" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion1" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><input type="text" name="nombre2" style="width:100%;"></td>
                        <td><input type="text" name="sexo2" style="width:100%;"></td>
                        <td><input type="number" name="edad2" style="width:100%;"></td>
                        <td><input type="text" name="parentesco2" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad2" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion2" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><input type="text" name="nombre3" style="width:100%;"></td>
                        <td><input type="text" name="sexo3" style="width:100%;"></td>
                        <td><input type="number" name="edad3" style="width:100%;"></td>
                        <td><input type="text" name="parentesco3" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad3" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion3" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td><input type="text" name="nombre4" style="width:100%;"></td>
                        <td><input type="text" name="sexo4" style="width:100%;"></td>
                        <td><input type="number" name="edad4" style="width:100%;"></td>
                        <td><input type="text" name="parentesco4" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad4" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion4" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td><input type="text" name="nombre5" style="width:100%;"></td>
                        <td><input type="text" name="sexo5" style="width:100%;"></td>
                        <td><input type="number" name="edad5" style="width:100%;"></td>
                        <td><input type="text" name="parentesco5" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad5" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion5" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td><input type="text" name="nombre6" style="width:100%;"></td>
                        <td><input type="text" name="sexo6" style="width:100%;"></td>
                        <td><input type="number" name="edad6" style="width:100%;"></td>
                        <td><input type="text" name="parentesco6" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad6" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion6" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td><input type="text" name="nombre7" style="width:100%;"></td>
                        <td><input type="text" name="sexo7" style="width:100%;"></td>
                        <td><input type="number" name="edad7" style="width:100%;"></td>
                        <td><input type="text" name="parentesco7" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad7" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion7" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td><input type="text" name="nombre8" style="width:100%;"></td>
                        <td><input type="text" name="sexo8" style="width:100%;"></td>
                        <td><input type="number" name="edad8" style="width:100%;"></td>
                        <td><input type="text" name="parentesco8" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad8" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion8" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td><input type="text" name="nombre9" style="width:100%;"></td>
                        <td><input type="text" name="sexo9" style="width:100%;"></td>
                        <td><input type="number" name="edad9" style="width:100%;"></td>
                        <td><input type="text" name="parentesco9" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad9" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion9" style="width:100%;"></td>
                    </tr>
                    <tr>
                        <td>10</td>
                        <td><input type="text" name="nombre10" style="width:100%;"></td>
                        <td><input type="text" name="sexo10" style="width:100%;"></td>
                        <td><input type="number" name="edad10" style="width:100%;"></td>
                        <td><input type="text" name="parentesco10" style="width:100%;"></td>
                        <td><input type="text" name="escolaridad10" style="width:100%;"></td>
                        <td><input type="text" name="ocupacion10" style="width:100%;"></td>
                    </tr>
                </table>
            </fieldset>

            <!-- SITUACIÓN ECONÓMICA (manteniendo tus preguntas) -->
            <fieldset>
                <legend>Situación Económica</legend>

                <div class="docpara">
                    <label class="f4">2. ¿Quién es su principal apoyo o sustento económico? (Escoja Sólo Una):</label><br>
                    <input type="radio" name="apoyo_economico" value="Padre"> Padre<br>
                    <input type="radio" name="apoyo_economico" value="Conyuge o Pareja"> Cónyuge o Pareja<br>
                    <input type="radio" name="apoyo_economico" value="Yo Mismo"> Yo Mismo<br>
                    <input type="radio" name="apoyo_economico" value="Madre"> Madre<br>
                    <input type="radio" name="apoyo_economico" value="Hermanos"> Hermanos<br>
                    <input type="radio" name="apoyo_economico" value="Otra(s) Persona(s)"> Otra(s) Persona(s)
                </div>

                <div style="margin-top:8px;">
                    <label>3-¿Cuántas personas incluyéndote dependen económicamente del principal apoyo o sustento?</label><br>
                    <input type="text" name="dependientes" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>4-¿El domicilio donde radicas actualmente mientras estudias es el mismo donde vive tu familia?</label><br>
                    <input type="text" name="domicilio_mismo" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>5-¿Cuántas personas, unidas o no por lazos de parentesco, dependen del ingreso de los miembros de tu hogar para cubrir gastos de alimento (incluyéndote)?</label><br>
                    <input type="text" name="dependientes_alimento" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>6-¿Qué institución le brinda servicios de salud a ti y a tu familia?</label><br>
                    <input type="text" name="servicio_salud" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>7-La vivienda donde vive tu familia: ¿Es propia, rentada, prestada, o qué situación tiene?</label><br>
                    <input type="text" name="tipo_vivienda" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>8-¿De qué material es la mayor parte del techo de tu vivienda?</label><br>
                    <input type="text" name="material_techo" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>9-¿Cuántos cuartos se usan para dormir sin contar pasillos?</label><br>
                    <input type="text" name="cuartos_dormir" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>10-¿Cuántos cuartos tiene en total la vivienda contando la cocina? No cuentes ni pasillos ni baños</label><br>
                    <input type="text" name="cuartos_total" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>11- ¿Tienen acceso a internet en tu casa?</label><br>
                    <input type="text" name="acceso_internet" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>12-¿Cuentas con computadora o laptop?</label><br>
                    <input type="text" name="computadora" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>13-¿Con cuántos automóviles cuentan en tu hogar?</label><br>
                    <input type="text" name="automoviles" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>14-¿Cuentan con servicio de televisión de paga?</label><br>
                    <input type="text" name="tv_paga" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>15-¿Cuántos miembros del hogar cuentan con teléfono celular?</label><br>
                    <input type="text" name="miembros_telefono" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>16-¿Qué medio de transporte utilizas para ir a la escuela?</label><br>
                    <input type="text" name="medio_transporte" style="width:150px;">
                </div>

                <div style="margin-top:8px;">
                    <label>17-¿Actualmente recibes algún tipo de beca o apoyo? Si tu respuesta es afirmativa, especificar qué tipo de apoyo es:</label><br>
                    <input type="text" name="tipo_beca_apoyo" style="width:250px;">
                </div>

                <div style="margin-top:8px;">
                    <label>18-¿Eres integrante de algún grupo indígena? Si tu respuesta es sí, especificar cuál</label><br>
                    <input type="text" name="grupo_indigena" style="width:250px;">
                </div>

                <div style="margin-top:8px;">
                    <label>19-¿Tienes alguna discapacidad motriz, visual o auditiva? Si tu respuesta es sí, especificar cuál.
                        *Ten en cuenta que miopía o astigmatismo no son consideradas discapacidad</label><br>
                    <input type="text" name="discapacidad" style="width:250px;">
                </div>
            </fieldset>

            <!-- INGRESOS MENSUALES (exactos nombres originales) -->
            <div class="section-title">INGRESOS MENSUALES</div>
            <table class="s_Tablaconcuadrcula">
                <tr><td>PADRE</td><td><input type="number" name="ingreso_padre" style="width:100%;" value="" step="0.01"></td></tr>
                <tr><td>MADRE</td><td><input type="number" name="ingreso_madre" style="width:100%;" value="" step="0.01"></td></tr>
                <tr><td>HERMANOS</td><td><input type="number" name="ingreso_hermano" style="width:100%;" value="" step="0.01"></td></tr>
                <tr><td>USTED</td><td><input type="number" name="ingreso_usted" style="width:100%;" value="" step="0.01"></td></tr>
                <tr><td>OTROS</td><td><input type="number" name="ingreso_otros" style="width:100%;" value="" step="0.01"></td></tr>
                <tr style="background:#f2f7ff; font-weight:700;">
                    <td>TOTAL</td>
                    <td><input type="number" name="ingreso_total" readonly style="width:100%;"></td>
                </tr>
            </table>

            <!-- EGRESOS MENSUALES (manteniendo los campos originales) -->
            <div class="section-title">EGRESOS MENSUALES</div>
            <table class="s_Tablaconcuadrcula">
                <tr><td>ALIMENTACION</td><td><input type="number" name="egresos_alimentacion" style="width:100%;" step="0.01"></td></tr>
                <tr><td>VESTIDO</td><td><input type="number" name="egresos_vestido" style="width:100%;" step="0.01"></td></tr>
                <tr><td>TRANSPORTE</td><td><input type="number" name="egresos_transporte" style="width:100%;" step="0.01"></td></tr>
                <tr><td>EDUCACION</td><td><input type="number" name="egresos_educacion" style="width:100%;" step="0.01"></td></tr>
                <tr><td>RENTA DE CASA</td><td><input type="number" name="renta_casa" style="width:100%;" step="0.01"></td></tr>
                <tr><td>OTROS</td><td><input type="number" name="egresos_otros" style="width:100%;" step="0.01"></td></tr>
                <tr style="background:#fff3f0; font-weight:700;">
                    <td>TOTAL</td>
                    <td><input type="number" name="total_egresos" readonly style="width:100%;"></td>
                </tr>
            </table>

            <!-- COMENTARIOS -->
            <fieldset>
                <legend>Comentarios Adicionales</legend>
                <label for="comentarios_adicionales">Comentarios Adicionales:</label><br>
                <textarea name="comentarios_adicionales" id="comentarios_adicionales" rows="5" style="width:100%;"></textarea>
            </fieldset>

            <!-- DECLARACIÓN Y FIRMA -->
            <div style="margin-bottom:12px;">
                <p class="small-muted">
                    Por medio de mi firma certifico y manifiesto decir la verdad en toda la información que proporcione; los datos proporcionados en mi solicitud de beca son de carácter oficial y su falsedad me hará sujeto de las sanciones administrativas, académicas, civiles y penales correspondientes; asimismo autorizo expresamente al ITESHU a que haga uso de los datos personales que he proporcionado para su utilización en todo lo relativo a los servicios académicos y administrativos que brinda a los alumnos, incluso para que los divulgue a terceros única y exclusivamente para los mismos fines.
                </p>
            </div>

            <p class="center">______________________________</p>
            <p class="center">
                <input type="text" name="nombre_firma" placeholder="Nombre completo" required style="width:60%;">
            </p>

            <div class="center" style="margin-top:10px;">
                <input type="submit" value="GENERAR PDF" class="boton-estilo">
                <a href="subir_docs_alimenticia.php" class="boton-estilo" style="display:inline-block; text-decoration:none;">SIGUIENTE</a>
            </div>

        </form>
    </div>
</body>

</html>
