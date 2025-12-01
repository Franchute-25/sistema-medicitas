<?php
session_start();
require_once __DIR__ . '/../../models/Paciente.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pacienteModel = new Paciente();
$listaPacientes = $pacienteModel->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pacientes | MediCitas</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilos específicos de esta vista (Tabla y Modal) */
        .main-content { flex: 1; padding: 30px; width: 100%; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 15px; color: #555; font-weight: 600; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        tr:hover { background: #f1f7ff; }
        
        .btn-add { background: var(--primary-color); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px; border: none; cursor: pointer; transition: 0.3s; }
        .btn-add:hover { background: var(--secondary-color); transform: translateY(-2px); }
        .btn-delete { color: #dc3545; background: none; border: none; cursor: pointer; font-size: 1.1rem; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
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
            <h2>Gestión de Pacientes</h2>
            <button onclick="abrirModal()" class="btn-add"><i class="fas fa-plus"></i> Nuevo Paciente</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Paciente</th>
                        <th>Teléfono</th>
                        <th>Nacimiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($listaPacientes as $pac): ?>
                    <tr>
                        <td><span style="background: #e3f2fd; color: #007bff; padding: 4px 8px; border-radius: 5px; font-size: 0.9rem; font-weight: 600;"><?php echo $pac['dni']; ?></span></td>
                        <td><?php echo $pac['nombre']; ?></td>
                        <td><?php echo $pac['telefono']; ?></td>
                        <td><?php echo date("d/m/Y", strtotime($pac['fecha_nacimiento'])); ?></td>
                        <td>
                            <form action="../../controllers/PacienteController.php" method="POST" onsubmit="return confirm('¿Eliminar paciente?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_paciente" value="<?php echo $pac['id_paciente']; ?>">
                                <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalPaciente" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 20px;">Registrar Paciente</h3>
            <form action="../../controllers/PacienteController.php" method="POST">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-group">
                    <label>DNI</label>
                    <input type="number" name="dni" required placeholder="Documento de Identidad">
                </div>

                <div class="form-group">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" required placeholder="Apellidos y Nombres">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono">
                    </div>
                    <div class="form-group">
                        <label>Fecha Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" name="direccion" placeholder="Av. Principal 123">
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="cerrarModal()" style="flex: 1; padding: 10px; border:none; background:#ddd; border-radius:8px; cursor:pointer;">Cancelar</button>
                    <button type="submit" style="flex: 1; padding: 10px; border:none; background:var(--primary-color); color:white; border-radius:8px; cursor:pointer;">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal() { document.getElementById('modalPaciente').style.display = 'flex'; }
        function cerrarModal() { document.getElementById('modalPaciente').style.display = 'none'; }
    </script>

</body>
</html>