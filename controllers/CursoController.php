<?php
require_once("../config/Conexion.php");
require_once("../models/Curso.php");

if (isset($_POST['btn_guardar_curso'])) {
    $con = new Conexion();
    $pdo = $con->conectar();
    $modelo = new Curso($pdo);

    $nombre = $_POST['nombre_curso'];
    $grado = $_POST['grado'];

    if ($modelo->registrar($nombre, $grado)) {
        header("Location: ../views/listar_cursos.php");
    } else {
        echo "<script>alert('Error al registrar curso'); window.history.back();</script>";
    }
}
?>