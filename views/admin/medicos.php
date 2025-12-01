<?php
session_start();
// Usamos __DIR__ para que la ruta nunca falle
require_once __DIR__ . '/../../models/Medico.php';

// Seguridad
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$medicoModel = new Medico();
$listaMedicos = $medicoModel->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Médicos | MediCitas</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="sidebar">
        <div class="brand"><i class="fas fa-heartbeat"></i> MediCitas</div>
        
        <a href="dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Inicio
        </a>
        <a href="medicos.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'medicos.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-md"></i> Médicos
        </a>
        <a href="pacientes.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'pacientes.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> Pacientes
        </a>
        <a href="citas.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'citas.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check"></i> Citas
        </a>
        
        <div style="margin-top: auto;">
            <a href="../../controllers/LogoutController.php" class="menu-item" style="color: #dc3545;">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="page-header">
            <h2>Gestión de Médicos</h2>
            <button onclick="abrirModal()" class="btn-add">
                <i class="fas fa-plus"></i> Nuevo Médico
            </button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($listaMedicos as $medico): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 35px; height: 35px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #007bff;">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <span style="font-weight: 500;"><?php echo $medico['nombre']; ?></span>
                            </div>
                        </td>
                        <td>
                            <span style="background: rgba(0, 123, 255, 0.1); color: var(--primary-color); padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;">
                                <?php echo $medico['especialidad']; ?>
                            </span>
                        </td>
                        <td><?php echo $medico['telefono']; ?></td>
                        <td>
                            <form action="../../controllers/MedicoController.php" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar a este médico?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_medico" value="<?php echo $medico['id_medico']; ?>">
                                <button type="submit" class="btn-delete" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

    <div id="modalMedico" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 20px; color: var(--primary-color);">Nuevo Médico</h3>
            
            <form action="../../controllers/MedicoController.php" method="POST">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-group">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" placeholder="Ej: Dr. Juan Pérez" required>
                </div>
                
                <div class="form-group">
                    <label>Especialidad</label>
                    <select name="especialidad" required>
                        <option value="">Seleccione...</option>
                        <option value="Medicina General">Medicina General</option>
                        <option value="Cardiología">Cardiología</option>
                        <option value="Pediatría">Pediatría</option>
                        <option value="Dermatología">Dermatología</option>
                        <option value="Ginecología">Ginecología</option>
                        <option value="Traumatología">Traumatología</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" placeholder="Ej: 999 888 777">
                </div>

                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" placeholder="correo@ejemplo.com">
                </div>

                <div style="display: flex; gap: 10px; margin-top: 25px;">
                    <button type="button" onclick="cerrarModal()" style="flex: 1; padding: 12px; border: none; background: #f1f3f5; color: #555; border-radius: 10px; cursor: pointer; font-weight: 500;">Cancelar</button>
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Guardar Médico</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal() { document.getElementById('modalMedico').style.display = 'flex'; }
        function cerrarModal() { document.getElementById('modalMedico').style.display = 'none'; }
        
        // Cerrar si haces click fuera del modal
        window.onclick = function(event) {
            var modal = document.getElementById('modalMedico');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>