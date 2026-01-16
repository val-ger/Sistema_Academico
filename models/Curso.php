<?php
class Curso {
    private $pdo;

    public function __construct($conexionPdo) {
        $this->pdo = $conexionPdo;
    }

    public function listarCursos() {
        try {
            $sql = "SELECT * FROM cursos";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al listar cursos: " . $e->getMessage());
        }
    }

    public function registrar($nombre, $grado) {
        try {
            $sql = "INSERT INTO cursos (nombre_curso, grado) VALUES (:nom, :gra)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nom', $nombre);
            $stmt->bindParam(':gra', $grado);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>