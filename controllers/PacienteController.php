<?php
require_once '../models/Paciente.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pacienteModel = new Paciente();

    // CREAR PACIENTE
    if (isset($_POST['accion']) && $_POST['accion'] == 'crear') {
        $dni = $_POST['dni'];
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];
        $fecha = $_POST['fecha_nacimiento'];

        if ($pacienteModel->crear($dni, $nombre, $telefono, $direccion, $fecha)) {
            header("Location: ../views/admin/pacientes.php?mensaje=registrado");
        } else {
            // Probablemente DNI duplicado
            header("Location: ../views/admin/pacientes.php?mensaje=error_dni");
        }
    }

    // ELIMINAR PACIENTE
    if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar') {
        $id = $_POST['id_paciente'];
        $pacienteModel->eliminar($id);
        header("Location: ../views/admin/pacientes.php?mensaje=eliminado");
    }
}
?>