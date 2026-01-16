<?php
class Docente {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
    }

    public function listarDocentes() {
        $sql = "SELECT * FROM docentes";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($nom, $ape, $dni, $esp, $cor) {
        try {
            $sql = "INSERT INTO docentes (nombre, apellido, dni, especialidad, correo) 
                    VALUES (:nom, :ape, :dni, :esp, :cor)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':ape' => $ape,
                ':dni' => $dni,
                ':esp' => $esp,
                ':cor' => $cor
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>