<?php
session_start();
// Asegúrate de que la ruta al db.php sea correcta
require_once '../../config/db.php'; 

// Seguridad
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

// --- CONSULTAS SQL PARA OBTENER DATOS REALES ---

// 1. Contar Médicos Activos
$stmt = $pdo->query("SELECT COUNT(*) FROM medicos WHERE estado = 1");
$totalMedicos = $stmt->fetchColumn();

// 2. Contar Pacientes Totales
$stmt = $pdo->query("SELECT COUNT(*) FROM pacientes");
$totalPacientes = $stmt->fetchColumn();

// 3. Contar Citas DE HOY
$fechaHoy = date('Y-m-d');
// Contamos citas que coincidan con la fecha de hoy y no estén canceladas
$stmt = $pdo->prepare("SELECT COUNT(*) FROM citas WHERE fecha_cita = ? AND estado != 'cancelada'");
$stmt->execute([$fechaHoy]);
$citasHoy = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal | MediCitas</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Estilos específicos de las tarjetas del Dashboard */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            display: flex;
            align-items: center;
            gap: 25px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .icon-box {
            width: 60px; height: 60px;
            border-radius: 15px;
            display: flex; justify-content: center; align-items: center;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><i class="fas fa-heartbeat"></i> MediCitas</div>
        
        <a href="dashboard.php" class="menu-item active"><i class="fas fa-home"></i> Inicio</a>
        <a href="medicos.php" class="menu-item"><i class="fas fa-user-md"></i> Médicos</a>
        <a href="pacientes.php" class="menu-item"><i class="fas fa-users"></i> Pacientes</a>
        <a href="citas.php" class="menu-item"><i class="fas fa-calendar-check"></i> Citas</a>
        
        <div style="margin-top: auto;">
            <a href="../../controllers/LogoutController.php" class="menu-item" style="color: #dc3545;">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <div>
                <h1 style="font-size: 1.8rem;">Hola, <?php echo $_SESSION['nombre']; ?> 👋</h1>
                <p style="color: #666; margin-top: 5px;">Este es el resumen de tu clínica hoy.</p>
            </div>
            <div class="user-badge" style="background: white; padding: 8px 15px; border-radius: 20px; font-weight: 600; color: var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <i class="fas fa-user-shield"></i> <?php echo ucfirst($_SESSION['rol']); ?>
            </div>
        </div>

        <div class="stats-grid">
            
            <div class="stat-card">
                <div class="icon-box" style="background: #e3f2fd; color: #007bff;">
                    <i class="fas fa-user-md"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.8rem; margin-bottom: 5px;"><?php echo $totalMedicos; ?></h3>
                    <p style="color: #888;">Médicos Activos</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box" style="background: #e8f5e9; color: #2e7d32;">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.8rem; margin-bottom: 5px;"><?php echo $totalPacientes; ?></h3>
                    <p style="color: #888;">Pacientes Registrados</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box" style="background: #fff3e0; color: #ef6c00;">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.8rem; margin-bottom: 5px;"><?php echo $citasHoy; ?></h3>
                    <p style="color: #888;">Citas para Hoy</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>