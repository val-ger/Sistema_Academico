<?php
class Estudiante {
    private $pdo;

    public function __construct($conexionPdo) {
        $this->pdo = $conexionPdo;
    }

    public function listarEstudiantes() {
        $sql = "SELECT * FROM estudiantes";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // NUEVA FUNCIÓN PARA REGISTRAR
    public function registrar($nombre, $apellido, $dni) {
        try {
            $sql = "INSERT INTO estudiantes (nombre, apellido, dni) VALUES (:nom, :ape, :dni)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nom', $nombre);
            $stmt->bindParam(':ape', $apellido);
            $stmt->bindParam(':dni', $dni);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>