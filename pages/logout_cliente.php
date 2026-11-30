<?php
session_start();

// Eliminar los datos de sesión del cliente
unset($_SESSION["cliente_id"]);
unset($_SESSION["usuario_id"]);
unset($_SESSION["nombre_cliente"]);
unset($_SESSION["apellido_cliente"]);

// Destruir la sesión
session_destroy();

// Regresar al inicio de la tienda
header("Location: ../index.php");
exit;
?>