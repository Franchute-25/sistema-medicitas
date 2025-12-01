<?php
/*
    Conexión a la Base de Datos usando PDO
    Esto es más seguro y profesional que usar mysqli antiguo.
*/

$host = 'localhost';
$db   = 'citas_medicas_bd';
$user = 'root';
$pass = ''; // En XAMPP por defecto la contraseña está vacía
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza errores reales
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Datos como array asociativo
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // Si quieres probar que conecta, descomenta la linea de abajo:
    // echo "¡Conexión exitosa a la base de datos!";
} catch (\PDOException $e) {
    // Si falla, muestra un mensaje de error estilizado
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
    die("Error de conexión: " . $e->getMessage());
}
?>