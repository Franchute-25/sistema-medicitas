<?php
// index.php - Punto de entrada simple
// Si no hay sesión iniciada, mandamos al login
header("Location: views/auth/login.php");
exit();
?>