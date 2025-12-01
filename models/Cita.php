<?php
require_once __DIR__ . '/../config/db.php';

class Cita {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Listar citas con nombres reales (Uniendo tablas)
    public function listar() {
        $sql = "SELECT c.*, p.nombre AS nombre_paciente, m.nombre AS nombre_medico, m.especialidad 
                FROM citas c
                INNER JOIN pacientes p ON c.id_paciente = p.id_paciente
                INNER JOIN medicos m ON c.id_medico = m.id_medico
                ORDER BY c.fecha_cita DESC, c.hora_cita ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Verificar disponibilidad y crear cita
    public function crear($id_paciente, $id_medico, $fecha, $hora, $observaciones) {
        // 1. Validar que el médico no tenga cita a esa hora
        $check = $this->pdo->prepare("SELECT COUNT(*) FROM citas WHERE id_medico = ? AND fecha_cita = ? AND hora_cita = ? AND estado != 'cancelada'");
        $check->execute([$id_medico, $fecha, $hora]);
        
        if ($check->fetchColumn() > 0) {
            return "ocupado"; // El médico ya tiene cita
        }

        // 2. Si está libre, guardamos
        $stmt = $this->pdo->prepare("INSERT INTO citas (id_paciente, id_medico, fecha_cita, hora_cita, observaciones) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$id_paciente, $id_medico, $fecha, $hora, $observaciones])) {
            return "exito";
        }
        return "error";
    }

    // Cancelar cita (Cambiar estado, no borrar)
    public function cancelar($id) {
        $stmt = $this->pdo->prepare("UPDATE citas SET estado = 'cancelada' WHERE id_cita = ?");
        return $stmt->execute([$id]);
    }
}
?>