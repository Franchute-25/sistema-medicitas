<?php
require_once '../models/Medico.php';

// Verificamos si se envió algo por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $medicoModel = new Medico();

    // CASO 1: Crear nuevo médico
    if (isset($_POST['accion']) && $_POST['accion'] == 'crear') {
        $nombre = $_POST['nombre'];
        $especialidad = $_POST['especialidad'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];

        if ($medicoModel->crear($nombre, $especialidad, $telefono, $correo)) {
            header("Location: ../views/admin/medicos.php?mensaje=registrado");
        } else {
            header("Location: ../views/admin/medicos.php?mensaje=error");
        }
    }

    // CASO 2: Eliminar médico
    if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar') {
        $id = $_POST['id_medico'];
        $medicoModel->eliminar($id);
        header("Location: ../views/admin/medicos.php?mensaje=eliminado");
    }
}
?>