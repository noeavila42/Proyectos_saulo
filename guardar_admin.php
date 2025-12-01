<?php
require_once "C:/Program Files/Ampps/www/Becas/05_desarrollo/conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $matricula = $_POST['matricula'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $email = $_POST['email'];
    $contrasenia = password_hash($_POST['contrasenia'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    // Valores fijos
    $id_carrera = 1;
    $id_modal = 1;
    $fecha_nacimiento = "2000-01-01";
    $telefono = "0000000000";

    // Verificar matrícula duplicada
    $check = $conn->prepare("SELECT matricula FROM usuarios WHERE matricula=?");
    $check->bind_param("s", $matricula);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("<script>alert('Error: La matrícula ya existe'); window.history.back();</script>");
    }

    // Insertar nuevo usuario
    $sql = $conn->prepare("INSERT INTO usuarios
        (matricula, nombre, apellido_paterno, apellido_materno, email, fecha_nacimiento, telefono, id_carrera, id_modal, contrasenia, rol)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // ✔ Cadena CORRECTA (11 valores)
    $sql->bind_param(
        "sssssssiiss",
        $matricula, $nombre, $apellido_paterno, $apellido_materno,
        $email, $fecha_nacimiento, $telefono,
        $id_carrera, $id_modal,
        $contrasenia, $rol
    );

    if ($sql->execute()) {
        echo "<script>alert('Usuario creado correctamente'); window.location='crear_admin.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
