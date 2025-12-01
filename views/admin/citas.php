<?php
session_start();
// Importamos los 3 modelos necesarios
require_once __DIR__ . '/../../models/Cita.php';
require_once __DIR__ . '/../../models/Medico.php';
require_once __DIR__ . '/../../models/Paciente.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Instanciamos todo para tener datos disponibles
$citaModel = new Cita();
$listaCitas = $citaModel->listar();

$medicoModel = new Medico();
$listaMedicos = $medicoModel->listar();

$pacienteModel = new Paciente();
$listaPacientes = $pacienteModel->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas | MediCitas</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilos específicos */
        .main-content { flex: 1; padding: 30px; width: 100%; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 15px; color: #555; font-weight: 600; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        tr:hover { background: #f1f7ff; }

        /* Etiquetas de estado */
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; }
        .bg-pendiente { background: #fff3e0; color: #ef6c00; }
        .bg-atendida { background: #e8f5e9; color: #2e7d32; }
        .bg-cancelada { background: #ffebee; color: #c62828; }

        .btn-add { background: var(--primary-color); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px; border: none; cursor: pointer; transition: 0.3s; }
        .btn-add:hover { background: var(--secondary-color); transform: translateY(-2px); }

        /* Alerta de error */
        .alert { padding: 15px; background: #ffebee; color: #c62828; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ffcdd2; display: flex; align-items: center; gap: 10px; }

        /* Modal y Forms */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><i class="fas fa-heartbeat"></i> MediCitas</div>
        <a href="dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Inicio</a>
        <a href="medicos.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'medicos.php' ? 'active' : ''; ?>"><i class="fas fa-user-md"></i> Médicos</a>
        <a href="pacientes.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'pacientes.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Pacientes</a>
        <a href="citas.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'citas.php' ? 'active' : ''; ?>"><i class="fas fa-calendar-check"></i> Citas</a>
        <div style="margin-top: auto;"><a href="../../controllers/LogoutController.php" class="menu-item" style="color: #dc3545;"><i class="fas fa-sign-out-alt"></i> Salir</a></div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h2>Gestión de Citas</h2>
            <button onclick="abrirModal()" class="btn-add"><i class="fas fa-plus"></i> Nueva Cita</button>
        </div>

        <?php if(isset($_GET['mensaje']) && $_GET['mensaje'] == 'ocupado'): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                <strong>¡Error!</strong> El médico seleccionado ya tiene una cita en ese horario. Por favor elige otra hora.
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($listaCitas as $cita): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 600;"><?php echo date("d/m/Y", strtotime($cita['fecha_cita'])); ?></div>
                            <div style="font-size: 0.9rem; color: #666;"><?php echo date("h:i A", strtotime($cita['hora_cita'])); ?></div>
                        </td>
                        <td><?php echo $cita['nombre_paciente']; ?></td>
                        <td>
                            <?php echo $cita['nombre_medico']; ?> <br>
                            <small style="color: #888;"><?php echo $cita['especialidad']; ?></small>
                        </td>
                        <td>
                            <?php 
                                $estadoClass = 'bg-pendiente';
                                if($cita['estado'] == 'atendida') $estadoClass = 'bg-atendida';
                                if($cita['estado'] == 'cancelada') $estadoClass = 'bg-cancelada';
                            ?>
                            <span class="badge <?php echo $estadoClass; ?>"><?php echo ucfirst($cita['estado']); ?></span>
                        </td>
                        <td>
                            <?php if($cita['estado'] != 'cancelada'): ?>
                            <form action="../../controllers/CitaController.php" method="POST" onsubmit="return confirm('¿Cancelar esta cita?');">
                                <input type="hidden" name="accion" value="cancelar">
                                <input type="hidden" name="id_cita" value="<?php echo $cita['id_cita']; ?>">
                                <button type="submit" style="color: #dc3545; background: none; border: none; cursor: pointer;" title="Cancelar Cita">
                                    <i class="fas fa-times-circle" style="font-size: 1.2rem;"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalCita" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 20px;">Agendar Cita</h3>
            <form action="../../controllers/CitaController.php" method="POST">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-group">
                    <label>Paciente</label>
                    <select name="id_paciente" required>
                        <option value="">-- Seleccionar Paciente --</option>
                        <?php foreach($listaPacientes as $pac): ?>
                            <option value="<?php echo $pac['id_paciente']; ?>">
                                <?php echo $pac['dni'] . ' - ' . $pac['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Médico</label>
                    <select name="id_medico" required>
                        <option value="">-- Seleccionar Médico --</option>
                        <?php foreach($listaMedicos as $doc): ?>
                            <option value="<?php echo $doc['id_medico']; ?>">
                                <?php echo $doc['nombre'] . ' (' . $doc['especialidad'] . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" name="fecha_cita" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Hora</label>
                        <input type="time" name="hora_cita" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea name="observaciones" rows="2" placeholder="Motivo de la consulta..."></textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="cerrarModal()" style="flex: 1; padding: 10px; border:none; background:#ddd; border-radius:8px; cursor:pointer;">Cancelar</button>
                    <button type="submit" style="flex: 1; padding: 10px; border:none; background:var(--primary-color); color:white; border-radius:8px; cursor:pointer;">Agendar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal() { document.getElementById('modalCita').style.display = 'flex'; }
        function cerrarModal() { document.getElementById('modalCita').style.display = 'none'; }
    </script>
</body>
</html>