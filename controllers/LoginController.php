<?php
session_start();
require_once("../config/Conexion.php"); // Verifica que la "C" sea mayúscula si así está el archivo

if (isset($_POST['btn_login'])) {
    $conexionObj = new Conexion();
    $db = $conexionObj->conectar();

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Consulta segura con PDO
    $sql = "SELECT * FROM usuarios WHERE nombre_usuario = :user AND clave = :pass";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':user', $user);
    $stmt->bindParam(':pass', $pass);
    $stmt->execute();

    $usuarioValido = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuarioValido) {
        $_SESSION['admin'] = $usuarioValido['nombre_usuario'];
        header("Location: ../views/dashboard.php");
        exit();
    } else {
        echo "<script>alert('Usuario o clave incorrectos'); window.location='../index.php';</script>";
    }
}
?>