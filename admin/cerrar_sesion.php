<?php
session_start();

// Eliminar los datos de la sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Regresar al inicio de sesión
header("Location: ../pages/login_admin.php");
exit;
?>