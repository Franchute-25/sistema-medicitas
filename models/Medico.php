<?php
require_once __DIR__ . '/../config/db.php';

class Medico {
    private $pdo;

    public function __construct() {
        global $pdo; // Usamos la conexión de db.php
        $this->pdo = $pdo;
    }

    // Listar todos los médicos activos
    public function listar() {
        $stmt = $this->pdo->prepare("SELECT * FROM medicos WHERE estado = 1 ORDER BY id_medico DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Registrar un nuevo médico
    public function crear($nombre, $especialidad, $telefono, $correo) {
        $stmt = $this->pdo->prepare("INSERT INTO medicos (nombre, especialidad, telefono, correo) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nombre, $especialidad, $telefono, $correo]);
    }

    // Eliminar (Dar de baja lógica)
    public function eliminar($id) {
        $stmt = $this->pdo->prepare("UPDATE medicos SET estado = 0 WHERE id_medico = ?");
        return $stmt->execute([$id]);
    }
}
?>