<?php
require_once("../config/Conexion.php");
require_once("../models/Estudiante.php");

if (isset($_POST['btn_guardar'])) {
    $con = new Conexion();
    $pdo = $con->conectar();
    $modelo = new Estudiante($pdo);

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];

    if ($modelo->registrar($nombre, $apellido, $dni)) {
        header("Location: ../views/listar_estudiantes.php");
    } else {
        echo "<script>alert('Error al guardar'); window.history.back();</script>";
    }
}
?>