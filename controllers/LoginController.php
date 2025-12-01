<?php
session_start(); // Iniciamos la sesión para guardar los datos del usuario
require_once '../config/db.php'; // Traemos la conexión

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Limpiamos los datos que vienen del formulario
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Preparamos la consulta (Evita inyecciones SQL)
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
    $stmt->execute([':correo' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificamos si el usuario existe
    if ($usuario) {
        // NOTA: Usamos md5() porque así lo guardamos en la BD de ejemplo.
        // En un sistema real de producción, usaríamos password_verify().
        if (md5($password) === $usuario['password']) {
            
            // ¡Contraseña correcta! Guardamos datos en la sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre_completo'];
            $_SESSION['rol'] = $usuario['rol'];

            // Redireccionamos al Panel Principal
            header("Location: ../views/admin/dashboard.php");
            exit();
        } else {
            // Contraseña incorrecta
            header("Location: ../views/auth/login.php?error=1");
            exit();
        }
    } else {
        // Usuario no encontrado
        header("Location: ../views/auth/login.php?error=1");
        exit();
    }
} else {
    // Si intentan entrar directo a este archivo sin enviar formulario
    header("Location: ../views/auth/login.php");
    exit();
}
?>