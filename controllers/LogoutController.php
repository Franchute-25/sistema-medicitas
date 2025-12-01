<?php
session_start();
session_unset();
session_destroy();

// Redireccionar al login
header("Location: ../views/auth/login.php");
exit();
?>