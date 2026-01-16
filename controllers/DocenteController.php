<?php
require_once("../config/Conexion.php");
require_once("../models/Docente.php");

if (isset($_POST['btn_guardar'])) {
    $db = (new Conexion())->conectar();
    $modelo = new Docente($db);
    
    if ($modelo->registrar($_POST['nombre'], $_POST['apellido'], $_POST['dni'], $_POST['especialidad'], $_POST['correo'])) {
        header("Location: ../views/listar_docentes.php");
    } else {
        echo "<script>alert('Error: El DNI ya existe'); window.history.back();</script>";
    }
}
?>