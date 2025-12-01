<?php
require_once __DIR__ . '/../config/db.php';

class Paciente {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listar() {
        // Ordenamos por los más nuevos primero
        $stmt = $this->pdo->prepare("SELECT * FROM pacientes ORDER BY id_paciente DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function crear($dni, $nombre, $telefono, $direccion, $fecha_nacimiento) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO pacientes (dni, nombre, telefono, direccion, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
            return $stmt->execute([$dni, $nombre, $telefono, $direccion, $fecha_nacimiento]);
        } catch (PDOException $e) {
            // Si el DNI ya existe, esto evitará que explote feo
            return false;
        }
    }

    public function eliminar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM pacientes WHERE id_paciente = ?");
        return $stmt->execute([$id]);
    }
}
?>