<?php
require_once '../models/Cita.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $citaModel = new Cita();

    // CREAR CITA
    if (isset($_POST['accion']) && $_POST['accion'] == 'crear') {
        $resultado = $citaModel->crear(
            $_POST['id_paciente'],
            $_POST['id_medico'],
            $_POST['fecha_cita'],
            $_POST['hora_cita'],
            $_POST['observaciones']
        );

        if ($resultado == "exito") {
            header("Location: ../views/admin/citas.php?mensaje=registrado");
        } elseif ($resultado == "ocupado") {
            // Enviamos alerta de horario ocupado
            header("Location: ../views/admin/citas.php?mensaje=ocupado");
        } else {
            header("Location: ../views/admin/citas.php?mensaje=error");
        }
    }

    // CANCELAR CITA
    if (isset($_POST['accion']) && $_POST['accion'] == 'cancelar') {
        $citaModel->cancelar($_POST['id_cita']);
        header("Location: ../views/admin/citas.php?mensaje=cancelado");
    }
}
?>