<?php
class Matricula {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
    }

    public function listarMatriculas() {
        try {
            // Esta consulta trae los nombres de alumnos y cursos uniendo las tablas
            $sql = "SELECT m.id, e.nombre, e.apellido, c.nombre_curso 
                    FROM matriculas m
                    INNER JOIN estudiantes e ON m.estudiante_id = e.id
                    INNER JOIN cursos c ON m.curso_id = c.id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return []; // Retorna vacío si no hay datos
        }
    }

    public function registrar($id_est, $id_cur) {
        try {
            $sql = "INSERT INTO matriculas (estudiante_id, curso_id) VALUES (:eid, :cid)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':eid', $id_est);
            $stmt->bindParam(':cid', $id_cur);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>