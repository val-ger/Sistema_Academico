<?php
require_once("../config/Conexion.php");
require_once("../models/Matricula.php");

if (isset($_POST['btn_registrar_matricula'])) {
    $con = new Conexion();
    $pdo = $con->conectar();
    $modelo = new Matricula($pdo);

    $id_est = $_POST['estudiante_id'];
    $id_cur = $_POST['curso_id'];

    if ($modelo->registrar($id_est, $id_cur)) {
        header("Location: ../views/matriculas.php?msg=ok");
    } else {
        echo "<script>alert('Error al registrar matrícula'); window.history.back();</script>";
    }
}
?>