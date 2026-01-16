<?php
class Conexion {
    private $host = "localhost";
    private $db = "bd_academico";
    private $user = "root";
    private $pass = ""; // En XAMPP suele estar vacío
    public $pdo;

    public function conectar() {
        try {
            $this->pdo = new PDO("mysql:host=$this->host;dbname=$this->db", $this->user, $this->pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->pdo;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>